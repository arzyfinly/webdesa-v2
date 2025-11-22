<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Menu;

class MenuSeeder extends Seeder
{
    public function run()
    {
        Menu::truncate();



        // Single Menu: Home (tidak punya children)
        Menu::create([
            'title' => 'Home',
            'route' => 'home',
            'icon' => '<svg class="icon">...</svg>',
            'visibility' => 'role',
            'role_name' => 'admin',
            'order' => 0, // letakkan paling atas
            'section' => 'Main Menu', // atau null kalau tidak mau ada section
        ]);

        // Section: General Setting
        $userMgmt = Menu::create([
            'title' => 'User Management',
            'icon' => '<svg class="icon">...</svg>',
            'visibility' => 'role',
            'role_name' => 'admin',
            'order' => 1,
            'section' => 'General Setting',
        ]);

        $submenus = [
            [
                'title' => 'User',
                'route' => 'users.index',
                'permission_name' => 'user',
                'order' => 1,
            ],
            [
                'title' => 'Role & Permission',
                'route' => 'role.index',
                'permission_name' => 'role permission',
                'order' => 2,
            ],
            [
                'title' => 'User & Role',
                'route' => 'userRole.index',
                'permission_name' => 'user role',
                'order' => 3,
            ],
            [
                'title' => 'User & Permission',
                'route' => 'userPermission.index',
                'permission_name' => 'user permission',
                'order' => 4,
            ],
        ];
        Menu::create([
            'title' => 'Menu Management',
            'route' => 'menu.index',
            'icon' => '<svg class="icon">...</svg>',
            'visibility' => 'role',
            'role_name' => 'admin',
            'order' => 2,
            'section' => 'General Setting',
        ]);

        Menu::create([
            'title' => 'Agenda',
            'route' => 'agenda.index',
            'icon' => '<svg class="icon">...</svg>',
            'visibility' => 'role',
            'role_name' => 'admin',
            'order' => 2,
            'section' => 'Main Menu',
        ]);


        foreach ($submenus as $submenu) {
            Menu::create([
                'title' => $submenu['title'],
                'route' => $submenu['route'],
                'icon' => '<svg class="icon">...</svg>',
                'visibility' => 'permission',
                'permission_name' => $submenu['permission_name'],
                'parent_id' => $userMgmt->id,
                'order' => $submenu['order'],
                'section' => 'General Setting',
            ]);
        }

        // Section: Report Section
        $reportMgmt = Menu::create([
            'title' => 'Report Management',
            'icon' => '<svg class="icon">...</svg>',
            'visibility' => 'role',
            'role_name' => 'admin',
            'order' => 2,
            'section' => 'Report Section',
        ]);

        Menu::create([
            'title' => 'Monthly Report',
            'route' => 'reports.monthly',
            'icon' => '<svg class="icon">...</svg>',
            'visibility' => 'permission',
            'permission_name' => 'report monthly',
            'parent_id' => $reportMgmt->id,
            'order' => 4,
            'section' => 'Report Section',
        ]);

        $landing_page = Menu::create([
            'title' => 'Landing Page Section',
            'icon' => '<svg class="icon">...</svg>',
            'visibility' => 'role',
            'role_name' => 'admin',
            'order' => 2,
            'section' => 'Landing Page Setting',
        ]);

        Menu::create([
            'title' => 'Modul Type',
            'route' => 'moduletype.index',
            'icon' => '<svg class="icon">...</svg>',
            'visibility' => 'permission',
            'permission_name' => 'module_type',
            'parent_id' => $landing_page->id,
            'order' => 1,
            'section' => 'Landing Page Setting',
        ]);

        Menu::create([
            'title' => 'Modul',
            'route' => 'module.index',
            'icon' => '<svg class="icon">...</svg>',
            'visibility' => 'permission',
            'permission_name' => 'module',
            'parent_id' => $landing_page->id,
            'order' => 2,
            'section' => 'Landing Page Setting',
        ]);

        Menu::create([
            'title' => 'Menu',
            'route' => 'menu_landing_page.index',
            'icon' => '<svg class="icon">...</svg>',
            'visibility' => 'permission',
            'permission_name' => 'menu_landing_page',
            'parent_id' => $landing_page->id,
            'order' => 3,
            'section' => 'Landing Page Setting',
        ]);

        Menu::create([
            'title' => 'Module Position',
            'route' => 'module_position.index',
            'icon' => '<svg class="icon">...</svg>',
            'visibility' => 'permission',
            'permission_name' => 'module_position',
            'parent_id' => $landing_page->id,
            'order' => 3,
            'section' => 'Landing Page Setting',
        ]);
    }
}
