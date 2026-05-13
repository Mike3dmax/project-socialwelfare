@extends('layouts.guest')

@section('title', 'Frequently Asked Questions')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="text-center mb-8">
        <h1 class="text-4xl font-bold text-gray-900 dark:text-white">Frequently Asked Questions</h1>
        <p class="mt-3 text-gray-500 dark:text-gray-400">Find answers to common questions about our programs and services.</p>
    </div>

    <div x-data="{ search: '', openFaq: null }" class="space-y-6">
        <div class="relative">
            <svg class="w-5 h-5 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="text" x-model="search" placeholder="Search FAQs..." class="w-full pl-10 pr-4 py-3 border border-gray-300 dark:border-gray-600 rounded-xl bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-welfare-blue focus:border-transparent">
        </div>

        <div x-show="search === '' || 'Who can avail'.toLowerCase().includes(search.toLowerCase())" class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden shadow-sm">
            <button @click="openFaq = openFaq === 1 ? null : 1" class="w-full flex items-center justify-between px-6 py-4 text-left">
                <span class="text-sm font-medium text-gray-900 dark:text-white">Who can avail of social welfare programs?</span>
                <svg class="w-5 h-5 text-gray-400 transition-transform shrink-0" :class="openFaq === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div x-show="openFaq === 1" x-collapse class="px-6 pb-4">
                <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed">Social welfare programs are available to all qualified individuals and families who meet the specific eligibility criteria set by each program. Priority is given to marginalized and vulnerable sectors including low-income families, senior citizens, PWDs, solo parents, and those in crisis situations. Each program has its own set of qualifications, which are clearly indicated in the application form.</p>
            </div>
        </div>

        <div x-show="search === '' || 'documents'.toLowerCase().includes(search.toLowerCase()) || 'requirements'.toLowerCase().includes(search.toLowerCase())" class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden shadow-sm">
            <button @click="openFaq = openFaq === 2 ? null : 2" class="w-full flex items-center justify-between px-6 py-4 text-left">
                <span class="text-sm font-medium text-gray-900 dark:text-white">What documents are required for application?</span>
                <svg class="w-5 h-5 text-gray-400 transition-transform shrink-0" :class="openFaq === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div x-show="openFaq === 2" x-collapse class="px-6 pb-4">
                <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed">General requirements include a valid government-issued ID (e.g., Passport, Driver's License, UMID, Postal ID), proof of residence (e.g., Barangay Certificate, utility bill), and program-specific documents. The exact requirements vary per program and will be indicated in the application form. Common additional documents include income tax returns, medical certificates, school IDs, and birth certificates.</p>
            </div>
        </div>

        <div x-show="search === '' || 'how long'.toLowerCase().includes(search.toLowerCase()) || 'processing'.toLowerCase().includes(search.toLowerCase())" class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden shadow-sm">
            <button @click="openFaq = openFaq === 3 ? null : 3" class="w-full flex items-center justify-between px-6 py-4 text-left">
                <span class="text-sm font-medium text-gray-900 dark:text-white">How long does application processing take?</span>
                <svg class="w-5 h-5 text-gray-400 transition-transform shrink-0" :class="openFaq === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div x-show="openFaq === 3" x-collapse class="px-6 pb-4">
                <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed">Processing time varies by program and the completeness of submitted requirements. Typically, applications are processed within 5-15 working days from the date of submission. Complex cases or those requiring further verification may take longer. You can track your application status in real-time through your account dashboard.</p>
            </div>
        </div>

        <div x-show="search === '' || 'multiple'.toLowerCase().includes(search.toLowerCase()) || 'several'.toLowerCase().includes(search.toLowerCase())" class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden shadow-sm">
            <button @click="openFaq = openFaq === 4 ? null : 4" class="w-full flex items-center justify-between px-6 py-4 text-left">
                <span class="text-sm font-medium text-gray-900 dark:text-white">Can I apply for multiple programs?</span>
                <svg class="w-5 h-5 text-gray-400 transition-transform shrink-0" :class="openFaq === 4 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div x-show="openFaq === 4" x-collapse class="px-6 pb-4">
                <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed">Yes, you may apply for multiple programs provided you meet the eligibility criteria for each program. However, some programs have restrictions on simultaneous availment to ensure equitable distribution of resources. The system will notify you if there are any conflicts or restrictions when you submit your applications.</p>
            </div>
        </div>

        <div x-show="search === '' || 'fee'.toLowerCase().includes(search.toLowerCase()) || 'cost'.toLowerCase().includes(search.toLowerCase()) || 'free'.toLowerCase().includes(search.toLowerCase())" class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden shadow-sm">
            <button @click="openFaq = openFaq === 5 ? null : 5" class="w-full flex items-center justify-between px-6 py-4 text-left">
                <span class="text-sm font-medium text-gray-900 dark:text-white">Is there a fee for application?</span>
                <svg class="w-5 h-5 text-gray-400 transition-transform shrink-0" :class="openFaq === 5 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div x-show="openFaq === 5" x-collapse class="px-6 pb-4">
                <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed">No. All social welfare programs are <strong>FREE of charge</strong>. If anyone asks for payment in exchange for assistance or processing of applications, please report immediately to the SWDO office or call our hotline. Legitimate social welfare services are always provided at no cost to beneficiaries.</p>
            </div>
        </div>

        <div x-show="search === '' || 'status'.toLowerCase().includes(search.toLowerCase()) || 'track'.toLowerCase().includes(search.toLowerCase())" class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden shadow-sm">
            <button @click="openFaq = openFaq === 6 ? null : 6" class="w-full flex items-center justify-between px-6 py-4 text-left">
                <span class="text-sm font-medium text-gray-900 dark:text-white">How will I know the status of my application?</span>
                <svg class="w-5 h-5 text-gray-400 transition-transform shrink-0" :class="openFaq === 6 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div x-show="openFaq === 6" x-collapse class="px-6 pb-4">
                <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed">You can track your application in real-time by logging into your account and navigating to "My Applications." The system provides a detailed timeline of your application journey including submission date, review status, approval, and distribution. You will also receive email and SMS notifications for important status updates.</p>
            </div>
        </div>

        <div x-show="search === '' || 'help'.toLowerCase().includes(search.toLowerCase()) || 'assistance'.toLowerCase().includes(search.toLowerCase())" class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden shadow-sm">
            <button @click="openFaq = openFaq === 7 ? null : 7" class="w-full flex items-center justify-between px-6 py-4 text-left">
                <span class="text-sm font-medium text-gray-900 dark:text-white">What if I need help with my application?</span>
                <svg class="w-5 h-5 text-gray-400 transition-transform shrink-0" :class="openFaq === 7 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div x-show="openFaq === 7" x-collapse class="px-6 pb-4">
                <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed">You may visit our office during working hours for in-person assistance, or contact our hotline at <strong>(02) 1234-5678</strong>. Our staff will be happy to guide you through the application process. For minor concerns, you can also use the contact form on our website, and a representative will respond within 24 hours.</p>
            </div>
        </div>

        <div x-show="search === '' || 'update information'.toLowerCase().includes(search.toLowerCase()) || 'profile change'.toLowerCase().includes(search.toLowerCase())" class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden shadow-sm">
            <button @click="openFaq = openFaq === 8 ? null : 8" class="w-full flex items-center justify-between px-6 py-4 text-left">
                <span class="text-sm font-medium text-gray-900 dark:text-white">Can I update my information after submitting?</span>
                <svg class="w-5 h-5 text-gray-400 transition-transform shrink-0" :class="openFaq === 8 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div x-show="openFaq === 8" x-collapse class="px-6 pb-4">
                <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed">Yes, you can update your profile information (e.g., contact details, address) anytime from your account dashboard under "My Profile." For changes to submitted applications (e.g., updating uploaded documents), please contact the SWDO office directly or send a message through the portal to request modifications.</p>
            </div>
        </div>

        <div x-show="search === '' || 'emergency'.toLowerCase().includes(search.toLowerCase()) || 'urgent'.toLowerCase().includes(search.toLowerCase()) || 'hotline'.toLowerCase().includes(search.toLowerCase())" class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden shadow-sm">
            <button @click="openFaq = openFaq === 9 ? null : 9" class="w-full flex items-center justify-between px-6 py-4 text-left">
                <span class="text-sm font-medium text-gray-900 dark:text-white">What are the emergency hotline numbers?</span>
                <svg class="w-5 h-5 text-gray-400 transition-transform shrink-0" :class="openFaq === 9 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div x-show="openFaq === 9" x-collapse class="px-6 pb-4">
                <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed">For emergency social welfare concerns available 24/7, please call:<br>
                <strong>Emergency Hotline: 911</strong><br>
                <strong>SWDO Emergency: 155-236</strong><br>
                For non-emergency inquiries during office hours, contact (02) 1234-5678 or 0917-123-4567.</p>
            </div>
        </div>

        <div x-show="search === '' || 'office hours'.toLowerCase().includes(search.toLowerCase()) || 'location'.toLowerCase().includes(search.toLowerCase())" class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden shadow-sm">
            <button @click="openFaq = openFaq === 10 ? null : 10" class="w-full flex items-center justify-between px-6 py-4 text-left">
                <span class="text-sm font-medium text-gray-900 dark:text-white">What are your office hours and location?</span>
                <svg class="w-5 h-5 text-gray-400 transition-transform shrink-0" :class="openFaq === 10 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
            </button>
            <div x-show="openFaq === 10" x-collapse class="px-6 pb-4">
                <p class="text-sm text-gray-600 dark:text-gray-400 leading-relaxed">Our office is located at the Social Welfare and Development Office, City Hall Complex, Barangay Poblacion, Metro Manila. Office hours are Monday to Friday from 8:00 AM to 5:00 PM, and Saturday from 8:00 AM to 12:00 PM. We are closed on Sundays and public holidays.</p>
            </div>
        </div>
    </div>

    <div class="mt-10 text-center bg-gray-50 dark:bg-gray-800 rounded-xl p-8 border border-gray-200 dark:border-gray-700">
        <p class="text-gray-600 dark:text-gray-400">Still have questions? We're here to help!</p>
        <a href="{{ route('landing.contact') }}" class="mt-3 inline-flex items-center gap-2 px-5 py-2.5 bg-welfare-blue hover:bg-welfare-blue/90 text-white text-sm font-medium rounded-lg transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
            Contact Us
        </a>
    </div>
</div>
@endsection
