@extends('layouts.admin')
    @section('title', 'Distribution Report')

    
@section('content')@php
        $totalAmount = 8475000;
        $methodBreakdown = ['Cash' => 3200000, 'Bank Transfer' => 2850000, 'E-wallet' => 1425000, 'In-kind' => 1000000];
        $programBreakdown = ['4Ps' => 2800000, 'Social Pension' => 2100000, 'Medical Assistance' => 1500000, 'Educational Grant' => 1200000, 'Livelihood Assistance' => 875000];
    @endphp

    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="page-title">Distribution Report</h1>
                <p class="text-gray-500 dark:text-gray-400 mt-1">Distribution summary and statistics</p>
            </div>
            <div class="flex items-center gap-2">
                <button class="btn-secondary">PDF</button>
                <button class="btn-secondary">Excel</button>
                <button class="btn-secondary">CSV</button>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Program</label>
                        <select class="input-field">
                            <option>All Programs</option>
                            @foreach(array_keys($programBreakdown) as $prog)
                            <option>{{ $prog }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Method</label>
                        <select class="input-field">
                            <option>All Methods</option>
                            @foreach(array_keys($methodBreakdown) as $method)
                            <option>{{ $method }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Date From</label>
                        <input type="date" class="input-field">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Date To</label>
                        <input type="date" class="input-field">
                    </div>
                </div>
                <div class="mt-4 flex justify-end">
                    <button class="btn-primary">Generate Report</button>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="stat-card">
                <p class="text-sm text-gray-500 dark:text-gray-400">Total Distributed</p>
                <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">₱{{ number_format($totalAmount, 0) }}</p>
            </div>
            <div class="stat-card">
                <p class="text-sm text-gray-500 dark:text-gray-400">Total Transactions</p>
                <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">1,245</p>
            </div>
            <div class="stat-card">
                <p class="text-sm text-gray-500 dark:text-gray-400">Average per Transaction</p>
                <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">₱{{ number_format($totalAmount / 1245, 0) }}</p>
            </div>
            <div class="stat-card">
                <p class="text-sm text-gray-500 dark:text-gray-400">Unique Beneficiaries</p>
                <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">987</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="card">
                <div class="card-header">
                    <h2 class="section-title">By Distribution Method</h2>
                </div>
                <div class="card-body">
                    <div class="space-y-4">
                        @foreach($methodBreakdown as $method => $amount)
                        @php $pct = ($amount / $totalAmount) * 100; @endphp
                        <div>
                            <div class="flex items-center justify-between text-sm mb-1">
                                <span class="text-gray-700 dark:text-gray-300">{{ $method }}</span>
                                <span class="font-medium text-gray-900 dark:text-white">₱{{ number_format($amount / 1000000, 1) }}M ({{ number_format($pct, 1) }}%)</span>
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
                    <h2 class="section-title">By Program</h2>
                </div>
                <div class="card-body">
                    <div class="space-y-4">
                        @foreach($programBreakdown as $program => $amount)
                        @php $pct = ($amount / array_sum($programBreakdown)) * 100; @endphp
                        <div>
                            <div class="flex items-center justify-between text-sm mb-1">
                                <span class="text-gray-700 dark:text-gray-300">{{ $program }}</span>
                                <span class="font-medium text-gray-900 dark:text-white">₱{{ number_format($amount / 1000000, 1) }}M ({{ number_format($pct, 1) }}%)</span>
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
    </div>
@endsection

