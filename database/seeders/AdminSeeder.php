<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Social Welfare Officer',
            'email' => 'admin@socialwelfare.gov',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
            'is_active' => true,
        ]);
    }
}
