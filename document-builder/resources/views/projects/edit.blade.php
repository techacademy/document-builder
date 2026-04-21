<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2 text-sm text-gray-500">
            <a href="{{ route('projects.index') }}" class="hover:text-gray-700 transition-colors">Projects</a>
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-gray-800 font-semibold">{{ $project->name }}</span>
        </div>
    </x-slot>

    <div class="max-w-2xl space-y-5">
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
            <form action="{{ route('projects.update', $project) }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="client_id" class="block text-xs font-medium text-gray-500 mb-1">Client <span class="text-red-500">*</span></label>
                    <select name="client_id" id="client_id" required
                            class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500 @error('client_id') border-red-400 @enderror">
                        <option value="">Select a client…</option>
                        @foreach($clients as $client)
                            <option value="{{ $client->id }}" {{ old('client_id', $project->client_id) == $client->id ? 'selected' : '' }}>
                                {{ $client->name }}{{ $client->company ? ' — '.$client->company : '' }}
                            </option>
                        @endforeach
                    </select>
                    @error('client_id')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="name" class="block text-xs font-medium text-gray-500 mb-1">Project Name <span class="text-red-500">*</span></label>
                    <input type="text" name="name" id="name" value="{{ old('name', $project->name) }}" required autofocus
                           class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500 @error('name') border-red-400 @enderror">
                    @error('name')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="description" class="block text-xs font-medium text-gray-500 mb-1">Description</label>
                    <textarea name="description" id="description" rows="4"
                              class="w-full rounded-lg border-gray-300 text-sm focus:border-indigo-500 focus:ring-indigo-500 @error('description') border-red-400 @enderror">{{ old('description', $project->description) }}</textarea>
                    @error('description')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>

                <div class="flex items-center gap-3 pt-1 border-t border-gray-100">
                    <button type="submit"
                            class="inline-flex items-center gap-2 px-5 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-lg hover:bg-indigo-700 transition-colors shadow-sm">
                        Update Project
                    </button>
                    <a href="{{ route('projects.index') }}"
                       class="inline-flex items-center px-5 py-2 bg-white border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition-colors">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
