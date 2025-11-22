<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Module;
use App\Models\ModuleType;
use DB;
use Yajra\DataTables\DataTables;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
class ModuleController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
        // $controller = class_basename($this);
        // $permission = getPermissionFromDatabase($controller);
        // $this->middleware("can:$permission");
        // $this->middleware('role:admin');
    }

    public function index()
    {
        $pageName = 'Module Page';
        $smallPageName = 'List Module';
        $moduleTypes = ModuleType::all();
        return view('pages.module.index',compact('pageName','smallPageName','moduleTypes'));
    }


    public function uploadImage(Request $request)
{
    // Validasi file gambar
    $request->validate([
        'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
    ]);

    // Upload file
    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $imageName = time().'.'.$image->getClientOriginalExtension();
        $imagePath = $image->storeAs('public/images', $imageName); // Menyimpan file di folder storage

        // Kembalikan URL gambar sebagai respons
        return response()->json([
            'link' => asset('storage/images/'.$imageName) // Menyertakan link file
        ]);
    }

    return response()->json(['error' => 'No file uploaded'], 400);
}




    public function getModules(Request $request)
    {
        try {
            $modules = Module::with('type')->select(['id', 'module_type_id', 'title','content','image','created_at']);

            return DataTables::of($modules)
            ->addIndexColumn()
            ->addColumn('module_type', function ($module) {
                return $module->type->name ?? '-';
            })
            ->addColumn('created_at', function ($module) {
                Carbon::setLocale('id');
                return Carbon::parse($module->created_at)->translatedFormat('l, d F Y');
            })
            ->addColumn('action', function ($module) {
                return '<button class="btn btn-sm btn-warning edit-inline" data-id="'.$module->id.'">✏</button>
                        <button class="btn btn-sm btn-danger delete-module" data-id="'.$module->id.'">🗑</button>';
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
        // dd($request->all());
        $request->validate([
            'module_type_id' => 'required|exists:module_types,id',
            'title' => 'required|string|max:255',
            'content' => 'nullable|string',
            'tanggal' => 'required|date',
            'mulai' => 'required',
            'slug' => 'required',
            'image' => 'nullable|mimes:jpg,jpeg,png,gif,svg,pdf|max:2048',
            'random' => 'nullable|string|max:255',
        ]);


         if ($request->has('isHumanCheckbox')) {
            $random = auth()->user()->name;
        } else {
            $random = $request->input('random');
        }


         $tanggal = $request->tanggal; // contoh: "2025-04-21"
         $waktu   = $request->mulai;   // contoh: "14:30"

         $date = Carbon::parse($tanggal);
         $time = Carbon::parse($tanggal);

         $moduleType = ModuleType::findOrFail($request->input('module_type_id'));
         $type = $moduleType->type;

         $content = $request->input('content');

         if ($type === 'list') {
             $contentArray = array_filter(array_map('trim', explode("\n", $content)));
             $content = json_encode($contentArray);
         }

         $data = [
             'module_type_id' => $request->input('module_type_id'),
             'title' => $request->input('title'),
             'content' => $content,
             'date' => $date,
             'time' => $time,
             'slug' => $request->slug,
             'random' => $random,
         ];

       if ($request->hasFile('image')) {
            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension();
            $filename = time() . '_' . $file->getClientOriginalName();

            if (in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'svg'])) {
                $file->move(public_path('modules/images'), $filename);
                $data['image'] = 'modules/images/' . $filename;
            } elseif ($extension === 'pdf') {
                $file->move(public_path('modules/pdfs'), $filename);
                $data['image'] = 'modules/pdfs/' . $filename; // bisa pakai kolom baru seperti file_path jika mau pisah
            }
        }

         $module = Module::create($data);

         return response()->json([
             'message' => 'Modul berhasil ditambahkan!',
             'data' => $module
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
        $module = Module::findOrFail($id);
        // dd($module->image && File::exists(public_path($module->image)));
        // Hapus file image jika ada dan file-nya eksis
        if ($module->image && File::exists(public_path($module->image))) {
            File::delete(public_path($module->image));
        }

        // Hapus data module dari database
        $module->delete();

        return response()->json(['success' => true, 'message' => 'Module berhasil dihapus']);
    }

}
