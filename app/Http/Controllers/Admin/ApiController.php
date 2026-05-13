<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Beneficiary;
use App\Models\Application;
use App\Models\AssistanceDistribution;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApiController extends Controller
{
    public function chartData()
    {
        $monthlyDistribution = AssistanceDistribution::selectRaw(
            'strftime("%Y-%m", release_date) as month, SUM(amount) as total'
        )->whereYear('release_date', now()->year)
            ->groupBy('month')->orderBy('month')->get();

        $categoryDistribution = Beneficiary::selectRaw(
            'beneficiary_category as label, COUNT(*) as value'
        )->whereNotNull('beneficiary_category')
            ->groupBy('beneficiary_category')->get();

        $programDistribution = DB::table('assistance_distributions')
            ->join('applications', 'assistance_distributions.application_id', '=', 'applications.id')
            ->join('programs', 'applications.program_id', '=', 'programs.id')
            ->selectRaw('programs.name as label, SUM(assistance_distributions.amount) as value')
            ->whereYear('assistance_distributions.release_date', now()->year)
            ->groupBy('programs.name')->get();

        $statusBreakdown = Application::selectRaw('status as label, COUNT(*) as value')
            ->groupBy('status')->get();

        return response()->json([
            'monthlyDistribution' => $monthlyDistribution,
            'categoryDistribution' => $categoryDistribution,
            'programDistribution' => $programDistribution,
            'statusBreakdown' => $statusBreakdown,
        ]);
    }

    public function beneficiaryMap()
    {
        $barangayData = Beneficiary::selectRaw(
            'address_barangay as barangay, COUNT(*) as count'
        )->whereNotNull('address_barangay')
            ->groupBy('address_barangay')
            ->orderByDesc('count')
            ->get();

        return response()->json($barangayData);
    }

    public function notifications()
    {
        $notifications = Notification::where('user_id', auth()->id())
            ->latest()
            ->take(20)
            ->get();

        $unreadCount = Notification::where('user_id', auth()->id())
            ->where('is_read', false)
            ->count();

        return response()->json([
            'notifications' => $notifications,
            'unread_count' => $unreadCount,
        ]);
    }

    public function markAllNotificationsRead()
    {
        Notification::where('user_id', auth()->id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json(['success' => true]);
    }
}
