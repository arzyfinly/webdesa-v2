<?php

namespace App\Http\Controllers;

use App\Models\InformasiPublik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;
use Carbon\Carbon;
class InformasiPublikController extends Controller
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
    {   $pageName = 'Data Informasi Publik';
        $smallPageName = 'List Data Informasi Publik';
        return view('pages.data.data-informasi-publik.index',compact('pageName','smallPageName'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function getDataInformasiPublik(Request $request)
    {
        $informasi = InformasiPublik::select(['id', 'judul', 'tahun', 'kategori','dokumen','is_public','created_at'])->get();

        try {
            return DataTables::of($informasi)
                ->addIndexColumn()
                ->addColumn('dokumen', function ($info) {
                    $url = asset('storage/' . $info->dokumen);
                    return '<a href="' . $url . '" target="_blank" class="btn btn-sm btn-primary">📄 Lihat PDF</a>';
                })

                ->addColumn('created_at', function ($info) {
                    Carbon::setLocale('id');
                    return Carbon::parse($info->created_at)->translatedFormat('l, d F Y');
                })
                ->addColumn('action', function ($info) {
                    return '<button class="btn btn-sm btn-warning edit-inline" data-id="'.$info->id.'">✏</button>
                            <button class="btn btn-sm btn-danger delete-module" data-id="'.$info->id.'">🗑 </button>';
                })
                ->rawColumns(['action','dokumen'])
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
        try {
            // Validasi data
            $validated = $request->validate([
                'judul'     => 'required|string|max:255',
                'tahun'     => 'required',
                'kategori'  => 'required|string|max:100',
                'dokumen'   => 'required|file|mimes:pdf|max:2048',
                'is_public' => 'required|in:0,1',
            ], [
                'judul.required'     => 'Judul harus dipilih.',
                'tahun.required'     => 'Menu harus dipilih.',
                'kategori.required'  => 'Kategori wajib diisi.',
                'dokumen.required'   => 'Dokumen wajib diisi.',
                'dokumen.file'       => 'Dokumen harus bertipe file.',
                'dokumen.mimes'      => 'Dokumen harus bertipe PDF.',
                'dokumen.max'        => 'Dokumen maksimal size 2MB.',
                'is_public.required' => 'Status privasi harus dipilih.',
            ]);

            // Periksa apakah file dokumen ada dan valid
            if ($request->hasFile('dokumen') && $request->file('dokumen')->isValid()) {
                $file = $request->file('dokumen');

                // Debug: Nama file asli
                logger('Nama file asli: ' . $file->getClientOriginalName());

                // Simpan file dengan nama unik
                $filename = uniqid('dokumen_') . '.' . $file->getClientOriginalExtension();
                $path = $file->storeAs('dokumen', $filename, 'public');

                // Debug: Cek path file setelah disimpan
                logger('Path file: ' . $path);

                // Simpan path file ke dalam array validated
                $validated['dokumen'] = $path;
            } else {
                // Debug: Jika file tidak ada atau tidak valid
                logger('File tidak ada atau tidak valid');
            }

            // Simpan data lainnya ke database
            $informasiPublik = InformasiPublik::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Data berhasil disimpan.',
                'data'    => $informasiPublik
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal.',
                'errors'  => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan.',
                'error'   => $e->getMessage()
            ], 500);
        }
    }



    /**
     * Display the specified resource.
     *
     * @param  \App\Models\InformasiPublik  $informasiPublik
     * @return \Illuminate\Http\Response
     */
    public function show(InformasiPublik $informasiPublik)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\InformasiPublik  $informasiPublik
     * @return \Illuminate\Http\Response
     */
    public function edit(InformasiPublik $informasiPublik)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\InformasiPublik  $informasiPublik
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, InformasiPublik $informasiPublik)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\InformasiPublik  $informasiPublik
     * @return \Illuminate\Http\Response
     */
    public function destroy(InformasiPublik $informasiPublik)
    {
        //
    }
}
