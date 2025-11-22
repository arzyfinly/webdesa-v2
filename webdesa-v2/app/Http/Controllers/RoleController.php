<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\PermissionRegistrar;
use Illuminate\Support\Facades\Artisan;
class RoleController extends Controller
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
        // $permissions = Permission::where('name', 'like', 'module' . '-%')->get();
        // dd($permissions);

        $user = User::where('email', 'admin@desa.id')->first();

        $pageName = 'Role Management';
        $smallPageName = 'List Daftar Role';
        return view('pages.role.index', compact('pageName', 'smallPageName'));
    }

    public function getRolesPermissions()
    {
        $excludedRoles = ['user'];
        $excludedPermissions = ['default-permission'];

        $roles = Role::with('permissions')
            ->whereNotIn('name', $excludedRoles)
            ->get();

        // Format ulang data role
        $roles = $roles->map(function ($role) {
            return [
                'id' => $role->id,
                'name' => strtoupper($role->name),
                'permissions' => $role->permissions->pluck('id')
            ];
        });

        // Ambil semua permission kecuali yang dikecualikan
        $permissions = Permission::whereNotIn('name', $excludedPermissions)
            ->get()
            ->map(function ($permission) {
                return [
                    'id' => $permission->id,
                    'name' => ucwords($permission->name)
                ];
            });

        return response()->json([
            'roles' => $roles,
            'permissions' => $permissions
        ]);
    }



    public function store(Request $request)
    {
        // Validasi: 'permissions' harus ada dan berbentuk array
        if (!$request->has('permissions') || !is_array($request->permissions)) {
            return response()->json(['error' => "Data permissions tidak valid"], 400);
        }

        $permissionsByRole = [];

        // Proses input permission per role
        foreach ($request->permissions as $roleId => $permissionIds) {
            if (!is_array($permissionIds)) {
                $permissionIds = []; // fallback agar aman
            }

            foreach ($permissionIds as $permissionId) {
                if (!is_numeric($permissionId)) continue;

                $permission = Permission::find($permissionId);
                if (!$permission) {
                    return response()->json(['error' => "Permission dengan ID {$permissionId} tidak ditemukan"], 404);
                }

                // Simpan permission name berdasarkan role
                $permissionsByRole[$roleId][] = $permission->name;
            }
        }

        // Ambil semua role dari database
        $allRoles = Role::all();

        foreach ($allRoles as $role) {
            $permissionNames = $permissionsByRole[$role->id] ?? []; // kosong jika tidak dikirim

            // Sync permission ke role (hapus yang tidak ada, tambahkan yang baru)
            $role->syncPermissions($permissionNames);
        }

        // Hapus cache permission Spatie (wajib untuk update permission langsung)
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        return response()->json([
            'success' => true,
            'message' => 'Permissions berhasil diperbarui'
        ]);
    }


    public function roleStore(Request $request)
    {
        // dd($request->all());

        $validator = Validator::make($request->all(), [
            'role_name' => 'required|string|unique:roles,name',
            'guard_name_role' => 'required|string|in:api,web',
        ],[
            'role_name.required' => 'Nama Role wajib diisi!',
            'role_name.string' => 'Nama Role harus berupa teks!',
            'role_name.unique' => 'Nama Role sudah ada!',
            'guard_name_role.required' => 'Guard name Role wajib diisi!',
            'guard_name_role.string' => 'Guard name Role harus berupa teks!',
            'guard_name_role.in' => 'Guard name Role tidak valid!',
        ]);

        // Jika validasi gagal, kembalikan error
        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validasi gagal!',
                'errors' => $validator->errors()
            ], 422);
        }

        // Simpan permission baru
        $role = Role::create([
            'name' => $request->role_name,
            'guard_name' => $request->guard_name_role,
        ]);


        return response()->json([
            'message' => 'Role berhasil ditambahkan!',
        ], 201);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function permissionStore(Request $request)
    {
        // dd($request->all());

        $validator = Validator::make($request->all(), [
            'permission_name' => 'required|string|unique:permissions,name',
            'guard_name_permission' => 'required|string|in:api,web',
        ],[
            'permission_name.required' => 'Nama permission wajib diisi!',
            'permission_name.string' => 'Nama permission harus berupa teks!',
            'permission_name.unique' => 'Nama permission sudah ada!',
            'guard_name_permission.required' => 'Guard name permission wajib diisi!',
            'guard_name_permission.string' => 'Guard name permission harus berupa teks!',
            'guard_name_permission.in' => 'Guard name permission tidak valid!',
        ]);

        // Jika validasi gagal, kembalikan error
        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validasi gagal!',
                'errors' => $validator->errors()
            ], 422);
        }

        // Simpan permission baru
        $permission = Permission::create([
            'name' => $request->permission_name,
            'guard_name' => $request->guard_name_permission,
        ]);

        $roles = Role::with('permissions')->get();

        $permissions = Permission::all();
        return response()->json([
            'message' => 'Permission berhasil ditambahkan!',
            'permissions' => $permissions,
            'roles' => $roles,
        ], 201);
    }

    public function updatePermission(Request $request, $id) {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
        ], [
            'name.required' => 'Nama permission wajib diisi!',
            'name.string' => 'Nama permission harus berupa teks!',
            'name.max' => 'Nama permission tidak boleh lebih dari 255 karakter!',
        ]);


        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }else{
            $permission = Permission::findOrFail($id);
            $permission->update([
                'name' => strtolower($request->input('name')),
            ]);
            $permission->name = ucfirst(strtolower($permission->name));




            return response()->json([
                'status' => 'success',
                'message' => 'Permission berhasil diperbarui!',
                'data' => $permission
            ]);
        }

    }





    public function show(Role $role)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Role  $role
     * @return \Illuminate\Http\Response
     */
    public function edit(Role $role)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Role  $role
     * @return \Illuminate\Http\Response
     */

     public function update(Request $request, $id)
     {
         // Validasi input
         $validator = Validator::make($request->all(), [
             'name' => 'required|unique:roles,name,' . $id,
         ],
        [
                'name.required' => 'Nama role wajib diisi!',
                'name.unique' => 'Nama role sudah ada!',
        ]
        );

         if ($validator->fails()) {
             return response()->json([
                 'success' => false,
                 'message' => 'Validasi gagal',
                 'errors' => $validator->errors()
             ], 422);
         }

         // Temukan role berdasarkan ID
         $role = Role::findOrFail($id);
         $role->name = $request->name;
         $role->save();

         $role = strtoupper($role->name);
        //  dd($role);
         return response()->json([
             'success' => true,
             'message' => 'Role berhasil diperbarui',
             'data' => $role
         ]);
     }

     public function rolePermissionDestroy($id)
     {

         $permission = Permission::findOrFail($id);
         if ($permission) {

             DB::table('role_has_permissions')->where('permission_id', $permission->id)->delete();

             DB::table('permissions')->where('id', $id)->delete();

             return response()->json([
                 'status' => 'success',
                 'message' => 'Permission berhasil dihapus!',
             ], 200);
         }
         Artisan::call('permission:cache-reset');
         return response()->json([
             'status' => 'error',
             'message' => 'Permission tidak ditemukan!',
         ], 404);
     }


    public function destroy($id)
    {
     $role = Role::findOrFail($id);

    // Jika ingin sekalian hapus relasi permission-nya juga:
    $role->permissions()->detach();

    $role->delete();

    return response()->json(['success' => true, 'message' => 'Role deleted.']);
    }

}
