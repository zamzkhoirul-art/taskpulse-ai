<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MahasiswaSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Daftar akun mahasiswa demo (role user + jabatan mahasiswa).
     *
     * @var array<int, array<string, string>>
     */
    private array $students = [
        ['name' => 'Gunawan Raharjo', 'email' => 'gunawan.raharjo@example.com'],
        ['name' => 'Ayu Lestari', 'email' => 'ayu.lestari@example.com'],
        ['name' => 'Rizky Pratama', 'email' => 'rizky.pratama@example.com'],
        ['name' => 'Nadia Safira', 'email' => 'nadia.safira@example.com'],
    ];

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        foreach ($this->students as $student) {
            if (User::where('email', $student['email'])->exists()) {
                continue;
            }

            User::factory()->create($student + ['jabatan' => 'mahasiswa']);
        }
    }
}
