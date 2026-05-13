@extends('layouts.admin')
    @section('title', 'Distributions')

    
@section('content')@php
        $distributions = [
            ['id' => 1, 'receipt' => 'DIST-2024-001', 'beneficiary' => 'Maria Santos', 'program' => '4Ps', 'amount' => 6000, 'method' => 'Cash', 'date' => '2024-01-15', 'released_by' => 'Admin User'],
            ['id' => 2, 'receipt' => 'DIST-2024-002', 'beneficiary' => 'Juan Dela Cruz', 'program' => 'Social Pension', 'amount' => 5000, 'method' => 'Bank Transfer', 'date' => '2024-01-14', 'released_by' => 'Admin User'],
            ['id' => 3, 'receipt' => 'DIST-2024-003', 'beneficiary' => 'Ana Reyes', 'program' => 'Medical Assistance', 'amount' => 15000, 'method' => 'Bank Transfer', 'date' => '2024-01-14', 'released_by' => 'Social Worker'],
            ['id' => 4, 'receipt' => 'DIST-2024-004', 'beneficiary' => 'Carlos Bautista', 'program' => 'Educational Grant', 'amount' => 8000, 'method' => 'E-wallet', 'date' => '2024-01-13', 'released_by' => 'Admin User'],
            ['id' => 5, 'receipt' => 'DIST-2024-005', 'beneficiary' => 'Elena Cruz', 'program' => 'Livelihood Assistance', 'amount' => 25000, 'method' => 'Cash', 'date' => '2024-01-12', 'released_by' => 'Admin User'],
            ['id' => 6, 'receipt' => 'DIST-2024-006', 'beneficiary' => 'Roberto Martinez', 'program' => 'Food Assistance', 'amount' => 3500, 'method' => 'In-kind', 'date' => '2024-01-11', 'released_by' => 'Social Worker'],
        ];
    @endphp

    <div x-data="{ 
        search: '', 
        method: '', 
        program: '', 
        date_from: '', 
        date_to: '',
        showFilter: false
    }" class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="page-title">Distributions</h1>
                <p class="text-gray-500 dark:text-gray-400 mt-1">Track and manage benefit distributions</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.distributions.create') }}" class="btn-primary">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    New Distribution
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
                            <input x-model="search" type="text" placeholder="Search receipt or beneficiary..." class="input-field pl-10">
                        </div>
                    </div>
                    <div class="w-full lg:w-44">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Method</label>
                        <select x-model="method" class="input-field">
                            <option value="">All Methods</option>
                            <option>Cash</option>
                            <option>Bank Transfer</option>
                            <option>E-wallet</option>
                            <option>In-kind</option>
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
                            <option>Food Assistance</option>
                        </select>
                    </div>
                    <button @click="showFilter = !showFilter" class="flex items-center gap-2 px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 lg:self-end">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Date Range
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
                            <th class="table-header">Receipt #</th>
                            <th class="table-header">Beneficiary</th>
                            <th class="table-header">Program</th>
                            <th class="table-header">Amount</th>
                            <th class="table-header">Method</th>
                            <th class="table-header">Date</th>
                            <th class="table-header">Released By</th>
                            <th class="table-header text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach($distributions as $dist)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                            <td class="table-cell">
                                <span class="font-medium text-[#1E3A8A] dark:text-blue-400">{{ $dist['receipt'] }}</span>
                            </td>
                            <td class="table-cell">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-[#1E3A8A] flex items-center justify-center text-white text-xs font-medium">
                                        {{ strtoupper(substr($dist['beneficiary'], 0, 1)) }}
                                    </div>
                                    <span class="font-medium text-gray-900 dark:text-white">{{ $dist['beneficiary'] }}</span>
                                </div>
                            </td>
                            <td class="table-cell text-gray-900 dark:text-white">{{ $dist['program'] }}</td>
                            <td class="table-cell font-semibold text-gray-900 dark:text-white">₱{{ number_format($dist['amount'], 2) }}</td>
                            <td class="table-cell">
                                @php
                                    $methodBadge = match($dist['method']) {
                                        'Cash' => 'badge-success',
                                        'Bank Transfer' => 'badge-info',
                                        'E-wallet' => 'badge-warning',
                                        'In-kind' => 'badge-gray',
                                        default => 'badge-gray'
                                    };
                                @endphp
                                <span class="{{ $methodBadge }}">{{ $dist['method'] }}</span>
                            </td>
                            <td class="table-cell text-gray-500 dark:text-gray-400">{{ \Carbon\Carbon::parse($dist['date'])->format('M d, Y') }}</td>
                            <td class="table-cell text-gray-500 dark:text-gray-400">{{ $dist['released_by'] }}</td>
                            <td class="table-cell">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.distributions.show', $dist['id']) }}" class="text-[#1E3A8A] hover:text-blue-700 dark:text-blue-400 text-sm font-medium">View</a>
                                    <button class="text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-300 text-sm">Print Receipt</button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700 flex flex-col sm:flex-row items-center justify-between gap-4">
                <p class="text-sm text-gray-500 dark:text-gray-400">Showing 1 to 6 of 1,245 distributions</p>
                <div class="flex items-center gap-2">
                    <button class="px-3 py-1 rounded border border-gray-300 dark:border-gray-600 text-sm disabled:opacity-50" disabled>Previous</button>
                    <button class="px-3 py-1 rounded bg-[#1E3A8A] text-white text-sm">1</button>
                    <button class="px-3 py-1 rounded border border-gray-300 dark:border-gray-600 text-sm hover:bg-gray-100 dark:hover:bg-gray-700">2</button>
                    <button class="px-3 py-1 rounded border border-gray-300 dark:border-gray-600 text-sm hover:bg-gray-100 dark:hover:bg-gray-700">3</button>
                    <span class="text-gray-400">...</span>
                    <button class="px-3 py-1 rounded border border-gray-300 dark:border-gray-600 text-sm hover:bg-gray-100 dark:hover:bg-gray-700">208</button>
                    <button class="px-3 py-1 rounded border border-gray-300 dark:border-gray-600 text-sm hover:bg-gray-100 dark:hover:bg-gray-700">Next</button>
                </div>
            </div>
        </div>
    </div>
@endsection

