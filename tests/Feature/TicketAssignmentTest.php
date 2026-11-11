<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Location;
use App\Models\SubItem;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class TicketAssignmentTest extends TestCase
{
    use RefreshDatabase;

    private function makeAdmin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function makeTechnician(array $attributes = []): User
    {
        return User::factory()->create(array_merge([
            'role' => 'technician',
            'technician_status' => 'ready',
            'is_active' => true,
        ], $attributes));
    }

    private function makeTicket(User $owner, array $attributes = []): Ticket
    {
        $category = Category::create(['name' => 'Elektronik', 'slug' => 'elektronik']);
        $subItem = SubItem::create(['category_id' => $category->id, 'name' => 'Laptop']);
        $brand = Brand::create(['sub_item_id' => $subItem->id, 'name' => 'Probook']);
        $location = Location::create(['name' => 'Lab 1']);

        return Ticket::create(array_merge([
            'user_id' => $owner->id,
            'category_id' => $category->id,
            'sub_item_id' => $subItem->id,
            'brand_id' => $brand->id,
            'location_id' => $location->id,
            'subject' => 'Laptop Probook - Lab 1',
            'description' => 'Layar berkedip saat dinyalakan',
            'status' => 'pending',
            'attachment' => 'tickets/foto.png',
        ], $attributes));
    }

    public function test_assign_sets_ticket_on_progress_and_technician_busy(): void
    {
        $admin = $this->makeAdmin();
        $owner = User::factory()->create(['role' => 'user']);
        $technician = $this->makeTechnician();
        $ticket = $this->makeTicket($owner);

        $this->actingAs($admin)
            ->post(route('admin.tickets.assign', $ticket), [
                'assigned_to' => $technician->id,
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $ticket->refresh();
        $this->assertSame('on_progress', $ticket->status);
        $this->assertSame($technician->id, $ticket->assigned_to);
        $this->assertNull($ticket->started_at);

        $this->assertSame('on_progress', $technician->fresh()->technician_status);
    }

    public function test_assign_blocked_when_technician_is_busy(): void
    {
        $admin = $this->makeAdmin();
        $owner = User::factory()->create(['role' => 'user']);
        $technician = $this->makeTechnician(['technician_status' => 'on_progress']);
        $ticket = $this->makeTicket($owner);

        $this->actingAs($admin)
            ->post(route('admin.tickets.assign', $ticket), [
                'assigned_to' => $technician->id,
            ])
            ->assertSessionHas('error');

        $ticket->refresh();
        $this->assertSame('pending', $ticket->status);
        $this->assertNull($ticket->assigned_to);
    }

    public function test_start_only_records_started_at(): void
    {
        $owner = User::factory()->create(['role' => 'user']);
        $technician = $this->makeTechnician(['technician_status' => 'on_progress']);
        $ticket = $this->makeTicket($owner, [
            'status' => 'on_progress',
            'assigned_to' => $technician->id,
        ]);

        $this->actingAs($technician)
            ->post(route('technician.tickets.start', $ticket))
            ->assertRedirect()
            ->assertSessionHas('success');

        $ticket->refresh();
        $this->assertNotNull($ticket->started_at);
        $this->assertSame('on_progress', $ticket->status);
        $this->assertSame('on_progress', $technician->fresh()->technician_status);
    }

    public function test_technician_cannot_resolve_before_starting(): void
    {
        $owner = User::factory()->create(['role' => 'user']);
        $technician = $this->makeTechnician(['technician_status' => 'on_progress']);
        $ticket = $this->makeTicket($owner, [
            'status' => 'on_progress',
            'assigned_to' => $technician->id,
        ]);

        $this->actingAs($technician)
            ->post(route('technician.tickets.resolve', $ticket), [
                'proof_attachment' => UploadedFile::fake()->image('bukti.png')->size(100),
            ])
            ->assertSessionHas('error');

        $this->assertFalse((bool) $ticket->fresh()->waiting_approval);
    }
}
