@extends('layouts.admin')
    @section('title', 'Financial Report')

    
@section('content')@php
        $programs = [
            ['name' => '4Ps', 'budget' => 50000000, 'used' => 37500000, 'remaining' => 12500000],
            ['name' => 'Social Pension', 'budget' => 30000000, 'used' => 28500000, 'remaining' => 1500000],
            ['name' => 'Medical Assistance', 'budget' => 20000000, 'used' => 5000000, 'remaining' => 15000000],
            ['name' => 'Educational Grant', 'budget' => 15000000, 'used' => 14500000, 'remaining' => 500000],
            ['name' => 'Livelihood Assistance', 'budget' => 10000000, 'used' => 3000000, 'remaining' => 7000000],
            ['name' => 'Food Assistance', 'budget' => 8000000, 'used' => 6000000, 'remaining' => 2000000],
        ];
        $totalBudget = collect($programs)->sum('budget');
        $totalUsed = collect($programs)->sum('used');
        $totalRemaining = collect($programs)->sum('remaining');
    @endphp

    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="page-title">Financial Report</h1>
                <p class="text-gray-500 dark:text-gray-400 mt-1">Budget allocation and utilization summary</p>
            </div>
            <div class="flex items-center gap-2">
                <button class="btn-secondary">PDF</button>
                <button class="btn-secondary">Excel</button>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="stat-card">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Total Budget</p>
                    <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">₱{{ number_format($totalBudget / 1000000, 2) }}M</p>
                </div>
            </div>
            <div class="stat-card">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Total Utilized</p>
                    <p class="text-2xl font-bold text-[#1E3A8A] dark:text-blue-400 mt-1">₱{{ number_format($totalUsed / 1000000, 2) }}M</p>
                </div>
            </div>
            <div class="stat-card">
                <div>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Total Remaining</p>
                    <p class="text-2xl font-bold text-[#10B981] dark:text-green-400 mt-1">₱{{ number_format($totalRemaining / 1000000, 2) }}M</p>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2 class="section-title">Overall Budget Utilization Rate</h2>
            </div>
            <div class="card-body">
                @php $overallUtil = ($totalUsed / $totalBudget) * 100; @endphp
                <div class="flex items-center gap-6">
                    <div class="relative w-40 h-40 flex-shrink-0">
                        <svg class="w-40 h-40 transform -rotate-90" viewBox="0 0 200 200">
                            <circle cx="100" cy="100" r="80" fill="none" stroke="#e5e7eb" stroke-width="20" class="dark:stroke-gray-700"/>
                            <circle cx="100" cy="100" r="80" fill="none" stroke="#1E3A8A" stroke-width="20" stroke-linecap="round" stroke-dasharray="{{ $overallUtil / 100 * 502.4 }} 502.4"/>
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                            <span class="text-3xl font-bold text-gray-900 dark:text-white">{{ number_format($overallUtil, 1) }}%</span>
                            <span class="text-sm text-gray-500 dark:text-gray-400">Utilized</span>
                        </div>
                    </div>
                    <div class="flex-1 grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg text-center">
                            <p class="text-sm text-gray-500 dark:text-gray-400">Allocated</p>
                            <p class="text-xl font-bold text-gray-900 dark:text-white">₱{{ number_format($totalBudget / 1000000, 2) }}M</p>
                        </div>
                        <div class="p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg text-center">
                            <p class="text-sm text-[#1E3A8A] dark:text-blue-400">Utilized</p>
                            <p class="text-xl font-bold text-[#1E3A8A] dark:text-blue-400">₱{{ number_format($totalUsed / 1000000, 2) }}M</p>
                        </div>
                        <div class="p-4 bg-green-50 dark:bg-green-900/20 rounded-lg text-center">
                            <p class="text-sm text-[#10B981] dark:text-green-400">Remaining</p>
                            <p class="text-xl font-bold text-[#10B981] dark:text-green-400">₱{{ number_format($totalRemaining / 1000000, 2) }}M</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h2 class="section-title">Budget Breakdown by Program</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="table-header">Program</th>
                            <th class="table-header">Total Budget</th>
                            <th class="table-header">Utilized</th>
                            <th class="table-header">Remaining</th>
                            <th class="table-header">Utilization Rate</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach($programs as $prog)
                        @php
                            $util = ($prog['used'] / $prog['budget']) * 100;
                            $utilColor = $util >= 95 ? 'text-red-600' : ($util >= 75 ? 'text-yellow-600' : 'text-green-600');
                        @endphp
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                            <td class="table-cell font-medium text-gray-900 dark:text-white">{{ $prog['name'] }}</td>
                            <td class="table-cell">₱{{ number_format($prog['budget'] / 1000000, 2) }}M</td>
                            <td class="table-cell">₱{{ number_format($prog['used'] / 1000000, 2) }}M</td>
                            <td class="table-cell">₱{{ number_format($prog['remaining'] / 1000000, 2) }}M</td>
                            <td class="table-cell">
                                <div class="flex items-center gap-2">
                                    <div class="w-16 bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                        <div class="h-2 rounded-full bg-[#1E3A8A]" style="width: {{ $util }}%"></div>
                                    </div>
                                    <span class="text-sm font-medium {{ $utilColor }}">{{ number_format($util, 1) }}%</span>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-gray-50 dark:bg-gray-700 font-semibold">
                        <tr>
                            <td class="px-6 py-4 text-gray-900 dark:text-white">Total</td>
                            <td class="px-6 py-4">₱{{ number_format($totalBudget / 1000000, 2) }}M</td>
                            <td class="px-6 py-4">₱{{ number_format($totalUsed / 1000000, 2) }}M</td>
                            <td class="px-6 py-4">₱{{ number_format($totalRemaining / 1000000, 2) }}M</td>
                            <td class="px-6 py-4">{{ number_format($overallUtil, 1) }}%</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
@endsection

