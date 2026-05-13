@extends('layouts.admin')
    @section('title', 'Create Program')

    
@section('content')<div class="space-y-6">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.programs.index') }}" class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div>
                <h1 class="page-title">Create Program</h1>
                <p class="text-gray-500 dark:text-gray-400 mt-1">Set up a new social welfare program</p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.programs.store') }}" class="space-y-6">
            @csrf
            <div class="card">
                <div class="card-header">
                    <h2 class="section-title">Program Details</h2>
                </div>
                <div class="card-body">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div class="lg:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Program Name <span class="text-red-500">*</span></label>
                            <input type="text" name="name" class="input-field" placeholder="Enter program name" required>
                        </div>
                        <div class="lg:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Description <span class="text-red-500">*</span></label>
                            <textarea name="description" rows="4" class="input-field" placeholder="Describe the program objectives and scope..." required></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Program Type <span class="text-red-500">*</span></label>
                            <select name="program_type" class="input-field" required>
                                <option value="">Select program type</option>
                                <option>Cash Assistance</option>
                                <option>Medical</option>
                                <option>Educational</option>
                                <option>Livelihood</option>
                                <option>Food & Relief</option>
                                <option>Emergency</option>
                                <option>Burial Assistance</option>
                                <option>Transportation</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Assistance Type <span class="text-red-500">*</span></label>
                            <select name="assistance_type" class="input-field" required>
                                <option value="">Select assistance type</option>
                                <option>Cash Grant</option>
                                <option>In-Kind</option>
                                <option>Service</option>
                                <option>Mixed</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Maximum Amount per Beneficiary (₱)</label>
                            <input type="number" name="max_amount" min="0" step="0.01" class="input-field" placeholder="0.00">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Total Budget (₱) <span class="text-red-500">*</span></label>
                            <input type="number" name="total_budget" min="0" step="0.01" class="input-field" placeholder="0.00" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Start Date <span class="text-red-500">*</span></label>
                            <input type="date" name="start_date" class="input-field" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">End Date <span class="text-red-500">*</span></label>
                            <input type="date" name="end_date" class="input-field" required>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2 class="section-title">Eligibility & Settings</h2>
                </div>
                <div class="card-body">
                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Eligibility Criteria</label>
                            <textarea name="eligibility_criteria" rows="5" class="input-field" placeholder="List the eligibility criteria for this program..."></textarea>
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Example: Age 60+, Resident of the city, Income below poverty threshold, etc.</p>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Minimum Age</label>
                                <input type="number" name="min_age" min="0" class="input-field" placeholder="0">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Maximum Age</label>
                                <input type="number" name="max_age" min="0" class="input-field" placeholder="999">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Maximum Beneficiaries</label>
                                <input type="number" name="max_beneficiaries" min="0" class="input-field" placeholder="Unlimited if blank">
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <input type="checkbox" id="is_active" name="is_active" value="1" class="w-4 h-4 text-[#1E3A8A] border-gray-300 rounded focus:ring-blue-500" checked>
                            <label for="is_active" class="text-sm font-medium text-gray-700 dark:text-gray-300">Activate program immediately</label>
                        </div>
                        <div class="flex items-center gap-3">
                            <input type="checkbox" id="requires_approval" name="requires_approval" value="1" class="w-4 h-4 text-[#1E3A8A] border-gray-300 rounded focus:ring-blue-500" checked>
                            <label for="requires_approval" class="text-sm font-medium text-gray-700 dark:text-gray-300">Require social worker approval</label>
                        </div>
                        <div class="flex items-center gap-3">
                            <input type="checkbox" id="needs_documents" name="needs_documents" value="1" class="w-4 h-4 text-[#1E3A8A] border-gray-300 rounded focus:ring-blue-500" checked>
                            <label for="needs_documents" class="text-sm font-medium text-gray-700 dark:text-gray-300">Require document submission</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body flex items-center justify-end gap-3">
                    <a href="{{ route('admin.programs.index') }}" class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">
                        Cancel
                    </a>
                    <button type="submit" class="btn-success">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Create Program
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection

