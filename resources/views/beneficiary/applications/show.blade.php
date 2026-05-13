@extends('layouts.beneficiary')

@section('content')
    <div class="py-6">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-6">
                <a href="{{ route('beneficiary.applications.index') }}" class="inline-flex items-center gap-1 text-sm text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 12H5m7 7l-7-7 7-7"/></svg>
                    Back to Applications
                </a>
            </div>

            <!-- Application Header -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="px-6 py-5 border-b border-gray-200 dark:border-gray-700">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div>
                            <div class="flex items-center gap-3">
                                <h1 class="text-xl font-bold text-gray-900 dark:text-white">Application #{{ $application->application_number }}</h1>
                                <x-status-badge :status="$application->status" size="lg" />
                            </div>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                {{ $application->program->name ?? 'N/A' }} &middot; Submitted {{ $application->created_at->format('F d, Y') }}
                            </p>
                        </div>
                        @if(in_array($application->status, ['pending', 'draft']))
                        <form method="POST" action="{{ route('beneficiary.applications.destroy', $application) }}" onsubmit="return confirm('Are you sure you want to cancel this application?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="inline-flex items-center gap-1.5 px-3 py-2 text-sm font-medium text-red-600 dark:text-red-400 bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg hover:bg-red-100 dark:hover:bg-red-900/40 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                Cancel
                            </button>
                        </form>
                        @endif
                    </div>
                </div>

                <!-- Status Timeline -->
                <div class="px-6 py-6 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider mb-4">Application Progress</h2>
                    <div class="relative">
                        @php
                            $timelineSteps = [
                                ['status' => 'submitted', 'label' => 'Submitted', 'date' => $application->created_at, 'description' => 'Application has been submitted successfully.'],
                                ['status' => 'under_review', 'label' => 'Under Review', 'date' => $application->reviewed_at ?? null, 'description' => 'Your application is being evaluated by our team.'],
                                ['status' => 'for_interview', 'label' => 'Interview (if needed)', 'date' => $application->interview_date ?? null, 'description' => $application->interview_date ? 'Interview scheduled on ' . $application->interview_date->format('M d, Y h:i A') : 'An interview may be required.'],
                                ['status' => 'approved', 'label' => $application->status === 'rejected' ? 'Rejected' : 'Approved', 'date' => $application->decided_at ?? null, 'description' => $application->status === 'approved' ? 'Congratulations! Your application has been approved.' : ($application->status === 'rejected' ? 'Your application was not approved at this time.' : 'Pending decision.')],
                                ['status' => 'completed', 'label' => 'Completed', 'date' => $application->completed_at ?? null, 'description' => 'All assistance has been provided.'],
                            ];
                            $statusOrder = ['submitted', 'under_review', 'for_interview', 'approved', 'rejected', 'completed'];
                            $currentIdx = array_search($application->status, $statusOrder);
                        @endphp

                        <div class="space-y-0">
                            @foreach($timelineSteps as $i => $step)
                                @php
                                    $isActive = in_array($application->status, ['completed']) ? true : ($i <= $currentIdx);
                                    $isCurrent = $i === $currentIdx || ($application->status === 'rejected' && $step['status'] === 'approved');
                                    if ($application->status === 'rejected') {
                                        $isActive = $i <= 2;
                                        $isCurrent = ($step['status'] === 'approved');
                                    }
                                @endphp
                                <div class="flex gap-4 {{ $i < count($timelineSteps) - 1 ? 'pb-8' : '' }} relative">
                                    <!-- Line -->
                                    <div class="flex flex-col items-center">
                                        <div class="w-10 h-10 rounded-full flex items-center justify-center shrink-0 {{ $isActive && $step['status'] !== 'approved' ? 'bg-welfare-green text-white' : ($isCurrent && $step['status'] === 'approved' && $application->status === 'approved' ? 'bg-welfare-green text-white' : ($isCurrent && $step['status'] === 'approved' && $application->status === 'rejected' ? 'bg-red-500 text-white' : ($isActive ? 'bg-welfare-blue text-white' : 'bg-gray-200 dark:bg-gray-700 text-gray-400'))) }}">
                                            @if($isActive && $i < $currentIdx)
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                            @elseif($isCurrent && $step['status'] === 'approved' && $application->status === 'rejected')
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                            @else
                                                <span class="text-sm font-bold">{{ $i + 1 }}</span>
                                            @endif
                                        </div>
                                        @if($i < count($timelineSteps) - 1)
                                            <div class="w-0.5 flex-1 mt-1 {{ $isActive && $step['status'] !== 'approved' ? 'bg-welfare-green' : ($isActive ? 'bg-welfare-blue' : 'bg-gray-200 dark:bg-gray-700') }}"></div>
                                        @endif
                                    </div>
                                    <!-- Content -->
                                    <div class="flex-1 pb-0">
                                        <div class="flex items-center gap-2">
                                            <h3 class="text-sm font-semibold {{ $isActive ? 'text-gray-900 dark:text-white' : 'text-gray-400 dark:text-gray-500' }}">{{ $step['label'] }}</h3>
                                            @if($step['date'])
                                                <span class="text-xs text-gray-500 dark:text-gray-400">{{ $step['date'] instanceof \Carbon\Carbon ? $step['date']->format('M d, Y') : $step['date'] }}</span>
                                            @endif
                                        </div>
                                        <p class="text-sm {{ $isActive ? 'text-gray-600 dark:text-gray-300' : 'text-gray-400 dark:text-gray-500' }}">{{ $step['description'] }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Application Details -->
                <div class="px-6 py-6 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider mb-4">Application Details</h2>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <dt class="text-sm text-gray-500 dark:text-gray-400">Program</dt>
                            <dd class="mt-1 text-sm font-medium text-gray-900 dark:text-white">{{ $application->program->name ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500 dark:text-gray-400">Program Type</dt>
                            <dd class="mt-1 text-sm font-medium text-gray-900 dark:text-white">{{ $application->program->program_type ?? 'N/A' }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-sm text-gray-500 dark:text-gray-400">Reason for Assistance</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $application->reason_for_assistance ?? 'N/A' }}</dd>
                        </div>
                        @if($application->previous_assistance)
                        <div class="sm:col-span-2">
                            <dt class="text-sm text-gray-500 dark:text-gray-400">Previous Assistance</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ $application->previous_assistance }}</dd>
                        </div>
                        @endif
                    </dl>
                </div>

                <!-- Documents -->
                @if(($application->documents ?? collect())->count() > 0)
                <div class="px-6 py-6 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider mb-4">Uploaded Documents</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @foreach($application->documents as $doc)
                        <div class="flex items-center gap-3 p-3 bg-gray-50 dark:bg-gray-700/50 rounded-lg border border-gray-200 dark:border-gray-700">
                            <div class="w-10 h-10 rounded-lg bg-welfare-blue/10 flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5 text-welfare-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ $doc->original_name ?? $doc->filename }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ $doc->created_at->format('M d, Y') }}</p>
                            </div>
                            <a href="{{ route('beneficiary.documents.download', $doc) }}" class="p-2 text-gray-400 hover:text-welfare-blue dark:hover:text-blue-400 transition-colors" title="Download">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                            </a>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif

                <!-- Approval / Rejection Details -->
                @if($application->status === 'approved' && $application->approved_amount)
                <div class="px-6 py-6 border-b border-gray-200 dark:border-gray-700 bg-green-50 dark:bg-green-900/10">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-full bg-welfare-green flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <div>
                            <h2 class="text-lg font-semibold text-welfare-green">Application Approved</h2>
                            <div class="mt-3 grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Approved Amount</p>
                                    <p class="text-xl font-bold text-gray-900 dark:text-white">₱{{ number_format($application->approved_amount, 2) }}</p>
                                </div>
                                @if($application->decided_at)
                                <div>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Decision Date</p>
                                    <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $application->decided_at->format('F d, Y') }}</p>
                                </div>
                                @endif
                            </div>
                            @if($application->approval_notes)
                            <div class="mt-3">
                                <p class="text-sm text-gray-500 dark:text-gray-400">Notes</p>
                                <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ $application->approval_notes }}</p>
                            </div>
                            @endif
                            <div class="mt-4">
                                <a href="{{ route('pdf.approval-letter', $application) }}" class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-medium text-white bg-welfare-green rounded-lg hover:bg-emerald-600 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                    Download Approval Letter
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                @if($application->status === 'rejected')
                <div class="px-6 py-6 bg-red-50 dark:bg-red-900/10">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-full bg-red-500 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </div>
                        <div>
                            <h2 class="text-lg font-semibold text-red-600 dark:text-red-400">Application Not Approved</h2>
                            @if($application->rejection_reason)
                            <div class="mt-3">
                                <p class="text-sm text-gray-500 dark:text-gray-400">Reason for Rejection</p>
                                <p class="mt-1 text-sm text-gray-900 dark:text-white">{{ $application->rejection_reason }}</p>
                            </div>
                            @endif
                            <div class="mt-4">
                                <a href="{{ route('beneficiary.grievances.create', ['application_id' => $application->id]) }}" class="inline-flex items-center gap-1.5 px-4 py-2 text-sm font-medium text-red-600 dark:text-red-400 bg-white dark:bg-gray-800 border border-red-200 dark:border-red-800 rounded-lg hover:bg-red-50 dark:hover:bg-red-900/20 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    File a Grievance
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endif

                <!-- Current Status Message -->
                @if(in_array($application->status, ['pending', 'submitted', 'under_review', 'for_interview']))
                <div class="px-6 py-4 bg-blue-50 dark:bg-blue-900/10 border-t border-blue-100 dark:border-blue-800">
                    <div class="flex items-center gap-2 text-sm text-welfare-blue dark:text-blue-300">
                        <svg class="w-4 h-4 animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        @if($application->status === 'pending' || $application->status === 'submitted')
                            Your application has been received and is awaiting review. We will notify you once the evaluation begins.
                        @elseif($application->status === 'under_review')
                            Your application is currently being evaluated. This may take several business days.
                        @elseif($application->status === 'for_interview')
                            Please wait for an interview schedule. Our team will contact you.
                        @endif
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
@endsection

