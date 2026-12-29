<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PengaturanTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_settings(): void
    {
        $response = $this->get(route('pengaturan.index'));

        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_view_settings(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('pengaturan.index'));

        $response->assertOk();
        $response->assertSee('Pengaturan');
        $response->assertSee('Tampilan');
    }
}
