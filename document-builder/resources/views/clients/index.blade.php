<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Clients</h2>
    </x-slot>

    <div class="space-y-5">

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm">

            {{-- Filter bar --}}
            <form method="GET" action="{{ route('clients.index') }}" class="border-b border-gray-100">
                <div class="px-5 py-4 flex flex-wrap gap-3 items-end">

                    <div class="flex-1 min-w-[220px]">
                        <label class="block text-xs font-medium text-gray-500 mb-1">Search</label>
                        <input type="text" name="search" value="{{ $search }}" placeholder="Name, company or email…"
                               class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div class="flex gap-2 flex-shrink-0 ml-auto">
                        @can('create clients')
                        <a href="{{ route('clients.create') }}"
                           class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-lg hover:bg-indigo-700 transition-colors shadow-sm">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Add Client
                        </a>
                        @endcan
                        <button type="submit"
                                class="inline-flex items-center gap-1.5 px-4 py-2 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition-colors">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h18M7 8h10M11 12h2"/>
                            </svg>
                            Filter
                        </button>
                        @if($search !== '')
                        <a href="{{ route('clients.index') }}"
                           class="inline-flex items-center gap-1.5 px-4 py-2 bg-gray-100 text-gray-600 text-sm font-medium rounded-lg hover:bg-gray-200 transition-colors">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            Clear
                        </a>
                        @endif
                    </div>

                </div>

                <div class="px-5 py-2.5 bg-gray-50 text-xs text-gray-500">
                    @if($clients->total() > 0)
                        Showing <strong class="text-gray-700">{{ $clients->firstItem() }}</strong>
                        &ndash; <strong class="text-gray-700">{{ $clients->lastItem() }}</strong>
                        of <strong class="text-gray-700">{{ $clients->total() }}</strong> client{{ $clients->total() !== 1 ? 's' : '' }}
                    @else
                        No clients found
                    @endif
                </div>
            </form>

            {{-- Table --}}
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-100">
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Name</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Company</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Email</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Phone</th>
                            <th class="px-5 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide">Projects</th>
                            <th class="px-5 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wide">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($clients as $client)
                            <tr class="border-b border-gray-50 hover:bg-gray-50 transition-colors">
                                <td class="px-5 py-3.5 font-medium text-gray-800">{{ $client->name }}</td>
                                <td class="px-5 py-3.5 text-gray-500">{{ $client->company ?? '—' }}</td>
                                <td class="px-5 py-3.5">
                                    @if($client->email)
                                        <a href="mailto:{{ $client->email }}" class="text-indigo-600 hover:underline text-sm">{{ $client->email }}</a>
                                    @else
                                        <span class="text-gray-300">—</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-gray-500">{{ $client->phone ?? '—' }}</td>
                                <td class="px-5 py-3.5 text-center">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-blue-50 text-blue-700">
                                        {{ $client->projects_count }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <div class="inline-flex items-center gap-1">
                                        @can('edit clients')
                                            <a href="{{ route('clients.edit', $client) }}" title="Edit"
                                               class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-indigo-500 hover:bg-indigo-50 transition-colors">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                </svg>
                                            </a>
                                        @endcan
                                        @can('delete clients')
                                            <form action="{{ route('clients.destroy', $client) }}" method="POST" class="inline"
                                                  onsubmit="return confirm('Delete {{ addslashes($client->name) }}? All their projects will also be deleted.')">
                                                @csrf @method('DELETE')
                                                <button type="submit" title="Delete"
                                                        class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-red-400 hover:bg-red-50 transition-colors">
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-16 text-center">
                                    <svg class="mx-auto h-12 w-12 text-gray-200 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    @if($search !== '')
                                        <p class="text-gray-500 font-medium text-sm">No clients match your search.</p>
                                        <a href="{{ route('clients.index') }}" class="mt-2 inline-flex items-center gap-1 text-sm text-indigo-500 hover:text-indigo-700 font-medium">Clear search</a>
                                    @else
                                        <p class="text-gray-500 font-medium text-sm">No clients yet.</p>
                                        @can('create clients')
                                            <a href="{{ route('clients.create') }}" class="mt-2 inline-flex items-center gap-1 text-sm text-indigo-500 hover:text-indigo-700 font-medium">Add the first client</a>
                                        @endcan
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($clients->hasPages())
                <div class="px-5 py-4 border-t border-gray-100">
                    {{ $clients->links() }}
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
