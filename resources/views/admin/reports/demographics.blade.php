@extends('layouts.admin')
    @section('title', 'Demographic Report')

    
@section('content')@php
        $categoryBreakdown = ['4Ps' => 4520, 'Social Pension' => 3840, 'PWD' => 2150, 'Solo Parent' => 1245, 'Senior Citizen' => 792, 'Indigent Family' => 3120];
        $ageGroups = ['0-17' => 1230, '18-30' => 2890, '31-45' => 3560, '46-60' => 2950, '61+' => 1917];
        $genderDist = ['Male' => 5780, 'Female' => 6420, 'LGBTQ+' => 347];
        $barangayDist = ['Barangay Central' => 2450, 'Barangay North' => 1890, 'Barangay East' => 1560, 'Barangay West' => 1320, 'Barangay South' => 1140, 'Barangay New' => 980, 'Others' => 3207];
    @endphp

    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="page-title">Demographic Report</h1>
                <p class="text-gray-500 dark:text-gray-400 mt-1">Beneficiary demographic analysis</p>
            </div>
            <div class="flex items-center gap-2">
                <button class="btn-secondary">PDF</button>
                <button class="btn-secondary">Excel</button>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="stat-card">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Total Beneficiaries</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ number_format(array_sum($categoryBreakdown)) }}</p>
                </div>
            </div>
            <div class="stat-card">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Age Groups</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ count($ageGroups) }}</p>
                </div>
            </div>
            <div class="stat-card">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Gender Ratio</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">
                        {{ number_format(($genderDist['Female'] / array_sum($genderDist)) * 100, 0) }}% F
                    </p>
                </div>
            </div>
            <div class="stat-card">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Barangays</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ count($barangayDist) }}</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="card">
                <div class="card-header">
                    <h2 class="section-title">Category Breakdown</h2>
                </div>
                <div class="card-body">
                    <div class="space-y-4">
                        @foreach($categoryBreakdown as $cat => $count)
                        @php $pct = ($count / array_sum($categoryBreakdown)) * 100; @endphp
                        <div>
                            <div class="flex items-center justify-between text-sm mb-1">
                                <span class="text-gray-700 dark:text-gray-300">{{ $cat }}</span>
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
                    <h2 class="section-title">Age Group Distribution</h2>
                </div>
                <div class="card-body">
                    <div class="space-y-4">
                        @foreach($ageGroups as $group => $count)
                        @php $pct = ($count / array_sum($ageGroups)) * 100; @endphp
                        <div>
                            <div class="flex items-center justify-between text-sm mb-1">
                                <span class="text-gray-700 dark:text-gray-300">{{ $group }} years</span>
                                <span class="font-medium text-gray-900 dark:text-white">{{ number_format($count) }} ({{ number_format($pct, 1) }}%)</span>
                            </div>
                            <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2.5">
                                <div class="bg-[#10B981] h-2.5 rounded-full" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="card">
                <div class="card-header">
                    <h2 class="section-title">Gender Distribution</h2>
                </div>
                <div class="card-body">
                    <div class="flex items-center justify-center gap-8 py-4">
                        @foreach($genderDist as $gender => $count)
                        @php $pct = ($count / array_sum($genderDist)) * 100; @endphp
                        <div class="text-center">
                            <div class="w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-2
                                {{ $gender === 'Male' ? 'bg-blue-100 dark:bg-blue-900/30 text-[#1E3A8A]' : '' }}
                                {{ $gender === 'Female' ? 'bg-pink-100 dark:bg-pink-900/30 text-pink-600' : '' }}
                                {{ $gender === 'LGBTQ+' ? 'bg-purple-100 dark:bg-purple-900/30 text-purple-600' : '' }}">
                                <span class="text-2xl font-bold">{{ number_format($pct, 0) }}%</span>
                            </div>
                            <p class="font-semibold text-gray-900 dark:text-white">{{ $gender }}</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ number_format($count) }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h2 class="section-title">Barangay Distribution</h2>
                </div>
                <div class="card-body">
                    <div class="space-y-3">
                        @foreach($barangayDist as $brgy => $count)
                        @php $pct = ($count / array_sum($barangayDist)) * 100; @endphp
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-gray-700 dark:text-gray-300">{{ $brgy }}</span>
                            <div class="flex items-center gap-2">
                                <div class="w-20 bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                    <div class="bg-[#F59E0B] h-2 rounded-full" style="width: {{ $pct }}%"></div>
                                </div>
                                <span class="text-sm font-medium text-gray-900 dark:text-white min-w-[60px] text-right">{{ number_format($count) }}</span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

