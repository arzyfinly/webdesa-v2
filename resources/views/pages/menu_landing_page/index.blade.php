@extends('layouts.app')
@section('content')
    <div class="content-inner pb-0 container-fluid" id="page_layout">
        <div class="row">
            <div class="col-sm-12" id="form-data" style="display: none;">
                <div class="card">
                    <div class="card-body">
                        <form id="menuForm">
                            <div class="form-group row">
                                <label for="nama" class="col-sm-2 col-form-label">Nama Menu & Slug</label>
                                <div class="col-sm-4">
                                    <input type="text" class="form-control" name="nama" id="nama"
                                        placeholder="Masukkan Nama Menu!">
                                    <div class="invalid-feedback">Nama wajib diisi.</div>
                                </div>
                                <div class="col-sm-5">
                                    <input type="text" id="auto-complate-text" class="form-control" readonly
                                        name="slug" placeholder="slug">
                                    <div class="invalid-feedback">Nama wajib diisi.</div>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="parent" class="col-sm-2 col-form-label">is Parent ?</label>
                                <div class="col-sm-3">
                                    <select name="is_parent" class="form-control" id="isParent">
                                        <option value="0">Ya</option>
                                        <option value="1">Tidak</option>
                                    </select>
                                </div>
                                <label for="role" class="col-sm-2 col-form-label">Status</label>
                                <div class="col-sm-4">
                                    <select name="status" class="form-control" id="status">
                                        <option value="1">Aktif</option>
                                        <option value="0">Tidak</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group row d-none" id="parentWrapper">
                                <label for="parent" class="col-sm-2 col-form-label">Parent</label>
                                <div class="col-sm-3">
                                    <select name="parent_id" class="form-control" id="parentSelect">
                                        <!-- will be filled by ajax -->
                                    </select>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="role" class="col-sm-2 col-form-label">Order</label>
                                <div class="col-sm-9">
                                    <input type="text" class="form-control" id="order" name="order">
                                    <div class="invalid-feedback"></div>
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
                            <h4 class="card-title">Daftar Menu</h4>
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn btn-sm btn-success" id="export-data">📤 Export Data</button>
                            <button class="btn btn-sm btn-secondary" id="filter-data"><i class="bi bi-filter-right"></i>
                                Filter</button>
                            <button class="btn btn-sm btn-primary" id="tambah-data">+ Tambah Module</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="datatable" class="table table-striped dataTable w-100" data-toggle="data-table">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>Slug</th>
                                        <th>Parent</th>
                                        <th>Urutan</th>
                                        <th>Status</th>
                                        <th>Dibuat Pada</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="addnew">

                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama</th>
                                        <th>Slug</th>
                                        <th>Parent</th>
                                        <th>Urutan</th>
                                        <th>Status</th>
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
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(document).ready(function() {
            $.ajax({
                url: "/users/roles",
                type: "GET",
                dataType: "json",
                success: function(response) {
                    let roleSelect = $("#user_role");
                    roleSelect.empty().append('<option value="">-- Pilih Role --</option>');

                    $.each(response, function(index, role) {
                        roleSelect.append(`<option value="${role.id}">${role.name}</option>`);
                    });
                },
                error: function(xhr, status, error) {
                    console.error("Error fetching roles:", error);
                }
            });
        });

        $(document).ready(function() {

            $(".form-control").on("input", function() {
                $(this).removeClass("is-invalid");
                $(this).siblings(".invalid-feedback").text("");
            });

            // Hapus is-invalid saat memilih di select
            $(".form-select").on("change", function() {
                $(this).removeClass("is-invalid");
                $(this).siblings(".invalid-feedback").text("");
            });

        });


        $(document).on("blur", ".edit-name", function() {
            let userId = $(this).data("id");
            let newName = $(this).val();

            $.ajax({
                url: "/users/update/" + userId,
                type: "POST", // Ubah ke POST karena Laravel butuh spoofing
                data: {
                    _method: "PUT", // Spoofing untuk PUT method
                    name: newName,
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    Swal.fire("Berhasil!", "Data berhasil diperbarui", "success");
                    $('#datatable').DataTable().ajax.reload(null, false);
                },
                error: function(xhr) {
                    console.log(xhr.responseText);
                    Swal.fire("Gagal!", "Terjadi kesalahan saat memperbarui data", "error");
                }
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

        });


        $(document).ready(function() {

            $('#isParent').on('change', function() {
                var isParent = $(this).val();
                if (isParent == '1') {
                    $('#parentWrapper').removeClass('d-none');

                    $.ajax({
                        url: '/parent-menus',
                        method: 'GET',
                        success: function(data) {
                            let options = '<option value="">-- Pilih Parent --</option>';
                            $.each(data, function(index, menu) {
                                options +=
                                    `<option value="${menu.id}">${menu.name}</option>`;
                            });
                            $('#parentSelect').html(options); // ini sekarang jelas
                        },
                        error: function(err) {
                            console.error('Gagal mengambil data parent', err);
                        }
                    });

                } else {
                    $('#parentWrapper').addClass('d-none');
                    $('#parentSelect').html('');
                }
            });


            function generateSlug(text) {
                return text
                    .toString()
                    .toLowerCase() // huruf kecil
                    .trim()
                    .replace(/[^a-z0-9\s-]/g, '') // hapus karakter spesial
                    .replace(/\s+/g, '-') // spasi jadi strip
                    .replace(/-+/g, '-'); // hilangkan strip ganda
            }

            $('#nama').on('input', function() {
                let nama = $(this).val();
                let slug = generateSlug(nama);
                $('#auto-complate-text').val(slug);
            });


            $("#menuForm").submit(function(e) {
                e.preventDefault();

                let formData = new FormData(this);
                console.log(formData);

                $.ajax({
                    url: "{{ route('menu_landing_page.store') }}",
                    type: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
                    },
                    success: function(result) {
                        if (result.success) {
                            $("#menuForm")[0].reset();
                            $('#parentWrapper').addClass('d-none');
                            $(".form-control, .form-select").removeClass("is-invalid");
                            $(".invalid-feedback").text("");
                            table.ajax.reload(null, false);
                            Toast.fire({
                                icon: "success",
                                title: "Signed in successfully"
                            });
                        }
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;

                            $(".form-control, .form-select").removeClass("is-invalid");
                            $(".invalid-feedback").text("");
                            $.each(errors, function(key, value) {
                                let input = $("#" + key);
                                input.addClass("is-invalid");
                                input.siblings(".invalid-feedback").text(value[0]);
                            });
                        } else {
                            alert("Terjadi kesalahan server!");
                        }
                    },
                });
            });



            // 1️⃣ Saat tombol EDIT diklik
            $(document).on("click", ".edit-user", function() {
                let userId = $(this).data("id");
                console.log(userId);



                // 1️⃣ Nama
                $(".text-name[data-id='" + userId + "']").addClass("d-none");
                $(".input-name[data-id='" + userId + "']").removeClass("d-none").focus();

                $(".text-email[data-id='" + userId + "']").addClass("d-none");
                $(".input-email[data-id='" + userId + "']").removeClass("d-none").focus();


                // Tampilkan tombol Save & Cancel, sembunyikan tombol Edit & Hapus
                $(this).addClass("d-none");
                $(".save-user[data-id='" + userId + "'], .cancel-user[data-id='" + userId + "']")
                    .removeClass("d-none");
                $(".delete-user[data-id='" + userId + "']").addClass("d-none");
            });


            // 2️⃣ Saat tombol SAVE diklik
            $(document).on("click", ".save-user", function() {
                let userId = $(this).data("id");
                let newName = $(".input-name[data-id='" + userId + "']").val();
                let newEmail = $(".input-email[data-id='" + userId + "']").val();

                $.ajax({
                    url: "/users/update/" + userId,
                    type: "POST",
                    data: {

                        name: newName,
                        email: newEmail,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content') // Ensure the CSRF token is sent in the header
                    },
                    success: function(response) {
                        Swal.fire("Berhasil!", "Data berhasil diperbarui", "success");

                        // Perbarui tampilan tabel
                        $(".text-name[data-id='" + userId + "']").text(newName).removeClass(
                            "d-none");
                        $(".input-name[data-id='" + userId + "']").addClass("d-none");

                        $(".text-email[data-id='" + userId + "']").text(newEmail).removeClass(
                            "d-none");
                        $(".input-email[data-id='" + userId + "']").addClass("d-none");

                        $(".save-user[data-id='" + userId + "'], .cancel-user[data-id='" +
                            userId + "']").addClass("d-none");
                        $(".edit-user[data-id='" + userId + "'], .delete-user[data-id='" +
                            userId + "']").removeClass("d-none");
                    }
                });
            });

            // 3️⃣ Saat tombol BATAL diklik
            $(document).on("click", ".cancel-user", function() {
                let menuId = $(this).data("id");

                $(".text-name[data-id='" + menuId + "'], .text-email[data-id='" + menuId + "']")
                    .removeClass(
                        "d-none");
                $(".input-name[data-id='" + menuId + "'], .input-email[data-id='" + menuId + "']").addClass(
                    "d-none");

                $(".save-user[data-id='" + menuId + "'], .cancel-user[data-id='" + menuId + "']").addClass(
                    "d-none");
                $(".edit-user[data-id='" + menuId + "'], .delete-user[data-id='" + menuId + "']")
                    .removeClass("d-none");
            });

            $(document).on("click", ".delete-module", function() {
                let menuId = $(this).data("id");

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
                            url: "/menu_landing_page/delete/" + menuId,
                            type: "DELETE",
                            data: {
                                _token: $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(response) {
                                if (response.status) {
                                    Swal.fire("Dihapus!", "Data telah dihapus.",
                                        "success");
                                    $('#datatable').DataTable().ajax.reload();
                                } else {
                                    Swal.fire({
                                        title: response.message,
                                        icon: "info",
                                    });
                                }
                            },

                            error: function() {
                                Swal.fire("Gagal!",
                                    "Terjadi kesalahan saat menghapus data",
                                    "error");
                            }
                        });
                    }
                });
            });

            if ($.fn.DataTable.isDataTable('#datatable')) {
                $('#datatable').DataTable().destroy();
            }

            var table = $('#datatable').DataTable({
                serverSide: false,
                processing: true,
                ajax: {
                    url: "{{ route('menu_landing_page.data') }}",
                    type: 'GET',
                    dataType: 'json'
                },
                columns: [{
                        data: null,
                        render: (data, type, row, meta) => meta.row + 1
                    },
                    {
                        data: 'name'
                    },
                    {
                        data: 'slug'
                    },
                    {
                        data: 'parent_name'
                    },
                    {
                        data: 'order'
                    },
                    {
                        data: 'active_status'
                    },
                    {
                        data: 'created_at'
                    },
                    {
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: (data, type, row) => `
                <button class="btn btn-sm btn-warning edit-inline" data-id="${row.id}">✏</button>
                <button class="btn btn-sm btn-danger delete-module" data-id="${row.id}">🗑</button>
            `
                    }
                ],
                order: []

            });



        });
    </script>
@endsection
