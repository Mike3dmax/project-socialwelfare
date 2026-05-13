<?php
namespace Database\Seeders;

use App\Models\Beneficiary;
use App\Models\CaseManagement;
use App\Models\User;
use Illuminate\Database\Seeder;

class CaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        $beneficiaries = Beneficiary::all();

        $caseTypes = [
            'Child Protection' => 10,
            "Women's Welfare" => 8,
            'Homelessness' => 12,
            'Elderly Care' => 5,
            'Mental Health' => 5,
        ];

        $statuses = ['open', 'in_progress', 'closed', 'referred'];
        $riskLevels = ['low', 'medium', 'high', 'critical'];
        $outcomes = [null, 'Resolved', 'Referred to other agency', 'Ongoing monitoring', 'Closed - successful intervention', 'Transferred'];
        $agencies = [null, 'DSWD Central Office', 'Local Government Unit', 'Department of Health', 'Philippine National Police', 'Commission on Human Rights', 'Public Attorney\'s Office', 'NGO Partner'];

        $counter = 0;
        foreach ($caseTypes as $type => $count) {
            for ($i = 0; $i < $count; $i++) {
                $beneficiary = $beneficiaries[$counter % $beneficiaries->count()];
                $openingDate = now()->subDays(rand(1, 180));
                $status = $statuses[array_rand($statuses)];
                $riskLevel = $riskLevels[array_rand($riskLevels)];

                CaseManagement::create([
                    'case_number' => 'CAS-2025-' . str_pad($counter + 1, 5, '0', STR_PAD_LEFT),
                    'beneficiary_id' => $beneficiary->id,
                    'case_type' => $type,
                    'status' => $status,
                    'assigned_social_worker_id' => $counter < 20 ? $admin->id : null,
                    'opening_date' => $openingDate,
                    'closure_date' => $status === 'closed' ? $openingDate->copy()->addDays(rand(30, 120)) : null,
                    'risk_level' => $riskLevel,
                    'intervention_plan' => 'Develop intervention plan for ' . $type . ' case. Conduct assessment and provide necessary support services.',
                    'case_notes' => 'Initial assessment completed. ' . ($status !== 'closed' ? 'Scheduled follow-up visit.' : 'Case resolved and documented.'),
                    'referral_agency' => $status === 'referred' ? $agencies[array_rand($agencies)] : null,
                    'outcome' => $status === 'closed' ? $outcomes[array_rand($outcomes)] : null,
                    'progress_percentage' => $status === 'closed' ? 100 : ($status === 'in_progress' ? rand(30, 80) : rand(5, 25)),
                    'next_follow_up' => $status !== 'closed' ? now()->addDays(rand(7, 30)) : null,
                ]);

                $counter++;
            }
        }
    }
}
