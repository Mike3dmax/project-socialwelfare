<?php
namespace App\Http\Controllers\Beneficiary;

use App\Http\Controllers\Controller;
use App\Models\Grievance;
use Illuminate\Http\Request;

class GrievanceController extends Controller
{
    public function index()
    {
        $grievances = Grievance::where('beneficiary_id', auth()->user()->beneficiary->id)
            ->latest()->paginate(10);
        return view('beneficiary.grievances.index', compact('grievances'));
    }

    public function create()
    {
        $types = config('welfare.grievance_types', ['Against Social Worker', 'Delayed Aid', 'Unfair Rejection', 'Missing Benefits', 'Harassment', 'Others']);
        return view('beneficiary.grievances.create', compact('types'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'complaint_type' => 'required|string',
            'description' => 'required|string|max:2000',
            'evidence' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        $evidencePath = null;
        if ($request->hasFile('evidence')) {
            $evidencePath = $request->file('evidence')->store('grievance-evidence', 'public');
        }

        Grievance::create([
            'beneficiary_id' => auth()->user()->beneficiary->id,
            'complaint_type' => $validated['complaint_type'],
            'description' => $validated['description'],
            'evidence_path' => $evidencePath,
            'status' => 'submitted',
            'submitted_date' => now(),
        ]);

        return redirect()->route('beneficiary.grievances.index')
            ->with('success', 'Your complaint has been submitted successfully.');
    }

    public function show(Grievance $grievance)
    {
        if ($grievance->beneficiary_id !== auth()->user()->beneficiary->id) {
            abort(403);
        }
        return view('beneficiary.grievances.show', compact('grievance'));
    }
}
