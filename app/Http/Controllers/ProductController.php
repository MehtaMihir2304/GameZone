<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Color;
use App\Models\Product;
use App\Models\Size;
use Illuminate\Http\Request;
use App\Exports\ProductExport;
use App\Imports\ProductImport;
use Maatwebsite\Excel\Facades\Excel;


class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::where('status', 'active'); // Only active products

        if ($request->filled('search')) {
            $searchTerm = $request->search;

            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%")
                    ->orWhere('detail', 'like', "%{$searchTerm}%");
            });

            $sizeIds = Size::where('status', 'active')->where('name', 'like', "%{$searchTerm}%")->pluck('id')->toArray();
            $colorIds = Color::where('status', 'active')->where('name', 'like', "%{$searchTerm}%")->pluck('id')->toArray();
            $categoryIds = Category::where('status', 'active')->where('name', 'like', "%{$searchTerm}%")->pluck('id')->toArray();

            $query->orWhere(function ($q) use ($sizeIds) {
                foreach ($sizeIds as $id) {
                    $q->orWhereRaw("FIND_IN_SET(?, size)", [$id]);
                }
            });

            $query->orWhere(function ($q) use ($colorIds) {
                foreach ($colorIds as $id) {
                    $q->orWhereRaw("FIND_IN_SET(?, color)", [$id]);
                }
            });

            $query->orWhere(function ($q) use ($categoryIds) {
                foreach ($categoryIds as $id) {
                    $q->orWhereRaw("FIND_IN_SET(?, category)", [$id]);
                }
            });
        }

        if ($request->filled('sort') && $request->filled('direction')) {
            $query->orderBy($request->sort, $request->direction);
        } else {
            $query->orderBy('products.created_at', 'desc');
        }

        $products = $query->paginate(5);

        return view('admin.products.index', compact('products'))
            ->with('i', (request()->input('page', 1) - 1) * 5);
    }

    public function create()
    {
        $sizes = Size::where('status', 'active')->get();
        $categories = Category::where('status', 'active')->get();
        $colors = Color::where('status', 'active')->get();

        return view('admin.products.create', compact('sizes', 'categories', 'colors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'detail' => 'required',
            'price' => 'required|numeric|min:0',
            'images' => 'required',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'size' => 'required|array',
            'category' => 'required',
            'color' => 'required|array',
            'status' => 'required|in:active,inactive',
        ]);

        $input = $request->all();
        $input['size'] = implode(',', $request->size);
        $input['color'] = implode(',', $request->color);
        $input['status'] = $request->status;

        $imageNames = [];

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('images'), $imageName);
                $imageNames[] = $imageName;
            }
        }

        $input['image'] = implode(',', $imageNames); // Store filenames as comma-separated

        Product::create($input);

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully.');
    }



    public function show(Product $product)
    {
        return view('admin.products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $sizes = Size::where('status', 'active')->get();
        $categories = Category::where('status', 'active')->get();
        $colors = Color::where('status', 'active')->get();

        $product->size = explode(',', $product->size);
        $product->color = explode(',', $product->color);

        return view('admin.products.edit', compact('product', 'sizes', 'categories', 'colors'));
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required',
            'detail' => 'required',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable',
            'size' => 'required|array',
            'category' => 'required',
            'color' => 'required',
            'status' => 'required|in:active,inactive',
        ]);

        $input = $request->all();
        $input['size'] = implode(',', $request->size);
        $input['color'] = implode(',', $request->color);

        $imagePaths = [];
        $existingImages = explode(',', $product->image);

        // Remove deleted images
        if ($request->filled('remove_images')) {
            $imagesToRemove = explode(',', $request->remove_images);
            foreach ($imagesToRemove as $removeImg) {
                if (($key = array_search($removeImg, $existingImages)) !== false) {
                    unset($existingImages[$key]);
                    $imagePath = public_path('images/' . $removeImg);
                    if (file_exists($imagePath)) {
                        unlink($imagePath);
                    }
                }
            }
        }

        // Handle new uploads
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $imageFile) {
                $imageName = time() . '_' . uniqid() . '.' . $imageFile->getClientOriginalExtension();
                $imageFile->move(public_path('images'), $imageName);
                $imagePaths[] = $imageName;
            }
        }

        // Final image string
        $input['image'] = implode(',', array_merge($existingImages, $imagePaths));



        $product->update($input);

        return redirect()->route('admin.products.index')
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        if ($product->image && file_exists(public_path('images/' . $product->image))) {
            unlink(public_path('images/' . $product->image));
        }

        $product->status = 'deleted';
        $product->save();

        return redirect()->route('admin.products.index')
            ->with('success', 'Product marked as deleted.');
    }

    public function customerIndex()
    {
        $sizes = Size::where('status', 'active')->get();
        $colors = Color::where('status', 'active')->get();
        $categories = Category::where('status', 'active')->get();

        $products = Product::where('status', 'active')->latest()->paginate(10);

        return view('customer.products.index', compact('products', 'sizes', 'colors', 'categories'));
    }

    public function export()
    {
        return Excel::download(new ProductExport, 'products.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate([
            'import_file' => 'required|file|mimes:xlsx,csv',
        ]);

        Excel::import(new ProductImport, $request->file('import_file'));

        return redirect()->route('admin.products.index')->with('success', 'Products imported successfully.');
    }

    public function react()
    {
        return view('admin.products.react');
    }


}
