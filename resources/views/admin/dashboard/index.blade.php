@extends('layouts.admin')
    @section('title', 'Dashboard')

    
@section('content')<div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="page-title">Dashboard</h1>
                <p class="text-gray-500 dark:text-gray-400 mt-1">{{ now()->format('l, F j, Y') }}</p>
            </div>
            <div class="flex items-center gap-3">
                <button class="btn-secondary">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                    Export Report
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4">
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Total Beneficiaries</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ number_format($stats['total_beneficiaries'] ?? 12547) }}</p>
                        <p class="text-xs text-green-600 dark:text-green-400 mt-1 flex items-center gap-1">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
                            +12.5% this month
                        </p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-blue-100 dark:bg-blue-900/50 flex items-center justify-center">
                        <svg class="w-6 h-6 text-[#1E3A8A] dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/></svg>
                    </div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Pending Applications</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ number_format($stats['pending_applications'] ?? 248) }}</p>
                        <p class="text-xs text-yellow-600 dark:text-yellow-400 mt-1 flex items-center gap-1">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/></svg>
                            47 urgent reviews needed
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
                        <p class="text-sm text-gray-500 dark:text-gray-400">Monthly Distribution</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">₱{{ number_format($stats['monthly_distribution'] ?? 8475000, 0) }}</p>
                        <p class="text-xs text-green-600 dark:text-green-400 mt-1 flex items-center gap-1">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
                            +8.3% vs last month
                        </p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-green-100 dark:bg-green-900/50 flex items-center justify-center">
                        <svg class="w-6 h-6 text-[#10B981] dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Active Cases</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ number_format($stats['active_cases'] ?? 187) }}</p>
                        <p class="text-xs text-red-600 dark:text-red-400 mt-1 flex items-center gap-1">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                            23 critical priority
                        </p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-purple-100 dark:bg-purple-900/50 flex items-center justify-center">
                        <svg class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Active Programs</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ number_format($stats['active_programs'] ?? 14) }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                            3 expiring soon
                        </p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-cyan-100 dark:bg-cyan-900/50 flex items-center justify-center">
                        <svg class="w-6 h-6 text-cyan-600 dark:text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    </div>
                </div>
            </div>
            <div class="stat-card">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Yearly Served</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ number_format($stats['yearly_served'] ?? 45230) }}</p>
                        <p class="text-xs text-green-600 dark:text-green-400 mt-1 flex items-center gap-1">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
                            +15.2% vs last year
                        </p>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-amber-100 dark:bg-amber-900/50 flex items-center justify-center">
                        <svg class="w-6 h-6 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="card">
                <div class="card-header flex items-center justify-between">
                    <h2 class="section-title">Monthly Distribution Trend</h2>
                    <select class="input-field w-auto text-sm">
                        <option>Last 6 months</option>
                        <option>Last 12 months</option>
                        <option>This year</option>
                    </select>
                </div>
                <div class="card-body">
                    <canvas id="monthlyChart" height="300"></canvas>
                </div>
            </div>
            <div class="card">
                <div class="card-header flex items-center justify-between">
                    <h2 class="section-title">Beneficiary Categories</h2>
                    <button class="text-sm text-[#1E3A8A] dark:text-blue-400 hover:underline">View details</button>
                </div>
                <div class="card-body">
                    <canvas id="categoryChart" height="300"></canvas>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div class="card">
                <div class="card-header">
                    <h2 class="section-title">Assistance by Program Type</h2>
                </div>
                <div class="card-body">
                    <canvas id="programChart" height="300"></canvas>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h2 class="section-title">Application Status Breakdown</h2>
                </div>
                <div class="card-body">
                    <canvas id="statusChart" height="300"></canvas>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 card">
                <div class="card-header flex items-center justify-between">
                    <h2 class="section-title">Beneficiary Distribution by Barangay</h2>
                    <button class="text-sm text-[#1E3A8A] dark:text-blue-400 hover:underline">View map</button>
                </div>
                <div class="card-body">
                    <div id="beneficiaryMap" class="h-80 bg-gray-100 dark:bg-gray-700 rounded-lg flex items-center justify-center">
                        <div class="text-center text-gray-500 dark:text-gray-400">
                            <svg class="w-16 h-16 mx-auto mb-4 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                            <p class="font-medium">Interactive Map</p>
                            <p class="text-sm">Leaflet map integration placeholder</p>
                            <div class="mt-4 grid grid-cols-2 gap-2 text-xs text-left max-w-sm mx-auto">
                                @foreach($barangayData ?? [['name' => 'Barangay Central', 'count' => 2450], ['name' => 'Barangay North', 'count' => 1890], ['name' => 'Barangay East', 'count' => 1560], ['name' => 'Barangay West', 'count' => 1320], ['name' => 'Barangay South', 'count' => 1140], ['name' => 'Others', 'count' => 4187]] as $barangay)
                                <div class="flex items-center justify-between bg-white dark:bg-gray-600 px-3 py-2 rounded">
                                    <span>{{ $barangay['name'] }}</span>
                                    <span class="font-semibold">{{ number_format($barangay['count']) }}</span>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header">
                    <h2 class="section-title">Budget Utilization</h2>
                </div>
                <div class="card-body">
                    <div class="flex flex-col items-center justify-center h-full">
                        <div class="relative w-48 h-48">
                            <svg class="w-48 h-48 transform -rotate-90" viewBox="0 0 200 200">
                                <circle cx="100" cy="100" r="80" fill="none" stroke="#e5e7eb" stroke-width="20" class="dark:stroke-gray-700"/>
                                <circle cx="100" cy="100" r="80" fill="none" stroke="#1E3A8A" stroke-width="20" stroke-linecap="round" stroke-dasharray="{{ ($budgetUtilization['used'] ?? 45000000) / ($budgetUtilization['total'] ?? 75000000) * 502.4 }} 502.4"/>
                            </svg>
                            <div class="absolute inset-0 flex flex-col items-center justify-center">
                                <span class="text-3xl font-bold text-gray-900 dark:text-white">{{ number_format(($budgetUtilization['used'] ?? 45000000) / ($budgetUtilization['total'] ?? 75000000) * 100, 1) }}%</span>
                                <span class="text-sm text-gray-500 dark:text-gray-400">Utilized</span>
                            </div>
                        </div>
                        <div class="mt-6 w-full space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-500 dark:text-gray-400">Total Budget</span>
                                <span class="text-sm font-semibold">₱{{ number_format($budgetUtilization['total'] ?? 75000000, 0) }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-500 dark:text-gray-400">Utilized</span>
                                <span class="text-sm font-semibold text-[#1E3A8A]">₱{{ number_format($budgetUtilization['used'] ?? 45000000, 0) }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-500 dark:text-gray-400">Remaining</span>
                                <span class="text-sm font-semibold text-[#10B981]">₱{{ number_format($budgetUtilization['remaining'] ?? 30000000, 0) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header flex items-center justify-between">
                <h2 class="section-title">Recent Activities</h2>
                <a href="{{ route('admin.applications.index') }}" class="text-sm text-[#1E3A8A] dark:text-blue-400 hover:underline">View all</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="table-header">Application #</th>
                            <th class="table-header">Beneficiary</th>
                            <th class="table-header">Program</th>
                            <th class="table-header">Type</th>
                            <th class="table-header">Date</th>
                            <th class="table-header">Status</th>
                            <th class="table-header">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach($recentActivity ?? [
                            ['id' => 'APP-2024-00124', 'beneficiary' => 'Maria Santos', 'program' => 'Social Pension', 'type' => 'New Application', 'date' => '2024-01-15', 'status' => 'pending'],
                            ['id' => 'APP-2024-00123', 'beneficiary' => 'Juan Dela Cruz', 'program' => '4Ps', 'type' => 'Renewal', 'date' => '2024-01-15', 'status' => 'approved'],
                            ['id' => 'APP-2024-00122', 'beneficiary' => 'Ana Reyes', 'program' => 'Medical Assistance', 'type' => 'Emergency', 'date' => '2024-01-14', 'status' => 'for_review'],
                            ['id' => 'APP-2024-00121', 'beneficiary' => 'Carlos Bautista', 'program' => 'Educational Grant', 'type' => 'New Application', 'date' => '2024-01-14', 'status' => 'rejected'],
                            ['id' => 'APP-2024-00120', 'beneficiary' => 'Elena Cruz', 'program' => 'Livelihood Assistance', 'type' => 'Follow-up', 'date' => '2024-01-13', 'status' => 'approved'],
                        ] as $activity)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                            <td class="table-cell font-medium text-[#1E3A8A] dark:text-blue-400">{{ $activity['id'] }}</td>
                            <td class="table-cell">{{ $activity['beneficiary'] }}</td>
                            <td class="table-cell">{{ $activity['program'] }}</td>
                            <td class="table-cell">
                                <span class="badge-info">{{ $activity['type'] }}</span>
                            </td>
                            <td class="table-cell text-gray-500 dark:text-gray-400">{{ \Carbon\Carbon::parse($activity['date'])->format('M d, Y') }}</td>
                            <td class="table-cell">
                                @if($activity['status'] === 'approved')
                                    <span class="badge-success">Approved</span>
                                @elseif($activity['status'] === 'pending')
                                    <span class="badge-warning">Pending</span>
                                @elseif($activity['status'] === 'for_review')
                                    <span class="badge-info">For Review</span>
                                @else
                                    <span class="badge-danger">Rejected</span>
                                @endif
                            </td>
                            <td class="table-cell">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('admin.applications.show', 1) }}" class="text-[#1E3A8A] hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300 text-sm">View</a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const monthlyLabels = @json(array_keys($monthlyDistribution ?: []));
            const monthlyValues = @json(array_values($monthlyDistribution ?: []));
            const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
            new Chart(monthlyCtx, {
                type: 'line',
                data: {
                    labels: monthlyLabels.length ? monthlyLabels : ['Jan','Feb','Mar','Apr','May','Jun'],
                    datasets: [{
                        label: 'Amount (₱)',
                        data: monthlyValues.length ? monthlyValues : [0,0,0,0,0,0],
                        borderColor: '#1E3A8A',
                        backgroundColor: 'rgba(30, 58, 138, 0.1)',
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: { beginAtZero: true, ticks: { callback: function(v) { return '₱' + (v/1000).toFixed(0) + 'k'; } } }
                    }
                }
            });

            const categoryCtx = document.getElementById('categoryChart').getContext('2d');
            const categoryLabels = @json(array_keys($categoryDistribution ?: []));
            const categoryValues = @json(array_values($categoryDistribution ?: []));
            new Chart(categoryCtx, {
                type: 'pie',
                data: {
                    labels: categoryLabels.length ? categoryLabels : ['No Data'],
                    datasets: [{ data: categoryValues.length ? categoryValues : [1], backgroundColor: ['#1E3A8A','#F59E0B','#10B981','#EF4444','#8B5CF6','#EC4899','#06B6D4','#F97316','#6366F1','#14B8A6'] }]
                },
                options: { responsive: true, plugins: { legend: { position: 'bottom', labels: { boxWidth: 12 } } } }
            });

            const programCtx = document.getElementById('programChart').getContext('2d');
            const programLabels = @json(array_keys($programDistribution ?: []));
            const programValues = @json(array_values($programDistribution ?: []));
            new Chart(programCtx, {
                type: 'bar',
                data: {
                    labels: programLabels.length ? programLabels : ['No Data'],
                    datasets: [{ label: 'Amount (₱)', data: programValues.length ? programValues : [0], backgroundColor: '#1E3A8A' }]
                },
                options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
            });

            const statusCtx = document.getElementById('statusChart').getContext('2d');
            const statusLabels = @json(array_keys($statusBreakdown ?: []));
            const statusValues = @json(array_values($statusBreakdown ?: []));
            new Chart(statusCtx, {
                type: 'doughnut',
                data: {
                    labels: statusLabels.length ? statusLabels : ['No Data'],
                    datasets: [{ data: statusValues.length ? statusValues : [1], backgroundColor: ['#10B981', '#F59E0B', '#3B82F6', '#EF4444', '#6B7280'] }]
                },
                options: { responsive: true, plugins: { legend: { position: 'bottom' } }, cutout: '65%' }
            });
        });
    </script>
    @endpush
@endsection

