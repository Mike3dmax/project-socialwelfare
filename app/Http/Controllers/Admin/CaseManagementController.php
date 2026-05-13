<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CaseManagement;
use App\Models\Beneficiary;
use App\Models\User;
use Illuminate\Http\Request;

class CaseManagementController extends Controller
{
    public function index(Request $request)
    {
        $query = CaseManagement::with(['beneficiary.user', 'assignedSocialWorker']);

        if ($type = $request->get('case_type')) {
            $query->where('case_type', $type);
        }
        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }
        if ($risk = $request->get('risk_level')) {
            $query->where('risk_level', $risk);
        }
        if ($search = $request->get('search')) {
            $query->where('case_number', 'like', "%{$search}%")
                ->orWhereHas('beneficiary.user', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                });
        }

        $cases = $query->latest('opening_date')->paginate(15);
        $socialWorkers = User::where('role', 'admin')->get();
        $caseTypes = ['child_protection', 'women_protection', 'senior_citizen', 'pwd', 'family', 'medical', 'emergency', 'other'];
        $riskLevels = ['low', 'medium', 'high', 'critical'];

        return view('admin.case-management.index', compact('cases', 'socialWorkers', 'caseTypes', 'riskLevels'));
    }

    public function create()
    {
        $beneficiaries = Beneficiary::with('user')->where('status', 'active')->get();
        $socialWorkers = User::where('role', 'admin')->get();
        $caseTypes = ['child_protection', 'women_protection', 'senior_citizen', 'pwd', 'family', 'medical', 'emergency', 'other'];
        $riskLevels = ['low', 'medium', 'high', 'critical'];

        return view('admin.case-management.create', compact('beneficiaries', 'socialWorkers', 'caseTypes', 'riskLevels'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'beneficiary_id' => 'required|exists:beneficiaries,id',
            'case_type' => 'required|string',
            'risk_level' => 'required|string',
            'intervention_plan' => 'nullable|string',
            'case_notes' => 'nullable|string',
            'referral_agency' => 'nullable|string|max:255',
            'next_follow_up' => 'nullable|date',
        ]);

        $validated['case_number'] = 'CAS-' . strtoupper(uniqid());
        $validated['status'] = 'open';
        $validated['opening_date'] = now();
        $validated['progress_percentage'] = 0;

        CaseManagement::create($validated);

        return redirect()->route('admin.case-management.index')
            ->with('success', 'Case created successfully.');
    }

    public function show(CaseManagement $caseManagement)
    {
        $caseManagement->load(['beneficiary.user', 'beneficiary.documents', 'assignedSocialWorker']);
        return view('admin.case-management.show', compact('caseManagement'));
    }

    public function edit(CaseManagement $caseManagement)
    {
        $beneficiaries = Beneficiary::with('user')->where('status', 'active')->get();
        $socialWorkers = User::where('role', 'admin')->get();
        $caseTypes = ['child_protection', 'women_protection', 'senior_citizen', 'pwd', 'family', 'medical', 'emergency', 'other'];
        $riskLevels = ['low', 'medium', 'high', 'critical'];

        return view('admin.case-management.edit', compact('caseManagement', 'beneficiaries', 'socialWorkers', 'caseTypes', 'riskLevels'));
    }

    public function update(Request $request, CaseManagement $caseManagement)
    {
        $validated = $request->validate([
            'case_type' => 'required|string',
            'risk_level' => 'required|string',
            'intervention_plan' => 'nullable|string',
            'case_notes' => 'nullable|string',
            'referral_agency' => 'nullable|string|max:255',
            'next_follow_up' => 'nullable|date',
            'progress_percentage' => 'nullable|numeric|min:0|max:100',
        ]);

        $caseManagement->update($validated);

        return redirect()->route('admin.case-management.index')
            ->with('success', 'Case updated successfully.');
    }

    public function assignWorker(Request $request, CaseManagement $caseManagement)
    {
        $validated = $request->validate([
            'assigned_social_worker_id' => 'required|exists:users,id',
        ]);

        $caseManagement->update($validated);

        return back()->with('success', 'Social worker assigned successfully.');
    }

    public function close(Request $request, CaseManagement $caseManagement)
    {
        $validated = $request->validate([
            'outcome' => 'required|string|max:1000',
        ]);

        $caseManagement->update([
            'status' => 'closed',
            'closure_date' => now(),
            'outcome' => $validated['outcome'],
            'progress_percentage' => 100,
        ]);

        return back()->with('success', 'Case closed successfully.');
    }
}
