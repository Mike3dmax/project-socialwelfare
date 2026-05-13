<?php
namespace App\Http\Controllers\Beneficiary;

use App\Http\Controllers\Controller;
use App\Models\BeneficiaryDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function show()
    {
        $beneficiary = auth()->user()->beneficiary->load('documents', 'user');
        return view('beneficiary.profile.show', compact('beneficiary'));
    }

    public function edit()
    {
        $beneficiary = auth()->user()->beneficiary->load('user');
        $categories = config('welfare.beneficiary_categories', []);
        return view('beneficiary.profile.edit', compact('beneficiary', 'categories'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();
        $beneficiary = $user->beneficiary;

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'address_street' => 'nullable|string|max:255',
            'address_barangay' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'province' => 'nullable|string|max:255',
            'zip_code' => 'nullable|string|max:10',
            'household_size' => 'nullable|integer|min:1',
            'monthly_income' => 'nullable|numeric|min:0',
            'income_source' => 'nullable|string|max:255',
            'occupation' => 'nullable|string|max:255',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'current_password' => 'nullable|required_with:new_password|string',
            'new_password' => 'nullable|string|min:8|confirmed',
        ]);

        $user->update(['name' => $validated['name'], 'email' => $validated['email']]);
        $beneficiary->update($validated);

        if ($request->filled('new_password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Current password is incorrect.']);
            }
            $user->update(['password' => Hash::make($request->new_password)]);
        }

        return redirect()->route('beneficiary.profile.show')
            ->with('success', 'Profile updated successfully.');
    }

    public function uploadDocument(Request $request)
    {
        $request->validate([
            'document_type' => 'required|string',
            'document' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ]);

        $path = $request->file('document')->store('beneficiary-documents/' . auth()->user()->beneficiary->id, 'public');

        BeneficiaryDocument::create([
            'beneficiary_id' => auth()->user()->beneficiary->id,
            'document_type' => $request->document_type,
            'file_path' => $path,
            'uploaded_at' => now(),
        ]);

        return back()->with('success', 'Document uploaded successfully.');
    }
}
