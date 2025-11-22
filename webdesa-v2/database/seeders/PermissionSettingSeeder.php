<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MiddlewarePermission;
class PermissionSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $isi = [
            [
                'controller' => 'UserController',
                'permission' => 'user'
            ],
            [
                'controller' => 'UserRoleController',
                'permission' => 'user role'
            ],
            [
                'controller' => 'UserPermissionController',
                'permission' => 'user permission'
            ],
        ];

        foreach ($isi as $val) {
            MiddlewarePermission::insert([
                'controller' => $val['controller'],
                'permission' => $val['permission'],
            ]);
        }
    }
}
