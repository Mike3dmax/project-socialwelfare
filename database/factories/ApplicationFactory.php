<?php
namespace Database\Factories;

use App\Models\Application;
use App\Models\Beneficiary;
use App\Models\Program;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ApplicationFactory extends Factory
{
    protected $model = Application::class;

    public function definition(): array
    {
        $statuses = ['submitted', 'under_review', 'interview_scheduled', 'approved', 'rejected', 'completed', 'draft'];
        $status = fake()->randomElement($statuses);
        $submittedDate = fake()->dateTimeBetween('-3 months', 'now');

        return [
            'beneficiary_id' => Beneficiary::factory(),
            'program_id' => Program::factory(),
            'application_number' => 'APP-' . fake()->year() . '-' . fake()->unique()->numerify('#####'),
            'reason_for_assistance' => fake()->sentence(),
            'previous_assistance' => fake()->optional(0.3)->sentence(),
            'signature' => 'data:image/png;base64,' . fake()->sha256(),
            'status' => $status,
            'submitted_date' => $submittedDate,
            'reviewed_by' => in_array($status, ['under_review', 'interview_scheduled', 'approved', 'rejected', 'completed']) ? User::factory()->admin() : null,
            'reviewed_date' => in_array($status, ['under_review', 'interview_scheduled', 'approved', 'rejected', 'completed']) ? fake()->dateTimeBetween($submittedDate, '+10 days') : null,
            'interview_date' => in_array($status, ['interview_scheduled', 'approved', 'rejected', 'completed']) ? fake()->dateTimeBetween($submittedDate, '+20 days') : null,
            'interview_notes' => in_array($status, ['interview_scheduled', 'approved', 'rejected', 'completed']) ? fake()->optional(0.7)->sentence() : null,
            'assessment_notes' => in_array($status, ['under_review', 'interview_scheduled', 'approved', 'rejected', 'completed']) ? fake()->optional(0.8)->sentence() : null,
            'approved_amount' => in_array($status, ['approved', 'completed']) ? fake()->randomFloat(2, 1000, 50000) : null,
            'approved_date' => in_array($status, ['approved', 'completed']) ? fake()->dateTimeBetween($submittedDate, '+30 days') : null,
            'rejection_reason' => $status === 'rejected' ? fake()->sentence() : null,
            'additional_requirements' => fake()->optional(0.2)->sentence(),
        ];
    }

    public function draft(): static
    {
        return $this->state(fn(array $attributes) => ['status' => 'draft', 'submitted_date' => null]);
    }

    public function submitted(): static
    {
        return $this->state(fn(array $attributes) => ['status' => 'submitted']);
    }

    public function approved(): static
    {
        return $this->state(fn(array $attributes) => ['status' => 'approved']);
    }

    public function rejected(): static
    {
        return $this->state(fn(array $attributes) => ['status' => 'rejected']);
    }
}
