<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminSeeder::class,
            SettingSeeder::class,
            ProgramSeeder::class,
            BeneficiarySeeder::class,
            ApplicationSeeder::class,
            DistributionSeeder::class,
            CaseSeeder::class,
            GrievanceSeeder::class,
        ]);
    }
}
