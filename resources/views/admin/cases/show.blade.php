@extends('layouts.admin')
    @section('title', 'Case Details')

    
@section('content')@php
        $case = [
            'id' => 1,
            'case_number' => 'CASE-2024-001',
            'type' => 'Medical Assistance',
            'status' => 'open',
            'risk_level' => 'high',
            'opening_date' => '2024-01-10',
            'worker' => 'Social Worker Anna Reyes',
            'progress' => 75,
            'description' => 'Beneficiary requires immediate medical assistance for emergency hospitalization. Maria was admitted to the hospital due to severe pneumonia and needs financial support for medical bills and medications. The family has limited income and cannot cover the medical expenses.',
            'intervention_plan' => '1. Coordinate with hospital administration for possible charity deductions
2. Process medical assistance application
3. Schedule follow-up check-ups
4. Provide psychosocial support to the family
5. Monitor recovery progress',
            'beneficiary' => ['name' => 'Maria Santos', 'id_number' => 'BEN-2024-0001', 'barangay' => 'Barangay Central', 'contact' => '0917-123-4567', 'category' => '4Ps'],
        ];

        $caseNotes = [
            ['date' => '2024-01-15 10:30 AM', 'author' => 'Social Worker Anna Reyes', 'note' => 'Visited beneficiary at the hospital. Condition is improving. Coordinated with the social service department for possible assistance.'],
            ['date' => '2024-01-13 02:15 PM', 'author' => 'Social Worker Anna Reyes', 'note' => 'Initial assessment completed. Verified beneficiary\'s medical certificates and hospital bills. Total estimated cost: PHP 45,000.'],
            ['date' => '2024-01-10 09:00 AM', 'author' => 'Admin User', 'note' => 'Case opened. Referred to Social Worker Anna Reyes for assessment and intervention.'],
        ];

        $followups = [
            ['date' => '2024-02-01', 'type' => 'Medical Follow-up', 'status' => 'pending'],
            ['date' => '2024-01-25', 'type' => 'Home Visit', 'status' => 'pending'],
        ];

        $referrals = [
            ['to' => 'Hospital Social Service', 'type' => 'Medical Assistance', 'date' => '2024-01-12', 'status' => 'accepted'],
        ];
    @endphp

    <div x-data="{ 
        showAssignModal: false,
        showNoteModal: false,
        showCloseModal: false,
        assignWorker: '',
        noteText: '',
        closeReason: ''
    }" class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.cases.index') }}" class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </a>
                <div>
                    <div class="flex items-center gap-3">
                        <h1 class="page-title">{{ $case['case_number'] }}</h1>
                        <x-status-badge status="{{ $case['status'] }}" />
                        @php
                            $riskBadge = match($case['risk_level']) {
                                'critical' => 'badge-danger',
                                'high' => 'badge-danger',
                                'medium' => 'badge-warning',
                                'low' => 'badge-info',
                                default => 'badge-gray'
                            };
                        @endphp
                        <span class="{{ $riskBadge }}">{{ ucfirst($case['risk_level']) }} Risk</span>
                    </div>
                    <p class="text-gray-500 dark:text-gray-400 mt-1">{{ $case['type'] }} case</p>
                </div>
            </div>
            <div class="flex items-center gap-2">
                <button @click="showAssignModal = true" class="btn-secondary">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    Assign Worker
                </button>
                <button @click="showNoteModal = true" class="btn-primary">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    Add Case Note
                </button>
                @if($case['status'] === 'open')
                <button @click="showCloseModal = true" class="btn-danger">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                    Close Case
                </button>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Case Progress</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ $case['progress'] }}%</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-blue-100 dark:bg-blue-900/50 flex items-center justify-center">
                        <svg class="w-6 h-6 text-[#1E3A8A] dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2.5">
                        <div class="bg-[#1E3A8A] h-2.5 rounded-full" style="width: {{ $case['progress'] }}%"></div>
                    </div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Assigned Worker</p>
                        <p class="text-xl font-bold text-gray-900 dark:text-white mt-1">{{ $case['worker'] }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Since {{ \Carbon\Carbon::parse($case['opening_date'])->format('M d, Y') }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-green-100 dark:bg-green-900/50 flex items-center justify-center">
                        <svg class="w-6 h-6 text-[#10B981] dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Days Since Opening</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ \Carbon\Carbon::parse($case['opening_date'])->diffInDays(now()) }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Opened {{ \Carbon\Carbon::parse($case['opening_date'])->format('M d, Y') }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-yellow-100 dark:bg-yellow-900/50 flex items-center justify-center">
                        <svg class="w-6 h-6 text-[#F59E0B] dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                <div class="card">
                    <div class="card-header">
                        <h2 class="section-title">Beneficiary Information</h2>
                    </div>
                    <div class="card-body">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-full bg-[#1E3A8A] flex items-center justify-center text-white font-bold text-lg">
                                {{ strtoupper(substr($case['beneficiary']['name'], 0, 1)) }}
                            </div>
                            <div class="flex-1">
                                <h3 class="font-semibold text-gray-900 dark:text-white">{{ $case['beneficiary']['name'] }}</h3>
                                <p class="text-sm text-gray-500 dark:text-gray-400">{{ $case['beneficiary']['id_number'] }} &middot; {{ $case['beneficiary']['category'] }}</p>
                            </div>
                            <div class="text-right text-sm">
                                <p class="text-gray-500 dark:text-gray-400">{{ $case['beneficiary']['barangay'] }}</p>
                                <p class="text-gray-500 dark:text-gray-400">{{ $case['beneficiary']['contact'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h2 class="section-title">Case Details</h2>
                    </div>
                    <div class="card-body space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Case Type</label>
                                <p class="text-gray-900 dark:text-white">{{ $case['type'] }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Assigned Worker</label>
                                <p class="text-gray-900 dark:text-white">{{ $case['worker'] }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Opening Date</label>
                                <p class="text-gray-900 dark:text-white">{{ \Carbon\Carbon::parse($case['opening_date'])->format('F j, Y') }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Progress</label>
                                <div class="flex items-center gap-2">
                                    <div class="w-full max-w-xs bg-gray-200 dark:bg-gray-700 rounded-full h-2.5">
                                        <div class="bg-[#1E3A8A] h-2.5 rounded-full" style="width: {{ $case['progress'] }}%"></div>
                                    </div>
                                    <span class="text-sm font-medium">{{ $case['progress'] }}%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h2 class="section-title">Intervention Plan</h2>
                    </div>
                    <div class="card-body">
                        <div class="bg-gray-50 dark:bg-gray-700/50 rounded-lg p-4">
                            <p class="text-gray-900 dark:text-white whitespace-pre-line">{{ $case['intervention_plan'] }}</p>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h2 class="section-title">Case Notes</h2>
                    </div>
                    <div class="card-body">
                        <div class="flow-root">
                            <ul class="-mb-4">
                                @foreach($caseNotes as $index => $note)
                                <li>
                                    <div class="relative pb-4">
                                        @if(!$loop->last)
                                            <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200 dark:bg-gray-700"></span>
                                        @endif
                                        <div class="relative flex items-start gap-3">
                                            <div class="relative flex items-center justify-center">
                                                <span class="bg-[#1E3A8A] h-3 w-3 rounded-full ring-4 ring-white dark:ring-gray-800"></span>
                                            </div>
                                            <div class="min-w-0 flex-1">
                                                <div class="flex items-center justify-between gap-2">
                                                    <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $note['author'] }}</p>
                                                    <p class="text-xs text-gray-500 dark:text-gray-400 whitespace-nowrap">{{ $note['date'] }}</p>
                                                </div>
                                                <p class="text-sm text-gray-700 dark:text-gray-300 mt-1">{{ $note['note'] }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="card">
                    <div class="card-header">
                        <h2 class="section-title">Follow-up Schedule</h2>
                    </div>
                    <div class="card-body">
                        @if(count($followups) > 0)
                            <div class="space-y-3">
                                @foreach($followups as $followup)
                                <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                                    <div>
                                        <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $followup['type'] }}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ \Carbon\Carbon::parse($followup['date'])->format('M d, Y') }}</p>
                                    </div>
                                    @if($followup['status'] === 'pending')
                                        <span class="badge-warning">Pending</span>
                                    @else
                                        <span class="badge-success">Completed</span>
                                    @endif
                                </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-center text-gray-500 dark:text-gray-400 py-4">No follow-ups scheduled.</p>
                        @endif
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h2 class="section-title">Referrals</h2>
                    </div>
                    <div class="card-body">
                        @if(count($referrals) > 0)
                            <div class="space-y-3">
                                @foreach($referrals as $referral)
                                <div class="p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                                    <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $referral['to'] }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ $referral['type'] }}</p>
                                    <div class="flex items-center justify-between mt-2">
                                        <span class="text-xs text-gray-500 dark:text-gray-400">{{ \Carbon\Carbon::parse($referral['date'])->format('M d, Y') }}</span>
                                        <span class="badge-success">Accepted</span>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-center text-gray-500 dark:text-gray-400 py-4">No referrals made.</p>
                        @endif
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h2 class="section-title">Quick Actions</h2>
                    </div>
                    <div class="card-body space-y-3">
                        <button @click="showAssignModal = true" class="btn-secondary w-full justify-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            Assign Worker
                        </button>
                        <button @click="showNoteModal = true" class="btn-primary w-full justify-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                            Add Case Note
                        </button>
                        @if($case['status'] === 'open')
                        <button @click="showCloseModal = true" class="btn-danger w-full justify-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                            Close Case
                        </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <x-modal id="assignModal" title="Assign Social Worker" maxWidth="sm">
            <div class="space-y-4">
                <p class="text-sm text-gray-600 dark:text-gray-400">Select a social worker to assign to this case.</p>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Social Worker</label>
                    <select x-model="assignWorker" class="input-field">
                        <option value="">Select worker...</option>
                        <option value="1">Social Worker Anna Reyes</option>
                        <option value="2">Social Worker Carlos Mendoza</option>
                        <option value="3">Admin User</option>
                    </select>
                </div>
            </div>
            <x-slot name="footer">
                <button @click="showAssignModal = false" class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">Cancel</button>
                <button class="btn-primary">Assign Worker</button>
            </x-slot>
        </x-modal>

        <x-modal id="noteModal" title="Add Case Note" maxWidth="lg">
            <div class="space-y-4">
                <p class="text-sm text-gray-600 dark:text-gray-400">Document a new note or update for this case.</p>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Case Note</label>
                    <textarea x-model="noteText" rows="5" class="input-field" placeholder="Enter case note details..."></textarea>
                </div>
            </div>
            <x-slot name="footer">
                <button @click="showNoteModal = false" class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">Cancel</button>
                <button class="btn-primary">Save Note</button>
            </x-slot>
        </x-modal>

        <x-modal id="closeModal" title="Close Case" maxWidth="md">
            <div class="space-y-4">
                <p class="text-sm text-gray-600 dark:text-gray-400">Are you sure you want to close this case? Provide a reason for closure.</p>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Closure Reason</label>
                    <textarea x-model="closeReason" rows="4" class="input-field" placeholder="Enter reason for closing this case..."></textarea>
                </div>
            </div>
            <x-slot name="footer">
                <button @click="showCloseModal = false" class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">Cancel</button>
                <button class="btn-danger">Confirm Closure</button>
            </x-slot>
        </x-modal>
    </div>
@endsection

