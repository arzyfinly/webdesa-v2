<?php

namespace App\Http\Controllers;
use Yajra\DataTables\DataTables;
use Illuminate\Http\Request;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Gate;
class UserController extends Controller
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

        $pageName = 'Daftar Pengguna';
        $smallPageName = 'List Daftar Pengguna';

        return view('pages.users.index', compact('pageName', 'smallPageName'));
    }

    public function getUsers(Request $request)
    {
        $users = User::select(['id', 'name', 'email', 'created_at'])->get();

        try {
            return DataTables::of($users)
                ->addIndexColumn()

                ->addColumn('created_at', function ($user) {
                    Carbon::setLocale('id');
                    return Carbon::parse($user->created_at)->translatedFormat('l, d F Y');
                })
                ->addColumn('action', function ($user) {
                    return '<button class="btn btn-sm btn-warning edit-inline" data-id="'.$user->id.'">✏</button>
                            <button class="btn btn-sm btn-danger delete-module" data-id="'.$user->id.'">🗑 </button>';
                })
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    public function getRoles()
    {
        $roles = Role::whereNotIn('name', ['admin', 'administrator'])
        ->select('id', 'name')
        ->get();

        return response()->json($roles);

    }

    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
{
    $messages = [
        'name.required' => 'Nama wajib diisi.',
        'name.string' => 'Nama harus berupa teks.',
        'name.max' => 'Nama tidak boleh lebih dari :max karakter.',

        'email.required' => 'Email wajib diisi.',
        'email.email' => 'Format email tidak valid.',
        'email.unique' => 'Email sudah digunakan, silakan gunakan email lain.',

        'password.required' => 'Password wajib diisi.',
        'password.min' => 'Password minimal :min karakter.',

        'user_role.required' => 'Role wajib dipilih.',
        'user_role.exists' => 'Role yang dipilih tidak valid.',
    ];

    $validator = Validator::make($request->all(), [
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6',
        'user_role' => 'required|exists:roles,id',
    ], $messages);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'errors' => $validator->errors(),
        ], 422);
    }

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => bcrypt($request->password),
    ]);

    // Tambahkan Role ke User
    $role = Role::find($request->user_role);
    if ($role) {
        $user->assignRole($role->name); // Jika menggunakan Spatie
    }

    return response()->json([
        'success' => true,
        'message' => 'User berhasil ditambahkan',
        'data' => $user,
    ]);
}

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    public function updateUser(Request $request, $id)
    {
        // Find user by ID and update their information
        $user = User::find($id);
        if ($user) {
            $user->name = $request->input('name');
            $user->email = $request->input('email');
            $user->save();

            return response()->json(['success' => true, 'message' => 'User updated successfully!']);
        }

        return response()->json(['success' => false, 'message' => 'User not found!'], 404);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        if ($user) {
            $user->delete();
            return response()->json(['success' => true, 'message' => 'User deleted successfully!']);
        }

        return response()->json(['success' => false, 'message' => 'User not found!'], 404);
    }
}
