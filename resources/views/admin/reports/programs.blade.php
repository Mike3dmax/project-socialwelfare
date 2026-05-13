@extends('layouts.admin')
    @section('title', 'Program Performance Report')

    
@section('content')@php
        $programs = [
            ['name' => 'Pantawid Pamilyang Pilipino Program (4Ps)', 'type' => 'Cash Assistance', 'total_budget' => 50000000, 'used' => 37500000, 'beneficiaries' => 4520, 'applications' => 5230, 'avg_days' => 5],
            ['name' => 'Social Pension Program', 'type' => 'Cash Assistance', 'total_budget' => 30000000, 'used' => 28500000, 'beneficiaries' => 3840, 'applications' => 4100, 'avg_days' => 3],
            ['name' => 'Emergency Medical Assistance', 'type' => 'Medical', 'total_budget' => 20000000, 'used' => 5000000, 'beneficiaries' => 890, 'applications' => 1200, 'avg_days' => 2],
            ['name' => 'Educational Assistance Program', 'type' => 'Educational', 'total_budget' => 15000000, 'used' => 14500000, 'beneficiaries' => 1245, 'applications' => 1500, 'avg_days' => 4],
            ['name' => 'Livelihood Assistance Program', 'type' => 'Livelihood', 'total_budget' => 10000000, 'used' => 3000000, 'beneficiaries' => 450, 'applications' => 680, 'avg_days' => 7],
        ];
    @endphp

    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="page-title">Program Performance Report</h1>
                <p class="text-gray-500 dark:text-gray-400 mt-1">Budget utilization and program metrics</p>
            </div>
            <div class="flex items-center gap-2">
                <button class="btn-secondary">PDF</button>
                <button class="btn-secondary">Excel</button>
            </div>
        </div>

        <div class="card">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="table-header">Program</th>
                            <th class="table-header">Type</th>
                            <th class="table-header">Total Budget</th>
                            <th class="table-header">Used</th>
                            <th class="table-header">Utilization</th>
                            <th class="table-header">Beneficiaries</th>
                            <th class="table-header">Applications</th>
                            <th class="table-header">Avg. Processing</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach($programs as $prog)
                        @php
                            $util = ($prog['used'] / $prog['total_budget']) * 100;
                            $utilColor = $util >= 95 ? 'bg-red-500' : ($util >= 75 ? 'bg-yellow-500' : 'bg-[#10B981]');
                        @endphp
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                            <td class="table-cell max-w-xs">
                                <span class="font-medium text-gray-900 dark:text-white">{{ $prog['name'] }}</span>
                            </td>
                            <td class="table-cell"><span class="badge-info">{{ $prog['type'] }}</span></td>
                            <td class="table-cell font-medium">₱{{ number_format($prog['total_budget'] / 1000000, 1) }}M</td>
                            <td class="table-cell">₱{{ number_format($prog['used'] / 1000000, 1) }}M</td>
                            <td class="table-cell">
                                <div class="flex items-center gap-2">
                                    <div class="w-20 bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                        <div class="{{ $utilColor }} h-2 rounded-full" style="width: {{ $util }}%"></div>
                                    </div>
                                    <span class="text-sm font-medium">{{ number_format($util, 1) }}%</span>
                                </div>
                            </td>
                            <td class="table-cell">{{ number_format($prog['beneficiaries']) }}</td>
                            <td class="table-cell">{{ number_format($prog['applications']) }}</td>
                            <td class="table-cell">
                                <span class="badge-gray">{{ $prog['avg_days'] }} days</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="card">
                <div class="card-header">
                    <h2 class="section-title">Average Processing Time</h2>
                </div>
                <div class="card-body">
                    <div class="space-y-3">
                        @foreach($programs as $prog)
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-700 dark:text-gray-300">{{ $prog['name'] }}</span>
                            <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $prog['avg_days'] }} days</span>
                        </div>
                        @endforeach
                    </div>
                    <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                        <div class="flex items-center justify-between">
                            <span class="font-semibold text-gray-900 dark:text-white">Overall Average</span>
                            <span class="font-bold text-[#1E3A8A] dark:text-blue-400">{{ collect($programs)->avg('avg_days') }} days</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="lg:col-span-2 card">
                <div class="card-header">
                    <h2 class="section-title">Beneficiaries Served per Program</h2>
                </div>
                <div class="card-body">
                    <div class="space-y-4">
                        @foreach($programs as $prog)
                        @php
                            $maxBenef = collect($programs)->max('beneficiaries');
                            $barWidth = ($prog['beneficiaries'] / $maxBenef) * 100;
                        @endphp
                        <div>
                            <div class="flex items-center justify-between text-sm mb-1">
                                <span class="text-gray-700 dark:text-gray-300">{{ $prog['name'] }}</span>
                                <span class="font-medium text-gray-900 dark:text-white">{{ number_format($prog['beneficiaries']) }}</span>
                            </div>
                            <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-3">
                                <div class="bg-gradient-to-r from-[#1E3A8A] to-blue-500 h-3 rounded-full" style="width: {{ $barWidth }}%"></div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

