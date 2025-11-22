<?php

namespace App\Http\Controllers;

use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use App\models\DataPenduduk;
use Carbon\Carbon;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class DataPendudukController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:admin');

    }

    public function index()
    {
        $pageName = 'Data Penduduk Page';
        $smallPageName = 'List Data Penduduk';
        return view('pages.data.penduduk.index',compact('pageName','smallPageName'));
    }

    public function template()
    {
        $path = public_path('download/template-penduduk.xlsx');

        return response()->download($path, 'template-penduduk.xlsx');
    }

    public function store(Request $request)
{
    // Validasi semua input
    $request->validate([
        'no_nik' => [
            'required',
            'digits:16',
            'regex:/^[0-9]+$/',
            function ($attribute, $value, $fail) {
                if (!$this->isValidNIK($value)) {
                    $fail('NIK tidak valid berdasarkan tanggal lahir.');
                }
            }
        ],
        'nik_ayah' => [
            'required',
            'digits:16',
            'regex:/^[0-9]+$/',
            function ($attribute, $value, $fail) {
                if (!$this->isValidNIK($value)) {
                    $fail('NIK Ayah tidak valid berdasarkan tanggal lahir.');
                }
            }
        ],
        'nik_ibu' => [
            'required',
            'digits:16',
            'regex:/^[0-9]+$/',
            function ($attribute, $value, $fail) {
                if (!$this->isValidNIK($value)) {
                    $fail('NIK Ibu tidak valid berdasarkan tanggal lahir.');
                }
            }
        ],
        'no_kk' => [
            'required',
            'digits:16',
            'regex:/^[0-9]+$/',
        ],
        'jenis_kelamin' => [
            'required',
            'in:Laki-laki,Perempuan', // Validasi hanya menerima 'L' atau 'P'
        ],
        'tanggal_lahir' => [
            'required',
            'date_format:Y-m-d',
            function ($attribute, $value, $fail) use ($request) {
                // Memastikan tanggal lahir valid dengan jenis kelamin
                if ($request->jenis_kelamin == 'L') {
                    $year = substr($request->no_nik, 6, 2); // Tahun dari NIK
                    $currentYear = date('Y');
                    // Validasi agar tahun lahir sesuai dengan data dari NIK (Laki-laki atau Perempuan)
                    if ($year > (int)substr($currentYear, 2, 2)) {
                        $fail('Tahun lahir tidak sesuai dengan NIK Laki-laki.');
                    }
                } elseif ($request->jenis_kelamin == 'P') {
                    // Memvalidasi tanggal lahir perempuan
                    $year = substr($request->no_nik, 6, 2); // Tahun dari NIK
                    $currentYear = date('Y');
                    // Validasi agar tahun lahir sesuai dengan data dari NIK (Laki-laki atau Perempuan)
                    if ($year > (int)substr($currentYear, 2, 2)) {
                        $fail('Tahun lahir tidak sesuai dengan NIK Perempuan.');
                    }
                }
            }
        ],
        'nama' => 'required|string|max:255',
        'tempat_lahir' => 'required|string|max:255',
        'golongan_darah' => 'nullable|string|max:3',
        'agama' => 'required',
        'pendidikan' => 'nullable|string|max:100',
        'pekerjaan' => 'nullable|string|max:100',
        'status_kawin' => 'nullable|string|max:50',
        'status_hubungan_dalam_keluarga' => 'required|string|max:100',
        'kewarga_negaraan' => 'nullable|string|max:100',
        'no_pasport' => 'nullable|string|max:50',
        'no_kitas_kitap' => 'nullable|string|max:50',
        'alamat' => 'nullable|string|max:255',
        'dusun' => 'nullable|string|max:100',
        'rt_rw' => 'nullable|string|max:10',
        'nama_ibu' => 'required',
        'nama_ayah' => 'required',
        'alamat' => 'required',
    ], [
        'alamat.required' => 'Alamat harus di isi !',
        'nama_ibu.required' => 'Nama Ibu harus di isi !',
        'nama_ayah.required' => 'Nama Ayah harus di isi !',
        'no_nik.required' => 'NIK wajib diisi.',
        'no_nik.digits' => 'NIK harus tepat 16 angka.',
        'no_nik.regex' => 'NIK hanya boleh angka.',

        'nik_ayah.required' => 'NIK Ayah wajib diisi.',
        'nik_ayah.digits' => 'NIK Ayah harus tepat 16 angka.',
        'nik_ayah.regex' => 'NIK Ayah hanya boleh angka.',

        'nik_ibu.required' => 'NIK Ibu wajib diisi.',
        'nik_ibu.digits' => 'NIK Ibu harus tepat 16 angka.',
        'nik_ibu.regex' => 'NIK Ibu hanya boleh angka.',

        'no_kk.required' => 'No KK wajib diisi.',
        'no_kk.digits' => 'No KK harus tepat 16 angka.',
        'no_kk.regex' => 'No KK hanya boleh angka.',

        'jenis_kelamin.required' => 'Jenis kelamin wajib diisi.',
        'jenis_kelamin.in' => 'Jenis kelamin harus L (Laki-laki) atau P (Perempuan).',

        'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
        'tanggal_lahir.date_format' => 'Format tanggal lahir tidak valid.',

        'nama.required' => 'Nama wajib diisi.',
        'nama.string' => 'Nama hanya boleh berupa teks.',
        'nama.max' => 'Nama tidak boleh lebih dari 255 karakter.',

        'tempat_lahir.required' => 'Tempat lahir wajib diisi.',
        'tempat_lahir.string' => 'Tempat lahir hanya boleh berupa teks.',
        'tempat_lahir.max' => 'Tempat lahir tidak boleh lebih dari 255 karakter.',

        'golongan_darah.max' => 'Golongan darah tidak boleh lebih dari 3 karakter.',
        'agama.required' => 'Agama harus di isi !',
        'pendidikan.max' => 'Pendidikan tidak boleh lebih dari 100 karakter.',
        'pekerjaan.max' => 'Pekerjaan tidak boleh lebih dari 100 karakter.',
        'status_kawin.max' => 'Status perkawinan tidak boleh lebih dari 50 karakter.',
        'status_hubungan_dalam_keluarga.required' => 'Status hubungan dalam keluarga harus di isi.',
        'status_hubungan_dalam_keluarga.max' => 'Status hubungan dalam keluarga tidak boleh lebih dari 100 karakter.',
        'kewarga_negaraan.max' => 'Kewarganegaraan tidak boleh lebih dari 100 karakter.',
        'no_pasport.max' => 'No Pasport tidak boleh lebih dari 50 karakter.',
        'no_kitas_kitap.max' => 'No KITAS/KITAP tidak boleh lebih dari 50 karakter.',
        'alamat.max' => 'Alamat tidak boleh lebih dari 255 karakter.',
        'dusun.max' => 'Dusun tidak boleh lebih dari 100 karakter.',
        'rt_rw.max' => 'RT/RW tidak boleh lebih dari 10 karakter.',
    ]);
    $tanggal_lahir = Carbon::createFromFormat('d-m-Y', $request->tanggal_lahir)->format('Y-m-d');
    // Simpan ke database
    DataPenduduk::create([
        'no_nik' => $request->no_nik,
        'no_kk' => $request->no_kk,
        'nama' => $request->nama,
        'jenis_kelamin' => $request->jenis_kelamin,
        'tempat_lahir' => $request->tempat_lahir,
        'tanggal_lahir' => $tanggal_lahir,
        'golongan_darah' => $request->golongan_darah,
        'agama' => $request->agama,
        'pendidikan' => $request->pendidikan,
        'pekerjaan' => $request->pekerjaan,
        'status_kawin' => $request->status_kawin,
        'status_hubungan_dalam_keluarga' => $request->status_hubungan_dalam_keluarga,
        'kewarga_negaraan' => $request->kewarga_negaraan,
        'no_pasport' => $request->no_pasport,
        'no_kitas_kitap' => $request->no_kitas_kitap,
        'nik_ayah' => $request->nik_ayah,
        'nama_ayah' => $request->nama_ayah,
        'nik_ibu' => $request->nik_ibu,
        'nama_ibu' => $request->nama_ibu,
        'alamat' => $request->alamat,
        'dusun' => $request->dusun,
        'rt_rw' => $request->rt_rw,
    ]);

    return response()->json([
        'status' => 'success',
        'message' => 'Data berhasil disimpan!'
    ]);
}

    // Fungsi isValidNIK
    private function isValidNIK($nik)
    {
        if (strlen($nik) != 16) {
            return false;
        }

        $tanggal = substr($nik, 6, 6);

        $day = intval(substr($tanggal, 0, 2));
        $month = intval(substr($tanggal, 2, 2));
        $year = intval(substr($tanggal, 4, 2));

        if ($day > 40) {
            $day -= 40;
        }

        return checkdate($month, $day, 2000 + $year) || checkdate($month, $day, 1900 + $year);
    }
    public function getDataPenduduk(Request $request){
        $penduduks = DataPenduduk::select(['id', 'no_nik', 'nama', 'alamat','jenis_kelamin','created_at'])->get();

        try {
            return DataTables::of($penduduks)
                ->addIndexColumn()

                ->addColumn('created_at', function ($penduduk) {
                    Carbon::setLocale('id');
                    return Carbon::parse($penduduk->created_at)->translatedFormat('l, d F Y');
                })
                ->addColumn('action', function ($penduduk) {
                    return '<button class="btn btn-sm btn-warning edit-inline" data-id="'.$penduduk->id.'">✏</button>
                            <button class="btn btn-sm btn-danger delete-module" data-id="'.$penduduk->id.'">🗑 </button>';
                })
                ->rawColumns(['action'])
                ->make(true);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }




}
