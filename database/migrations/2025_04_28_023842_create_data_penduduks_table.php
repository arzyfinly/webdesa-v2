<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('penduduks', function (Blueprint $table) {
            $table->id(); // Menambahkan kolom id untuk primary key
            $table->string('no_nik', 16); // NIK dengan panjang tetap 16 karakter
            $table->string('no_kk', 16); // Nomor Kartu Keluarga
            $table->string('nama'); // Nama lengkap
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']); // Pilihan jenis kelamin
            $table->string('tempat_lahir'); // Tempat Lahir
            $table->date('tanggal_lahir'); // Menggunakan tipe date untuk tanggal lahir
            $table->enum('golongan_darah', ['A', 'B', 'AB', 'O', 'Tidak Tahu']); // Golongan darah
            $table->string('agama'); // Agama
            $table->string('pendidikan'); // Pendidikan terakhir
            $table->string('pekerjaan'); // Pekerjaan
            $table->enum('status_kawin', ['Belum Kawin', 'Kawin', 'Cerai']); // Status perkawinan
            $table->string('status_hubungan_dalam_keluarga'); // Hubungan dalam keluarga
            $table->enum('kewarga_negaraan', ['WNI', 'WNA']); // Kewarganegaraan
            $table->string('no_pasport')->nullable(); // Nomor paspor, opsional
            $table->string('no_kitas_kitap')->nullable(); // Nomor KITAS/KITAP, opsional
            $table->string('nik_ibu', 16); // NIK ibu
            $table->string('nama_ibu'); // Nama ibu
            $table->string('nik_ayah', 16); // NIK ayah
            $table->string('nama_ayah'); // Nama ayah
            $table->text('alamat'); // Alamat lengkap, bisa panjang
            $table->string('dusun'); // Nama dusun
            $table->string('rt_rw'); // RT/RW
            $table->timestamps(); // Menambahkan kolom created_at dan updated_at
        });

    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('data_penduduks');
    }
};
