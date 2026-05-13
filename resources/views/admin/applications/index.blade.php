@extends('layouts.admin')
    @section('title', 'Applications')

    
@section('content')@php
        $applications = [
            ['id' => 1, 'application_number' => 'APP-2024-00124', 'beneficiary' => 'Maria Santos', 'beneficiary_id' => 1, 'program' => '4Ps', 'status' => 'pending', 'amount' => 6000, 'submitted_date' => '2024-01-15', 'type' => 'New Application'],
            ['id' => 2, 'application_number' => 'APP-2024-00123', 'beneficiary' => 'Juan Dela Cruz', 'beneficiary_id' => 2, 'program' => '4Ps', 'status' => 'approved', 'amount' => 6000, 'submitted_date' => '2024-01-15', 'type' => 'Renewal'],
            ['id' => 3, 'application_number' => 'APP-2024-00122', 'beneficiary' => 'Ana Reyes', 'beneficiary_id' => 3, 'program' => 'Medical Assistance', 'status' => 'for_review', 'amount' => 15000, 'submitted_date' => '2024-01-14', 'type' => 'Emergency'],
            ['id' => 4, 'application_number' => 'APP-2024-00121', 'beneficiary' => 'Carlos Bautista', 'beneficiary_id' => 4, 'program' => 'Educational Grant', 'status' => 'rejected', 'amount' => 8000, 'submitted_date' => '2024-01-14', 'type' => 'New Application'],
            ['id' => 5, 'application_number' => 'APP-2024-00120', 'beneficiary' => 'Elena Cruz', 'beneficiary_id' => 5, 'program' => 'Livelihood Assistance', 'status' => 'approved', 'amount' => 25000, 'submitted_date' => '2024-01-13', 'type' => 'Follow-up'],
            ['id' => 6, 'application_number' => 'APP-2024-00119', 'beneficiary' => 'Roberto Martinez', 'beneficiary_id' => 6, 'program' => '4Ps', 'status' => 'pending', 'amount' => 6000, 'submitted_date' => '2024-01-12', 'type' => 'New Application'],
        ];
    @endphp

    <div x-data="{ 
        search: '', 
        status: '', 
        program: '', 
        date_from: '', 
        date_to: '',
        showFilter: false
    }" class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="page-title">Applications</h1>
                <p class="text-gray-500 dark:text-gray-400 mt-1">Manage and review beneficiary applications</p>
            </div>
            <div class="flex items-center gap-3">
                <div class="flex items-center gap-2 text-sm">
                    <span class="px-2 py-1 bg-yellow-100 text-yellow-800 dark:bg-yellow-900/50 dark:text-yellow-200 rounded-full font-medium">248 Pending</span>
                    <span class="px-2 py-1 bg-blue-100 text-blue-800 dark:bg-blue-900/50 dark:text-blue-200 rounded-full font-medium">156 For Review</span>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="flex flex-col lg:flex-row gap-4">
                    <div class="flex-1">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Search</label>
                        <div class="relative">
                            <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            <input x-model="search" type="text" placeholder="Search by name or application number..." class="input-field pl-10">
                        </div>
                    </div>
                    <div class="w-full lg:w-40">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
                        <select x-model="status" class="input-field">
                            <option value="">All Status</option>
                            <option>Draft</option>
                            <option>Submitted</option>
                            <option>Pending</option>
                            <option>For Review</option>
                            <option>Approved</option>
                            <option>Rejected</option>
                            <option>Distributed</option>
                        </select>
                    </div>
                    <div class="w-full lg:w-48">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Program</label>
                        <select x-model="program" class="input-field">
                            <option value="">All Programs</option>
                            <option>4Ps</option>
                            <option>Social Pension</option>
                            <option>Medical Assistance</option>
                            <option>Educational Grant</option>
                            <option>Livelihood Assistance</option>
                            <option>Burial Assistance</option>
                            <option>Transportation Assistance</option>
                        </select>
                    </div>
                    <button @click="showFilter = !showFilter" class="flex items-center gap-2 px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 lg:self-end">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Filters
                    </button>
                </div>
                <div x-show="showFilter" x-cloak class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700 grid grid-cols-1 md:grid-cols-2 gap-4">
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
                            <th class="table-header">Application #</th>
                            <th class="table-header">Beneficiary</th>
                            <th class="table-header">Program</th>
                            <th class="table-header">Type</th>
                            <th class="table-header">Amount</th>
                            <th class="table-header">Submitted Date</th>
                            <th class="table-header">Status</th>
                            <th class="table-header text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach($applications as $app)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                            <td class="table-cell">
                                <span class="font-medium text-[#1E3A8A] dark:text-blue-400">{{ $app['application_number'] }}</span>
                            </td>
                            <td class="table-cell">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-[#1E3A8A] flex items-center justify-center text-white text-xs font-medium">
                                        {{ strtoupper(substr($app['beneficiary'], 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900 dark:text-white">{{ $app['beneficiary'] }}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">BEN-{{ str_pad($app['beneficiary_id'], 5, '0', STR_PAD_LEFT) }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="table-cell">
                                <span class="text-gray-900 dark:text-white">{{ $app['program'] }}</span>
                            </td>
                            <td class="table-cell">
                                <span class="badge-info">{{ $app['type'] }}</span>
                            </td>
                            <td class="table-cell font-semibold text-gray-900 dark:text-white">
                                ₱{{ number_format($app['amount'], 2) }}
                            </td>
                            <td class="table-cell text-gray-500 dark:text-gray-400">
                                {{ \Carbon\Carbon::parse($app['submitted_date'])->format('M d, Y') }}
                            </td>
                            <td class="table-cell">
                                @if($app['status'] === 'approved')
                                    <span class="badge-success">Approved</span>
                                @elseif($app['status'] === 'pending')
                                    <span class="badge-warning">Pending</span>
                                @elseif($app['status'] === 'for_review')
                                    <span class="badge-info">For Review</span>
                                @elseif($app['status'] === 'distributed')
                                    <span class="badge-success">Distributed</span>
                                @else
                                    <span class="badge-danger">Rejected</span>
                                @endif
                            </td>
                            <td class="table-cell">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.applications.show', $app['id']) }}" class="text-[#1E3A8A] hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 text-sm font-medium">View</a>
                                    @if(in_array($app['status'], ['pending', 'for_review']))
                                    <a href="{{ route('admin.applications.review', $app['id']) }}" class="text-[#F59E0B] hover:text-amber-600 dark:text-amber-400 dark:hover:text-amber-300 text-sm font-medium">Review</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700 flex flex-col sm:flex-row items-center justify-between gap-4">
                <p class="text-sm text-gray-500 dark:text-gray-400">Showing 1 to 6 of 5,230 applications</p>
                <div class="flex items-center gap-2">
                    <button class="px-3 py-1 rounded border border-gray-300 dark:border-gray-600 text-sm disabled:opacity-50" disabled>Previous</button>
                    <button class="px-3 py-1 rounded bg-[#1E3A8A] text-white text-sm">1</button>
                    <button class="px-3 py-1 rounded border border-gray-300 dark:border-gray-600 text-sm hover:bg-gray-100 dark:hover:bg-gray-700">2</button>
                    <button class="px-3 py-1 rounded border border-gray-300 dark:border-gray-600 text-sm hover:bg-gray-100 dark:hover:bg-gray-700">3</button>
                    <span class="text-gray-400">...</span>
                    <button class="px-3 py-1 rounded border border-gray-300 dark:border-gray-600 text-sm hover:bg-gray-100 dark:hover:bg-gray-700">872</button>
                    <button class="px-3 py-1 rounded border border-gray-300 dark:border-gray-600 text-sm hover:bg-gray-100 dark:hover:bg-gray-700">Next</button>
                </div>
            </div>
        </div>
    </div>
@endsection

