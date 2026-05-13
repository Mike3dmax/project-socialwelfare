@extends('layouts.admin')
    @section('title', 'Case Management Report')

    
@section('content')@php
        $openCases = 124;
        $closedCases = 63;
        $byType = ['Medical Assistance' => 45, 'Educational Assistance' => 32, 'Livelihood Support' => 28, 'Food Assistance' => 22, 'Psychosocial Support' => 18, 'Housing Assistance' => 12, 'Other' => 30];
        $byRiskLevel = ['Critical' => 23, 'High' => 41, 'Medium' => 68, 'Low' => 55];
        $avgResolution = 18;
    @endphp

    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="page-title">Case Management Report</h1>
                <p class="text-gray-500 dark:text-gray-400 mt-1">Case management performance and statistics</p>
            </div>
            <div class="flex items-center gap-2">
                <button class="btn-secondary">PDF</button>
                <button class="btn-secondary">Excel</button>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="stat-card">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Total Cases</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ number_format($openCases + $closedCases) }}</p>
                </div>
            </div>
            <div class="stat-card">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Open Cases</p>
                    <p class="text-2xl font-bold text-yellow-600 dark:text-yellow-400 mt-1">{{ number_format($openCases) }}</p>
                </div>
            </div>
            <div class="stat-card">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Closed Cases</p>
                    <p class="text-2xl font-bold text-green-600 dark:text-green-400 mt-1">{{ number_format($closedCases) }}</p>
                </div>
            </div>
            <div class="stat-card">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Avg Resolution</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ $avgResolution }} days</p>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2 class="section-title">Open vs Closed Cases</h2>
            </div>
            <div class="card-body">
                <div class="flex items-center justify-center gap-12 py-6">
                    <div class="text-center">
                        <div class="w-28 h-28 rounded-full bg-yellow-100 dark:bg-yellow-900/30 flex items-center justify-center mx-auto mb-3">
                            <div>
                                <p class="text-3xl font-bold text-yellow-600 dark:text-yellow-400">{{ number_format($openCases) }}</p>
                            </div>
                        </div>
                        <p class="font-semibold text-gray-900 dark:text-white">Open Cases</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ number_format(($openCases / ($openCases + $closedCases)) * 100, 0) }}% of total</p>
                    </div>
                    <div class="text-center">
                        <div class="w-28 h-28 rounded-full bg-green-100 dark:bg-green-900/30 flex items-center justify-center mx-auto mb-3">
                            <div>
                                <p class="text-3xl font-bold text-green-600 dark:text-green-400">{{ number_format($closedCases) }}</p>
                            </div>
                        </div>
                        <p class="font-semibold text-gray-900 dark:text-white">Closed Cases</p>
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ number_format(($closedCases / ($openCases + $closedCases)) * 100, 0) }}% of total</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="card">
                <div class="card-header">
                    <h2 class="section-title">Cases by Type</h2>
                </div>
                <div class="card-body">
                    <div class="space-y-4">
                        @foreach($byType as $type => $count)
                        @php $pct = ($count / array_sum($byType)) * 100; @endphp
                        <div>
                            <div class="flex items-center justify-between text-sm mb-1">
                                <span class="text-gray-700 dark:text-gray-300">{{ $type }}</span>
                                <span class="font-medium text-gray-900 dark:text-white">{{ number_format($count) }} ({{ number_format($pct, 1) }}%)</span>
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
                    <h2 class="section-title">Cases by Risk Level</h2>
                </div>
                <div class="card-body">
                    <div class="space-y-4">
                        @foreach($byRiskLevel as $level => $count)
                        @php
                            $pct = ($count / array_sum($byRiskLevel)) * 100;
                            $barColor = match($level) {
                                'Critical' => 'bg-red-500',
                                'High' => 'bg-orange-500',
                                'Medium' => 'bg-yellow-500',
                                'Low' => 'bg-green-500',
                                default => 'bg-gray-500'
                            };
                            $badgeClass = match($level) {
                                'Critical' => 'badge-danger',
                                'High' => 'badge-danger',
                                'Medium' => 'badge-warning',
                                'Low' => 'badge-success',
                                default => 'badge-gray'
                            };
                        @endphp
                        <div>
                            <div class="flex items-center justify-between text-sm mb-1">
                                <span class="{{ $badgeClass }}">{{ $level }}</span>
                                <span class="font-medium text-gray-900 dark:text-white">{{ number_format($count) }} ({{ number_format($pct, 1) }}%)</span>
                            </div>
                            <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2.5">
                                <div class="{{ $barColor }} h-2.5 rounded-full" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

