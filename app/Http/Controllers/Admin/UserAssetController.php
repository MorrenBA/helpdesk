<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Location;
use App\Models\SubItem;
use App\Models\User;
use App\Models\UserAsset;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class UserAssetController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('search')->toString();

        $assets = UserAsset::with('user', 'category', 'location')
            ->when($search, function ($query) use ($search) {
                $term = '%'.$search.'%';

                $query->where(function ($query) use ($term) {
                    $query->where('name', 'like', $term)
                        ->orWhere('identifier', 'like', $term)
                        ->orWhereHas('user', function ($query) use ($term) {
                            $query->where('name', 'like', $term)
                                ->orWhere('email', 'like', $term);
                        });
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.user-assets.index', compact('assets', 'search'));
    }

    public function create()
    {
        return view('admin.user-assets.form', $this->formData());
    }

    public function store(Request $request)
    {
        $validated = $this->validateAsset($request);

        UserAsset::create($validated);

        return redirect()
            ->route('admin.user-assets.index')
            ->with('success', 'Aset berhasil didaftarkan untuk '.$validated['name'].'.');
    }

    public function edit(UserAsset $userAsset)
    {
        return view('admin.user-assets.form', array_merge(
            $this->formData(),
            ['asset' => $userAsset],
        ));
    }

    public function update(Request $request, UserAsset $userAsset)
    {
        $validated = $this->validateAsset($request);

        $userAsset->update($validated);

        return redirect()
            ->route('admin.user-assets.index')
            ->with('success', 'Data aset berhasil diperbarui.');
    }

    public function destroy(UserAsset $userAsset)
    {
        $userAsset->update(['is_active' => false]);

        return back()->with('success', 'Aset dinonaktifkan dan tidak bisa dipilih saat membuat tiket.');
    }

    public function getSubItems(Request $request)
    {
        $subItems = SubItem::where('category_id', $request->category_id)
            ->get(['id', 'name']);

        return response()->json($subItems);
    }

    public function getBrands(Request $request)
    {
        $brands = Brand::where('sub_item_id', $request->sub_item_id)
            ->get(['id', 'name']);

        return response()->json($brands);
    }

    private function formData(): array
    {
        return [
            'asset' => null,
            'users' => User::where('role', 'user')->orderBy('name')->get(['id', 'name', 'email']),
            'categories' => Category::orderBy('name')->get(['id', 'name']),
            'subItems' => SubItem::orderBy('name')->get(['id', 'category_id', 'name']),
            'brands' => Brand::orderBy('name')->get(['id', 'sub_item_id', 'name']),
            'locations' => Location::orderBy('name')->get(['id', 'name']),
        ];
    }

    private function validateAsset(Request $request): array
    {
        $validated = $request->validate([
            'user_id' => [
                'required',
                Rule::exists('users', 'id')->where(fn ($query) => $query->where('role', 'user')),
            ],
            'type' => ['required', Rule::in(UserAsset::TYPES)],
            'name' => ['required', 'string', 'max:150'],
            'identifier' => ['nullable', 'string', 'max:150'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'sub_item_id' => ['nullable', 'exists:sub_items,id'],
            'brand_id' => ['nullable', 'exists:brands,id'],
            'location_id' => ['nullable', 'exists:locations,id'],
            'is_active' => ['boolean'],
            'notes' => ['nullable', 'string'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['identifier'] = ($validated['identifier'] ?? null) ?: null;
        $validated['notes'] = ($validated['notes'] ?? null) ?: null;

        if ($request->filled('sub_item_id') && $request->filled('category_id')) {
            $matches = SubItem::whereKey($validated['sub_item_id'])
                ->where('category_id', $validated['category_id'])
                ->exists();

            if (! $matches) {
                throw ValidationException::withMessages([
                    'sub_item_id' => 'Sub item tidak sesuai dengan kategori yang dipilih.',
                ]);
            }
        }

        if ($request->filled('brand_id') && $request->filled('sub_item_id')) {
            $matches = Brand::whereKey($validated['brand_id'])
                ->where('sub_item_id', $validated['sub_item_id'])
                ->exists();

            if (! $matches) {
                throw ValidationException::withMessages([
                    'brand_id' => 'Merek tidak sesuai dengan sub item yang dipilih.',
                ]);
            }
        }

        return $validated;
    }
}
