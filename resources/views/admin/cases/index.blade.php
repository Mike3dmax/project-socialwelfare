@extends('layouts.admin')
    @section('title', 'Case Management')

    
@section('content')@php
        $cases = [
            ['id' => 1, 'case_number' => 'CASE-2024-001', 'beneficiary' => 'Maria Santos', 'type' => 'Medical Assistance', 'status' => 'open', 'risk_level' => 'high', 'worker' => 'Social Worker Anna Reyes', 'progress' => 75, 'next_followup' => '2024-02-01'],
            ['id' => 2, 'case_number' => 'CASE-2024-002', 'beneficiary' => 'Juan Dela Cruz', 'type' => 'Educational Assistance', 'status' => 'open', 'risk_level' => 'medium', 'worker' => 'Social Worker Carlos Mendoza', 'progress' => 45, 'next_followup' => '2024-01-28'],
            ['id' => 3, 'case_number' => 'CASE-2024-003', 'beneficiary' => 'Ana Reyes', 'type' => 'Livelihood Support', 'status' => 'open', 'risk_level' => 'low', 'worker' => 'Social Worker Anna Reyes', 'progress' => 20, 'next_followup' => '2024-02-15'],
            ['id' => 4, 'case_number' => 'CASE-2023-004', 'beneficiary' => 'Carlos Bautista', 'type' => 'Medical Assistance', 'status' => 'closed', 'risk_level' => 'high', 'worker' => 'Social Worker Carlos Mendoza', 'progress' => 100, 'next_followup' => null],
            ['id' => 5, 'case_number' => 'CASE-2023-005', 'beneficiary' => 'Elena Cruz', 'type' => 'Food Assistance', 'status' => 'closed', 'risk_level' => 'medium', 'worker' => 'Admin User', 'progress' => 100, 'next_followup' => null],
            ['id' => 6, 'case_number' => 'CASE-2024-006', 'beneficiary' => 'Roberto Martinez', 'type' => 'Psychosocial Support', 'status' => 'open', 'risk_level' => 'critical', 'worker' => 'Social Worker Anna Reyes', 'progress' => 10, 'next_followup' => '2024-01-20'],
        ];
    @endphp

    <div x-data="{ 
        search: '', 
        type: '', 
        status: '', 
        risk: '', 
        worker: '',
        showFilter: false
    }" class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="page-title">Case Management</h1>
                <p class="text-gray-500 dark:text-gray-400 mt-1">Manage and track beneficiary cases</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.cases.create') }}" class="btn-primary">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Create Case
                </a>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="flex flex-col lg:flex-row gap-4">
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Search</label>
                        <div class="relative">
                            <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            <input x-model="search" type="text" placeholder="Search case or beneficiary..." class="input-field pl-10">
                        </div>
                    </div>
                    <div class="w-full lg:w-44">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Case Type</label>
                        <select x-model="type" class="input-field">
                            <option value="">All Types</option>
                            <option>Medical Assistance</option>
                            <option>Educational Assistance</option>
                            <option>Livelihood Support</option>
                            <option>Food Assistance</option>
                            <option>Psychosocial Support</option>
                            <option>Housing Assistance</option>
                        </select>
                    </div>
                    <div class="w-full lg:w-36">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
                        <select x-model="status" class="input-field">
                            <option value="">All</option>
                            <option value="open">Open</option>
                            <option value="closed">Closed</option>
                        </select>
                    </div>
                    <div class="w-full lg:w-36">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Risk Level</label>
                        <select x-model="risk" class="input-field">
                            <option value="">All</option>
                            <option value="critical">Critical</option>
                            <option value="high">High</option>
                            <option value="medium">Medium</option>
                            <option value="low">Low</option>
                        </select>
                    </div>
                    <div class="w-full lg:w-48">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Assigned Worker</label>
                        <select x-model="worker" class="input-field">
                            <option value="">All Workers</option>
                            <option>Social Worker Anna Reyes</option>
                            <option>Social Worker Carlos Mendoza</option>
                            <option>Admin User</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="table-header">Case #</th>
                            <th class="table-header">Beneficiary</th>
                            <th class="table-header">Type</th>
                            <th class="table-header">Status</th>
                            <th class="table-header">Risk Level</th>
                            <th class="table-header">Worker</th>
                            <th class="table-header">Progress</th>
                            <th class="table-header">Next Follow-up</th>
                            <th class="table-header text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach($cases as $case)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                            <td class="table-cell">
                                <span class="font-medium text-[#1E3A8A] dark:text-blue-400">{{ $case['case_number'] }}</span>
                            </td>
                            <td class="table-cell">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-[#1E3A8A] flex items-center justify-center text-white text-xs font-medium">
                                        {{ strtoupper(substr($case['beneficiary'], 0, 1)) }}
                                    </div>
                                    <span class="font-medium text-gray-900 dark:text-white">{{ $case['beneficiary'] }}</span>
                                </div>
                            </td>
                            <td class="table-cell text-gray-900 dark:text-white">{{ $case['type'] }}</td>
                            <td class="table-cell">
                                @if($case['status'] === 'open')
                                    <span class="badge-warning">Open</span>
                                @else
                                    <span class="badge-gray">Closed</span>
                                @endif
                            </td>
                            <td class="table-cell">
                                @php
                                    $riskBadge = match($case['risk_level']) {
                                        'critical' => 'badge-danger',
                                        'high' => 'badge-danger',
                                        'medium' => 'badge-warning',
                                        'low' => 'badge-info',
                                        default => 'badge-gray'
                                    };
                                @endphp
                                <span class="{{ $riskBadge }}">{{ ucfirst($case['risk_level']) }}</span>
                            </td>
                            <td class="table-cell text-gray-500 dark:text-gray-400">{{ $case['worker'] }}</td>
                            <td class="table-cell">
                                <div class="flex items-center gap-2">
                                    <div class="w-20 bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                        @php
                                            $barColor = $case['progress'] >= 100 ? 'bg-[#10B981]' : ($case['progress'] >= 50 ? 'bg-[#F59E0B]' : 'bg-[#EF4444]');
                                        @endphp
                                        <div class="{{ $barColor }} h-2 rounded-full" style="width: {{ $case['progress'] }}%"></div>
                                    </div>
                                    <span class="text-sm font-medium">{{ $case['progress'] }}%</span>
                                </div>
                            </td>
                            <td class="table-cell text-gray-500 dark:text-gray-400">
                                {{ $case['next_followup'] ? \Carbon\Carbon::parse($case['next_followup'])->format('M d, Y') : '—' }}
                            </td>
                            <td class="table-cell">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.cases.show', $case['id']) }}" class="text-[#1E3A8A] hover:text-blue-700 dark:text-blue-400 text-sm font-medium">View</a>
                                    <a href="#" class="text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-300 text-sm">Edit</a>
                                    @if($case['status'] === 'open')
                                    <button class="text-red-600 hover:text-red-700 dark:text-red-400 text-sm">Close</button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700 flex flex-col sm:flex-row items-center justify-between gap-4">
                <p class="text-sm text-gray-500 dark:text-gray-400">Showing 1 to 6 of 187 cases</p>
                <div class="flex items-center gap-2">
                    <button class="px-3 py-1 rounded border border-gray-300 dark:border-gray-600 text-sm disabled:opacity-50" disabled>Previous</button>
                    <button class="px-3 py-1 rounded bg-[#1E3A8A] text-white text-sm">1</button>
                    <button class="px-3 py-1 rounded border border-gray-300 dark:border-gray-600 text-sm hover:bg-gray-100 dark:hover:bg-gray-700">2</button>
                    <button class="px-3 py-1 rounded border border-gray-300 dark:border-gray-600 text-sm hover:bg-gray-100 dark:hover:bg-gray-700">3</button>
                    <span class="text-gray-400">...</span>
                    <button class="px-3 py-1 rounded border border-gray-300 dark:border-gray-600 text-sm hover:bg-gray-100 dark:hover:bg-gray-700">32</button>
                    <button class="px-3 py-1 rounded border border-gray-300 dark:border-gray-600 text-sm hover:bg-gray-100 dark:hover:bg-gray-700">Next</button>
                </div>
            </div>
        </div>
    </div>
@endsection

