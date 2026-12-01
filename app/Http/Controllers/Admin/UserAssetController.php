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
use Illuminate\Support\Str;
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
        return view('admin.user-assets.form', array_merge($this->formData(), [
            'identifier' => $this->generateIdentifier(),
        ]));
    }

    public function store(Request $request)
    {
        $validated = $this->validateAsset($request);
        $validated['name'] = $this->generateAssetName($validated);
        $validated['is_active'] = true;

        UserAsset::create($validated);

        return redirect()
            ->route('admin.user-assets.index')
            ->with('success', 'Aset berhasil didaftarkan untuk '.$validated['name'].'.');
    }

    public function edit(UserAsset $userAsset)
    {
        return view('admin.user-assets.form', array_merge($this->formData(), [
            'asset' => $userAsset,
            'identifier' => $userAsset->identifier,
        ]));
    }

    public function update(Request $request, UserAsset $userAsset)
    {
        $validated = $this->validateAsset($request);
        $validated['name'] = $this->generateAssetName($validated);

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
            'identifier' => ['nullable', 'string', 'max:150'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'sub_item_id' => ['nullable', 'exists:sub_items,id'],
            'brand_id' => ['nullable', 'exists:brands,id'],
            'location_id' => ['nullable', 'exists:locations,id'],
            'notes' => ['nullable', 'string'],
        ]);

        $validated['identifier'] = ($validated['identifier'] ?? null) ?: $this->generateIdentifier();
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

    private function generateAssetName(array $validated): string
    {
        $parts = [];

        if (! empty($validated['sub_item_id'])) {
            $parts[] = SubItem::find($validated['sub_item_id'])?->name;
        }

        if (! empty($validated['brand_id'])) {
            $parts[] = Brand::find($validated['brand_id'])?->name;
        }

        if ($parts === []) {
            $parts[] = UserAsset::TYPE_LABELS[$validated['type']] ?? 'Aset';
        }

        return implode(' ', array_filter($parts));
    }

    private function generateIdentifier(): string
    {
        do {
            $identifier = 'AST-'.Str::upper(Str::random(8));
        } while (UserAsset::where('identifier', $identifier)->exists());

        return $identifier;
    }
}
