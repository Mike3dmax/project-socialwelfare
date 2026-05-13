@extends('layouts.admin')
    @section('title', 'Distribution Details')

    
@section('content')@php
        $distribution = [
            'id' => 1,
            'receipt' => 'DIST-2024-001',
            'beneficiary' => ['name' => 'Maria Santos', 'id_number' => 'BEN-2024-0001', 'barangay' => 'Barangay Central', 'contact' => '0917-123-4567'],
            'program' => ['name' => 'Pantawid Pamilyang Pilipino Program (4Ps)', 'type' => 'Cash Assistance'],
            'amount' => 6000,
            'method' => 'Cash',
            'date' => '2024-01-15',
            'released_by' => 'Juan Dela Cruz',
            'reference' => 'CSH-2024-001234',
            'items' => null,
            'notes' => 'First quarter distribution for 2024. Beneficiary was present and acknowledged receipt.',
            'photo' => null,
            'acknowledged' => true,
            'acknowledged_date' => '2024-01-15',
            'acknowledged_by' => 'Maria Santos',
        ];
    @endphp

    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.distributions.index') }}" class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </a>
                <div>
                    <h1 class="page-title">Distribution Details</h1>
                    <p class="text-gray-500 dark:text-gray-400 mt-1">Receipt #{{ $distribution['receipt'] }}</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <button class="btn-secondary" onclick="window.print()">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    Print Receipt
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                <div class="card">
                    <div class="card-header">
                        <h2 class="section-title">Beneficiary Information</h2>
                    </div>
                    <div class="card-body">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="w-12 h-12 rounded-full bg-[#1E3A8A] flex items-center justify-center text-white font-bold text-lg">
                                {{ strtoupper(substr($distribution['beneficiary']['name'], 0, 1)) }}
                            </div>
                            <div>
                                <h3 class="font-semibold text-gray-900 dark:text-white text-lg">{{ $distribution['beneficiary']['name'] }}</h3>
                                <p class="text-sm text-gray-500 dark:text-gray-400">{{ $distribution['beneficiary']['id_number'] }}</p>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                            <div>
                                <span class="text-gray-500 dark:text-gray-400">Barangay</span>
                                <p class="text-gray-900 dark:text-white">{{ $distribution['beneficiary']['barangay'] }}</p>
                            </div>
                            <div>
                                <span class="text-gray-500 dark:text-gray-400">Contact</span>
                                <p class="text-gray-900 dark:text-white">{{ $distribution['beneficiary']['contact'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h2 class="section-title">Program Information</h2>
                    </div>
                    <div class="card-body">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Program Name</label>
                                <p class="text-gray-900 dark:text-white">{{ $distribution['program']['name'] }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Type</label>
                                <p class="text-gray-900 dark:text-white">{{ $distribution['program']['type'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h2 class="section-title">Payment Details</h2>
                    </div>
                    <div class="card-body">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Amount</label>
                                <p class="text-2xl font-bold text-[#10B981]">₱{{ number_format($distribution['amount'], 2) }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Method</label>
                                <p class="text-gray-900 dark:text-white">{{ $distribution['method'] }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Release Date</label>
                                <p class="text-gray-900 dark:text-white">{{ \Carbon\Carbon::parse($distribution['date'])->format('F j, Y') }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Reference Number</label>
                                <p class="text-gray-900 dark:text-white">{{ $distribution['reference'] }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-500 dark:text-gray-400">Released By</label>
                                <p class="text-gray-900 dark:text-white">{{ $distribution['released_by'] }}</p>
                            </div>
                        </div>

                        @if($distribution['items'])
                        <div class="mt-4">
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">Items Distributed</label>
                            <p class="text-gray-900 dark:text-white whitespace-pre-line">{{ $distribution['items'] }}</p>
                        </div>
                        @endif

                        @if($distribution['notes'])
                        <div class="mt-4">
                            <label class="block text-sm font-medium text-gray-500 dark:text-gray-400 mb-2">Notes</label>
                            <p class="text-gray-700 dark:text-gray-300 whitespace-pre-line">{{ $distribution['notes'] }}</p>
                        </div>
                        @endif
                    </div>
                </div>

                @if($distribution['photo'])
                <div class="card">
                    <div class="card-header">
                        <h2 class="section-title">Photo Proof</h2>
                    </div>
                    <div class="card-body">
                        <img src="{{ $distribution['photo'] }}" alt="Distribution photo proof" class="rounded-lg max-w-md">
                    </div>
                </div>
                @endif
            </div>

            <div class="space-y-6">
                <div class="card">
                    <div class="card-header">
                        <h2 class="section-title">Acknowledgment</h2>
                    </div>
                    <div class="card-body text-center">
                        @if($distribution['acknowledged'])
                            <div class="w-16 h-16 rounded-full bg-green-100 dark:bg-green-900/30 flex items-center justify-center mx-auto mb-3">
                                <svg class="w-8 h-8 text-[#10B981]" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            </div>
                            <p class="font-semibold text-green-600 dark:text-green-400 mb-2">Acknowledged</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">by {{ $distribution['acknowledged_by'] }}</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ \Carbon\Carbon::parse($distribution['acknowledged_date'])->format('F j, Y') }}</p>
                        @else
                            <div class="w-16 h-16 rounded-full bg-yellow-100 dark:bg-yellow-900/30 flex items-center justify-center mx-auto mb-3">
                                <svg class="w-8 h-8 text-[#F59E0B]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <p class="font-semibold text-yellow-600 dark:text-yellow-400 mb-2">Pending Acknowledgment</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Awaiting beneficiary signature</p>
                        @endif
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h2 class="section-title">Actions</h2>
                    </div>
                    <div class="card-body space-y-3">
                        <button class="btn-secondary w-full justify-center" onclick="window.print()">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                            Print Official Receipt
                        </button>
                        <button class="btn-primary w-full justify-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                            Create Another Distribution
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

