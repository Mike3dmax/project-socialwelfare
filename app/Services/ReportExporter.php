<?php
namespace App\Services;

use App\Models\Beneficiary;
use App\Models\AssistanceDistribution;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportExporter
{
    public function exportBeneficiariesPDF($filters = [])
    {
        $query = Beneficiary::with('user');
        $this->applyBeneficiaryFilters($query, $filters);
        $beneficiaries = $query->get();

        $pdf = Pdf::loadView('pdf.beneficiary-report', compact('beneficiaries'));
        return $pdf->download('beneficiary-report-' . now()->format('Y-m-d') . '.pdf');
    }

    public function exportDistributionsPDF($filters = [])
    {
        $query = AssistanceDistribution::with('application.beneficiary.user', 'application.program');
        if (!empty($filters['date_from'])) $query->where('release_date', '>=', $filters['date_from']);
        if (!empty($filters['date_to'])) $query->where('release_date', '<=', $filters['date_to']);
        $distributions = $query->get();

        $pdf = Pdf::loadView('pdf.distribution-report', compact('distributions'));
        return $pdf->download('distribution-report-' . now()->format('Y-m-d') . '.pdf');
    }

    private function applyBeneficiaryFilters($query, $filters)
    {
        if (!empty($filters['category'])) $query->where('beneficiary_category', $filters['category']);
        if (!empty($filters['barangay'])) $query->where('address_barangay', $filters['barangay']);
        if (!empty($filters['status'])) $query->where('status', $filters['status']);
    }
}
