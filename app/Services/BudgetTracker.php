<?php
namespace App\Services;

use App\Models\BudgetAllocation;
use App\Models\Program;
use Illuminate\Support\Facades\DB;

class BudgetTracker
{
    public function getAllocateBudget(Program $program, float $amount, ?int $fiscalYear = null): BudgetAllocation
    {
        $fiscalYear = $fiscalYear ?? now()->year;

        $allocation = BudgetAllocation::firstOrNew([
            'fiscal_year' => $fiscalYear,
            'program_id' => $program->id,
        ]);

        if (!$allocation->exists) {
            $allocation->allocated_amount = $amount;
            $allocation->utilized_amount = 0;
            $allocation->remaining_amount = $amount;
            $allocation->save();

            $program->increment('total_budget', $amount);
            $program->increment('remaining_budget', $amount);
        }

        return $allocation;
    }

    public function deductBudget(Program $program, float $amount, ?int $fiscalYear = null): bool
    {
        $fiscalYear = $fiscalYear ?? now()->year;

        $allocation = BudgetAllocation::where([
            'fiscal_year' => $fiscalYear,
            'program_id' => $program->id,
        ])->first();

        if (!$allocation || $allocation->remaining_amount < $amount) {
            throw new \RuntimeException('Insufficient budget for program: ' . $program->name);
        }

        DB::transaction(function () use ($allocation, $program, $amount) {
            $allocation->decrement('remaining_amount', $amount);
            $allocation->increment('utilized_amount', $amount);
            $program->decrement('remaining_budget', $amount);
        });

        return true;
    }

    public function getRemainingBudget(Program $program, ?int $fiscalYear = null): float
    {
        $fiscalYear = $fiscalYear ?? now()->year;

        $allocation = BudgetAllocation::where([
            'fiscal_year' => $fiscalYear,
            'program_id' => $program->id,
        ])->first();

        return $allocation ? (float)$allocation->remaining_amount : 0;
    }

    public function getUtilizationRate(Program $program, ?int $fiscalYear = null): float
    {
        $fiscalYear = $fiscalYear ?? now()->year;

        $allocation = BudgetAllocation::where([
            'fiscal_year' => $fiscalYear,
            'program_id' => $program->id,
        ])->first();

        if (!$allocation || $allocation->allocated_amount <= 0) {
            return 0;
        }

        return round(($allocation->utilized_amount / $allocation->allocated_amount) * 100, 2);
    }

    public function getOverallUtilization(?int $fiscalYear = null): array
    {
        $fiscalYear = $fiscalYear ?? now()->year;

        $totals = BudgetAllocation::where('fiscal_year', $fiscalYear)
            ->select(
                DB::raw('SUM(allocated_amount) as total_allocated'),
                DB::raw('SUM(utilized_amount) as total_utilized'),
                DB::raw('SUM(remaining_amount) as total_remaining')
            )->first();

        return [
            'total_allocated' => (float)($totals->total_allocated ?? 0),
            'total_utilized' => (float)($totals->total_utilized ?? 0),
            'total_remaining' => (float)($totals->total_remaining ?? 0),
            'utilization_rate' => $totals->total_allocated > 0
                ? round(($totals->total_utilized / $totals->total_allocated) * 100, 2)
                : 0,
        ];
    }

    public function getProgramBudgetSummary(Program $program, ?int $fiscalYear = null): array
    {
        $fiscalYear = $fiscalYear ?? now()->year;

        $allocation = BudgetAllocation::where([
            'fiscal_year' => $fiscalYear,
            'program_id' => $program->id,
        ])->first();

        return [
            'program' => $program->name,
            'fiscal_year' => $fiscalYear,
            'allocated' => $allocation ? (float)$allocation->allocated_amount : 0,
            'utilized' => $allocation ? (float)$allocation->utilized_amount : 0,
            'remaining' => $allocation ? (float)$allocation->remaining_amount : 0,
            'utilization_rate' => $allocation && $allocation->allocated_amount > 0
                ? round(($allocation->utilized_amount / $allocation->allocated_amount) * 100, 2)
                : 0,
        ];
    }
}
