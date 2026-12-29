<?php

namespace Tests\Feature;

use App\Http\Middleware\SetTaskPulseScope;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskPulseScopeCookieTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_sets_scope_cookie_with_the_authenticated_user_id(): void
    {
        $user = User::factory()->create(['password' => 'password']);

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('dashboard'));
        $response->assertPlainCookie(SetTaskPulseScope::COOKIE, (string) $user->getKey());
    }

    public function test_authenticated_page_serves_scope_cookie_readable_by_javascript(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertPlainCookie(SetTaskPulseScope::COOKIE, (string) $user->getKey());
    }

    public function test_guest_page_expires_scope_cookie(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk();
        $response->assertCookieExpired(SetTaskPulseScope::COOKIE);
    }

    public function test_logout_expires_scope_cookie(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('logout'));

        $response->assertRedirect(route('login'));
        $response->assertCookieExpired(SetTaskPulseScope::COOKIE);
    }
}
