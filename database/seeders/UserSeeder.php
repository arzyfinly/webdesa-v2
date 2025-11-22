<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;
use Spatie\Permission\Models\Permission;
class UserSeeder extends Seeder
{

public function run()
{
    // Membuat role
    $adminRole = Role::create(['name' => 'admin']);
    $userRole = Role::create(['name' => 'user']);
    $userRole = Role::create(['name' => 'manager']);
    $userRole = Role::create(['name' => 'karyawan']);
    $userRole = Role::create(['name' => 'mitra']);
    $userRole = Role::create(['name' => 'pkl']);
    $userRole = Role::create(['name' => 'supervisor']);
    $userRole = Role::create(['name' => 'senior supervisor']);

    Permission::create(['name' => 'user']);
    Permission::create(['name' => 'role permission']);
    Permission::create(['name' => 'user role']);
    Permission::create(['name' => 'user permission']);
    Permission::create(['name' => 'default-permission']);
    Permission::create(['name' => 'module']);
    Permission::create(['name' => 'menu_landing_page']);
    Permission::create(['name' => 'module_type']);
    Permission::create(['name' => 'module_position']);


    // Membuat pengguna
    $admin = User::create([
        'name' => 'Admin',
        'email' => 'admin@desa.id',
        'password' => bcrypt('admin123')
    ]);
    // $admin->givePermissionTo(['default-permission']);
    $admin->assignRole('admin');
    $userRole->givePermissionTo(['user', 'user role', 'user permission']);
    $adminRole->givePermissionTo(Permission::all()); // Admin punya semua izin

    $user = User::create([
        'name' => 'Hikam',
        'email' => 'hikam@desa.id',
        'password' => bcrypt('hikam123')
    ]);

    $user->assignRole('user');
}
}
