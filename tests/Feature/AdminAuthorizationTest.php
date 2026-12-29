<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AdminAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array{0: string}>
     */
    public static function adminGetRoutes(): array
    {
        return [
            'admin dashboard' => ['/admin/dashboard'],
            'user management' => ['/admin/users'],
        ];
    }

    public function test_guest_is_redirected_to_login_from_admin_routes(): void
    {
        $response = $this->get('/admin/users');

        $response->assertRedirect(route('login'));
    }

    #[DataProvider('adminGetRoutes')]
    public function test_user_is_forbidden_from_admin_routes(string $uri): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get($uri);

        $response->assertForbidden();
    }

    public function test_user_is_forbidden_from_deleting_other_users(): void
    {
        $user = User::factory()->create();
        $target = User::factory()->create();

        $response = $this->actingAs($user)->delete("/admin/users/{$target->id}");

        $response->assertForbidden();
        $this->assertModelExists($target);
    }

    public function test_admin_can_view_admin_dashboard(): void
    {
        $admin = User::factory()->admin()->create();
        User::factory()->count(2)->create();

        $response = $this->actingAs($admin)->get('/admin/dashboard');

        $response->assertOk();
        $response->assertSee('Total User');
    }

    public function test_dosen_admin_sees_dosen_dashboard(): void
    {
        $dosen = User::factory()->dosen()->create();

        $response = $this->actingAs($dosen)->get('/admin/dashboard');

        $response->assertOk();
        $response->assertSee('Dashboard Dosen');
        $response->assertSee('Total Mahasiswa');
        $response->assertDontSee('Dashboard Mahasiswa');
    }

    public function test_mahasiswa_admin_sees_mahasiswa_dashboard(): void
    {
        $mahasiswa = User::factory()->mahasiswa()->create();

        $response = $this->actingAs($mahasiswa)->get('/admin/dashboard');

        $response->assertOk();
        $response->assertSee('Dashboard Mahasiswa');
        $response->assertDontSee('Dashboard Dosen');
    }

    public function test_role_label_reflects_position(): void
    {
        $this->assertSame('Dosen', User::factory()->dosen()->create()->roleLabel());
        $this->assertSame('Mahasiswa', User::factory()->mahasiswa()->create()->roleLabel());
        $this->assertSame('Administrator', User::factory()->admin()->create()->roleLabel());
        $this->assertSame('Mahasiswa', User::factory()->create()->roleLabel());
    }

    public function test_admin_can_view_user_management_page(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();

        $response = $this->actingAs($admin)->get('/admin/users');

        $response->assertOk();
        $response->assertSee($user->email);
        $response->assertSee($admin->email);
    }

    public function test_admin_can_delete_another_user(): void
    {
        $admin = User::factory()->admin()->create();
        $target = User::factory()->create();

        $response = $this->actingAs($admin)->delete("/admin/users/{$target->id}");

        $response->assertRedirect(route('admin.users'));
        $response->assertSessionHas('status');
        $this->assertModelMissing($target);
    }

    public function test_admin_cannot_delete_own_account(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->delete("/admin/users/{$admin->id}");

        $response->assertForbidden();
        $this->assertModelExists($admin);
    }

    public function test_registered_user_defaults_to_user_role(): void
    {
        $user = User::factory()->create();

        $this->assertSame('user', $user->role);
        $this->assertFalse($user->isAdmin());
    }
}
