<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Spatie\Permission\Models\Permission;
class UserPermissionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        // $controller = class_basename($this);
        // $permission = getPermissionFromDatabase($controller);
        // $this->middleware("can:$permission");
        $this->middleware('role:admin');

    }

    public function index() {
        $user = User::where('name', '!=', 'admin')->get();

        $pageName = 'Tambahkan Permission Untuk Pengguna';
        $smallPageName = 'List Daftar Permission Pengguna';

        return view('pages.userPermission.index', compact('pageName', 'smallPageName'));
    }

    public function getUsers() {
        $user = User::all();

        return response()->json($user, 200);
    }

    public function getUserPermissions($userId)
    {
        $allPermission = Permission::all();

        $user = User::findOrFail($userId);
        $userPermissionIds = $user->permissions()->pluck('id')->toArray();


        return response()->json([
            'permission' => $allPermission,
            'user_permission_ids' => $userPermissionIds
        ]);
    }


    public function update(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,id'
        ]);

        $user = User::findOrFail($request->user_id);

        $permissionIds = $request->permissions ?? []; // Bisa kosong
        $permissionNames = Permission::whereIn('id', $permissionIds)->pluck('name')->toArray();

        $user->syncPermissions($permissionNames); // Kosong = hapus semua

        return response()->json([
            'success' => true,
            'message' => count($permissionNames) > 0
                ? 'Permission berhasil diperbarui.'
                : 'Semua permission telah dihapus dari user ini.'
        ]);
    }

}
