@extends('layouts.admin')
    @section('title', 'Beneficiary Profile')

    
@section('content')@php
        $beneficiary = [
            'id' => 1,
            'name' => 'Maria Santos',
            'id_number' => 'BEN-2024-0001',
            'photo' => null,
            'category' => '4Ps',
            'barangay' => 'Barangay Central',
            'status' => 'active',
            'contact' => '0917-123-4567',
            'email' => 'maria.santos@email.com',
            'alternative_contact' => '0918-999-8888',
            'registered_date' => '2023-06-15',
            'verification_date' => '2023-06-20',
            'date_of_birth' => '1985-03-15',
            'age' => 38,
            'gender' => 'Female',
            'civil_status' => 'Married',
            'blood_type' => 'A+',
            'street' => '123 Mabini Street',
            'city' => 'Quezon City',
            'province' => 'Metro Manila',
            'zip' => '1100',
            'social_pension_id' => 'SP-2023-00456',
            'pwd_id' => null,
            'philhealth' => '987654321012',
            'national_id' => 'PH123456789012',
            'household_size' => 5,
            'dependents' => 3,
            'monthly_income' => 12000,
            'income_source' => 'Informal Labor',
            'occupation' => 'Street Vendor',
            'medical_conditions' => 'None',
            'emergency_contact' => 'Jose Santos (Husband) - 0918-999-8888',
        ];
    @endphp

    <div x-data="{ 
        activeTab: 'personal',
        showVerifyModal: false,
        showDeactivateModal: false,
        showUploadModal: false
    }" class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.beneficiaries.index') }}" class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </a>
                <div>
                    <h1 class="page-title">Beneficiary Profile</h1>
                    <p class="text-gray-500 dark:text-gray-400 mt-1">View and manage beneficiary details</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <button @click="showVerifyModal = true" class="btn-success">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Verify
                </button>
                <a href="{{ route('admin.beneficiaries.edit', $beneficiary['id']) }}" class="btn-secondary">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Edit
                </a>
                <button @click="showDeactivateModal = true" class="btn-danger">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                    Deactivate
                </button>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="flex flex-col md:flex-row md:items-center gap-6">
                    <div class="w-24 h-24 rounded-full bg-[#1E3A8A] flex items-center justify-center text-white font-medium text-3xl flex-shrink-0">
                        {{ strtoupper(substr($beneficiary['name'], 0, 1)) }}
                    </div>
                    <div class="flex-1">
                        <div class="flex flex-wrap items-center gap-3 mb-2">
                            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $beneficiary['name'] }}</h2>
                            <span class="badge-info">{{ $beneficiary['category'] }}</span>
                            @if($beneficiary['status'] === 'active')
                                <span class="badge-success">Active</span>
                            @elseif($beneficiary['status'] === 'inactive')
                                <span class="badge-gray">Inactive</span>
                            @else
                                <span class="badge-warning">For Verification</span>
                            @endif
                        </div>
                        <div class="flex flex-wrap items-center gap-4 text-sm text-gray-500 dark:text-gray-400">
                            <span class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/></svg>
                                {{ $beneficiary['id_number'] }}
                            </span>
                            <span class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                {{ $beneficiary['barangay'] }}
                            </span>
                            <span class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                Verified: {{ \Carbon\Carbon::parse($beneficiary['verification_date'])->format('M d, Y') }}
                            </span>
                            <span class="flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Registered: {{ \Carbon\Carbon::parse($beneficiary['registered_date'])->format('M d, Y') }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="border-b border-gray-200 dark:border-gray-700">
                <nav class="flex overflow-x-auto">
                    <button @click="activeTab = 'personal'" :class="activeTab === 'personal' ? 'tab-active' : 'tab-inactive'" class="px-6 py-4 text-sm font-medium border-b-2 whitespace-nowrap">
                        Personal Info
                    </button>
                    <button @click="activeTab = 'documents'" :class="activeTab === 'documents' ? 'tab-active' : 'tab-inactive'" class="px-6 py-4 text-sm font-medium border-b-2 whitespace-nowrap">
                        Documents
                    </button>
                    <button @click="activeTab = 'cases'" :class="activeTab === 'cases' ? 'tab-active' : 'tab-inactive'" class="px-6 py-4 text-sm font-medium border-b-2 whitespace-nowrap">
                        Case History
                    </button>
                    <button @click="activeTab = 'assistance'" :class="activeTab === 'assistance' ? 'tab-active' : 'tab-inactive'" class="px-6 py-4 text-sm font-medium border-b-2 whitespace-nowrap">
                        Assistance History
                    </button>
                </nav>
            </div>
            <div class="card-body">
                <div x-show="activeTab === 'personal'">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        <div>
                            <h3 class="section-title mb-4">Basic Information</h3>
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Full Name</label>
                                    <p class="text-gray-900 dark:text-white">{{ $beneficiary['name'] }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Date of Birth</label>
                                    <p class="text-gray-900 dark:text-white">{{ \Carbon\Carbon::parse($beneficiary['date_of_birth'])->format('F j, Y') }} ({{ $beneficiary['age'] }} years old)</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Gender</label>
                                    <p class="text-gray-900 dark:text-white">{{ $beneficiary['gender'] }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Civil Status</label>
                                    <p class="text-gray-900 dark:text-white">{{ $beneficiary['civil_status'] }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Blood Type</label>
                                    <p class="text-gray-900 dark:text-white">{{ $beneficiary['blood_type'] }}</p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <h3 class="section-title mb-4">Contact & Address</h3>
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Primary Contact</label>
                                    <p class="text-gray-900 dark:text-white">{{ $beneficiary['contact'] }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Email</label>
                                    <p class="text-gray-900 dark:text-white">{{ $beneficiary['email'] }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Alternative Contact</label>
                                    <p class="text-gray-900 dark:text-white">{{ $beneficiary['alternative_contact'] }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Address</label>
                                    <p class="text-gray-900 dark:text-white">{{ $beneficiary['street'] }}, {{ $beneficiary['barangay'] }}, {{ $beneficiary['city'] }}, {{ $beneficiary['province'] }} {{ $beneficiary['zip'] }}</p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <h3 class="section-title mb-4">Government IDs</h3>
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Social Pension ID</label>
                                    <p class="text-gray-900 dark:text-white">{{ $beneficiary['social_pension_id'] ?: 'N/A' }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">PWD ID</label>
                                    <p class="text-gray-900 dark:text-white">{{ $beneficiary['pwd_id'] ?: 'N/A' }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">PhilHealth</label>
                                    <p class="text-gray-900 dark:text-white">{{ $beneficiary['philhealth'] }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">National ID</label>
                                    <p class="text-gray-900 dark:text-white">{{ $beneficiary['national_id'] }}</p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <h3 class="section-title mb-4">Household & Economic</h3>
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Household Size</label>
                                    <p class="text-gray-900 dark:text-white">{{ $beneficiary['household_size'] }} members</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Number of Dependents</label>
                                    <p class="text-gray-900 dark:text-white">{{ $beneficiary['dependents'] }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Monthly Income</label>
                                    <p class="text-gray-900 dark:text-white">₱{{ number_format($beneficiary['monthly_income'], 2) }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Income Source</label>
                                    <p class="text-gray-900 dark:text-white">{{ $beneficiary['income_source'] }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Occupation</label>
                                    <p class="text-gray-900 dark:text-white">{{ $beneficiary['occupation'] }}</p>
                                </div>
                            </div>
                        </div>
                        <div>
                            <h3 class="section-title mb-4">Health & Emergency</h3>
                            <div class="space-y-3">
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Beneficiary Category</label>
                                    <p class="text-gray-900 dark:text-white">{{ $beneficiary['category'] }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Medical Conditions</label>
                                    <p class="text-gray-900 dark:text-white">{{ $beneficiary['medical_conditions'] }}</p>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Emergency Contact</label>
                                    <p class="text-gray-900 dark:text-white">{{ $beneficiary['emergency_contact'] }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div x-show="activeTab === 'documents'" x-cloak>
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="section-title">Uploaded Documents</h3>
                        <button @click="showUploadModal = true" class="btn-primary">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Upload Document
                        </button>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="table-header">Document Type</th>
                                    <th class="table-header">File Name</th>
                                    <th class="table-header">Uploaded Date</th>
                                    <th class="table-header">Uploaded By</th>
                                    <th class="table-header">Status</th>
                                    <th class="table-header text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                    <td class="table-cell">
                                        <div class="flex items-center gap-2">
                                            <svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"/></svg>
                                            Birth Certificate
                                        </div>
                                    </td>
                                    <td class="table-cell text-sm text-gray-500 dark:text-gray-400">maria_santos_birth_cert.pdf</td>
                                    <td class="table-cell text-sm text-gray-500 dark:text-gray-400">Jun 15, 2023</td>
                                    <td class="table-cell">Admin User</td>
                                    <td class="table-cell"><span class="badge-success">Verified</span></td>
                                    <td class="table-cell text-right">
                                        <button class="text-[#1E3A8A] hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 text-sm font-medium">Download</button>
                                    </td>
                                </tr>
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                    <td class="table-cell">
                                        <div class="flex items-center gap-2">
                                            <svg class="w-5 h-5 text-blue-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"/></svg>
                                            Barangay Clearance
                                        </div>
                                    </td>
                                    <td class="table-cell text-sm text-gray-500 dark:text-gray-400">brgy_clearance_2023.pdf</td>
                                    <td class="table-cell text-sm text-gray-500 dark:text-gray-400">Jun 15, 2023</td>
                                    <td class="table-cell">Admin User</td>
                                    <td class="table-cell"><span class="badge-success">Verified</span></td>
                                    <td class="table-cell text-right">
                                        <button class="text-[#1E3A8A] hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 text-sm font-medium">Download</button>
                                    </td>
                                </tr>
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                    <td class="table-cell">
                                        <div class="flex items-center gap-2">
                                            <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"/></svg>
                                            Income Tax Return
                                        </div>
                                    </td>
                                    <td class="table-cell text-sm text-gray-500 dark:text-gray-400">itr_2023.pdf</td>
                                    <td class="table-cell text-sm text-gray-500 dark:text-gray-400">Jun 18, 2023</td>
                                    <td class="table-cell">Social Worker</td>
                                    <td class="table-cell"><span class="badge-warning">Pending Review</span></td>
                                    <td class="table-cell text-right">
                                        <button class="text-[#1E3A8A] hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 text-sm font-medium">Download</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div x-show="activeTab === 'cases'" x-cloak>
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="section-title">Case History</h3>
                        <a href="{{ route('admin.cases.create') }}" class="btn-primary">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Create Case
                        </a>
                    </div>
                    <div class="space-y-4">
                        <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 hover:shadow-sm transition-shadow">
                            <div class="flex items-start justify-between">
                                <div>
                                    <div class="flex items-center gap-3 mb-2">
                                        <span class="font-semibold text-[#1E3A8A] dark:text-blue-400">CASE-2024-00045</span>
                                        <span class="badge-warning">Open</span>
                                        <span class="badge-danger">High Risk</span>
                                    </div>
                                    <h4 class="font-medium text-gray-900 dark:text-white mb-1">Medical Assistance - Emergency Hospitalization</h4>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Assigned to: Social Worker Anna Reyes</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Opened: Jan 10, 2024</p>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Progress: <span class="font-semibold text-[#10B981]">75%</span></p>
                                </div>
                            </div>
                            <div class="mt-3">
                                <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                    <div class="bg-[#10B981] h-2 rounded-full" style="width: 75%"></div>
                                </div>
                            </div>
                            <div class="mt-3 flex items-center justify-end gap-2">
                                <a href="{{ route('admin.cases.show', 1) }}" class="text-[#1E3A8A] hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 text-sm font-medium">View Case</a>
                            </div>
                        </div>
                        <div class="border border-gray-200 dark:border-gray-700 rounded-lg p-4 hover:shadow-sm transition-shadow">
                            <div class="flex items-start justify-between">
                                <div>
                                    <div class="flex items-center gap-3 mb-2">
                                        <span class="font-semibold text-[#1E3A8A] dark:text-blue-400">CASE-2023-00218</span>
                                        <span class="badge-success">Closed</span>
                                        <span class="badge-info">Medium Risk</span>
                                    </div>
                                    <h4 class="font-medium text-gray-900 dark:text-white mb-1">Educational Assistance - Children Enrollment</h4>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Assigned to: Social Worker Carlos Mendoza</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Closed: Nov 30, 2023</p>
                                    <p class="text-sm text-green-600 dark:text-green-400">Completed Successfully</p>
                                </div>
                            </div>
                            <div class="mt-3 flex items-center justify-end gap-2">
                                <a href="{{ route('admin.cases.show', 2) }}" class="text-[#1E3A8A] hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 text-sm font-medium">View Case</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div x-show="activeTab === 'assistance'" x-cloak>
                    <h3 class="section-title mb-6">Assistance History</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="table-header">Date</th>
                                    <th class="table-header">Program</th>
                                    <th class="table-header">Type</th>
                                    <th class="table-header">Amount/Items</th>
                                    <th class="table-header">Method</th>
                                    <th class="table-header">Reference #</th>
                                    <th class="table-header">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                    <td class="table-cell">Jan 15, 2024</td>
                                    <td class="table-cell font-medium">4Ps</td>
                                    <td class="table-cell"><span class="badge-info">Cash Grant</span></td>
                                    <td class="table-cell">₱6,000.00</td>
                                    <td class="table-cell">Bank Transfer</td>
                                    <td class="table-cell text-sm text-gray-500 dark:text-gray-400">BNK-2024-001234</td>
                                    <td class="table-cell"><span class="badge-success">Released</span></td>
                                </tr>
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                    <td class="table-cell">Dec 15, 2023</td>
                                    <td class="table-cell font-medium">4Ps</td>
                                    <td class="table-cell"><span class="badge-info">Cash Grant</span></td>
                                    <td class="table-cell">₱6,000.00</td>
                                    <td class="table-cell">Bank Transfer</td>
                                    <td class="table-cell text-sm text-gray-500 dark:text-gray-400">BNK-2023-019876</td>
                                    <td class="table-cell"><span class="badge-success">Released</span></td>
                                </tr>
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                    <td class="table-cell">Nov 20, 2023</td>
                                    <td class="table-cell font-medium">Food Assistance</td>
                                    <td class="table-cell"><span class="badge-warning">In-Kind</span></td>
                                    <td class="table-cell">Food Pack (10kg rice, groceries)</td>
                                    <td class="table-cell">Pickup</td>
                                    <td class="table-cell text-sm text-gray-500 dark:text-gray-400">FP-2023-00567</td>
                                    <td class="table-cell"><span class="badge-success">Released</span></td>
                                </tr>
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                    <td class="table-cell">Oct 25, 2023</td>
                                    <td class="table-cell font-medium">Medical Assistance</td>
                                    <td class="table-cell"><span class="badge-danger">Emergency</span></td>
                                    <td class="table-cell">₱15,000.00</td>
                                    <td class="table-cell">Hospital Billing</td>
                                    <td class="table-cell text-sm text-gray-500 dark:text-gray-400">MA-2023-00890</td>
                                    <td class="table-cell"><span class="badge-success">Released</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4 flex items-center justify-between">
                        <p class="text-sm text-gray-500 dark:text-gray-400">Showing 1 to 4 of 28 assistance records</p>
                        <div class="flex items-center gap-2">
                            <button class="px-3 py-1 rounded border border-gray-300 dark:border-gray-600 text-sm disabled:opacity-50" disabled>Previous</button>
                            <button class="px-3 py-1 rounded bg-[#1E3A8A] text-white text-sm">1</button>
                            <button class="px-3 py-1 rounded border border-gray-300 dark:border-gray-600 text-sm hover:bg-gray-100 dark:hover:bg-gray-700">2</button>
                            <button class="px-3 py-1 rounded border border-gray-300 dark:border-gray-600 text-sm hover:bg-gray-100 dark:hover:bg-gray-700">Next</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div x-show="showVerifyModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto">
            <div class="flex items-center justify-center min-h-screen px-4">
                <div @click="showVerifyModal = false" class="fixed inset-0 bg-black/50"></div>
                <div class="relative bg-white dark:bg-gray-800 rounded-xl shadow-xl max-w-md w-full p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Verify Beneficiary</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">Are you sure you want to verify this beneficiary? This will mark their records as verified and activate their eligibility for programs.</p>
                    <div class="flex items-center justify-end gap-3">
                        <button @click="showVerifyModal = false" class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">Cancel</button>
                        <button class="btn-success">Confirm Verification</button>
                    </div>
                </div>
            </div>
        </div>

        <div x-show="showDeactivateModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto">
            <div class="flex items-center justify-center min-h-screen px-4">
                <div @click="showDeactivateModal = false" class="fixed inset-0 bg-black/50"></div>
                <div class="relative bg-white dark:bg-gray-800 rounded-xl shadow-xl max-w-md w-full p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Deactivate Beneficiary</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Are you sure you want to deactivate this beneficiary? This will suspend their eligibility for all programs.</p>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Reason for Deactivation</label>
                        <textarea rows="3" class="input-field" placeholder="Enter reason..."></textarea>
                    </div>
                    <div class="flex items-center justify-end gap-3">
                        <button @click="showDeactivateModal = false" class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">Cancel</button>
                        <button class="btn-danger">Confirm Deactivation</button>
                    </div>
                </div>
            </div>
        </div>

        <div x-show="showUploadModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto">
            <div class="flex items-center justify-center min-h-screen px-4">
                <div @click="showUploadModal = false" class="fixed inset-0 bg-black/50"></div>
                <div class="relative bg-white dark:bg-gray-800 rounded-xl shadow-xl max-w-lg w-full p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Upload Document</h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Document Type</label>
                            <select class="input-field">
                                <option>Birth Certificate</option>
                                <option>Barangay Clearance</option>
                                <option>Valid ID</option>
                                <option>Income Document</option>
                                <option>Medical Certificate</option>
                                <option>Other</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">File</label>
                            <div class="border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg p-8 text-center">
                                <svg class="w-12 h-12 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                                <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">Drag and drop files here or click to browse</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Supports: PDF, JPG, PNG (Max 10MB)</p>
                                <input type="file" class="hidden" id="fileUpload">
                                <label for="fileUpload" class="mt-4 inline-block btn-primary cursor-pointer">Choose File</label>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Notes (Optional)</label>
                            <textarea rows="2" class="input-field" placeholder="Add any notes about this document..."></textarea>
                        </div>
                    </div>
                    <div class="mt-6 flex items-center justify-end gap-3">
                        <button @click="showUploadModal = false" class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">Cancel</button>
                        <button class="btn-primary">Upload Document</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

