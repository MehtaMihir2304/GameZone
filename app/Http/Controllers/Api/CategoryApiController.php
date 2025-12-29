<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class CategoryApiController extends Controller
{
    // ✅ List all categories

    public function index(Request $request)
    {
        $query = Category::where('status', '!=', 'deleted');

        // 🔍 Search by name or status
        if ($request->filled('search')) {
            $term = strtolower($request->search);

            $query->where(function ($q) use ($term) {
                $q->whereRaw('LOWER(name) LIKE ?', ["%$term%"])
                    ->orWhereRaw('LOWER(status) LIKE ?', ["%$term%"]);
            });
        }

        $categories = $query->latest()->get();

        // ❌ No matching records found
        if ($categories->isEmpty()) {
            return response()->json([
                'status' => false,
                'data' => 'No matching categories found.'
            ]);
        }

        // ✅ Format and return
        $formatted = $categories->map(function ($cat) {
            return [
                'id' => $cat->id,
                'name' => $cat->name,
                'status' => $cat->status,
                'created_at' => Carbon::parse($cat->created_at)->timezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::parse($cat->updated_at)->timezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
            ];
        });

        return response()->json(['status' => true, 'data' => $formatted]);
    }



    // ✅ Show single category
    public function show(Request $request)
    {
        $request->validate(['id' => 'required|integer']);

        $category = Category::find($request->id);

        if (!$category || $category->status === 'deleted') {
            return response()->json(['status' => false, 'message' => 'Category not found'], 404);
        }

        $formatted = [
            'id' => $category->id,
            'name' => $category->name,
            'status' => $category->status,
            'created_at' => Carbon::parse($category->created_at)->timezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::parse($category->updated_at)->timezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
        ];

        return response()->json(['status' => true, 'data' => $formatted]);
    }

    // ✅ Create category
    protected function handleCreate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:categories',
            'status' => 'required|in:active,inactive',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        $category = Category::create($request->only(['name', 'status']));

        $formatted = [
            'id' => $category->id,
            'name' => $category->name,
            'status' => $category->status,
            'created_at' => Carbon::parse($category->created_at)->timezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::parse($category->updated_at)->timezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
        ];

        return response()->json(['status' => true, 'message' => 'Category created', 'data' => $formatted]);
    }

    // ✅ Update category
    protected function handleUpdate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|integer',
            'name' => 'required|unique:categories,name,' . $request->id,
            'status' => 'required|in:active,inactive',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        $category = Category::find($request->id);

        if (!$category || $category->status === 'deleted') {
            return response()->json(['status' => false, 'message' => 'Category not found'], 404);
        }

        $category->update($request->only(['name', 'status']));

        $formatted = [
            'id' => $category->id,
            'name' => $category->name,
            'status' => $category->status,
            'created_at' => Carbon::parse($category->created_at)->timezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::parse($category->updated_at)->timezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
        ];

        return response()->json(['status' => true, 'message' => 'Category updated', 'data' => $formatted]);
    }

    // ✅ Delete category (soft)
    protected function handleDelete(Request $request)
    {
        $request->validate(['id' => 'required|integer']);

        $category = Category::find($request->id);

        if (!$category || $category->status === 'deleted') {
            return response()->json(['status' => false, 'message' => 'Category not found'], 404);
        }

        $category->update(['status' => 'deleted']);

        return response()->json(['status' => true, 'message' => 'Category deleted']);
    }

    // ✅ Unified dispatcher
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
