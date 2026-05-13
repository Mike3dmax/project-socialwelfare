@extends('layouts.admin')
    @section('title', 'Program Details')

    
@section('content')@php
        $program = [
            'id' => 1,
            'name' => 'Pantawid Pamilyang Pilipino Program (4Ps)',
            'description' => 'A human development program of the Philippine government that invests in the health and education of poor households, particularly of children aged 0-14 years old.',
            'program_type' => 'Cash Assistance',
            'assistance_type' => 'Cash Grant',
            'max_amount' => 6000,
            'total_budget' => 50000000,
            'budget_used' => 37500000,
            'budget_remaining' => 12500000,
            'start_date' => '2024-01-01',
            'end_date' => '2024-12-31',
            'eligibility_criteria' => 'Poor households identified through Listahanan 3
- Children aged 0-18 years old
- Pregnant women
- Household must meet the poverty threshold',
            'status' => 'active',
            'beneficiaries_count' => 4520,
            'applications_count' => 5230,
            'approved_count' => 4850,
            'pending_count' => 245,
            'rejected_count' => 135,
            'distributions_count' => 15600,
            'total_distributed' => 37500000,
        ];

        $applications = [
            ['id' => 'APP-2024-00124', 'beneficiary' => 'Maria Santos', 'status' => 'pending', 'amount' => 6000, 'date' => '2024-01-15'],
            ['id' => 'APP-2024-00123', 'beneficiary' => 'Juan Dela Cruz', 'status' => 'approved', 'amount' => 6000, 'date' => '2024-01-15'],
            ['id' => 'APP-2024-00122', 'beneficiary' => 'Ana Reyes', 'status' => 'for_review', 'amount' => 6000, 'date' => '2024-01-14'],
            ['id' => 'APP-2024-00121', 'beneficiary' => 'Carlos Bautista', 'status' => 'rejected', 'amount' => 6000, 'date' => '2024-01-14'],
            ['id' => 'APP-2024-00120', 'beneficiary' => 'Elena Cruz', 'status' => 'approved', 'amount' => 6000, 'date' => '2024-01-13'],
        ];
    @endphp

    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.programs.index') }}" class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </a>
                <div>
                    <h1 class="page-title">{{ $program['name'] }}</h1>
                    <p class="text-gray-500 dark:text-gray-400 mt-1">{{ $program['program_type'] }} Program</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                @if($program['status'] === 'active')
                    <span class="badge-success">Active</span>
                @elseif($program['status'] === 'completed')
                    <span class="badge-gray">Completed</span>
                @else
                    <span class="badge-warning">Draft</span>
                @endif
                <a href="{{ route('admin.programs.edit', $program['id']) }}" class="btn-secondary">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Edit Program
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Budget Utilization</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ number_format(($program['budget_used'] / $program['total_budget']) * 100, 1) }}%</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-blue-100 dark:bg-blue-900/50 flex items-center justify-center">
                        <svg class="w-6 h-6 text-[#1E3A8A] dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Enrolled Beneficiaries</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ number_format($program['beneficiaries_count']) }}</p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-green-100 dark:bg-green-900/50 flex items-center justify-center">
                        <svg class="w-6 h-6 text-[#10B981] dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/></svg>
                    </div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Applications</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ number_format($program['applications_count']) }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                            <span class="text-yellow-600 dark:text-yellow-400">{{ number_format($program['pending_count']) }} pending</span>
                        </p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-yellow-100 dark:bg-yellow-900/50 flex items-center justify-center">
                        <svg class="w-6 h-6 text-[#F59E0B] dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Total Distributed</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">₱{{ number_format($program['total_distributed'] / 1000000, 1) }}M</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                            {{ number_format($program['distributions_count']) }} transactions
                        </p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-cyan-100 dark:bg-cyan-900/50 flex items-center justify-center">
                        <svg class="w-6 h-6 text-cyan-600 dark:text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 card">
                <div class="card-header">
                    <h2 class="section-title">Program Details</h2>
                </div>
                <div class="card-body">
                    <div class="space-y-6">
                        <div>
                            <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">Description</h3>
                            <p class="text-gray-900 dark:text-white whitespace-pre-line">{{ $program['description'] }}</p>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">Program Type</h3>
                                <span class="badge-info">{{ $program['program_type'] }}</span>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">Assistance Type</h3>
                                <span class="badge-gray">{{ $program['assistance_type'] }}</span>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">Maximum Amount per Beneficiary</h3>
                                <p class="font-semibold text-gray-900 dark:text-white">₱{{ number_format($program['max_amount'], 2) }}</p>
                            </div>
                            <div>
                                <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">Duration</h3>
                                <p class="text-gray-900 dark:text-white">{{ \Carbon\Carbon::parse($program['start_date'])->format('F j, Y') }} - {{ \Carbon\Carbon::parse($program['end_date'])->format('F j, Y') }}</p>
                            </div>
                        </div>
                        <div>
                            <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">Eligibility Criteria</h3>
                            <div class="bg-gray-50 dark:bg-gray-700/50 rounded-lg p-4">
                                <p class="text-gray-900 dark:text-white whitespace-pre-line text-sm">{{ $program['eligibility_criteria'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2 class="section-title">Budget Allocation</h2>
                </div>
                <div class="card-body">
                    <div class="space-y-4">
                        <div>
                            <div class="flex items-center justify-between text-sm mb-2">
                                <span class="text-gray-500 dark:text-gray-400">Budget Utilization</span>
                                <span class="font-semibold">{{ number_format(($program['budget_used'] / $program['total_budget']) * 100, 1) }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-3">
                                <div class="h-3 rounded-full {{ ($program['budget_used'] / $program['total_budget']) >= 0.95 ? 'bg-red-500' : (($program['budget_used'] / $program['total_budget']) >= 0.75 ? 'bg-yellow-500' : 'bg-[#10B981]') }}" style="width: {{ ($program['budget_used'] / $program['total_budget']) * 100 }}%"></div>
                            </div>
                        </div>
                        <div class="space-y-3">
                            <div class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg">
                                <span class="text-sm text-gray-500 dark:text-gray-400">Total Budget</span>
                                <span class="font-semibold text-gray-900 dark:text-white">₱{{ number_format($program['total_budget'], 2) }}</span>
                            </div>
                            <div class="flex items-center justify-between p-3 bg-blue-50 dark:bg-blue-900/20 rounded-lg">
                                <span class="text-sm text-[#1E3A8A] dark:text-blue-400">Distributed</span>
                                <span class="font-semibold text-[#1E3A8A] dark:text-blue-400">₱{{ number_format($program['budget_used'], 2) }}</span>
                            </div>
                            <div class="flex items-center justify-between p-3 bg-green-50 dark:bg-green-900/20 rounded-lg">
                                <span class="text-sm text-[#10B981] dark:text-green-400">Remaining</span>
                                <span class="font-semibold text-[#10B981] dark:text-green-400">₱{{ number_format($program['budget_remaining'], 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header flex items-center justify-between">
                <h2 class="section-title">Recent Applications</h2>
                <a href="{{ route('admin.applications.index') }}" class="text-sm text-[#1E3A8A] dark:text-blue-400 hover:underline">View all applications</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="table-header">Application #</th>
                            <th class="table-header">Beneficiary</th>
                            <th class="table-header">Amount</th>
                            <th class="table-header">Date Submitted</th>
                            <th class="table-header">Status</th>
                            <th class="table-header text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach($applications as $app)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                            <td class="table-cell font-medium text-[#1E3A8A] dark:text-blue-400">{{ $app['id'] }}</td>
                            <td class="table-cell">{{ $app['beneficiary'] }}</td>
                            <td class="table-cell">₱{{ number_format($app['amount'], 2) }}</td>
                            <td class="table-cell text-gray-500 dark:text-gray-400">{{ \Carbon\Carbon::parse($app['date'])->format('M d, Y') }}</td>
                            <td class="table-cell">
                                @if($app['status'] === 'approved')
                                    <span class="badge-success">Approved</span>
                                @elseif($app['status'] === 'pending')
                                    <span class="badge-warning">Pending</span>
                                @elseif($app['status'] === 'for_review')
                                    <span class="badge-info">For Review</span>
                                @else
                                    <span class="badge-danger">Rejected</span>
                                @endif
                            </td>
                            <td class="table-cell text-right">
                                <a href="{{ route('admin.applications.show', 1) }}" class="text-[#1E3A8A] hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 text-sm font-medium">View</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

