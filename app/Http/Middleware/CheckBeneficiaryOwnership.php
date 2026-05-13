<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckBeneficiaryOwnership
{
    public function handle(Request $request, Closure $next): Response
    {
        $beneficiary = $request->route('beneficiary');
        if ($beneficiary && $beneficiary->user_id !== auth()->id()) {
            abort(403, 'Unauthorized access to this beneficiary record.');
        }
        return $next($request);
    }
}
