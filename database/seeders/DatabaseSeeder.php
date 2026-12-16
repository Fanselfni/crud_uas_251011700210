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
        // Akun admin untuk login ke halaman data entri
        // Username : admin
        // Password : admin123  (otomatis di-hash oleh cast 'hashed' di model User)
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name'     => 'Administrator',
                'email'    => 'admin@example.com',
                'password' => 'admin123',
            ]
        );

        $this->call([
            ParkirSeeder::class,
        ]);
    }
}
