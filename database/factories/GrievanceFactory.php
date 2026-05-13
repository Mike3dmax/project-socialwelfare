<?php
namespace Database\Factories;

use App\Models\Grievance;
use App\Models\Beneficiary;
use Illuminate\Database\Eloquent\Factories\Factory;

class GrievanceFactory extends Factory
{
    protected $model = Grievance::class;

    public function definition(): array
    {
        $types = ['Against Social Worker', 'Delayed Aid', 'Unfair Rejection', 'Missing Benefits', 'Harassment', 'Others'];
        $statuses = ['submitted', 'under_investigation', 'resolved', 'dismissed'];

        return [
            'beneficiary_id' => Beneficiary::inRandomOrder()->first()?->id ?? 1,
            'complaint_type' => $this->faker->randomElement($types),
            'description' => $this->faker->paragraph(),
            'status' => $this->faker->randomElement($statuses),
            'submitted_date' => $this->faker->dateTimeBetween('-3 months', 'now'),
            'resolution_date' => null,
        ];
    }
}
