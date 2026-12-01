<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\SparePart;
use App\Models\SubItem;
use Illuminate\Database\Seeder;

class SparePartSeeder extends Seeder
{
    public function run(): void
    {
        $hardware = Category::where('name', 'Hardware')->first();

        if (! $hardware) {
            return;
        }

        $laptop = SubItem::where('category_id', $hardware->id)
            ->where('name', 'Laptop')
            ->first();

        if (! $laptop) {
            return;
        }

        $parts = [
            ['name' => 'Harddisk', 'stock' => 10],
            ['name' => 'RAM', 'stock' => 12],
            ['name' => 'LCD', 'stock' => 5],
            ['name' => 'Keyboard Laptop', 'stock' => 8],
            ['name' => 'Baterai', 'stock' => 6],
            ['name' => 'Kipas', 'stock' => 7],
        ];

        foreach ($parts as $part) {
            SparePart::firstOrCreate(
                ['sub_item_id' => $laptop->id, 'name' => $part['name']],
                ['stock' => $part['stock'], 'is_active' => true],
            );
        }
    }
}
