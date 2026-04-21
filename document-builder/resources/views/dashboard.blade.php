<x-app-layout>
    <x-slot name="header">
        <h2 class="text-base font-semibold text-gray-800">Dashboard</h2>
    </x-slot>

    <div class="space-y-5">
    {{-- Stat Cards --}}
    <div class="grid grid-cols-3 xl:grid-cols-6 gap-4">
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
            <p class="text-xs text-gray-500 mb-1">Total Quotations</p>
            <p class="text-3xl font-bold text-gray-800">{{ $stats['total'] }}</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
            <p class="text-xs text-gray-500 mb-1">Draft</p>
            <p class="text-3xl font-bold text-gray-500">{{ $stats['draft'] }}</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
            <p class="text-xs text-gray-500 mb-1">Sent</p>
            <p class="text-3xl font-bold text-blue-500">{{ $stats['sent'] }}</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
            <p class="text-xs text-gray-500 mb-1">Accepted</p>
            <p class="text-3xl font-bold text-green-500">{{ $stats['accepted'] }}</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
            <p class="text-xs text-gray-500 mb-1">Rejected</p>
            <p class="text-3xl font-bold text-red-500">{{ $stats['rejected'] }}</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5">
            <p class="text-xs text-gray-500 mb-1">Clients</p>
            <p class="text-3xl font-bold text-indigo-500">{{ $stats['clients'] }}</p>
            <p class="text-xs text-gray-400 mt-1">{{ $stats['projects'] }} projects</p>
        </div>
    </div>

    {{-- Recent Quotations --}}
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
            <h3 class="text-sm font-semibold text-gray-700">Recent Quotations</h3>
            @can('view quotations')
                <a href="{{ route('quotations.index') }}" class="text-xs text-indigo-600 hover:underline">View all →</a>
            @endcan
        </div>
        @if($recent->isEmpty())
            <div class="px-6 py-8 text-center text-sm text-gray-400">
                No quotations yet. <a href="{{ route('quotations.create') }}" class="text-indigo-600 hover:underline">Create one.</a>
            </div>
        @else
            <table class="min-w-full text-sm divide-y divide-gray-100">
                <thead>
                    <tr class="border-b border-gray-100">
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Reference</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Client / Project</th>
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Status</th>
                        <th class="px-5 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wide">Amount (BDT)</th>
                        <th class="px-5 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wide">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recent as $q)
                        @php $sc = ['draft'=>'bg-gray-100 text-gray-600','sent'=>'bg-blue-100 text-blue-700','accepted'=>'bg-green-100 text-green-700','rejected'=>'bg-red-100 text-red-700']; @endphp
                        <tr class="border-b border-gray-50 hover:bg-gray-50 transition-colors">
                            <td class="px-5 py-3.5">
                                <a href="{{ route('quotations.show', $q) }}" class="font-mono text-indigo-600 hover:underline font-medium">{{ $q->reference_no }}</a>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="font-medium text-gray-800">{{ $q->client?->name ?? '—' }}</div>
                                @if($q->project_id)
                                    <div class="text-xs text-gray-500">{{ $q->project->name }}</div>
                                @endif
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium {{ $sc[$q->status] ?? '' }}">{{ ucfirst($q->status) }}</span>
                            </td>
                            <td class="px-5 py-3.5 text-right font-medium text-gray-700">{{ number_format($q->total_amount, 2) }}</td>
                            <td class="px-5 py-3.5 text-right text-gray-500">{{ $q->created_at->format('d M Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
    </div>
</x-app-layout>
