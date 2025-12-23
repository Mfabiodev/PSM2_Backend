<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Création des permissions pour les chambres
        $permissions = [
            // Permissions générales
            'view-any-dashboard',

            // Permissions pour les chambres
            'view-rooms', 'create-rooms', 'edit-rooms', 'delete-rooms',

            // Permissions pour les salles de conférence
            'view-conference-rooms', 'create-conference-rooms', 'edit-conference-rooms', 'delete-conference-rooms',

            // Permissions pour les prospects
            'view-leads', 'create-leads', 'edit-leads', 'delete-leads', 'convert-leads',

            // Permissions pour les clients
            'view-clients', 'create-clients', 'edit-clients', 'delete-clients',

            // Permissions pour les réservations
            'view-reservations', 'create-reservations', 'edit-reservations', 'delete-reservations',
            'checkin-reservations', 'checkout-reservations',

            // Permissions pour les paiements
            'view-payments', 'create-payments', 'edit-payments', 'delete-payments',

            // Permissions pour les services
            'view-services', 'create-services', 'edit-services', 'delete-services',

            // Permissions pour les audits
            'view-audits',

            // Permissions pour les utilisateurs
            'view-users', 'create-users', 'edit-users', 'delete-users',

            // Permissions pour les rôles et permissions (réservé au SuperAdmin)
            'manage-roles', 'manage-permissions'
        ];

        // Création des permissions
        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Création des rôles
        $superAdminRole = Role::create(['name' => 'SuperAdmin']);
        $adminRole = Role::create(['name' => 'Admin']);
        $commercialRole = Role::create(['name' => 'Commercial']);
        $receptionnisteRole = Role::create(['name' => 'Receptionniste']);

        // Attribution des permissions au SuperAdmin (toutes les permissions)
        $superAdminRole->givePermissionTo(Permission::all());

        // Attribution des permissions à l'Admin (toutes sauf rôles et permissions)
        $adminPermissions = Permission::where('name', '!=', 'manage-roles')
                                      ->where('name', '!=', 'manage-permissions')
                                      ->get();
        $adminRole->givePermissionTo($adminPermissions);

        // Attribution des permissions au Commercial (prospects et conversion)
        $commercialRole->givePermissionTo([
            'view-leads',
            'create-leads',
            'edit-leads',
            'convert-leads',
            'view-clients',
            'create-clients',
        ]);

        // Attribution des permissions au Réceptionniste (réservations, check-in/out, reçus)
        $receptionnisteRole->givePermissionTo([
            'view-rooms',
            'view-conference-rooms',
            'view-clients',
            'create-reservations',
            'edit-reservations',
            'view-reservations',
            'checkin-reservations',
            'checkout-reservations',
            'view-payments',
            'create-payments',
        ]);

        // Création d'utilisateurs avec rôles
        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@psm_v2.com',
            'password' => bcrypt('password'),
        ]);
        $superAdmin->assignRole('SuperAdmin');

        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@psm_v2.com',
            'password' => bcrypt('password'),
        ]);
        $admin->assignRole('Admin');

        $commercial = User::create([
            'name' => 'Commercial User',
            'email' => 'commercial@psm_v2.com',
            'password' => bcrypt('password'),
        ]);
        $commercial->assignRole('Commercial');

        $receptionniste = User::create([
            'name' => 'Réceptionniste User',
            'email' => 'receptionniste@psm_v2.com',
            'password' => bcrypt('password'),
        ]);
        $receptionniste->assignRole('Receptionniste');
    }
}
