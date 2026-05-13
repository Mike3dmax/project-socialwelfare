<?php
namespace Database\Seeders;

use App\Models\Program;
use Illuminate\Database\Seeder;

class ProgramSeeder extends Seeder
{
    public function run(): void
    {
        Program::create([
            'name' => 'Financial Assistance',
            'description' => 'General financial assistance for individuals and families in need.',
            'program_type' => 'Financial Assistance',
            'assistance_type' => 'cash',
            'max_amount' => 10000,
            'total_budget' => 5000000,
            'remaining_budget' => 5000000,
            'start_date' => '2025-01-01',
            'end_date' => '2025-12-31',
            'is_active' => true,
            'eligibility_criteria' => 'Must be a registered beneficiary with active status. Priority given to low-income households, senior citizens, PWDs, and single parents.',
        ]);

        Program::create([
            'name' => 'Medical Assistance',
            'description' => 'Financial assistance for medical expenses, hospitalization, and medicines.',
            'program_type' => 'Medical Assistance',
            'assistance_type' => 'cash',
            'max_amount' => 25000,
            'total_budget' => 3000000,
            'remaining_budget' => 3000000,
            'start_date' => '2025-01-01',
            'end_date' => '2025-12-31',
            'is_active' => true,
            'eligibility_criteria' => 'Must have a medical certificate or hospital billing statement. Priority for critical and emergency cases.',
        ]);

        Program::create([
            'name' => 'Educational Support',
            'description' => 'Educational assistance including school supplies, uniforms, and tuition support.',
            'program_type' => 'Educational Assistance',
            'assistance_type' => 'both',
            'max_amount' => 15000,
            'total_budget' => 2000000,
            'remaining_budget' => 2000000,
            'start_date' => '2025-01-01',
            'end_date' => '2025-12-31',
            'is_active' => true,
            'eligibility_criteria' => 'Must have at least one child enrolled in school. Priority for families with multiple school-aged children.',
        ]);

        Program::create([
            'name' => 'Food Assistance',
            'description' => 'Distribution of food packs and grocery items to families in need.',
            'program_type' => 'Food Assistance',
            'assistance_type' => 'in-kind',
            'max_amount' => 5000,
            'total_budget' => 2500000,
            'remaining_budget' => 2500000,
            'start_date' => '2025-01-01',
            'end_date' => '2025-12-31',
            'is_active' => true,
            'eligibility_criteria' => 'Families classified as food-poor or experiencing food insecurity.',
        ]);

        Program::create([
            'name' => 'Senior Citizen Pension',
            'description' => 'Monthly pension and support for senior citizens aged 60 and above.',
            'program_type' => 'Senior Citizen Support',
            'assistance_type' => 'cash',
            'max_amount' => 3000,
            'total_budget' => 4000000,
            'remaining_budget' => 4000000,
            'start_date' => '2025-01-01',
            'end_date' => '2025-12-31',
            'is_active' => true,
            'eligibility_criteria' => 'Must be 60 years old or above. Must not be receiving any other government pension.',
        ]);

        Program::create([
            'name' => 'PWD Allowance',
            'description' => 'Monthly allowance and support for persons with disabilities.',
            'program_type' => 'PWD Support',
            'assistance_type' => 'cash',
            'max_amount' => 2000,
            'total_budget' => 1500000,
            'remaining_budget' => 1500000,
            'start_date' => '2025-01-01',
            'end_date' => '2025-12-31',
            'is_active' => true,
            'eligibility_criteria' => 'Must have a valid PWD ID card. Must be registered in the PWD registry.',
        ]);

        Program::create([
            'name' => 'Livelihood Grant',
            'description' => 'Seed capital and livelihood assistance for starting or expanding small businesses.',
            'program_type' => 'Livelihood Assistance',
            'assistance_type' => 'cash',
            'max_amount' => 20000,
            'total_budget' => 3000000,
            'remaining_budget' => 3000000,
            'start_date' => '2025-01-01',
            'end_date' => '2025-12-31',
            'is_active' => true,
            'eligibility_criteria' => 'Must have a viable livelihood proposal. Priority for unemployed and underemployed individuals.',
        ]);

        Program::create([
            'name' => 'Disaster Relief',
            'description' => 'Emergency relief assistance for families affected by natural disasters and calamities.',
            'program_type' => 'Disaster Relief',
            'assistance_type' => 'both',
            'max_amount' => 15000,
            'total_budget' => 3500000,
            'remaining_budget' => 3500000,
            'start_date' => '2025-01-01',
            'end_date' => '2025-12-31',
            'is_active' => true,
            'eligibility_criteria' => 'Must be residing in an area declared under state of calamity. Priority for families with damaged or destroyed homes.',
        ]);

        Program::create([
            'name' => 'Burial Assistance',
            'description' => 'Financial assistance for funeral and burial expenses of indigent families.',
            'program_type' => 'Burial Assistance',
            'assistance_type' => 'cash',
            'max_amount' => 10000,
            'total_budget' => 1000000,
            'remaining_budget' => 1000000,
            'start_date' => '2025-01-01',
            'end_date' => '2025-12-31',
            'is_active' => true,
            'eligibility_criteria' => 'Must be a direct family member of the deceased. Must be indigent as per social welfare assessment.',
        ]);

        Program::create([
            'name' => 'Transportation Aid',
            'description' => 'Transportation assistance for medical appointments, job interviews, and other essential travel.',
            'program_type' => 'Transportation Aid',
            'assistance_type' => 'cash',
            'max_amount' => 2000,
            'total_budget' => 500000,
            'remaining_budget' => 500000,
            'start_date' => '2025-01-01',
            'end_date' => '2025-12-31',
            'is_active' => true,
            'eligibility_criteria' => 'Must have a valid reason for travel. Priority for medical emergencies and job seekers.',
        ]);

        Program::create([
            'name' => 'Psychosocial Support',
            'description' => 'Counseling, therapy sessions, and mental health support services.',
            'program_type' => 'Psychosocial Support',
            'assistance_type' => 'in-kind',
            'max_amount' => 5000,
            'total_budget' => 800000,
            'remaining_budget' => 800000,
            'start_date' => '2025-01-01',
            'end_date' => '2025-12-31',
            'is_active' => true,
            'eligibility_criteria' => 'Must have a referral from a social worker or healthcare professional. Priority for trauma victims and individuals in crisis.',
        ]);

        Program::create([
            'name' => 'Shelter Assistance',
            'description' => 'Housing materials and shelter repair assistance for families with damaged homes.',
            'program_type' => 'Shelter Assistance',
            'assistance_type' => 'both',
            'max_amount' => 30000,
            'total_budget' => 2000000,
            'remaining_budget' => 2000000,
            'start_date' => '2025-01-01',
            'end_date' => '2025-12-31',
            'is_active' => true,
            'eligibility_criteria' => 'Home must be assessed as damaged or unsafe by a social worker. Priority for families with partially or totally destroyed homes.',
        ]);
    }
}
