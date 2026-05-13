@extends('layouts.admin')
    @section('title', 'Grievance Report')

    
@section('content')@php
        $byType = ['Delayed Processing' => 28, 'Incorrect Amount' => 15, 'Missing Distribution' => 12, 'Rude Staff' => 8, 'Documentation Issue' => 14, 'Program Eligibility' => 7, 'Other' => 5];
        $totalGrievances = array_sum($byType);
        $resolved = 45;
        $dismissed = 12;
        $underInvestigation = 22;
        $pending = 10;
        $avgResolutionDays = 7;
    @endphp

    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="page-title">Grievance Report</h1>
                <p class="text-gray-500 dark:text-gray-400 mt-1">Grievance management statistics</p>
            </div>
            <div class="flex items-center gap-2">
                <button class="btn-secondary">PDF</button>
                <button class="btn-secondary">Excel</button>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="stat-card">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Total Complaints</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ $totalGrievances }}</p>
                </div>
            </div>
            <div class="stat-card">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Resolved</p>
                    <p class="text-2xl font-bold text-green-600 dark:text-green-400 mt-1">{{ $resolved }}</p>
                </div>
            </div>
            <div class="stat-card">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Resolution Rate</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ number_format(($resolved / $totalGrievances) * 100, 0) }}%</p>
                </div>
            </div>
            <div class="stat-card">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Avg Resolution Time</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ $avgResolutionDays }} days</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="card">
                <div class="card-header">
                    <h2 class="section-title">Complaints by Type</h2>
                </div>
                <div class="card-body">
                    <div class="space-y-4">
                        @foreach($byType as $type => $count)
                        @php $pct = ($count / $totalGrievances) * 100; @endphp
                        <div>
                            <div class="flex items-center justify-between text-sm mb-1">
                                <span class="text-gray-700 dark:text-gray-300">{{ $type }}</span>
                                <span class="font-medium text-gray-900 dark:text-white">{{ $count }} ({{ number_format($pct, 1) }}%)</span>
                            </div>
                            <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2.5">
                                <div class="bg-[#1E3A8A] h-2.5 rounded-full" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h2 class="section-title">Status Breakdown</h2>
                </div>
                <div class="card-body">
                    <div class="space-y-4">
                        <div>
                            <div class="flex items-center justify-between text-sm mb-1">
                                <span class="text-green-600 dark:text-green-400 flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-green-500"></span>
                                    Resolved
                                </span>
                                <span class="font-medium text-gray-900 dark:text-white">{{ $resolved }} ({{ number_format(($resolved / $totalGrievances) * 100, 0) }}%)</span>
                            </div>
                            <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2.5">
                                <div class="bg-[#10B981] h-2.5 rounded-full" style="width: {{ ($resolved / $totalGrievances) * 100 }}%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex items-center justify-between text-sm mb-1">
                                <span class="text-yellow-600 dark:text-yellow-400 flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-yellow-500"></span>
                                    Under Investigation
                                </span>
                                <span class="font-medium text-gray-900 dark:text-white">{{ $underInvestigation }} ({{ number_format(($underInvestigation / $totalGrievances) * 100, 0) }}%)</span>
                            </div>
                            <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2.5">
                                <div class="bg-[#F59E0B] h-2.5 rounded-full" style="width: {{ ($underInvestigation / $totalGrievances) * 100 }}%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex items-center justify-between text-sm mb-1">
                                <span class="text-red-600 dark:text-red-400 flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-red-500"></span>
                                    Dismissed
                                </span>
                                <span class="font-medium text-gray-900 dark:text-white">{{ $dismissed }} ({{ number_format(($dismissed / $totalGrievances) * 100, 0) }}%)</span>
                            </div>
                            <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2.5">
                                <div class="bg-[#EF4444] h-2.5 rounded-full" style="width: {{ ($dismissed / $totalGrievances) * 100 }}%"></div>
                            </div>
                        </div>
                        <div>
                            <div class="flex items-center justify-between text-sm mb-1">
                                <span class="text-gray-600 dark:text-gray-400 flex items-center gap-2">
                                    <span class="w-2 h-2 rounded-full bg-gray-400"></span>
                                    Pending
                                </span>
                                <span class="font-medium text-gray-900 dark:text-white">{{ $pending }} ({{ number_format(($pending / $totalGrievances) * 100, 0) }}%)</span>
                            </div>
                            <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2.5">
                                <div class="bg-gray-400 h-2.5 rounded-full" style="width: {{ ($pending / $totalGrievances) * 100 }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

