@extends('layouts.admin')
    @section('title', 'Add New Beneficiary')

    
@section('content')<div x-data="{ 
        step: 1,
        totalSteps: 5,
        formData: {
            first_name: '', middle_name: '', last_name: '', suffix: '',
            date_of_birth: '', gender: '', civil_status: '', blood_type: '',
            phone: '', email: '', alt_phone: '', street: '', barangay: '', city: '', province: '', zip: '',
            social_pension_id: '', pwd_id: '', philhealth: '', national_id: '',
            household_size: '', dependents: '', monthly_income: '', income_source: '', occupation: '',
            category: '', medical_conditions: '', emergency_contact: '', emergency_relationship: '', emergency_phone: ''
        }
    }" class="space-y-6">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.beneficiaries.index') }}" class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div>
                <h1 class="page-title">Add New Beneficiary</h1>
                <p class="text-gray-500 dark:text-gray-400 mt-1">Complete the form to register a new beneficiary</p>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="flex items-center justify-between">
                    <template x-for="i in totalSteps" :key="i">
                        <div class="flex items-center">
                            <div class="flex items-center justify-center">
                                <div :class="i < step ? 'progress-step-completed' : (i === step ? 'progress-step-active' : 'progress-step-pending')" class="w-10 h-10 rounded-full flex items-center justify-center font-semibold text-sm border-2">
                                    <span x-show="i < step" x-cloak>
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                    </span>
                                    <span x-show="i >= step" x-text="i"></span>
                                </div>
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
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Basic personal details of the beneficiary</p>
                </div>
                <div class="card-body">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">First Name <span class="text-red-500">*</span></label>
                            <input x-model="formData.first_name" type="text" class="input-field" placeholder="Enter first name">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Middle Name</label>
                            <input x-model="formData.middle_name" type="text" class="input-field" placeholder="Enter middle name">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Last Name <span class="text-red-500">*</span></label>
                            <input x-model="formData.last_name" type="text" class="input-field" placeholder="Enter last name">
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
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Contact information and residential address</p>
                </div>
                <div class="card-body">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Primary Phone <span class="text-red-500">*</span></label>
                            <input x-model="formData.phone" type="tel" class="input-field" placeholder="09XX-XXX-XXXX">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Email Address</label>
                            <input x-model="formData.email" type="email" class="input-field" placeholder="email@example.com">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Alternative Contact</label>
                            <input x-model="formData.alt_phone" type="tel" class="input-field" placeholder="09XX-XXX-XXXX">
                        </div>
                    </div>
                    <hr class="my-6 border-gray-200 dark:border-gray-700">
                    <h3 class="section-title mb-4">Residential Address</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Street/House Number <span class="text-red-500">*</span></label>
                            <input x-model="formData.street" type="text" class="input-field" placeholder="e.g., 123 Mabini Street, Zone 4">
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
                            <input x-model="formData.city" type="text" class="input-field" placeholder="e.g., Quezon City">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Province <span class="text-red-500">*</span></label>
                            <input x-model="formData.province" type="text" class="input-field" placeholder="e.g., Metro Manila">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">ZIP Code <span class="text-red-500">*</span></label>
                            <input x-model="formData.zip" type="text" class="input-field" placeholder="e.g., 1100">
                        </div>
                    </div>
                </div>
            </div>
        </template>

        <template x-if="step === 3">
            <div class="card">
                <div class="card-header">
                    <h2 class="section-title">Step 3: Government IDs</h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Government-issued identification numbers</p>
                </div>
                <div class="card-body">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Social Pension ID</label>
                            <input x-model="formData.social_pension_id" type="text" class="input-field" placeholder="e.g., SP-2024-00000">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">PWD ID Number</label>
                            <input x-model="formData.pwd_id" type="text" class="input-field" placeholder="e.g., PWD-XX-00000">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">PhilHealth Number</label>
                            <input x-model="formData.philhealth" type="text" class="input-field" placeholder="e.g., 12-345678901-2">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Philippine National ID</label>
                            <input x-model="formData.national_id" type="text" class="input-field" placeholder="e.g., PH123456789012">
                        </div>
                    </div>
                    <div class="mt-6 p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg border border-blue-200 dark:border-blue-800">
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-[#1E3A8A] dark:text-blue-400 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
                            <div>
                                <p class="text-sm font-medium text-[#1E3A8A] dark:text-blue-400">Note</p>
                                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">While government IDs are optional during registration, having these on file will speed up the verification process and enable faster benefit disbursement.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </template>

        <template x-if="step === 4">
            <div class="card">
                <div class="card-header">
                    <h2 class="section-title">Step 4: Household & Economic Information</h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Household composition and economic status</p>
                </div>
                <div class="card-body">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Household Size <span class="text-red-500">*</span></label>
                            <input x-model="formData.household_size" type="number" min="1" class="input-field" placeholder="Number of family members">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Number of Dependents <span class="text-red-500">*</span></label>
                            <input x-model="formData.dependents" type="number" min="0" class="input-field" placeholder="Children, elderly, etc.">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Monthly Household Income (₱) <span class="text-red-500">*</span></label>
                            <input x-model="formData.monthly_income" type="number" min="0" class="input-field" placeholder="Total monthly income">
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
                            <input x-model="formData.occupation" type="text" class="input-field" placeholder="e.g., Teacher, Driver, Vendor">
                        </div>
                    </div>
                </div>
            </div>
        </template>

        <template x-if="step === 5">
            <div class="card">
                <div class="card-header">
                    <h2 class="section-title">Step 5: Category & Medical Information</h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Beneficiary classification and health information</p>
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
                            <textarea x-model="formData.medical_conditions" rows="3" class="input-field" placeholder="List any medical conditions or disabilities..."></textarea>
                        </div>
                    </div>
                    <hr class="my-6 border-gray-200 dark:border-gray-700">
                    <h3 class="section-title mb-4">Emergency Contact</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Contact Name <span class="text-red-500">*</span></label>
                            <input x-model="formData.emergency_contact" type="text" class="input-field" placeholder="Full name">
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
                            <input x-model="formData.emergency_phone" type="tel" class="input-field" placeholder="09XX-XXX-XXXX">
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
                        Submit Registration
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

