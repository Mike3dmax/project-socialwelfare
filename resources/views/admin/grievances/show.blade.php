@extends('layouts.admin')
    @section('title', 'Grievance Details')

    
@section('content')@php
        $grievance = [
            'id' => 1,
            'grievance_number' => 'GRV-00001',
            'beneficiary' => ['name' => 'Maria Santos', 'id_number' => 'BEN-2024-0001', 'barangay' => 'Barangay Central', 'contact' => '0917-123-4567'],
            'complaint_type' => 'Delayed Processing',
            'description' => 'I submitted my application for financial assistance on January 2, 2024, but until now I have not received any update. I have three children in school and we are in urgent need of the cash grant for their school supplies and daily allowance. I visited the office twice but was told to wait for further notice.',
            'submitted_date' => '2024-01-10',
            'status' => 'under_investigation',
            'evidence' => [
                ['name' => 'Application Form', 'file' => 'app_form_20240102.pdf'],
                ['name' => 'Follow-up Letter', 'file' => 'follow_up_letter.pdf'],
            ],
            'investigator' => 'Anna Reyes',
        ];

        $investigators = ['Anna Reyes', 'Carlos Mendoza', 'Admin User'];
    @endphp

    <div x-data="{ 
        assignedInvestigator: '{{ $grievance['investigator'] }}',
        investigationNotes: '',
        showAssignModal: false
    }" class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.grievances.index') }}" class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </a>
                <div>
                    <div class="flex items-center gap-3">
                        <h1 class="page-title">{{ $grievance['grievance_number'] }}</h1>
                        <x-status-badge status="{{ $grievance['status'] }}" />
                    </div>
                    <p class="text-gray-500 dark:text-gray-400 mt-1">{{ $grievance['complaint_type'] }}</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                <div class="card">
                    <div class="card-header">
                        <h2 class="section-title">Complaint Information</h2>
                    </div>
                    <div class="card-body">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Type</label>
                                <p class="text-gray-900 dark:text-white">{{ $grievance['complaint_type'] }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Submitted Date</label>
                                <p class="text-gray-900 dark:text-white">{{ \Carbon\Carbon::parse($grievance['submitted_date'])->format('F j, Y') }}</p>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">Description</label>
                            <div class="bg-gray-50 dark:bg-gray-700/50 rounded-lg p-4">
                                <p class="text-gray-900 dark:text-white whitespace-pre-line">{{ $grievance['description'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h2 class="section-title">Evidence / Supporting Documents</h2>
                    </div>
                    <div class="card-body">
                        @if(count($grievance['evidence']) > 0)
                            <div class="space-y-3">
                                @foreach($grievance['evidence'] as $evidence)
                                <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                                    <div class="flex items-center gap-3">
                                        <svg class="w-8 h-8 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"/></svg>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $evidence['name'] }}</p>
                                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ $evidence['file'] }}</p>
                                        </div>
                                    </div>
                                    <button class="text-[#1E3A8A] hover:text-blue-700 dark:text-blue-400 text-sm font-medium">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                    </button>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-center text-gray-500 dark:text-gray-400 py-4">No evidence uploaded.</p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="card">
                    <div class="card-header">
                        <h2 class="section-title">Investigation</h2>
                    </div>
                    <div class="card-body space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Assign Investigator</label>
                            <select x-model="assignedInvestigator" class="input-field">
                                <option value="">Select investigator...</option>
                                @foreach($investigators as $inv)
                                <option value="{{ $inv }}">{{ $inv }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Investigation Notes</label>
                            <textarea x-model="investigationNotes" rows="4" class="input-field" placeholder="Enter investigation findings and notes..."></textarea>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h2 class="section-title">Actions</h2>
                    </div>
                    <div class="card-body space-y-3">
                        <div class="flex items-center gap-2 p-3 bg-yellow-50 dark:bg-yellow-900/20 rounded-lg">
                            <span class="badge-warning">Under Investigation</span>
                            <span class="text-sm text-gray-600 dark:text-gray-400">Assigned to {{ $grievance['investigator'] }}</span>
                        </div>
                        <button class="btn-success w-full justify-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Resolve Complaint
                        </button>
                        <button class="btn-danger w-full justify-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            Dismiss Complaint
                        </button>
                        <button @click="showAssignModal = true" class="btn-secondary w-full justify-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            Reassign Investigator
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <x-modal id="assignModal" title="Assign Investigator" maxWidth="sm">
            <div class="space-y-4">
                <p class="text-sm text-gray-600 dark:text-gray-400">Assign or reassign an investigator to this grievance.</p>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Investigator</label>
                    <select x-model="assignedInvestigator" class="input-field">
                        <option value="">Select investigator...</option>
                        @foreach($investigators as $inv)
                        <option value="{{ $inv }}">{{ $inv }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <x-slot name="footer">
                <button @click="showAssignModal = false" class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">Cancel</button>
                <button class="btn-primary">Assign Investigator</button>
            </x-slot>
        </x-modal>
    </div>
@endsection

