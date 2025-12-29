<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use App\Models\Size;
use App\Models\Color;
use App\Models\Category;
use Carbon\Carbon;

class ProductApiController extends Controller
{
    public function index(Request $request)
    {
        // Load active filters first
        $colors = Color::where('status', 'active')->get(['id', 'name']);
        $sizes = Size::where('status', 'active')->get(['id', 'name']);
        $categories = Category::where('status', 'active')->get(['id', 'name']);

        $query = Product::where('status', 'active');

        // 🔍 Search logic
        if ($request->filled('search')) {
            $term = strtolower($request->search);

            $query->where(function ($q) use ($term) {
                $q->whereRaw('LOWER(name) LIKE ?', ["%$term%"])
                    ->orWhereRaw('LOWER(detail) LIKE ?', ["%$term%"])
                    ->orWhereRaw('CAST(price AS CHAR) LIKE ?', ["%$term%"]);

                $sizeIds = Size::where('name', 'like', "%$term%")->pluck('id')->toArray();
                foreach ($sizeIds as $id) {
                    $q->orWhereRaw("FIND_IN_SET(?, size)", [$id]);
                }

                $colorIds = Color::where('name', 'like', "%$term%")->pluck('id')->toArray();
                foreach ($colorIds as $id) {
                    $q->orWhereRaw("FIND_IN_SET(?, color)", [$id]);
                }

                $categoryIds = Category::where('name', 'like', "%$term%")->pluck('id')->toArray();
                if (!empty($categoryIds)) {
                    $q->orWhereIn('category', $categoryIds);
                }
            });
        }

        // 🟢 Sorting
        $sortBy = in_array($request->input('sort_by'), ['name', 'price', 'created_at', 'updated_at']) ? $request->input('sort_by') : 'created_at';
        $sortOrder = $request->input('sort_order') === 'asc' ? 'asc' : 'desc';

        $products = $query->orderBy($sortBy, $sortOrder)->get();

        // ✅ Format products
        $formattedProducts = $products->map(function ($product) {
            return $this->formatProduct($product);
        });

        // Return full response including filters and product list
        return response()->json([
            'status' => !$formattedProducts->isEmpty(),
            'filters' => [
                'colors' => $colors,
                'sizes' => $sizes,
                'categories' => $categories,
            ],
            'data' => $formattedProducts->isEmpty() ? 'No matching products found.' : $formattedProducts
        ]);
    }

    // ✅ Show - One product by ID
    public function show(Request $request)
    {
        $request->validate(['id' => 'required|integer']);

        $product = Product::find($request->id);

        if (!$product || $product->status !== 'active') {
            return response()->json(['status' => false, 'message' => 'Product not found'], 404);
        }

        return response()->json(['status' => true, 'data' => $this->formatProduct($product)]);
    }

    // ✅ Format product with readable structure
    protected function formatProduct($product)
    {
        return [
            'id' => $product->id,
            'name' => $product->name,
            'detail' => $product->detail,
            'price' => $product->price,
            'image' => explode(',', $product->image),
            'size_names' => $product->size_names,
            'color_names' => $product->color_names,
            'category_names' => $product->category_names,
            'created_at' => Carbon::parse($product->created_at)->timezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::parse($product->updated_at)->timezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
        ];
    }

    // ✅ Create Product
    protected function handleCreate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'detail' => 'required',
            'price' => 'required|numeric|min:0',
            'images.*' => 'image',
            'size' => 'required|array',
            'category' => 'required',
            'color' => 'required|array',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        $imageNames = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('images'), $imageName);
                $imageNames[] = $imageName;
            }
        }

        $product = Product::create([
            'name' => $request->name,
            'detail' => $request->detail,
            'price' => $request->price,
            'size' => implode(',', $request->size),
            'category' => $request->category,
            'color' => implode(',', $request->color),
            'image' => implode(',', $imageNames),
            'status' => 'active',
        ]);

        return response()->json(['status' => true, 'message' => 'Product created', 'data' => $this->formatProduct($product)]);
    }

    // ✅ Update Product
    protected function handleUpdate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|integer',
            'name' => 'required',
            'detail' => 'required',
            'price' => 'required|numeric|min:0',
            'size' => 'required|array',
            'category' => 'required',
            'color' => 'required|array',
            'images.*' => 'image',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        $product = Product::find($request->id);

        if (!$product || $product->status === 'deleted') {
            return response()->json(['status' => false, 'message' => 'Product not found'], 404);
        }

        $existingImages = explode(',', $product->image ?? '');
        $newImages = [];

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('images'), $imageName);
                $newImages[] = $imageName;
            }
        }

        $product->update([
            'name' => $request->name,
            'detail' => $request->detail,
            'price' => $request->price,
            'size' => implode(',', $request->size),
            'category' => $request->category,
            'color' => implode(',', $request->color),
            'image' => implode(',', array_merge($existingImages, $newImages)),
        ]);

        return response()->json(['status' => true, 'message' => 'Product updated', 'data' => $this->formatProduct($product)]);
    }

    // ✅ Soft Delete Product
    protected function handleDelete(Request $request)
    {
        $request->validate(['id' => 'required|integer']);

        $product = Product::find($request->id);

        if (!$product || $product->status === 'deleted') {
            return response()->json(['status' => false, 'message' => 'Product not found'], 404);
        }

        $product->update(['status' => 'deleted']);

        return response()->json(['status' => true, 'message' => 'Product deleted']);
    }

    // ✅ Dispatcher for all actions (create/update/delete)
    public function handleAction(Request $request)
    {
        $action = $request->input('action');

        switch ($action) {
            case 'create':
                return $this->handleCreate($request);
            case 'update':
                return $this->handleUpdate($request);
            case 'delete':
                return $this->handleDelete($request);
            default:
                return response()->json(['status' => false, 'message' => 'Invalid action'], 400);
        }
    }
}
