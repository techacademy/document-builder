<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <a href="{{ route('quotations.index') }}" class="text-gray-400 hover:text-gray-600">← Quotations</a>
                <h2 class="text-xl font-semibold text-gray-800">{{ $quotation->reference_no }}</h2>
                @php
                    $statusClasses = [
                        'draft'    => 'bg-gray-100 text-gray-700',
                        'sent'     => 'bg-blue-100 text-blue-700',
                        'accepted' => 'bg-green-100 text-green-700',
                        'rejected' => 'bg-red-100 text-red-700',
                    ];
                @endphp
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusClasses[$quotation->status] ?? '' }}">
                    {{ ucfirst($quotation->status) }}
                </span>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('quotations.pdf', $quotation) }}"
                   class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-md hover:bg-green-700 transition-colors">
                    ↓ Download PDF
                </a>
                @can('edit quotations')
                    <a href="{{ route('quotations.edit', $quotation) }}"
                       class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700 transition-colors">
                        Edit
                    </a>
                @endcan
                @can('delete quotations')
                    <form action="{{ route('quotations.destroy', $quotation) }}" method="POST" class="inline"
                          onsubmit="return confirm('Delete this quotation? This cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-red-600 text-white text-sm font-medium rounded-md hover:bg-red-700 transition-colors">
                            Delete
                        </button>
                    </form>
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="py-6 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

        {{-- Subject --}}
        @if($quotation->subject)
            <div class="bg-indigo-50 border border-indigo-200 rounded-lg px-5 py-3">
                <p class="text-xs text-indigo-500 font-medium mb-0.5">Subject</p>
                <p class="text-sm font-semibold text-indigo-900">{{ $quotation->subject }}</p>
            </div>
        @endif

        {{-- Info Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white rounded-lg shadow p-4">
                <p class="text-xs text-gray-500 mb-1">Client</p>
                @if($quotation->client)
                    <p class="font-semibold text-gray-800">{{ $quotation->client->name }}</p>
                    @if($quotation->client->company)
                        <p class="text-xs text-gray-500">{{ $quotation->client->company }}</p>
                    @endif
                @else
                    <p class="text-sm text-gray-400 italic">Not assigned</p>
                @endif
            </div>
            <div class="bg-white rounded-lg shadow p-4">
                <p class="text-xs text-gray-500 mb-1">Project</p>
                @if($quotation->project_id)
                    <p class="font-semibold text-gray-800">{{ $quotation->project->name }}</p>
                @else
                    <p class="text-sm text-gray-400 italic">Not assigned</p>
                @endif
            </div>
            <div class="bg-white rounded-lg shadow p-4">
                <p class="text-xs text-gray-500 mb-1">Valid Until</p>
                <p class="font-semibold text-gray-800">{{ $quotation->valid_until?->format('d M Y') ?? 'No expiry set' }}</p>
                <p class="text-xs text-gray-500">Created {{ $quotation->created_at->format('d M Y') }}</p>
            </div>
        </div>

        {{-- Line Items Table --}}
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100">
                <h3 class="font-semibold text-gray-700">
                    {{ $quotation->subject ?: ('Quotation' . ($quotation->project_id ? ' For ' . $quotation->project->name : '')) }}
                </h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-center font-medium text-gray-500 w-12">#</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-500 w-40">Item</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-500">Particulars</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-500 w-32">Timeline</th>
                            <th class="px-4 py-3 text-right font-medium text-gray-500 w-36">Price (BDT)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($quotation->items as $i => $item)
                            <tr>
                                <td class="px-4 py-3 text-center text-gray-500">{{ $i + 1 }}</td>
                                <td class="px-4 py-3 font-medium text-gray-800">{{ $item->item_name }}</td>
                                <td class="px-4 py-3 text-gray-600 whitespace-pre-line">{{ $item->description }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $item->timeline }}</td>
                                <td class="px-4 py-3 text-right font-medium text-gray-800">{{ number_format($item->subtotal, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-gray-50 border-t-2 border-gray-200">
                        <tr>
                            <td colspan="4" class="px-4 py-3 text-right font-semibold text-gray-700">
                                Net Total (Exclusive of VAT & TAX)
                            </td>
                            <td class="px-4 py-3 text-right font-bold text-lg text-indigo-700">
                                {{ number_format($quotation->total_amount, 2) }}
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        {{-- Additional Sections --}}
        @if($quotation->sections->isNotEmpty())
            @foreach($quotation->sections as $section)
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="font-semibold text-gray-700 mb-3">{{ $section->title }}</h3>
                    <div class="prose prose-sm max-w-none text-gray-700">{!! $section->content !!}</div>
                </div>
            @endforeach
        @endif

        {{-- Meta --}}
        <div class="text-xs text-gray-400 text-right">
            Created by {{ $quotation->creator->name }} on {{ $quotation->created_at->format('d M Y, h:i A') }}
        </div>
    </div>
</x-app-layout>
