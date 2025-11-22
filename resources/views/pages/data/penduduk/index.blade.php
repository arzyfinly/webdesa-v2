@extends('layouts.app')
@section('content')
    <div class="content-inner pb-0 container-fluid" id="page_layout">
        <div class="row">
            <div class="col-sm-12" id="form-data" style="display: none;">
                <div class="card">
                    <div class="card-header">
                        <h3>Data Penduduk</h3>
                    </div>
                    <div class="card-body">
                        <form id="pendudukForm">
                            <div class="row">
                                <!-- Kolom 1 -->
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="no_nik">No. NIK <span style="color:red;">*</span></label>
                                        <input type="text" class="form-control" id="no_nik" name="no_nik"
                                            placeholder="Masukkan No. NIK" minlength="16" maxlength="16">
                                        <div class="invalid-feedback">No. NIK harus 16 digit angka.</div>
                                    </div>
                                </div>

                                <!-- Kolom 2 -->
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="no_kk">No. KK <span style="color:red;">*</span></label>
                                        <input type="text" class="form-control" id="no_kk" name="no_kk"
                                            placeholder="Masukkan No. KK" minlength="16" maxlength="16">
                                        <div class="invalid-feedback">No. KK harus 16 digit angka.</div>
                                    </div>
                                </div>

                                <!-- Kolom 3 -->
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="nama">Nama <span style="color:red;">*</span></label>
                                        <input type="text" class="form-control" id="nama" name="nama"
                                            placeholder="Masukkan Nama">
                                        <div class="invalid-feedback">Nama wajib diisi.</div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <!-- Kolom 1 -->
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="jenis_kelamin">Jenis Kelamin <span style="color:red;">*</span></label>
                                        <select class="form-control" id="jenis_kelamin" name="jenis_kelamin">
                                            <option selected disabled>-- Pilih Jenis Kelamin --</option>
                                            <option value="Laki-laki">Laki-laki</option>
                                            <option value="Perempuan">Perempuan</option>
                                        </select>
                                        <div class="invalid-feedback">Jenis Kelamin wajib dipilih.</div>
                                    </div>
                                </div>

                                <!-- Kolom 2 -->
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="tempat_lahir">Tempat Lahir <span style="color:red;">*</span></label>
                                        <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir"
                                            placeholder="Masukkan Tempat Lahir">
                                        <div class="invalid-feedback">Tempat Lahir wajib diisi.</div>
                                    </div>
                                </div>

                                <!-- Kolom 3 -->
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="tanggal_lahir">Tanggal Lahir <span style="color:red;">*</span></label>
                                        <input type="date" class="form-control datetimepicker" id="tanggal_lahir"
                                            name="tanggal_lahir">
                                        <div class="invalid-feedback">Tanggal Lahir wajib diisi.</div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <!-- Kolom 1 -->
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="golongan_darah">Golongan Darah </span></label>
                                        <select class="form-control" id="golongan_darah" name="golongan_darah">
                                            <option selected disabled>-- Pilih Golongan Darah --</option>
                                            <option value="A">A</option>
                                            <option value="B">B</option>
                                            <option value="AB">AB</option>
                                            <option value="O">O</option>
                                            <option value="Tidak Tahu">Tidak Tahu</option>
                                        </select>
                                        <div class="invalid-feedback">Golongan Darah wajib dipilih.</div>
                                    </div>
                                </div>

                                <!-- Kolom 2 -->
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="agama">Agama <span style="color:red;">*</span></label>
                                        <select class="form-control" id="agama" name="agama">
                                            <option selected disabled>-- Pilih Agama --</option>
                                            <option value="islam">Islam</option>
                                            <option value="kristen">Kristen</option>
                                            <option value="hindu">Hindu</option>
                                            <option value="budha">Budha</option>
                                            <option value="konghucu">Konghucu</option>
                                        </select>
                                        <div class="invalid-feedback">Agama wajib diisi.</div>
                                    </div>
                                </div>

                                <!-- Kolom 3 -->
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="pendidikan">Pendidikan</label>
                                        <input type="text" class="form-control" id="pendidikan" name="pendidikan"
                                            placeholder="Masukkan Pendidikan Terakhir">
                                        <div class="invalid-feedback">Pendidikan wajib diisi.</div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <!-- Kolom 1 -->
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="pekerjaan">Pekerjaan</label>
                                        <input type="text" class="form-control" id="pekerjaan" name="pekerjaan"
                                            placeholder="Masukkan Pekerjaan">
                                        <div class="invalid-feedback">Pekerjaan wajib diisi.</div>
                                    </div>
                                </div>

                                <!-- Kolom 2 -->
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="status_kawin">Status Kawin</label>
                                        <select class="form-control" id="status_kawin" name="status_kawin">
                                            <option value="Belum Kawin">Belum Kawin</option>
                                            <option value="Kawin">Kawin</option>
                                            <option value="Cerai">Cerai</option>
                                        </select>
                                        <div class="invalid-feedback">Status Kawin wajib dipilih.</div>
                                    </div>
                                </div>

                                <!-- Kolom 3 -->
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="status_hubungan_dalam_keluarga">Status Hubungan dalam Keluarga <span
                                                style="color:red;">*</span></label>
                                        <input type="text" class="form-control" id="status_hubungan_dalam_keluarga"
                                            name="status_hubungan_dalam_keluarga"
                                            placeholder="Masukkan Status Hubungan dalam Keluarga">
                                        <div class="invalid-feedback">Status Hubungan dalam Keluarga wajib diisi.</div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <!-- Kolom 1 -->
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="kewarga_negaraan">Kewarganegaraan</span></label>
                                        <select class="form-control" id="kewarga_negaraan" name="kewarga_negaraan">
                                            <option value="WNI">WNI</option>
                                            <option value="WNA">WNA</option>
                                        </select>
                                        <div class="invalid-feedback">Kewarganegaraan wajib dipilih.</div>
                                    </div>
                                </div>

                                <!-- Kolom 2 -->
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="no_pasport">No. Pasport</label>
                                        <input type="text" class="form-control" id="no_pasport" name="no_pasport"
                                            placeholder="Masukkan No. Pasport">
                                    </div>
                                </div>

                                <!-- Kolom 3 -->
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="no_kitas_kitap">No. KITAS/KITAP</label>
                                        <input type="text" class="form-control" id="no_kitas_kitap"
                                            name="no_kitas_kitap" placeholder="Masukkan No. KITAS/KITAP">
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <!-- Kolom 1 -->
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="nik_ibu">NIK Ibu <span style="color:red;">*</span></label>
                                        <input type="text" class="form-control" id="nik_ibu" name="nik_ibu"
                                            placeholder="Masukkan NIK Ibu" minlength="16" maxlength="16">
                                        <div class="invalid-feedback">NIK Ibu harus 16 digit angka.</div>
                                    </div>

                                </div>

                                <!-- Kolom 2 -->
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="nama_ibu">Nama Ibu <span style="color:red;">*</span></label>
                                        <input type="text" class="form-control" id="nama_ibu" name="nama_ibu"
                                            placeholder="Masukkan Nama Ibu">
                                        <div class="invalid-feedback">Nama Ibu Wajib di isi !.</div>
                                    </div>
                                </div>

                                <!-- Kolom 3 -->
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="nik_ayah">NIK Ayah <span style="color:red;">*</span></label>
                                        <input type="text" class="form-control" id="nik_ayah" name="nik_ayah"
                                            placeholder="Masukkan NIK Ayah" pattern="\d{16}" minlength="16"
                                            maxlength="16">
                                        <div class="invalid-feedback">NIK Ayah harus 16 digit angka.</div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <!-- Kolom 1 -->
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="nama_ayah">Nama Ayah <span style="color:red;">*</span></label>
                                        <input type="text" class="form-control" id="nama_ayah" name="nama_ayah"
                                            placeholder="Masukkan Nama Ayah">
                                        <div class="invalid-feedback">Nama Ayah Wajib di isi.</div>
                                    </div>
                                </div>

                                <!-- Kolom 2 -->
                                <div class="col-md-8">
                                    <div class="form-group">
                                        <label for="alamat">Alamat <span style="color:red;">*</span></label>
                                        <textarea class="form-control" id="alamat" name="alamat" placeholder="Masukkan Alamat"></textarea>
                                        <div class="invalid-feedback">Alamat Wajib di isi.</div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <!-- Kolom 1 -->
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="dusun">Dusun </label>
                                        <input type="text" class="form-control" id="dusun" name="dusun"
                                            placeholder="Masukkan Dusun">
                                        <div class="invalid-feedback">NIK wajib 16 angka.</div>
                                    </div>
                                </div>

                                <!-- Kolom 2 -->
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="rt_rw">RT/RW </label>
                                        <input type="text" class="form-control" id="rt_rw" name="rt_rw"
                                            placeholder="Masukkan RT/RW">
                                        <div class="invalid-feedback">RT/RW Wajib di isi.</div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row">
                                <div class="col-sm-12 text-end">
                                    <button type="submit" id="button-submit"
                                        class="btn btn-md btn-primary">Simpan</button>
                                </div>
                            </div>
                        </form>


                    </div>
                </div>
            </div>
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <div class="header-title">
                            <h4 class="card-title">Daftar Penduduk</h4>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('template.download') }}" class="btn btn-sm btn-warning">
                                📤 Ambil Template Excel
                            </a>
                            <button class="btn btn-sm btn-success" id="import-data">📤 Import Data</button>
                            <button class="btn btn-sm btn-secondary" id="filter-data"><i class="bi bi-filter-right"></i>
                                Filter</button>
                            <button class="btn btn-sm btn-primary" id="tambah-data">+ Tambah Penduduk</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="datatable" class="table table-striped dataTable w-100" data-toggle="data-table">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>NIK</th>
                                        <th>Nama</th>
                                        <th>Alamat</th>
                                        <th>Jenis Kelamin</th>
                                        <th>Dibuat Pada</th>
                                        <th>Action</th>

                                    </tr>
                                </thead>
                                <tbody id="addnew">

                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th>No</th>
                                        <th>NIK</th>
                                        <th>Nama</th>
                                        <th>Alamat</th>
                                        <th>Jenis Kelamin</th>
                                        <th>Dibuat Pada</th>
                                        <th>Action</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Import Data -->
    <div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="importModalLabel">Import Data Penduduk</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Form Import -->
                    <form id="import-form" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="import-file" class="form-label">Pilih File Excel (xlsx, xls)</label>
                            <input type="file" class="form-control" id="import-file" name="file"
                                accept=".xlsx, .xls" required>
                        </div>
                        {{-- <div class="mb-3">
                            <label for="import-type" class="form-label">Tipe Import</label>
                            <select class="form-select" id="import-type" name="import-type" required>
                                <option value="penduduk">Data Penduduk</option>
                                <option value="keluarga">Data Keluarga</option>
                            </select>
                        </div> --}}
                        <div class="text-center">
                            <button type="submit" class="btn btn-primary">Import</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>


    <script>
        // $(document).ready(function() {
        //     // Tampilkan modal ketika tombol import diklik
        //     $('#import-data').click(function() {
        //         $('#importModal').modal('show');
        //     });

        //     // Kirim form ketika tombol Import ditekan
        //     $('#import-form').submit(function(e) {
        //         e.preventDefault(); // Menghentikan pengiriman form biasa

        //         var formData = new FormData(this);

        //         $.ajax({
        //             url: '/penduduk/import', // Ganti dengan URL endpoint untuk import data
        //             type: 'POST',
        //             data: formData,
        //             processData: false, // Jangan olah data form biasa
        //             contentType: false, // Biarkan browser mengatur content-type
        //             success: function(response) {
        //                 if (response.status == 'success') {
        //                     alert('Data berhasil diimpor!');
        //                     $('#importModal').modal('hide');
        //                     location.reload(); // reload halaman untuk melihat data terbaru
        //                 } else {
        //                     alert('Gagal mengimpor data. Silakan coba lagi.');
        //                 }
        //             },
        //             error: function() {
        //                 alert('Terjadi kesalahan saat mengimpor data.');
        //             }
        //         });
        //     });
        // });


        $(document).ready(function() {

            $('#no_nik, #nik_ayah, #nik_ibu,#nama_ayah,#nama_ibu,#alamat,#tempat_lahir,#tanggal_lahir,#nama,#status_hubungan_dalam_keluarga')
                .on('input', function() {
                    $(this).removeClass('is-invalid'); // Menghapus class is-invalid
                    $(this).siblings('.invalid-feedback').remove(); // Menghapus pesan error
                });

            // Menghapus pesan error saat memilih jenis kelamin
            $('#jenis_kelamin,#agama').on('change', function() {
                $(this).removeClass('is-invalid'); // Menghapus class is-invalid
                $(this).siblings('.invalid-feedback').remove(); // Menghapus pesan error
            });
        });

        flatpickr(".datetimepicker", {
            locale: "id", // Bahasa Indonesia
            dateFormat: "d-m-Y",
        });

        $(document).ready(function() {
            $('#pendudukForm').submit(function(e) {
                e.preventDefault();

                let formData = new FormData(this);

                // Reset error
                $('.form-control').removeClass('is-invalid');
                $('.invalid-feedback').hide();

                $.ajax({
                    type: "POST",
                    url: "{{ route('penduduk.store') }}", // sesuaikan route
                    data: formData,
                    headers: {
                        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
                    },
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        if (response.status === 'success') {
                            Toast.fire({
                                icon: "success",
                                title: "Signed in successfully"
                            });
                            $('#pendudukForm')[0].reset();
                        }
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            $.each(errors, function(field, messages) {
                                let input = $('[name="' + field + '"]');
                                input.addClass('is-invalid');
                                input.next('.invalid-feedback').text(messages[0])
                                    .show();
                            });
                        }
                    }
                });
            });
        });



        $(document).ready(function() {

            $('#tambah-data').on('click', function(e) {
                $('#form-data').toggle();

                if ($("#form-data").is(":visible")) {
                    $('#tambah-data').text('- Tambah Anggota');

                } else {
                    $('#tambah-data').text('+ Tambah Anggota');
                    $(".form-control, .form-select").removeClass("is-invalid");
                    $(".invalid-feedback").text("");
                }
            });

            $('#import-data').click(function() {
                $('#importModal').modal('show');
            });

            // Kirim form ketika tombol Import ditekan
            $('#import-form').submit(function(e) {
                e.preventDefault(); // Menghentikan pengiriman form biasa

                var formData = new FormData(this);

                $.ajax({
                    url: '/penduduk/import', // Ganti dengan URL endpoint untuk import data
                    type: 'POST',
                    data: formData,
                    processData: false, // Jangan olah data form biasa
                    contentType: false, // Biarkan browser mengatur content-type
                    success: function(response) {
                        if (response.status == 'success') {
                            alert('Data berhasil diimpor!');
                            $('#importModal').modal('hide');
                            table.ajax.reload(null, false);
                        } else {
                            alert('Gagal mengimpor data. Silakan coba lagi.');
                        }
                    },
                    error: function() {
                        alert('Terjadi kesalahan saat mengimpor data.');
                    }
                });
            });

            if ($.fn.DataTable.isDataTable('#datatable')) {
                $('#datatable').DataTable().destroy();
            }
            var table = $('#datatable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('getDataPenduduk') }}",
                    type: "GET"
                },
                columns: [{
                        data: null,
                        name: 'no',
                        render: function(data, type, row, meta) {
                            return meta.row + 1;
                        }
                    },
                    {
                        data: 'no_nik',
                        name: 'no_nik',
                        render: function(data, type, row) {
                            return `
                    <span class="text-no_nik" data-id="${row.id}">${data}</span>
                    <input type="text" class="form-control input-no_nik d-none" data-id="${row.id}" value="${data}">
                `;
                        }
                    },
                    {
                        data: 'nama',
                        name: 'nama',
                        render: function(data, type, row) {
                            return `
                    <span class="text-nama" data-id="${row.id}">${data}</span>
                    <input type="text" class="form-control input-nama d-none" data-id="${row.id}" value="${data}">
                `;
                        }
                    },
                    {
                        data: 'alamat',
                        name: 'alamat',
                        render: function(data, type, row) {
                            return `
                    <span class="text-alamat" data-id="${row.id}">${data}</span>
                    <input type="text" class="form-control input-alamat d-none" data-id="${row.id}" value="${data}">
                `;
                        }
                    },
                    {
                        data: 'jenis_kelamin',
                        name: 'jenis_kelamin',
                        render: function(data, type, row) {
                            return `
                    <span class="text-jenis_kelamin" data-id="${row.id}">${data}</span>
                    <input type="text" class="form-control input-jenis_kelamin d-none" data-id="${row.id}" value="${data}">
                `;
                        }
                    },
                    {
                        data: 'created_at',
                        name: 'created_at'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            return `
                                <button class="btn btn-sm btn-warning edit-user" data-id="${row.id}"><i class="bi bi-pencil"></i></button>
                                <button class="btn btn-sm btn-success save-user d-none" data-id="${row.id}">Save</button>
                                <button class="btn btn-sm btn-secondary cancel-user d-none" data-id="${row.id}">❌</button>
                                <button class="btn btn-sm btn-danger delete-user" data-id="${row.id}"><i class="bi bi-trash"></i></button>
                `;
                        }
                    }
                ]
            });
        });
    </script>
@endsection
