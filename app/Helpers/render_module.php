<?php

use App\Models\Menu;
use App\Models\Module;
use App\Models\MenuLandingPage;

function render_module($position)
{
    $slug = request()->segment(1) ?? 'beranda';
    $menu = MenuLandingPage::where('slug', $slug)->first();

    if (!$menu) return '';

    $modules = \DB::table('module_menu_position')
        ->join('modules', 'modules.id', '=', 'module_menu_position.module_id')
        ->join('module_types', 'modules.module_type_id', '=', 'module_types.id')
        ->where('module_menu_position.menu_landing_page_id', $menu->id)
        ->where('module_menu_position.position', $position)
        ->where('module_menu_position.active', true)
        ->orderBy('module_menu_position.order')
        ->select('modules.*', 'module_types.slug as type_slug', 'module_menu_position.position')
        ->get();

    $output = '';
    foreach ($modules as $module) {
        $view = 'modules.' . $module->type_slug;
        $content = json_decode($module->content, true); // tergantung field kamu

        if (view()->exists($view)) {
            $output .= view($view, ['module' => $module, 'content' => $content])->render();
        }
    }

    return $output;
}


