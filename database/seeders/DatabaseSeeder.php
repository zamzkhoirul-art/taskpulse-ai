<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admins = [
            ['name' => 'Dosen Teknik Informatika', 'email' => 'dosen@example.com', 'jabatan' => 'dosen'],
            ['name' => 'Mahasiswa Teknik Informatika', 'email' => 'mahasiswa@example.com', 'jabatan' => 'mahasiswa'],
        ];

        foreach ($admins as $admin) {
            $existing = User::where('email', $admin['email'])->first();

            if (! $existing) {
                User::factory()->admin()->create($admin);

                continue;
            }

            if ($existing->role !== 'admin' || $existing->jabatan !== $admin['jabatan']) {
                $existing->role = 'admin';
                $existing->jabatan = $admin['jabatan'];
                $existing->save();
            }
        }

        if (! User::where('email', 'test@example.com')->exists()) {
            User::factory()->create([
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);
        }

        $this->call([
            DosenSeeder::class,
            MahasiswaSeeder::class,
        ]);
    }
}
