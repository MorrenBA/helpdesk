<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\SubItem;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    public function index()
    {
        $brands = Brand::with('subItem.category')->latest()->paginate(10);

        return view('admin.brands.index', compact('brands'));
    }

    public function create()
    {
        $subItems = SubItem::with('category')->orderBy('name')->get();

        return view('admin.brands.create', compact('subItems'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'sub_item_id' => 'required|exists:sub_items,id',
            'name'        => 'required|string|max:255',
        ]);

        Brand::create($validated);

        return redirect()->route('admin.brands.index')->with('success', 'Merek berhasil ditambahkan.');
    }

    public function edit(Brand $brand)
    {
        $subItems = SubItem::with('category')->orderBy('name')->get();

        return view('admin.brands.edit', compact('brand', 'subItems'));
    }

    public function update(Request $request, Brand $brand)
    {
        $validated = $request->validate([
            'sub_item_id' => 'required|exists:sub_items,id',
            'name'        => 'required|string|max:255',
        ]);

        $brand->update($validated);

        return redirect()->route('admin.brands.index')->with('success', 'Merek berhasil diperbarui.');
    }

    public function destroy(Brand $brand)
    {
        $brand->delete();

        return back()->with('success', 'Merek berhasil dihapus.');
    }
}