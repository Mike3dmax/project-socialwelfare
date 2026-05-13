@extends('layouts.guest')

@section('title', 'Programs')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white">Our Programs</h1>
        <p class="mt-3 text-lg text-gray-500 dark:text-gray-400 max-w-3xl mx-auto">Comprehensive social welfare programs designed to uplift and empower every member of our community.</p>
    </div>

    <div x-data="{ search: '', filter: '' }" class="space-y-8">
        <div class="flex flex-col sm:flex-row gap-4">
            <div class="relative flex-1">
                <svg class="w-5 h-5 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" x-model="search" placeholder="Search programs..." class="w-full pl-10 pr-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 text-sm focus:ring-2 focus:ring-welfare-blue focus:border-transparent">
            </div>
            <select x-model="filter" class="px-4 py-2.5 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 text-sm focus:ring-2 focus:ring-welfare-blue focus:border-transparent">
                <option value="">All Categories</option>
                <option value="emergency">Emergency & Crisis</option>
                <option value="education">Education</option>
                <option value="health">Health & Medical</option>
                <option value="livelihood">Livelihood & Economic</option>
                <option value="social">Social Protection</option>
                <option value="housing">Housing & Shelter</option>
                <option value="youth">Youth & Children</option>
                <option value="women">Women & Family</option>
            </select>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden hover:shadow-md transition-shadow" x-show="search === '' || 'Emergency Assistance'.toLowerCase().includes(search.toLowerCase())">
                <div class="h-36 bg-gradient-to-r from-red-500 to-red-600 flex items-center justify-center">
                    <svg class="w-14 h-14 text-white/60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Emergency Assistance</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Immediate support for individuals and families in crisis situations including food, shelter, and medical aid.</p>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <span class="px-2.5 py-0.5 bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300 text-xs font-medium rounded-full">Emergency</span>
                        <span class="px-2.5 py-0.5 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 text-xs font-medium rounded-full">Crisis Support</span>
                    </div>
                    <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                        <h4 class="text-xs font-semibold text-gray-900 dark:text-white uppercase tracking-wider">Eligibility</h4>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Individuals and families in crisis due to fire, calamity, or other emergencies</p>
                    </div>
                    <div class="mt-3">
                        <h4 class="text-xs font-semibold text-gray-900 dark:text-white uppercase tracking-wider">Requirements</h4>
                        <ul class="text-xs text-gray-500 dark:text-gray-400 mt-1 list-disc list-inside">
                            <li>Valid ID</li>
                            <li>Barangay Certificate</li>
                            <li>Incident Report</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden hover:shadow-md transition-shadow" x-show="search === '' || 'Educational Assistance'.toLowerCase().includes(search.toLowerCase())">
                <div class="h-36 bg-gradient-to-r from-blue-500 to-blue-600 flex items-center justify-center">
                    <svg class="w-14 h-14 text-white/60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Educational Assistance</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Scholarships and educational support for deserving students from low-income families.</p>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <span class="px-2.5 py-0.5 bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-300 text-xs font-medium rounded-full">Education</span>
                        <span class="px-2.5 py-0.5 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 text-xs font-medium rounded-full">Scholarship</span>
                    </div>
                    <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                        <h4 class="text-xs font-semibold text-gray-900 dark:text-white uppercase tracking-wider">Eligibility</h4>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Students enrolled in public schools with family income below poverty threshold</p>
                    </div>
                    <div class="mt-3">
                        <h4 class="text-xs font-semibold text-gray-900 dark:text-white uppercase tracking-wider">Requirements</h4>
                        <ul class="text-xs text-gray-500 dark:text-gray-400 mt-1 list-disc list-inside">
                            <li>School ID or Enrollment Form</li>
                            <li>Income Tax Return or Certificate of Indigency</li>
                            <li>Grades Report</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden hover:shadow-md transition-shadow" x-show="search === '' || 'Medical Assistance'.toLowerCase().includes(search.toLowerCase())">
                <div class="h-36 bg-gradient-to-r from-green-500 to-green-600 flex items-center justify-center">
                    <svg class="w-14 h-14 text-white/60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                </div>
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Medical Assistance</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Financial and medical support for individuals needing healthcare services and medicines.</p>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <span class="px-2.5 py-0.5 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300 text-xs font-medium rounded-full">Health</span>
                        <span class="px-2.5 py-0.5 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 text-xs font-medium rounded-full">Medical</span>
                    </div>
                    <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                        <h4 class="text-xs font-semibold text-gray-900 dark:text-white uppercase tracking-wider">Eligibility</h4>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Indigent individuals and families needing medical treatment or hospitalization</p>
                    </div>
                    <div class="mt-3">
                        <h4 class="text-xs font-semibold text-gray-900 dark:text-white uppercase tracking-wider">Requirements</h4>
                        <ul class="text-xs text-gray-500 dark:text-gray-400 mt-1 list-disc list-inside">
                            <li>Medical Certificate</li>
                            <li>Prescription</li>
                            <li>Hospital Bill</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden hover:shadow-md transition-shadow" x-show="search === '' || 'Senior Citizen'.toLowerCase().includes(search.toLowerCase())">
                <div class="h-36 bg-gradient-to-r from-purple-500 to-purple-600 flex items-center justify-center">
                    <svg class="w-14 h-14 text-white/60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Senior Citizen Support</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Social pensions, wellness programs, and community activities for senior citizens.</p>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <span class="px-2.5 py-0.5 bg-purple-100 dark:bg-purple-900/30 text-purple-700 dark:text-purple-300 text-xs font-medium rounded-full">Social Protection</span>
                        <span class="px-2.5 py-0.5 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 text-xs font-medium rounded-full">Senior</span>
                    </div>
                    <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                        <h4 class="text-xs font-semibold text-gray-900 dark:text-white uppercase tracking-wider">Eligibility</h4>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Senior citizens aged 60 and above, with priority given to indigent seniors</p>
                    </div>
                    <div class="mt-3">
                        <h4 class="text-xs font-semibold text-gray-900 dark:text-white uppercase tracking-wider">Requirements</h4>
                        <ul class="text-xs text-gray-500 dark:text-gray-400 mt-1 list-disc list-inside">
                            <li>Senior Citizen ID</li>
                            <li>Valid ID</li>
                            <li>Barangay Certificate</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden hover:shadow-md transition-shadow" x-show="search === '' || 'PWD'.toLowerCase().includes(search.toLowerCase()) || 'Persons with Disabilities'.toLowerCase().includes(search.toLowerCase())">
                <div class="h-36 bg-gradient-to-r from-orange-500 to-orange-600 flex items-center justify-center">
                    <svg class="w-14 h-14 text-white/60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </div>
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">PWD Support</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Programs and services for Persons with Disabilities including assistive devices and livelihood.</p>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <span class="px-2.5 py-0.5 bg-orange-100 dark:bg-orange-900/30 text-orange-700 dark:text-orange-300 text-xs font-medium rounded-full">Social Protection</span>
                        <span class="px-2.5 py-0.5 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 text-xs font-medium rounded-full">Disability</span>
                    </div>
                    <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                        <h4 class="text-xs font-semibold text-gray-900 dark:text-white uppercase tracking-wider">Eligibility</h4>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Persons with Disabilities registered with the local PWD Affairs Office</p>
                    </div>
                    <div class="mt-3">
                        <h4 class="text-xs font-semibold text-gray-900 dark:text-white uppercase tracking-wider">Requirements</h4>
                        <ul class="text-xs text-gray-500 dark:text-gray-400 mt-1 list-disc list-inside">
                            <li>PWD ID</li>
                            <li>Medical Certificate</li>
                            <li>Barangay Certificate</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden hover:shadow-md transition-shadow" x-show="search === '' || 'Livelihood'.toLowerCase().includes(search.toLowerCase())">
                <div class="h-36 bg-gradient-to-r from-pink-500 to-pink-600 flex items-center justify-center">
                    <svg class="w-14 h-14 text-white/60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                </div>
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Livelihood Assistance</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Skills training, seed capital, and business development support for sustainable income.</p>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <span class="px-2.5 py-0.5 bg-pink-100 dark:bg-pink-900/30 text-pink-700 dark:text-pink-300 text-xs font-medium rounded-full">Economic</span>
                        <span class="px-2.5 py-0.5 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 text-xs font-medium rounded-full">Livelihood</span>
                    </div>
                    <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                        <h4 class="text-xs font-semibold text-gray-900 dark:text-white uppercase tracking-wider">Eligibility</h4>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Unemployed or underemployed individuals with viable business proposals</p>
                    </div>
                    <div class="mt-3">
                        <h4 class="text-xs font-semibold text-gray-900 dark:text-white uppercase tracking-wider">Requirements</h4>
                        <ul class="text-xs text-gray-500 dark:text-gray-400 mt-1 list-disc list-inside">
                            <li>Business Proposal</li>
                            <li>Valid ID</li>
                            <li>Barangay Clearance</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden hover:shadow-md transition-shadow" x-show="search === '' || 'Financial Assistance'.toLowerCase().includes(search.toLowerCase())">
                <div class="h-36 bg-gradient-to-r from-teal-500 to-teal-600 flex items-center justify-center">
                    <svg class="w-14 h-14 text-white/60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Financial Assistance</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Cash assistance and subsidies for qualified beneficiaries facing economic challenges.</p>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <span class="px-2.5 py-0.5 bg-teal-100 dark:bg-teal-900/30 text-teal-700 dark:text-teal-300 text-xs font-medium rounded-full">Economic</span>
                        <span class="px-2.5 py-0.5 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 text-xs font-medium rounded-full">Financial</span>
                    </div>
                    <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                        <h4 class="text-xs font-semibold text-gray-900 dark:text-white uppercase tracking-wider">Eligibility</h4>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Low-income individuals and families certified as indigent by the barangay</p>
                    </div>
                    <div class="mt-3">
                        <h4 class="text-xs font-semibold text-gray-900 dark:text-white uppercase tracking-wider">Requirements</h4>
                        <ul class="text-xs text-gray-500 dark:text-gray-400 mt-1 list-disc list-inside">
                            <li>Certificate of Indigency</li>
                            <li>Valid ID</li>
                            <li>Application Form</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden hover:shadow-md transition-shadow" x-show="search === '' || 'Housing'.toLowerCase().includes(search.toLowerCase())">
                <div class="h-36 bg-gradient-to-r from-indigo-500 to-indigo-600 flex items-center justify-center">
                    <svg class="w-14 h-14 text-white/60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Housing Assistance</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Shelter support and housing programs for displaced and homeless individuals and families.</p>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <span class="px-2.5 py-0.5 bg-indigo-100 dark:bg-indigo-900/30 text-indigo-700 dark:text-indigo-300 text-xs font-medium rounded-full">Housing</span>
                        <span class="px-2.5 py-0.5 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 text-xs font-medium rounded-full">Shelter</span>
                    </div>
                    <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                        <h4 class="text-xs font-semibold text-gray-900 dark:text-white uppercase tracking-wider">Eligibility</h4>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Displaced families, informal settlers, and victims of calamity</p>
                    </div>
                    <div class="mt-3">
                        <h4 class="text-xs font-semibold text-gray-900 dark:text-white uppercase tracking-wider">Requirements</h4>
                        <ul class="text-xs text-gray-500 dark:text-gray-400 mt-1 list-disc list-inside">
                            <li>Proof of Displacement</li>
                            <li>Barangay Certification</li>
                            <li>Valid ID</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden hover:shadow-md transition-shadow" x-show="search === '' || 'Child Welfare'.toLowerCase().includes(search.toLowerCase()) || 'Children'.toLowerCase().includes(search.toLowerCase())">
                <div class="h-36 bg-gradient-to-r from-cyan-500 to-cyan-600 flex items-center justify-center">
                    <svg class="w-14 h-14 text-white/60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/></svg>
                </div>
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Child Welfare</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Protection and development programs for children in need of special care and support.</p>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <span class="px-2.5 py-0.5 bg-cyan-100 dark:bg-cyan-900/30 text-cyan-700 dark:text-cyan-300 text-xs font-medium rounded-full">Social Protection</span>
                        <span class="px-2.5 py-0.5 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 text-xs font-medium rounded-full">Children</span>
                    </div>
                    <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                        <h4 class="text-xs font-semibold text-gray-900 dark:text-white uppercase tracking-wider">Eligibility</h4>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Children aged 0-17 years in need of special protection or at risk</p>
                    </div>
                    <div class="mt-3">
                        <h4 class="text-xs font-semibold text-gray-900 dark:text-white uppercase tracking-wider">Requirements</h4>
                        <ul class="text-xs text-gray-500 dark:text-gray-400 mt-1 list-disc list-inside">
                            <li>Birth Certificate</li>
                            <li>Parent/Guardian ID</li>
                            <li>Social Case Study Report</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden hover:shadow-md transition-shadow" x-show="search === '' || 'Women'.toLowerCase().includes(search.toLowerCase())">
                <div class="h-36 bg-gradient-to-r from-rose-500 to-rose-600 flex items-center justify-center">
                    <svg class="w-14 h-14 text-white/60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </div>
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Women's Welfare</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Support services for women including livelihood, health, and protection from violence.</p>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <span class="px-2.5 py-0.5 bg-rose-100 dark:bg-rose-900/30 text-rose-700 dark:text-rose-300 text-xs font-medium rounded-full">Social Protection</span>
                        <span class="px-2.5 py-0.5 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 text-xs font-medium rounded-full">Women</span>
                    </div>
                    <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                        <h4 class="text-xs font-semibold text-gray-900 dark:text-white uppercase tracking-wider">Eligibility</h4>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Women in need of support, especially victims of violence and disadvantaged women</p>
                    </div>
                    <div class="mt-3">
                        <h4 class="text-xs font-semibold text-gray-900 dark:text-white uppercase tracking-wider">Requirements</h4>
                        <ul class="text-xs text-gray-500 dark:text-gray-400 mt-1 list-disc list-inside">
                            <li>Valid ID</li>
                            <li>Barangay Certificate</li>
                            <li>Protection Order (if applicable)</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden hover:shadow-md transition-shadow" x-show="search === '' || 'Disaster Response'.toLowerCase().includes(search.toLowerCase())">
                <div class="h-36 bg-gradient-to-r from-lime-500 to-lime-600 flex items-center justify-center">
                    <svg class="w-14 h-14 text-white/60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 21v-4m0 0V5a2 2 0 012-2h6.5l1 1H21l-3 6 3 6h-8.5l-1-1H5a2 2 0 00-2 2zm9-13.5V9"/></svg>
                </div>
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Disaster Response</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Emergency relief, evacuation support, and rehabilitation for communities affected by disasters.</p>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <span class="px-2.5 py-0.5 bg-lime-100 dark:bg-lime-900/30 text-lime-700 dark:text-lime-300 text-xs font-medium rounded-full">Emergency</span>
                        <span class="px-2.5 py-0.5 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 text-xs font-medium rounded-full">Disaster</span>
                    </div>
                    <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                        <h4 class="text-xs font-semibold text-gray-900 dark:text-white uppercase tracking-wider">Eligibility</h4>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Individuals and families affected by natural or man-made disasters</p>
                    </div>
                    <div class="mt-3">
                        <h4 class="text-xs font-semibold text-gray-900 dark:text-white uppercase tracking-wider">Requirements</h4>
                        <ul class="text-xs text-gray-500 dark:text-gray-400 mt-1 list-disc list-inside">
                            <li>Barangay Incident Report</li>
                            <li>Valid ID</li>
                            <li>Damage Assessment Form</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden hover:shadow-md transition-shadow" x-show="search === '' || 'Youth'.toLowerCase().includes(search.toLowerCase()) || 'Youth Development'.toLowerCase().includes(search.toLowerCase())">
                <div class="h-36 bg-gradient-to-r from-violet-500 to-violet-600 flex items-center justify-center">
                    <svg class="w-14 h-14 text-white/60" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
                <div class="p-6">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Youth Development</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Programs focused on youth empowerment, leadership training, and skills development.</p>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <span class="px-2.5 py-0.5 bg-violet-100 dark:bg-violet-900/30 text-violet-700 dark:text-violet-300 text-xs font-medium rounded-full">Youth</span>
                        <span class="px-2.5 py-0.5 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 text-xs font-medium rounded-full">Development</span>
                    </div>
                    <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
                        <h4 class="text-xs font-semibold text-gray-900 dark:text-white uppercase tracking-wider">Eligibility</h4>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Out-of-school youth and young adults aged 15-30 years old</p>
                    </div>
                    <div class="mt-3">
                        <h4 class="text-xs font-semibold text-gray-900 dark:text-white uppercase tracking-wider">Requirements</h4>
                        <ul class="text-xs text-gray-500 dark:text-gray-400 mt-1 list-disc list-inside">
                            <li>Valid ID</li>
                            <li>Barangay Clearance</li>
                            <li>Certificate of Enrollment (if applicable)</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center mt-12">
        <a href="{{ route('register') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-welfare-orange hover:bg-welfare-orange/90 text-white font-semibold rounded-xl shadow-lg shadow-orange-500/25 transition-all hover:scale-105">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
            Apply Now
        </a>
    </div>
</div>
@endsection
