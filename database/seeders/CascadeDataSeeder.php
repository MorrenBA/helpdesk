<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Location;
use App\Models\SubItem;
use Illuminate\Database\Seeder;

class CascadeDataSeeder extends Seeder
{
    public function run(): void
    {
        $hardware = Category::where('name', 'Hardware')->first();
        $software = Category::where('name', 'Software')->first();

        if (! $hardware || ! $software) {
            return;
        }

        $laptop = SubItem::firstOrCreate([
            'category_id' => $hardware->id,
            'name' => 'Laptop',
        ]);

        foreach (['ThinkPad', 'Lenovo', 'ASUS'] as $name) {
            Brand::firstOrCreate([
                'sub_item_id' => $laptop->id,
                'name' => $name,
            ]);
        }

        $keyboard = SubItem::firstOrCreate([
            'category_id' => $hardware->id,
            'name' => 'Keyboard',
        ]);

        foreach (['Logitech', 'Razer'] as $name) {
            Brand::firstOrCreate([
                'sub_item_id' => $keyboard->id,
                'name' => $name,
            ]);
        }

        SubItem::firstOrCreate([
            'category_id' => $software->id,
            'name' => 'Web',
        ]);

        $locations = [
            'Ruang Kerja 1',
            'Ruang Kerja 2',
            'Ruang Manager',
            'Ruang Server',
            'Ruang Meeting',
            'Lobby',
            'Gudang',
        ];

        foreach ($locations as $name) {
            Location::firstOrCreate(['name' => $name]);
        }
    }
}
