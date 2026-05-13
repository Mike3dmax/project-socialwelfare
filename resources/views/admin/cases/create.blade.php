@extends('layouts.admin')
    @section('title', 'Create Case')

    
@section('content')<div x-data="{ 
        beneficiary: '',
        case_type: '',
        risk_level: '',
        description: '',
        intervention_plan: '',
        worker: '',
        opening_date: '{{ date('Y-m-d') }}'
    }" class="space-y-6">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.cases.index') }}" class="p-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div>
                <h1 class="page-title">Create New Case</h1>
                <p class="text-gray-500 dark:text-gray-400 mt-1">Open a new case for a beneficiary</p>
            </div>
        </div>

        <div class="max-w-3xl">
            <div class="card">
                <div class="card-header">
                    <h2 class="section-title">Case Information</h2>
                </div>
                <div class="card-body space-y-6">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Beneficiary *</label>
                        <select x-model="beneficiary" class="input-field">
                            <option value="">Search and select a beneficiary...</option>
                            <option value="1">BEN-2024-0001 - Maria Santos</option>
                            <option value="2">BEN-2024-0002 - Juan Dela Cruz</option>
                            <option value="3">BEN-2024-0003 - Ana Reyes</option>
                            <option value="4">BEN-2024-0004 - Carlos Bautista</option>
                            <option value="5">BEN-2024-0005 - Elena Cruz</option>
                            <option value="6">BEN-2024-0006 - Roberto Martinez</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Case Type *</label>
                            <select x-model="case_type" class="input-field">
                                <option value="">Select case type...</option>
                                <option>Medical Assistance</option>
                                <option>Educational Assistance</option>
                                <option>Livelihood Support</option>
                                <option>Food Assistance</option>
                                <option>Psychosocial Support</option>
                                <option>Housing Assistance</option>
                                <option>Legal Assistance</option>
                                <option>Child Protection</option>
                                <option>Senior Citizen Welfare</option>
                                <option>Disability Support</option>
                                <option>Family Conflict</option>
                                <option>Other</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Risk Level *</label>
                            <select x-model="risk_level" class="input-field">
                                <option value="">Select risk level...</option>
                                <option value="critical">Critical - Immediate intervention required</option>
                                <option value="high">High - Urgent attention needed</option>
                                <option value="medium">Medium - Standard monitoring</option>
                                <option value="low">Low - Minimal risk</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Case Description / Summary *</label>
                        <textarea x-model="description" rows="5" class="input-field" placeholder="Provide a detailed description of the case, including background, presenting concerns, and immediate needs..."></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Intervention Plan</label>
                        <textarea x-model="intervention_plan" rows="5" class="input-field" placeholder="Outline the planned interventions, goals, and strategies..."></textarea>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Describe the planned interventions, support services, and expected outcomes.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Assigned Social Worker *</label>
                            <select x-model="worker" class="input-field">
                                <option value="">Select worker...</option>
                                <option value="1">Social Worker Anna Reyes</option>
                                <option value="2">Social Worker Carlos Mendoza</option>
                                <option value="3">Admin User</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Opening Date</label>
                            <input x-model="opening_date" type="date" class="input-field">
                        </div>
                    </div>
                </div>
                <div class="card-footer flex items-center justify-end gap-3 px-6 py-4 border-t border-gray-200 dark:border-gray-700">
                    <a href="{{ route('admin.cases.index') }}" class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700">Cancel</a>
                    <button type="submit" class="btn-primary">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Create Case
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

