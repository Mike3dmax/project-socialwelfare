<?php
namespace App\Services;

use App\Models\CaseManagement;

class CaseNumberGenerator
{
    public function generate(): string
    {
        $year = now()->year;
        $lastCase = CaseManagement::whereYear('created_at', $year)
            ->orderBy('id', 'desc')->first();

        $sequence = $lastCase ? intval(substr($lastCase->case_number, -4)) + 1 : 1;
        return 'CAS-' . $year . '-' . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }

    public function generateApplicationNumber(): string
    {
        $year = now()->year;
        $lastApp = \App\Models\Application::whereYear('created_at', $year)
            ->orderBy('id', 'desc')->first();

        $sequence = $lastApp ? intval(substr($lastApp->application_number, -4)) + 1 : 1;
        return 'APP-' . $year . '-' . str_pad($sequence, 4, '0', STR_PAD_LEFT);
    }
}
