@extends('layouts.beneficiary')

@section('content')
    <div class="py-6">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-6">
                <a href="{{ route('beneficiary.grievances.index') }}" class="inline-flex items-center gap-1 text-sm text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 12H5m7 7l-7-7 7-7"/></svg>
                    Back to Grievances
                </a>
            </div>

            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">File a Grievance</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Submit a formal complaint or concern regarding your application or assistance received</p>

            <form action="{{ route('beneficiary.grievances.store') }}" method="POST" enctype="multipart/form-data" class="mt-6 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                @csrf

                @if(request('application_id'))
                <input type="hidden" name="application_id" value="{{ request('application_id') }}">
                @endif

                <div class="p-6 space-y-6">
                    <!-- Complaint Type -->
                    <div>
                        <label for="complaint_type" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Type of Complaint <span class="text-red-500">*</span></label>
                        <select id="complaint_type" name="complaint_type" required class="input-field">
                            <option value="">Select complaint type</option>
                            <option value="Application Process">Application Process</option>
                            <option value="Delayed Processing">Delayed Processing</option>
                            <option value="Incorrect Information">Incorrect Information</option>
                            <option value="Distribution Issue">Distribution Issue</option>
                            <option value="Staff Conduct">Staff Conduct</option>
                            <option value="Program Concern">Program Concern</option>
                            <option value="Others">Others</option>
                        </select>
                        @error('complaint_type')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Related Application -->
                    <div>
                        <label for="application_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Related Application (optional)</label>
                        <select id="application_id" name="application_id" class="input-field">
                            <option value="">— Not related to a specific application —</option>
                            @foreach($applications ?? [] as $app)
                            <option value="{{ $app->id }}" {{ request('application_id') == $app->id ? 'selected' : '' }}>
                                #{{ $app->application_number }} - {{ $app->program->name ?? 'N/A' }}
                            </option>
                            @endforeach
                        </select>
                        @error('application_id')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Description of Complaint <span class="text-red-500">*</span></label>
                        <textarea id="description" name="description" rows="6" class="input-field" required placeholder="Please describe your complaint in detail. Include relevant dates, names, and any supporting information..."></textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Preferred Resolution -->
                    <div>
                        <label for="preferred_resolution" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Preferred Resolution (optional)</label>
                        <textarea id="preferred_resolution" name="preferred_resolution" rows="3" class="input-field" placeholder="How would you like this complaint to be resolved?"></textarea>
                        @error('preferred_resolution')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Evidence Upload -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Supporting Evidence (optional)</label>
                        <div class="border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-xl p-6 text-center hover:border-welfare-orange dark:hover:border-amber-400 transition-colors">
                            <input type="file" name="evidence[]" multiple class="hidden" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" id="evidence-upload">
                            <label for="evidence-upload" class="cursor-pointer">
                                <svg class="mx-auto w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                                <p class="mt-2 text-sm text-gray-600 dark:text-gray-400"><span class="font-medium text-welfare-orange">Click to upload</span> or drag and drop</p>
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-500">PDF, JPG, PNG, DOC (max 10MB each)</p>
                            </label>
                        </div>
                        @error('evidence.*')
                            <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Footer -->
                <div class="px-6 py-4 bg-gray-50 dark:bg-gray-800/50 border-t border-gray-200 dark:border-gray-700 flex items-center justify-between">
                    <p class="text-xs text-gray-500 dark:text-gray-400">Your complaint will be reviewed within 5-7 business days.</p>
                    <button type="submit" class="inline-flex items-center gap-1.5 px-6 py-2.5 text-sm font-medium text-white bg-welfare-orange rounded-lg hover:bg-amber-600 transition-colors shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Submit Grievance
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

