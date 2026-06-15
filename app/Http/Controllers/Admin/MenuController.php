<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use App\Models\MenuCategory;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $items = MenuItem::with('category')->paginate(12);
        return view('admin.menu.index', compact('items'));
    }

    public function create()
    {
        return view('admin.menu.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'nullable|exists:menu_categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:102400',
            'status' => 'required|boolean',
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/menu'), $filename);
            $validated['image'] = 'uploads/menu/' . $filename;
        }

        MenuItem::create($validated);
        return redirect()->route('admin.menu.index')->with('success', 'Item adăugat cu succes!');
    }

    public function edit(MenuItem $menu)
    {
        $categories = MenuCategory::where('status', 1)->get();
        return view('admin.menu.edit', compact('menu', 'categories'));
    }

    public function update(Request $request, MenuItem $menu)
    {
        $validated = $request->validate([
            'category_id' => 'nullable|exists:menu_categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:102400',
            'status' => 'required|boolean',
        ]);

        if ($request->hasFile('image')) {
            $oldPath = public_path($menu->image);
            if (file_exists($oldPath) && $menu->image) {
                unlink($oldPath);
            }

            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/menu'), $filename);
            $validated['image'] = 'uploads/menu/' . $filename;
        }

        $menu->update($validated);
        return redirect()->route('admin.menu.index')->with('success', 'Item actualizat cu succes!');
    }

    public function destroy(MenuItem $menu)
    {
        if ($menu->image) {
            $oldPath = public_path($menu->image);
            if (file_exists($oldPath)) {
                unlink($oldPath);
            }
        }

        $menu->delete();
        return redirect()->route('admin.menu.index')->with('success', 'Item șters cu succes!');
    }
}
