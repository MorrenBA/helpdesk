<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\SparePart;
use App\Models\SubItem;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SparePartController extends Controller
{
    public function index()
    {
        $spareParts = SparePart::with('subItem')->latest()->paginate(10);

        return view('admin.spare_parts.index', compact('spareParts'));
    }

    public function create()
    {
        $laptop = $this->laptopSubItem();

        return view('admin.spare_parts.create', compact('laptop'));
    }

    public function store(Request $request)
    {
        $laptop = $this->laptopSubItem();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:150',
                Rule::unique('spare_parts')->where(fn ($q) => $q->where('sub_item_id', $laptop->id)),
            ],
            'stock' => 'required|integer|min:0|max:100000',
            'is_active' => 'nullable|boolean',
        ]);

        SparePart::create([
            'sub_item_id' => $laptop->id,
            'name' => $validated['name'],
            'stock' => $validated['stock'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.spare-parts.index')->with('success', 'Spare part berhasil ditambahkan.');
    }

    public function edit(SparePart $sparePart)
    {
        return view('admin.spare_parts.edit', compact('sparePart'));
    }

    public function update(Request $request, SparePart $sparePart)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:150',
                Rule::unique('spare_parts')
                    ->where(fn ($q) => $q->where('sub_item_id', $sparePart->sub_item_id))
                    ->ignore($sparePart->id),
            ],
            'stock' => 'required|integer|min:0|max:100000',
            'is_active' => 'nullable|boolean',
        ]);

        $sparePart->update([
            'name' => $validated['name'],
            'stock' => $validated['stock'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.spare-parts.index')->with('success', 'Spare part berhasil diperbarui.');
    }

    public function destroy(SparePart $sparePart)
    {
        if ($sparePart->requests()->exists()) {
            return back()->with('error', 'Spare part sudah digunakan dalam permintaan dan tidak dapat dihapus.');
        }

        $sparePart->delete();

        return back()->with('success', 'Spare part berhasil dihapus.');
    }

    private function laptopSubItem(): SubItem
    {
        $hardware = Category::where('name', 'Hardware')->firstOrFail();

        return SubItem::where('category_id', $hardware->id)
            ->where('name', 'Laptop')
            ->firstOrFail();
    }
}
