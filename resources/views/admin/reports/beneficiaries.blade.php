@extends('layouts.admin')
    @section('title', 'Beneficiary Registry Report')

    
@section('content')@php
        $categories = ['4Ps' => 4520, 'Social Pension' => 3840, 'PWD' => 2150, 'Solo Parent' => 1245, 'Senior Citizen' => 792, 'Indigent' => 4560];
        $barangays = ['Barangay Central' => 2450, 'Barangay North' => 1890, 'Barangay East' => 1560, 'Barangay West' => 1320, 'Barangay South' => 1140, 'Others' => 4187];
        $statuses = ['Active' => 10250, 'Inactive' => 1250, 'For Verification' => 1047];
    @endphp

    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="page-title">Beneficiary Registry Report</h1>
                <p class="text-gray-500 dark:text-gray-400 mt-1">Comprehensive beneficiary data and statistics</p>
            </div>
            <div class="flex items-center gap-2">
                <button class="btn-secondary">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    PDF
                </button>
                <button class="btn-secondary">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Excel
                </button>
                <button class="btn-secondary">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    CSV
                </button>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Category</label>
                        <select class="input-field">
                            <option value="">All Categories</option>
                            @foreach(array_keys($categories) as $cat)
                            <option>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Barangay</label>
                        <select class="input-field">
                            <option value="">All Barangays</option>
                            @foreach(array_keys($barangays) as $brgy)
                            <option>{{ $brgy }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
                        <select class="input-field">
                            <option value="">All Status</option>
                            @foreach(array_keys($statuses) as $stat)
                            <option>{{ $stat }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="mt-4 flex justify-end">
                    <button class="btn-primary">Apply Filters</button>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="stat-card">
                <p class="text-sm text-gray-500 dark:text-gray-400">Total Beneficiaries</p>
                <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ number_format(array_sum($categories)) }}</p>
            </div>
            <div class="stat-card">
                <p class="text-sm text-gray-500 dark:text-gray-400">Active Beneficiaries</p>
                <p class="text-2xl font-bold text-green-600 dark:text-green-400 mt-1">{{ number_format($statuses['Active']) }}</p>
            </div>
            <div class="stat-card">
                <p class="text-sm text-gray-500 dark:text-gray-400">Barangays Served</p>
                <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ count($barangays) }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="card">
                <div class="card-header">
                    <h2 class="section-title">By Category</h2>
                </div>
                <div class="card-body">
                    <div class="space-y-3">
                        @foreach($categories as $name => $count)
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-700 dark:text-gray-300">{{ $name }}</span>
                            <div class="flex items-center gap-2">
                                <div class="w-24 bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                    <div class="bg-[#1E3A8A] h-2 rounded-full" style="width: {{ ($count / array_sum($categories)) * 100 }}%"></div>
                                </div>
                                <span class="text-sm font-medium text-gray-900 dark:text-white">{{ number_format($count) }}</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h2 class="section-title">By Barangay</h2>
                </div>
                <div class="card-body">
                    <div class="space-y-3">
                        @foreach($barangays as $name => $count)
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-700 dark:text-gray-300">{{ $name }}</span>
                            <div class="flex items-center gap-2">
                                <div class="w-24 bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                    <div class="bg-[#10B981] h-2 rounded-full" style="width: {{ ($count / array_sum($barangays)) * 100 }}%"></div>
                                </div>
                                <span class="text-sm font-medium text-gray-900 dark:text-white">{{ number_format($count) }}</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h2 class="section-title">By Status</h2>
                </div>
                <div class="card-body">
                    <div class="space-y-3">
                        @foreach($statuses as $name => $count)
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-700 dark:text-gray-300">{{ $name }}</span>
                            <span class="text-sm font-medium text-gray-900 dark:text-white">{{ number_format($count) }}</span>
                        </div>
                        @endforeach
                    </div>
                    <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                        <div class="flex justify-center gap-4">
                            <span class="badge-success">Active: {{ number_format($statuses['Active']) }}</span>
                            <span class="badge-gray">Inactive: {{ number_format($statuses['Inactive']) }}</span>
                            <span class="badge-warning">Pending: {{ number_format($statuses['For Verification']) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2 class="section-title">Beneficiary Data Table</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="table-header">ID Number</th>
                            <th class="table-header">Name</th>
                            <th class="table-header">Category</th>
                            <th class="table-header">Barangay</th>
                            <th class="table-header">Status</th>
                            <th class="table-header">Registered Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                            <td class="table-cell text-[#1E3A8A]">BEN-2024-0001</td>
                            <td class="table-cell font-medium">Maria Santos</td>
                            <td class="table-cell">4Ps</td>
                            <td class="table-cell">Barangay Central</td>
                            <td class="table-cell"><span class="badge-success">Active</span></td>
                            <td class="table-cell">Jun 15, 2023</td>
                        </tr>
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                            <td class="table-cell text-[#1E3A8A]">BEN-2024-0002</td>
                            <td class="table-cell font-medium">Juan Dela Cruz</td>
                            <td class="table-cell">Social Pension</td>
                            <td class="table-cell">Barangay North</td>
                            <td class="table-cell"><span class="badge-success">Active</span></td>
                            <td class="table-cell">Jul 22, 2023</td>
                        </tr>
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                            <td class="table-cell text-[#1E3A8A]">BEN-2024-0003</td>
                            <td class="table-cell font-medium">Ana Reyes</td>
                            <td class="table-cell">PWD</td>
                            <td class="table-cell">Barangay East</td>
                            <td class="table-cell"><span class="badge-warning">For Verification</span></td>
                            <td class="table-cell">Jan 5, 2024</td>
                        </tr>
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                            <td class="table-cell text-[#1E3A8A]">BEN-2024-0004</td>
                            <td class="table-cell font-medium">Carlos Bautista</td>
                            <td class="table-cell">Solo Parent</td>
                            <td class="table-cell">Barangay West</td>
                            <td class="table-cell"><span class="badge-success">Active</span></td>
                            <td class="table-cell">Sep 10, 2023</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="p-4 bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-lg">
            <div class="flex items-start gap-3">
                <svg class="w-5 h-5 text-yellow-600 dark:text-yellow-400 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
                <div>
                    <p class="text-sm font-medium text-yellow-800 dark:text-yellow-200">Print-Friendly Layout</p>
                    <p class="text-sm text-yellow-700 dark:text-yellow-300 mt-1">This report is optimized for printing. Use the export buttons above or press Ctrl+P to print.</p>
                </div>
            </div>
        </div>
    </div>
@endsection

