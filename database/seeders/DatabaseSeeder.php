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
        // Akun administrator Bento Kopi
        User::updateOrCreate(
    ['email' => 'bentokopi@gmail.com'],
    [
        'name' => 'Bento Kopi',
        'password' => 'admin12345',
    ]
);
    }
}
