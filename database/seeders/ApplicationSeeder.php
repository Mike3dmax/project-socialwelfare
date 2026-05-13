<?php
namespace Database\Seeders;

use App\Models\Application;
use App\Models\Beneficiary;
use App\Models\Program;
use App\Models\User;
use Illuminate\Database\Seeder;

class ApplicationSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        $beneficiaries = Beneficiary::all();
        $programs = Program::all();

        $statuses = ['submitted', 'under_review', 'interview_scheduled', 'approved', 'rejected', 'completed', 'draft'];
        $reasons = [
            'Need financial support for daily living expenses.',
            'Require assistance for medical treatment and hospitalization.',
            'Requesting educational support for children\'s schooling.',
            'Family is experiencing food insecurity.',
            'Senior citizen requesting pension support.',
            'Need assistance for disability-related expenses.',
            'Requesting livelihood capital to start a small business.',
            'Family affected by recent typhoon and flooding.',
            'Need burial assistance for deceased family member.',
            'Require transportation assistance for medical appointments.',
            'Seeking psychosocial support after traumatic experience.',
            'Need shelter repair assistance after fire incident.',
            'Requesting medical assistance for ongoing treatment.',
            'Single parent needing support for children\'s needs.',
            'Unemployed and seeking livelihood assistance.',
            'Need assistance for prescribed medications.',
            'Requesting educational materials for upcoming school year.',
            'Family displaced due to recent calamity.',
            'Need financial assistance for utility bills.',
            'Requesting support for special needs child.',
        ];

        $applicationCount = 0;
        while ($applicationCount < 250) {
            foreach ($beneficiaries as $beneficiary) {
                if ($applicationCount >= 250) break;

                $program = $programs->random();
                $status = $statuses[array_rand($statuses)];
                $submittedDate = now()->subDays(rand(1, 90));

                $data = [
                    'beneficiary_id' => $beneficiary->id,
                    'program_id' => $program->id,
                    'application_number' => 'APP-2025-' . str_pad($applicationCount + 1, 5, '0', STR_PAD_LEFT),
                    'reason_for_assistance' => $reasons[array_rand($reasons)],
                    'previous_assistance' => rand(0, 1) ? 'None' : 'Received assistance in ' . rand(2023, 2024),
                    'signature' => 'data:image/png;base64,signature_placeholder_' . $beneficiary->id,
                    'status' => $status,
                    'submitted_date' => $submittedDate,
                ];

                if (in_array($status, ['under_review', 'interview_scheduled', 'approved', 'rejected', 'completed'])) {
                    $data['reviewed_by'] = $admin->id;
                    $data['reviewed_date'] = $submittedDate->copy()->addDays(rand(1, 10));
                    $data['assessment_notes'] = 'Application reviewed. ' . ($status === 'approved' || $status === 'completed' ? 'Applicant meets eligibility criteria.' : 'Additional documentation required.');
                }

                if (in_array($status, ['interview_scheduled', 'approved', 'rejected', 'completed'])) {
                    $data['interview_date'] = $submittedDate->copy()->addDays(rand(5, 20));
                    $data['interview_notes'] = 'Interview conducted. ' . ($status !== 'rejected' ? 'Applicant provided satisfactory responses.' : 'Applicant failed to meet program requirements.');
                }

                if (in_array($status, ['approved', 'completed'])) {
                    $data['approved_amount'] = rand(1000, $program->max_amount ?? 10000);
                    $data['approved_date'] = $submittedDate->copy()->addDays(rand(10, 30));
                }

                if ($status === 'rejected') {
                    $data['rejection_reason'] = 'Applicant does not meet the eligibility criteria for this program.';
                }

                if ($status === 'completed') {
                    $data['additional_requirements'] = 'Submitted all required documents.';
                }

                Application::create($data);
                $applicationCount++;
            }
        }
    }
}
