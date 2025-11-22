<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Faker\Factory as Faker;

class PendudukSeeder extends Seeder
{
    public function run()
    {
        // Buat instance Faker
        $faker = Faker::create('id_ID'); // Set locale Indonesia

        // Insert data ke tabel penduduk
        for ($i = 0; $i < 1000; $i++) { // Misal buat 50 data
            DB::table('penduduk')->insert([
                'no_nik' => $faker->numerify('##############'), // NIK dengan 16 digit
                'no_kk' => $faker->numerify('###########'), // KK dengan 16 digit
                'nama' => $faker->name,
                'jenis_kelamin' => $faker->randomElement(['Laki-laki', 'Perempuan']),
                'tempat_lahir' => $faker->city,
                'tanggal_lahir' => $faker->date('Y-m-d'),
                'golongan_darah' => $faker->randomElement(['A', 'B', 'AB', 'O', 'Tidak Tahu']),
                'agama' => $faker->randomElement(['Islam', 'Kristen', 'Katholik', 'Hindu', 'Buddha', 'Konghucu']),
                'pendidikan' => $faker->randomElement(['SD', 'SMP', 'SMA', 'D1', 'D2', 'D3', 'S1', 'S2', 'S3']),
                'pekerjaan' => $faker->jobTitle,
                'status_kawin' => $faker->randomElement(['Belum Kawin', 'Kawin', 'Cerai']),
                'status_hubungan_dalam_keluarga' => $faker->word,
                'kewarga_negaraan' => $faker->randomElement(['WNI', 'WNA']),
                'no_pasport' => $faker->optional()->numerify('#########'), // Tidak semua orang punya paspor
                'no_kitas_kitap' => $faker->optional()->numerify('#########'), // Tidak semua orang punya KITAS/KITAP
                'nik_ibu' => $faker->numerify('##############'),
                'nama_ibu' => $faker->name,
                'nik_ayah' => $faker->numerify('##############'),
                'nama_ayah' => $faker->name,
                'alamat' => $faker->address,
                'dusun' => $faker->word,
                'rt_rw' => 'RT ' . $faker->randomDigit . '/RW ' . $faker->randomDigit,
            ]);
        }
    }
}
