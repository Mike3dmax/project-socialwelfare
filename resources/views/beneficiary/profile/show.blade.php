@extends('layouts.beneficiary')

@section('content')
    <div class="py-6">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">My Profile</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Your personal information and account details</p>
                </div>
                <a href="{{ route('beneficiary.profile.edit') }}" class="inline-flex items-center gap-2 px-4 py-2.5 bg-welfare-blue hover:bg-blue-800 text-white text-sm font-medium rounded-lg shadow-sm transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Edit Profile
                </a>
            </div>

            <!-- Avatar & Name Card -->
            <div class="mt-6 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="px-6 py-8 bg-gradient-to-r from-welfare-blue/10 to-blue-50 dark:from-welfare-blue/20 dark:to-gray-800">
                    <div class="flex items-center gap-5">
                        <div class="w-16 h-16 rounded-full bg-welfare-blue flex items-center justify-center text-white text-2xl font-bold">
                            {{ substr(auth()->user()->name, 0, 1) }}
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-gray-900 dark:text-white">{{ auth()->user()->name }}</h2>
                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ auth()->user()->email }}</p>
                            @if($beneficiary ?? null)
                            <p class="text-xs text-welfare-blue dark:text-blue-400 mt-1">Beneficiary ID: {{ $beneficiary->beneficiary_id ?? 'N/A' }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            @if($beneficiary ?? null)
            <!-- Personal Information -->
            <div class="mt-6 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Personal Information</h2>
                </div>
                <div class="px-6 py-5">
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4">
                        <div>
                            <dt class="text-sm text-gray-500 dark:text-gray-400">First Name</dt>
                            <dd class="mt-1 text-sm font-medium text-gray-900 dark:text-white">{{ $beneficiary->first_name ?? auth()->user()->name }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500 dark:text-gray-400">Middle Name</dt>
                            <dd class="mt-1 text-sm font-medium text-gray-900 dark:text-white">{{ $beneficiary->middle_name ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500 dark:text-gray-400">Last Name</dt>
                            <dd class="mt-1 text-sm font-medium text-gray-900 dark:text-white">{{ $beneficiary->last_name ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500 dark:text-gray-400">Date of Birth</dt>
                            <dd class="mt-1 text-sm font-medium text-gray-900 dark:text-white">{{ isset($beneficiary->date_of_birth) ? $beneficiary->date_of_birth->format('F d, Y') : 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500 dark:text-gray-400">Gender</dt>
                            <dd class="mt-1 text-sm font-medium text-gray-900 dark:text-white">{{ $beneficiary->gender ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500 dark:text-gray-400">Civil Status</dt>
                            <dd class="mt-1 text-sm font-medium text-gray-900 dark:text-white">{{ $beneficiary->civil_status ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500 dark:text-gray-400">Nationality</dt>
                            <dd class="mt-1 text-sm font-medium text-gray-900 dark:text-white">{{ $beneficiary->nationality ?? 'Filipino' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500 dark:text-gray-400">Category</dt>
                            <dd class="mt-1 text-sm font-medium text-gray-900 dark:text-white">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700 dark:bg-blue-900/30 dark:text-blue-400">
                                    {{ $beneficiary->beneficiary_category ?? 'N/A' }}
                                </span>
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- Contact Information -->
            <div class="mt-6 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Contact Information</h2>
                </div>
                <div class="px-6 py-5">
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4">
                        <div>
                            <dt class="text-sm text-gray-500 dark:text-gray-400">Phone Number</dt>
                            <dd class="mt-1 text-sm font-medium text-gray-900 dark:text-white">{{ $beneficiary->phone ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500 dark:text-gray-400">Email Address</dt>
                            <dd class="mt-1 text-sm font-medium text-gray-900 dark:text-white">{{ auth()->user()->email }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-sm text-gray-500 dark:text-gray-400">Address</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">
                                @if($beneficiary->address_street || $beneficiary->address_barangay || $beneficiary->address_city)
                                    {{ $beneficiary->address_street ?? '' }},
                                    {{ $beneficiary->address_barangay ?? '' }},
                                    {{ $beneficiary->address_city ?? '' }},
                                    {{ $beneficiary->address_province ?? '' }}
                                    {{ $beneficiary->address_zipcode ? ' ' . $beneficiary->address_zipcode : '' }}
                                @else
                                    N/A
                                @endif
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- IDs -->
            <div class="mt-6 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Government IDs</h2>
                </div>
                <div class="px-6 py-5">
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4">
                        <div>
                            <dt class="text-sm text-gray-500 dark:text-gray-400">ID Type</dt>
                            <dd class="mt-1 text-sm font-medium text-gray-900 dark:text-white">{{ $beneficiary->id_type ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500 dark:text-gray-400">ID Number</dt>
                            <dd class="mt-1 text-sm font-mono text-gray-900 dark:text-white">{{ $beneficiary->id_number ?? 'N/A' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- Household / Economic Info -->
            <div class="mt-6 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Household & Economic Information</h2>
                </div>
                <div class="px-6 py-5">
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4">
                        <div>
                            <dt class="text-sm text-gray-500 dark:text-gray-400">Household Members</dt>
                            <dd class="mt-1 text-sm font-medium text-gray-900 dark:text-white">{{ $beneficiary->household_members ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500 dark:text-gray-400">Employment Status</dt>
                            <dd class="mt-1 text-sm font-medium text-gray-900 dark:text-white">{{ $beneficiary->employment_status ?? 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500 dark:text-gray-400">Monthly Income</dt>
                            <dd class="mt-1 text-sm font-medium text-gray-900 dark:text-white">{{ $beneficiary->monthly_income ? '₱' . number_format($beneficiary->monthly_income, 2) : 'N/A' }}</dd>
                        </div>
                        <div>
                            <dt class="text-sm text-gray-500 dark:text-gray-400">Beneficiary Status</dt>
                            <dd class="mt-1">
                                <x-status-badge :status="$beneficiary->status ?? 'active'" />
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>
            @endif

            <!-- Account Settings Link -->
            <div class="mt-6 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                <div class="px-6 py-5">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-gray-50 dark:bg-gray-700 flex items-center justify-center">
                                <svg class="w-5 h-5 text-gray-500 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900 dark:text-white">Account Settings</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Update your password, email, and account preferences</p>
                            </div>
                        </div>
                        <a href="{{ route('profile.edit') }}" class="inline-flex items-center gap-1 text-sm font-medium text-welfare-blue hover:text-blue-700 dark:text-blue-400">
                            Manage
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

