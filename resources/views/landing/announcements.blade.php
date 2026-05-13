@extends('layouts.guest')

@section('title', 'Announcements')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white">News & Announcements</h1>
        <p class="mt-3 text-lg text-gray-500 dark:text-gray-400 max-w-2xl mx-auto">Stay informed with the latest updates, events, and announcements from the Social Welfare Office.</p>
    </div>

    <div x-data="{ filter: 'all' }" class="space-y-8">
        <div class="flex flex-wrap items-center gap-3 justify-center">
            <button @click="filter = 'all'" :class="filter === 'all' ? 'bg-welfare-blue text-white' : 'bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600'" class="px-4 py-2 text-sm font-medium rounded-lg transition-colors">All</button>
            <button @click="filter = 'announcement'" :class="filter === 'announcement' ? 'bg-welfare-blue text-white' : 'bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600'" class="px-4 py-2 text-sm font-medium rounded-lg transition-colors">Announcements</button>
            <button @click="filter = 'event'" :class="filter === 'event' ? 'bg-welfare-blue text-white' : 'bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600'" class="px-4 py-2 text-sm font-medium rounded-lg transition-colors">Events</button>
            <button @click="filter = 'update'" :class="filter === 'update' ? 'bg-welfare-blue text-white' : 'bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600'" class="px-4 py-2 text-sm font-medium rounded-lg transition-colors">Updates</button>
            <button @click="filter = 'advisory'" :class="filter === 'advisory' ? 'bg-welfare-blue text-white' : 'bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600'" class="px-4 py-2 text-sm font-medium rounded-lg transition-colors">Advisories</button>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div x-show="filter === 'all' || filter === 'announcement'" class="bg-white dark:bg-gray-800 rounded-xl overflow-hidden border border-gray-200 dark:border-gray-700 shadow-sm hover:shadow-md transition-shadow">
                <div class="h-44 bg-gradient-to-br from-welfare-blue to-blue-700 flex items-center justify-center relative">
                    <svg class="w-16 h-16 text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    <span class="absolute top-3 left-3 px-2 py-0.5 bg-welfare-orange text-white text-xs font-medium rounded-full">Announcement</span>
                </div>
                <div class="p-5">
                    <p class="text-xs text-welfare-orange font-semibold uppercase tracking-wider mb-1">System Update</p>
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white">New Online Application Portal Launch</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-2 leading-relaxed">We are pleased to announce the launch of our new online application system for faster processing. The new system features a user-friendly interface, real-time tracking, and secure document upload.</p>
                    <div class="mt-4 flex items-center justify-between">
                        <p class="text-xs text-gray-400">March 15, 2026</p>
                        <a href="#" class="text-xs font-medium text-welfare-blue hover:text-welfare-blue/80">Read more →</a>
                    </div>
                </div>
            </div>

            <div x-show="filter === 'all' || filter === 'event'" class="bg-white dark:bg-gray-800 rounded-xl overflow-hidden border border-gray-200 dark:border-gray-700 shadow-sm hover:shadow-md transition-shadow">
                <div class="h-44 bg-gradient-to-br from-welfare-orange to-orange-600 flex items-center justify-center relative">
                    <svg class="w-16 h-16 text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span class="absolute top-3 left-3 px-2 py-0.5 bg-welfare-green text-white text-xs font-medium rounded-full">Event</span>
                </div>
                <div class="p-5">
                    <p class="text-xs text-welfare-green font-semibold uppercase tracking-wider mb-1">Community Outreach</p>
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white">Community Outreach Program Schedule</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-2 leading-relaxed">Schedule of community outreach programs for the first quarter has been released. Check your barangay schedule for the schedule of distribution and registration activities.</p>
                    <div class="mt-4 flex items-center justify-between">
                        <p class="text-xs text-gray-400">February 28, 2026</p>
                        <a href="#" class="text-xs font-medium text-welfare-blue hover:text-welfare-blue/80">Read more →</a>
                    </div>
                </div>
            </div>

            <div x-show="filter === 'all' || filter === 'update'" class="bg-white dark:bg-gray-800 rounded-xl overflow-hidden border border-gray-200 dark:border-gray-700 shadow-sm hover:shadow-md transition-shadow">
                <div class="h-44 bg-gradient-to-br from-welfare-green to-green-700 flex items-center justify-center relative">
                    <svg class="w-16 h-16 text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    <span class="absolute top-3 left-3 px-2 py-0.5 bg-blue-500 text-white text-xs font-medium rounded-full">Update</span>
                </div>
                <div class="p-5">
                    <p class="text-xs text-blue-500 font-semibold uppercase tracking-wider mb-1">Deadline Extension</p>
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white">Extended Application Deadlines</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-2 leading-relaxed">Application deadlines for educational assistance programs have been extended to accommodate more applicants. The new deadline is April 30, 2026.</p>
                    <div class="mt-4 flex items-center justify-between">
                        <p class="text-xs text-gray-400">February 20, 2026</p>
                        <a href="#" class="text-xs font-medium text-welfare-blue hover:text-welfare-blue/80">Read more →</a>
                    </div>
                </div>
            </div>

            <div x-show="filter === 'all' || filter === 'advisory'" class="bg-white dark:bg-gray-800 rounded-xl overflow-hidden border border-gray-200 dark:border-gray-700 shadow-sm hover:shadow-md transition-shadow">
                <div class="h-44 bg-gradient-to-br from-red-500 to-red-600 flex items-center justify-center relative">
                    <svg class="w-16 h-16 text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                    <span class="absolute top-3 left-3 px-2 py-0.5 bg-yellow-500 text-white text-xs font-medium rounded-full">Advisory</span>
                </div>
                <div class="p-5">
                    <p class="text-xs text-red-500 font-semibold uppercase tracking-wider mb-1">Weather Advisory</p>
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white">Typhoon Preparedness Advisory</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-2 leading-relaxed">In light of the approaching typhoon, the SWDO advises all residents to prepare emergency kits and stay updated with weather reports. Emergency hotlines are ready 24/7.</p>
                    <div class="mt-4 flex items-center justify-between">
                        <p class="text-xs text-gray-400">January 15, 2026</p>
                        <a href="#" class="text-xs font-medium text-welfare-blue hover:text-welfare-blue/80">Read more →</a>
                    </div>
                </div>
            </div>

            <div x-show="filter === 'all' || filter === 'announcement'" class="bg-white dark:bg-gray-800 rounded-xl overflow-hidden border border-gray-200 dark:border-gray-700 shadow-sm hover:shadow-md transition-shadow">
                <div class="h-44 bg-gradient-to-br from-purple-500 to-purple-600 flex items-center justify-center relative">
                    <svg class="w-16 h-16 text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                    <span class="absolute top-3 left-3 px-2 py-0.5 bg-welfare-orange text-white text-xs font-medium rounded-full">Announcement</span>
                </div>
                <div class="p-5">
                    <p class="text-xs text-purple-500 font-semibold uppercase tracking-wider mb-1">New Partnership</p>
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white">Partnership with Local NGOs</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-2 leading-relaxed">The SWDO has entered into partnerships with five local NGOs to expand the reach of social welfare programs to remote barangays and underserved communities.</p>
                    <div class="mt-4 flex items-center justify-between">
                        <p class="text-xs text-gray-400">January 10, 2026</p>
                        <a href="#" class="text-xs font-medium text-welfare-blue hover:text-welfare-blue/80">Read more →</a>
                    </div>
                </div>
            </div>

            <div x-show="filter === 'all' || filter === 'event'" class="bg-white dark:bg-gray-800 rounded-xl overflow-hidden border border-gray-200 dark:border-gray-700 shadow-sm hover:shadow-md transition-shadow">
                <div class="h-44 bg-gradient-to-br from-teal-500 to-teal-600 flex items-center justify-center relative">
                    <svg class="w-16 h-16 text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span class="absolute top-3 left-3 px-2 py-0.5 bg-welfare-green text-white text-xs font-medium rounded-full">Event</span>
                </div>
                <div class="p-5">
                    <p class="text-xs text-teal-500 font-semibold uppercase tracking-wider mb-1">Senior Citizen Day</p>
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white">Senior Citizens Wellness Program</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-2 leading-relaxed">A wellness program for senior citizens featuring free health check-ups, Zumba sessions, and social activities. Registration is free and open to all seniors.</p>
                    <div class="mt-4 flex items-center justify-between">
                        <p class="text-xs text-gray-400">January 5, 2026</p>
                        <a href="#" class="text-xs font-medium text-welfare-blue hover:text-welfare-blue/80">Read more →</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-12 text-center">
        <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Want to receive updates directly?</p>
        <div class="max-w-md mx-auto flex gap-3">
            <input type="email" placeholder="Enter your email address" class="flex-1 px-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 text-sm focus:ring-2 focus:ring-welfare-blue focus:border-transparent">
            <button class="px-5 py-2.5 bg-welfare-blue hover:bg-welfare-blue/90 text-white text-sm font-medium rounded-lg transition-colors whitespace-nowrap">Subscribe</button>
        </div>
    </div>
</div>
@endsection
