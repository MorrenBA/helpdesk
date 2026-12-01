<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Location;
use App\Models\SparePart;
use App\Models\SparePartRequest;
use App\Models\SubItem;
use App\Models\Ticket;
use App\Models\User;
use App\Models\UserAsset;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SparePartWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private function makeAdmin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function makeTechnician(): User
    {
        return User::factory()->create([
            'role' => 'technician',
            'technician_status' => 'on_progress',
            'is_active' => true,
        ]);
    }

    private function makeUser(): User
    {
        return User::factory()->create(['role' => 'user']);
    }

    private function laptopCatalog(): array
    {
        $category = Category::create(['name' => 'Hardware', 'slug' => 'hardware-'.uniqid()]);
        $subItem = SubItem::create(['category_id' => $category->id, 'name' => 'Laptop']);
        $brand = Brand::create(['sub_item_id' => $subItem->id, 'name' => 'ThinkPad']);
        $location = Location::create(['name' => 'Lab 1']);

        return compact('category', 'subItem', 'brand', 'location');
    }

    private function makeAsset(User $user, array $catalog): UserAsset
    {
        return UserAsset::create([
            'user_id' => $user->id,
            'type' => UserAsset::TYPE_HARDWARE,
            'name' => 'Laptop ThinkPad',
            'identifier' => 'AST-12345678',
            'category_id' => $catalog['category']->id,
            'sub_item_id' => $catalog['subItem']->id,
            'brand_id' => $catalog['brand']->id,
            'location_id' => $catalog['location']->id,
            'is_active' => true,
        ]);
    }

    private function makePart(array $catalog, int $stock = 10): SparePart
    {
        return SparePart::create([
            'sub_item_id' => $catalog['subItem']->id,
            'name' => 'Harddisk',
            'stock' => $stock,
            'is_active' => true,
        ]);
    }

    private function makeTicket(User $owner, array $catalog, SparePart $part, array $attributes = []): Ticket
    {
        return Ticket::create(array_merge([
            'user_id' => $owner->id,
            'category_id' => $catalog['category']->id,
            'sub_item_id' => $catalog['subItem']->id,
            'brand_id' => $catalog['brand']->id,
            'location_id' => $catalog['location']->id,
            'subject' => 'Laptop ThinkPad - Lab 1',
            'description' => 'Laptop tidak menyala',
            'status' => 'pending',
            'damaged_spare_part_id' => $part->id,
            'damaged_part_name' => $part->name,
        ], $attributes));
    }

    public function test_user_creates_laptop_ticket_with_damaged_part(): void
    {
        $user = $this->makeUser();
        $catalog = $this->laptopCatalog();
        $asset = $this->makeAsset($user, $catalog);
        $part = $this->makePart($catalog);

        $this->actingAs($user)
            ->get(route('user.tickets.create'))
            ->assertOk()
            ->assertSee('Komponen yang Rusak');

        $this->actingAs($user)
            ->post(route('user.tickets.store'), [
                'user_asset_id' => $asset->id,
                'damaged_spare_part_id' => $part->id,
                'description' => 'Harddisk berbunyi klik-klik.',
            ])
            ->assertRedirect();

        $ticket = Ticket::firstOrFail();
        $this->assertSame($part->id, $ticket->damaged_spare_part_id);
        $this->assertSame('Harddisk', $ticket->damaged_part_name);
    }

    public function test_damaged_part_is_required_for_laptop_ticket(): void
    {
        $user = $this->makeUser();
        $catalog = $this->laptopCatalog();
        $asset = $this->makeAsset($user, $catalog);
        $this->makePart($catalog);

        $this->actingAs($user)
            ->post(route('user.tickets.store'), [
                'user_asset_id' => $asset->id,
                'description' => 'Laptop lambat.',
            ])
            ->assertSessionHasErrors('damaged_spare_part_id');

        $this->assertSame(0, Ticket::count());
    }

    public function test_technician_must_request_spare_part_before_starting(): void
    {
        $owner = $this->makeUser();
        $technician = $this->makeTechnician();
        $catalog = $this->laptopCatalog();
        $part = $this->makePart($catalog);
        $ticket = $this->makeTicket($owner, $catalog, $part, [
            'status' => 'on_progress',
            'assigned_to' => $technician->id,
            'response_due_at' => now()->addMinutes(30),
        ]);

        $this->actingAs($technician)
            ->post(route('technician.tickets.start', $ticket))
            ->assertSessionHas('error');

        $this->assertNull($ticket->fresh()->started_at);
        $this->assertSame(0, SparePartRequest::count());

        $this->actingAs($technician)
            ->post(route('technician.tickets.spare-parts.store', $ticket), [
                'spare_part_id' => $part->id,
                'quantity' => 1,
                'note' => 'Harddisk perlu diganti.',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $request = SparePartRequest::firstOrFail();
        $this->assertSame(SparePartRequest::STATUS_PENDING, $request->status);
        $this->assertSame($part->id, $request->spare_part_id);
        $this->assertNull($ticket->fresh()->response_due_at);

        $this->actingAs($technician)
            ->post(route('technician.tickets.start', $ticket))
            ->assertSessionHas('error');

        $this->assertNull($ticket->fresh()->started_at);
    }

    public function test_technician_cannot_request_more_than_available_stock(): void
    {
        $owner = $this->makeUser();
        $technician = $this->makeTechnician();
        $catalog = $this->laptopCatalog();
        $part = $this->makePart($catalog, 1);
        $ticket = $this->makeTicket($owner, $catalog, $part, [
            'status' => 'on_progress',
            'assigned_to' => $technician->id,
        ]);

        $this->actingAs($technician)
            ->post(route('technician.tickets.spare-parts.store', $ticket), [
                'spare_part_id' => $part->id,
                'quantity' => 2,
            ])
            ->assertSessionHasErrors('quantity');

        $this->assertSame(0, SparePartRequest::count());
    }

    public function test_admin_approves_request_deducts_stock_and_starts_ticket(): void
    {
        $admin = $this->makeAdmin();
        $owner = $this->makeUser();
        $technician = $this->makeTechnician();
        $catalog = $this->laptopCatalog();
        $part = $this->makePart($catalog, 5);
        $ticket = $this->makeTicket($owner, $catalog, $part, [
            'status' => 'on_progress',
            'assigned_to' => $technician->id,
        ]);
        $request = SparePartRequest::create([
            'ticket_id' => $ticket->id,
            'spare_part_id' => $part->id,
            'requested_by' => $technician->id,
            'quantity' => 2,
            'status' => SparePartRequest::STATUS_PENDING,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.tickets.spare-parts.approve', [$ticket, $request]))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertSame(3, $part->fresh()->stock);
        $this->assertSame(SparePartRequest::STATUS_APPROVED, $request->fresh()->status);
        $this->assertSame($admin->id, $request->fresh()->admin_id);
        $this->assertNotNull($request->fresh()->decided_at);
        $this->assertNotNull($ticket->fresh()->started_at);
        $this->assertNull($ticket->fresh()->response_due_at);
    }

    public function test_admin_rejects_request_and_resumes_sla(): void
    {
        $admin = $this->makeAdmin();
        $owner = $this->makeUser();
        $technician = $this->makeTechnician();
        $catalog = $this->laptopCatalog();
        $part = $this->makePart($catalog);
        $ticket = $this->makeTicket($owner, $catalog, $part, [
            'status' => 'on_progress',
            'assigned_to' => $technician->id,
            'response_due_at' => null,
        ]);
        $request = SparePartRequest::create([
            'ticket_id' => $ticket->id,
            'spare_part_id' => $part->id,
            'requested_by' => $technician->id,
            'quantity' => 1,
            'status' => SparePartRequest::STATUS_PENDING,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.tickets.spare-parts.reject', [$ticket, $request]), [
                'rejection_reason' => 'Stok sedang kosong.',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertSame(SparePartRequest::STATUS_REJECTED, $request->fresh()->status);
        $this->assertSame('Stok sedang kosong.', $request->fresh()->rejection_reason);
        $this->assertNotNull($ticket->fresh()->response_due_at);
        $this->assertNull($ticket->fresh()->started_at);
    }

    public function test_admin_can_manage_spare_part_catalog(): void
    {
        $admin = $this->makeAdmin();
        $catalog = $this->laptopCatalog();

        $this->actingAs($admin)
            ->get(route('admin.spare-parts.index'))
            ->assertOk()
            ->assertSee('Kelola Spare Part Laptop');

        $this->actingAs($admin)
            ->post(route('admin.spare-parts.store'), [
                'name' => 'Keyboard Laptop',
                'stock' => 7,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.spare-parts.index'))
            ->assertSessionHas('success');

        $part = SparePart::firstOrFail();
        $this->assertSame('Keyboard Laptop', $part->name);
        $this->assertSame(7, $part->stock);
        $this->assertTrue($part->is_active);
        $this->assertSame($catalog['subItem']->id, $part->sub_item_id);

        $this->actingAs($admin)
            ->put(route('admin.spare-parts.update', $part), [
                'name' => 'LCD Laptop',
                'stock' => 4,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.spare-parts.index'));

        $this->assertSame('LCD Laptop', $part->fresh()->name);
        $this->assertSame(4, $part->fresh()->stock);

        $this->actingAs($admin)
            ->delete(route('admin.spare-parts.destroy', $part))
            ->assertRedirect(route('admin.spare-parts.index'));

        $this->assertSame(0, SparePart::count());
    }
}
