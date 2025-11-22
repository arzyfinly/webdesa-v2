<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ModulePosition;
use App\Models\Module;
use App\Models\MenuLandingPage;
use Yajra\DataTables\DataTables;
use Carbon\Carbon;
class ModulePositionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    public function index()
    {
        $modules = Module::all();
        $menus = MenuLandingPage::with('children')->whereNotNull('parent_id')->get();
        // dd($menus);
        $pageName = 'Module Position Page';
        $smallPageName = 'List Module Position';
        return view('pages.module_position.index',compact('pageName','smallPageName','modules','menus'));
    }

    public function getMenus()
{
    // Fetch root menus and their children
    $menus = MenuLandingPage::with('children')->whereNull('parent_id')->get();

    // Return the menus as a JSON response
    return response()->json($menus);
}

    public function getModulePosition(Request $request)
    {
        try {
            $modules = ModulePosition::with(['module','menu_landing_page'])->select(['id', 'module_id','menu_landing_page_id', 'order','position','active','created_at'])->get();
            // dd($modules);
            return DataTables::of($modules)
            ->addIndexColumn()
            ->addColumn('menu', function ($module) {
                return $module->menu_landing_page->name ?? '-';
            })
            ->addColumn('module', function ($module) {
                return $module->module->title ?? '-';
            })
            ->addColumn('created_at', function ($module) {
                Carbon::setLocale('id');
                return Carbon::parse($module->created_at)->translatedFormat('l, d F Y');
            })
            ->addColumn('action', function ($module) {
                return '<button class="btn btn-sm btn-warning edit-inline" data-id="'.$module->id.'"><i class="bi bi-pencil-square"></i></button>
                        <button class="btn btn-sm btn-danger delete-module" data-id="'.$module->id.'"><i class="bi bi-trash"></i></button>';
            })
            ->rawColumns(['action'])
            ->make(true);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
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
        $validated = $request->validate([
            'module_id' => 'required|exists:modules,id',
            'menu_landing_page_id' => 'required|exists:menu_landing_pages,id',
            'position' => 'required|string|max:100',
            'order' => 'nullable|integer',
            'active' => 'required|boolean',
        ], [
            'module_id.required' => 'Modul harus dipilih.',
            'menu_landing_page_id.required' => 'Menu harus dipilih.',
            'position.required' => 'Posisi wajib diisi.',
            'position.max' => 'Posisi maksimal 100 karakter.',
            'active.required' => 'Status aktif harus dipilih.',
        ]);

        $modulePosition = ModulePosition::create($validated);

        return response()->json([
            'message' => 'Data berhasil disimpan.',
            'data' => $modulePosition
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


    public function update(Request $request, $id)
    {
        $request->validate([
            'position' => 'required',
            'menu' => 'required|exists:menu_landing_pages,id',
            'order' => 'required|integer',
            'active' => 'required|in:0,1',
        ]);

        $item = ModulePosition::findOrFail($id);
        $item->order = $request->order;
        $item->active = $request->active;
        $item->position = $request->position;
        $item->menu_landing_page_id = $request->menu;
        $item->save();

        return response()->json(['message' => 'Data berhasil diperbarui.']);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
