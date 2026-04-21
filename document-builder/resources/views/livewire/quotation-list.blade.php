<div>
    {{-- Top bar: Search + Filter toggle + New Quotation --}}
    <div class="flex flex-col sm:flex-row gap-3 mb-4">
        {{-- Search --}}
        <div class="flex-1 relative">
            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 1 0 5 11a6 6 0 0 0 12 0z"/>
                </svg>
            </div>
            <input
                wire:model.live="search"
                type="text"
                placeholder="Search by reference, subject, client or project…"
                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm pl-9"
                autocomplete="off"
            />
        </div>

        {{-- Filter toggle button --}}
        <button
            wire:click="toggleFilters"
            type="button"
            class="inline-flex items-center gap-2 px-4 py-2 rounded-md border text-sm font-medium transition-colors
                   {{ $showFilters ? 'bg-indigo-50 border-indigo-300 text-indigo-700' : 'bg-white border-gray-300 text-gray-700 hover:bg-gray-50' }}"
        >
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h18M7 8h10M11 12h2"/>
            </svg>
            Filters
            @if($activeFilterCount > 0)
                <span class="inline-flex items-center justify-center w-5 h-5 rounded-full bg-indigo-600 text-white text-xs font-bold">
                    {{ $activeFilterCount }}
                </span>
            @endif
        </button>

        {{-- New Quotation --}}
        @can('create quotations')
        <a href="{{ route('quotations.create') }}"
           class="inline-flex items-center justify-center gap-1 px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700 transition-colors whitespace-nowrap">
            + New Quotation
        </a>
        @endcan
    </div>

    {{-- Filter panel (always in DOM — hidden via CSS to prevent morphdom duplication) --}}
    <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 mb-4" style="{{ $showFilters ? '' : 'display:none' }}">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

            {{-- Status --}}
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Status</label>
                <select wire:model.live="statusFilter"
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                    <option value="">All Statuses</option>
                    <option value="draft">Draft</option>
                    <option value="sent">Sent</option>
                    <option value="accepted">Accepted</option>
                    <option value="rejected">Rejected</option>
                </select>
            </div>

            {{-- Client --}}
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Client</label>
                <select wire:model.live="clientFilter"
                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                    <option value="">All Clients</option>
                    @foreach($clients as $client)
                        <option value="{{ $client->id }}">
                            {{ $client->name }}{{ $client->company ? ' — ' . $client->company : '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Date From --}}
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Date From</label>
                <input type="date" wire:model.live="dateFrom"
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
            </div>

            {{-- Date To --}}
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Date To</label>
                <input type="date" wire:model.live="dateTo"
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
            </div>

            {{-- Min Amount --}}
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Min Amount (BDT)</label>
                <input type="number" wire:model.live.debounce.400ms="minAmount" min="0" step="100"
                       placeholder="0"
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
            </div>

            {{-- Max Amount --}}
            <div>
                <label class="block text-xs font-medium text-gray-600 mb-1">Max Amount (BDT)</label>
                <input type="number" wire:model.live.debounce.400ms="maxAmount" min="0" step="100"
                       placeholder="Any"
                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-sm">
            </div>
        </div>

        @if($activeFilterCount > 0)
        <div class="mt-3 flex justify-end">
            <button wire:click="clearFilters" type="button"
                    class="text-xs text-red-600 hover:text-red-800 font-medium transition-colors">
                ✕ Clear all filters
            </button>
        </div>
        @endif
    </div>

    {{-- Table --}}
    <div class="overflow-x-auto bg-white rounded-lg shadow">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">Reference</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">Client / Project</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">Amount (BDT)</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">Valid Until</th>
                    <th class="px-4 py-3 text-left font-medium text-gray-500 uppercase tracking-wider">Date</th>
                    <th class="px-4 py-3 text-right font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($quotations as $quotation)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3 font-mono font-medium text-gray-900">
                            <a href="{{ route('quotations.show', $quotation) }}" class="text-indigo-600 hover:underline">
                                {{ $quotation->reference_no }}
                            </a>
                            @if($quotation->subject)
                                <div class="text-xs text-gray-400 font-sans font-normal truncate max-w-[140px]">{{ $quotation->subject }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="font-medium text-gray-900">{{ $quotation->client?->name ?? '—' }}</div>
                            @if($quotation->project_id)
                                <div class="text-xs text-gray-500">{{ $quotation->project->name }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @php
                                $statusClasses = [
                                    'draft'    => 'bg-gray-100 text-gray-700',
                                    'sent'     => 'bg-blue-100 text-blue-700',
                                    'accepted' => 'bg-green-100 text-green-700',
                                    'rejected' => 'bg-red-100 text-red-700',
                                ];
                            @endphp
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusClasses[$quotation->status] ?? 'bg-gray-100 text-gray-700' }}">
                                {{ ucfirst($quotation->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-gray-700 font-medium">
                            {{ number_format($quotation->total_amount, 2) }}
                        </td>
                        <td class="px-4 py-3 text-gray-500">
                            {{ $quotation->valid_until?->format('d M Y') ?? '—' }}
                        </td>
                        <td class="px-4 py-3 text-gray-500">
                            {{ $quotation->created_at->format('d M Y') }}
                        </td>
                        <td class="px-4 py-3 text-right space-x-1">
                            <a href="{{ route('quotations.show', $quotation) }}"
                               class="inline-flex items-center px-3 py-1 text-xs font-medium rounded bg-gray-100 text-gray-700 hover:bg-gray-200 transition-colors">
                                View
                            </a>
                            @can('edit quotations')
                                <a href="{{ route('quotations.edit', $quotation) }}"
                                   class="inline-flex items-center px-3 py-1 text-xs font-medium rounded bg-indigo-100 text-indigo-700 hover:bg-indigo-200 transition-colors">
                                    Edit
                                </a>
                            @endcan
                            @can('delete quotations')
                                <form action="{{ route('quotations.destroy', $quotation) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Delete quotation {{ $quotation->reference_no }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex items-center px-3 py-1 text-xs font-medium rounded bg-red-100 text-red-700 hover:bg-red-200 transition-colors">
                                        Delete
                                    </button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-10 text-center text-gray-400">
                            @if($search || $activeFilterCount > 0)
                                No quotations match your search or filters.
                            @else
                                No quotations yet. Create your first one!
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($quotations->hasPages())
        <div class="mt-4">
            {{ $quotations->links() }}
        </div>
    @endif
</div>
