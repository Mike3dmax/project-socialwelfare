@extends('layouts.admin')
    @section('title', 'Programs')

    
@section('content')@php
        $programs = [
            ['id' => 1, 'name' => 'Pantawid Pamilyang Pilipino Program (4Ps)', 'type' => 'Cash Assistance', 'budget_total' => 50000000, 'budget_used' => 37500000, 'status' => 'active', 'start_date' => '2024-01-01', 'end_date' => '2024-12-31', 'beneficiaries_count' => 4520],
            ['id' => 2, 'name' => 'Social Pension Program for Indigent Senior Citizens', 'type' => 'Cash Assistance', 'budget_total' => 30000000, 'budget_used' => 28500000, 'status' => 'active', 'start_date' => '2024-01-01', 'end_date' => '2024-12-31', 'beneficiaries_count' => 3840],
            ['id' => 3, 'name' => 'Emergency Medical Assistance', 'type' => 'Medical', 'budget_total' => 20000000, 'budget_used' => 5000000, 'status' => 'active', 'start_date' => '2024-01-01', 'end_date' => '2024-12-31', 'beneficiaries_count' => 890],
            ['id' => 4, 'name' => 'Educational Assistance Program', 'type' => 'Educational', 'budget_total' => 15000000, 'budget_used' => 14500000, 'status' => 'active', 'start_date' => '2024-06-01', 'end_date' => '2024-10-31', 'beneficiaries_count' => 1245],
            ['id' => 5, 'name' => 'Livelihood Assistance Program', 'type' => 'Livelihood', 'budget_total' => 10000000, 'budget_used' => 3000000, 'status' => 'active', 'start_date' => '2024-01-01', 'end_date' => '2024-12-31', 'beneficiaries_count' => 450],
            ['id' => 6, 'name' => 'COVID-19 Relief Program', 'type' => 'Emergency', 'budget_total' => 25000000, 'budget_used' => 25000000, 'status' => 'completed', 'start_date' => '2023-01-01', 'end_date' => '2023-12-31', 'beneficiaries_count' => 15230],
        ];
    @endphp

    <div x-data="{ viewMode: 'grid', search: '', type: '', status: '' }" class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="page-title">Programs</h1>
                <p class="text-gray-500 dark:text-gray-400 mt-1">Manage social welfare programs and budgets</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.programs.create') }}" class="btn-primary">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Create Program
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
                            <input x-model="search" type="text" placeholder="Search programs..." class="input-field pl-10">
                        </div>
                    </div>
                    <div class="w-full lg:w-48">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Program Type</label>
                        <select x-model="type" class="input-field">
                            <option value="">All Types</option>
                            <option>Cash Assistance</option>
                            <option>Medical</option>
                            <option>Educational</option>
                            <option>Livelihood</option>
                            <option>Emergency</option>
                        </select>
                    </div>
                    <div class="w-full lg:w-48">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Status</label>
                        <select x-model="status" class="input-field">
                            <option value="">All Status</option>
                            <option>Active</option>
                            <option>Completed</option>
                            <option>Draft</option>
                            <option>Suspended</option>
                        </select>
                    </div>
                    <div class="flex items-end">
                        <div class="flex rounded-lg border border-gray-300 dark:border-gray-600 overflow-hidden">
                            <button @click="viewMode = 'grid'" :class="viewMode === 'grid' ? 'bg-[#1E3A8A] text-white' : 'bg-white dark:bg-gray-700 text-gray-600 dark:text-gray-400'" class="p-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                            </button>
                            <button @click="viewMode = 'table'" :class="viewMode === 'table' ? 'bg-[#1E3A8A] text-white' : 'bg-white dark:bg-gray-700 text-gray-600 dark:text-gray-400'" class="p-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <template x-if="viewMode === 'grid'">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($programs as $program)
                @php
                    $budget_percent = ($program['budget_used'] / $program['budget_total']) * 100;
                    $budget_bar_color = $budget_percent >= 95 ? 'bg-red-500' : ($budget_percent >= 75 ? 'bg-yellow-500' : 'bg-[#10B981]');
                @endphp
                <div class="card hover:shadow-md transition-shadow">
                    <div class="card-body">
                        <div class="flex items-start justify-between mb-4">
                            <div class="flex-1 pr-2">
                                <h3 class="font-semibold text-gray-900 dark:text-white line-clamp-2">{{ $program['name'] }}</h3>
                                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ $program['type'] }}</p>
                            </div>
                            @if($program['status'] === 'active')
                                <span class="badge-success">Active</span>
                            @elseif($program['status'] === 'completed')
                                <span class="badge-gray">Completed</span>
                            @elseif($program['status'] === 'suspended')
                                <span class="badge-danger">Suspended</span>
                            @else
                                <span class="badge-warning">Draft</span>
                            @endif
                        </div>

                        <div class="mb-4">
                            <div class="flex items-center justify-between text-sm mb-2">
                                <span class="text-gray-500 dark:text-gray-400">Budget Utilization</span>
                                <span class="font-medium">{{ number_format($budget_percent, 1) }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2.5">
                                <div class="{{ $budget_bar_color }} h-2.5 rounded-full transition-all" style="width: {{ $budget_percent }}%"></div>
                            </div>
                            <div class="flex items-center justify-between text-xs mt-2">
                                <span class="text-gray-500 dark:text-gray-400">
                                    Used: <span class="font-medium text-gray-900 dark:text-white">₱{{ number_format($program['budget_used'] / 1000000, 1) }}M</span>
                                </span>
                                <span class="text-gray-500 dark:text-gray-400">
                                    Total: <span class="font-medium text-gray-900 dark:text-white">₱{{ number_format($program['budget_total'] / 1000000, 1) }}M</span>
                                </span>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-4 text-sm mb-4">
                            <div>
                                <span class="text-gray-500 dark:text-gray-400 block">Beneficiaries</span>
                                <span class="font-semibold text-gray-900 dark:text-white">{{ number_format($program['beneficiaries_count']) }}</span>
                            </div>
                            <div>
                                <span class="text-gray-500 dark:text-gray-400 block">Duration</span>
                                <span class="font-semibold text-gray-900 dark:text-white">{{ \Carbon\Carbon::parse($program['start_date'])->format('M Y') }} - {{ \Carbon\Carbon::parse($program['end_date'])->format('M Y') }}</span>
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-2 pt-4 border-t border-gray-200 dark:border-gray-700">
                            <a href="{{ route('admin.programs.show', $program['id']) }}" class="text-[#1E3A8A] hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 text-sm font-medium">View</a>
                            <a href="{{ route('admin.programs.edit', $program['id']) }}" class="text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-300 text-sm">Edit</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </template>

        <template x-if="viewMode === 'table'">
            <div class="card">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th class="table-header">Program</th>
                                <th class="table-header">Type</th>
                                <th class="table-header">Budget</th>
                                <th class="table-header">Utilization</th>
                                <th class="table-header">Beneficiaries</th>
                                <th class="table-header">Status</th>
                                <th class="table-header">Duration</th>
                                <th class="table-header text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach($programs as $program)
                            @php
                                $budget_percent = ($program['budget_used'] / $program['budget_total']) * 100;
                            @endphp
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                <td class="table-cell">
                                    <div class="font-medium text-gray-900 dark:text-white max-w-xs truncate">{{ $program['name'] }}</div>
                                </td>
                                <td class="table-cell">
                                    <span class="badge-info">{{ $program['type'] }}</span>
                                </td>
                                <td class="table-cell">
                                    <div class="font-medium">₱{{ number_format($program['budget_total'] / 1000000, 1) }}M</div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">₱{{ number_format($program['budget_used'] / 1000000, 1) }}M used</div>
                                </td>
                                <td class="table-cell">
                                    <div class="flex items-center gap-2">
                                        <div class="w-24 bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                                            <div class="h-2 rounded-full {{ $budget_percent >= 95 ? 'bg-red-500' : ($budget_percent >= 75 ? 'bg-yellow-500' : 'bg-[#10B981]') }}" style="width: {{ $budget_percent }}%"></div>
                                        </div>
                                        <span class="text-sm font-medium">{{ number_format($budget_percent, 1) }}%</span>
                                    </div>
                                </td>
                                <td class="table-cell">{{ number_format($program['beneficiaries_count']) }}</td>
                                <td class="table-cell">
                                    @if($program['status'] === 'active')
                                        <span class="badge-success">Active</span>
                                    @elseif($program['status'] === 'completed')
                                        <span class="badge-gray">Completed</span>
                                    @elseif($program['status'] === 'suspended')
                                        <span class="badge-danger">Suspended</span>
                                    @else
                                        <span class="badge-warning">Draft</span>
                                    @endif
                                </td>
                                <td class="table-cell text-sm text-gray-500 dark:text-gray-400">
                                    {{ \Carbon\Carbon::parse($program['start_date'])->format('M d, Y') }} - {{ \Carbon\Carbon::parse($program['end_date'])->format('M d, Y') }}
                                </td>
                                <td class="table-cell">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.programs.show', $program['id']) }}" class="text-[#1E3A8A] hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 text-sm font-medium">View</a>
                                        <a href="{{ route('admin.programs.edit', $program['id']) }}" class="text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-300 text-sm">Edit</a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700 flex items-center justify-between">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Showing 1 to 6 of 14 programs</p>
                    <div class="flex items-center gap-2">
                        <button class="px-3 py-1 rounded border border-gray-300 dark:border-gray-600 text-sm disabled:opacity-50" disabled>Previous</button>
                        <button class="px-3 py-1 rounded bg-[#1E3A8A] text-white text-sm">1</button>
                        <button class="px-3 py-1 rounded border border-gray-300 dark:border-gray-600 text-sm hover:bg-gray-100 dark:hover:bg-gray-700">2</button>
                        <button class="px-3 py-1 rounded border border-gray-300 dark:border-gray-600 text-sm hover:bg-gray-100 dark:hover:bg-gray-700">3</button>
                        <button class="px-3 py-1 rounded border border-gray-300 dark:border-gray-600 text-sm hover:bg-gray-100 dark:hover:bg-gray-700">Next</button>
                    </div>
                </div>
            </div>
        </template>
    </div>
@endsection

