<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AssistanceDistribution;
use App\Models\Application;
use App\Models\Program;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class DistributionController extends Controller
{
    public function index(Request $request)
    {
        $query = AssistanceDistribution::with(['application.beneficiary.user', 'application.program', 'releasedBy']);

        if ($programId = $request->get('program_id')) {
            $query->whereHas('application', function ($q) use ($programId) {
                $q->where('program_id', $programId);
            });
        }
        if ($method = $request->get('distribution_method')) {
            $query->where('distribution_method', $method);
        }
        if ($from = $request->get('from')) {
            $query->whereDate('release_date', '>=', $from);
        }
        if ($to = $request->get('to')) {
            $query->whereDate('release_date', '<=', $to);
        }

        $distributions = $query->latest('release_date')->paginate(15);
        $programs = Program::where('is_active', true)->get();

        return view('admin.distributions.index', compact('distributions', 'programs'));
    }

    public function create()
    {
        $approvedApplications = Application::with(['beneficiary.user', 'program'])
            ->where('status', 'approved')
            ->whereDoesntHave('assistanceDistribution')
            ->latest()
            ->get();

        return view('admin.distributions.create', compact('approvedApplications'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'application_id' => 'required|exists:applications,id',
            'release_date' => 'required|date',
            'amount' => 'required|numeric|min:0',
            'distribution_method' => 'required|string',
            'reference_number' => 'nullable|string|max:255',
            'items_distributed' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $application = Application::findOrFail($validated['application_id']);

        $validated['released_by'] = auth()->id();
        $validated['receipt_number'] = 'RCP-' . strtoupper(uniqid());

        $distribution = AssistanceDistribution::create($validated);

        $application->update(['status' => 'completed']);

        return redirect()->route('admin.distributions.show', $distribution)
            ->with('success', 'Distribution recorded successfully.');
    }

    public function show(AssistanceDistribution $distribution)
    {
        $distribution->load(['application.beneficiary.user', 'application.program', 'releasedBy']);
        return view('admin.distributions.show', compact('distribution'));
    }

    public function printReceipt(AssistanceDistribution $distribution)
    {
        $distribution->load(['application.beneficiary.user', 'application.program', 'releasedBy']);

        $pdf = Pdf::loadView('admin.distributions.receipt', compact('distribution'));
        return $pdf->download('receipt-' . $distribution->receipt_number . '.pdf');
    }
}
