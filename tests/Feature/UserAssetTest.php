<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Location;
use App\Models\SparePart;
use App\Models\SubItem;
use App\Models\Ticket;
use App\Models\User;
use App\Models\UserAsset;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserAssetTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $email = 'user@test.test'): User
    {
        return User::factory()->create(['role' => 'user', 'email' => $email]);
    }

    private function catalog(): array
    {
        $category = Category::create([
            'name' => 'Hardware',
            'slug' => 'hardware-'.uniqid(),
        ]);
        $subItem = SubItem::create(['category_id' => $category->id, 'name' => 'Laptop']);
        $brand = Brand::create(['sub_item_id' => $subItem->id, 'name' => 'ThinkPad']);
        $location = Location::create(['name' => 'Ruang Kerja 1']);

        return compact('category', 'subItem', 'brand', 'location');
    }

    private function makeAsset(User $user, array $attributes = []): UserAsset
    {
        $catalog = $this->catalog();

        return UserAsset::create(array_merge([
            'user_id' => $user->id,
            'type' => UserAsset::TYPE_HARDWARE,
            'name' => 'Laptop ThinkPad X270',
            'identifier' => 'THINK-X270-001',
            'category_id' => $catalog['category']->id,
            'sub_item_id' => $catalog['subItem']->id,
            'brand_id' => $catalog['brand']->id,
            'location_id' => $catalog['location']->id,
            'is_active' => true,
        ], $attributes));
    }

    private function makeSparePart(UserAsset $asset): SparePart
    {
        return SparePart::create([
            'sub_item_id' => $asset->sub_item_id,
            'name' => 'Harddisk',
            'stock' => 10,
            'is_active' => true,
        ]);
    }

    public function test_admin_can_register_asset_for_user(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = $this->makeUser();
        $catalog = $this->catalog();

        $this->actingAs($admin)
            ->post(route('admin.user-assets.store'), [
                'user_id' => $user->id,
                'type' => UserAsset::TYPE_HARDWARE,
                'name' => 'Laptop ThinkPad X270',
                'category_id' => $catalog['category']->id,
                'sub_item_id' => $catalog['subItem']->id,
                'brand_id' => $catalog['brand']->id,
                'location_id' => $catalog['location']->id,
            ])
            ->assertRedirect(route('admin.user-assets.index'))
            ->assertSessionHas('success');

        $asset = UserAsset::firstOrFail();
        $this->assertSame($user->id, $asset->user_id);
        $this->assertSame('Laptop ThinkPad', $asset->name);
        $this->assertMatchesRegularExpression('/^AST-[A-Z0-9]{8}$/', $asset->identifier);
        $this->assertTrue($asset->is_active);
    }

    public function test_updating_asset_regenerates_name_from_taxonomy(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = $this->makeUser();
        $asset = $this->makeAsset($user);
        $newBrand = Brand::create([
            'sub_item_id' => $asset->sub_item_id,
            'name' => 'ASUS',
        ]);

        $this->actingAs($admin)
            ->put(route('admin.user-assets.update', $asset), [
                'user_id' => $user->id,
                'type' => UserAsset::TYPE_HARDWARE,
                'category_id' => $asset->category_id,
                'sub_item_id' => $asset->sub_item_id,
                'brand_id' => $newBrand->id,
                'location_id' => $asset->location_id,
            ])
            ->assertRedirect(route('admin.user-assets.index'));

        $this->assertSame('Laptop ASUS', $asset->fresh()->name);
    }

    public function test_admin_asset_form_prefills_readonly_identifier_without_active_toggle(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.user-assets.create'))
            ->assertOk()
            ->assertSee('Identitas Aset (otomatis)')
            ->assertSee('Nama aset diisi otomatis')
            ->assertSee('readonly', false)
            ->assertSee('onSubItemChange')
            ->assertDontSee('name="name"')
            ->assertDontSee('Aset aktif (bisa dipilih saat membuat tiket)');
    }

    public function test_admin_brand_endpoint_returns_brands_for_selected_sub_item(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $catalog = $this->catalog();

        $this->actingAs($admin)
            ->get(route('admin.user-assets.brands', ['sub_item_id' => $catalog['subItem']->id]))
            ->assertOk()
            ->assertJsonFragment([
                'id' => $catalog['brand']->id,
                'name' => 'ThinkPad',
            ]);
    }

    public function test_create_page_shows_registered_asset(): void
    {
        $user = $this->makeUser();
        $asset = $this->makeAsset($user);

        $this->actingAs($user)
            ->get(route('user.tickets.create'))
            ->assertOk()
            ->assertSee('Aset Anda yang Terdaftar')
            ->assertSee($asset->name)
            ->assertSee($asset->identifier);
    }

    public function test_create_page_has_no_taxonomy_selectors(): void
    {
        $user = $this->makeUser();
        $this->makeAsset($user);

        $this->actingAs($user)
            ->get(route('user.tickets.create'))
            ->assertOk()
            ->assertDontSee('name="category_id"')
            ->assertDontSee('name="location_id"')
            ->assertDontSee('Lapor untuk aset lain');
    }

    public function test_create_page_without_assets_shows_actionable_empty_state(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)
            ->get(route('user.tickets.create'))
            ->assertOk()
            ->assertSee('Belum ada aset terdaftar atas nama Anda')
            ->assertSee('Lihat Daftar Tiket')
            ->assertDontSee('Kirim Tiket');
    }

    public function test_create_page_with_active_ticket_does_not_render_asset_form_script(): void
    {
        $user = $this->makeUser();
        $asset = $this->makeAsset($user);
        $part = $this->makeSparePart($asset);

        $this->actingAs($user)
            ->post(route('user.tickets.store'), [
                'user_asset_id' => $asset->id,
                'damaged_spare_part_id' => $part->id,
                'description' => 'Layar berkedip saat dinyalakan.',
            ])
            ->assertRedirect();

        $this->actingAs($user)
            ->get(route('user.tickets.create'))
            ->assertOk()
            ->assertSee('Anda memiliki tiket yang sedang diproses')
            ->assertDontSee('function ticketForm()');
    }

    public function test_ticket_from_registered_asset_skips_cascade_selection(): void
    {
        $user = $this->makeUser();
        $asset = $this->makeAsset($user);
        $part = $this->makeSparePart($asset);

        $this->actingAs($user)
            ->post(route('user.tickets.store'), [
                'user_asset_id' => $asset->id,
                'damaged_spare_part_id' => $part->id,
                'description' => 'Layar berkedip saat dinyalakan.',
            ])
            ->assertRedirect();

        $ticket = Ticket::firstOrFail();
        $this->assertSame($asset->id, $ticket->user_asset_id);
        $this->assertSame($asset->name, $ticket->asset_name);
        $this->assertSame($asset->identifier, $ticket->asset_identifier);
        $this->assertSame($asset->category_id, $ticket->category_id);
        $this->assertStringContainsString('Laptop ThinkPad X270', $ticket->subject);
        $this->assertStringContainsString('THINK-X270-001', $ticket->subject);
    }

    public function test_ticket_detail_shows_taxonomy_once_without_registered_asset_panel(): void
    {
        $user = $this->makeUser();
        $asset = $this->makeAsset($user);
        $part = $this->makeSparePart($asset);

        $this->actingAs($user)
            ->post(route('user.tickets.store'), [
                'user_asset_id' => $asset->id,
                'damaged_spare_part_id' => $part->id,
                'description' => 'Layar berkedip saat dinyalakan.',
            ])
            ->assertRedirect();

        $ticket = Ticket::firstOrFail();

        $this->actingAs($user)
            ->get(route('user.tickets.show', $ticket))
            ->assertOk()
            ->assertSee($asset->category->name)
            ->assertSee($asset->subItem->name)
            ->assertSee($asset->brand->name)
            ->assertSee($asset->location->name)
            ->assertDontSee('Aset Terdaftar');
    }

    public function test_ticket_from_web_asset_without_brand(): void
    {
        $user = $this->makeUser();
        $software = Category::create([
            'name' => 'Software',
            'slug' => 'software-'.uniqid(),
        ]);
        $web = SubItem::create(['category_id' => $software->id, 'name' => 'Web']);
        $asset = UserAsset::create([
            'user_id' => $user->id,
            'type' => UserAsset::TYPE_SOFTWARE,
            'name' => 'Web Internal',
            'identifier' => 'WEB-INTERNAL-001',
            'category_id' => $software->id,
            'sub_item_id' => $web->id,
            'brand_id' => null,
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->post(route('user.tickets.store'), [
                'user_asset_id' => $asset->id,
                'description' => 'Halaman web tidak bisa diakses.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('tickets', [
            'user_asset_id' => $asset->id,
            'category_id' => $software->id,
            'sub_item_id' => $web->id,
            'brand_id' => null,
        ]);
    }

    public function test_user_cannot_use_another_users_asset(): void
    {
        $user = $this->makeUser('a@test.test');
        $otherUser = $this->makeUser('b@test.test');
        $asset = $this->makeAsset($otherUser);

        $this->actingAs($user)
            ->post(route('user.tickets.store'), [
                'user_asset_id' => $asset->id,
                'description' => 'Mencoba memakai aset orang lain.',
            ])
            ->assertSessionHasErrors('user_asset_id');

        $this->assertDatabaseCount('tickets', 0);
    }

    public function test_inactive_asset_cannot_be_used(): void
    {
        $user = $this->makeUser();
        $asset = $this->makeAsset($user, ['is_active' => false]);

        $this->actingAs($user)
            ->post(route('user.tickets.store'), [
                'user_asset_id' => $asset->id,
                'description' => 'Aset sudah dinonaktifkan.',
            ])
            ->assertSessionHasErrors('user_asset_id');

        $this->assertDatabaseCount('tickets', 0);
    }

    public function test_ticket_requires_registered_asset(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)
            ->post(route('user.tickets.store'), [
                'description' => 'Perangkat belum terdaftar.',
            ])
            ->assertSessionHasErrors('user_asset_id');

        $this->assertDatabaseCount('tickets', 0);
    }

    public function test_admin_asset_pages_render(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $asset = $this->makeAsset($this->makeUser());

        $this->actingAs($admin)
            ->get(route('admin.user-assets.index'))
            ->assertOk()
            ->assertSee($asset->name);

        $this->actingAs($admin)
            ->get(route('admin.user-assets.create'))
            ->assertOk();

        $this->actingAs($admin)
            ->get(route('admin.user-assets.edit', $asset))
            ->assertOk();
    }

    public function test_asset_info_appears_on_ticket_details(): void
    {
        $user = $this->makeUser();
        $asset = $this->makeAsset($user);
        $part = $this->makeSparePart($asset);
        $admin = User::factory()->create(['role' => 'admin']);
        $technician = User::factory()->create([
            'role' => 'technician',
            'technician_status' => 'ready',
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->post(route('user.tickets.store'), [
                'user_asset_id' => $asset->id,
                'damaged_spare_part_id' => $part->id,
                'description' => 'Layar berkedip saat dinyalakan.',
            ])
            ->assertRedirect();

        $ticket = Ticket::firstOrFail();
        $ticket->update([
            'status' => 'on_progress',
            'assigned_to' => $technician->id,
        ]);

        $this->actingAs($user)
            ->get(route('user.tickets.show', $ticket))
            ->assertOk()
            ->assertSee($asset->identifier);

        $this->actingAs($admin)
            ->get(route('admin.tickets.show', $ticket))
            ->assertOk()
            ->assertSee($asset->identifier);

        $this->actingAs($technician)
            ->get(route('technician.tickets.show', $ticket))
            ->assertOk()
            ->assertSee($asset->identifier);
    }

    public function test_admin_asset_form_rejects_mismatched_brand(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = $this->makeUser();
        $catalog = $this->catalog();
        $otherSubItem = SubItem::create([
            'category_id' => $catalog['category']->id,
            'name' => 'Printer',
        ]);
        $otherBrand = Brand::create([
            'sub_item_id' => $otherSubItem->id,
            'name' => 'Epson',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.user-assets.store'), [
                'user_id' => $user->id,
                'type' => UserAsset::TYPE_HARDWARE,
                'name' => 'Laptop Salah Merek',
                'category_id' => $catalog['category']->id,
                'sub_item_id' => $catalog['subItem']->id,
                'brand_id' => $otherBrand->id,
                'is_active' => 1,
            ])
            ->assertSessionHasErrors('brand_id');

        $this->assertDatabaseCount('user_assets', 0);
    }
}
