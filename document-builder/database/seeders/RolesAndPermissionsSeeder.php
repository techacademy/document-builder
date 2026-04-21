<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // ── Permissions ───────────────────────────────────────────
        $permissions = [
            // Quotations
            'view quotations',
            'create quotations',
            'edit quotations',
            'delete quotations',
            // Clients
            'view clients',
            'create clients',
            'edit clients',
            'delete clients',
            // Projects
            'view projects',
            'create projects',
            'edit projects',
            'delete projects',
            // Users
            'manage users',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // ── Roles ─────────────────────────────────────────────────

        // viewer — read-only
        $viewer = Role::firstOrCreate(['name' => 'viewer']);
        $viewer->syncPermissions([
            'view quotations',
            'view clients',
            'view projects',
        ]);

        // editor — create & edit, no delete
        $editor = Role::firstOrCreate(['name' => 'editor']);
        $editor->syncPermissions([
            'view quotations',
            'create quotations',
            'edit quotations',
            'view clients',
            'create clients',
            'edit clients',
            'view projects',
            'create projects',
            'edit projects',
        ]);

        // admin — full quotation/client/project access, no user management
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->syncPermissions([
            'view quotations',
            'create quotations',
            'edit quotations',
            'delete quotations',
            'view clients',
            'create clients',
            'edit clients',
            'delete clients',
            'view projects',
            'create projects',
            'edit projects',
            'delete projects',
        ]);

        // super-admin — everything (bypasses all gates via Spatie wildcard)
        $superAdmin = Role::firstOrCreate(['name' => 'super-admin']);
        $superAdmin->syncPermissions(Permission::all());

        $this->command->info('Roles and permissions seeded successfully.');
    }
}
