@extends('layouts.app')
@section('content')
<div class="content-inner pb-0 container-fluid" id="page_layout">
    <div class="row">
        <div class="col-sm-12" id="form-data" style="display: none;">
            <div class="card">
                <div class="card-body">
                    <form id="userForm">
                        <div class="form-group row">
                            <label for="name" class="col-sm-2 col-form-label">Nama</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" id="name" name="name"
                                    placeholder="Masukkan Nama!">
                                <div class="invalid-feedback">Nama wajib diisi.</div>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="email" class="col-sm-2 col-form-label">Email</label>
                            <div class="col-sm-5">
                                <input type="text" class="form-control" id="email" placeholder="Masukkan Email!">
                                <div class="invalid-feedback">Email wajib diisi.</div>
                            </div>
                            <div class="col-sm-3">
                                <input type="email" id="auto-complate-email" class="form-control" placeholder="@desa.id"
                                    readonly name="email">

                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="password" class="col-sm-2 col-form-label">Password</label>
                            <div class="col-sm-10">
                                <input type="password" class="form-control" id="password" name="password"
                                    placeholder="Masukkan Password!">
                                <div class="invalid-feedback">Password minimal 6 karakter.</div>
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="role" class="col-sm-2 col-form-label">Role</label>
                            <div class="col-sm-10">
                                <select class="form-control" id="user_role" name="user_role" placeholder="Pilih Role">

                                </select>
                                <div class="invalid-feedback">Password minimal 6 karakter.</div>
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
                        <h4 class="card-title">Daftar Anggota</h4>
                    </div>
                    <div class="d-flex gap-2">
                        <button class="btn btn-sm btn-success" id="export-data">📤 Export Data</button>
                        <button class="btn btn-sm btn-secondary" id="filter-data"><i class="bi bi-filter-right"></i>
                            Filter</button>
                        <button class="btn btn-sm btn-primary" id="tambah-data">+ Tambah Anggota</button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="datatable" class="table table-striped dataTable w-100" data-toggle="data-table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Name</th>
                                    <th>email</th>
                                    <th>Dibuat Pada</th>
                                    <th>Action</th>

                                </tr>
                            </thead>
                            <tbody id="addnew">

                            </tbody>
                            <tfoot>
                                <tr>
                                    <th>No</th>
                                    <th>Name</th>
                                    <th>email</th>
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
    $("#email").on("input", function() {
        let email = $(this).val().toLowerCase(); // Auto lowercase
        email = email.replace(/[^a-z0-9_.]/g, ""); // Hanya huruf, angka, "_" dan "."
        email = email.replace(/_{2,}/g, "_"); // Mencegah lebih dari satu "_" berturut-turut
        $(this).val(email);
        $("#auto-complate-email").val(email ? email + "@desa.id" : "@desa.id");

    });
    $("#email").attr("autocomplete", "off");

    $("#email").on("paste", function(e) {
        e.preventDefault();
    });

    // Mencegah penghapusan email kedua kecuali input pertama kosong
    $("#auto-complate-email").on("keydown", function(e) {
        if ($("#email").val().length > 0) {
            e.preventDefault();
        }
    });

    $('')

    $("#userForm").submit(function(e) {
        e.preventDefault();

        let formData = new FormData(this);
        console.log(formData);

        $.ajax({
            url: "{{ route('users.store') }}",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
            success: function(result) {
                if (result.success) {
                    $("#userForm")[0].reset();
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
        let userId = $(this).data("id");

        $(".text-name[data-id='" + userId + "'], .text-email[data-id='" + userId + "']").removeClass(
            "d-none");
        $(".input-name[data-id='" + userId + "'], .input-email[data-id='" + userId + "']").addClass(
            "d-none");

        $(".save-user[data-id='" + userId + "'], .cancel-user[data-id='" + userId + "']").addClass(
            "d-none");
        $(".edit-user[data-id='" + userId + "'], .delete-user[data-id='" + userId + "']")
            .removeClass("d-none");
    });

    if ($.fn.DataTable.isDataTable('#datatable')) {
        $('#datatable').DataTable().destroy();
    }

    $(document).on("click", ".delete-user", function() {
        let userId = $(this).data("id");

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
                    url: "/users/delete/" + userId,
                    type: "DELETE",
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        Swal.fire("Dihapus!", "Data telah dihapus.", "success");
                        table.ajax.reload(null, false);
                    },
                    error: function() {
                        Swal.fire("Gagal!", "Terjadi kesalahan saat menghapus data",
                            "error");
                    }
                });
            }
        });
    });

    var table = $('#datatable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('users.get') }}",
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
                data: 'email',
                name: 'email',
                render: function(data, type, row) {
                    return `
                    <span class="text-email" data-id="${row.id}">${data}</span>
                    <input type="text" class="form-control input-email d-none" data-id="${row.id}" value="${data}">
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
