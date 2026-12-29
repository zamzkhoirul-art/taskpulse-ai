<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DosenSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Daftar akun dosen demo (role admin + jabatan dosen).
     *
     * Dosen dapat mengunggah tugas lewat /kelola-tugas dan memantau
     * mahasiswa lewat dashboard admin.
     *
     * @var array<int, array<string, string>>
     */
    private array $lecturers = [
        ['name' => 'Dr. Sari Wulandari', 'email' => 'sari.wulandari@example.com'],
        ['name' => 'Budi Hartono, M.Kom', 'email' => 'budi.hartono@example.com'],
        ['name' => 'Dewi Lestari, M.Kom', 'email' => 'dewi.lestari@example.com'],
    ];

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        foreach ($this->lecturers as $lecturer) {
            if (User::where('email', $lecturer['email'])->exists()) {
                continue;
            }

            User::factory()->dosen()->create($lecturer);
        }
    }
}
