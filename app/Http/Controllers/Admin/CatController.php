<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Cat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CatController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $cats = Cat::when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('admin.cats.index', compact('cats', 'search'));
    }

    public function create()
    {
        return view('admin.cats.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'age' => 'required|string|max:255',
            'gender' => 'required|in:Male,Female',
            'status' => 'required|in:Ready,Adopted',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('cats', 'public');
            $validated['image'] = $imagePath;
        }

        Cat::create($validated);

        return redirect()->route('admin.cats.index')->with('success', 'Cat created successfully.');
    }

    public function edit(Cat $cat)
    {
        return view('admin.cats.edit', compact('cat'));
    }

    public function update(Request $request, Cat $cat)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'age' => 'required|string|max:255',
            'gender' => 'required|in:Male,Female',
            'status' => 'required|in:Ready,Adopted',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image if it exists
            if ($cat->image && Storage::disk('public')->exists($cat->image)) {
                Storage::disk('public')->delete($cat->image);
            }
            $imagePath = $request->file('image')->store('cats', 'public');
            $validated['image'] = $imagePath;
        }

        $cat->update($validated);

        return redirect()->route('admin.cats.index')->with('success', 'Cat updated successfully.');
    }

    public function destroy(Cat $cat)
    {
        if ($cat->image && Storage::disk('public')->exists($cat->image)) {
            Storage::disk('public')->delete($cat->image);
        }
        $cat->delete();

        return redirect()->route('admin.cats.index')->with('success', 'Cat deleted successfully.');
    }
}
