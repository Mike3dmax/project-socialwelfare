<?php
namespace App\Services;

use App\Models\Beneficiary;
use App\Models\Program;

class EligibilityChecker
{
    public function check(Beneficiary $beneficiary, Program $program): array
    {
        $results = [];
        $criteria = $program->eligibility_criteria;

        if (empty($criteria)) {
            return ['eligible' => true, 'reasons' => []];
        }

        $criteria = is_string($criteria) ? json_decode($criteria, true) : $criteria;

        foreach ($criteria as $key => $value) {
            $check = $this->evaluateCriterion($beneficiary, $key, $value);
            $results[] = $check;
        }

        $failed = array_filter($results, fn($r) => !$r['passed']);

        return [
            'eligible' => empty($failed),
            'reasons' => array_map(fn($r) => $r['reason'], $failed),
        ];
    }

    public function checkByCategory(Beneficiary $beneficiary, string $category): array
    {
        return [
            'eligible' => $beneficiary->beneficiary_category === $category,
            'reasons' => $beneficiary->beneficiary_category !== $category
                ? ['Beneficiary category does not match required category: ' . $category]
                : [],
        ];
    }

    public function checkByIncome(Beneficiary $beneficiary, float $maxIncome): array
    {
        $income = $beneficiary->monthly_income ?? 0;
        return [
            'eligible' => $income <= $maxIncome,
            'reasons' => $income > $maxIncome
                ? ['Monthly income of ₱' . number_format($income, 2) . ' exceeds the maximum of ₱' . number_format($maxIncome, 2)]
                : [],
        ];
    }

    private function evaluateCriterion(Beneficiary $beneficiary, string $key, $value): array
    {
        switch ($key) {
            case 'min_age':
                $age = $beneficiary->date_of_birth ? $beneficiary->date_of_birth->age : 0;
                return [
                    'passed' => $age >= (int)$value,
                    'reason' => "Minimum age requirement of {$value} years not met (current: {$age})",
                ];

            case 'max_age':
                $age = $beneficiary->date_of_birth ? $beneficiary->date_of_birth->age : 0;
                return [
                    'passed' => $age <= (int)$value,
                    'reason' => "Maximum age requirement of {$value} years exceeded (current: {$age})",
                ];

            case 'max_income':
                return $this->checkByIncome($beneficiary, (float)$value);

            case 'category':
                return $this->checkByCategory($beneficiary, $value);

            case 'barangay':
                return [
                    'passed' => strcasecmp($beneficiary->address_barangay ?? '', $value) === 0,
                    'reason' => "Must be a resident of {$value}",
                ];

            case 'household_size_max':
                return [
                    'passed' => ($beneficiary->household_size ?? 0) <= (int)$value,
                    'reason' => "Household size exceeds maximum of {$value}",
                ];

            case 'pwd_required':
                return [
                    'passed' => $value ? !empty($beneficiary->pwd_id) : true,
                    'reason' => 'PWD ID is required for this program',
                ];

            case 'senior_required':
                return [
                    'passed' => $value ? !empty($beneficiary->social_pension_id) : true,
                    'reason' => 'Social pension ID is required for this program',
                ];

            default:
                return ['passed' => true, 'reason' => ''];
        }
    }
}
