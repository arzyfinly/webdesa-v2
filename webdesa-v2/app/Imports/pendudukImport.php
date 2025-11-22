<?php

namespace App\Imports;

use App\Models\DataPenduduk;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Carbon\Carbon;
class PendudukImport implements ToModel, WithHeadingRow
{

    public function model(array $row)
    {
        // Jika tanggal lahir dalam format "dd-mm-yyyy" atau format lainnya yang tidak dikenali
        $tanggalLahir = null;
        if (isset($row['tanggal_lahir']) && !empty($row['tanggal_lahir'])) {
            // Coba mengonversi tanggal dalam format "dd-mm-yyyy" ke format yang sesuai
            $tanggalLahir = Carbon::createFromFormat('d-m-Y', $row['tanggal_lahir'])->format('Y-m-d');
        }

        $noNik = isset($row['no_nik']) ? $row['no_nik'] : null;
        $noKk = isset($row['no_kk']) ? $row['no_kk'] : null;

        $noNikIbu = isset($row['nik_ibu']) ? $row['nik_ibu'] : null;
        $noNikAyah = isset($row['nik_ayah']) ? $row['nik_ayah'] : null;


            return new DataPenduduk([
               'no_nik' => $noNik,
                'no_kk' => $noKk,
                'nama' => $row['nama'],
                'jenis_kelamin' => $row['jenis_kelamin'],
                'tempat_lahir' => $row['tempat_lahir'],
                'tanggal_lahir' => $tanggalLahir,
                'golongan_darah' => $row['golongan_darah'],
                'agama' => $row['agama'],
                'pendidikan' => $row['pendidikan'],
                'pekerjaan' => $row['pekerjaan'],
                'status_kawin' => $row['status_kawin'],
                'status_hubungan_dalam_keluarga' => $row['status_hubungan_dalam_keluarga'],
                'kewarga_negaraan' => $row['kewarga_negaraan'],
                'no_pasport' => isset($row['no_pasport']) ? $row['no_pasport'] : null,
                'no_kitas_kitap' => isset($row['no_kitas_kitap']) ? $row['no_kitas_kitap'] : null,
                'nik_ayah' =>  $noNikAyah,
                'nama_ayah' => $row['nama_ayah'],
                'nik_ibu' => $noNikIbu,
                'nama_ibu' => $row['nama_ibu'],
                'alamat' => $row['alamat'],
                'dusun' => $row['dusun'],
                'rt_rw' => $row['rt_rw'],
            ]);
    }

}
