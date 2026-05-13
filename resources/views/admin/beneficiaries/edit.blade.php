@extends('layouts.admin')
    @section('title', 'Edit Beneficiary')

    
@section('content')@php
        $beneficiary = [
            'id' => 1,
            'first_name' => 'Maria',
            'middle_name' => 'Santos',
            'last_name' => 'Santos',
            'suffix' => '',
            'date_of_birth' => '1985-03-15',
            'gender' => 'Female',
            'civil_status' => 'Married',
            'blood_type' => 'A+',
            'phone' => '0917-123-4567',
            'email' => 'maria.santos@email.com',
            'alt_phone' => '0918-999-8888',
            'street' => '123 Mabini Street',
            'barangay' => 'Barangay Central',
            'city' => 'Quezon City',
            'province' => 'Metro Manila',
            'zip' => '1100',
            'social_pension_id' => 'SP-2023-00456',
            'pwd_id' => '',
            'philhealth' => '987654321012',
            'national_id' => 'PH123456789012',
            'household_size' => '5',
            'dependents' => '3',
            'monthly_income' => '12000',
            'income_source' => 'Informal Labor',
            'occupation' => 'Street Vendor',
            'category' => '4Ps (Pantawid Pamilya)',
            'medical_conditions' => 'None',
            'emergency_contact' => 'Jose Santos',
            'emergency_relationship' => 'Spouse',
            'emergency_phone' => '0918-999-8888',
        ];
    @endphp

    <div x-data="{ 
        step: 1,
        totalSteps: 5,
        formData: {
            first_name: '{{ $beneficiary['first_name'] }}',
            middle_name: '{{ $beneficiary['middle_name'] }}',
            last_name: '{{ $beneficiary['last_name'] }}',
            suffix: '{{ $beneficiary['suffix'] }}',
            date_of_birth: '{{ $beneficiary['date_of_birth'] }}',
            gender: '{{ $beneficiary['gender'] }}',
            civil_status: '{{ $beneficiary['civil_status'] }}',
            blood_type: '{{ $beneficiary['blood_type'] }}',
            phone: '{{ $beneficiary['phone'] }}',
            email: '{{ $beneficiary['email'] }}',
            alt_phone: '{{ $beneficiary['alt_phone'] }}',
            street: '{{ $beneficiary['street'] }}',
            barangay: '{{ $beneficiary['barangay'] }}',
            city: '{{ $beneficiary['city'] }}',
            province: '{{ $beneficiary['province'] }}',
            zip: '{{ $beneficiary['zip'] }}',
            social_pension_id: '{{ $beneficiary['social_pension_id'] }}',
            pwd_id: '{{ $beneficiary['pwd_id'] }}',
            philhealth: '{{ $beneficiary['philhealth'] }}',
            national_id: '{{ $beneficiary['national_id'] }}',
            household_size: '{{ $beneficiary['household_size'] }}',
            dependents: '{{ $beneficiary['dependents'] }}',
            monthly_income: '{{ $beneficiary['monthly_income'] }}',
            income_source: '{{ $beneficiary['income_source'] }}',
            occupation: '{{ $beneficiary['occupation'] }}',
            category: '{{ $beneficiary['category'] }}',
            medical_conditions: '{{ $beneficiary['medical_conditions'] }}',
            emergency_contact: '{{ $beneficiary['emergency_contact'] }}',
            emergency_relationship: '{{ $beneficiary['emergency_relationship'] }}',
            emergency_phone: '{{ $beneficiary['emergency_phone'] }}'
        }
    }" class="space-y-6">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.beneficiaries.show', $beneficiary['id']) }}" class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div>
                <h1 class="page-title">Edit Beneficiary</h1>
                <p class="text-gray-500 dark:text-gray-400 mt-1">Update beneficiary information</p>
            </div>
            <div class="ml-auto">
                <span class="badge-info">{{ $beneficiary['first_name'] }} {{ $beneficiary['last_name'] }}</span>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="flex items-center justify-between">
                    <template x-for="i in totalSteps" :key="i">
                        <div class="flex items-center">
                            <div class="flex items-center justify-center">
                                <button @click="step = i" :class="i < step ? 'progress-step-completed' : (i === step ? 'progress-step-active' : 'progress-step-pending')" class="w-10 h-10 rounded-full flex items-center justify-center font-semibold text-sm border-2 hover:opacity-80 transition-opacity">
                                    <span x-show="i < step" x-cloak>
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                    </span>
                                    <span x-show="i >= step" x-text="i"></span>
                                </button>
                            </div>
                            <div x-show="i < totalSteps" class="w-full min-w-8 sm:min-w-16 md:min-w-32 h-1 mx-2 rounded" :class="i < step ? 'bg-green-500' : 'bg-gray-200 dark:bg-gray-700'"></div>
                        </div>
                    </template>
                </div>
                <div class="flex justify-between mt-3 text-xs text-gray-500 dark:text-gray-400">
                    <span class="text-center w-10">Personal</span>
                    <span class="text-center w-10">Contact</span>
                    <span class="text-center w-10">Gov IDs</span>
                    <span class="text-center w-10">Economic</span>
                    <span class="text-center w-10">Category</span>
                </div>
            </div>
        </div>

        <template x-if="step === 1">
            <div class="card">
                <div class="card-header">
                    <h2 class="section-title">Step 1: Personal Information</h2>
                </div>
                <div class="card-body">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">First Name <span class="text-red-500">*</span></label>
                            <input x-model="formData.first_name" type="text" class="input-field">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Middle Name</label>
                            <input x-model="formData.middle_name" type="text" class="input-field">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Last Name <span class="text-red-500">*</span></label>
                            <input x-model="formData.last_name" type="text" class="input-field">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Suffix</label>
                            <select x-model="formData.suffix" class="input-field">
                                <option value="">None</option>
                                <option>Jr.</option>
                                <option>Sr.</option>
                                <option>III</option>
                                <option>IV</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Date of Birth <span class="text-red-500">*</span></label>
                            <input x-model="formData.date_of_birth" type="date" class="input-field">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Gender <span class="text-red-500">*</span></label>
                            <select x-model="formData.gender" class="input-field">
                                <option value="">Select gender</option>
                                <option>Male</option>
                                <option>Female</option>
                                <option>LGBTQ+</option>
                                <option>Prefer not to say</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Civil Status <span class="text-red-500">*</span></label>
                            <select x-model="formData.civil_status" class="input-field">
                                <option value="">Select civil status</option>
                                <option>Single</option>
                                <option>Married</option>
                                <option>Widowed</option>
                                <option>Separated</option>
                                <option>Divorced</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Blood Type</label>
                            <select x-model="formData.blood_type" class="input-field">
                                <option value="">Select blood type</option>
                                <option>A+</option>
                                <option>A-</option>
                                <option>B+</option>
                                <option>B-</option>
                                <option>AB+</option>
                                <option>AB-</option>
                                <option>O+</option>
                                <option>O-</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </template>

        <template x-if="step === 2">
            <div class="card">
                <div class="card-header">
                    <h2 class="section-title">Step 2: Contact & Address</h2>
                </div>
                <div class="card-body">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Primary Phone <span class="text-red-500">*</span></label>
                            <input x-model="formData.phone" type="tel" class="input-field">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Email Address</label>
                            <input x-model="formData.email" type="email" class="input-field">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Alternative Contact</label>
                            <input x-model="formData.alt_phone" type="tel" class="input-field">
                        </div>
                    </div>
                    <hr class="my-6 border-gray-200 dark:border-gray-700">
                    <h3 class="section-title mb-4">Residential Address</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Street/House Number <span class="text-red-500">*</span></label>
                            <input x-model="formData.street" type="text" class="input-field">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Barangay <span class="text-red-500">*</span></label>
                            <select x-model="formData.barangay" class="input-field">
                                <option value="">Select barangay</option>
                                <option>Barangay Central</option>
                                <option>Barangay North</option>
                                <option>Barangay East</option>
                                <option>Barangay West</option>
                                <option>Barangay South</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">City/Municipality <span class="text-red-500">*</span></label>
                            <input x-model="formData.city" type="text" class="input-field">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Province <span class="text-red-500">*</span></label>
                            <input x-model="formData.province" type="text" class="input-field">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">ZIP Code <span class="text-red-500">*</span></label>
                            <input x-model="formData.zip" type="text" class="input-field">
                        </div>
                    </div>
                </div>
            </div>
        </template>

        <template x-if="step === 3">
            <div class="card">
                <div class="card-header">
                    <h2 class="section-title">Step 3: Government IDs</h2>
                </div>
                <div class="card-body">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Social Pension ID</label>
                            <input x-model="formData.social_pension_id" type="text" class="input-field">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">PWD ID Number</label>
                            <input x-model="formData.pwd_id" type="text" class="input-field">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">PhilHealth Number</label>
                            <input x-model="formData.philhealth" type="text" class="input-field">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Philippine National ID</label>
                            <input x-model="formData.national_id" type="text" class="input-field">
                        </div>
                    </div>
                </div>
            </div>
        </template>

        <template x-if="step === 4">
            <div class="card">
                <div class="card-header">
                    <h2 class="section-title">Step 4: Household & Economic Information</h2>
                </div>
                <div class="card-body">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Household Size <span class="text-red-500">*</span></label>
                            <input x-model="formData.household_size" type="number" min="1" class="input-field">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Number of Dependents <span class="text-red-500">*</span></label>
                            <input x-model="formData.dependents" type="number" min="0" class="input-field">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Monthly Household Income (₱) <span class="text-red-500">*</span></label>
                            <input x-model="formData.monthly_income" type="number" min="0" class="input-field">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Primary Source of Income <span class="text-red-500">*</span></label>
                            <select x-model="formData.income_source" class="input-field">
                                <option value="">Select source</option>
                                <option>Formal Employment</option>
                                <option>Informal Labor</option>
                                <option>Business/Self-Employed</option>
                                <option>Overseas Remittance</option>
                                <option>Pension</option>
                                <option>Government Assistance</option>
                                <option>No Income</option>
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Occupation</label>
                            <input x-model="formData.occupation" type="text" class="input-field">
                        </div>
                    </div>
                </div>
            </div>
        </template>

        <template x-if="step === 5">
            <div class="card">
                <div class="card-header">
                    <h2 class="section-title">Step 5: Category & Medical Information</h2>
                </div>
                <div class="card-body">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Beneficiary Category <span class="text-red-500">*</span></label>
                            <select x-model="formData.category" class="input-field">
                                <option value="">Select category</option>
                                <option>4Ps (Pantawid Pamilya)</option>
                                <option>Social Pension</option>
                                <option>Person with Disability (PWD)</option>
                                <option>Solo Parent</option>
                                <option>Senior Citizen</option>
                                <option>Indigent Family</option>
                                <option>Indigenous People</option>
                                <option>Displaced Worker</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Medical Conditions</label>
                            <textarea x-model="formData.medical_conditions" rows="3" class="input-field"></textarea>
                        </div>
                    </div>
                    <hr class="my-6 border-gray-200 dark:border-gray-700">
                    <h3 class="section-title mb-4">Emergency Contact</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Contact Name <span class="text-red-500">*</span></label>
                            <input x-model="formData.emergency_contact" type="text" class="input-field">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Relationship <span class="text-red-500">*</span></label>
                            <select x-model="formData.emergency_relationship" class="input-field">
                                <option value="">Select relationship</option>
                                <option>Spouse</option>
                                <option>Parent</option>
                                <option>Child</option>
                                <option>Sibling</option>
                                <option>Other Relative</option>
                                <option>Friend</option>
                                <option>Neighbor</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Contact Number <span class="text-red-500">*</span></label>
                            <input x-model="formData.emergency_phone" type="tel" class="input-field">
                        </div>
                    </div>
                </div>
            </div>
        </template>

        <div class="card">
            <div class="card-body flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="text-sm text-gray-500 dark:text-gray-400">
                    Step <span x-text="step"></span> of <span x-text="totalSteps"></span>
                </div>
                <div class="flex items-center gap-3">
                    <button @click="step = Math.max(1, step - 1)" x-show="step > 1" x-cloak class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">
                        Previous
                    </button>
                    <button @click="step = Math.min(totalSteps, step + 1)" x-show="step < totalSteps" x-cloak class="btn-primary">
                        Next Step
                    </button>
                    <button x-show="step === totalSteps" x-cloak type="submit" class="btn-success">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Save Changes
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

