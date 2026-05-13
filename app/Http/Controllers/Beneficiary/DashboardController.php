<?php
namespace App\Http\Controllers\Beneficiary;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\AssistanceDistribution;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $beneficiary = $user->beneficiary;

        if (!$beneficiary) {
            return redirect()->route('beneficiary.profile.edit')
                ->with('warning', 'Please complete your profile to access the dashboard.');
        }

        $activeApplications = Application::where('beneficiary_id', $beneficiary->id)
            ->whereIn('status', ['submitted', 'under_review', 'interview_scheduled'])
            ->count();

        $approvedCount = Application::where('beneficiary_id', $beneficiary->id)
            ->where('status', 'approved')
            ->count();

        $totalAssistance = AssistanceDistribution::whereIn('application_id',
            Application::where('beneficiary_id', $beneficiary->id)->pluck('id')
        )->sum('amount');

        $unreadNotifications = Notification::where('user_id', $user->id)
            ->where('is_read', false)
            ->count();

        $applications = Application::where('beneficiary_id', $beneficiary->id)
            ->with('program')
            ->latest()
            ->take(5)
            ->get();

        $recentNotifications = Notification::where('user_id', $user->id)
            ->latest()
            ->take(10)
            ->get();

        return view('beneficiary.dashboard.index', compact(
            'activeApplications', 'approvedCount', 'totalAssistance',
            'unreadNotifications', 'applications', 'recentNotifications', 'beneficiary'
        ));
    }
}
