<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Spatie\Permission\Models\Role;
use DB;
class UserRoleController extends Controller
{

    public function __construct()
    {
        $this->middleware(['auth', 'role:admin']);
        // $controller = class_basename($this);
        // $permission = getPermissionFromDatabase($controller);
        // $this->middleware("can:$permission");

    }


    public function index() {
        $user = User::where('name', '!=', 'admin')->get();

        $pageName = 'Tambahkan Role Untuk Pengguna';
        $smallPageName = 'List Daftar Role Pengguna';

        return view('pages.userRole.index', compact('pageName', 'smallPageName'));
    }

    public function getUsers() {
        $user = User::all();

        return response()->json($user, 200);
    }

    public function getUserRoles($userId)
    {
        $allRoles = Role::whereNotIn('name', ['admin', 'administrator'])
                ->select('id', 'name')
                ->get();

        $user = User::findOrFail($userId);
        $userRoles = $user->roles()->pluck('roles.id')->toArray();

        return response()->json([
            'roles' => $allRoles,
            'user_role_ids' => $userRoles
        ]);
    }

    public function update(Request $request)
    {
    $user = User::findOrFail($request->user_id);

    $roleIds = $request->roles ?? []; // Bisa kosong
    $roleNames = Role::whereIn('id', $roleIds)->pluck('name')->toArray();

    $user->syncRoles($roleNames); // Kalau kosong, semua role akan dihapus

    return response()->json([
        'success' => true,
        'message' => count($roleNames) > 0
            ? 'Role berhasil diperbarui.'
            : 'Role dihapus, user sekarang tidak memiliki role.'
    ]);
}




}
