<?php
namespace Database\Factories;

use App\Models\CaseManagement;
use App\Models\Beneficiary;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class CaseManagementFactory extends Factory
{
    protected $model = CaseManagement::class;

    public function definition(): array
    {
        $types = ['Child Protection', "Women's Welfare", 'Elderly Care', 'PWD Support', 'Homelessness', 'Substance Abuse', 'Mental Health', 'Disaster Displacement'];
        $statuses = ['open', 'in_progress', 'closed', 'referred'];
        $riskLevels = ['low', 'medium', 'high', 'critical'];

        return [
            'case_number' => 'CAS-' . now()->year . '-' . str_pad(CaseManagement::count() + 1, 4, '0', STR_PAD_LEFT),
            'beneficiary_id' => Beneficiary::inRandomOrder()->first()?->id ?? 1,
            'case_type' => $this->faker->randomElement($types),
            'status' => $this->faker->randomElement($statuses),
            'assigned_social_worker_id' => User::where('role', 'admin')->inRandomOrder()->first()?->id,
            'opening_date' => $this->faker->dateTimeBetween('-6 months', 'now'),
            'closure_date' => null,
            'risk_level' => $this->faker->randomElement($riskLevels),
            'intervention_plan' => $this->faker->paragraph(),
            'case_notes' => $this->faker->text(500),
            'outcome' => $this->faker->optional()->sentence(),
            'progress_percentage' => $this->faker->numberBetween(0, 100),
        ];
    }
}
