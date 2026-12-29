<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class DosenAccountsTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, array{0: string}>
     */
    public static function lecturerEmails(): array
    {
        return [
            'sari.wulandari' => ['sari.wulandari@example.com'],
            'budi.hartono' => ['budi.hartono@example.com'],
            'dewi.lestari' => ['dewi.lestari@example.com'],
        ];
    }

    public function test_seeder_provides_at_least_three_lecturer_accounts(): void
    {
        $this->seed(DatabaseSeeder::class);

        $lecturers = User::where('jabatan', 'dosen')->get();

        $this->assertGreaterThanOrEqual(3, $lecturers->count());
        $lecturers->each(function (User $lecturer) {
            $this->assertTrue($lecturer->isAdmin());
            $this->assertSame('Dosen', $lecturer->roleLabel());
        });
    }

    #[DataProvider('lecturerEmails')]
    public function test_seeded_lecturer_can_login_and_manage_tasks(string $email): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->post('/login', [
            'email' => $email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->get(route('tugas.kelola'))
            ->assertOk()
            ->assertSee('Absensi Mahasiswa')
            ->assertSee('gunawan.raharjo@example.com');
    }

    #[DataProvider('lecturerEmails')]
    public function test_seeded_lecturer_can_monitor_students(string $email): void
    {
        $this->seed(DatabaseSeeder::class);

        $lecturer = User::where('email', $email)->firstOrFail();

        $response = $this->actingAs($lecturer)->get(route('admin.dashboard'));

        $response->assertOk();
        $response->assertSee('Dashboard Dosen');
        $response->assertSee('Total Mahasiswa');
        $response->assertDontSee('Tambah Tugas');
        $response->assertSee('Kelola Tugas &amp; Absensi', false);

        $this->actingAs($lecturer)->get(route('admin.users'))->assertOk()->assertSee('gunawan.raharjo@example.com');
    }

    public function test_seeded_lecturer_can_access_supporting_pages(): void
    {
        $this->seed(DatabaseSeeder::class);

        $lecturer = User::where('email', 'sari.wulandari@example.com')->firstOrFail();

        $this->actingAs($lecturer)->get(route('kalender.index'))
            ->assertOk()
            ->assertSee('Kalender Akademik')
            ->assertSee('Harian')
            ->assertSee('Mingguan')
            ->assertSee('Bulanan')
            ->assertSee('Agenda Perkuliahan')
            ->assertSee('Pengingat tenggat');
        $this->actingAs($lecturer)->get(route('chatbot.index'))->assertOk()->assertSee('Asisten Dosen');
        $this->actingAs($lecturer)->get(route('pengaturan.index'))->assertOk()->assertSee('Panel pengelolaan tugas dosen');
    }

    public function test_student_can_access_academic_calendar_and_dashboard_shortcut(): void
    {
        $this->seed(DatabaseSeeder::class);

        $student = User::where('email', 'gunawan.raharjo@example.com')->firstOrFail();

        $this->actingAs($student)->get(route('kalender.index'))
            ->assertOk()
            ->assertSee('Kalender Akademik')
            ->assertSee('Harian')
            ->assertSee('Mingguan')
            ->assertSee('Bulanan')
            ->assertSee('Agenda Perkuliahan')
            ->assertSee('Pengingat tenggat');

        $this->actingAs($student)->get(route('dashboard'))->assertOk()->assertSee('Buka kalender');
    }

    public function test_seeded_students_can_login_as_regular_users(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->post('/login', [
            'email' => 'gunawan.raharjo@example.com',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
    }
}
