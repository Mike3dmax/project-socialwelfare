<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true', mobileOpen: false }" x-init="$watch('darkMode', val => localStorage.setItem('darkMode', val))" :class="{ 'dark': darkMode }">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'SWMS') }} - Empowering Communities</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="font-sans antialiased bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100">
    <nav class="fixed top-0 w-full z-50 bg-white/95 dark:bg-gray-900/95 backdrop-blur-sm border-b border-gray-200 dark:border-gray-700">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="/" class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-welfare-blue rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <span class="text-lg font-bold text-welfare-blue dark:text-white">SWMS</span>
                </a>
                <div class="hidden md:flex items-center gap-6">
                    <a href="#programs" class="text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-welfare-blue dark:hover:text-welfare-orange transition-colors">Programs</a>
                    <a href="#faq" class="text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-welfare-blue dark:hover:text-welfare-orange transition-colors">FAQ</a>
                    <a href="#contact" class="text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-welfare-blue dark:hover:text-welfare-orange transition-colors">Contact</a>
                    <a href="#announcements" class="text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-welfare-blue dark:hover:text-welfare-orange transition-colors">Announcements</a>
                </div>
                <div class="flex items-center gap-3">
                    <button @click="darkMode = !darkMode" class="p-2 rounded-lg text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors" aria-label="Toggle dark mode">
                        <svg x-show="!darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                        <svg x-show="darkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </button>
                    @auth
                        <a href="{{ auth()->check() ? (auth()->user()->isAdmin() ? route('admin.dashboard') : route('beneficiary.dashboard')) : route('login') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-welfare-blue hover:bg-welfare-blue/90 text-white text-sm font-medium rounded-lg transition-colors">
                            Dashboard
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-welfare-blue border border-welfare-blue rounded-lg hover:bg-welfare-blue hover:text-white transition-colors">Log in</a>
                        <a href="{{ route('register') }}" class="hidden sm:inline-flex items-center px-4 py-2 bg-welfare-orange hover:bg-welfare-orange/90 text-white text-sm font-medium rounded-lg transition-colors">Get Started</a>
                    @endauth
                    <button @click="mobileOpen = !mobileOpen" class="md:hidden p-2 rounded-lg text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700" aria-label="Menu">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                </div>
            </div>
            <div x-show="mobileOpen" class="md:hidden pb-4 border-t border-gray-200 dark:border-gray-700 pt-2">
                <div class="flex flex-col gap-1">
                    <a href="#programs" class="px-3 py-2 text-sm text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg">Programs</a>
                    <a href="#faq" class="px-3 py-2 text-sm text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg">FAQ</a>
                    <a href="#contact" class="px-3 py-2 text-sm text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg">Contact</a>
                    <a href="#announcements" class="px-3 py-2 text-sm text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg">Announcements</a>
                    <hr class="my-2 border-gray-200 dark:border-gray-700">
                    @guest
                        <a href="{{ route('register') }}" class="px-3 py-2 text-sm font-medium text-welfare-blue bg-welfare-blue/5 rounded-lg">Get Started</a>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    <section class="relative overflow-hidden pt-16">
        <div class="absolute inset-0 bg-gradient-to-br from-welfare-blue via-blue-800 to-welfare-orange/40 dark:from-gray-900 dark:via-blue-900 dark:to-gray-800"></div>
        <div class="absolute inset-0 opacity-10" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.4\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 md:py-32">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <div class="inline-flex items-center gap-2 px-3 py-1 bg-white/20 dark:bg-white/10 backdrop-blur-sm rounded-full text-white text-sm mb-6">
                        <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                        Serving communities since 2024
                    </div>
                    <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold text-white leading-tight">
                        Empowering Communities Through
                        <span class="text-welfare-orange">Social Welfare</span>
                    </h1>
                    <p class="mt-6 text-lg text-blue-100 max-w-xl">
                        The Social Welfare Management System streamlines the delivery of social protection programs, ensuring timely and efficient assistance to those who need it most.
                    </p>
                    <div class="mt-8 flex flex-wrap gap-4">
                        <a href="{{ route('register') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-welfare-orange hover:bg-welfare-orange/90 text-white font-semibold rounded-xl shadow-lg shadow-orange-500/25 transition-all hover:scale-105">
                            Apply Now
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                        </a>
                        <a href="#programs" class="inline-flex items-center gap-2 px-6 py-3 bg-white/20 backdrop-blur-sm hover:bg-white/30 text-white font-semibold rounded-xl border border-white/30 transition-all">
                            Learn More
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                        </a>
                    </div>
                </div>
                <div class="hidden md:flex items-center justify-center">
                    <div class="relative w-80 h-80">
                        <div class="absolute inset-0 bg-white/10 rounded-full animate-pulse"></div>
                        <div class="absolute inset-4 bg-white/20 rounded-full backdrop-blur-sm flex items-center justify-center">
                            <svg class="w-40 h-40 text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="absolute bottom-0 left-0 right-0">
            <svg viewBox="0 0 1440 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M0 100L60 90C120 80 240 60 360 55C480 50 600 60 720 65C840 70 960 70 1080 60C1200 50 1320 30 1380 20L1440 10V100H0Z" fill="currentColor" class="text-white dark:text-gray-900"/>
            </svg>
        </div>
    </section>

    <section class="py-16 bg-white dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 gap-8">
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900/30 dark:to-blue-800/20 rounded-2xl p-8 border border-blue-200 dark:border-blue-800">
                    <div class="w-12 h-12 bg-welfare-blue rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-welfare-blue dark:text-white mb-3">Our Mission</h3>
                    <p class="text-gray-600 dark:text-gray-300 leading-relaxed">To provide comprehensive social welfare services that empower individuals, families, and communities to achieve self-sufficiency and improved quality of life through accessible, equitable, and sustainable programs.</p>
                </div>
                <div class="bg-gradient-to-br from-amber-50 to-amber-100 dark:from-amber-900/30 dark:to-amber-800/20 rounded-2xl p-8 border border-amber-200 dark:border-amber-800">
                    <div class="w-12 h-12 bg-welfare-orange rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-welfare-orange dark:text-white mb-3">Our Vision</h3>
                    <p class="text-gray-600 dark:text-gray-300 leading-relaxed">A society where every individual and family enjoys a decent quality of life, with equal access to social protection, opportunities for development, and a safety net that catches no one behind.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="programs" class="py-16 bg-gray-50 dark:bg-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 dark:text-white">Programs Offered</h2>
                <p class="mt-3 text-gray-500 dark:text-gray-400 max-w-2xl mx-auto">We offer a wide range of social welfare programs designed to address the diverse needs of our community.</p>
            </div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-white dark:bg-gray-700 rounded-xl p-6 shadow-sm border border-gray-200 dark:border-gray-600 hover:shadow-md transition-shadow">
                    <div class="w-10 h-10 bg-red-100 dark:bg-red-900/30 rounded-lg flex items-center justify-center mb-3">
                        <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white">Emergency Assistance</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Immediate support for individuals and families in crisis situations including food, shelter, and medical aid.</p>
                </div>
                <div class="bg-white dark:bg-gray-700 rounded-xl p-6 shadow-sm border border-gray-200 dark:border-gray-600 hover:shadow-md transition-shadow">
                    <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900/30 rounded-lg flex items-center justify-center mb-3">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white">Educational Assistance</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Scholarships and educational support for deserving students from low-income families.</p>
                </div>
                <div class="bg-white dark:bg-gray-700 rounded-xl p-6 shadow-sm border border-gray-200 dark:border-gray-600 hover:shadow-md transition-shadow">
                    <div class="w-10 h-10 bg-green-100 dark:bg-green-900/30 rounded-lg flex items-center justify-center mb-3">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white">Medical Assistance</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Financial and medical support for individuals needing healthcare services and medicines.</p>
                </div>
                <div class="bg-white dark:bg-gray-700 rounded-xl p-6 shadow-sm border border-gray-200 dark:border-gray-600 hover:shadow-md transition-shadow">
                    <div class="w-10 h-10 bg-purple-100 dark:bg-purple-900/30 rounded-lg flex items-center justify-center mb-3">
                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white">Senior Citizen Support</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Social pensions, wellness programs, and community activities for senior citizens.</p>
                </div>
                <div class="bg-white dark:bg-gray-700 rounded-xl p-6 shadow-sm border border-gray-200 dark:border-gray-600 hover:shadow-md transition-shadow">
                    <div class="w-10 h-10 bg-orange-100 dark:bg-orange-900/30 rounded-lg flex items-center justify-center mb-3">
                        <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white">PWD Support</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Programs and services for Persons with Disabilities including assistive devices and livelihood.</p>
                </div>
                <div class="bg-white dark:bg-gray-700 rounded-xl p-6 shadow-sm border border-gray-200 dark:border-gray-600 hover:shadow-md transition-shadow">
                    <div class="w-10 h-10 bg-pink-100 dark:bg-pink-900/30 rounded-lg flex items-center justify-center mb-3">
                        <svg class="w-5 h-5 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white">Livelihood Assistance</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Skills training, seed capital, and business development support for sustainable income.</p>
                </div>
                <div class="bg-white dark:bg-gray-700 rounded-xl p-6 shadow-sm border border-gray-200 dark:border-gray-600 hover:shadow-md transition-shadow">
                    <div class="w-10 h-10 bg-teal-100 dark:bg-teal-900/30 rounded-lg flex items-center justify-center mb-3">
                        <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white">Financial Assistance</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Cash assistance and subsidies for qualified beneficiaries facing economic challenges.</p>
                </div>
                <div class="bg-white dark:bg-gray-700 rounded-xl p-6 shadow-sm border border-gray-200 dark:border-gray-600 hover:shadow-md transition-shadow">
                    <div class="w-10 h-10 bg-indigo-100 dark:bg-indigo-900/30 rounded-lg flex items-center justify-center mb-3">
                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white">Housing Assistance</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Shelter support and housing programs for displaced and homeless individuals and families.</p>
                </div>
                <div class="bg-white dark:bg-gray-700 rounded-xl p-6 shadow-sm border border-gray-200 dark:border-gray-600 hover:shadow-md transition-shadow">
                    <div class="w-10 h-10 bg-cyan-100 dark:bg-cyan-900/30 rounded-lg flex items-center justify-center mb-3">
                        <svg class="w-5 h-5 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white">Child Welfare</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Protection and development programs for children in need of special care and support.</p>
                </div>
                <div class="bg-white dark:bg-gray-700 rounded-xl p-6 shadow-sm border border-gray-200 dark:border-gray-600 hover:shadow-md transition-shadow">
                    <div class="w-10 h-10 bg-rose-100 dark:bg-rose-900/30 rounded-lg flex items-center justify-center mb-3">
                        <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white">Women's Welfare</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Support services for women including livelihood, health, and protection from violence.</p>
                </div>
                <div class="bg-white dark:bg-gray-700 rounded-xl p-6 shadow-sm border border-gray-200 dark:border-gray-600 hover:shadow-md transition-shadow">
                    <div class="w-10 h-10 bg-lime-100 dark:bg-lime-900/30 rounded-lg flex items-center justify-center mb-3">
                        <svg class="w-5 h-5 text-lime-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white">Disaster Response</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Emergency relief, evacuation support, and rehabilitation for communities affected by disasters.</p>
                </div>
                <div class="bg-white dark:bg-gray-700 rounded-xl p-6 shadow-sm border border-gray-200 dark:border-gray-600 hover:shadow-md transition-shadow">
                    <div class="w-10 h-10 bg-violet-100 dark:bg-violet-900/30 rounded-lg flex items-center justify-center mb-3">
                        <svg class="w-5 h-5 text-violet-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white">Youth Development</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Programs focused on youth empowerment, leadership training, and skills development.</p>
                </div>
            </div>
            <div class="text-center mt-8">
                <a href="{{ route('programs') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-welfare-blue hover:text-welfare-blue/80 dark:text-blue-400">
                    View all programs
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </a>
            </div>
        </div>
    </section>

    <section class="py-16 bg-white dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 dark:text-white">How to Apply</h2>
                <p class="mt-3 text-gray-500 dark:text-gray-400 max-w-2xl mx-auto">Follow these simple steps to apply for any of our social welfare programs.</p>
            </div>
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="w-16 h-16 bg-welfare-blue/10 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl font-bold text-welfare-blue">1</span>
                    </div>
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white">Create an Account</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Register on the SWMS portal with your basic information.</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-welfare-orange/10 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl font-bold text-welfare-orange">2</span>
                    </div>
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white">Choose a Program</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Browse available programs and select the one that fits your needs.</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-welfare-green/10 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl font-bold text-welfare-green">3</span>
                    </div>
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white">Submit Requirements</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Upload the required documents and complete your application.</p>
                </div>
                <div class="text-center">
                    <div class="w-16 h-16 bg-purple-100 dark:bg-purple-900/30 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <span class="text-2xl font-bold text-purple-600">4</span>
                    </div>
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white">Track & Receive</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Monitor your application status and receive assistance notifications.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 bg-gray-50 dark:bg-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 dark:text-white">Our Impact</h2>
                <p class="mt-3 text-gray-500 dark:text-gray-400 max-w-2xl mx-auto">Numbers that reflect our commitment to serving the community.</p>
            </div>
            <div x-data="{ counters: { beneficiaries: 0, assistance: 0, programs: 0, agencies: 0 }, animate() { const t = this; const vals = { beneficiaries: 15234, assistance: 28940, programs: 12, agencies: 45 }; const dur = 2000; Object.keys(vals).forEach(k => { let start = 0, step = Math.ceil(vals[k] / 60); const i = setInterval(() => { start += step; if (start >= vals[k]) { start = vals[k]; clearInterval(i); } t.counters[k] = start; }, dur / 60); }); } }" x-intersect="animate()" class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="bg-white dark:bg-gray-700 rounded-2xl p-8 text-center shadow-sm border border-gray-200 dark:border-gray-600">
                    <div class="w-14 h-14 bg-blue-100 dark:bg-blue-900/30 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-7 h-7 text-welfare-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div class="text-4xl font-extrabold text-welfare-blue dark:text-white" x-text="counters.beneficiaries.toLocaleString()">0</div>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Beneficiaries Served</p>
                </div>
                <div class="bg-white dark:bg-gray-700 rounded-2xl p-8 text-center shadow-sm border border-gray-200 dark:border-gray-600">
                    <div class="w-14 h-14 bg-green-100 dark:bg-green-900/30 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-7 h-7 text-welfare-green" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    </div>
                    <div class="text-4xl font-extrabold text-welfare-green dark:text-white" x-text="counters.assistance.toLocaleString()">0</div>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Assistance Distributed</p>
                </div>
                <div class="bg-white dark:bg-gray-700 rounded-2xl p-8 text-center shadow-sm border border-gray-200 dark:border-gray-600">
                    <div class="w-14 h-14 bg-orange-100 dark:bg-orange-900/30 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-7 h-7 text-welfare-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    </div>
                    <div class="text-4xl font-extrabold text-welfare-orange dark:text-white" x-text="counters.programs">0</div>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Active Programs</p>
                </div>
                <div class="bg-white dark:bg-gray-700 rounded-2xl p-8 text-center shadow-sm border border-gray-200 dark:border-gray-600">
                    <div class="w-14 h-14 bg-purple-100 dark:bg-purple-900/30 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-7 h-7 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                    </div>
                    <div class="text-4xl font-extrabold text-purple-600 dark:text-white" x-text="counters.agencies">0</div>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Partner Agencies</p>
                </div>
            </div>
        </div>
    </section>

    <section id="announcements" class="py-16 bg-white dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 dark:text-white">News & Announcements</h2>
                <p class="mt-3 text-gray-500 dark:text-gray-400 max-w-2xl mx-auto">Stay updated with the latest information from the Social Welfare Office.</p>
            </div>
            <div class="grid md:grid-cols-3 gap-6">
                <div class="bg-gray-50 dark:bg-gray-800 rounded-xl overflow-hidden border border-gray-200 dark:border-gray-700">
                    <div class="h-40 bg-gradient-to-br from-welfare-blue to-blue-700 flex items-center justify-center">
                        <svg class="w-12 h-12 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                    </div>
                    <div class="p-5">
                        <p class="text-xs text-welfare-orange font-semibold uppercase tracking-wider">Announcement</p>
                        <h3 class="text-sm font-bold text-gray-900 dark:text-white mt-1">New Online Application Portal Launch</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">We are pleased to announce the launch of our new online application system for faster processing.</p>
                        <p class="text-xs text-gray-400 mt-3">March 15, 2026</p>
                    </div>
                </div>
                <div class="bg-gray-50 dark:bg-gray-800 rounded-xl overflow-hidden border border-gray-200 dark:border-gray-700">
                    <div class="h-40 bg-gradient-to-br from-welfare-orange to-orange-600 flex items-center justify-center">
                        <svg class="w-12 h-12 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <div class="p-5">
                        <p class="text-xs text-welfare-green font-semibold uppercase tracking-wider">Event</p>
                        <h3 class="text-sm font-bold text-gray-900 dark:text-white mt-1">Community Outreach Program Schedule</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">Schedule of community outreach programs for the first quarter released. Check your barangay schedule.</p>
                        <p class="text-xs text-gray-400 mt-3">February 28, 2026</p>
                    </div>
                </div>
                <div class="bg-gray-50 dark:bg-gray-800 rounded-xl overflow-hidden border border-gray-200 dark:border-gray-700">
                    <div class="h-40 bg-gradient-to-br from-welfare-green to-green-700 flex items-center justify-center">
                        <svg class="w-12 h-12 text-white/50" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    </div>
                    <div class="p-5">
                        <p class="text-xs text-blue-500 font-semibold uppercase tracking-wider">Update</p>
                        <h3 class="text-sm font-bold text-gray-900 dark:text-white mt-1">Extended Application Deadlines</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-2">Application deadlines for educational assistance programs have been extended to accommodate more applicants.</p>
                        <p class="text-xs text-gray-400 mt-3">February 20, 2026</p>
                    </div>
                </div>
            </div>
            <div class="text-center mt-8">
                <a href="{{ route('announcements') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-welfare-blue hover:text-welfare-blue/80 dark:text-blue-400">
                    View all announcements
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </a>
            </div>
        </div>
    </section>

    <section id="faq" class="py-16 bg-gray-50 dark:bg-gray-800">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 dark:text-white">Frequently Asked Questions</h2>
                <p class="mt-3 text-gray-500 dark:text-gray-400">Find answers to common questions about our programs and services.</p>
            </div>
            <div x-data="{ openFaq: null }" class="space-y-3">
                <div class="bg-white dark:bg-gray-700 rounded-xl border border-gray-200 dark:border-gray-600 overflow-hidden">
                    <button @click="openFaq = openFaq === 1 ? null : 1" class="w-full flex items-center justify-between px-5 py-4 text-left">
                        <span class="text-sm font-medium text-gray-900 dark:text-white">Who can avail of social welfare programs?</span>
                        <svg class="w-5 h-5 text-gray-400 transition-transform" :class="openFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="openFaq === 1" x-collapse class="px-5 pb-4">
                        <p class="text-sm text-gray-600 dark:text-gray-400">Social welfare programs are available to all qualified individuals and families who meet the specific eligibility criteria set by each program. Priority is given to marginalized and vulnerable sectors including low-income families, senior citizens, PWDs, solo parents, and those in crisis situations.</p>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-700 rounded-xl border border-gray-200 dark:border-gray-600 overflow-hidden">
                    <button @click="openFaq = openFaq === 2 ? null : 2" class="w-full flex items-center justify-between px-5 py-4 text-left">
                        <span class="text-sm font-medium text-gray-900 dark:text-white">What documents are required for application?</span>
                        <svg class="w-5 h-5 text-gray-400 transition-transform" :class="openFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="openFaq === 2" x-collapse class="px-5 pb-4">
                        <p class="text-sm text-gray-600 dark:text-gray-400">General requirements include a valid government-issued ID, proof of residence, and program-specific documents. The exact requirements vary per program and will be indicated in the application form.</p>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-700 rounded-xl border border-gray-200 dark:border-gray-600 overflow-hidden">
                    <button @click="openFaq = openFaq === 3 ? null : 3" class="w-full flex items-center justify-between px-5 py-4 text-left">
                        <span class="text-sm font-medium text-gray-900 dark:text-white">How long does application processing take?</span>
                        <svg class="w-5 h-5 text-gray-400 transition-transform" :class="openFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="openFaq === 3" x-collapse class="px-5 pb-4">
                        <p class="text-sm text-gray-600 dark:text-gray-400">Processing time varies by program and the completeness of submitted requirements. Typically, applications are processed within 5-15 working days. You can track your application status through the portal.</p>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-700 rounded-xl border border-gray-200 dark:border-gray-600 overflow-hidden">
                    <button @click="openFaq = openFaq === 4 ? null : 4" class="w-full flex items-center justify-between px-5 py-4 text-left">
                        <span class="text-sm font-medium text-gray-900 dark:text-white">Can I apply for multiple programs?</span>
                        <svg class="w-5 h-5 text-gray-400 transition-transform" :class="openFaq === 4 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="openFaq === 4" x-collapse class="px-5 pb-4">
                        <p class="text-sm text-gray-600 dark:text-gray-400">Yes, you may apply for multiple programs provided you meet the eligibility criteria for each program. However, some programs have restrictions on simultaneous availment.</p>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-700 rounded-xl border border-gray-200 dark:border-gray-600 overflow-hidden">
                    <button @click="openFaq = openFaq === 5 ? null : 5" class="w-full flex items-center justify-between px-5 py-4 text-left">
                        <span class="text-sm font-medium text-gray-900 dark:text-white">Is there a fee for application?</span>
                        <svg class="w-5 h-5 text-gray-400 transition-transform" :class="openFaq === 5 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="openFaq === 5" x-collapse class="px-5 pb-4">
                        <p class="text-sm text-gray-600 dark:text-gray-400">No. All social welfare programs are FREE of charge. If anyone asks for payment in exchange for assistance, please report immediately to the SWDO office.</p>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-700 rounded-xl border border-gray-200 dark:border-gray-600 overflow-hidden">
                    <button @click="openFaq = openFaq === 6 ? null : 6" class="w-full flex items-center justify-between px-5 py-4 text-left">
                        <span class="text-sm font-medium text-gray-900 dark:text-white">How will I know the status of my application?</span>
                        <svg class="w-5 h-5 text-gray-400 transition-transform" :class="openFaq === 6 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="openFaq === 6" x-collapse class="px-5 pb-4">
                        <p class="text-sm text-gray-600 dark:text-gray-400">You can track your application in real-time by logging into your account and navigating to "My Applications." You will also receive email and SMS notifications for status updates.</p>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-700 rounded-xl border border-gray-200 dark:border-gray-600 overflow-hidden">
                    <button @click="openFaq = openFaq === 7 ? null : 7" class="w-full flex items-center justify-between px-5 py-4 text-left">
                        <span class="text-sm font-medium text-gray-900 dark:text-white">What if I need help with my application?</span>
                        <svg class="w-5 h-5 text-gray-400 transition-transform" :class="openFaq === 7 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="openFaq === 7" x-collapse class="px-5 pb-4">
                        <p class="text-sm text-gray-600 dark:text-gray-400">You may visit our office during working hours for assistance, or contact our hotline. Our staff will be happy to guide you through the application process.</p>
                    </div>
                </div>
                <div class="bg-white dark:bg-gray-700 rounded-xl border border-gray-200 dark:border-gray-600 overflow-hidden">
                    <button @click="openFaq = openFaq === 8 ? null : 8" class="w-full flex items-center justify-between px-5 py-4 text-left">
                        <span class="text-sm font-medium text-gray-900 dark:text-white">Can I update my information after submitting?</span>
                        <svg class="w-5 h-5 text-gray-400 transition-transform" :class="openFaq === 8 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>
                    <div x-show="openFaq === 8" x-collapse class="px-5 pb-4">
                        <p class="text-sm text-gray-600 dark:text-gray-400">Yes, you can update your profile information from your account dashboard. For changes to submitted applications, please contact the SWDO office to request modifications.</p>
                    </div>
                </div>
            </div>
            <div class="text-center mt-8">
                <a href="{{ route('faq') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-welfare-blue hover:text-welfare-blue/80 dark:text-blue-400">
                    View all FAQs
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </a>
            </div>
        </div>
    </section>

    <section id="contact" class="py-16 bg-white dark:bg-gray-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900 dark:text-white">Contact Us</h2>
                <p class="mt-3 text-gray-500 dark:text-gray-400 max-w-2xl mx-auto">We are here to help. Reach out to us through any of the following channels.</p>
            </div>
            <div class="grid md:grid-cols-2 gap-12">
                <div class="space-y-6">
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 bg-blue-100 dark:bg-blue-900/30 rounded-lg flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-welfare-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Hotline</h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400">(02) 1234-5678</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">0917-123-4567</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 bg-green-100 dark:bg-green-900/30 rounded-lg flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-welfare-green" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Email</h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400">swdo@example.gov.ph</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 bg-orange-100 dark:bg-orange-900/30 rounded-lg flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-welfare-orange" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Office Address</h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Social Welfare and Development Office<br>City Hall Complex, Barangay Poblacion<br>Metro Manila, Philippines</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 bg-red-100 dark:bg-red-900/30 rounded-lg flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Emergency Hotline</h3>
                            <p class="text-sm text-red-600 dark:text-red-400 font-semibold">911 / 155-236</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400">24/7 for urgent social welfare concerns</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-4">
                        <div class="w-10 h-10 bg-purple-100 dark:bg-purple-900/30 rounded-lg flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Office Hours</h3>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Monday to Friday: 8:00 AM - 5:00 PM</p>
                            <p class="text-sm text-gray-500 dark:text-gray-400">Saturday: 8:00 AM - 12:00 PM</p>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 dark:bg-gray-800 rounded-xl p-6 border border-gray-200 dark:border-gray-700">
                    <h3 class="text-sm font-bold text-gray-900 dark:text-white mb-4">Send us a Message</h3>
                    <form class="space-y-4">
                        <div class="grid sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Full Name</label>
                                <input type="text" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:border-welfare-blue focus:ring-welfare-blue" placeholder="Juan Dela Cruz">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Email</label>
                                <input type="email" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:border-welfare-blue focus:ring-welfare-blue" placeholder="juan@example.com">
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Subject</label>
                            <input type="text" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:border-welfare-blue focus:ring-welfare-blue" placeholder="How can we help?">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">Message</label>
                            <textarea rows="4" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 text-sm focus:border-welfare-blue focus:ring-welfare-blue" placeholder="Write your message here..."></textarea>
                        </div>
                        <button type="submit" class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-welfare-blue hover:bg-welfare-blue/90 text-white text-sm font-medium rounded-lg transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                            Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-gray-900 dark:bg-gray-950 text-gray-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center gap-2 mb-4">
                        <div class="w-8 h-8 bg-welfare-blue rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <span class="text-lg font-bold text-white">SWMS</span>
                    </div>
                    <p class="text-sm text-gray-400 leading-relaxed">The Social Welfare Management System is an integrated platform for efficient delivery of social protection programs and services.</p>
                </div>
                <div>
                    <h4 class="text-sm font-semibold text-white mb-4">Quick Links</h4>
                    <ul class="space-y-2">
                        <li><a href="#programs" class="text-sm text-gray-400 hover:text-welfare-orange transition-colors">Programs</a></li>
                        <li><a href="{{ route('faq') }}" class="text-sm text-gray-400 hover:text-welfare-orange transition-colors">FAQ</a></li>
                        <li><a href="#contact" class="text-sm text-gray-400 hover:text-welfare-orange transition-colors">Contact</a></li>
                        <li><a href="{{ route('announcements') }}" class="text-sm text-gray-400 hover:text-welfare-orange transition-colors">Announcements</a></li>
                        <li><a href="{{ route('login') }}" class="text-sm text-gray-400 hover:text-welfare-orange transition-colors">Login</a></li>
                        <li><a href="{{ route('register') }}" class="text-sm text-gray-400 hover:text-welfare-orange transition-colors">Register</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-sm font-semibold text-white mb-4">Programs</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-sm text-gray-400 hover:text-welfare-orange transition-colors">Emergency Assistance</a></li>
                        <li><a href="#" class="text-sm text-gray-400 hover:text-welfare-orange transition-colors">Educational Assistance</a></li>
                        <li><a href="#" class="text-sm text-gray-400 hover:text-welfare-orange transition-colors">Medical Assistance</a></li>
                        <li><a href="#" class="text-sm text-gray-400 hover:text-welfare-orange transition-colors">Livelihood Assistance</a></li>
                        <li><a href="#" class="text-sm text-gray-400 hover:text-welfare-orange transition-colors">Senior Citizen Support</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-sm font-semibold text-white mb-4">Follow Us</h4>
                    <div class="flex gap-3">
                        <a href="#" class="w-9 h-9 bg-gray-800 hover:bg-welfare-blue rounded-lg flex items-center justify-center transition-colors" aria-label="Facebook">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                        </a>
                        <a href="#" class="w-9 h-9 bg-gray-800 hover:bg-blue-400 rounded-lg flex items-center justify-center transition-colors" aria-label="Twitter">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg>
                        </a>
                        <a href="#" class="w-9 h-9 bg-gray-800 hover:bg-red-600 rounded-lg flex items-center justify-center transition-colors" aria-label="YouTube">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.498 6.186a3.016 3.016 0 00-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 00.502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 002.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 002.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/></svg>
                        </a>
                    </div>
                    <p class="text-xs text-gray-500 mt-4">Stay connected with us on social media for the latest updates and announcements.</p>
                </div>
            </div>
            <div class="mt-10 pt-6 border-t border-gray-800 text-center">
                <p class="text-xs text-gray-500">&copy; {{ date('Y') }} Social Welfare and Development Office. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>
