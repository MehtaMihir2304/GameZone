<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Size;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class SizeApiController extends Controller
{
    // ✅ List all sizes
    public function index(Request $request)
    {
        $query = Size::where('status', '!=', 'deleted');

        // 🔍 Optional search by name or status
        if ($request->filled('search')) {
            $term = strtolower($request->search);

            $query->where(function ($q) use ($term) {
                $q->whereRaw('LOWER(name) LIKE ?', ["%$term%"])
                    ->orWhereRaw('LOWER(status) LIKE ?', ["%$term%"]);
            });
        }

        $sizes = $query->latest()->get();

        if ($sizes->isEmpty()) {
            return response()->json([
                'status' => false,
                'data' => 'No matching sizes found.'
            ]);
        }

        $formatted = $sizes->map(function ($size) {
            return [
                'id' => $size->id,
                'name' => $size->name,
                'status' => $size->status,
                'created_at' => Carbon::parse($size->created_at)->timezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::parse($size->updated_at)->timezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
            ];
        });

        return response()->json([
            'status' => true,
            'data' => $formatted
        ]);
    }


    // ✅ Show a single size by ID
    public function show(Request $request)
    {
        $request->validate(['id' => 'required|integer']);

        $size = Size::find($request->id);

        if (!$size || $size->status === 'deleted') {
            return response()->json(['status' => false, 'message' => 'Size not found'], 404);
        }

        $formatted = [
            'id' => $size->id,
            'name' => $size->name,
            'status' => $size->status,
            'created_at' => Carbon::parse($size->created_at)->timezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::parse($size->updated_at)->timezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
        ];

        return response()->json(['status' => true, 'data' => $formatted]);
    }

    // ✅ Create a new size
    protected function handleCreate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:sizes',
            'status' => 'required|in:active,inactive',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        $size = Size::create($request->only(['name', 'status']));

        $formatted = [
            'id' => $size->id,
            'name' => $size->name,
            'status' => $size->status,
            'created_at' => Carbon::parse($size->created_at)->timezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::parse($size->updated_at)->timezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
        ];

        return response()->json(['status' => true, 'message' => 'Size created', 'data' => $formatted]);
    }

    // ✅ Update size
    protected function handleUpdate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|integer',
            'name' => 'required|unique:sizes,name,' . $request->id,
            'status' => 'required|in:active,inactive',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        $size = Size::find($request->id);

        if (!$size || $size->status === 'deleted') {
            return response()->json(['status' => false, 'message' => 'Size not found'], 404);
        }

        $size->update($request->only(['name', 'status']));

        $formatted = [
            'id' => $size->id,
            'name' => $size->name,
            'status' => $size->status,
            'created_at' => Carbon::parse($size->created_at)->timezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::parse($size->updated_at)->timezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
        ];

        return response()->json(['status' => true, 'message' => 'Size updated', 'data' => $formatted]);
    }

    // ✅ Soft delete size
    protected function handleDelete(Request $request)
    {
        $request->validate(['id' => 'required|integer']);

        $size = Size::find($request->id);

        if (!$size || $size->status === 'deleted') {
            return response()->json(['status' => false, 'message' => 'Size not found'], 404);
        }

        $size->update(['status' => 'deleted']);

        return response()->json(['status' => true, 'message' => 'Size deleted']);
    }

    // ✅ Unified action method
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
