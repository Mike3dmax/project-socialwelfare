<?php
namespace Database\Seeders;

use App\Models\Beneficiary;
use App\Models\Grievance;
use App\Models\User;
use Illuminate\Database\Seeder;

class GrievanceSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        $beneficiaries = Beneficiary::all();

        $complaintTypes = [
            'Delayed processing of application',
            'Incorrect assistance amount',
            'Rude staff conduct',
            'Lost documents',
            'Denied application without valid reason',
            'Missing distribution items',
            'Data privacy concern',
            'Unfair assessment results',
            'Delayed distribution release',
            'Request for reconsideration',
        ];

        $statuses = ['submitted', 'under_investigation', 'resolved', 'dismissed'];
        $resolutions = [
            null,
            'Investigation conducted and issue resolved. Assistance reprocessed.',
            'Error identified and corrected. Staff retrained.',
            'Compensation provided to affected beneficiary.',
            'Apology issued and process improved.',
            'Documents located and returned to beneficiary.',
        ];

        for ($i = 0; $i < 15; $i++) {
            $beneficiary = $beneficiaries[$i % $beneficiaries->count()];
            $status = $statuses[array_rand($statuses)];
            $submittedDate = now()->subDays(rand(1, 60));

            Grievance::create([
                'beneficiary_id' => $beneficiary->id,
                'complaint_type' => $complaintTypes[array_rand($complaintTypes)],
                'description' => 'I am filing this grievance to report a concern regarding the social welfare services. I have attempted to resolve this matter through regular channels but have not received a satisfactory response.',
                'evidence_path' => rand(0, 1) ? 'evidence/grievance_' . ($i + 1) . '.pdf' : null,
                'status' => $status,
                'submitted_date' => $submittedDate,
                'assigned_investigator' => $status !== 'submitted' ? $admin->id : null,
                'investigation_notes' => $status !== 'submitted' ? 'Initial review completed. Gathering additional information from involved parties.' : null,
                'resolution_date' => in_array($status, ['resolved', 'dismissed']) ? $submittedDate->copy()->addDays(rand(5, 20)) : null,
                'resolution_action' => in_array($status, ['resolved', 'dismissed']) ? $resolutions[array_rand($resolutions)] : null,
            ]);
        }
    }
}
