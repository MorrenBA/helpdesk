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
        $jaringan = Category::where('name', 'Jaringan')->first();
        $akun = Category::where('name', 'Akun & Akses')->first();

        if ($hardware) {
            $laptop = SubItem::create(['category_id' => $hardware->id, 'name' => 'Laptop']);
            Brand::create(['sub_item_id' => $laptop->id, 'name' => 'Lenovo Thinkpad']);
            Brand::create(['sub_item_id' => $laptop->id, 'name' => 'ASUS']);
            Brand::create(['sub_item_id' => $laptop->id, 'name' => 'HP']);
            Brand::create(['sub_item_id' => $laptop->id, 'name' => 'Dell']);

            $pc = SubItem::create(['category_id' => $hardware->id, 'name' => 'PC Desktop']);
            Brand::create(['sub_item_id' => $pc->id, 'name' => 'Lenovo']);
            Brand::create(['sub_item_id' => $pc->id, 'name' => 'HP']);
            Brand::create(['sub_item_id' => $pc->id, 'name' => 'Dell']);

            $printer = SubItem::create(['category_id' => $hardware->id, 'name' => 'Printer']);
            Brand::create(['sub_item_id' => $printer->id, 'name' => 'Epson']);
            Brand::create(['sub_item_id' => $printer->id, 'name' => 'Canon']);
            Brand::create(['sub_item_id' => $printer->id, 'name' => 'HP']);

            $mouse = SubItem::create(['category_id' => $hardware->id, 'name' => 'Mouse']);
            Brand::create(['sub_item_id' => $mouse->id, 'name' => 'Logitech']);
            Brand::create(['sub_item_id' => $mouse->id, 'name' => 'Razer']);

            $keyboard = SubItem::create(['category_id' => $hardware->id, 'name' => 'Keyboard']);
            Brand::create(['sub_item_id' => $keyboard->id, 'name' => 'Logitech']);
            Brand::create(['sub_item_id' => $keyboard->id, 'name' => 'Mechanical']);

            $monitor = SubItem::create(['category_id' => $hardware->id, 'name' => 'Monitor']);
            Brand::create(['sub_item_id' => $monitor->id, 'name' => 'Samsung']);
            Brand::create(['sub_item_id' => $monitor->id, 'name' => 'LG']);
            Brand::create(['sub_item_id' => $monitor->id, 'name' => 'ASUS']);
        }

        if ($software) {
            $os = SubItem::create(['category_id' => $software->id, 'name' => 'Operating System']);
            Brand::create(['sub_item_id' => $os->id, 'name' => 'Windows 10']);
            Brand::create(['sub_item_id' => $os->id, 'name' => 'Windows 11']);
            Brand::create(['sub_item_id' => $os->id, 'name' => 'macOS']);

            $office = SubItem::create(['category_id' => $software->id, 'name' => 'Microsoft Office']);
            Brand::create(['sub_item_id' => $office->id, 'name' => 'Microsoft 365']);
            Brand::create(['sub_item_id' => $office->id, 'name' => 'Office 2019']);

            $app = SubItem::create(['category_id' => $software->id, 'name' => 'Aplikasi Lainnya']);
            Brand::create(['sub_item_id' => $app->id, 'name' => 'Google Chrome']);
            Brand::create(['sub_item_id' => $app->id, 'name' => 'Mozilla Firefox']);
        }

        if ($jaringan) {
            $wifi = SubItem::create(['category_id' => $jaringan->id, 'name' => 'WiFi']);
            Brand::create(['sub_item_id' => $wifi->id, 'name' => 'TP-Link']);
            Brand::create(['sub_item_id' => $wifi->id, 'name' => 'MikroTik']);

            $vpn = SubItem::create(['category_id' => $jaringan->id, 'name' => 'VPN']);
            Brand::create(['sub_item_id' => $vpn->id, 'name' => 'VPN Kantor']);
            Brand::create(['sub_item_id' => $vpn->id, 'name' => 'Remote Desktop']);

            $email = SubItem::create(['category_id' => $jaringan->id, 'name' => 'Email']);
            Brand::create(['sub_item_id' => $email->id, 'name' => 'SMTP']);
            Brand::create(['sub_item_id' => $email->id, 'name' => 'IMAP/POP3']);
        }

        if ($akun) {
            $akunSub = SubItem::create(['category_id' => $akun->id, 'name' => 'Akun Sistem']);
            Brand::create(['sub_item_id' => $akunSub->id, 'name' => 'Windows Account']);
            Brand::create(['sub_item_id' => $akunSub->id, 'name' => 'Email Account']);

            $akses = SubItem::create(['category_id' => $akun->id, 'name' => 'Hak Akses']);
            Brand::create(['sub_item_id' => $akses->id, 'name' => 'Permission']);
            Brand::create(['sub_item_id' => $akses->id, 'name' => 'Role']);
        }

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
            Location::create(['name' => $name]);
        }
    }
}
