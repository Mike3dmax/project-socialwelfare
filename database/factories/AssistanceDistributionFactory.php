<?php
namespace Database\Factories;

use App\Models\Application;
use App\Models\AssistanceDistribution;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AssistanceDistributionFactory extends Factory
{
    protected $model = AssistanceDistribution::class;

    public function definition(): array
    {
        $methods = ['Cash', 'Bank Transfer', 'E-wallet', 'In-kind'];
        $method = fake()->randomElement($methods);

        return [
            'application_id' => Application::factory()->approved(),
            'release_date' => fake()->dateTimeBetween('-2 months', 'now'),
            'amount' => fake()->randomFloat(2, 1000, 50000),
            'distribution_method' => $method,
            'reference_number' => 'REF-' . fake()->unique()->numerify('########'),
            'released_by' => User::factory()->admin(),
            'beneficiary_signature_path' => fake()->optional(0.7)->imageUrl(),
            'photo_proof_path' => fake()->optional(0.5)->imageUrl(),
            'receipt_number' => 'RCT-' . fake()->unique()->numerify('########'),
            'items_distributed' => $method === 'In-kind' ? fake()->randomElement([
                'Rice, canned goods, noodles, coffee',
                'School supplies, uniform, bag',
                'Construction materials: plywood, nails, roofing',
                'Medicine pack, first aid kit',
                'Food pack, hygiene kit, blankets',
            ]) : null,
            'notes' => fake()->optional(0.5)->sentence(),
        ];
    }

    public function cash(): static
    {
        return $this->state(fn(array $attributes) => ['distribution_method' => 'Cash']);
    }

    public function bankTransfer(): static
    {
        return $this->state(fn(array $attributes) => ['distribution_method' => 'Bank Transfer']);
    }
}
