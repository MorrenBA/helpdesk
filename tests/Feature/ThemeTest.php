<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ThemeTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_persist_theme(): void
    {
        $user = User::factory()->create(['theme' => null]);

        $this->actingAs($user)
            ->postJson(route('theme.update'), ['theme' => 'light'])
            ->assertNoContent();

        $this->assertSame('light', $user->fresh()->theme);
    }

    public function test_theme_value_is_validated(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson(route('theme.update'), ['theme' => 'blue'])
            ->assertStatus(422)
            ->assertJsonValidationErrors('theme');
    }

    public function test_guest_cannot_update_theme(): void
    {
        $this->postJson(route('theme.update'), ['theme' => 'dark'])
            ->assertUnauthorized();
    }
}
