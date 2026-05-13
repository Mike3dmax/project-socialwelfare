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
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function beneficiaries(Request $request)
    {
        $query = Beneficiary::with('user');

        if ($barangay = $request->get('barangay')) {
            $query->where('address_barangay', $barangay);
        }
        if ($category = $request->get('category')) {
            $query->where('beneficiary_category', $category);
        }
        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $beneficiaries = $query->latest()->get();
        $barangays = Beneficiary::whereNotNull('address_barangay')->distinct()->pluck('address_barangay');
        $categories = config('welfare.beneficiary_categories', []);

        return view('admin.reports.beneficiaries', compact('beneficiaries', 'barangays', 'categories'));
    }

    public function exportBeneficiaries($format)
    {
        $beneficiaries = Beneficiary::with('user')->latest()->get();

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('admin.reports.exports.beneficiaries-pdf', compact('beneficiaries'));
            return $pdf->download('beneficiaries-report-' . now()->format('Y-m-d') . '.pdf');
        }

        return back()->with('error', 'Unsupported export format.');
    }

    public function distributions(Request $request)
    {
        $query = AssistanceDistribution::with(['application.beneficiary.user', 'application.program', 'releasedBy']);

        if ($from = $request->get('from')) {
            $query->whereDate('release_date', '>=', $from);
        }
        if ($to = $request->get('to')) {
            $query->whereDate('release_date', '<=', $to);
        }
        if ($programId = $request->get('program_id')) {
            $query->whereHas('application', function ($q) use ($programId) {
                $q->where('program_id', $programId);
            });
        }

        $distributions = $query->latest('release_date')->get();
        $programs = Program::where('is_active', true)->get();
        $totalAmount = $distributions->sum('amount');

        return view('admin.reports.distributions', compact('distributions', 'programs', 'totalAmount'));
    }

    public function exportDistributions($format)
    {
        $distributions = AssistanceDistribution::with(['application.beneficiary.user', 'application.program'])
            ->latest('release_date')->get();
        $totalAmount = $distributions->sum('amount');

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('admin.reports.exports.distributions-pdf', compact('distributions', 'totalAmount'));
            return $pdf->download('distributions-report-' . now()->format('Y-m-d') . '.pdf');
        }

        return back()->with('error', 'Unsupported export format.');
    }

    public function programs()
    {
        $programs = Program::withCount('applications')->latest()->get();
        $totalBudget = $programs->sum('total_budget');
        $totalRemaining = $programs->sum('remaining_budget');
        $totalUtilized = $totalBudget - $totalRemaining;

        return view('admin.reports.programs', compact('programs', 'totalBudget', 'totalRemaining', 'totalUtilized'));
    }

    public function demographics()
    {
        $genderDistribution = Beneficiary::selectRaw('gender, COUNT(*) as count')
            ->whereNotNull('gender')
            ->groupBy('gender')->pluck('count', 'gender');

        $barangayDistribution = Beneficiary::selectRaw('address_barangay, COUNT(*) as count')
            ->whereNotNull('address_barangay')
            ->groupBy('address_barangay')->orderByDesc('count')->get();

        $ageGroups = Beneficiary::selectRaw('
            CASE
                WHEN CAST(strftime("%Y", "now") - strftime("%Y", date_of_birth) AS INTEGER) < 18 THEN "0-17"
                WHEN CAST(strftime("%Y", "now") - strftime("%Y", date_of_birth) AS INTEGER) BETWEEN 18 AND 30 THEN "18-30"
                WHEN CAST(strftime("%Y", "now") - strftime("%Y", date_of_birth) AS INTEGER) BETWEEN 31 AND 45 THEN "31-45"
                WHEN CAST(strftime("%Y", "now") - strftime("%Y", date_of_birth) AS INTEGER) BETWEEN 46 AND 60 THEN "46-60"
                ELSE "60+"
            END as age_group, COUNT(*) as count
        ')->whereNotNull('date_of_birth')
            ->groupBy('age_group')->pluck('count', 'age_group');

        $categoryDistribution = Beneficiary::selectRaw('beneficiary_category, COUNT(*) as count')
            ->whereNotNull('beneficiary_category')
            ->groupBy('beneficiary_category')->pluck('count', 'beneficiary_category');

        $civilStatusDistribution = Beneficiary::selectRaw('civil_status, COUNT(*) as count')
            ->whereNotNull('civil_status')
            ->groupBy('civil_status')->pluck('count', 'civil_status');

        return view('admin.reports.demographics', compact(
            'genderDistribution', 'barangayDistribution',
            'ageGroups', 'categoryDistribution', 'civilStatusDistribution'
        ));
    }

    public function cases(Request $request)
    {
        $query = CaseManagement::with(['beneficiary.user', 'assignedSocialWorker']);

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }
        if ($type = $request->get('case_type')) {
            $query->where('case_type', $type);
        }

        $cases = $query->latest('opening_date')->get();

        $casesByType = CaseManagement::selectRaw('case_type, COUNT(*) as count')
            ->groupBy('case_type')->pluck('count', 'case_type');
        $casesByStatus = CaseManagement::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')->pluck('count', 'status');
        $casesByRisk = CaseManagement::selectRaw('risk_level, COUNT(*) as count')
            ->whereNotNull('risk_level')
            ->groupBy('risk_level')->pluck('count', 'risk_level');

        return view('admin.reports.cases', compact('cases', 'casesByType', 'casesByStatus', 'casesByRisk'));
    }

    public function financial(Request $request)
    {
        $year = $request->get('year', now()->year);

        $monthlyDistribution = AssistanceDistribution::selectRaw(
            'strftime("%m", release_date) as month, SUM(amount) as total'
        )->whereYear('release_date', $year)
            ->groupBy('month')->orderBy('month')->pluck('total', 'month');

        $programExpenditure = DB::table('assistance_distributions')
            ->join('applications', 'assistance_distributions.application_id', '=', 'applications.id')
            ->join('programs', 'applications.program_id', '=', 'programs.id')
            ->selectRaw('programs.name, SUM(assistance_distributions.amount) as total')
            ->whereYear('assistance_distributions.release_date', $year)
            ->groupBy('programs.name')->pluck('total', 'name');

        $totalBudget = Program::sum('total_budget');
        $totalDistributed = AssistanceDistribution::whereYear('release_date', $year)->sum('amount');
        $budgetUtilization = $totalBudget > 0 ? round(($totalDistributed / $totalBudget) * 100, 2) : 0;

        $programBudgetUtilization = Program::selectRaw('name, total_budget, remaining_budget')
            ->where('is_active', true)->get();

        return view('admin.reports.financial', compact(
            'year', 'monthlyDistribution', 'programExpenditure',
            'totalBudget', 'totalDistributed', 'budgetUtilization', 'programBudgetUtilization'
        ));
    }

    public function grievances(Request $request)
    {
        $query = Grievance::with(['beneficiary.user', 'assignedInvestigator']);

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }
        if ($from = $request->get('from')) {
            $query->whereDate('submitted_date', '>=', $from);
        }
        if ($to = $request->get('to')) {
            $query->whereDate('submitted_date', '<=', $to);
        }

        $grievances = $query->latest('submitted_date')->get();

        $byType = Grievance::selectRaw('complaint_type, COUNT(*) as count')
            ->groupBy('complaint_type')->pluck('count', 'complaint_type');
        $byStatus = Grievance::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')->pluck('count', 'status');

        return view('admin.reports.grievances', compact('grievances', 'byType', 'byStatus'));
    }
}
