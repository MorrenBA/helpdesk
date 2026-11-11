<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserTicketIndexTest extends TestCase
{
    use RefreshDatabase;

    private function makePlainUser(): User
    {
        return User::factory()->create(['role' => 'user']);
    }

    private function makeTicket(User $owner, array $attributes = []): Ticket
    {
        $category = Category::first() ?? Category::create([
            'name' => 'Umum',
            'slug' => 'umum',
        ]);

        return Ticket::create(array_merge([
            'user_id' => $owner->id,
            'category_id' => $category->id,
            'subject' => 'Tiket uji',
            'description' => 'Deskripsi uji',
            'status' => 'pending',
        ], $attributes));
    }

    /*
    |--------------------------------------------------------------------------
    | Filter kartu status
    |--------------------------------------------------------------------------
    */

    public function test_status_card_filters_ticket_list(): void
    {
        $user = $this->makePlainUser();

        $this->makeTicket($user, ['subject' => 'Tiket Pending', 'status' => 'pending']);
        $this->makeTicket($user, ['subject' => 'Tiket On Progress', 'status' => 'on_progress']);
        $this->makeTicket($user, ['subject' => 'Tiket Done', 'status' => 'done']);

        $response = $this->actingAs($user)
            ->get(route('user.tickets.index', ['status' => 'pending']));

        $response->assertOk()
            ->assertSee('Tiket Pending')
            ->assertDontSee('Tiket On Progress')
            ->assertDontSee('Tiket Done');
    }

    public function test_status_card_is_a_clickable_link(): void
    {
        $user = $this->makePlainUser();

        $response = $this->actingAs($user)->get(route('user.tickets.index'));

        $response->assertOk()
            ->assertSee('?status=pending', false)
            ->assertSee('?status=on_progress', false)
            ->assertSee('?status=done', false)
            ->assertSee('?status=rejected', false);
    }

    public function test_active_filter_card_is_highlighted(): void
    {
        $user = $this->makePlainUser();

        $response = $this->actingAs($user)
            ->get(route('user.tickets.index', ['status' => 'pending']));

        $response->assertOk()
            ->assertSee('ring-2 ring-indigo-400/50', false)
            ->assertSee('Reset Filter');
    }

    public function test_total_card_resets_the_filter(): void
    {
        $user = $this->makePlainUser();

        $this->makeTicket($user, ['subject' => 'Tiket Pending', 'status' => 'pending']);
        $this->makeTicket($user, ['subject' => 'Tiket Done', 'status' => 'done']);

        $filtered = $this->actingAs($user)
            ->get(route('user.tickets.index', ['status' => 'done']));
        $filtered->assertOk()
            ->assertSee('Tiket Done')
            ->assertDontSee('Tiket Pending');

        $all = $this->actingAs($user)->get(route('user.tickets.index'));
        $all->assertOk()
            ->assertSee('Tiket Done')
            ->assertSee('Tiket Pending');
    }

    public function test_selecting_status_with_no_tickets_shows_filtered_empty_state(): void
    {
        $user = $this->makePlainUser();
        $this->makeTicket($user, ['subject' => 'Tiket Pending Saya', 'status' => 'pending']);

        $response = $this->actingAs($user)
            ->get(route('user.tickets.index', ['status' => 'done']));

        $response->assertOk()
            ->assertSee('Tidak ada tiket dalam status ini.')
            ->assertSee('Reset Filter')
            ->assertSee('Pending') // kartu statistik tetap tampil
            ->assertDontSee('Tiket Pending Saya') // list ter-filter kosong
            ->assertDontSee('Buat Tiket Pertama'); // empty state filter, bukan empty state umum
    }

    public function test_invalid_status_parameter_falls_back_to_all_tickets(): void
    {
        $user = $this->makePlainUser();

        $this->makeTicket($user, ['subject' => 'Tiket Pending', 'status' => 'pending']);
        $this->makeTicket($user, ['subject' => 'Tiket Done', 'status' => 'done']);

        $response = $this->actingAs($user)
            ->get(route('user.tickets.index', ['status' => 'invalid']));

        $response->assertOk()
            ->assertSee('Tiket Pending')
            ->assertSee('Tiket Done');
    }
}