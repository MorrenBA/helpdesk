<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Location;
use App\Models\SubItem;
use App\Models\User;
use App\Models\UserAsset;
use Illuminate\Database\Seeder;

class UserAssetSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('email', 'user@helpdesk.test')->first();

        if (! $user) {
            return;
        }

        $location = Location::where('name', 'Ruang Kerja 1')->first();
        $hardware = Category::where('name', 'Hardware')->first();
        $software = Category::where('name', 'Software')->first();

        $laptop = $hardware
            ? SubItem::where('category_id', $hardware->id)->where('name', 'Laptop')->first()
            : null;
        $thinkpad = $laptop
            ? Brand::where('sub_item_id', $laptop->id)->where('name', 'ThinkPad')->first()
            : null;
        $web = $software
            ? SubItem::where('category_id', $software->id)->where('name', 'Web')->first()
            : null;

        UserAsset::updateOrCreate([
            'user_id' => $user->id,
            'identifier' => 'THINK-X270-001',
        ], [
            'type' => UserAsset::TYPE_HARDWARE,
            'name' => 'Laptop ThinkPad X270',
            'category_id' => $hardware?->id,
            'sub_item_id' => $laptop?->id,
            'brand_id' => $thinkpad?->id,
            'location_id' => $location?->id,
            'is_active' => true,
            'notes' => 'Aset contoh yang sudah terdaftar atas nama user.',
        ]);

        UserAsset::updateOrCreate([
            'user_id' => $user->id,
            'identifier' => 'WEB-INTERNAL-001',
        ], [
            'type' => UserAsset::TYPE_SOFTWARE,
            'name' => 'Web Internal',
            'category_id' => $software?->id,
            'sub_item_id' => $web?->id,
            'brand_id' => null,
            'location_id' => $location?->id,
            'is_active' => true,
            'notes' => 'Aset software contoh tanpa merek.',
        ]);

        UserAsset::where('user_id', $user->id)
            ->where('identifier', 'user@helpdesk.test')
            ->delete();
    }
}
