<?php
namespace Database\Factories;

use App\Models\Program;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProgramFactory extends Factory
{
    protected $model = Program::class;

    public function definition(): array
    {
        $programTypes = ['Financial Assistance', 'Medical Assistance', 'Educational Assistance', 'Food Assistance', 'Senior Citizen Support', 'PWD Support', 'Livelihood Assistance', 'Disaster Relief', 'Burial Assistance', 'Transportation Aid', 'Psychosocial Support', 'Shelter Assistance'];
        $assistanceTypes = ['cash', 'in-kind', 'both'];

        return [
            'name' => fake()->unique()->randomElement($programTypes) . ' ' . fake()->year(),
            'description' => fake()->paragraph(),
            'program_type' => fake()->randomElement($programTypes),
            'assistance_type' => fake()->randomElement($assistanceTypes),
            'max_amount' => fake()->randomFloat(2, 1000, 50000),
            'total_budget' => fake()->randomFloat(2, 100000, 10000000),
            'remaining_budget' => fn(array $attrs) => $attrs['total_budget'],
            'start_date' => fake()->date('Y-m-d', 'now'),
            'end_date' => fake()->dateTimeBetween('+1 month', '+1 year')->format('Y-m-d'),
            'is_active' => true,
            'eligibility_criteria' => fake()->paragraph(),
        ];
    }

    public function active(): static
    {
        return $this->state(fn(array $attributes) => ['is_active' => true]);
    }

    public function expired(): static
    {
        return $this->state(fn(array $attributes) => [
            'end_date' => fake()->date('Y-m-d', '-1 day'),
            'is_active' => false,
        ]);
    }

    public function cash(): static
    {
        return $this->state(fn(array $attributes) => ['assistance_type' => 'cash']);
    }
}
