@extends('layouts.admin')
    @section('title', 'System Settings')

    
@section('content')<div x-data="{ activeTab: 'agency' }" class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="page-title">System Settings</h1>
                <p class="text-gray-500 dark:text-gray-400 mt-1">Configure system preferences and agency information</p>
            </div>
        </div>

        <div class="card">
            <div class="border-b border-gray-200 dark:border-gray-700">
                <nav class="flex overflow-x-auto">
                    <button @click="activeTab = 'agency'" :class="activeTab === 'agency' ? 'tab-active' : 'tab-inactive'" class="px-6 py-4 text-sm font-medium border-b-2 whitespace-nowrap">
                        <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        Agency Information
                    </button>
                    <button @click="activeTab = 'processing'" :class="activeTab === 'processing' ? 'tab-active' : 'tab-inactive'" class="px-6 py-4 text-sm font-medium border-b-2 whitespace-nowrap">
                        <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Processing
                    </button>
                    <button @click="activeTab = 'privacy'" :class="activeTab === 'privacy' ? 'tab-active' : 'tab-inactive'" class="px-6 py-4 text-sm font-medium border-b-2 whitespace-nowrap">
                        <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        Data Privacy
                    </button>
                </nav>
            </div>

            <div x-show="activeTab === 'agency'" class="card-body">
                <div class="max-w-2xl space-y-6">
                    <div>
                        <h2 class="section-title">Agency Information</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Update your agency's contact information and details.</p>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Agency Name</label>
                            <input type="text" class="input-field" value="Municipal Social Welfare and Development Office" placeholder="Enter agency name">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Address</label>
                            <textarea rows="2" class="input-field" placeholder="Enter agency address">123 Rizal Street, Barangay Central, Quezon City, Metro Manila</textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Hotline Number</label>
                            <input type="text" class="input-field" value="(02) 1234-5678" placeholder="Enter hotline">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Email Address</label>
                            <input type="email" class="input-field" value="mswdo@example.gov.ph" placeholder="Enter email">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Emergency Hotline</label>
                            <input type="text" class="input-field" value="(02) 9876-5432" placeholder="Enter emergency hotline">
                        </div>
                    </div>
                </div>
            </div>

            <div x-show="activeTab === 'processing'" x-cloak class="card-body">
                <div class="max-w-2xl space-y-6">
                    <div>
                        <h2 class="section-title">Processing Settings</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Configure application processing timelines and defaults.</p>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Application Processing Days</label>
                            <input type="number" class="input-field" value="15" min="1" max="90">
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Maximum days to process an application before auto-escalation.</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Review Reminder (Days)</label>
                            <input type="number" class="input-field" value="3" min="1" max="30">
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Days before deadline to send review reminder.</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Default Payout Schedule</label>
                            <select class="input-field">
                                <option>Every 1st of the Month</option>
                                <option>Every 15th of the Month</option>
                                <option>Every Last Day of the Month</option>
                                <option>Quarterly</option>
                                <option>Custom</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div x-show="activeTab === 'privacy'" x-cloak class="card-body">
                <div class="max-w-2xl space-y-6">
                    <div>
                        <h2 class="section-title">Data Privacy Consent</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Manage the data privacy consent statement displayed during registration.</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Consent Statement</label>
                        <textarea rows="8" class="input-field" placeholder="Enter data privacy consent statement...">By registering as a beneficiary of the Municipal Social Welfare and Development Office (MSWDO), I hereby give my full consent for the collection, processing, storage, and sharing of my personal data and sensitive personal information as provided herein. I understand that my data will be used solely for the purpose of determining my eligibility for social welfare programs and services. I acknowledge my rights under the Data Privacy Act of 2012 (RA 10173) and confirm that all information provided is true and accurate to the best of my knowledge.</textarea>
                    </div>
                    <div class="mt-2 p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg border border-blue-200 dark:border-blue-800">
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-[#1E3A8A] dark:text-blue-400 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
                            <p class="text-sm text-gray-600 dark:text-gray-400">This consent statement will be shown to all beneficiaries during registration. Ensure it complies with the Data Privacy Act of 2012 (RA 10173) and relevant IRR.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700 flex items-center justify-end gap-3">
                <button class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">Cancel</button>
                <button class="btn-primary">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Save Settings
                </button>
            </div>
        </div>
    </div>
@endsection

