<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Grievance;
use App\Models\User;
use Illuminate\Http\Request;

class GrievanceController extends Controller
{
    public function index(Request $request)
    {
        $query = Grievance::with(['beneficiary.user', 'assignedInvestigator']);

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }
        if ($type = $request->get('complaint_type')) {
            $query->where('complaint_type', $type);
        }
        if ($search = $request->get('search')) {
            $query->whereHas('beneficiary.user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            })->orWhere('description', 'like', "%{$search}%");
        }

        $grievances = $query->latest('submitted_date')->paginate(15);
        $investigators = User::where('role', 'admin')->get();
        $complaintTypes = ['service_delivery', 'staff_conduct', 'program_issue', 'beneficiary_dispute', 'other'];

        return view('admin.grievances.index', compact('grievances', 'investigators', 'complaintTypes'));
    }

    public function show(Grievance $grievance)
    {
        $grievance->load(['beneficiary.user', 'assignedInvestigator']);
        return view('admin.grievances.show', compact('grievance'));
    }

    public function assignInvestigator(Request $request, Grievance $grievance)
    {
        $validated = $request->validate([
            'assigned_investigator' => 'required|exists:users,id',
        ]);

        $grievance->update([
            'assigned_investigator' => $validated['assigned_investigator'],
            'status' => 'investigating',
        ]);

        return back()->with('success', 'Investigator assigned successfully.');
    }

    public function resolve(Request $request, Grievance $grievance)
    {
        $validated = $request->validate([
            'resolution_action' => 'required|string|max:1000',
        ]);

        $grievance->update([
            'status' => 'resolved',
            'resolution_date' => now(),
            'resolution_action' => $validated['resolution_action'],
        ]);

        return back()->with('success', 'Grievance resolved successfully.');
    }

    public function dismiss(Request $request, Grievance $grievance)
    {
        $validated = $request->validate([
            'resolution_action' => 'required|string|max:1000',
        ]);

        $grievance->update([
            'status' => 'dismissed',
            'resolution_action' => $validated['resolution_action'],
        ]);

        return back()->with('success', 'Grievance dismissed.');
    }
}
