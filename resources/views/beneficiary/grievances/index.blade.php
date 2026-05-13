@extends('layouts.beneficiary')

@section('content')
    <div class="py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">My Grievances</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Track and manage your complaints and concerns</p>
                </div>
                <a href="{{ route('beneficiary.grievances.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-welfare-orange hover:bg-amber-600 text-white text-sm font-medium rounded-lg shadow-sm transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    File New Grievance
                </a>
            </div>

            <!-- Grievances List -->
            <div class="mt-6 space-y-4">
                @forelse($grievances ?? [] as $grievance)
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden hover:shadow-md transition-shadow">
                    <a href="{{ route('beneficiary.grievances.show', $grievance) }}" class="block p-5">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex items-start gap-3 flex-1 min-w-0">
                                <div class="w-10 h-10 rounded-lg shrink-0 flex items-center justify-center
                                    {{ $grievance->status === 'resolved' ? 'bg-green-50 dark:bg-green-900/20' : ($grievance->status === 'closed' ? 'bg-gray-50 dark:bg-gray-700' : 'bg-orange-50 dark:bg-orange-900/20') }}">
                                    <svg class="w-5 h-5
                                        {{ $grievance->status === 'resolved' ? 'text-welfare-green' : ($grievance->status === 'closed' ? 'text-gray-400' : 'text-welfare-orange') }}"
                                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center gap-2">
                                        <h3 class="text-sm font-semibold text-gray-900 dark:text-white">{{ $grievance->complaint_type }}</h3>
                                        <x-status-badge :status="$grievance->status" />
                                    </div>
                                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400 line-clamp-2">{{ $grievance->description }}</p>
                                    <div class="mt-2 flex items-center gap-3 text-xs text-gray-500 dark:text-gray-500">
                                        <span>Filed {{ $grievance->created_at->format('M d, Y') }}</span>
                                        @if($grievance->reference_number)
                                        <span>Ref: {{ $grievance->reference_number }}</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <svg class="w-5 h-5 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </div>
                    </a>
                </div>
                @empty
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-12 text-center">
                    <svg class="mx-auto w-12 h-12 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <p class="mt-3 text-gray-500 dark:text-gray-400">No grievances filed yet.</p>
                    <a href="{{ route('beneficiary.grievances.create') }}" class="mt-2 inline-flex items-center text-sm font-medium text-welfare-orange hover:text-amber-600">
                        File a grievance
                        <svg class="ml-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </a>
                </div>
                @endforelse
            </div>

            @if(method_exists($grievances ?? [], 'links'))
            <div class="mt-6">
                {{ $grievances->links() }}
            </div>
            @endif
        </div>
    </div>
@endsection

