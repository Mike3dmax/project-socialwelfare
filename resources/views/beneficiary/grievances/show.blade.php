@extends('layouts.beneficiary')

@section('content')
    <div class="py-6">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-6">
                <a href="{{ route('beneficiary.grievances.index') }}" class="inline-flex items-center gap-1 text-sm text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 12H5m7 7l-7-7 7-7"/></svg>
                    Back to Grievances
                </a>
            </div>

            <!-- Grievance Header -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="px-6 py-5 border-b border-gray-200 dark:border-gray-700">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 rounded-xl bg-orange-50 dark:bg-orange-900/20 flex items-center justify-center">
                                <svg class="w-6 h-6 text-welfare-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <h1 class="text-lg font-bold text-gray-900 dark:text-white">{{ $grievance->complaint_type }}</h1>
                                <div class="flex items-center gap-2 mt-1">
                                    <x-status-badge :status="$grievance->status" />
                                    @if($grievance->reference_number)
                                    <span class="text-sm text-gray-500 dark:text-gray-400">Ref: {{ $grievance->reference_number }}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Filed {{ $grievance->created_at->format('F d, Y \a\t h:i A') }}</p>
                    </div>
                </div>

                <!-- Description -->
                <div class="px-6 py-5 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider mb-3">Description</h2>
                    <p class="text-sm text-gray-700 dark:text-gray-300 leading-relaxed">{{ $grievance->description }}</p>
                </div>

                <!-- Preferred Resolution -->
                @if($grievance->preferred_resolution)
                <div class="px-6 py-5 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider mb-3">Preferred Resolution</h2>
                    <p class="text-sm text-gray-700 dark:text-gray-300">{{ $grievance->preferred_resolution }}</p>
                </div>
                @endif

                <!-- Related Application -->
                @if($grievance->application)
                <div class="px-6 py-5 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider mb-3">Related Application</h2>
                    <a href="{{ route('beneficiary.applications.show', $grievance->application) }}" class="inline-flex items-center gap-2 text-sm text-welfare-blue hover:text-blue-700 dark:text-blue-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        #{{ $grievance->application->application_number }} - {{ $grievance->application->program->name ?? 'N/A' }}
                    </a>
                </div>
                @endif

                <!-- Evidence -->
                @if(($grievance->evidence ?? collect())->count() > 0)
                <div class="px-6 py-5 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider mb-3">Supporting Evidence</h2>
                    <div class="space-y-2">
                        @foreach($grievance->evidence as $evidence)
                        <div class="flex items-center gap-3 p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-700">
                            <div class="w-8 h-8 rounded-lg bg-orange-50 dark:bg-orange-900/20 flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 text-welfare-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                            </div>
                            <span class="text-sm text-gray-900 dark:text-white flex-1">{{ $evidence->original_name ?? $evidence->filename }}</span>
                            <a href="#" class="text-sm text-welfare-orange hover:text-amber-600">Download</a>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Investigation Notes -->
                @if($grievance->investigation_notes)
                <div class="px-6 py-5 border-b border-gray-200 dark:border-gray-700 bg-yellow-50 dark:bg-yellow-900/10">
                    <h2 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider mb-3">Investigation Notes</h2>
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-welfare-orange mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        <div>
                            <p class="text-sm text-gray-700 dark:text-gray-300 whitespace-pre-line">{{ $grievance->investigation_notes }}</p>
                            @if($grievance->investigated_at)
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">Investigated on {{ $grievance->investigated_at->format('F d, Y') }}</p>
                            @endif
                        </div>
                    </div>
                </div>
                @endif

                <!-- Resolution -->
                @if($grievance->resolution)
                <div class="px-6 py-5 {{ $grievance->status === 'resolved' ? 'bg-green-50 dark:bg-green-900/10' : '' }}">
                    <h2 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider mb-3">Resolution</h2>
                    <div class="flex items-start gap-3">
                        @if($grievance->status === 'resolved')
                        <div class="w-8 h-8 rounded-full bg-welfare-green flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        @else
                        <div class="w-8 h-8 rounded-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        @endif
                        <div>
                            <p class="text-sm text-gray-700 dark:text-gray-300 whitespace-pre-line">{{ $grievance->resolution ?? 'Pending resolution...' }}</p>
                            @if($grievance->resolved_at)
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">Resolved on {{ $grievance->resolved_at->format('F d, Y') }}</p>
                            @endif
                        </div>
                    </div>
                </div>
                @endif

                <!-- Status Timeline -->
                @if(($grievance->statusLogs ?? collect())->count() > 0)
                <div class="px-6 py-5 border-t border-gray-200 dark:border-gray-700">
                    <h2 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider mb-4">Activity Log</h2>
                    <div class="space-y-4">
                        @foreach($grievance->statusLogs as $log)
                        <div class="flex gap-3">
                            <div class="flex flex-col items-center">
                                <div class="w-2.5 h-2.5 rounded-full bg-gray-300 dark:bg-gray-600 mt-1.5"></div>
                                <div class="w-0.5 flex-1 bg-gray-200 dark:bg-gray-700"></div>
                            </div>
                            <div>
                                <p class="text-sm text-gray-900 dark:text-white">{{ $log->description }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ $log->created_at->format('M d, Y h:i A') }}</p>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
@endsection

