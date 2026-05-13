@props(['title', 'value', 'icon', 'color' => 'blue', 'trend' => null, 'trendValue' => null])

@php
$colorMap = [
    'blue' => 'bg-blue-100 dark:bg-blue-900/30 text-blue-600 dark:text-blue-300',
    'green' => 'bg-green-100 dark:bg-green-900/30 text-green-600 dark:text-green-300',
    'orange' => 'bg-orange-100 dark:bg-orange-900/30 text-orange-600 dark:text-orange-300',
    'red' => 'bg-red-100 dark:bg-red-900/30 text-red-600 dark:text-red-300',
    'purple' => 'bg-purple-100 dark:bg-purple-900/30 text-purple-600 dark:text-purple-300',
    'indigo' => 'bg-indigo-100 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-300',
    'teal' => 'bg-teal-100 dark:bg-teal-900/30 text-teal-600 dark:text-teal-300',
];
$iconBg = $colorMap[$color] ?? $colorMap['blue'];
@endphp

<div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-5 hover:shadow-md transition-shadow duration-200">
    <div class="flex items-center justify-between">
        <div class="flex-1 min-w-0">
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">{{ $title }}</p>
            <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ $value }}</p>
            @if($trend && $trendValue)
                <p class="inline-flex items-center gap-1 text-sm mt-1 {{ $trend === 'up' ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $trend === 'up' ? 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6' : 'M13 17h8m0 0v-8m0 8l-8-8-4 4-6-6' }}" />
                    </svg>
                    <span>{{ $trendValue }} from last month</span>
                </p>
            @endif
        </div>
        <div class="w-12 h-12 rounded-lg flex items-center justify-center {{ $iconBg }} shrink-0">
            {!! $icon !!}
        </div>
    </div>
</div>
