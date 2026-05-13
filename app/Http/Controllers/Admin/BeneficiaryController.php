<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Beneficiary;
use App\Models\BeneficiaryDocument;
use App\Models\User;
use App\Models\Application;
use App\Models\AssistanceDistribution;
use App\Models\CaseManagement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class BeneficiaryController extends Controller
{
    public function index(Request $request)
    {
        $query = Beneficiary::with('user');

        if ($search = $request->get('search')) {
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%");
            })->orWhere('phone', 'like', "%{$search}%");
        }
        if ($barangay = $request->get('barangay')) {
            $query->where('address_barangay', $barangay);
        }
        if ($category = $request->get('category')) {
            $query->where('beneficiary_category', $category);
        }
        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        $beneficiaries = $query->latest()->paginate(15);
        $barangays = Beneficiary::whereNotNull('address_barangay')->distinct()->pluck('address_barangay');
        $categories = config('welfare.beneficiary_categories', []);

        return view('admin.beneficiaries.index', compact('beneficiaries', 'barangays', 'categories'));
    }

    public function create()
    {
        $categories = config('welfare.beneficiary_categories', []);
        return view('admin.beneficiaries.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|string',
            'civil_status' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'address_street' => 'nullable|string|max:255',
            'address_barangay' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'province' => 'nullable|string|max:255',
            'zip_code' => 'nullable|string|max:10',
            'household_size' => 'nullable|integer|min:1',
            'monthly_income' => 'nullable|numeric|min:0',
            'beneficiary_category' => 'nullable|string',
            'medical_conditions' => 'nullable|string',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:20',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'beneficiary',
        ]);

        $beneficiary = Beneficiary::create(array_merge(
            ['user_id' => $user->id, 'status' => 'pending_verification'],
            $validated
        ));

        return redirect()->route('admin.beneficiaries.show', $beneficiary)
            ->with('success', 'Beneficiary registered successfully.');
    }

    public function show(Beneficiary $beneficiary)
    {
        $beneficiary->load(['user', 'documents']);
        $applications = Application::where('beneficiary_id', $beneficiary->id)->with('program')->latest()->get();
        $distributions = AssistanceDistribution::whereIn('application_id', 
            Application::where('beneficiary_id', $beneficiary->id)->pluck('id')
        )->with('application.program')->latest()->get();
        $cases = CaseManagement::where('beneficiary_id', $beneficiary->id)->latest()->get();
        
        return view('admin.beneficiaries.show', compact('beneficiary', 'applications', 'distributions', 'cases'));
    }

    public function edit(Beneficiary $beneficiary)
    {
        $categories = config('welfare.beneficiary_categories', []);
        $beneficiary->load('user');
        return view('admin.beneficiaries.edit', compact('beneficiary', 'categories'));
    }

    public function update(Request $request, Beneficiary $beneficiary)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $beneficiary->user_id,
            'date_of_birth' => 'nullable|date',
            'gender' => 'nullable|string',
            'civil_status' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'address_street' => 'nullable|string|max:255',
            'address_barangay' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'province' => 'nullable|string|max:255',
            'zip_code' => 'nullable|string|max:10',
            'household_size' => 'nullable|integer|min:1',
            'monthly_income' => 'nullable|numeric|min:0',
            'beneficiary_category' => 'nullable|string',
            'medical_conditions' => 'nullable|string',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:20',
        ]);

        $beneficiary->user->update(['name' => $validated['name'], 'email' => $validated['email']]);
        $beneficiary->update($validated);

        return redirect()->route('admin.beneficiaries.show', $beneficiary)
            ->with('success', 'Beneficiary updated successfully.');
    }

    public function verify(Beneficiary $beneficiary)
    {
        $beneficiary->update([
            'status' => 'active',
            'verification_date' => now(),
            'verified_by' => auth()->id(),
        ]);
        return back()->with('success', 'Beneficiary verified successfully.');
    }

    public function destroy(Request $request, Beneficiary $beneficiary)
    {
        $request->validate(['deactivation_reason' => 'required|string|max:500']);
        $beneficiary->update([
            'status' => 'inactive',
            'deactivation_reason' => $request->deactivation_reason,
        ]);
        return back()->with('success', 'Beneficiary deactivated.');
    }

    public function uploadDocument(Request $request, Beneficiary $beneficiary)
    {
        $request->validate([
            'document_type' => 'required|string',
            'document' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        $path = $request->file('document')->store('beneficiary-documents/' . $beneficiary->id, 'public');

        BeneficiaryDocument::create([
            'beneficiary_id' => $beneficiary->id,
            'document_type' => $request->document_type,
            'file_path' => $path,
            'uploaded_at' => now(),
        ]);

        return back()->with('success', 'Document uploaded successfully.');
    }

    public function downloadDocument(Beneficiary $beneficiary, BeneficiaryDocument $document)
    {
        return response()->download(storage_path('app/public/' . $document->file_path));
    }
}
