<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Location;
use App\Models\SubItem;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class TechnicianManagementTest extends TestCase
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

    private function makeAssignedTicket(User $owner, User $technician): Ticket
    {
        $category = Category::create(['name' => 'Elektronik', 'slug' => 'elektronik']);
        $subItem = SubItem::create(['category_id' => $category->id, 'name' => 'Laptop']);
        $brand = Brand::create(['sub_item_id' => $subItem->id, 'name' => 'Probook']);
        $location = Location::create(['name' => 'Lab 1']);

        return Ticket::create([
            'user_id' => $owner->id,
            'category_id' => $category->id,
            'sub_item_id' => $subItem->id,
            'brand_id' => $brand->id,
            'location_id' => $location->id,
            'assigned_to' => $technician->id,
            'subject' => 'Laptop Probook - Lab 1',
            'description' => 'Layar berkedip',
            'status' => 'on_progress',
            'attachment' => 'tickets/foto.png',
        ]);
    }

    public function test_admin_can_view_technicians_list(): void
    {
        $admin = $this->makeAdmin();
        $technician = $this->makeTechnician();

        $this->actingAs($admin)
            ->get(route('admin.technicians.index'))
            ->assertOk()
            ->assertSee($technician->name)
            ->assertSee($technician->email);
    }

    public function test_admin_can_view_create_technician_form(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)
            ->get(route('admin.technicians.create'))
            ->assertOk()
            ->assertSee('Tambah Teknisi Baru')
            ->assertSee('Kata Sandi Sementara');
    }

    public function test_admin_can_view_edit_technician_form(): void
    {
        $admin = $this->makeAdmin();
        $technician = $this->makeTechnician();

        $this->actingAs($admin)
            ->get(route('admin.technicians.edit', $technician))
            ->assertOk()
            ->assertSee($technician->name)
            ->assertSee('Edit Teknisi');
    }

    public function test_admin_can_create_technician(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)
            ->post(route('admin.technicians.store'), [
                'name' => 'Budi Santoso',
                'email' => 'budi@lab.ac.id',
                'password' => 'techpass-123',
            ])
            ->assertRedirect(route('admin.technicians.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'email' => 'budi@lab.ac.id',
            'role' => 'technician',
            'technician_status' => 'ready',
            'is_active' => true,
        ]);

        $technician = User::where('email', 'budi@lab.ac.id')->first();
        $this->assertNotSame('techpass-123', $technician->password);
        $this->assertTrue(Hash::check('techpass-123', $technician->password));
        $this->assertNotNull($technician->email_verified_at);
    }

    public function test_technician_email_must_be_unique(): void
    {
        $admin = $this->makeAdmin();
        $this->makeTechnician(['email' => 'budi@lab.ac.id']);

        $this->actingAs($admin)
            ->post(route('admin.technicians.store'), [
                'name' => 'Budi Jagoan',
                'email' => 'budi@lab.ac.id',
                'password' => 'techpass-123',
            ])
            ->assertSessionHasErrors('email');
    }

    public function test_technician_password_is_required_on_create(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)
            ->post(route('admin.technicians.store'), [
                'name' => 'Budi Santoso',
                'email' => 'budi@lab.ac.id',
                'password' => '',
            ])
            ->assertSessionHasErrors('password');
    }

    public function test_public_registration_always_creates_user_role(): void
    {
        $this->post(route('register'), [
            'name' => 'Orang Biasa',
            'email' => 'orang@mail.ac.id',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'technician',
        ])->assertRedirect();

        $this->assertDatabaseHas('users', [
            'email' => 'orang@mail.ac.id',
            'role' => 'user',
        ]);
    }

    public function test_active_technician_can_login(): void
    {
        $this->makeTechnician([
            'email' => 'jago@lab.ac.id',
            'password' => 'techpass-123',
        ]);

        $this->post(route('login'), [
            'email' => 'jago@lab.ac.id',
            'password' => 'techpass-123',
        ]);

        $this->assertAuthenticated();
    }

    public function test_deactivated_technician_cannot_login(): void
    {
        $this->makeTechnician([
            'email' => 'nonaktif@lab.ac.id',
            'password' => 'techpass-123',
            'is_active' => false,
        ]);

        $this->post(route('login'), [
            'email' => 'nonaktif@lab.ac.id',
            'password' => 'techpass-123',
        ])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_admin_can_deactivate_technician(): void
    {
        $admin = $this->makeAdmin();
        $technician = $this->makeTechnician();

        $this->actingAs($admin)
            ->patch(route('admin.technicians.toggle-active', $technician))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertFalse($technician->fresh()->is_active);
    }

    public function test_admin_can_reactivate_technician(): void
    {
        $admin = $this->makeAdmin();
        $technician = $this->makeTechnician(['is_active' => false]);

        $this->actingAs($admin)
            ->patch(route('admin.technicians.toggle-active', $technician))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertTrue($technician->fresh()->is_active);
    }

    public function test_admin_cannot_deactivate_technician_with_active_tickets(): void
    {
        $admin = $this->makeAdmin();
        $owner = User::factory()->create(['role' => 'user']);
        $technician = $this->makeTechnician();
        $this->makeAssignedTicket($owner, $technician);

        $this->actingAs($admin)
            ->patch(route('admin.technicians.toggle-active', $technician))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertTrue($technician->fresh()->is_active);
    }

    public function test_admin_can_edit_technician_without_changing_password(): void
    {
        $admin = $this->makeAdmin();
        $technician = $this->makeTechnician(['password' => 'oldpass-123']);
        $oldPassword = $technician->password;

        $this->actingAs($admin)
            ->put(route('admin.technicians.update', $technician), [
                'name' => 'Budi Santoso Baru',
                'email' => 'baru@lab.ac.id',
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.technicians.index'))
            ->assertSessionHas('success');

        $technician->refresh();
        $this->assertSame('Budi Santoso Baru', $technician->name);
        $this->assertSame('baru@lab.ac.id', $technician->email);
        $this->assertTrue($technician->is_active);
        $this->assertSame($oldPassword, $technician->password);
    }

    public function test_admin_can_change_technician_password(): void
    {
        $admin = $this->makeAdmin();
        $technician = $this->makeTechnician(['password' => 'oldpass-123']);

        $this->actingAs($admin)
            ->put(route('admin.technicians.update', $technician), [
                'name' => $technician->name,
                'email' => $technician->email,
                'password' => 'newpass-456',
                'is_active' => 1,
            ])
            ->assertRedirect();

        $technician->refresh();
        $this->assertTrue(Hash::check('newpass-456', $technician->password));
    }

    public function test_edit_can_deactivate_technician(): void
    {
        $admin = $this->makeAdmin();
        $technician = $this->makeTechnician();

        $this->actingAs($admin)
            ->put(route('admin.technicians.update', $technician), [
                'name' => $technician->name,
                'email' => $technician->email,
                'is_active' => 0,
            ])
            ->assertRedirect();

        $this->assertFalse($technician->fresh()->is_active);
    }

    public function test_guest_cannot_access_technician_management(): void
    {
        $this->get(route('admin.technicians.index'))
            ->assertRedirect(route('login'));
    }

    public function test_non_admin_cannot_access_technician_management(): void
    {
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->get(route('admin.technicians.index'))
            ->assertForbidden();
    }

    public function test_technician_cannot_access_technician_management(): void
    {
        $technician = $this->makeTechnician();

        $this->actingAs($technician)
            ->post(route('admin.technicians.store'), [
                'name' => 'Hacker',
                'email' => 'hacker@lab.ac.id',
                'password' => 'techpass-123',
            ])
            ->assertForbidden();
    }
}