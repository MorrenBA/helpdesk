<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\SubItem;
use Illuminate\Http\Request;

class SubItemController extends Controller
{
    public function index()
    {
        $subItems = SubItem::with('category')->latest()->paginate(10);

        return view('admin.sub_items.index', compact('subItems'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.sub_items.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:255',
        ]);

        SubItem::create($validated);

        return redirect()->route('admin.sub-items.index')->with('success', 'Sub kategori berhasil ditambahkan.');
    }

    public function edit(SubItem $subItem)
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.sub_items.edit', compact('subItem', 'categories'));
    }

    public function update(Request $request, SubItem $subItem)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name'        => 'required|string|max:255',
        ]);

        $subItem->update($validated);

        return redirect()->route('admin.sub-items.index')->with('success', 'Sub kategori berhasil diperbarui.');
    }

    public function destroy(SubItem $subItem)
    {
        $subItem->delete();

        return back()->with('success', 'Sub kategori berhasil dihapus.');
    }
}