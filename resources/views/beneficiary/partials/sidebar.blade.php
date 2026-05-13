<aside :class="{'translate-x-0': sidebarOpen, '-translate-x-full': !sidebarOpen}" class="fixed inset-y-0 left-0 z-30 w-64 bg-white dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700 shadow-lg transform transition-transform duration-200 ease-in-out lg:translate-x-0 lg:static lg:z-auto flex flex-col">
    <div class="flex items-center justify-between h-16 px-4 border-b border-gray-200 dark:border-gray-700 shrink-0">
        <a href="{{ route('beneficiary.dashboard') }}" class="flex items-center gap-2">
            <div class="w-8 h-8 bg-welfare-blue rounded-lg flex items-center justify-center">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            <span class="text-lg font-bold text-welfare-blue dark:text-white">Portal</span>
        </a>
        <button @@click="sidebarOpen = false" class="lg:hidden p-1 rounded-lg text-gray-400 hover:text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>

    <div class="flex-1 overflow-y-auto py-4 px-3 space-y-1">
        <!-- Dashboard -->
        <a href="{{ route('beneficiary.dashboard') }}"
            class="sidebar-link {{ request()->routeIs('beneficiary.dashboard') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            <span>Dashboard</span>
        </a>

        <!-- My Applications -->
        <a href="{{ route('beneficiary.applications.index') }}"
            class="sidebar-link {{ request()->routeIs('beneficiary.applications.*') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            <span>My Applications</span>
        </a>

        <!-- Assistance History -->
        <a href="{{ route('beneficiary.distributions.index') }}"
            class="sidebar-link {{ request()->routeIs('beneficiary.distributions.*') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            <span>Assistance History</span>
        </a>

        <!-- File Grievance -->
        <a href="{{ route('beneficiary.grievances.index') }}"
            class="sidebar-link {{ request()->routeIs('beneficiary.grievances.*') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>File Grievance</span>
        </a>

        <!-- Messages -->
        <a href="{{ route('beneficiary.messages.index') }}"
            class="sidebar-link {{ request()->routeIs('beneficiary.messages.*') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
            <span>Messages</span>
            <span x-show="unreadMessageCount > 0" x-text="unreadMessageCount" class="ml-auto bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full"></span>
        </a>

        <div class="pt-4 mt-4 border-t border-gray-200 dark:border-gray-700">
            <!-- My Profile -->
            <a href="{{ route('beneficiary.profile.show') }}"
                class="sidebar-link {{ request()->routeIs('beneficiary.profile.*') ? 'sidebar-link-active' : 'sidebar-link-inactive' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                <span>My Profile</span>
            </a>
        </div>
    </div>

    <div class="p-4 border-t border-gray-200 dark:border-gray-700 shrink-0">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-full bg-welfare-blue flex items-center justify-center text-white text-sm font-bold">
                {{ substr(Auth::user()->name, 0, 1) }}
            </div>
            <div class="flex-1 min-w-0">
                <p class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ Auth::user()->name }}</p>
                <p class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ Auth::user()->email }}</p>
            </div>
        </div>
    </div>
</aside>

<style>
    .sidebar-link {
        @apply flex items-center gap-3 px-3 py-2.5 text-sm font-medium rounded-lg transition-colors duration-150;
    }
    .sidebar-link-active {
        @apply bg-welfare-blue/10 text-welfare-blue dark:bg-welfare-blue/20 dark:text-blue-300;
    }
    .sidebar-link-inactive {
        @apply text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 hover:text-gray-900 dark:hover:text-white;
    }
</style>
