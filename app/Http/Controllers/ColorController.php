<?php

namespace App\Http\Controllers;

use App\Models\Color;
use Illuminate\Http\Request;

class ColorController extends Controller
{
    public function index(Request $request)
    {
        $query = Color::where('status', '!=', 'deleted');

        // Apply search if present
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where('name', 'like', "%{$searchTerm}%");
        }

        $colors = $query->orderBy('created_at', 'asc')->paginate(5);

        return view('admin.colors.index', compact('colors'))
            ->with('i', (request()->input('page', 1) - 1) * 5);
    }


    public function create()
    {
        return view('admin.colors.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:colors,name',
            'status' => 'required|in:active,inactive'
        ]);

        Color::create([
            'name' => $request->name,
            'status' => $request->status
        ]);

        return redirect()->route('admin.colors.index')->with('success', 'Color created successfully.');
    }

    public function edit(Color $color)
    {
        return view('admin.colors.edit', compact('color'));
    }

    public function update(Request $request, Color $color)
    {
        $request->validate([
            'name' => 'required|unique:colors,name,' . $color->id,
            'status' => 'required|in:active,inactive'
        ]);

        $color->update([
            'name' => $request->name,
            'status' => $request->status
        ]);

        return redirect()->route('admin.colors.index')->with('success', 'Color updated successfully.');
    }

    public function destroy(Color $color)
    {
        $color->update(['status' => 'deleted']);

        return redirect()->route('admin.colors.index')->with('success', 'Color deleted successfully.');
    }
}
