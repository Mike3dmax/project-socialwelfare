<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Beneficiary;
use App\Models\Application;
use App\Models\AssistanceDistribution;
use App\Models\Program;
use App\Models\CaseManagement;
use App\Models\Grievance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_beneficiaries' => Beneficiary::count(),
            'pending_applications' => Application::whereIn('status', ['submitted', 'under_review'])->count(),
            'active_cases' => CaseManagement::whereIn('status', ['open', 'in_progress'])->count(),
            'active_programs' => Program::where('is_active', true)->where(function ($q) {
                $q->whereNull('end_date')->orWhere('end_date', '>=', now());
            })->count(),
            'total_distributed_month' => AssistanceDistribution::whereMonth('release_date', now()->month)
                ->whereYear('release_date', now()->year)->sum('amount'),
            'beneficiaries_served_year' => AssistanceDistribution::whereYear('release_date', now()->year)
                ->distinct('application_id')->count('application_id'),
        ];

        $monthlyDistribution = AssistanceDistribution::selectRaw('strftime("%m", release_date) as month, SUM(amount) as total')
            ->whereYear('release_date', now()->year)
            ->groupBy('month')->orderBy('month')->pluck('total', 'month')->toArray();

        $categoryDistribution = Beneficiary::selectRaw('beneficiary_category, COUNT(*) as count')
            ->whereNotNull('beneficiary_category')
            ->groupBy('beneficiary_category')->pluck('count', 'beneficiary_category')->toArray();

        $programDistribution = DB::table('assistance_distributions')
            ->join('applications', 'assistance_distributions.application_id', '=', 'applications.id')
            ->join('programs', 'applications.program_id', '=', 'programs.id')
            ->selectRaw('programs.program_type, SUM(assistance_distributions.amount) as total')
            ->groupBy('programs.program_type')->pluck('total', 'program_type')->toArray();

        $statusBreakdown = Application::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')->pluck('count', 'status')->toArray();

        $recentActivity = Application::with(['beneficiary', 'program'])
            ->latest()->take(10)->get();

        $barangayData = Beneficiary::selectRaw('address_barangay, COUNT(*) as count')
            ->whereNotNull('address_barangay')
            ->groupBy('address_barangay')->orderByDesc('count')->get();

        $totalBudget = Program::sum('total_budget');
        $totalRemaining = Program::sum('remaining_budget');
        $budgetUtilization = $totalBudget > 0 ? round((($totalBudget - $totalRemaining) / $totalBudget) * 100) : 0;

        $recentGrievances = Grievance::with('beneficiary')->latest()->take(5)->get();

        return view('admin.dashboard.index', compact(
            'stats', 'monthlyDistribution', 'categoryDistribution',
            'programDistribution', 'statusBreakdown', 'recentActivity',
            'barangayData', 'budgetUtilization', 'recentGrievances'
        ));
    }
}
