<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Color;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class ColorApiController extends Controller
{
    // ✅ List all colors
    public function index(Request $request)
    {
        $query = Color::where('status', '!=', 'deleted');

        // 🔍 Search by name or status
        if ($request->filled('search')) {
            $term = strtolower($request->search);

            $query->where(function ($q) use ($term) {
                $q->whereRaw('LOWER(name) LIKE ?', ["%$term%"])
                    ->orWhereRaw('LOWER(status) LIKE ?', ["%$term%"]);
            });
        }

        $colors = $query->latest()->get();

        // ❌ No matches
        if ($colors->isEmpty()) {
            return response()->json([
                'status' => false,
                'data' => 'No matching colors found.'
            ]);
        }

        // ✅ Format response
        $formatted = $colors->map(function ($color) {
            return [
                'id' => $color->id,
                'name' => $color->name,
                'status' => $color->status,
                'created_at' => Carbon::parse($color->created_at)->timezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
                'updated_at' => Carbon::parse($color->updated_at)->timezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
            ];
        });

        return response()->json([
            'status' => true,
            'data' => $formatted
        ]);
    }



    // ✅ Show single color
    public function show(Request $request)
    {
        $request->validate(['id' => 'required|integer']);

        $color = Color::find($request->id);

        if (!$color || $color->status === 'deleted') {
            return response()->json(['status' => false, 'message' => 'Color not found'], 404);
        }

        $formatted = [
            'id' => $color->id,
            'name' => $color->name,
            'status' => $color->status,
            'created_at' => Carbon::parse($color->created_at)->timezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::parse($color->updated_at)->timezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
        ];

        return response()->json(['status' => true, 'data' => $formatted]);
    }

    // ✅ Create color
    protected function handleCreate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:colors',
            'status' => 'required|in:active,inactive',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        $color = Color::create($request->only(['name', 'status']));

        $formatted = [
            'id' => $color->id,
            'name' => $color->name,
            'status' => $color->status,
            'created_at' => Carbon::parse($color->created_at)->timezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::parse($color->updated_at)->timezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
        ];

        return response()->json(['status' => true, 'message' => 'Color created', 'data' => $formatted]);
    }

    // ✅ Update color
    protected function handleUpdate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|integer',
            'name' => 'required|unique:colors,name,' . $request->id,
            'status' => 'required|in:active,inactive',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        $color = Color::find($request->id);

        if (!$color || $color->status === 'deleted') {
            return response()->json(['status' => false, 'message' => 'Color not found'], 404);
        }

        $color->update($request->only(['name', 'status']));

        $formatted = [
            'id' => $color->id,
            'name' => $color->name,
            'status' => $color->status,
            'created_at' => Carbon::parse($color->created_at)->timezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
            'updated_at' => Carbon::parse($color->updated_at)->timezone('Asia/Kolkata')->format('Y-m-d H:i:s'),
        ];

        return response()->json(['status' => true, 'message' => 'Color updated', 'data' => $formatted]);
    }

    // ✅ Delete color (soft delete)
    protected function handleDelete(Request $request)
    {
        $request->validate(['id' => 'required|integer']);

        $color = Color::find($request->id);

        if (!$color || $color->status === 'deleted') {
            return response()->json(['status' => false, 'message' => 'Color not found'], 404);
        }

        $color->update(['status' => 'deleted']);

        return response()->json(['status' => true, 'message' => 'Color deleted']);
    }

    // ✅ Unified action handler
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
