<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use Illuminate\Support\Facades\Auth;
class SidebarController extends Controller
{

// public function getMenu()
// {
//     $user = Auth::user();

//     $menus = Menu::whereNull('parent_id')
//         ->orderBy('order')
//         ->get()
//         ->groupBy('section')
//         ->filter(function ($menu) use ($user) {
//             return $this->isVisible($menu, $user);
//         })
//         ->map(function ($menu) use ($user) {
//             return [
//                 'title' => $menu->title,
//                 'route' => $menu->route,
//                 'icon' => $menu->icon,
//                 'children' => Menu::where('parent_id', $menu->id)
//                     ->orderBy('order')
//                     ->get()
//                     ->filter(function ($submenu) use ($user) {
//                         return $this->isVisible($submenu, $user);
//                     })
//                     ->map(function ($submenu) {
//                         return [
//                             'title' => $submenu->title,
//                             'route' => $submenu->route,
//                             'icon' => $submenu->icon,
//                         ];
//                     })
//                     ->values(),
//             ];
//         })
//         ->values();

//     return response()->json($menus);
// }

// private function isVisible($menu, $user)
// {
//     switch ($menu->visibility) {
//         case 'public':
//             return true;
//         case 'role':
//             return $user->hasRole($menu->role_name);
//         case 'permission':
//             return $user->can($menu->permission_name);
//         default:
//             return false;
//     }
// }

}
