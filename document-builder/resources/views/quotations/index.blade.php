<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Quotations</h2>
    </x-slot>

    <div class="space-y-5">

        @php
            $activeCount = collect([
                $filters['statusFilter'],
                $filters['clientFilter'],
                $filters['dateFrom'],
                $filters['dateTo'],
                $filters['minAmount'],
                $filters['maxAmount'],
            ])->filter(fn($v) => $v !== '')->count();

            $allCounts = \App\Models\Quotation::selectRaw('status, count(*) as cnt')
                ->groupBy('status')->pluck('cnt', 'status');
        @endphp

        {{-- Status summary cards --}}
        <div class="grid grid-cols-4 gap-4">
            @php
                $statCards = [
                    ['label' => 'Draft',    'key' => 'draft',    'bg' => 'bg-white',      'border' => 'border-gray-200',  'numColor' => 'text-gray-800',  'dot' => 'bg-gray-400'],
                    ['label' => 'Sent',     'key' => 'sent',     'bg' => 'bg-blue-50',    'border' => 'border-blue-100',  'numColor' => 'text-blue-700',  'dot' => 'bg-blue-500'],
                    ['label' => 'Accepted', 'key' => 'accepted', 'bg' => 'bg-green-50',   'border' => 'border-green-100', 'numColor' => 'text-green-700', 'dot' => 'bg-green-500'],
                    ['label' => 'Rejected', 'key' => 'rejected', 'bg' => 'bg-red-50',     'border' => 'border-red-100',   'numColor' => 'text-red-600',   'dot' => 'bg-red-400'],
                ];
            @endphp
            @foreach($statCards as $card)
            <a href="{{ route('quotations.index', array_merge(request()->except('status','page'), ['status' => $card['key']])) }}"
               class="flex items-center gap-4 px-5 py-4 rounded-xl border {{ $card['bg'] }} {{ $card['border'] }} hover:shadow-md transition-shadow
                      {{ $filters['statusFilter'] === $card['key'] ? 'ring-2 ring-indigo-400 shadow-md' : '' }}">
                <span class="h-10 w-10 rounded-full {{ $card['dot'] }} opacity-20 flex-shrink-0"></span>
                <div>
                    <div class="text-3xl font-bold {{ $card['numColor'] }}">{{ $allCounts[$card['key']] ?? 0 }}</div>
                    <div class="text-xs font-medium text-gray-500 mt-0.5">{{ $card['label'] }}</div>
                </div>
            </a>
            @endforeach
        </div>

        {{-- Filter + Table card --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm">

            {{-- Filter form --}}
            <form method="GET" action="{{ route('quotations.index') }}" class="border-b border-gray-100">
                <div class="px-5 py-4">
                    <div class="flex flex-wrap gap-3 items-end">

                        <div class="min-w-[130px] flex-1">
                            <label class="block text-xs font-medium text-gray-500 mb-1">Status</label>
                            <select name="status" class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">All Statuses</option>
                                @foreach(['draft' => 'Draft', 'sent' => 'Sent', 'accepted' => 'Accepted', 'rejected' => 'Rejected'] as $val => $label)
                                    <option value="{{ $val }}" {{ $filters['statusFilter'] === $val ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="min-w-[180px] flex-[2]">
                            <label class="block text-xs font-medium text-gray-500 mb-1">Client</label>
                            <select name="client_id" class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">All Clients</option>
                                @foreach($clients as $c)
                                    <option value="{{ $c->id }}" {{ $filters['clientFilter'] == $c->id ? 'selected' : '' }}>
                                        {{ $c->name }}{{ $c->company ? ' â€” '.$c->company : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="min-w-[140px] flex-1">
                            <label class="block text-xs font-medium text-gray-500 mb-1">From</label>
                            <input type="date" name="date_from" value="{{ $filters['dateFrom'] }}"
                                   class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div class="min-w-[140px] flex-1">
                            <label class="block text-xs font-medium text-gray-500 mb-1">To</label>
                            <input type="date" name="date_to" value="{{ $filters['dateTo'] }}"
                                   class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div class="min-w-[120px] flex-1">
                            <label class="block text-xs font-medium text-gray-500 mb-1">Min Amount</label>
                            <input type="number" name="min_amount" value="{{ $filters['minAmount'] }}" min="0" step="1000" placeholder="0"
                                   class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div class="min-w-[120px] flex-1">
                            <label class="block text-xs font-medium text-gray-500 mb-1">Max Amount</label>
                            <input type="number" name="max_amount" value="{{ $filters['maxAmount'] }}" min="0" step="1000" placeholder="Any"
                                   class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div class="flex gap-2 flex-shrink-0 ml-auto">
                            @can('create quotations')
                            <a href="{{ route('quotations.create') }}"
                               class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-lg hover:bg-indigo-700 transition-colors shadow-sm">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                                New Quotation
                            </a>
                            @endcan
                            <button type="submit"
                                    class="inline-flex items-center gap-1.5 px-4 py-2 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition-colors">
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h18M7 8h10M11 12h2"/>
                                </svg>
                                Filter
                            </button>
                            @if($activeCount > 0)
                            <a href="{{ route('quotations.index') }}"
                               class="inline-flex items-center gap-1.5 px-4 py-2 bg-gray-100 text-gray-600 text-sm font-medium rounded-lg hover:bg-gray-200 transition-colors">
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                                Clear
                            </a>
                            @endif
                        </div>

                    </div>
                </div>

                {{-- Results bar --}}
                <div class="px-5 py-2.5 bg-gray-50 flex items-center justify-between text-xs text-gray-500">
                    <span>
                        @if($quotations->total() > 0)
                            Showing <strong class="text-gray-700">{{ $quotations->firstItem() }}</strong>
                            &ndash; <strong class="text-gray-700">{{ $quotations->lastItem() }}</strong>
                            of <strong class="text-gray-700">{{ $quotations->total() }}</strong> quotation{{ $quotations->total() !== 1 ? 's' : '' }}
                        @else
                            No quotations found
                        @endif
                    </span>
                    @if($activeCount > 0)
                        <span class="inline-flex items-center gap-1 text-indigo-600 font-medium">
                            <span class="h-1.5 w-1.5 rounded-full bg-indigo-500"></span>
                            {{ $activeCount }} filter{{ $activeCount !== 1 ? 's' : '' }} active
                        </span>
                    @endif
                </div>
            </form>

            {{-- Table --}}
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-100">
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Reference</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Client</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Status</th>
                            <th class="px-5 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wide">Amount (BDT)</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Valid Until</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Created</th>
                            <th class="px-5 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wide">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($quotations as $quotation)
                            <tr class="border-b border-gray-50 hover:bg-gray-50 transition-colors group">

                                <td class="px-5 py-3.5">
                                    <a href="{{ route('quotations.show', $quotation) }}"
                                       class="font-mono font-semibold text-indigo-600 hover:text-indigo-800 hover:underline text-sm">
                                        {{ $quotation->reference_no }}
                                    </a>
                                    @if($quotation->subject)
                                        <div class="text-xs text-gray-400 mt-0.5 max-w-[220px] truncate">{{ $quotation->subject }}</div>
                                    @endif
                                </td>

                                <td class="px-5 py-3.5">
                                    <div class="font-medium text-gray-800">{{ $quotation->client?->name ?? 'â€”' }}</div>
                                    @if($quotation->project_id)
                                        <div class="text-xs text-gray-400 mt-0.5">{{ $quotation->project->name }}</div>
                                    @endif
                                </td>

                                <td class="px-5 py-3.5">
                                    @php
                                        $statusStyle = match($quotation->status) {
                                            'draft'    => 'bg-gray-100 text-gray-600',
                                            'sent'     => 'bg-blue-50 text-blue-700',
                                            'accepted' => 'bg-green-50 text-green-700',
                                            'rejected' => 'bg-red-50 text-red-600',
                                            default    => 'bg-gray-100 text-gray-600',
                                        };
                                        $dotStyle = match($quotation->status) {
                                            'draft'    => 'bg-gray-400',
                                            'sent'     => 'bg-blue-500',
                                            'accepted' => 'bg-green-500',
                                            'rejected' => 'bg-red-400',
                                            default    => 'bg-gray-400',
                                        };
                                    @endphp
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium {{ $statusStyle }}">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $dotStyle }}"></span>
                                        {{ ucfirst($quotation->status) }}
                                    </span>
                                </td>

                                <td class="px-5 py-3.5 text-right font-semibold text-gray-800 tabular-nums">
                                    {{ number_format($quotation->total_amount, 2) }}
                                </td>

                                <td class="px-5 py-3.5 text-sm">
                                    @if($quotation->valid_until)
                                        @php $expired = $quotation->valid_until->isPast(); @endphp
                                        <span class="{{ $expired ? 'text-red-500 font-medium' : 'text-gray-500' }}">
                                            {{ $quotation->valid_until->format('d M Y') }}
                                        </span>
                                        @if($expired)
                                            <span class="block text-xs text-red-400">Expired</span>
                                        @endif
                                    @else
                                        <span class="text-gray-300">â€”</span>
                                    @endif
                                </td>

                                <td class="px-5 py-3.5 text-gray-500 text-sm">
                                    {{ $quotation->created_at->format('d M Y') }}
                                </td>

                                <td class="px-5 py-3.5 text-right">
                                    <div class="inline-flex items-center gap-1">
                                        <a href="{{ route('quotations.show', $quotation) }}"
                                           title="View"
                                           class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-gray-500 hover:bg-gray-100 transition-colors">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                        </a>
                                        @can('edit quotations')
                                            <a href="{{ route('quotations.edit', $quotation) }}"
                                               title="Edit"
                                               class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-indigo-500 hover:bg-indigo-50 transition-colors">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                </svg>
                                            </a>
                                        @endcan
                                        @can('delete quotations')
                                            <form action="{{ route('quotations.destroy', $quotation) }}" method="POST" class="inline"
                                                  onsubmit="return confirm('Delete {{ addslashes($quotation->reference_no) }}? This cannot be undone.')">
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
                                <td colspan="7" class="px-5 py-16 text-center">
                                    <svg class="mx-auto h-12 w-12 text-gray-200 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    @if($activeCount > 0)
                                        <p class="text-gray-500 font-medium text-sm">No quotations match the selected filters.</p>
                                        <a href="{{ route('quotations.index') }}"
                                           class="mt-3 inline-flex items-center gap-1 text-sm text-indigo-500 hover:text-indigo-700 font-medium">
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                            Clear all filters
                                        </a>
                                    @else
                                        <p class="text-gray-500 font-medium text-sm">No quotations yet.</p>
                                        @can('create quotations')
                                            <a href="{{ route('quotations.create') }}"
                                               class="mt-3 inline-flex items-center gap-1.5 text-sm text-indigo-500 hover:text-indigo-700 font-medium">
                                                Create the first quotation
                                            </a>
                                        @endcan
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if($quotations->hasPages())
                <div class="px-5 py-4 border-t border-gray-100">
                    {{ $quotations->links() }}
                </div>
            @endif

        </div>{{-- end Filter + Table card --}}

    </div>
</x-app-layout>
