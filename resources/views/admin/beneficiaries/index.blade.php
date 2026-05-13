@extends('layouts.admin')
    @section('title', 'Beneficiaries')

    
@section('content')<div x-data="{ 
        search: '', 
        barangay: '', 
        category: '', 
        status: '', 
        viewMode: 'table',
        isLoading: false
    }" class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="page-title">Beneficiaries</h1>
                <p class="text-gray-500 dark:text-gray-400 mt-1">Manage all registered beneficiaries in the system</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.beneficiaries.create') }}" class="btn-primary">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Add New Beneficiary
                </a>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                    <div class="lg:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Search</label>
                        <div class="relative">
                            <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            <input x-model="search" type="text" placeholder="Search by name, ID, or contact..." class="input-field pl-10">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Barangay</label>
                        <select x-model="barangay" class="input-field">
                            <option value="">All Barangays</option>
                            <option>Barangay Central</option>
                            <option>Barangay North</option>
                            <option>Barangay East</option>
                            <option>Barangay West</option>
                            <option>Barangay South</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Category</label>
                        <select x-model="category" class="input-field">
                            <option value="">All Categories</option>
                            <option>4Ps</option>
                            <option>Social Pension</option>
                            <option>PWD</option>
                            <option>Solo Parent</option>
                            <option>Senior Citizen</option>
                        </select>
                    </div>
                    <div class="flex items-end gap-2">
                        <select x-model="status" class="input-field flex-1">
                            <option value="">All Status</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                            <option value="for_verification">For Verification</option>
                        </select>
                        <div class="flex rounded-lg border border-gray-300 dark:border-gray-600 overflow-hidden">
                            <button @click="viewMode = 'table'" :class="viewMode === 'table' ? 'bg-[#1E3A8A] text-white' : 'bg-white dark:bg-gray-700 text-gray-600 dark:text-gray-400'" class="p-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                            </button>
                            <button @click="viewMode = 'grid'" :class="viewMode === 'grid' ? 'bg-[#1E3A8A] text-white' : 'bg-white dark:bg-gray-700 text-gray-600 dark:text-gray-400'" class="p-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <template x-if="viewMode === 'table'">
            <div class="card">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th class="table-header">Beneficiary</th>
                                <th class="table-header">Category</th>
                                <th class="table-header">Barangay</th>
                                <th class="table-header">Status</th>
                                <th class="table-header">Contact</th>
                                <th class="table-header">Registered Date</th>
                                <th class="table-header text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @php
                                $beneficiaries = [
                                    ['id' => 1, 'name' => 'Maria Santos', 'id_number' => 'BEN-2024-0001', 'photo' => null, 'category' => '4Ps', 'barangay' => 'Barangay Central', 'status' => 'active', 'contact' => '0917-123-4567', 'registered_date' => '2023-06-15'],
                                    ['id' => 2, 'name' => 'Juan Dela Cruz', 'id_number' => 'BEN-2024-0002', 'photo' => null, 'category' => 'Social Pension', 'barangay' => 'Barangay North', 'status' => 'active', 'contact' => '0918-234-5678', 'registered_date' => '2023-07-22'],
                                    ['id' => 3, 'name' => 'Ana Reyes', 'id_number' => 'BEN-2024-0003', 'photo' => null, 'category' => 'PWD', 'barangay' => 'Barangay East', 'status' => 'for_verification', 'contact' => '0919-345-6789', 'registered_date' => '2024-01-05'],
                                    ['id' => 4, 'name' => 'Carlos Bautista', 'id_number' => 'BEN-2024-0004', 'photo' => null, 'category' => 'Solo Parent', 'barangay' => 'Barangay West', 'status' => 'active', 'contact' => '0920-456-7890', 'registered_date' => '2023-09-10'],
                                    ['id' => 5, 'name' => 'Elena Cruz', 'id_number' => 'BEN-2024-0005', 'photo' => null, 'category' => 'Senior Citizen', 'barangay' => 'Barangay South', 'status' => 'inactive', 'contact' => '0921-567-8901', 'registered_date' => '2022-11-30'],
                                    ['id' => 6, 'name' => 'Roberto Martinez', 'id_number' => 'BEN-2024-0006', 'photo' => null, 'category' => '4Ps', 'barangay' => 'Barangay Central', 'status' => 'active', 'contact' => '0922-678-9012', 'registered_date' => '2024-01-12'],
                                ];
                            @endphp
                            @foreach($beneficiaries ?? [] as $beneficiary)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                <td class="table-cell">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 rounded-full bg-[#1E3A8A] flex items-center justify-center text-white font-medium">
                                            {{ strtoupper(substr($beneficiary['name'], 0, 1)) }}
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-900 dark:text-white">{{ $beneficiary['name'] }}</p>
                                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ $beneficiary['id_number'] }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="table-cell">
                                    <span class="badge-info">{{ $beneficiary['category'] }}</span>
                                </td>
                                <td class="table-cell">{{ $beneficiary['barangay'] }}</td>
                                <td class="table-cell">
                                    @if($beneficiary['status'] === 'active')
                                        <span class="badge-success">Active</span>
                                    @elseif($beneficiary['status'] === 'inactive')
                                        <span class="badge-gray">Inactive</span>
                                    @else
                                        <span class="badge-warning">For Verification</span>
                                    @endif
                                </td>
                                <td class="table-cell text-gray-500 dark:text-gray-400">{{ $beneficiary['contact'] }}</td>
                                <td class="table-cell text-gray-500 dark:text-gray-400">{{ \Carbon\Carbon::parse($beneficiary['registered_date'])->format('M d, Y') }}</td>
                                <td class="table-cell">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.beneficiaries.show', $beneficiary['id']) }}" class="text-[#1E3A8A] hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 text-sm font-medium">View</a>
                                        <a href="{{ route('admin.beneficiaries.edit', $beneficiary['id']) }}" class="text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-300 text-sm">Edit</a>
                                        <button class="text-red-600 hover:text-red-700 dark:text-red-400 dark:hover:text-red-300 text-sm">Deactivate</button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700 flex items-center justify-between">
                    <p class="text-sm text-gray-500 dark:text-gray-400">Showing 1 to 6 of 12,547 results</p>
                    <div class="flex items-center gap-2">
                        <button class="px-3 py-1 rounded border border-gray-300 dark:border-gray-600 text-sm disabled:opacity-50" disabled>Previous</button>
                        <button class="px-3 py-1 rounded bg-[#1E3A8A] text-white text-sm">1</button>
                        <button class="px-3 py-1 rounded border border-gray-300 dark:border-gray-600 text-sm hover:bg-gray-100 dark:hover:bg-gray-700">2</button>
                        <button class="px-3 py-1 rounded border border-gray-300 dark:border-gray-600 text-sm hover:bg-gray-100 dark:hover:bg-gray-700">3</button>
                        <span class="text-gray-400">...</span>
                        <button class="px-3 py-1 rounded border border-gray-300 dark:border-gray-600 text-sm hover:bg-gray-100 dark:hover:bg-gray-700">2092</button>
                        <button class="px-3 py-1 rounded border border-gray-300 dark:border-gray-600 text-sm hover:bg-gray-100 dark:hover:bg-gray-700">Next</button>
                    </div>
                </div>
            </div>
        </template>

        <template x-if="viewMode === 'grid'">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($beneficiaries ?? [] as $beneficiary)
                <div class="card hover:shadow-md transition-shadow">
                    <div class="card-body">
                        <div class="flex items-start justify-between mb-4">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-full bg-[#1E3A8A] flex items-center justify-center text-white font-medium text-lg">
                                    {{ strtoupper(substr($beneficiary['name'], 0, 1)) }}
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-900 dark:text-white">{{ $beneficiary['name'] }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ $beneficiary['id_number'] }}</p>
                                </div>
                            </div>
                            @if($beneficiary['status'] === 'active')
                                <span class="badge-success">Active</span>
                            @elseif($beneficiary['status'] === 'inactive')
                                <span class="badge-gray">Inactive</span>
                            @else
                                <span class="badge-warning">For Verification</span>
                            @endif
                        </div>
                        <div class="space-y-2 text-sm">
                            <div class="flex items-center justify-between">
                                <span class="text-gray-500 dark:text-gray-400">Category</span>
                                <span class="badge-info">{{ $beneficiary['category'] }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-gray-500 dark:text-gray-400">Barangay</span>
                                <span class="text-gray-900 dark:text-white">{{ $beneficiary['barangay'] }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-gray-500 dark:text-gray-400">Contact</span>
                                <span class="text-gray-900 dark:text-white">{{ $beneficiary['contact'] }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-gray-500 dark:text-gray-400">Registered</span>
                                <span class="text-gray-900 dark:text-white">{{ \Carbon\Carbon::parse($beneficiary['registered_date'])->format('M d, Y') }}</span>
                            </div>
                        </div>
                        <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700 flex items-center justify-end gap-2">
                            <a href="{{ route('admin.beneficiaries.show', $beneficiary['id']) }}" class="btn-primary text-xs px-3 py-1.5">View</a>
                            <a href="{{ route('admin.beneficiaries.edit', $beneficiary['id']) }}" class="btn-secondary text-xs px-3 py-1.5">Edit</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </template>
    </div>
@endsection

