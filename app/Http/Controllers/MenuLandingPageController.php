<?php

namespace App\Http\Controllers;

use App\Models\MenuLandingPage;
use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use Carbon\Carbon;
use Validator;
class MenuLandingPageController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        $pageName = 'Menu Landing Page';
        $smallPageName = 'List Menu Landing Page';

        return view('pages.menu_landing_page.index',compact('pageName','smallPageName'));
    }

    public function getParentMenus()
    {
        $menus = MenuLandingPage::whereNull('parent_id')->get(['id', 'name']);
        return response()->json($menus);
    }


public function getMenus()
{
    Carbon::setLocale('id');

    $parents = MenuLandingPage::whereNull('parent_id')
        ->with(['children' => function ($query) {
            $query->orderBy('order');
        }])
        ->orderBy('order')
        ->get();

    $data = collect(); // gunakan collect() agar bisa pakai DataTables::of()

    $counter = 1;
    foreach ($parents as $parent) {
        $childCount = $parent->children->count();

        // Parent
        $data->push([
            'id' => $parent->id,
            'no' => $counter++,
            'name' => $parent->name,
            'slug' => $parent->slug,
            'type' => 'Parent',
            'order' => $parent->order,
            'parent_name' => '—',
            'active_status' => $parent->status,
            'created_at' => Carbon::parse($parent->created_at)->translatedFormat('l, d F Y'),
            'child_count' => $childCount
        ]);

        // Child
        foreach ($parent->children as $child) {
            $data->push([
                'id' => $child->id,
                'no' => $counter++,
                'name' => '└─ ' . $child->name,
                'slug' => $child->slug,
                'type' => 'Child',
                'order' => $child->order,
                'parent_name' => $parent->name,
                'active_status' => $child->status,
                'created_at' => Carbon::parse($child->created_at)->translatedFormat('l, d F Y'),
                'child_count' => 0
            ]);
        }
    }

    return response()->json(['data' => $data]);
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
            'nama.required' => 'Nama wajib diisi.',
            'nama.string' => 'Nama harus berupa teks.',
            'nama.max' => 'Nama tidak boleh lebih dari :max karakter.',
            'nama.unique' => 'Nama tidak boleh sama dari yang lain !.',

            'slug.required' => 'Slug wajib diisi.',
            'slug.string' => 'Slug harus berupa teks.',
            'slug.max' => 'Slug tidak boleh lebih dari :max karakter.',

            'status.boolean' => 'Status harus bernilai 0 (Aktif) atau 1 (Tidak Aktif).',
            'status.required' => 'Status wajib dipilih.',

            'order.integer' => 'order harus bernilai Angka.',
            'order.required' => 'order wajib dipilih.',

        ];

        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255|unique:menu_landing_pages,name',
            'slug' => 'required',
            'status' => 'required|boolean',
            'order' => 'required|integer',

        ], $messages);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }
        $isParent = $request->is_parent;
        $parentId = $request->parent_id;
        // dd($isParent == 1 ? $parentId : null);

        $menu = MenuLandingPage::create([
            'name' => $request->nama,
            'slug' => $request->slug,
            'active' => $request->status,
            'order' => $request->order,
            'parent_id' => $isParent == 1 ? $parentId : null,
        ]);



        return response()->json([
            'success' => true,
            'message' => 'Menu berhasil ditambahkan',
            'data' => $menu,
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\MenuLandingPage  $menuLandingPage
     * @return \Illuminate\Http\Response
     */
    public function show(MenuLandingPage $menuLandingPage)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\MenuLandingPage  $menuLandingPage
     * @return \Illuminate\Http\Response
     */
    public function edit(MenuLandingPage $menuLandingPage)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\MenuLandingPage  $menuLandingPage
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, MenuLandingPage $menuLandingPage)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\MenuLandingPage  $menuLandingPage
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            $menu = MenuLandingPage::findOrFail($id);

            // Cek apakah punya child
            if ($menu->children()->count() > 0) {
                return response()->json([
                    'status' => false,
                    'message' => 'Menu tidak dapat dihapus karena memiliki sub-menu. Harap hapus sub-menu terlebih dahulu.'
                ]);
            }

            $menu->delete();

            return response()->json([
                'status' => true,
                'message' => 'Menu berhasil dihapus.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Gagal menghapus menu: ' . $e->getMessage()
            ], 500);
        }
    }

}
