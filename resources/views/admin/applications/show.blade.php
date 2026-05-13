@extends('layouts.admin')
    @section('title', 'Application Details')

    
@section('content')@php
        $application = [
            'id' => 1,
            'application_number' => 'APP-2024-00124',
            'beneficiary' => 'Maria Santos',
            'beneficiary' => ['name' => 'Maria Santos', 'id' => 1, 'id_number' => 'BEN-2024-0001', 'category' => '4Ps', 'barangay' => 'Barangay Central', 'contact' => '0917-123-4567'],
            'program' => ['name' => 'Pantawid Pamilyang Pilipino Program (4Ps)', 'type' => 'Cash Assistance', 'max_amount' => 6000],
            'status' => 'under_review',
            'amount' => 6000,
            'submitted_date' => '2024-01-15',
            'type' => 'New Application',
            'reason' => 'Our family has been affected by the rising cost of living. With three children in school and my husband\'s income not enough to cover all expenses, we are seeking financial assistance through the 4Ps program to help support our children\'s education and health needs.',
        ];

        $statusTimeline = [
            ['status' => 'submitted', 'date' => '2024-01-15 09:30 AM', 'notes' => 'Application submitted by beneficiary'],
            ['status' => 'under_review', 'date' => '2024-01-16 02:15 PM', 'notes' => 'Application is being reviewed by social worker'],
        ];

        $documents = [
            ['name' => 'Birth Certificate', 'file' => 'birth_cert.pdf', 'date' => 'Jan 15, 2024'],
            ['name' => 'Barangay Clearance', 'file' => 'brgy_clearance.pdf', 'date' => 'Jan 15, 2024'],
            ['name' => 'Income Declaration', 'file' => 'income_dec.pdf', 'date' => 'Jan 16, 2024'],
        ];

        $interview = null;
        $approval = null;
    @endphp

    <div x-data="{ 
        showApproveModal: false, 
        showRejectModal: false, 
        showScheduleModal: false,
        showRequestDocsModal: false,
        approveAmount: '',
        rejectReason: '',
        scheduleDate: '',
        scheduleTime: '',
        assessmentNotes: '',
        documentRequest: ''
    }" class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.applications.index') }}" class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </a>
                <div>
                    <h1 class="page-title">{{ $application['application_number'] }}</h1>
                    <p class="text-gray-500 dark:text-gray-400 mt-1">Application details and processing</p>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-full bg-[#1E3A8A] flex items-center justify-center text-white font-bold text-xl">
                            {{ strtoupper(substr($application['beneficiary']['name'], 0, 1)) }}
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900 dark:text-white">{{ $application['beneficiary']['name'] }}</h2>
                            <div class="flex items-center gap-3 mt-1">
                                <x-status-badge status="{{ $application['status'] }}" />
                                <span class="text-sm text-gray-500 dark:text-gray-400">{{ $application['type'] }}</span>
                            </div>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                                Submitted: {{ \Carbon\Carbon::parse($application['submitted_date'])->format('F j, Y') }}
                            </p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-500 dark:text-gray-400">Program</p>
                        <p class="font-semibold text-gray-900 dark:text-white">{{ $application['program']['name'] }}</p>
                        <p class="text-lg font-bold text-[#1E3A8A] dark:text-blue-400 mt-1">₱{{ number_format($application['amount'], 2) }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2 class="section-title">Application Timeline</h2>
            </div>
            <div class="card-body">
                <x-application-timeline :application="(object)$application" />
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                <div class="card">
                    <div class="card-header">
                        <h2 class="section-title">Beneficiary Information</h2>
                    </div>
                    <div class="card-body">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Name</label>
                                <p class="text-gray-900 dark:text-white">{{ $application['beneficiary']['name'] }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">ID Number</label>
                                <p class="text-gray-900 dark:text-white">{{ $application['beneficiary']['id_number'] }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Category</label>
                                <p class="text-gray-900 dark:text-white">{{ $application['beneficiary']['category'] }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Barangay</label>
                                <p class="text-gray-900 dark:text-white">{{ $application['beneficiary']['barangay'] }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Contact</label>
                                <p class="text-gray-900 dark:text-white">{{ $application['beneficiary']['contact'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h2 class="section-title">Program Information</h2>
                    </div>
                    <div class="card-body">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Program Name</label>
                                <p class="text-gray-900 dark:text-white">{{ $application['program']['name'] }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Type</label>
                                <p class="text-gray-900 dark:text-white">{{ $application['program']['type'] }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Max Amount</label>
                                <p class="text-gray-900 dark:text-white">₱{{ number_format($application['program']['max_amount'], 2) }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h2 class="section-title">Reason for Assistance</h2>
                    </div>
                    <div class="card-body">
                        <p class="text-gray-700 dark:text-gray-300 whitespace-pre-line">{{ $application['reason'] }}</p>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h2 class="section-title">Uploaded Documents</h2>
                    </div>
                    <div class="card-body">
                        @if(count($documents) > 0)
                            <div class="space-y-3">
                                @foreach($documents as $doc)
                                <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                                    <div class="flex items-center gap-3">
                                        <svg class="w-8 h-8 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"/></svg>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $doc['name'] }}</p>
                                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ $doc['file'] }} &middot; {{ $doc['date'] }}</p>
                                        </div>
                                    </div>
                                    <button class="text-[#1E3A8A] hover:text-blue-700 dark:text-blue-400 text-sm font-medium">Download</button>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-gray-500 dark:text-gray-400 text-center py-4">No documents uploaded yet.</p>
                        @endif
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="card">
                    <div class="card-header">
                        <h2 class="section-title">Admin Actions</h2>
                    </div>
                    <div class="card-body space-y-4">
                        @if(in_array($application['status'], ['submitted', 'under_review']))
                            <button @click="showApproveModal = true" class="btn-success w-full justify-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Approve Application
                            </button>
                            <button @click="showRejectModal = true" class="btn-danger w-full justify-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                Reject Application
                            </button>
                            <button @click="showScheduleModal = true" class="btn-secondary w-full justify-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                Schedule Interview
                            </button>
                            <button @click="showRequestDocsModal = true" class="btn-secondary w-full justify-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                Request Documents
                            </button>
                        @endif

                        @if($application['status'] === 'pending_review')
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Assessment Notes</label>
                                <textarea x-model="assessmentNotes" rows="4" class="input-field" placeholder="Enter your assessment notes..."></textarea>
                            </div>
                            <button class="btn-primary w-full justify-center">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Save Assessment
                            </button>
                        @endif
                    </div>
                </div>

                @if($interview)
                <div class="card">
                    <div class="card-header">
                        <h2 class="section-title">Interview Details</h2>
                    </div>
                    <div class="card-body">
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Date</label>
                                <p class="text-gray-900 dark:text-white">{{ $interview['date'] }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Time</label>
                                <p class="text-gray-900 dark:text-white">{{ $interview['time'] }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Interviewer</label>
                                <p class="text-gray-900 dark:text-white">{{ $interview['interviewer'] }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Notes</label>
                                <p class="text-gray-700 dark:text-gray-300">{{ $interview['notes'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                @if($approval)
                <div class="card">
                    <div class="card-header">
                        <h2 class="section-title">Approval Details</h2>
                    </div>
                    <div class="card-body">
                        <div class="space-y-3">
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Approved Amount</label>
                                <p class="text-xl font-bold text-[#10B981]">₱{{ number_format($approval['amount'], 2) }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Approved By</label>
                                <p class="text-gray-900 dark:text-white">{{ $approval['reviewer'] }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Approved Date</label>
                                <p class="text-gray-900 dark:text-white">{{ $approval['date'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <x-modal id="approveModal" title="Approve Application" maxWidth="md">
            <div class="space-y-4">
                <p class="text-sm text-gray-600 dark:text-gray-400">Set the approved amount for this application.</p>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Approved Amount (₱)</label>
                    <input x-model="approveAmount" type="number" class="input-field" placeholder="Enter amount">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Notes</label>
                    <textarea x-model="assessmentNotes" rows="3" class="input-field" placeholder="Approval notes..."></textarea>
                </div>
            </div>
            <x-slot name="footer">
                <button @click="showApproveModal = false" class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">Cancel</button>
                <button class="btn-success">Confirm Approval</button>
            </x-slot>
        </x-modal>

        <x-modal id="rejectModal" title="Reject Application" maxWidth="md">
            <div class="space-y-4">
                <p class="text-sm text-gray-600 dark:text-gray-400">Provide a reason for rejecting this application.</p>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Rejection Reason</label>
                    <textarea x-model="rejectReason" rows="4" class="input-field" placeholder="Enter reason for rejection..."></textarea>
                </div>
            </div>
            <x-slot name="footer">
                <button @click="showRejectModal = false" class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">Cancel</button>
                <button class="btn-danger">Confirm Rejection</button>
            </x-slot>
        </x-modal>

        <x-modal id="scheduleModal" title="Schedule Interview" maxWidth="md">
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Interview Date</label>
                    <input x-model="scheduleDate" type="date" class="input-field">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Interview Time</label>
                    <input x-model="scheduleTime" type="time" class="input-field">
                </div>
            </div>
            <x-slot name="footer">
                <button @click="showScheduleModal = false" class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">Cancel</button>
                <button class="btn-primary">Schedule Interview</button>
            </x-slot>
        </x-modal>

        <x-modal id="requestDocsModal" title="Request Documents" maxWidth="md">
            <div class="space-y-4">
                <p class="text-sm text-gray-600 dark:text-gray-400">Specify the additional documents required from the beneficiary.</p>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Document Requirements</label>
                    <textarea x-model="documentRequest" rows="4" class="input-field" placeholder="List the documents needed..."></textarea>
                </div>
            </div>
            <x-slot name="footer">
                <button @click="showRequestDocsModal = false" class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">Cancel</button>
                <button class="btn-primary">Send Request</button>
            </x-slot>
        </x-modal>
    </div>
@endsection

