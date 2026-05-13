<?php
namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class BeneficiaryLayout extends Component
{
    public function render(): View
    {
        return view('layouts.beneficiary');
    }
}
