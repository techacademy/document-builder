<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Roles &amp; Permissions</h2>
    </x-slot>

    <div class="space-y-5">

        <p class="text-sm text-gray-500">
            Check the permissions you want each role to have. <strong class="text-gray-700">Super Admin</strong> always has all permissions and cannot be edited.
        </p>

        @if(session('success'))
            <div class="px-4 py-3 bg-green-50 border border-green-200 text-green-800 rounded-lg text-sm">
                {{ session('success') }}
            </div>
        @endif

        @php
            $roleColors = [
                'super-admin' => 'bg-purple-50 text-purple-700 border-purple-200',
                'admin'       => 'bg-blue-50 text-blue-700 border-blue-200',
                'editor'      => 'bg-green-50 text-green-700 border-green-200',
                'viewer'      => 'bg-gray-50 text-gray-600 border-gray-200',
            ];
        @endphp

        <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100">
                        <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wide w-56">
                            Permission
                        </th>
                        @foreach($roles as $role)
                            <th class="px-5 py-3 text-center text-xs font-semibold uppercase tracking-wide w-32">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full border text-xs font-semibold
                                    {{ $roleColors[$role->name] ?? 'bg-gray-50 text-gray-600 border-gray-200' }}">
                                    {{ ucfirst(str_replace('-', ' ', $role->name)) }}
                                </span>
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($grouped as $group => $permissions)
                        {{-- Group header row --}}
                        <tr class="bg-gray-50 border-b border-gray-100">
                            <td colspan="{{ $roles->count() + 1 }}" class="px-5 py-2">
                                <span class="text-xs font-bold text-gray-500 uppercase tracking-widest">
                                    {{ ucfirst($group) }}
                                </span>
                            </td>
                        </tr>

                        @foreach($permissions as $permission)
                            <tr class="border-b border-gray-50 hover:bg-gray-50 transition-colors">
                                <td class="px-5 py-3 text-gray-700 font-medium text-sm">
                                    {{ ucfirst($permission->name) }}
                                </td>

                                @foreach($roles as $role)
                                    <td class="px-5 py-3 text-center">
                                        @if($role->name === 'super-admin')
                                            {{-- Super admin always checked, disabled --}}
                                            <input type="checkbox" checked disabled
                                                   class="h-4 w-4 rounded border-gray-300 text-purple-500 cursor-not-allowed opacity-60">
                                        @else
                                            @php
                                                $checked = in_array($permission->id, $rolePermissions[$role->id] ?? []);
                                            @endphp
                                            <form method="POST" action="{{ route('roles.update', $role) }}" id="form-{{ $role->id }}-{{ $permission->id }}">
                                                @csrf
                                                @method('PUT')
                                                {{-- Hidden inputs for all currently checked permissions for this role --}}
                                            </form>
                                            <input type="checkbox"
                                                   form="role-form-{{ $role->id }}"
                                                   name="permissions[]"
                                                   value="{{ $permission->id }}"
                                                   {{ $checked ? 'checked' : '' }}
                                                   class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer">
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- One form per non-super-admin role with a Save button --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($roles as $role)
                @if($role->name !== 'super-admin')
                    <form method="POST" action="{{ route('roles.update', $role) }}" id="role-form-{{ $role->id }}">
                        @csrf
                        @method('PUT')
                        {{-- The checkboxes in the table above submit into this form via form="role-form-X" --}}
                        <button type="submit"
                                class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-lg hover:bg-indigo-700 transition-colors shadow-sm">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            Save {{ ucfirst(str_replace('-', ' ', $role->name)) }} Permissions
                        </button>
                    </form>
                @endif
            @endforeach
        </div>

    </div>
</x-app-layout>
