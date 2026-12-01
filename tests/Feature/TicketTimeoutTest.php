<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Location;
use App\Models\Setting;
use App\Models\SubItem;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketTimeoutTest extends TestCase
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
        $category = Category::create(['name' => 'Elektronik', 'slug' => 'elektronik-'.uniqid()]);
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

    public function test_assign_starts_response_deadline_from_setting(): void
    {
        Setting::set(Setting::ASSIGNMENT_TIMEOUT_MINUTES, 30);
        $admin = $this->makeAdmin();
        $owner = User::factory()->create(['role' => 'user']);
        $technician = $this->makeTechnician();
        $ticket = $this->makeTicket($owner);

        $this->actingAs($admin)
            ->post(route('admin.tickets.assign', $ticket), ['assigned_to' => $technician->id])
            ->assertRedirect();

        $ticket->refresh();
        $this->assertNotNull($ticket->assigned_at);
        $this->assertNotNull($ticket->response_due_at);
        $seconds = $ticket->response_due_at->getTimestamp() - now()->getTimestamp();
        $this->assertGreaterThanOrEqual(29 * 60, $seconds);
        $this->assertLessThanOrEqual(30 * 60, $seconds);
    }

    public function test_starting_work_stops_response_deadline(): void
    {
        $owner = User::factory()->create(['role' => 'user']);
        $technician = $this->makeTechnician(['technician_status' => 'on_progress']);
        $ticket = $this->makeTicket($owner, [
            'status' => 'on_progress',
            'assigned_to' => $technician->id,
            'response_due_at' => now()->addMinutes(30),
        ]);

        $this->actingAs($technician)
            ->post(route('technician.tickets.start', $ticket))
            ->assertSessionHas('success');

        $ticket->refresh();
        $this->assertNotNull($ticket->started_at);
        $this->assertNull($ticket->response_due_at);
    }

    public function test_technician_reply_stops_response_deadline(): void
    {
        $owner = User::factory()->create(['role' => 'user']);
        $technician = $this->makeTechnician(['technician_status' => 'on_progress']);
        $ticket = $this->makeTicket($owner, [
            'status' => 'on_progress',
            'assigned_to' => $technician->id,
            'response_due_at' => now()->addMinutes(30),
        ]);

        $this->actingAs($technician)
            ->post(route('technician.tickets.reply', $ticket), ['message' => 'Sedang saya cek.'])
            ->assertSessionHas('success');

        $this->assertNull($ticket->fresh()->response_due_at);
    }

    public function test_overdue_ticket_returns_to_admin_and_frees_technician(): void
    {
        $owner = User::factory()->create(['role' => 'user']);
        $technician = $this->makeTechnician(['technician_status' => 'on_progress']);
        $ticket = $this->makeTicket($owner, [
            'status' => 'on_progress',
            'assigned_to' => $technician->id,
            'assigned_at' => now()->subHour(),
            'response_due_at' => now()->subMinute(),
        ]);

        $this->artisan('tickets:expire-assignments')->assertSuccessful();

        $ticket->refresh();
        $this->assertSame('pending', $ticket->status);
        $this->assertNull($ticket->assigned_to);
        $this->assertNull($ticket->response_due_at);
        $this->assertNotNull($ticket->last_timeout_at);
        $this->assertSame(1, $ticket->timeout_count);
        $this->assertSame('ready', $technician->fresh()->technician_status);
    }

    public function test_command_ignores_ticket_waiting_for_admin_approval(): void
    {
        $owner = User::factory()->create(['role' => 'user']);
        $technician = $this->makeTechnician(['technician_status' => 'on_progress']);
        $ticket = $this->makeTicket($owner, [
            'status' => 'on_progress',
            'assigned_to' => $technician->id,
            'response_due_at' => now()->subMinute(),
            'waiting_approval' => true,
        ]);

        $this->artisan('tickets:expire-assignments')->assertSuccessful();

        $ticket->refresh();
        $this->assertSame('on_progress', $ticket->status);
        $this->assertSame($technician->id, $ticket->assigned_to);
        $this->assertSame('on_progress', $technician->fresh()->technician_status);
    }

    public function test_technician_stays_busy_when_another_active_ticket_exists(): void
    {
        $owner = User::factory()->create(['role' => 'user']);
        $technician = $this->makeTechnician(['technician_status' => 'on_progress']);
        $overdue = $this->makeTicket($owner, [
            'status' => 'on_progress',
            'assigned_to' => $technician->id,
            'response_due_at' => now()->subMinute(),
        ]);
        $this->makeTicket($owner, [
            'status' => 'on_progress',
            'assigned_to' => $technician->id,
            'response_due_at' => now()->addMinutes(30),
        ]);

        $this->artisan('tickets:expire-assignments')->assertSuccessful();

        $this->assertSame('pending', $overdue->fresh()->status);
        $this->assertSame('on_progress', $technician->fresh()->technician_status);
    }

    public function test_admin_can_update_timeout_setting(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)
            ->put(route('admin.settings.update'), ['assignment_timeout_minutes' => 45])
            ->assertSessionHas('success');

        $this->assertSame(45, Setting::assignmentTimeoutMinutes());
    }

    public function test_timeout_setting_rejects_invalid_value(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)
            ->put(route('admin.settings.update'), ['assignment_timeout_minutes' => 0])
            ->assertSessionHasErrors('assignment_timeout_minutes');

        $this->assertSame(
            Setting::DEFAULT_ASSIGNMENT_TIMEOUT_MINUTES,
            Setting::assignmentTimeoutMinutes(),
        );
    }
}
