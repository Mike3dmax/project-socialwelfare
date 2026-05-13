@props(['headers' => [], 'rows' => [], 'searchable' => false, 'actions' => null, 'title' => '', 'addRoute' => null, 'addLabel' => 'Add New'])

<div x-data="{ search: '', sortField: null, sortDir: 'asc' }" class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
    @if($title || $searchable || $addRoute)
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between gap-4 flex-wrap">
            @if($title)
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $title }}</h3>
            @endif
            <div class="flex items-center gap-3 ml-auto">
                @if($searchable)
                    <div class="relative">
                        <svg class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        <input type="text" x-model="search" placeholder="Search..." class="pl-9 pr-3 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 focus:ring-2 focus:ring-welfare-blue focus:border-transparent w-48 lg:w-56">
                    </div>
                @endif
                @if($addRoute)
                    <a href="{{ $addRoute }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-welfare-blue hover:bg-welfare-blue/90 text-white text-sm font-medium rounded-lg transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                        {{ $addLabel }}
                    </a>
                @endif
            </div>
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-50 dark:bg-gray-700/50">
                    @foreach($headers as $index => $header)
                        <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                            @if(is_array($header) && isset($header['sortable']) && $header['sortable'])
                                <button @click="sortField = '{{ $header['key'] }}'; sortDir = sortDir === 'asc' ? 'desc' : 'asc'" class="inline-flex items-center gap-1 hover:text-gray-700 dark:hover:text-gray-200">
                                    {{ $header['label'] ?? $header }}
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"/></svg>
                                </button>
                            @else
                                {{ is_array($header) ? $header['label'] : $header }}
                            @endif
                        </th>
                    @endforeach
                    @if($actions)
                        <th scope="col" class="px-6 py-3 text-right text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Actions</th>
                    @endif
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse($rows as $row)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/30 transition-colors">
                        @foreach($headers as $index => $header)
                            <td class="px-6 py-4 whitespace-nowrap text-gray-700 dark:text-gray-300">
                                @if(is_array($header) && isset($header['render']))
                                    {{ $header['render']($row) }}
                                @elseif(is_array($header) && isset($header['key']))
                                    {{ data_get($row, $header['key']) }}
                                @else
                                    {{ data_get($row, is_array($header) ? ($header['key'] ?? $index) : $index) }}
                                @endif
                            </td>
                        @endforeach
                        @if($actions)
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                {{ $actions($row) }}
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ count($headers) + ($actions ? 1 : 0) }}" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center gap-2">
                                <svg class="w-12 h-12 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/></svg>
                                <p class="text-sm text-gray-500 dark:text-gray-400">No data found</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if(method_exists($rows, 'links'))
        <div class="px-6 py-3 border-t border-gray-200 dark:border-gray-700">
            {{ $rows->links() }}
        </div>
    @endif
</div>
