<?php
namespace Database\Factories;

use App\Models\Beneficiary;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class BeneficiaryFactory extends Factory
{
    protected $model = Beneficiary::class;

    public function definition(): array
    {
        $categories = ['Senior Citizen', 'PWD', 'Single Parent', 'Unemployed', 'Disaster Victim'];
        $barangays = ['Barangay Poblacion', 'Barangay San Jose', 'Barangay Santo Niño', 'Barangay San Miguel', 'Barangay San Roque', 'Barangay San Isidro', 'Barangay San Antonio', 'Barangay San Vicente', 'Barangay San Pedro', 'Barangay San Juan'];
        $cities = ['Manila', 'Quezon City', 'Caloocan', 'Pasig', 'Makati', 'Taguig', 'Mandaluyong', 'Marikina', 'Pasay', 'Parañaque'];
        $statuses = ['active', 'pending_verification', 'inactive'];
        $bloodTypes = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
        $civilStatuses = ['Single', 'Married', 'Widowed', 'Separated'];
        $relationships = ['Spouse', 'Child', 'Parent', 'Sibling', 'Relative'];

        return [
            'user_id' => User::factory(),
            'date_of_birth' => fake()->date('Y-m-d', '-18 years'),
            'gender' => fake()->randomElement(['Male', 'Female']),
            'civil_status' => fake()->randomElement($civilStatuses),
            'blood_type' => fake()->randomElement($bloodTypes),
            'phone' => fake()->numerify('09##########'),
            'alternative_contact' => fake()->optional(0.3)->numerify('09##########'),
            'address_street' => fake()->streetAddress(),
            'address_barangay' => fake()->randomElement($barangays),
            'city' => fake()->randomElement($cities),
            'province' => 'Metro Manila',
            'zip_code' => fake()->postcode(),
            'social_pension_id' => fake()->optional(0.2)->numerify('SPN-######'),
            'pwd_id' => fake()->optional(0.15)->numerify('PWD-######'),
            'philhealth_number' => fake()->optional(0.6)->numerify('#############'),
            'national_id' => fake()->optional(0.5)->numerify('#############'),
            'household_size' => fake()->numberBetween(1, 10),
            'dependents_count' => fake()->numberBetween(0, 6),
            'monthly_income' => fake()->randomFloat(2, 1000, 50000),
            'income_source' => fake()->randomElement(['Self-Employed', 'Laborer', 'Vendor', 'Driver', 'Domestic Helper', 'None']),
            'occupation' => fake()->randomElement(['None', 'Street Vendor', 'Construction Worker', 'Tricycle Driver', 'Housekeeper', 'Janitor', 'Security Guard']),
            'beneficiary_category' => fake()->randomElement($categories),
            'medical_conditions' => fake()->optional(0.4)->randomElement(['None', 'Hypertension', 'Diabetes', 'Asthma', 'Heart Disease', 'Arthritis']),
            'emergency_contact_name' => fake()->name(),
            'emergency_contact_phone' => fake()->numerify('09##########'),
            'emergency_contact_relationship' => fake()->randomElement($relationships),
            'status' => fake()->randomElement($statuses),
            'verification_date' => fake()->optional(0.7)->dateTimeThisYear(),
            'verified_by' => null,
            'deactivation_reason' => null,
        ];
    }

    public function active(): static
    {
        return $this->state(fn(array $attributes) => ['status' => 'active']);
    }

    public function senior(): static
    {
        return $this->state(fn(array $attributes) => ['beneficiary_category' => 'Senior Citizen']);
    }

    public function pwd(): static
    {
        return $this->state(fn(array $attributes) => ['beneficiary_category' => 'PWD']);
    }
}
