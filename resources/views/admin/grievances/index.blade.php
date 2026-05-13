@extends('layouts.admin')
    @section('title', 'Grievances')

    
@section('content')@php
        $grievances = [
            ['id' => 1, 'beneficiary' => 'Maria Santos', 'complaint_type' => 'Delayed Processing', 'status' => 'under_investigation', 'submitted_date' => '2024-01-10', 'investigator' => 'Anna Reyes'],
            ['id' => 2, 'beneficiary' => 'Juan Dela Cruz', 'complaint_type' => 'Incorrect Amount', 'status' => 'pending', 'submitted_date' => '2024-01-12', 'investigator' => null],
            ['id' => 3, 'beneficiary' => 'Ana Reyes', 'complaint_type' => 'Missing Distribution', 'status' => 'resolved', 'submitted_date' => '2024-01-05', 'investigator' => 'Carlos Mendoza'],
            ['id' => 4, 'beneficiary' => 'Carlos Bautista', 'complaint_type' => 'Rude Staff', 'status' => 'dismissed', 'submitted_date' => '2023-12-28', 'investigator' => 'Anna Reyes'],
            ['id' => 5, 'beneficiary' => 'Elena Cruz', 'complaint_type' => 'Documentation Issue', 'status' => 'resolved', 'submitted_date' => '2023-12-20', 'investigator' => 'Admin User'],
            ['id' => 6, 'beneficiary' => 'Roberto Martinez', 'complaint_type' => 'Program Eligibility', 'status' => 'under_investigation', 'submitted_date' => '2024-01-08', 'investigator' => 'Carlos Mendoza'],
        ];
    @endphp

    <div x-data="{ 
        search: '', 
        status: '', 
        type: '', 
        investigator: '',
        date_from: '',
        date_to: '',
        showFilter: false
    }" class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="page-title">Grievances</h1>
                <p class="text-gray-500 dark:text-gray-400 mt-1">Manage beneficiary complaints and grievances</p>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="flex flex-col lg:flex-row gap-4">
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Search</label>
                        <div class="relative">
                            <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            <input x-model="search" type="text" placeholder="Search by beneficiary or ID..." class="input-field pl-10">
                        </div>
                    </div>
                    <div class="w-full lg:w-44">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
                        <select x-model="status" class="input-field">
                            <option value="">All Status</option>
                            <option value="pending">Pending</option>
                            <option value="under_investigation">Under Investigation</option>
                            <option value="resolved">Resolved</option>
                            <option value="dismissed">Dismissed</option>
                        </select>
                    </div>
                    <div class="w-full lg:w-44">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Complaint Type</label>
                        <select x-model="type" class="input-field">
                            <option value="">All Types</option>
                            <option>Delayed Processing</option>
                            <option>Incorrect Amount</option>
                            <option>Missing Distribution</option>
                            <option>Rude Staff</option>
                            <option>Documentation Issue</option>
                            <option>Program Eligibility</option>
                            <option>Other</option>
                        </select>
                    </div>
                    <button @click="showFilter = !showFilter" class="flex items-center gap-2 px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 lg:self-end">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        More Filters
                    </button>
                </div>
                <div x-show="showFilter" x-cloak class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700 grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Investigator</label>
                        <select x-model="investigator" class="input-field">
                            <option value="">All</option>
                            <option>Anna Reyes</option>
                            <option>Carlos Mendoza</option>
                            <option>Admin User</option>
                            <option>Unassigned</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Date From</label>
                        <input x-model="date_from" type="date" class="input-field">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Date To</label>
                        <input x-model="date_to" type="date" class="input-field">
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="table-header">ID</th>
                            <th class="table-header">Beneficiary</th>
                            <th class="table-header">Complaint Type</th>
                            <th class="table-header">Status</th>
                            <th class="table-header">Submitted Date</th>
                            <th class="table-header">Investigator</th>
                            <th class="table-header text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach($grievances as $grievance)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                            <td class="table-cell">
                                <span class="font-medium text-[#1E3A8A] dark:text-blue-400">GRV-{{ str_pad($grievance['id'], 5, '0', STR_PAD_LEFT) }}</span>
                            </td>
                            <td class="table-cell">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-[#1E3A8A] flex items-center justify-center text-white text-xs font-medium">
                                        {{ strtoupper(substr($grievance['beneficiary'], 0, 1)) }}
                                    </div>
                                    <span class="font-medium text-gray-900 dark:text-white">{{ $grievance['beneficiary'] }}</span>
                                </div>
                            </td>
                            <td class="table-cell">
                                <span class="badge-info">{{ $grievance['complaint_type'] }}</span>
                            </td>
                            <td class="table-cell">
                                <x-status-badge status="{{ $grievance['status'] }}" />
                            </td>
                            <td class="table-cell text-gray-500 dark:text-gray-400">
                                {{ \Carbon\Carbon::parse($grievance['submitted_date'])->format('M d, Y') }}
                            </td>
                            <td class="table-cell text-gray-500 dark:text-gray-400">
                                {{ $grievance['investigator'] ?? '—' }}
                            </td>
                            <td class="table-cell">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.grievances.show', $grievance['id']) }}" class="text-[#1E3A8A] hover:text-blue-700 dark:text-blue-400 text-sm font-medium">View</a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700 flex flex-col sm:flex-row items-center justify-between gap-4">
                <p class="text-sm text-gray-500 dark:text-gray-400">Showing 1 to 6 of 89 grievances</p>
                <div class="flex items-center gap-2">
                    <button class="px-3 py-1 rounded border border-gray-300 dark:border-gray-600 text-sm disabled:opacity-50" disabled>Previous</button>
                    <button class="px-3 py-1 rounded bg-[#1E3A8A] text-white text-sm">1</button>
                    <button class="px-3 py-1 rounded border border-gray-300 dark:border-gray-600 text-sm hover:bg-gray-100 dark:hover:bg-gray-700">2</button>
                    <button class="px-3 py-1 rounded border border-gray-300 dark:border-gray-600 text-sm hover:bg-gray-100 dark:hover:bg-gray-700">3</button>
                    <span class="text-gray-400">...</span>
                    <button class="px-3 py-1 rounded border border-gray-300 dark:border-gray-600 text-sm hover:bg-gray-100 dark:hover:bg-gray-700">15</button>
                    <button class="px-3 py-1 rounded border border-gray-300 dark:border-gray-600 text-sm hover:bg-gray-100 dark:hover:bg-gray-700">Next</button>
                </div>
            </div>
        </div>
    </div>
@endsection

