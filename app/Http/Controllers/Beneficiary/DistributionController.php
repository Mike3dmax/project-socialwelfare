<?php
namespace App\Http\Controllers\Beneficiary;

use App\Http\Controllers\Controller;
use App\Models\AssistanceDistribution;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class DistributionController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $beneficiary = $user->beneficiary;

        $applicationIds = Application::where('beneficiary_id', $beneficiary->id)->pluck('id');

        $distributions = AssistanceDistribution::whereIn('application_id', $applicationIds)
            ->with(['application.program'])
            ->latest('release_date')
            ->paginate(15);

        return view('beneficiary.distributions.index', compact('distributions'));
    }

    public function show(AssistanceDistribution $distribution)
    {
        $this->authorizeBeneficiary($distribution);
        $distribution->load(['application.program', 'releasedBy']);
        return view('beneficiary.distributions.show', compact('distribution'));
    }

    public function downloadReceipt(AssistanceDistribution $distribution)
    {
        $this->authorizeBeneficiary($distribution);
        $distribution->load(['application.beneficiary.user', 'application.program', 'releasedBy']);

        $pdf = Pdf::loadView('beneficiary.distributions.receipt', compact('distribution'));
        return $pdf->download('receipt-' . $distribution->receipt_number . '.pdf');
    }

    private function authorizeBeneficiary(AssistanceDistribution $distribution)
    {
        $beneficiary = Auth::user()->beneficiary;
        $applicationIds = Application::where('beneficiary_id', $beneficiary->id)->pluck('id');

        if (!in_array($distribution->application_id, $applicationIds->toArray())) {
            abort(403, 'Unauthorized access to this distribution.');
        }
    }
}
