@extends('layouts.admin')
    @section('title', 'Edit Program')

    
@section('content')@php
        $program = [
            'id' => 1,
            'name' => 'Pantawid Pamilyang Pilipino Program (4Ps)',
            'description' => 'A human development program of the Philippine government that invests in the health and education of poor households, particularly of children aged 0-14 years old.',
            'program_type' => 'Cash Assistance',
            'assistance_type' => 'Cash Grant',
            'max_amount' => 6000,
            'total_budget' => 50000000,
            'budget_used' => 37500000,
            'start_date' => '2024-01-01',
            'end_date' => '2024-12-31',
            'eligibility_criteria' => 'Poor households identified through Listahanan 3
- Children aged 0-18 years old
- Pregnant women
- Household must meet the poverty threshold',
            'min_age' => 0,
            'max_age' => 100,
            'max_beneficiaries' => 5000,
            'is_active' => true,
            'requires_approval' => true,
            'needs_documents' => true,
        ];
    @endphp

    <div class="space-y-6">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.programs.show', $program['id']) }}" class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div>
                <h1 class="page-title">Edit Program</h1>
                <p class="text-gray-500 dark:text-gray-400 mt-1">Update program details and settings</p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.programs.update', $program['id']) }}" class="space-y-6">
            @csrf
            @method('PUT')
            <div class="card">
                <div class="card-header">
                    <h2 class="section-title">Program Details</h2>
                </div>
                <div class="card-body">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <div class="lg:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Program Name <span class="text-red-500">*</span></label>
                            <input type="text" name="name" value="{{ $program['name'] }}" class="input-field" required>
                        </div>
                        <div class="lg:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Description <span class="text-red-500">*</span></label>
                            <textarea name="description" rows="4" class="input-field" required>{{ $program['description'] }}</textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Program Type <span class="text-red-500">*</span></label>
                            <select name="program_type" class="input-field" required>
                                <option value="">Select program type</option>
                                <option {{ $program['program_type'] === 'Cash Assistance' ? 'selected' : '' }}>Cash Assistance</option>
                                <option {{ $program['program_type'] === 'Medical' ? 'selected' : '' }}>Medical</option>
                                <option {{ $program['program_type'] === 'Educational' ? 'selected' : '' }}>Educational</option>
                                <option {{ $program['program_type'] === 'Livelihood' ? 'selected' : '' }}>Livelihood</option>
                                <option {{ $program['program_type'] === 'Food & Relief' ? 'selected' : '' }}>Food & Relief</option>
                                <option {{ $program['program_type'] === 'Emergency' ? 'selected' : '' }}>Emergency</option>
                                <option {{ $program['program_type'] === 'Burial Assistance' ? 'selected' : '' }}>Burial Assistance</option>
                                <option {{ $program['program_type'] === 'Transportation' ? 'selected' : '' }}>Transportation</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Assistance Type <span class="text-red-500">*</span></label>
                            <select name="assistance_type" class="input-field" required>
                                <option value="">Select assistance type</option>
                                <option {{ $program['assistance_type'] === 'Cash Grant' ? 'selected' : '' }}>Cash Grant</option>
                                <option {{ $program['assistance_type'] === 'In-Kind' ? 'selected' : '' }}>In-Kind</option>
                                <option {{ $program['assistance_type'] === 'Service' ? 'selected' : '' }}>Service</option>
                                <option {{ $program['assistance_type'] === 'Mixed' ? 'selected' : '' }}>Mixed</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Maximum Amount per Beneficiary (₱)</label>
                            <input type="number" name="max_amount" min="0" step="0.01" value="{{ $program['max_amount'] }}" class="input-field">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Total Budget (₱) <span class="text-red-500">*</span></label>
                            <input type="number" name="total_budget" min="0" step="0.01" value="{{ $program['total_budget'] }}" class="input-field" required>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="flex-1">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Start Date <span class="text-red-500">*</span></label>
                                <input type="date" name="start_date" value="{{ $program['start_date'] }}" class="input-field" required>
                            </div>
                            <div class="flex-1">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">End Date <span class="text-red-500">*</span></label>
                                <input type="date" name="end_date" value="{{ $program['end_date'] }}" class="input-field" required>
                            </div>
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
                            <textarea name="eligibility_criteria" rows="5" class="input-field">{{ $program['eligibility_criteria'] }}</textarea>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Minimum Age</label>
                                <input type="number" name="min_age" min="0" value="{{ $program['min_age'] }}" class="input-field">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Maximum Age</label>
                                <input type="number" name="max_age" min="0" value="{{ $program['max_age'] }}" class="input-field">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Maximum Beneficiaries</label>
                                <input type="number" name="max_beneficiaries" min="0" value="{{ $program['max_beneficiaries'] }}" class="input-field">
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <input type="checkbox" id="is_active" name="is_active" value="1" class="w-4 h-4 text-[#1E3A8A] border-gray-300 rounded focus:ring-blue-500" {{ $program['is_active'] ? 'checked' : '' }}>
                            <label for="is_active" class="text-sm font-medium text-gray-700 dark:text-gray-300">Program is Active</label>
                        </div>
                        <div class="flex items-center gap-3">
                            <input type="checkbox" id="requires_approval" name="requires_approval" value="1" class="w-4 h-4 text-[#1E3A8A] border-gray-300 rounded focus:ring-blue-500" {{ $program['requires_approval'] ? 'checked' : '' }}>
                            <label for="requires_approval" class="text-sm font-medium text-gray-700 dark:text-gray-300">Require social worker approval</label>
                        </div>
                        <div class="flex items-center gap-3">
                            <input type="checkbox" id="needs_documents" name="needs_documents" value="1" class="w-4 h-4 text-[#1E3A8A] border-gray-300 rounded focus:ring-blue-500" {{ $program['needs_documents'] ? 'checked' : '' }}>
                            <label for="needs_documents" class="text-sm font-medium text-gray-700 dark:text-gray-300">Require document submission</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body flex items-center justify-end gap-3">
                    <a href="{{ route('admin.programs.show', $program['id']) }}" class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">
                        Cancel
                    </a>
                    <button type="submit" class="btn-success">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Save Changes
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection

