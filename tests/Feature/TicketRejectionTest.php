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

class TicketRejectionTest extends TestCase
{
    use RefreshDatabase;

    private function makeAdmin(): User
    {
        return User::factory()->create(['role' => 'admin']);
    }

    private function makePlainUser(): User
    {
        return User::factory()->create(['role' => 'user']);
    }

    private function makeCategory(): Category
    {
        return Category::create([
            'name' => 'Elektronik',
            'slug' => 'elektronik',
        ]);
    }

    private function makeTicket(User $owner, array $attributes = []): Ticket
    {
        $category = $this->makeCategory();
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
            'attachment' => 'tickets/foto-lama.png',
        ], $attributes));
    }

    /*
    |--------------------------------------------------------------------------
    | Validasi foto saat user membuat tiket baru
    |--------------------------------------------------------------------------
    */

    public function test_new_ticket_requires_image_attachment_format(): void
    {
        $user = $this->makePlainUser();
        $category = $this->makeCategory();
        $subItem = SubItem::create(['category_id' => $category->id, 'name' => 'Printer']);
        $brand = Brand::create(['sub_item_id' => $subItem->id, 'name' => 'DeskJet']);
        $location = Location::create(['name' => 'Ruang Server']);

        $this->actingAs($user)
            ->post(route('user.tickets.store'), [
                'category_id' => $category->id,
                'sub_item_id' => $subItem->id,
                'brand_id' => $brand->id,
                'location_id' => $location->id,
                'description' => 'Printer tidak bisa mencetak',
                'attachment' => UploadedFile::fake()->create('dokumen.pdf', 200),
            ])
            ->assertSessionHasErrors('attachment');
    }

    public function test_new_ticket_accepts_image_attachment(): void
    {
        $user = $this->makePlainUser();
        $category = $this->makeCategory();
        $subItem = SubItem::create(['category_id' => $category->id, 'name' => 'Laptop']);
        $brand = Brand::create(['sub_item_id' => $subItem->id, 'name' => 'Probook']);
        $location = Location::create(['name' => 'Lab 2']);

        $this->actingAs($user)
            ->post(route('user.tickets.store'), [
                'category_id' => $category->id,
                'sub_item_id' => $subItem->id,
                'brand_id' => $brand->id,
                'location_id' => $location->id,
                'description' => 'Baterai cepat habis',
                'attachment' => UploadedFile::fake()->image('foto.png')->size(100),
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('tickets', [
            'user_id' => $user->id,
            'status' => 'pending',
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Admin menolak tiket baru (pending -> rejected)
    |--------------------------------------------------------------------------
    */

    public function test_admin_show_renders_rejection_submit_button(): void
    {
        $admin = $this->makeAdmin();
        $user = $this->makePlainUser();
        $ticket = $this->makeTicket($user);

        $this->actingAs($admin)
            ->get(route('admin.tickets.show', $ticket))
            ->assertOk()
            ->assertSee('Verifikasi Foto Bukti')
            ->assertSee('Tolak Tiket (Foto Tidak Valid)')
            ->assertSee('Alasan Penolakan')
            ->assertSee('Kirim Penolakan')
            ->assertSee('submission-reject-form')
            ->assertSee(route('admin.tickets.reject', $ticket));
    }

    public function test_admin_can_reject_pending_ticket_with_reason(): void
    {
        $admin = $this->makeAdmin();
        $user = $this->makePlainUser();
        $ticket = $this->makeTicket($user);

        $this->actingAs($admin)
            ->post(route('admin.tickets.reject', $ticket), [
                'rejection_reason' => 'Foto tidak sesuai dengan deskripsi kerusakan',
            ])
            ->assertRedirect();

        $ticket->refresh();
        $this->assertSame('rejected', $ticket->status);
        $this->assertSame('Foto tidak sesuai dengan deskripsi kerusakan', $ticket->rejection_reason);
        $this->assertNotNull($ticket->rejected_at);
    }

    public function test_rejection_reason_is_required(): void
    {
        $admin = $this->makeAdmin();
        $user = $this->makePlainUser();
        $ticket = $this->makeTicket($user);

        $this->actingAs($admin)
            ->post(route('admin.tickets.reject', $ticket), [
                'rejection_reason' => '',
            ])
            ->assertSessionHasErrors('rejection_reason');

        $this->assertSame('pending', $ticket->fresh()->status);
    }

    public function test_rejection_reply_visible_to_user(): void
    {
        $admin = $this->makeAdmin();
        $user = $this->makePlainUser();
        $ticket = $this->makeTicket($user);

        $this->actingAs($admin)
            ->post(route('admin.tickets.reject', $ticket), [
                'rejection_reason' => 'Foto buram, tidak terbaca',
            ]);

        $this->assertDatabaseHas('replies', [
            'ticket_id' => $ticket->id,
            'user_id' => $admin->id,
            'is_internal_note' => false,
            'message' => 'Tiket ditolak berikut alasan: Foto buram, tidak terbaca',
        ]);
    }

    public function test_admin_cannot_reject_non_pending_ticket(): void
    {
        $admin = $this->makeAdmin();
        $user = $this->makePlainUser();
        $ticket = $this->makeTicket($user, ['status' => 'on_progress']);

        $this->actingAs($admin)
            ->post(route('admin.tickets.reject', $ticket), [
                'rejection_reason' => 'Coba tolak tiket on progress',
            ])
            ->assertSessionHas('error');

        $this->assertSame('on_progress', $ticket->fresh()->status);
    }

    public function test_approval_rejection_still_works_as_before(): void
    {
        $admin = $this->makeAdmin();
        $user = $this->makePlainUser();

        $ticket = $this->makeTicket($user, [
            'status' => 'on_progress',
            'waiting_approval' => true,
            'assigned_to' => $admin->id,
            'proof_attachment' => 'tickets/bukti.png',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.tickets.reject', $ticket), [
                'rejection_reason' => 'Bukti penyelesaian kurang jelas',
            ])
            ->assertRedirect();

        $ticket->refresh();
        $this->assertSame('on_progress', $ticket->status);
        $this->assertFalse($ticket->waiting_approval);
        $this->assertNull($ticket->proof_attachment);
    }

    public function test_admin_show_renders_approval_reject_modal(): void
    {
        $admin = $this->makeAdmin();
        $user = $this->makePlainUser();

        $ticket = $this->makeTicket($user, [
            'status' => 'on_progress',
            'waiting_approval' => true,
            'assigned_to' => $admin->id,
            'proof_attachment' => 'tickets/bukti.png',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.tickets.show', $ticket))
            ->assertOk()
            ->assertSee('Tolak Validasi')
            ->assertSee('approval-reject-title')
            ->assertSee('Setujui (Done)')
            ->assertSee('Kirim Penolakan')
            ->assertSee(route('admin.tickets.reject', $ticket));
    }

    public function test_user_show_hides_intermediate_rejection_from_info_timeline(): void
    {
        $user = $this->makePlainUser();
        $ticket = $this->makeTicket($user, [
            'status' => 'done',
            'rejection_reason' => 'Foto pertama buram (sudah diganti user)',
            'rejected_at' => now()->subDays(2),
            'resolved_at' => now(),
        ]);

        $this->actingAs($user)
            ->get(route('user.tickets.show', $ticket))
            ->assertOk()
            ->assertSee('Informasi Tiket')
            ->assertSee('Dibuat')
            ->assertSee('Selesai')
            ->assertDontSee('<span class="text-xs text-slate-500 block">Ditolak</span>', false);
    }

    public function test_user_show_status_timeline_uses_linear_flow_for_done_ticket(): void
    {
        $user = $this->makePlainUser();
        $ticket = $this->makeTicket($user, [
            'status' => 'done',
            'rejection_reason' => 'Foto pertama buram (sudah diganti user)',
            'rejected_at' => now()->subDays(2),
            'resolved_at' => now(),
        ]);

        $this->actingAs($user)
            ->get(route('user.tickets.show', $ticket))
            ->assertOk()
            ->assertSee('Status Tiket')
            ->assertSee('Pending')
            ->assertSee('On Progress')
            ->assertSee('Done')
            ->assertDontSee('Ditolak / Perlu Revisi');
    }

    public function test_user_show_status_timeline_keeps_rejection_out_of_flow_when_rejected(): void
    {
        $user = $this->makePlainUser();
        $ticket = $this->makeTicket($user, [
            'status' => 'rejected',
            'rejection_reason' => 'Foto tidak terbaca',
            'rejected_at' => now()->subMinutes(30),
        ]);

        $this->actingAs($user)
            ->get(route('user.tickets.show', $ticket))
            ->assertOk()
            ->assertSee('Status Tiket')
            ->assertSee('On Progress')
            ->assertSee('Done')
            ->assertSee('Pending')
            ->assertSeeInOrder(['Pending', 'Status saat ini']);
    }

    public function test_user_show_keeps_core_milestones_in_info_timeline(): void
    {
        $user = $this->makePlainUser();
        $ticket = $this->makeTicket($user, [
            'status' => 'done',
            'started_at' => now()->subDay(),
            'resolved_at' => now(),
        ]);

        $this->actingAs($user)
            ->get(route('user.tickets.show', $ticket))
            ->assertOk()
            ->assertSee('Dibuat')
            ->assertSee('Mulai Dikerjakan')
            ->assertSee('Selesai')
            ->assertDontSee('<span class="text-xs text-slate-500 block">Ditolak</span>', false);
    }

    public function test_user_show_keeps_active_rejection_in_rejection_panel_only(): void
    {
        $user = $this->makePlainUser();
        $ticket = $this->makeTicket($user, [
            'status' => 'rejected',
            'rejection_reason' => 'Foto tidak terbaca',
            'rejected_at' => now()->subMinutes(30),
        ]);

        $this->actingAs($user)
            ->get(route('user.tickets.show', $ticket))
            ->assertOk()
            ->assertSee('Tiket Anda Ditolak oleh Admin')
            ->assertSee('Ditolak pada')
            ->assertDontSee('<span class="text-xs text-slate-500 block">Ditolak</span>', false);
    }

    /*
    |--------------------------------------------------------------------------
    | User mengirim ulang bukti (rejected -> pending)
    |--------------------------------------------------------------------------
    */

    public function test_user_can_resubmit_photo_on_rejected_ticket(): void
    {
        $user = $this->makePlainUser();
        $ticket = $this->makeTicket($user, [
            'status' => 'rejected',
            'rejection_reason' => 'Foto tidak valid',
            'rejected_at' => now(),
        ]);

        $this->actingAs($user)
            ->post(route('user.tickets.resubmit', $ticket), [
                'attachment' => UploadedFile::fake()->image('baru.jpg')->size(100),
            ])
            ->assertRedirect(route('user.tickets.show', $ticket));

        $ticket->refresh();
        $this->assertSame('pending', $ticket->status);
        $this->assertNull($ticket->rejection_reason);
        $this->assertNull($ticket->rejected_at);
        $this->assertNotNull($ticket->attachment);
        $this->assertNotSame('tickets/foto-lama.png', $ticket->attachment);
    }

    public function test_resubmit_requires_image_attachment(): void
    {
        $user = $this->makePlainUser();
        $ticket = $this->makeTicket($user, ['status' => 'rejected']);

        $this->actingAs($user)
            ->post(route('user.tickets.resubmit', $ticket), [
                'attachment' => UploadedFile::fake()->create('berkas.pdf', 100),
            ])
            ->assertSessionHasErrors('attachment');
    }

    public function test_resubmit_not_allowed_on_non_rejected_ticket(): void
    {
        $user = $this->makePlainUser();
        $ticket = $this->makeTicket($user);

        $this->actingAs($user)
            ->post(route('user.tickets.resubmit', $ticket), [
                'attachment' => UploadedFile::fake()->image('foto.png')->size(100),
            ])
            ->assertSessionHas('error');

        $this->assertSame('pending', $ticket->fresh()->status);
    }

    public function test_resubmit_not_allowed_for_other_user(): void
    {
        $owner = $this->makePlainUser();
        $intruder = $this->makePlainUser();
        $ticket = $this->makeTicket($owner, ['status' => 'rejected']);

        $this->actingAs($intruder)
            ->post(route('user.tickets.resubmit', $ticket), [
                'attachment' => UploadedFile::fake()->image('foto.png')->size(100),
            ])
            ->assertForbidden();
    }

    /*
    |--------------------------------------------------------------------------
    | Status tampil di halaman user & admin
    |--------------------------------------------------------------------------
    */

    public function test_rejected_status_shows_on_user_index(): void
    {
        $user = $this->makePlainUser();
        $this->makeTicket($user, ['status' => 'rejected']);

        $this->actingAs($user)
            ->get(route('user.tickets.index'))
            ->assertOk()
            ->assertSee('Ditolak');
    }

    public function test_admin_can_list_rejected_tickets(): void
    {
        $admin = $this->makeAdmin();
        $user = $this->makePlainUser();
        $this->makeTicket($user, ['status' => 'rejected']);

        $this->actingAs($admin)
            ->get(route('admin.tickets.index', ['status' => 'rejected']))
            ->assertOk()
            ->assertSee('rejected');
    }

    public function test_dashboard_counts_rejected_tickets(): void
    {
        $admin = $this->makeAdmin();
        $user = $this->makePlainUser();
        $this->makeTicket($user, ['status' => 'rejected']);

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Ditolak');
    }
}