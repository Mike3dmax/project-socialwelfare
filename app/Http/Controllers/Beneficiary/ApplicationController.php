<?php
namespace App\Http\Controllers\Beneficiary;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Program;
use App\Models\BeneficiaryDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ApplicationController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $beneficiary = $user->beneficiary;

        $applications = Application::where('beneficiary_id', $beneficiary->id)
            ->with('program')
            ->latest()
            ->paginate(15);

        return view('beneficiary.applications.index', compact('applications'));
    }

    public function create()
    {
        $programs = Program::where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('end_date')->orWhere('end_date', '>=', now());
            })
            ->get();

        return view('beneficiary.applications.create', compact('programs'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $beneficiary = $user->beneficiary;

        $validated = $request->validate([
            'program_id' => 'required|exists:programs,id',
            'reason_for_assistance' => 'required|string|max:2000',
            'previous_assistance' => 'nullable|string|max:1000',
            'documents.*' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        $application = Application::create([
            'beneficiary_id' => $beneficiary->id,
            'program_id' => $validated['program_id'],
            'application_number' => 'APP-' . strtoupper(uniqid()),
            'reason_for_assistance' => $validated['reason_for_assistance'],
            'previous_assistance' => $validated['previous_assistance'] ?? null,
            'status' => 'draft',
        ]);

        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $document) {
                $path = $document->store('application-documents/' . $application->id, 'public');
                BeneficiaryDocument::create([
                    'beneficiary_id' => $beneficiary->id,
                    'document_type' => 'application_support',
                    'file_path' => $path,
                    'uploaded_at' => now(),
                ]);
            }
        }

        return redirect()->route('beneficiary.applications.show', $application)
            ->with('success', 'Application saved as draft.');
    }

    public function show(Application $application)
    {
        $this->authorizeBeneficiary($application);
        $application->load(['program', 'beneficiary.documents']);
        return view('beneficiary.applications.show', compact('application'));
    }

    public function edit(Application $application)
    {
        $this->authorizeBeneficiary($application);

        if ($application->status !== 'draft') {
            return back()->with('error', 'Only draft applications can be edited.');
        }

        $programs = Program::where('is_active', true)->get();
        return view('beneficiary.applications.edit', compact('application', 'programs'));
    }

    public function update(Request $request, Application $application)
    {
        $this->authorizeBeneficiary($application);

        if ($application->status !== 'draft') {
            return back()->with('error', 'Only draft applications can be updated.');
        }

        $validated = $request->validate([
            'program_id' => 'required|exists:programs,id',
            'reason_for_assistance' => 'required|string|max:2000',
            'previous_assistance' => 'nullable|string|max:1000',
        ]);

        $application->update($validated);

        return redirect()->route('beneficiary.applications.show', $application)
            ->with('success', 'Application updated.');
    }

    public function submit(Application $application)
    {
        $this->authorizeBeneficiary($application);

        if ($application->status !== 'draft') {
            return back()->with('error', 'Application is already submitted.');
        }

        $application->update([
            'status' => 'submitted',
            'submitted_date' => now(),
        ]);

        return redirect()->route('beneficiary.applications.show', $application)
            ->with('success', 'Application submitted successfully.');
    }

    public function destroy(Application $application)
    {
        $this->authorizeBeneficiary($application);

        if ($application->status !== 'draft') {
            return back()->with('error', 'Only draft applications can be deleted.');
        }

        $application->delete();
        return redirect()->route('beneficiary.applications.index')
            ->with('success', 'Application draft deleted.');
    }

    private function authorizeBeneficiary(Application $application)
    {
        $beneficiary = Auth::user()->beneficiary;
        if ($application->beneficiary_id !== $beneficiary->id) {
            abort(403, 'Unauthorized access to this application.');
        }
    }
}
