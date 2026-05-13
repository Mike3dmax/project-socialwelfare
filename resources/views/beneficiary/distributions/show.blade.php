@extends('layouts.beneficiary')

@section('content')
    <div class="py-6">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-6">
                <a href="{{ route('beneficiary.distributions.index') }}" class="inline-flex items-center gap-1 text-sm text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 12H5m7 7l-7-7 7-7"/></svg>
                    Back to Assistance History
                </a>
            </div>

            <!-- Distribution Receipt -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                <!-- Header -->
                <div class="px-6 py-5 border-b border-gray-200 dark:border-gray-700 bg-gradient-to-r from-welfare-blue/5 to-transparent">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="text-xl font-bold text-gray-900 dark:text-white">Distribution Details</h1>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Receipt #{{ $distribution->receipt_number }}</p>
                        </div>
                        <div class="flex gap-2">
                            <a href="{{ route('pdf.assistance-receipt', $distribution) }}" target="_blank" class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-medium text-white bg-welfare-blue rounded-lg hover:bg-blue-800 transition-colors shadow-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                Download PDF
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Distribution Info -->
                <div class="px-6 py-5 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider mb-4">Distribution Information</h2>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <dt class="text-sm text-gray-500 dark:text-gray-400">Release Date</dt>
                            <dd class="mt-1 text-sm font-medium text-gray-900 dark:text-white">{{ $distribution->release_date->format('F d, Y') }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500 dark:text-gray-400">Distribution Method</dt>
                            <dd class="mt-1">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400">
                                    {{ $distribution->distribution_method }}
                                </span>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500 dark:text-gray-400">Reference Number</dt>
                            <dd class="mt-1 text-sm font-mono text-gray-900 dark:text-white">{{ $distribution->reference_number ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500 dark:text-gray-400">Receipt Number</dt>
                            <dd class="mt-1 text-sm font-mono text-gray-900 dark:text-white">{{ $distribution->receipt_number }}</dd>
                        </div>
                    </dl>
                </div>

                <!-- Amount / Items -->
                <div class="px-6 py-5 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider mb-4">Assistance Provided</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @if($distribution->amount > 0)
                        <div class="bg-green-50 dark:bg-green-900/10 rounded-lg p-4 border border-green-200 dark:border-green-800">
                            <p class="text-sm text-gray-500 dark:text-gray-400">Amount</p>
                            <p class="text-2xl font-bold text-welfare-green mt-1">₱{{ number_format($distribution->amount, 2) }}</p>
                        </div>
                        @endif
                        @if($distribution->items_distributed)
                        <div class="bg-blue-50 dark:bg-blue-900/10 rounded-lg p-4 border border-blue-200 dark:border-blue-800 sm:col-span-2">
                            <p class="text-sm text-gray-500 dark:text-gray-400">Items Distributed</p>
                            <p class="mt-1 text-sm text-gray-900 dark:text-white whitespace-pre-line">{{ $distribution->items_distributed }}</p>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Program Info -->
                <div class="px-6 py-5 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider mb-4">Program Reference</h2>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <dt class="text-sm text-gray-500 dark:text-gray-400">Program</dt>
                            <dd class="mt-1 text-sm font-medium text-gray-900 dark:text-white">{{ $distribution->application->program->name ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500 dark:text-gray-400">Application #</dt>
                            <dd class="mt-1 text-sm font-mono text-gray-900 dark:text-white">{{ $distribution->application->application_number ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500 dark:text-gray-400">Released By</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $distribution->releasedBy->name ?? 'N/A' }}</dd>
                        </div>
                    </dl>
                </div>

                <!-- Notes -->
                @if($distribution->notes)
                <div class="px-6 py-5 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider mb-4">Notes</h2>
                    <p class="text-sm text-gray-700 dark:text-gray-300">{{ $distribution->notes }}</p>
                </div>
                @endif

                <!-- Acknowledgment -->
                <div class="px-6 py-5">
                    <div class="flex items-start gap-3 p-4 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-700">
                        <svg class="w-5 h-5 text-gray-400 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <div>
                            <p class="text-sm font-medium text-gray-900 dark:text-white">Acknowledgment Required</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Please acknowledge receipt of this assistance. If you have any concerns regarding the distribution, please contact your assigned social worker or file a grievance.</p>
                            @if($distribution->acknowledged_at)
                            <p class="text-xs text-welfare-green mt-2 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Acknowledged on {{ $distribution->acknowledged_at->format('M d, Y h:i A') }}
                            </p>
                            @else
                            <button type="button" class="mt-3 inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-welfare-green bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg hover:bg-green-100 dark:hover:bg-green-900/40 transition-colors">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                Acknowledge Receipt
                            </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

