<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Beneficiary;
use App\Models\Program;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function index(Request $request)
    {
        $query = Application::with(['beneficiary.user', 'program']);

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }
        if ($programId = $request->get('program_id')) {
            $query->where('program_id', $programId);
        }
        if ($search = $request->get('search')) {
            $query->where('application_number', 'like', "%{$search}%")
                ->orWhereHas('beneficiary.user', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                });
        }

        $applications = $query->latest()->paginate(15);
        $programs = Program::where('is_active', true)->get();
        $statuses = ['draft', 'submitted', 'under_review', 'interview_scheduled', 'approved', 'rejected', 'completed'];

        return view('admin.applications.index', compact('applications', 'programs', 'statuses'));
    }

    public function show(Application $application)
    {
        $application->load(['beneficiary.user', 'beneficiary.documents', 'program', 'reviewedBy', 'assistanceDistribution']);
        return view('admin.applications.show', compact('application'));
    }

    public function approve(Request $request, Application $application)
    {
        $validated = $request->validate([
            'approved_amount' => 'required|numeric|min:0',
        ]);

        $application->update([
            'status' => 'approved',
            'approved_date' => now(),
            'approved_amount' => $validated['approved_amount'],
            'reviewed_by' => auth()->id(),
            'reviewed_date' => now(),
        ]);

        if ($application->program) {
            $application->program->decrement('remaining_budget', $validated['approved_amount']);
        }

        return back()->with('success', 'Application approved successfully.');
    }

    public function reject(Request $request, Application $application)
    {
        $validated = $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ]);

        $application->update([
            'status' => 'rejected',
            'rejection_reason' => $validated['rejection_reason'],
            'reviewed_by' => auth()->id(),
            'reviewed_date' => now(),
        ]);

        return back()->with('success', 'Application rejected.');
    }

    public function scheduleInterview(Request $request, Application $application)
    {
        $validated = $request->validate([
            'interview_date' => 'required|date|after:now',
        ]);

        $application->update([
            'status' => 'interview_scheduled',
            'interview_date' => $validated['interview_date'],
        ]);

        return back()->with('success', 'Interview scheduled successfully.');
    }

    public function requestDocuments(Request $request, Application $application)
    {
        $validated = $request->validate([
            'additional_requirements' => 'required|string|max:1000',
        ]);

        $existing = $application->additional_requirements;
        $requirements = $existing ? $existing . "\n" . $validated['additional_requirements'] : $validated['additional_requirements'];

        $application->update([
            'additional_requirements' => $requirements,
            'status' => 'under_review',
        ]);

        return back()->with('success', 'Additional documents requested.');
    }

    public function assessment(Request $request, Application $application)
    {
        $validated = $request->validate([
            'interview_notes' => 'nullable|string',
            'assessment_notes' => 'nullable|string',
        ]);

        $application->update($validated);

        return back()->with('success', 'Assessment saved successfully.');
    }
}
