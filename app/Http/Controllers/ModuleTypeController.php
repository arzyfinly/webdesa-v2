<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ModuleType;
use Yajra\DataTables\DataTables;
use Carbon\Carbon;
use Validator;
class ModuleTypeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $pageName = 'Module Type Page';
        $smallPageName = 'List Module Type';
        return view('pages.moduletype.index',compact('pageName','smallPageName'));
    }


    public function getModuleType(Request $request)
    {
        $modules = ModuleType::select(['id', 'name', 'label','created_at'])->get();

        try {
            return DataTables::of($modules)
                ->addIndexColumn()

                ->addColumn('created_at', function ($module) {
                    Carbon::setLocale('id');
                    return Carbon::parse($module->created_at)->translatedFormat('l, d F Y');
                })
                ->addColumn('action', function ($module) {
                    return '<button class="btn btn-sm btn-warning edit-inline" data-id="'.$module->id.'">✏</button>
                            <button class="btn btn-sm btn-danger delete-module" data-id="'.$module->id.'">🗑 </button>';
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
        $messages = [
            'name.required' => 'Nama wajib diisi.',
            'name.string' => 'Nama harus berupa teks.',
            'name.max' => 'Nama tidak boleh lebih dari :max karakter.',
            'name.unique' => 'Nama tidak boleh sama dari yang lain !.',

            'label.required' => 'Label wajib diisi.',
            'label.string' => 'Label harus berupa teks.',
            'label.max' => 'Label tidak boleh lebih dari :max karakter.',



        ];

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:module_types,name',
            'label' => 'required|string|max:255|unique:module_types,label',


        ], $messages);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors(),
            ], 422);
        }

        $module = ModuleType::create([
            'name' => $request->name,
            'label' => $request->label,
        ]);



        return response()->json([
            'success' => true,
            'message' => 'Module Type berhasil ditambahkan',
            'data' => $module,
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
        //
    }
}
