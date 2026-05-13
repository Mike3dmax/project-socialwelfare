<x-guest-layout>
    <div x-data="{ role: '{{ old('role', 'beneficiary') }}', step: 1, password: '', passwordConfirmation: '' }" class="space-y-6">
        <div class="text-center">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Create Account</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Join the Social Welfare Management System</p>
        </div>

        <!-- Role Selection -->
        <div class="bg-gray-50 dark:bg-gray-800/50 rounded-xl p-4 border border-gray-200 dark:border-gray-700">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-3 text-center">I am registering as</label>
            <div class="flex gap-3">
                <button type="button" @click="role = 'beneficiary'" :class="role === 'beneficiary' ? 'bg-welfare-green text-white ring-2 ring-welfare-green ring-offset-2 dark:ring-offset-gray-800' : 'bg-white dark:bg-gray-700 text-gray-600 dark:text-gray-300 hover:border-welfare-green'" class="flex-1 flex flex-col items-center gap-1.5 px-4 py-3 rounded-xl border-2 border-gray-200 dark:border-gray-600 font-medium text-sm transition-all">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span>Beneficiary</span>
                </button>
                <button type="button" @click="role = 'admin'" :class="role === 'admin' ? 'bg-welfare-blue text-white ring-2 ring-welfare-blue ring-offset-2 dark:ring-offset-gray-800' : 'bg-white dark:bg-gray-700 text-gray-600 dark:text-gray-300 hover:border-welfare-blue'" class="flex-1 flex flex-col items-center gap-1.5 px-4 py-3 rounded-xl border-2 border-gray-200 dark:border-gray-600 font-medium text-sm transition-all">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    <span>Admin / Staff</span>
                </button>
            </div>
            <input type="hidden" name="role" :value="role">
        </div>

        <div class="flex items-center gap-2 mb-6">
            <div class="flex items-center gap-1 flex-1">
                <div :class="step >= 1 ? 'bg-welfare-blue text-white' : 'bg-gray-200 dark:bg-gray-600 text-gray-500'" class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold transition-colors">1</div>
                <div :class="step >= 1 ? 'bg-welfare-blue' : 'bg-gray-200 dark:bg-gray-600'" class="flex-1 h-1 rounded transition-colors"></div>
            </div>
            <div class="flex items-center gap-1 flex-1">
                <div :class="step >= 2 ? 'bg-welfare-blue text-white' : 'bg-gray-200 dark:bg-gray-600 text-gray-500'" class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold transition-colors">2</div>
            </div>
        </div>

        <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
            @csrf

            <div x-show="step === 1" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-4" x-transition:enter-end="opacity-100 translate-x-0">
                <div class="space-y-4">
                    <div>
                        <x-input-label for="name" :value="__('Full Name')" class="text-gray-700 dark:text-gray-300" />
                        <x-text-input id="name" class="block mt-1 w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:border-welfare-blue focus:ring-welfare-blue" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                        <x-input-error :messages="$errors->get('name')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="email" :value="__('Email Address')" class="text-gray-700 dark:text-gray-300" />
                        <x-text-input id="email" class="block mt-1 w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:border-welfare-blue focus:ring-welfare-blue" type="email" name="email" :value="old('email')" required autocomplete="username" />
                        <x-input-error :messages="$errors->get('email')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="password" :value="__('Password')" class="text-gray-700 dark:text-gray-300" />
                        <x-text-input id="password" class="block mt-1 w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:border-welfare-blue focus:ring-welfare-blue" type="password" name="password" required autocomplete="new-password" x-model="password" />
                        <x-input-error :messages="$errors->get('password')" class="mt-1" />
                    </div>

                    <div>
                        <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-gray-700 dark:text-gray-300" />
                        <x-text-input id="password_confirmation" class="block mt-1 w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:border-welfare-blue focus:ring-welfare-blue" type="password" name="password_confirmation" required autocomplete="new-password" x-model="passwordConfirmation" />
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1" />
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="phone" :value="__('Phone Number')" class="text-gray-700 dark:text-gray-300" />
                            <x-text-input id="phone" class="block mt-1 w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:border-welfare-blue focus:ring-welfare-blue" type="tel" name="phone" :value="old('phone')" />
                            <x-input-error :messages="$errors->get('phone')" class="mt-1" />
                        </div>
                        <div>
                            <x-input-label for="date_of_birth" :value="__('Date of Birth')" class="text-gray-700 dark:text-gray-300" />
                            <input id="date_of_birth" type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" class="block mt-1 w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:border-welfare-blue focus:ring-welfare-blue shadow-sm" />
                            <x-input-error :messages="$errors->get('date_of_birth')" class="mt-1" />
                        </div>
                    </div>

                    <div>
                        <x-input-label for="gender" :value="__('Gender')" class="text-gray-700 dark:text-gray-300" />
                        <select id="gender" name="gender" class="block mt-1 w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:border-welfare-blue focus:ring-welfare-blue shadow-sm">
                            <option value="">{{ __('Select Gender') }}</option>
                            <option value="Male" {{ old('gender') === 'Male' ? 'selected' : '' }}>{{ __('Male') }}</option>
                            <option value="Female" {{ old('gender') === 'Female' ? 'selected' : '' }}>{{ __('Female') }}</option>
                            <option value="Other" {{ old('gender') === 'Other' ? 'selected' : '' }}>{{ __('Other') }}</option>
                        </select>
                        <x-input-error :messages="$errors->get('gender')" class="mt-1" />
                    </div>
                </div>
            </div>

            <div x-show="step === 2" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-x-4" x-transition:enter-end="opacity-100 translate-x-0">
                <div class="space-y-4">
                    <template x-if="role === 'beneficiary'">
                        <div class="space-y-4">
                            <div>
                                <x-input-label for="address_street" :value="__('Street / House Number')" class="text-gray-700 dark:text-gray-300" />
                                <x-text-input id="address_street" class="block mt-1 w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:border-welfare-blue focus:ring-welfare-blue" type="text" name="address_street" :value="old('address_street')" />
                                <x-input-error :messages="$errors->get('address_street')" class="mt-1" />
                            </div>

                            <div>
                                <x-input-label for="address_barangay" :value="__('Barangay')" class="text-gray-700 dark:text-gray-300" />
                                <x-text-input id="address_barangay" class="block mt-1 w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:border-welfare-blue focus:ring-welfare-blue" type="text" name="address_barangay" :value="old('address_barangay')" />
                                <x-input-error :messages="$errors->get('address_barangay')" class="mt-1" />
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <div>
                                    <x-input-label for="city" :value="__('City / Municipality')" class="text-gray-700 dark:text-gray-300" />
                                    <x-text-input id="city" class="block mt-1 w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:border-welfare-blue focus:ring-welfare-blue" type="text" name="city" :value="old('city')" />
                                    <x-input-error :messages="$errors->get('city')" class="mt-1" />
                                </div>
                                <div>
                                    <x-input-label for="province" :value="__('Province')" class="text-gray-700 dark:text-gray-300" />
                                    <x-text-input id="province" class="block mt-1 w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:border-welfare-blue focus:ring-welfare-blue" type="text" name="province" :value="old('province')" />
                                    <x-input-error :messages="$errors->get('province')" class="mt-1" />
                                </div>
                                <div>
                                    <x-input-label for="zip_code" :value="__('ZIP Code')" class="text-gray-700 dark:text-gray-300" />
                                    <x-text-input id="zip_code" class="block mt-1 w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:border-welfare-blue focus:ring-welfare-blue" type="text" name="zip_code" :value="old('zip_code')" />
                                    <x-input-error :messages="$errors->get('zip_code')" class="mt-1" />
                                </div>
                            </div>

                            <div>
                                <x-input-label for="beneficiary_category" :value="__('Beneficiary Category')" class="text-gray-700 dark:text-gray-300" />
                                <select id="beneficiary_category" name="beneficiary_category" class="block mt-1 w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-100 focus:border-welfare-blue focus:ring-welfare-blue shadow-sm">
                                    <option value="">{{ __('Select Category') }}</option>
                                    @foreach($categories as $value => $label)
                                        <option value="{{ $value }}" {{ old('beneficiary_category') === $value ? 'selected' : '' }}>{{ __($label) }}</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('beneficiary_category')" class="mt-1" />
                            </div>

                            <div class="flex items-start gap-3 pt-2">
                                <input id="data_privacy_consent" type="checkbox" name="data_privacy_consent" value="1" class="mt-1 rounded border-gray-300 dark:border-gray-600 text-welfare-blue focus:ring-welfare-blue" {{ old('data_privacy_consent') ? 'checked' : '' }}>
                                <label for="data_privacy_consent" class="text-sm text-gray-600 dark:text-gray-400">
                                    I consent to the collection and processing of my personal data in accordance with the Data Privacy Act and for the purpose of availing social welfare programs and services.
                                    <span class="text-red-500">*</span>
                                </label>
                            </div>
                            <x-input-error :messages="$errors->get('data_privacy_consent')" class="mt-1" />
                        </div>
                    </template>
                    <template x-if="role === 'admin'">
                        <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-6 text-center border border-blue-200 dark:border-blue-800">
                            <svg class="w-12 h-12 text-welfare-blue mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                            <p class="text-sm font-medium text-welfare-blue dark:text-blue-300">Admin / Staff Account</p>
                            <p class="text-xs text-gray-600 dark:text-gray-400 mt-1">You will gain access to the administrative dashboard after registration. Your account will be active immediately.</p>
                        </div>
                    </template>
                </div>
            </div>

            <div class="flex items-center justify-between mt-6">
                <div>
                    <button type="button" x-show="step === 2" @click="step = 1" class="inline-flex items-center gap-1 text-sm font-medium text-welfare-blue hover:text-welfare-blue/80 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                        Back
                    </button>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('login') }}" class="text-sm text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 underline">Already registered?</a>
                    <button type="button" x-show="step === 1" @click="step = 2" class="inline-flex items-center gap-1.5 px-5 py-2.5 bg-welfare-blue hover:bg-welfare-blue/90 text-white text-sm font-medium rounded-lg transition-colors focus:outline-none focus:ring-2 focus:ring-welfare-blue focus:ring-offset-2 dark:focus:ring-offset-gray-800">
                        Next
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                    </button>
                    <button type="submit" x-show="step === 2" class="inline-flex items-center gap-1.5 px-6 py-2.5 bg-welfare-green hover:bg-welfare-green/90 text-white text-sm font-medium rounded-lg transition-colors focus:outline-none focus:ring-2 focus:ring-welfare-green focus:ring-offset-2 dark:focus:ring-offset-gray-800">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        Register
                    </button>
                </div>
            </div>
        </form>
    </div>
</x-guest-layout>
