<?php

namespace App\Http\Controllers;

use App\Models\Size;
use Illuminate\Http\Request;

class SizeController extends Controller
{
    public function index(Request $request)
    {
        $query = Size::where('status', '!=', 'deleted');

        // Apply search filter if present
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where('name', 'like', "%{$searchTerm}%");
        }

        $sizes = $query->orderBy('created_at', 'asc')->paginate(5);

        return view('admin.sizes.index', compact('sizes'))
            ->with('i', (request()->input('page', 1) - 1) * 5);
    }


    public function create()
    {
        return view('admin.sizes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:sizes',
            'status' => 'required|in:active,inactive'
        ]);

        Size::create($request->all());

        return redirect()->route('admin.sizes.index')->with('success', 'Size created successfully.');
    }

    public function edit(Size $size)
    {
        return view('admin.sizes.edit', compact('size'));
    }

    public function update(Request $request, Size $size)
    {
        $request->validate([
            'name' => 'required|unique:sizes,name,' . $size->id,
            'status' => 'required|in:active,inactive'
        ]);

        $size->update($request->all());

        return redirect()->route('admin.sizes.index')->with('success', 'Size updated successfully.');
    }

    public function destroy(Size $size)
    {
        $size->update(['status' => 'deleted']);

        return redirect()->route('admin.sizes.index')->with('success', 'Size deleted successfully.');
    }
}
