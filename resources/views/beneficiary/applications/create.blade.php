@extends('layouts.beneficiary')

@section('content')
    <div class="py-6">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-6">
                <a href="{{ route('beneficiary.applications.index') }}" class="inline-flex items-center gap-1 text-sm text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 12H5m7 7l-7-7 7-7"/></svg>
                    Back to Applications
                </a>
            </div>

            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">New Application</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Fill out the form below to apply for assistance</p>

            <div x-data="applicationWizard()" class="mt-6">
                <!-- Progress Steps -->
                <div class="mb-8">
                    <div class="flex items-center justify-between">
                        <template x-for="(step, index) in steps" :key="index">
                            <div class="flex items-center" :class="{'flex-1': index < steps.length - 1}">
                                <div class="flex items-center gap-2">
                                    <div :class="currentStep > index ? 'bg-welfare-green text-white' : (currentStep === index ? 'bg-welfare-blue text-white' : 'bg-gray-200 dark:bg-gray-700 text-gray-500 dark:text-gray-400')" class="w-9 h-9 rounded-full flex items-center justify-center text-sm font-bold transition-colors duration-300">
                                        <template x-if="currentStep > index">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        </template>
                                        <template x-if="currentStep <= index">
                                            <span x-text="index + 1"></span>
                                        </template>
                                    </div>
                                    <span class="text-sm font-medium" :class="currentStep >= index ? 'text-welfare-blue dark:text-blue-300' : 'text-gray-400 dark:text-gray-500'" x-text="step"></span>
                                </div>
                                <div x-show="index < steps.length - 1" class="flex-1 mx-4 h-0.5 rounded" :class="currentStep > index ? 'bg-welfare-green' : 'bg-gray-200 dark:bg-gray-700'"></div>
                            </div>
                        </template>
                    </div>
                </div>

                <form action="{{ route('beneficiary.applications.store') }}" method="POST" enctype="multipart/form-data" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                    @csrf

                    <!-- Step 1: Select Program -->
                    <div x-show="currentStep === 0" class="p-6" x-cloak>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-1">Select Program</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Choose the assistance program you want to apply for</p>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @forelse($programs ?? [] as $program)
                            <label class="relative border-2 rounded-xl p-5 cursor-pointer transition-all duration-200" :class="selectedProgram == {{ $program->id }} ? 'border-welfare-blue bg-blue-50 dark:bg-blue-900/20 shadow-sm' : 'border-gray-200 dark:border-gray-700 hover:border-gray-300 dark:hover:border-gray-600'">
                                <input type="radio" name="program_id" value="{{ $program->id }}" x-model="selectedProgram" class="sr-only" required>
                                <div class="flex items-start gap-3">
                                    <div class="w-10 h-10 rounded-lg bg-welfare-blue/10 flex items-center justify-center shrink-0">
                                        <svg class="w-5 h-5 text-welfare-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-gray-900 dark:text-white" x-text="'{{ $program->name }}'"></p>
                                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">{{ $program->program_type }}</p>
                                        <p class="text-xs text-gray-400 dark:text-gray-500 mt-1.5">{{ Str::limit($program->description, 100) }}</p>
                                    </div>
                                </div>
                                <div x-show="selectedProgram == {{ $program->id }}" class="absolute top-3 right-3">
                                    <svg class="w-5 h-5 text-welfare-blue" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                </div>
                            </label>
                            @empty
                            <div class="col-span-2 text-center py-8 text-gray-500 dark:text-gray-400">
                                No programs available at the moment.
                            </div>
                            @endforelse
                        </div>
                        @error('program_id')
                            <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Step 2: Reason & Details -->
                    <div x-show="currentStep === 1" class="p-6" x-cloak>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-1">Application Details</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Provide information about your situation</p>
                        <div class="space-y-4">
                            <div>
                                <label for="reason_for_assistance" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Reason for Assistance <span class="text-red-500">*</span></label>
                                <textarea id="reason_for_assistance" name="reason_for_assistance" rows="5" class="input-field" required placeholder="Explain why you need this assistance. Include details about your current situation..."></textarea>
                                @error('reason_for_assistance')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="previous_assistance" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Previous Assistance Received</label>
                                <textarea id="previous_assistance" name="previous_assistance" rows="3" class="input-field" placeholder="Have you received assistance from any agency before? If yes, please provide details..."></textarea>
                                @error('previous_assistance')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="household_income" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Monthly Household Income</label>
                                <div class="relative">
                                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500 dark:text-gray-400">₱</span>
                                    <input id="household_income" type="number" name="household_income" step="0.01" class="input-field pl-8" placeholder="0.00">
                                </div>
                                @error('household_income')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Step 3: Upload Documents -->
                    <div x-show="currentStep === 2" class="p-6" x-cloak>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-1">Upload Requirements</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Submit your supporting documents and finalize the application</p>
                        <div class="space-y-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Upload Required Documents</label>
                                <div class="border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-xl p-6 text-center hover:border-welfare-blue dark:hover:border-blue-400 transition-colors cursor-pointer" x-data="{ dragging: false }" @@dragover.prevent="dragging = true" @@dragleave.prevent="dragging = false" @@drop.prevent="dragging = false">
                                    <input type="file" name="documents[]" multiple class="hidden" accept=".pdf,.jpg,.jpeg,.png" id="file-upload">
                                    <label for="file-upload" class="cursor-pointer">
                                        <svg class="mx-auto w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                                        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400"><span class="font-medium text-welfare-blue">Click to upload</span> or drag and drop</p>
                                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-500">PDF, JPG, PNG (max 10MB each)</p>
                                    </label>
                                </div>
                                @error('documents.*')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-4 border border-blue-200 dark:border-blue-800">
                                <div class="flex items-start gap-3">
                                    <svg class="w-5 h-5 text-welfare-blue mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <div>
                                        <p class="text-sm font-medium text-welfare-blue dark:text-blue-300">Declaration of Truthfulness</p>
                                        <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">I declare that all information provided in this application is true and correct to the best of my knowledge. I authorize the Social Welfare Office to verify my details with relevant government agencies and institutions.</p>
                                    </div>
                                </div>
                                <label class="flex items-center gap-2 mt-3">
                                    <input type="checkbox" name="consent" required class="rounded border-gray-300 dark:border-gray-600 text-welfare-blue focus:ring-welfare-blue">
                                    <span class="text-sm text-gray-700 dark:text-gray-300">I agree to the above declaration <span class="text-red-500">*</span></span>
                                </label>
                                @error('consent')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="signature" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Digital Signature <span class="text-red-500">*</span></label>
                                <input id="signature" type="text" name="signature" class="input-field font-signature" required placeholder="Type your full name as digital signature">
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Type your full legal name. This serves as your digital signature.</p>
                                @error('signature')
                                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Navigation Footer -->
                    <div class="px-6 py-4 bg-gray-50 dark:bg-gray-800/50 border-t border-gray-200 dark:border-gray-700 flex items-center justify-between">
                        <button type="button" x-show="currentStep > 0" @@click="prevStep()" class="inline-flex items-center gap-1.5 px-4 py-2.5 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors" x-cloak>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 12H5m7 7l-7-7 7-7"/></svg>
                            Previous
                        </button>
                        <div></div>
                        <button type="button" x-show="currentStep < steps.length - 1" @@click="nextStep()" class="inline-flex items-center gap-1.5 px-4 py-2.5 text-sm font-medium text-white bg-welfare-blue rounded-lg hover:bg-blue-800 transition-colors shadow-sm" x-cloak>
                            Next
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-7-7l7 7-7 7"/></svg>
                        </button>
                        <button type="submit" x-show="currentStep === steps.length - 1" class="inline-flex items-center gap-1.5 px-6 py-2.5 text-sm font-medium text-white bg-welfare-green rounded-lg hover:bg-emerald-600 transition-colors shadow-sm" x-cloak>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                            Submit Application
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

<script>
function applicationWizard() {
    return {
        steps: ['Select Program', 'Details', 'Upload & Consent'],
        currentStep: 0,
        selectedProgram: null,
        nextStep() {
            if (this.currentStep < this.steps.length - 1) this.currentStep++;
        },
        prevStep() {
            if (this.currentStep > 0) this.currentStep--;
        }
    }
}
</script>

