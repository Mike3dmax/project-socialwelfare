@props(['application'])

@php
$timeline = $application->statusHistories ?? collect([
    (object)['status' => 'submitted', 'created_at' => $application->created_at, 'notes' => 'Application submitted'],
    (object)['status' => 'under_review', 'created_at' => $application->updated_at, 'notes' => 'Under review'],
    (object)['status' => $application->status, 'created_at' => now(), 'notes' => 'Current status: ' . str_replace('_', ' ', $application->status)],
]);
$colors = [
    'success' => 'bg-green-500',
    'warning' => 'bg-yellow-500',
    'danger' => 'bg-red-500',
    'info' => 'bg-blue-500',
    'default' => 'bg-gray-400 dark:bg-gray-500',
];
$statusColors = [
    'approved' => 'success', 'completed' => 'success', 'resolved' => 'success', 'active' => 'success', 'verified' => 'success',
    'submitted' => 'info', 'under_review' => 'warning', 'pending' => 'warning', 'processing' => 'info',
    'rejected' => 'danger', 'cancelled' => 'danger', 'dismissed' => 'danger',
];
@endphp

<div class="flow-root">
    <ul role="list" class="-mb-4">
        @foreach($timeline as $index => $entry)
            @php
                $statusType = $statusColors[$entry->status] ?? 'default';
                $dotColor = $colors[$statusType] ?? $colors['default'];
                $isLast = $loop->last;
                $isFirst = $loop->first;
            @endphp
            <li>
                <div class="relative pb-4">
                    @if(!$isLast)
                        <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200 dark:bg-gray-700" aria-hidden="true"></span>
                    @endif
                    <div class="relative flex items-start gap-3">
                        <div class="relative flex items-center justify-center">
                            <span class="{{ $dotColor }} h-3 w-3 rounded-full ring-4 ring-white dark:ring-gray-800 flex items-center justify-center {{ $isFirst ? 'ring-2 ring-welfare-blue/30 dark:ring-welfare-blue/50' : '' }}">
                                @if($isFirst)
                                    <svg class="w-1.5 h-1.5 text-white" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                @endif
                            </span>
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="text-sm font-medium text-gray-900 dark:text-white">
                                {{ ucfirst(str_replace('_', ' ', $entry->status)) }}
                            </div>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                                {{ $entry->created_at instanceof \Carbon\Carbon ? $entry->created_at->format('M d, Y h:i A') : ($entry->created_at ? \Carbon\Carbon::parse($entry->created_at)->format('M d, Y h:i A') : '') }}
                            </p>
                            @if($entry->notes ?? false)
                                <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">{{ $entry->notes }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </li>
        @endforeach
    </ul>
</div>
