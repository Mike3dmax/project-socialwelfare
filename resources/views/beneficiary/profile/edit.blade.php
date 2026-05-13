@extends('layouts.beneficiary')

@section('content')
    <div class="py-6">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-6">
                <a href="{{ route('beneficiary.profile.show') }}" class="inline-flex items-center gap-1 text-sm text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 12H5m7 7l-7-7 7-7"/></svg>
                    Back to Profile
                </a>
            </div>

            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Edit Profile</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Update your personal information and account settings</p>

            <form action="{{ route('beneficiary.profile.update') }}" method="POST" class="mt-6 space-y-6">
                @csrf
                @method('PATCH')

                <!-- Personal Information -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Personal Information</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Update your personal details</p>
                    </div>
                    <div class="px-6 py-5">
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label for="first_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">First Name <span class="text-red-500">*</span></label>
                                <input id="first_name" type="text" name="first_name" class="input-field" value="{{ old('first_name', $beneficiary->first_name ?? '') }}" required>
                                @error('first_name')<p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="middle_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Middle Name</label>
                                <input id="middle_name" type="text" name="middle_name" class="input-field" value="{{ old('middle_name', $beneficiary->middle_name ?? '') }}">
                                @error('middle_name')<p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="last_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Last Name <span class="text-red-500">*</span></label>
                                <input id="last_name" type="text" name="last_name" class="input-field" value="{{ old('last_name', $beneficiary->last_name ?? '') }}" required>
                                @error('last_name')<p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                            </div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-4">
                            <div>
                                <label for="date_of_birth" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Date of Birth <span class="text-red-500">*</span></label>
                                <input id="date_of_birth" type="date" name="date_of_birth" class="input-field" value="{{ old('date_of_birth', isset($beneficiary->date_of_birth) ? $beneficiary->date_of_birth->format('Y-m-d') : '') }}" required>
                                @error('date_of_birth')<p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="gender" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Gender <span class="text-red-500">*</span></label>
                                <select id="gender" name="gender" class="input-field" required>
                                    <option value="">Select</option>
                                    <option value="Male" {{ old('gender', $beneficiary->gender ?? '') == 'Male' ? 'selected' : '' }}>Male</option>
                                    <option value="Female" {{ old('gender', $beneficiary->gender ?? '') == 'Female' ? 'selected' : '' }}>Female</option>
                                </select>
                                @error('gender')<p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="civil_status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Civil Status</label>
                                <select id="civil_status" name="civil_status" class="input-field">
                                    <option value="">Select</option>
                                    <option value="Single" {{ old('civil_status', $beneficiary->civil_status ?? '') == 'Single' ? 'selected' : '' }}>Single</option>
                                    <option value="Married" {{ old('civil_status', $beneficiary->civil_status ?? '') == 'Married' ? 'selected' : '' }}>Married</option>
                                    <option value="Widowed" {{ old('civil_status', $beneficiary->civil_status ?? '') == 'Widowed' ? 'selected' : '' }}>Widowed</option>
                                    <option value="Separated" {{ old('civil_status', $beneficiary->civil_status ?? '') == 'Separated' ? 'selected' : '' }}>Separated</option>
                                </select>
                                @error('civil_status')<p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Information -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Contact Information</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400">How we can reach you</p>
                    </div>
                    <div class="px-6 py-5">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Phone Number</label>
                                <input id="phone" type="text" name="phone" class="input-field" value="{{ old('phone', $beneficiary->phone ?? '') }}" placeholder="09XX-XXX-XXXX">
                                @error('phone')<p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email Address</label>
                                <input id="email" type="email" name="email" class="input-field" value="{{ old('email', auth()->user()->email) }}" readonly disabled>
                                <p class="mt-1 text-xs text-gray-400">Email cannot be changed here. Go to <a href="{{ route('profile.edit') }}" class="text-welfare-blue hover:underline">Account Settings</a>.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Address -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Address</h2>
                    </div>
                    <div class="px-6 py-5">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="sm:col-span-2">
                                <label for="address_street" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Street / Unit No.</label>
                                <input id="address_street" type="text" name="address_street" class="input-field" value="{{ old('address_street', $beneficiary->address_street ?? '') }}">
                                @error('address_street')<p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="address_barangay" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Barangay</label>
                                <input id="address_barangay" type="text" name="address_barangay" class="input-field" value="{{ old('address_barangay', $beneficiary->address_barangay ?? '') }}">
                                @error('address_barangay')<p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="address_city" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">City / Municipality</label>
                                <input id="address_city" type="text" name="address_city" class="input-field" value="{{ old('address_city', $beneficiary->address_city ?? '') }}">
                                @error('address_city')<p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="address_province" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Province</label>
                                <input id="address_province" type="text" name="address_province" class="input-field" value="{{ old('address_province', $beneficiary->address_province ?? '') }}">
                                @error('address_province')<p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="address_zipcode" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">ZIP Code</label>
                                <input id="address_zipcode" type="text" name="address_zipcode" class="input-field" value="{{ old('address_zipcode', $beneficiary->address_zipcode ?? '') }}">
                                @error('address_zipcode')<p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Government IDs -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Government IDs</h2>
                    </div>
                    <div class="px-6 py-5">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="id_type" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">ID Type</label>
                                <select id="id_type" name="id_type" class="input-field">
                                    <option value="">Select ID type</option>
                                    <option value="Philippine Passport" {{ old('id_type', $beneficiary->id_type ?? '') == 'Philippine Passport' ? 'selected' : '' }}>Philippine Passport</option>
                                    <option value="Driver's License" {{ old('id_type', $beneficiary->id_type ?? '') == "Driver's License" ? 'selected' : '' }}>Driver's License</option>
                                    <option value="UMID" {{ old('id_type', $beneficiary->id_type ?? '') == 'UMID' ? 'selected' : '' }}>UMID</option>
                                    <option value="SSS ID" {{ old('id_type', $beneficiary->id_type ?? '') == 'SSS ID' ? 'selected' : '' }}>SSS ID</option>
                                    <option value="GSIS ID" {{ old('id_type', $beneficiary->id_type ?? '') == 'GSIS ID' ? 'selected' : '' }}>GSIS ID</option>
                                    <option value="PhilHealth ID" {{ old('id_type', $beneficiary->id_type ?? '') == 'PhilHealth ID' ? 'selected' : '' }}>PhilHealth ID</option>
                                    <option value="Voter's ID" {{ old('id_type', $beneficiary->id_type ?? '') == "Voter's ID" ? 'selected' : '' }}>Voter's ID</option>
                                    <option value="National ID" {{ old('id_type', $beneficiary->id_type ?? '') == 'National ID' ? 'selected' : '' }}>National ID</option>
                                </select>
                                @error('id_type')<p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="id_number" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">ID Number</label>
                                <input id="id_number" type="text" name="id_number" class="input-field" value="{{ old('id_number', $beneficiary->id_number ?? '') }}">
                                @error('id_number')<p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Household & Economic -->
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Household & Economic Information</h2>
                    </div>
                    <div class="px-6 py-5">
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label for="household_members" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Household Members</label>
                                <input id="household_members" type="number" name="household_members" class="input-field" value="{{ old('household_members', $beneficiary->household_members ?? '') }}" min="1">
                                @error('household_members')<p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="employment_status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Employment Status</label>
                                <select id="employment_status" name="employment_status" class="input-field">
                                    <option value="">Select</option>
                                    <option value="Employed" {{ old('employment_status', $beneficiary->employment_status ?? '') == 'Employed' ? 'selected' : '' }}>Employed</option>
                                    <option value="Unemployed" {{ old('employment_status', $beneficiary->employment_status ?? '') == 'Unemployed' ? 'selected' : '' }}>Unemployed</option>
                                    <option value="Self-Employed" {{ old('employment_status', $beneficiary->employment_status ?? '') == 'Self-Employed' ? 'selected' : '' }}>Self-Employed</option>
                                    <option value="Student" {{ old('employment_status', $beneficiary->employment_status ?? '') == 'Student' ? 'selected' : '' }}>Student</option>
                                    <option value="Retired" {{ old('employment_status', $beneficiary->employment_status ?? '') == 'Retired' ? 'selected' : '' }}>Retired</option>
                                    <option value="PWD" {{ old('employment_status', $beneficiary->employment_status ?? '') == 'PWD' ? 'selected' : '' }}>PWD</option>
                                </select>
                                @error('employment_status')<p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="monthly_income" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Monthly Income (₱)</label>
                                <input id="monthly_income" type="number" name="monthly_income" step="0.01" class="input-field" value="{{ old('monthly_income', $beneficiary->monthly_income ?? '') }}">
                                @error('monthly_income')<p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Submit -->
                <div class="flex items-center justify-end gap-3">
                    <a href="{{ route('beneficiary.profile.show') }}" class="px-4 py-2.5 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors">
                        Cancel
                    </a>
                    <button type="submit" class="px-6 py-2.5 text-sm font-medium text-white bg-welfare-blue rounded-lg hover:bg-blue-800 transition-colors shadow-sm">
                        Save Changes
                    </button>
                </div>
            </form>

            <!-- Password Change Section -->
            <div class="mt-10">
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Change Password</h2>
                        <p class="text-sm text-gray-500 dark:text-gray-400">Update your account password</p>
                    </div>
                    <div class="px-6 py-5">
                        <form action="{{ route('password.update') }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <div>
                                    <label for="current_password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Current Password</label>
                                    <input id="current_password" type="password" name="current_password" class="input-field">
                                </div>
                                <div>
                                    <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">New Password</label>
                                    <input id="password" type="password" name="password" class="input-field">
                                </div>
                                <div>
                                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Confirm New Password</label>
                                    <input id="password_confirmation" type="password" name="password_confirmation" class="input-field">
                                </div>
                            </div>
                            <div class="mt-4 flex justify-end">
                                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-gray-800 dark:bg-gray-600 rounded-lg hover:bg-gray-700 dark:hover:bg-gray-500 transition-colors">
                                    Update Password
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

