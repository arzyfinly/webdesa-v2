@extends('layouts.app')
@section('content')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/themes/light.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/vanilla-year-picker@latest/lib/yearpicker.css">
    <div class="content-inner pb-0 container-fluid" id="page_layout">
        <div class="row">
            <div class="col-sm-12" id="form-data" style="display: none;">
                <div class="card">
                    <div class="card-body">
                        <form id="informasiPublikForm" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group row">
                                <label for="judul_id" class="col-sm-2 col-form-label">Judul</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="judul" name="judul"
                                        placeholder="Contoh: Formulir Pengaduan">
                                    <div class="invalid-feedback">Judul wajib dipilih.</div>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="menu_landing_page_id" class="col-sm-2 col-form-label">Tahun</label>
                                <div class="col-sm-10">
                                    <select id="tahun" class="form-control" name="tahun">
                                        <script>
                                            for (let y = new Date().getFullYear(); y >= 2000; y--) {
                                                document.write(`<option value="${y}">${y}</option>`);
                                            }
                                        </script>
                                    </select>

                                    <div class="invalid-feedback">Menu wajib dipilih.</div>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="kategori" class="col-sm-2 col-form-label">Kategori</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="kategori" name="kategori"
                                        placeholder="Contoh: Dokumen Penduduk">
                                    <div class="invalid-feedback">Kategori wajib diisi.</div>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="dokumen" class="col-sm-2 col-form-label">Dokumen</label>
                                <div class="col-sm-10">
                                    <input type="file" class="form-control" id="dokumen" name="dokumen">
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="is_public" class="col-sm-2 col-form-label">Data Bersifat Privasi ?</label>
                                <div class="col-sm-10">
                                    <select name="is_public" id="is_public" class="form-control">
                                        <option value="1">Ya</option>
                                        <option value="0" selected>Tidak</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group row">
                                <div class="col-sm-12 text-end">
                                    <button type="submit" id="btnSubmit" class="btn btn-primary">Simpan</button>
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
                            <h4 class="card-title">Daftar Informasi Publik</h4>
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('template.download') }}" class="btn btn-sm btn-warning">
                                📤 Ambil Template Excel
                            </a>
                            <button class="btn btn-sm btn-success" id="import-data">📤 Import Data</button>
                            <button class="btn btn-sm btn-secondary" id="filter-data"><i class="bi bi-filter-right"></i>
                                Filter</button>
                            <button class="btn btn-sm btn-primary" id="tambah-data">+ Tambah Informasi Publik</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="datatable" class="table table-striped dataTable w-100" data-toggle="data-table">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Judul</th>
                                        <th>Tahun</th>
                                        <th>Kategori</th>
                                        <th>Dokumen</th>
                                        <th>Publikasi</th>
                                        <th>Dibuat Pada</th>
                                        <th>Action</th>

                                    </tr>
                                </thead>
                                <tbody id="addnew">

                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th>No</th>
                                        <th>Judul</th>
                                        <th>Tahun</th>
                                        <th>Kategori</th>
                                        <th>Dokumen</th>
                                        <th>Publikasi</th>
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
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/plugins/monthSelect/index.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/vanilla-year-picker@latest/lib/yearpicker.js"></script>
    <script>
        flatpickr("#tahunPicker", {
            dateFormat: "Y",
            defaultDate: new Date(),
            altInput: true,
            altFormat: "Y",
            onReady: function(selectedDates, dateStr, instance) {
                // Sembunyikan elemen bulan di UI
                const monthElements = instance.calendarContainer.querySelectorAll(
                    ".flatpickr-months, .flatpickr-weekdays");
                monthElements.forEach(el => el.style.display = "none");
            },
            onOpen: function(selectedDates, dateStr, instance) {
                // Langsung buka dropdown tahun
                instance.currentYearElement.click();
            }
        });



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
            $('#informasiPublikForm').submit(function(e) {
                e.preventDefault();

                let formData = new FormData(this);

                // Reset error
                $('.form-control').removeClass('is-invalid');
                $('.invalid-feedback').hide();

                $.ajax({
                    type: "POST",
                    url: "{{ route('informasi.store') }}",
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
                            $('#informasiPublikForm')[0].reset();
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
                    url: "{{ route('getInformasi') }}",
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
                        data: 'judul',
                        name: 'judul',
                        render: function(data, type, row) {
                            return `
                    <span class="text-judul" data-id="${row.id}">${data}</span>
                    <input type="text" class="form-control input-judul d-none" data-id="${row.id}" value="${data}">
                `;
                        }
                    },
                    {
                        data: 'tahun',
                        name: 'tahun',
                        render: function(data, type, row) {
                            return `
                    <span class="text-tahun" data-id="${row.id}">${data}</span>
                    <input type="text" class="form-control input-tahun d-none" data-id="${row.id}" value="${data}">
                `;
                        }
                    },
                    {
                        data: 'kategori',
                        name: 'kategori',
                        render: function(data, type, row) {
                            return `
                    <span class="text-kategori" data-id="${row.id}">${data}</span>
                    <input type="text" class="form-control input-kategori d-none" data-id="${row.id}" value="${data}">
                `;
                        }
                    },
                    {
                        data: 'dokumen',
                        name: 'dokumen'
                    },
                     {
                        data: 'is_public',
                        name: 'is_public',
                        render: function(data, type, row) {
                            return `
                    <span class="text-is_public" data-id="${row.id}">${data}</span>
                    <input type="text" class="form-control input-is_public d-none" data-id="${row.id}" value="${data}">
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
