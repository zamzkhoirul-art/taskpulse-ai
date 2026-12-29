<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeededAccountsLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_dosen_admin_can_login_and_open_admin_dashboard(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->post('/login', [
            'email' => 'dosen@example.com',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));

        $dash = $this->get('/admin/dashboard');
        $dash->assertOk();
        $dash->assertSee('Dosen Teknik Informatika');
        $dash->assertSee('Dashboard Dosen');
    }

    public function test_mahasiswa_admin_can_login_and_open_admin_dashboard(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->post('/login', [
            'email' => 'mahasiswa@example.com',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));

        $dash = $this->get('/admin/dashboard');
        $dash->assertOk();
        $dash->assertSee('Mahasiswa Teknik Informatika');
        $dash->assertSee('Dashboard Mahasiswa');
    }
}
