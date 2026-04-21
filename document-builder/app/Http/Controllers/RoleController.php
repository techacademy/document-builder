<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:manage users'),
        ];
    }

    public function index()
    {
        $roles       = Role::orderBy('name')->get();
        $permissions = Permission::orderBy('name')->get();

        // Group permissions by resource (e.g. "view quotations" → group "quotations")
        $grouped = $permissions->groupBy(function ($perm) {
            $parts = explode(' ', $perm->name);
            return count($parts) >= 2 ? $parts[count($parts) - 1] : $perm->name;
        })->sortKeys();

        // Pre-load which permissions each role has (keyed: role_id → [perm_id, ...])
        $rolePermissions = [];
        foreach ($roles as $role) {
            $rolePermissions[$role->id] = $role->permissions->pluck('id')->toArray();
        }

        return view('roles.index', compact('roles', 'grouped', 'rolePermissions'));
    }

    public function update(Request $request, Role $role)
    {
        // super-admin keeps all permissions always — skip silently
        if ($role->name === 'super-admin') {
            return back()->with('success', 'Super Admin always has all permissions.');
        }

        $permissionIds = $request->input('permissions', []);

        // Validate that all submitted IDs are real permission IDs
        $valid = Permission::whereIn('id', $permissionIds)->pluck('id')->toArray();

        $role->syncPermissions($valid);

        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        return back()->with('success', ucfirst(str_replace('-', ' ', $role->name)) . ' permissions updated.');
    }
}
