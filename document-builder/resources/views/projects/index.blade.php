<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Projects</h2>
    </x-slot>

    <div class="space-y-5">

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm">

            {{-- Filter bar --}}
            <form method="GET" action="{{ route('projects.index') }}" class="border-b border-gray-100">
                <div class="px-5 py-4 flex flex-wrap gap-3 items-end">

                    <div class="flex-1 min-w-[220px]">
                        <label class="block text-xs font-medium text-gray-500 mb-1">Search</label>
                        <input type="text" name="search" value="{{ $search }}" placeholder="Project name, description or client…"
                               class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div class="min-w-[180px]">
                        <label class="block text-xs font-medium text-gray-500 mb-1">Client</label>
                        <select name="client_id" class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">All Clients</option>
                            @foreach($clients as $c)
                                <option value="{{ $c->id }}" {{ $clientFilter == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex gap-2 flex-shrink-0 ml-auto">
                        @can('create projects')
                        <a href="{{ route('projects.create') }}"
                           class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-lg hover:bg-indigo-700 transition-colors shadow-sm">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Add Project
                        </a>
                        @endcan
                        <button type="submit"
                                class="inline-flex items-center gap-1.5 px-4 py-2 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition-colors">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h18M7 8h10M11 12h2"/>
                            </svg>
                            Filter
                        </button>
                        @if($search !== '' || $clientFilter !== '')
                        <a href="{{ route('projects.index') }}"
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
                    @if($projects->total() > 0)
                        Showing <strong class="text-gray-700">{{ $projects->firstItem() }}</strong>
                        &ndash; <strong class="text-gray-700">{{ $projects->lastItem() }}</strong>
                        of <strong class="text-gray-700">{{ $projects->total() }}</strong> project{{ $projects->total() !== 1 ? 's' : '' }}
                    @else
                        No projects found
                    @endif
                </div>
            </form>

            {{-- Table --}}
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-100">
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Project Name</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Client</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide">Description</th>
                            <th class="px-5 py-3 text-center text-xs font-semibold text-gray-500 uppercase tracking-wide">Quotations</th>
                            <th class="px-5 py-3 text-right text-xs font-semibold text-gray-500 uppercase tracking-wide">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($projects as $project)
                            <tr class="border-b border-gray-50 hover:bg-gray-50 transition-colors">
                                <td class="px-5 py-3.5 font-medium text-gray-800">{{ $project->name }}</td>
                                <td class="px-5 py-3.5 text-gray-500">{{ $project->client->name }}</td>
                                <td class="px-5 py-3.5 text-gray-400 max-w-xs truncate">{{ $project->description ?? '—' }}</td>
                                <td class="px-5 py-3.5 text-center">
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium bg-blue-50 text-blue-700">
                                        {{ $project->quotations_count }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5 text-right">
                                    <div class="inline-flex items-center gap-1">
                                        @can('edit projects')
                                            <a href="{{ route('projects.edit', $project) }}" title="Edit"
                                               class="inline-flex items-center justify-center w-8 h-8 rounded-lg text-indigo-500 hover:bg-indigo-50 transition-colors">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                </svg>
                                            </a>
                                        @endcan
                                        @can('delete projects')
                                            <form action="{{ route('projects.destroy', $project) }}" method="POST" class="inline"
                                                  onsubmit="return confirm('Delete project {{ addslashes($project->name) }}?')">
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
                                <td colspan="5" class="px-5 py-16 text-center">
                                    <svg class="mx-auto h-12 w-12 text-gray-200 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/>
                                    </svg>
                                    @if($search !== '' || $clientFilter !== '')
                                        <p class="text-gray-500 font-medium text-sm">No projects match your filters.</p>
                                        <a href="{{ route('projects.index') }}" class="mt-2 inline-flex items-center gap-1 text-sm text-indigo-500 hover:text-indigo-700 font-medium">Clear filters</a>
                                    @else
                                        <p class="text-gray-500 font-medium text-sm">No projects yet.</p>
                                        @can('create projects')
                                            <a href="{{ route('projects.create') }}" class="mt-2 inline-flex items-center gap-1 text-sm text-indigo-500 hover:text-indigo-700 font-medium">Add the first project</a>
                                        @endcan
                                    @endif
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($projects->hasPages())
                <div class="px-5 py-4 border-t border-gray-100">
                    {{ $projects->links() }}
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
