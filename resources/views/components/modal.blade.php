@props(['id' => 'modal', 'title' => '', 'maxWidth' => 'md'])

@php
$maxWidthClasses = [
    'sm' => 'sm:max-w-sm',
    'md' => 'sm:max-w-md',
    'lg' => 'sm:max-w-lg',
    'xl' => 'sm:max-w-xl',
    '2xl' => 'sm:max-w-2xl',
    '3xl' => 'sm:max-w-3xl',
    '4xl' => 'sm:max-w-4xl',
    '5xl' => 'sm:max-w-5xl',
][$maxWidth] ?? 'sm:max-w-lg';
@endphp

<div
    x-data="{ show: false, focusables() { let s = 'a, button, input:not([type=hidden]), textarea, select, details, [tabindex]:not([tabindex=-1])'; return [...$el.querySelectorAll(s)].filter(e => !e.hasAttribute('disabled')) }, firstFocusable() { return this.focusables()[0] }, lastFocusable() { return this.focusables().slice(-1)[0] } }"
    x-init="$watch('show', v => { if(v) { document.body.classList.add('overflow-y-hidden'); setTimeout(() => firstFocusable()?.focus(), 100) } else { document.body.classList.remove('overflow-y-hidden') } })"
    x-on:open-modal.window="$event.detail === '{{ $id }}' ? show = true : null"
    x-on:close-modal.window="$event.detail === '{{ $id }}' ? show = false : null"
    x-on:keydown.escape.window="show = false"
    x-on:keydown.tab.prevent="$event.shiftKey || (firstFocusable() && nextFocusable()?.focus())"
    x-on:keydown.shift.tab.prevent="lastFocusable()?.focus()"
    x-show="show"
    class="fixed inset-0 z-50 overflow-y-auto px-4 py-6 sm:px-0"
    style="display: none;"
    role="dialog"
    aria-modal="true"
    aria-labelledby="{{ $id }}-title"
>
    <div x-show="show" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" x-on:click="show = false" class="fixed inset-0 bg-gray-500/75 dark:bg-gray-900/80 backdrop-blur-sm"></div>
    <div x-show="show" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100" x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" class="relative bg-white dark:bg-gray-800 rounded-xl shadow-2xl border border-gray-200 dark:border-gray-700 sm:w-full {{ $maxWidthClasses }} sm:mx-auto">
        @if($title)
            <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                <h3 id="{{ $id }}-title" class="text-lg font-semibold text-gray-900 dark:text-white">{{ $title }}</h3>
                <button @click="show = false" class="p-1 rounded-lg text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors" aria-label="Close modal">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        @endif
        <div class="px-6 py-4">
            {{ $slot }}
        </div>
        @isset($footer)
            <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700 flex items-center justify-end gap-3">
                {{ $footer }}
            </div>
        @endisset
    </div>
</div>

<script>
    function nextFocusable() {
        let els = this.focusables();
        let i = els.indexOf(document.activeElement);
        return els[(i + 1) % (els.length + 1)] || this.firstFocusable();
    }
</script>
