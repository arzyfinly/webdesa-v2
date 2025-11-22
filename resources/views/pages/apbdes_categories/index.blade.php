@extends('layouts.app')
@section('content')
    <div class="content-inner pb-0 container-fluid" id="page_layout">
        <div class="row">
            <div class="col-sm-12" id="form-data" style="display: none;">
                <div class="card">
                    <div class="card-header">
                        <h3>APBdesa Kategori</h3>
                    </div>
                    <div class="card-body">
                        <form id="kategoriForm">

                            <div class="form-group row">
                                <label for="name" class="col-sm-2 col-form-label">Nama Kategori & Type</label>
                                <div class="col-sm-5">
                                    <input type="text" class="form-control" id="name"
                                        placeholder="Masukkan Nama Kategori!" name="name">
                                    <div class="invalid-feedback">Nama Kategori wajib diisi.</div>
                                </div>
                                <div class="col-sm-3">
                                    <input type="text" id="auto-complate-text" class="form-control"
                                        placeholder="Setiap space akan di ganti '-' " name="type">

                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="order" class="col-sm-2 col-form-label">Order</label>
                                <div class="col-sm-10">
                                    <input type="order" class="form-control" id="order" name="order"
                                        placeholder="Masukkan order!">
                                    <div class="invalid-feedback">order harus di isi.</div>
                                </div>
                            </div>


                            <div class="form-group row">
                                <div class="col-sm-12 text-end">
                                    <button type="submit" id="button-submit" class="btn btn-md btn-primary">Simpan</button>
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
                            <h4 class="card-title">Daftar APBdesa Kategori</h4>
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn btn-sm btn-primary" id="tambah-data">+ Tambah APBdesa Kategori</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="datatable" class="table table-striped dataTable w-100" data-toggle="data-table">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>NamaKategori</th>
                                        <th>Type</th>
                                        <th>order</th>
                                        <th>Dibuat Pada</th>
                                        <th>Action</th>

                                    </tr>
                                </thead>
                                <tbody id="addnew">

                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th>No</th>
                                        <th>NamaKategori</th>
                                        <th>Type</th>
                                        <th>order</th>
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
                            <input type="file" class="form-control" id="import-file" name="file" accept=".xlsx, .xls"
                                required>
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
        // function generateSlug(text) {
        //     return text
        //         .toString()
        //         .toLowerCase() // huruf kecil
        //         .trim()
        //         .replace(/[^a-z0-9\s-]/g, '') // hapus karakter spesial
        //         .replace(/\s+/g, '-') // spasi jadi strip
        //         .replace(/-+/g, '-'); // hilangkan strip ganda
        // }

        // $('#name').on('input', function() {
        //     let nama = $(this).val();
        //     let slug = generateSlug(nama);
        //     $('#auto-complate-text').val(slug);
        // });


        $(document).ready(function() {

            $('#name, #auto-complate-text, #order')
                .on('input', function() {
                    $(this).removeClass('is-invalid'); // Menghapus class is-invalid
                    $(this).siblings('.invalid-feedback').remove(); // Menghapus pesan error
                });

            // Menghapus pesan error saat memilih jenis kelamin
        });

        flatpickr(".datetimepicker", {
            locale: "id", // Bahasa Indonesia
            dateFormat: "d-m-Y",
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

            $('#kategoriForm').submit(function(e) {
                e.preventDefault();

                let formData = new FormData(this);
                console.log(formData);

                // Reset error
                $('.form-control').removeClass('is-invalid');
                $('.invalid-feedback').hide();

                $.ajax({
                    type: "POST",
                    url: "{{ route('apbdes_categories.store') }}", // sesuaikan route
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
                                title: response.message
                            });
                            table.ajax.reload(null, false);
                            $('#kategoriForm')[0].reset();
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

            $(document).on('click', '.delete-category', function() {
                let category_id = $(this).data("id");

                Swal.fire({
                    title: "Hapus Data?",
                    text: "Data akan dihapus secara permanen!",
                    icon: "warning",
                    showCancelButton: true,
                    confirmButtonColor: "#d33",
                    cancelButtonColor: "#3085d6",
                    confirmButtonText: "Ya, Hapus!",
                    cancelButtonText: "Batal"
                }).then((result) => {
                    if (result.isConfirmed) {
                        $.ajax({
                            url: "/apbdes_categories/delete/" + category_id,
                            type: "DELETE",
                            data: {
                                _token: $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(response) {
                                Swal.fire("Dihapus!", "Data telah dihapus.", "success");
                                table.ajax.reload(null, false);
                            },
                            error: function() {
                                Swal.fire("Gagal!",
                                    "Terjadi kesalahan saat menghapus data", "error"
                                    );
                            }
                        });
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
                    url: "{{ route('getApbdesCategory') }}",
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
                        data: 'name',
                        name: 'name',
                        render: function(data, type, row) {
                            return `
                    <span class="text-name" data-id="${row.id}">${data}</span>
                    <input type="text" class="form-control input-name d-none" data-id="${row.id}" value="${data}">
                `;
                        }
                    },
                    {
                        data: 'type',
                        name: 'type',
                        render: function(data, type, row) {
                            return `
                    <span class="text-type" data-id="${row.id}">${data}</span>
                    <input type="text" class="form-control input-type d-none" data-id="${row.id}" value="${data}">
                `;
                        }
                    },
                    {
                        data: 'order',
                        name: 'order',
                        render: function(data, type, row) {
                            return `
                    <span class="text-order" data-id="${row.id}">${data}</span>
                    <input type="text" class="form-control input-order d-none" data-id="${row.id}" value="${data}">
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
                                <button class="btn btn-sm btn-danger delete-category" data-id="${row.id}"><i class="bi bi-trash"></i></button>
                `;
                        }
                    }
                ]
            });
        });
    </script>
@endsection
