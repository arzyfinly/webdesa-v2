<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Imports\PendudukImport;
use App\models\DataPenduduk;
use Maatwebsite\Excel\Facades\Excel;

class ImportController extends Controller
{
    public function import(Request $request)
    {
        // Validasi file input
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls|max:2048',
        ]);

        // Mendapatkan file yang diunggah
        $file = $request->file('file');
        try {
            Excel::import(new PendudukImport, $request->file('file'));
            return response()->json(['status' => 'success', 'message' => 'Data berhasil diimpor!']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Gagal mengimpor data: ' . $e->getMessage()]);
        }
    }
}
