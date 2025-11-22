<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Menu;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class MenuController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        // $controller = class_basename($this);
        // $permission = getPermissionFromDatabase($controller);
        // $this->middleware("can:$permission");
        $this->middleware('role:admin');
    }

    public function index()
    {
        $menus = Menu::with('children')->whereNull('parent_id')->orderBy('order')->get();
        $pageName = 'Menu Management';
        $smallPageName = 'List Daftar Menu';
        return view('pages.menu.index', compact('pageName', 'smallPageName'));
    }

    public function getSidebarHtml()
    {
        $menus = Menu::with('children')->whereNull('parent_id')->orderBy('order')->get();

        $html = view('layouts.partials.sidebar', compact('menus'))->render(); // Misal: views/partials/sidebar.blade.php
        return response()->json(['html' => $html]);
    }



    public function getMenusForDatatable()
    {

        $parents = Menu::whereNull('parent_id')
                        ->with('children')
                        ->orderBy('order')
                        ->get();
        $data = [];
        $counter = 1;

        foreach ($parents as $parent) {
            $childCount = $parent->children->count();
            // Parent
            $data[] = [
                'id' => $parent->id,
                'no' => $counter++,
                'title' => $parent->title,
                'route' => $parent->route,
                'type' => 'Parent',
                'parent' => '—',
                'section' => $parent->section,
                'child_count' => $childCount // <-- tambahkan ini
            ];

            // Child
            foreach ($parent->children()->orderBy('order')->get() as $child) {
                $data[] = [
                    'id' => $child->id,
                    'no' => $counter++,
                    'title' => '└─ ' . $child->title,
                    'route' => $child->route,
                    'type' => 'Child',
                    'parent' => $parent->title,
                    'section' => $child->section,
                    'child_count' => 0 // <-- supaya aman walau dipanggil di JS
                ];
            }
        }

        return response()->json(['data' => $data]);
    }

    private function isValidStructure(array $menus, int $depth = 1, &$hasSeenController = false): bool
    {
        foreach ($menus as $menuItem) {
            $menu = Menu::find($menuItem['id']);
            if (!$menu) return false;

            // ❌ Maksimal 2 level
            if ($depth > 2) return false;

            // ❌ Child tidak boleh di level pertama
            if ($depth === 1 && $menu->type === 'child') return false;

            // ❌ Di level 1, child tidak boleh muncul sebelum controller
            if ($depth === 1) {
                if ($menu->type === 'controller') {
                    $hasSeenController = true;
                }

                if ($menu->type === 'child' && !$hasSeenController) {
                    return false;
                }
            }

            // Cek anak-anaknya
            if (isset($menuItem['children']) && is_array($menuItem['children'])) {
                if (!$this->isValidStructure($menuItem['children'], $depth + 1, $hasSeenController)) {
                    return false;
                }
            }
        }

        return true;
    }


    public function updateOrder(Request $request)
    {
        $menu = $request->input('menu');

        if (!$this->isValidStructure($menu)) {
            return response()->json(['message' => 'Struktur menu tidak valid: tidak boleh lebih dari 2 level, child tidak boleh di level 1, dan tidak boleh berada di atas controller.'], 422);
        }

        $this->updateMenuPositions($menu);

        return response()->json(['message' => 'Menu updated']);
    }


    private function updateMenuPositions(array $menus, $parentId = null)
    {
        foreach ($menus as $index => $menu) {
            Menu::where('id', $menu['id'])->update([
                'order' => $index + 1,
                'parent_id' => $parentId
            ]);

            if (isset($menu['children'])) {
                $this->updateMenuPositions($menu['children'], $menu['id']);
            }
        }
    }


    public function store(Request $request)
    {
        // Validasi data yang dikirim dari AJAX
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'icon' => 'nullable|string',
            'route' => 'nullable|string',
            'section' => 'nullable|string',
            'visibility' => 'required|string|in:role,public', // visibility harus ada
            'role_name' => 'nullable|array',
            'permission_name' => 'nullable|array',
            'order' => 'nullable|integer',
            'parent_id' => 'nullable|exists:menus,id',
        ]);

        // Simpan Menu
        $menu = new Menu();
        $menu->title = $validatedData['title'];
        $menu->section = $validatedData['section'];
        $menu->icon = $validatedData['icon'] ?? null;
        $menu->route = $validatedData['route'] ?? null;
        $menu->visibility = $validatedData['visibility'];
        $menu->role_name = isset($validatedData['role_name']) ? json_encode($validatedData['role_name']) : null;
        $menu->permission_name = isset($validatedData['permission_name']) ? json_encode($validatedData['permission_name']) : null;
        $menu->order = $validatedData['order'] ?? 0;
        $menu->parent_id = $validatedData['parent_id'] ?? null;
        $menu->save();

        return response()->json([
            'success' => true,
            'message' => 'Menu berhasil ditambahkan.',
            'data' => $menu,
        ]);
    }


    public function edit($id)
    {
        $menu = Menu::findOrFail($id);
        $children = $menu->children;

        if ($children->count()) {
            $nestableHtml = view('pages.menu.partials.nestable', [
                'parent' => $menu,
                'children' => $children
            ])->render();

            return response()->json([
                'has_children' => true,
                'nestable_html' => $nestableHtml
            ]);
        } else {
            $formHtml = view('menus.partials.inline_form', ['menu' => $menu])->render();

            return response()->json([
                'has_children' => false,
                'form_html' => $formHtml
            ]);
        }
    }


    public function getParentMenus(Request $request)
    {
        $menus = Menu::whereNull('parent_id')->get(); // hanya ambil menu induk

        return response()->json($menus, 200);
    }

    public function getRoleMenus(Request $request)
    {
        $role = Role::all(); // hanya ambil menu induk

        return response()->json($role, 200);
    }

    public function getPermissionMenus(Request $request)
    {
        $permission = Permission::all(); // hanya ambil menu induk

        return response()->json($permission, 200);
    }

}
