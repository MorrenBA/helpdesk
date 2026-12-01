<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $hardwareId = DB::table('categories')->where('name', 'Hardware')->value('id');
        $softwareId = DB::table('categories')->where('name', 'Software')->value('id');
        $categoryIds = array_values(array_filter([$hardwareId, $softwareId]));

        $subItems = DB::table('sub_items')->get(['id', 'category_id', 'name']);
        $allowedSubItemIds = $subItems
            ->filter(function ($item) use ($hardwareId, $softwareId) {
                return ($item->category_id == $hardwareId && in_array($item->name, ['Laptop', 'Keyboard'], true))
                    || ($item->category_id == $softwareId && $item->name === 'Web');
            })
            ->pluck('id')
            ->all();
        $disallowedSubItemIds = array_values(
            array_diff($subItems->pluck('id')->all(), $allowedSubItemIds)
        );

        $brands = DB::table('brands')->get(['id', 'sub_item_id', 'name']);
        $allowedBrandIds = $brands
            ->filter(function ($brand) use ($allowedSubItemIds) {
                return in_array($brand->sub_item_id, $allowedSubItemIds)
                    && in_array($brand->name, ['ThinkPad', 'Lenovo', 'ASUS', 'Logitech', 'Razer'], true);
            })
            ->pluck('id')
            ->all();
        $disallowedBrandIds = array_values(
            array_diff($brands->pluck('id')->all(), $allowedBrandIds)
        );

        DB::table('tickets')
            ->whereNotIn('category_id', $categoryIds)
            ->orWhereIn('sub_item_id', $disallowedSubItemIds)
            ->orWhereIn('brand_id', $disallowedBrandIds)
            ->delete();

        DB::table('user_assets')
            ->where(function ($query) use ($categoryIds, $disallowedSubItemIds, $disallowedBrandIds) {
                $query->whereNotIn('category_id', $categoryIds)
                    ->orWhereNull('category_id')
                    ->orWhereIn('sub_item_id', $disallowedSubItemIds)
                    ->orWhereIn('brand_id', $disallowedBrandIds)
                    ->orWhereNotIn('type', ['hardware', 'software']);
            })
            ->delete();

        DB::table('brands')->whereIn('id', $disallowedBrandIds)->delete();
        DB::table('sub_items')->whereIn('id', $disallowedSubItemIds)->delete();
        DB::table('categories')->whereNotIn('id', $categoryIds)->delete();
    }

    public function down(): void {}
};
