<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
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

    /**
     * created_at tidak fillable, jadi harus dipaksa setelah insert.
     */
    private function makeTicket(User $owner, array $attributes = [], ?string $createdAt = null): Ticket
    {
        $category = Category::first() ?? Category::create([
            'name' => 'Umum',
            'slug' => 'umum',
        ]);

        $ticket = Ticket::create(array_merge([
            'user_id' => $owner->id,
            'category_id' => $category->id,
            'subject' => 'Tiket uji',
            'description' => 'Deskripsi uji',
            'status' => 'pending',
        ], $attributes));

        if ($createdAt !== null) {
            $ticket->forceFill(['created_at' => $createdAt, 'updated_at' => $createdAt])->save();
        }

        return $ticket->fresh();
    }

    /**
     * Gabungkan seluruh content stream PDF menjadi satu string teks
     * agar operator di dalamnya bisa diinspeksi langsung.
     */
    private function decompressPdfStreams(string $rawPdf): string
    {
        preg_match_all('/stream\r?\n(.*?)\r?\nendstream/s', $rawPdf, $streams);

        $content = '';
        foreach ($streams[1] as $stream) {
            $decoded = @gzuncompress($stream);
            $content .= $decoded === false ? $stream : $decoded;
        }

        return $content;
    }

    /*
    |--------------------------------------------------------------------------
    | Laporan admin per bulan
    |--------------------------------------------------------------------------
    */

    public function test_admin_can_print_monthly_report(): void
    {
        $admin = $this->makeAdmin();
        $user = $this->makePlainUser();

        $this->makeTicket($user, [], '2026-08-10 09:00:00');
        $this->makeTicket($user, [], '2026-09-10 09:00:00');

        $response = $this->actingAs($admin)
            ->get(route('admin.tickets.report', ['mode' => 'month', 'month' => 8, 'year' => 2026]));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_monthly_report_uses_prd_filename(): void
    {
        $response = $this->actingAs($this->makeAdmin())
            ->get(route('admin.tickets.report', ['mode' => 'month', 'month' => 9, 'year' => 2026]));

        $response->assertOk();
        $this->assertStringContainsString(
            'laporan-tiket-2026-09.pdf',
            (string) $response->headers->get('content-disposition')
        );
    }

    public function test_page_number_text_uses_visible_color(): void
    {
        $admin = $this->makeAdmin();
        $this->makeTicket($this->makePlainUser(), [], '2026-09-10 09:00:00');

        $response = $this->actingAs($admin)
            ->get(route('admin.tickets.report', ['mode' => 'month', 'month' => 9, 'year' => 2026]));

        $response->assertOk();

        $content = $this->decompressPdfStreams((string) $response->baseResponse->getContent());

        $needle = "\x00H\x00a\x00l\x00a\x00m\x00a\x00n";
        $pos = strpos($content, $needle);
        $this->assertNotFalse($pos, 'Teks nomor halaman tidak ditemukan pada stream PDF.');

        $before = substr($content, max(0, $pos - 500), 500);
        preg_match_all('/(\d+(?:\.\d+)?) (\d+(?:\.\d+)?) (\d+(?:\.\d+)?) rg\b/', $before, $colors);
        $this->assertNotEmpty($colors[0], 'Operator warna (rg) tidak ditemukan sebelum nomor halaman.');

        $last = array_key_last($colors[0]);
        foreach ([1, 2, 3] as $component) {
            $this->assertLessThanOrEqual(
                1.0,
                (float) $colors[$component][$last],
                'Komponen warna nomor halaman harus skala 0-1; ditemukan '.$colors[0][$last].'.'
            );
        }
    }

    public function test_monthly_report_rejects_month_out_of_range(): void
    {
        $admin = $this->makeAdmin();

        $this->actingAs($admin)
            ->get(route('admin.tickets.report', ['mode' => 'month', 'month' => 13, 'year' => 2026]))
            ->assertSessionHasErrors('month');

        $this->actingAs($admin)
            ->get(route('admin.tickets.report', ['mode' => 'month', 'year' => 2026]))
            ->assertSessionHasErrors('month');
    }

    /*
    |--------------------------------------------------------------------------
    | Laporan admin per tanggal
    |--------------------------------------------------------------------------
    */

    public function test_admin_can_print_report_for_date_range(): void
    {
        $admin = $this->makeAdmin();
        $user = $this->makePlainUser();

        $this->makeTicket($user, [], '2026-09-01 08:00:00');
        $this->makeTicket($user, [], '2026-09-15 12:00:00');
        $this->makeTicket($user, [], '2026-09-30 23:00:00');

        $response = $this->actingAs($admin)->get(route('admin.tickets.report', [
            'mode' => 'date',
            'from' => '2026-09-01',
            'to' => '2026-09-15',
        ]));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
        $this->assertStringContainsString(
            'laporan-tiket-20260901-20260915.pdf',
            (string) $response->headers->get('content-disposition')
        );
    }

    public function test_report_for_period_without_tickets_still_returns_pdf(): void
    {
        $response = $this->actingAs($this->makeAdmin())
            ->get(route('admin.tickets.report', ['mode' => 'month', 'month' => 1, 'year' => 2020]));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_date_range_cannot_be_reversed(): void
    {
        $this->actingAs($this->makeAdmin())
            ->get(route('admin.tickets.report', [
                'mode' => 'date',
                'from' => '2026-09-15',
                'to' => '2026-09-01',
            ]))
            ->assertSessionHasErrors('to');
    }

    public function test_date_range_is_required_in_date_mode(): void
    {
        $this->actingAs($this->makeAdmin())
            ->get(route('admin.tickets.report', ['mode' => 'date']))
            ->assertSessionHasErrors(['from', 'to']);
    }

    public function test_date_range_is_limited_to_366_days(): void
    {
        $this->actingAs($this->makeAdmin())
            ->get(route('admin.tickets.report', [
                'mode' => 'date',
                'from' => '2020-01-01',
                'to' => '2026-01-01',
            ]))
            ->assertSessionHasErrors('to');
    }

    public function test_date_range_of_exactly_366_days_is_rejected(): void
    {
        $this->actingAs($this->makeAdmin())
            ->get(route('admin.tickets.report', [
                'mode' => 'date',
                'from' => '2025-01-01',
                'to' => '2026-01-02',
            ]))
            ->assertSessionHasErrors('to');
    }

    public function test_date_range_of_365_days_is_accepted(): void
    {
        $this->actingAs($this->makeAdmin())
            ->get(route('admin.tickets.report', [
                'mode' => 'date',
                'from' => '2025-01-01',
                'to' => '2026-01-01',
            ]))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_unknown_mode_is_rejected(): void
    {
        $this->actingAs($this->makeAdmin())
            ->get(route('admin.tickets.report', ['mode' => 'tahunan']))
            ->assertSessionHasErrors('mode');
    }

    /*
    |--------------------------------------------------------------------------
    | Otorisasi
    |--------------------------------------------------------------------------
    */

    public function test_regular_user_cannot_open_admin_report(): void
    {
        $this->actingAs($this->makePlainUser())
            ->get(route('admin.tickets.report', ['mode' => 'month', 'month' => 8, 'year' => 2026]))
            ->assertForbidden();
    }

    public function test_ticket_pdf_is_no_longer_available_for_user(): void
    {
        $user = $this->makePlainUser();
        $ticket = $this->makeTicket($user, ['status' => 'done']);

        $this->actingAs($user)
            ->get(route('user.tickets.show', $ticket))
            ->assertOk()
            ->assertDontSee('Cetak PDF', false);

        $this->actingAs($user)
            ->get('/user/tickets/'.$ticket->id.'/pdf')
            ->assertNotFound();
    }

    public function test_ticket_scoped_pdf_is_removed_for_admin(): void
    {
        $ticket = $this->makeTicket($this->makePlainUser(), ['status' => 'on_progress']);

        $this->actingAs($this->makeAdmin())
            ->get('/admin/tickets/'.$ticket->id.'/pdf')
            ->assertNotFound();

        $this->actingAs($this->makeAdmin())
            ->get(route('admin.tickets.show', $ticket))
            ->assertOk()
            ->assertDontSee('Cetak PDF', false);
    }
}
