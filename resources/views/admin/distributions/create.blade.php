@extends('layouts.admin')
    @section('title', 'New Distribution')

    
@section('content')<div x-data="{ 
        method: 'cash',
        application_id: '',
        amount: '',
        release_date: '{{ date('Y-m-d') }}',
        reference: '',
        items: '',
        notes: '',
        selectedApp: null
    }" class="space-y-6">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.distributions.index') }}" class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div>
                <h1 class="page-title">New Distribution</h1>
                <p class="text-gray-500 dark:text-gray-400 mt-1">Record a new benefit distribution</p>
            </div>
        </div>

        <div class="max-w-3xl">
            <div class="card">
                <div class="card-header">
                    <h2 class="section-title">Distribution Details</h2>
                </div>
                <div class="card-body space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Select Approved Application</label>
                        <select x-model="application_id" class="input-field">
                            <option value="">Search and select an approved application...</option>
                            <option value="1">APP-2024-00123 - Maria Santos - 4Ps - ₱6,000</option>
                            <option value="2">APP-2024-00120 - Elena Cruz - Livelihood - ₱25,000</option>
                            <option value="3">APP-2024-00118 - Juan Dela Cruz - Social Pension - ₱5,000</option>
                            <option value="4">APP-2024-00115 - Ana Reyes - Medical - ₱15,000</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">Distribution Method</label>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                            <label @click="method = 'cash'" :class="method === 'cash' ? 'ring-2 ring-[#1E3A8A] bg-blue-50 dark:bg-blue-900/20 border-[#1E3A8A]' : 'border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700'" class="relative flex items-center justify-center p-4 border-2 rounded-xl cursor-pointer transition-all">
                                <div class="text-center">
                                    <svg class="w-8 h-8 mx-auto mb-2 text-[#10B981]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                    <span class="block text-sm font-medium text-gray-900 dark:text-white">Cash</span>
                                </div>
                                <input type="radio" name="method" value="cash" x-model="method" class="sr-only">
                            </label>
                            <label @click="method = 'bank_transfer'" :class="method === 'bank_transfer' ? 'ring-2 ring-[#1E3A8A] bg-blue-50 dark:bg-blue-900/20 border-[#1E3A8A]' : 'border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700'" class="relative flex items-center justify-center p-4 border-2 rounded-xl cursor-pointer transition-all">
                                <div class="text-center">
                                    <svg class="w-8 h-8 mx-auto mb-2 text-[#1E3A8A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                                    <span class="block text-sm font-medium text-gray-900 dark:text-white">Bank Transfer</span>
                                </div>
                                <input type="radio" name="method" value="bank_transfer" x-model="method" class="sr-only">
                            </label>
                            <label @click="method = 'ewallet'" :class="method === 'ewallet' ? 'ring-2 ring-[#1E3A8A] bg-blue-50 dark:bg-blue-900/20 border-[#1E3A8A]' : 'border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700'" class="relative flex items-center justify-center p-4 border-2 rounded-xl cursor-pointer transition-all">
                                <div class="text-center">
                                    <svg class="w-8 h-8 mx-auto mb-2 text-[#F59E0B]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                    <span class="block text-sm font-medium text-gray-900 dark:text-white">E-wallet</span>
                                </div>
                                <input type="radio" name="method" value="ewallet" x-model="method" class="sr-only">
                            </label>
                            <label @click="method = 'inkind'" :class="method === 'inkind' ? 'ring-2 ring-[#1E3A8A] bg-blue-50 dark:bg-blue-900/20 border-[#1E3A8A]' : 'border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700'" class="relative flex items-center justify-center p-4 border-2 rounded-xl cursor-pointer transition-all">
                                <div class="text-center">
                                    <svg class="w-8 h-8 mx-auto mb-2 text-[#8B5CF6]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                    <span class="block text-sm font-medium text-gray-900 dark:text-white">In-kind</span>
                                </div>
                                <input type="radio" name="method" value="inkind" x-model="method" class="sr-only">
                            </label>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Amount (₱)</label>
                            <input x-model="amount" type="number" step="0.01" min="0" class="input-field" placeholder="0.00">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Release Date</label>
                            <input x-model="release_date" type="date" class="input-field">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Reference Number</label>
                        <input x-model="reference" type="text" class="input-field" placeholder="e.g., BNK-2024-001234">
                    </div>

                    <div x-show="method === 'inkind'" x-cloak>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Items Distributed</label>
                        <textarea x-model="items" rows="4" class="input-field" placeholder="List the items distributed (e.g., 10kg rice, canned goods, hygiene kits...)"></textarea>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Describe each item including quantity and description.</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Photo Proof</label>
                        <x-file-upload name="proof_photo" accept="image/*" label="Upload distribution photo" />
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Notes</label>
                        <textarea x-model="notes" rows="3" class="input-field" placeholder="Additional notes about this distribution..."></textarea>
                    </div>
                </div>
                <div class="card-footer flex items-center justify-end gap-3 px-6 py-4 border-t border-gray-200 dark:border-gray-700">
                    <a href="{{ route('admin.distributions.index') }}" class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">Cancel</a>
                    <button type="submit" class="btn-primary">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"/></svg>
                        Record Distribution
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

