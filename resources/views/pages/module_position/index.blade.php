@extends('layouts.app')
@section('content')
    <div class="content-inner pb-0 container-fluid" id="page_layout">
        <div class="row">
            <div class="col-sm-12" id="form-data" style="display: none;">
                <div class="card">
                    <div class="card-body">
                        <form id="modulePositionForm">
                            @csrf

                            <div class="form-group row">
                                <label for="module_id" class="col-sm-2 col-form-label">Pilih Modul</label>
                                <div class="col-sm-10">
                                    <select name="module_id" id="module_id" class="form-control">
                                        <option value="">-- Pilih Modul --</option>
                                        @foreach ($modules as $module)
                                            <option value="{{ $module->id }}">{{ $module->title }}</option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback">Modul wajib dipilih.</div>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="menu_landing_page_id" class="col-sm-2 col-form-label">Menu Landing Page</label>
                                <div class="col-sm-10">
                                    <select name="menu_landing_page_id" id="menu_landing_page_id" class="form-control">
                                        <option value="">-- Pilih Menu --</option>
                                    </select>
                                    <div class="invalid-feedback">Menu wajib dipilih.</div>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="position" class="col-sm-2 col-form-label">Posisi</label>
                                <div class="col-sm-10">
                                    <input type="text" class="form-control" id="position" name="position"
                                        placeholder="Contoh: leftnews">
                                    <div class="invalid-feedback">Posisi wajib diisi.</div>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="order" class="col-sm-2 col-form-label">Urutan</label>
                                <div class="col-sm-10">
                                    <input type="number" class="form-control" id="order" name="order" value="0">
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="active" class="col-sm-2 col-form-label">Aktif</label>
                                <div class="col-sm-10">
                                    <select name="active" id="active" class="form-control">
                                        <option value="1" selected>Ya</option>
                                        <option value="0">Tidak</option>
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
                            <h4 class="card-title">Module Position</h4>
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
                                        <th>Menu</th>
                                        <th>Modul</th>
                                        <th>Posisi</th>
                                        <th>order</th>
                                        <th>active</th>
                                        <th>Dibuat Pada</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="addnew">

                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th>No</th>
                                        <th>Menu</th>
                                        <th>Modul</th>
                                        <th>Posisi</th>
                                        <th>order</th>
                                        <th>active</th>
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
        // Fetch menus on page load


        let menuOptions = [];
        $(document).ready(function() {
            $.ajax({
                url: '/menus', // Your route to fetch menus
                method: 'GET',
                success: function(response) {
                    menuOptions = response;
                    $('#menu_landing_page_id').empty();
                    $('#menu_landing_page_id').append('<option value="">-- Pilih Menu --</option>');

                    $.each(response, function(index, menu) {
                        if (menu.children && menu.children.length > 0) {
                            $('#menu_landing_page_id').append('<option value="' + menu.id +
                                '" disabled>' + menu.name + '</option>');
                        } else {
                            $('#menu_landing_page_id').append('<option value="' + menu.id +
                                '">' + menu.name + '</option>');
                        }

                        if (menu.children && menu.children.length > 0) {
                            $.each(menu.children, function(childIndex, child) {

                                $('#menu_landing_page_id').append('<option value="' +
                                    child.id + '">-- ' + child.name + '</option>');
                            });
                        }
                    });
                },
                error: function(xhr, status, error) {
                    console.error("Error fetching menus: " + error);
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

            $('#modulePositionForm').on('submit', function(e) {
                e.preventDefault();

                let formData = $(this).serialize();

                $.ajax({
                    url: '{{ route('module_positions.store') }}', // sesuaikan route
                    method: 'POST',
                    data: formData,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                    },
                    success: function(response) {
                        Swal.fire('Sukses!', response.message, 'success');
                        $('#modulePositionForm')[0].reset();
                        $('.is-invalid').removeClass('is-invalid');
                        $('#datatable').DataTable().ajax.reload(null, false);
                    },
                    error: function(xhr) {
                        $('.is-invalid').removeClass('is-invalid');
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            $.each(errors, function(field, messages) {
                                let input = $(`[name="${field}"]`);
                                input.addClass('is-invalid');
                                input.next('.invalid-feedback').text(messages[0]);
                            });
                        } else {
                            Swal.fire('Gagal!', 'Terjadi kesalahan server.', 'error');
                        }
                    }
                });
            });


            // 1️⃣ Saat tombol EDIT diklik
            $(document).on("click", ".edit-position", function() {
                let positionId = $(this).data("id");



                $(".text-menu[data-id='" + positionId + "']").addClass("d-none");
                $(".input-menu[data-id='" + positionId + "']").removeClass("d-none").focus();

                $(".text-position[data-id='" + positionId + "']").addClass("d-none");
                $(".input-position[data-id='" + positionId + "']").removeClass("d-none").focus();
                // 1️⃣ Nama
                $(".text-order[data-id='" + positionId + "']").addClass("d-none");
                $(".input-order[data-id='" + positionId + "']").removeClass("d-none").focus();

                $(".text-active[data-id='" + positionId + "']").addClass("d-none");
                $(".input-active[data-id='" + positionId + "']").removeClass("d-none").focus();


                // Tampilkan tombol Save & Cancel, sembunyikan tombol Edit & Hapus
                $(this).addClass("d-none");
                $(".save-position[data-id='" + positionId + "'], .cancel-position[data-id='" + positionId +
                        "']")
                    .removeClass("d-none");
                $(".delete-position[data-id='" + positionId + "']").addClass("d-none");
            });


            // 2️⃣ Saat tombol SAVE diklik
            $(document).on("click", ".save-position", function() {
                let positionId = $(this).data("id");
                let newOrder = $(".input-order[data-id='" + positionId + "']").val();
                let newPosition = $(".input-position[data-id='" + positionId + "']").val();
                let newActive = $(".input-active[data-id='" + positionId + "']").val();
                let newMenu = $(".input-menu[data-id='" + positionId + "']").val();
                let newMenuVal = $(".input-menu[data-id='" + positionId + "']").val();

                const $menuSelect = $(".input-menu[data-id='" + positionId + "']");
                const newMenuId = $menuSelect.val(); // ID
                const newMenuText = $menuSelect.find("option:selected").text(); // Nama menu (text)
                const cleanMenuText = newMenuText.trim().replace(/^--+\s*/, '');

                // Update span dengan teks baru

                $.ajax({
                    url: "/module_positions/update/" + positionId,
                    type: "POST",
                    data: {

                        order: newOrder,
                        position: newPosition,
                        active: newActive,
                        menu: newMenu,
                        _token: $('meta[name="csrf-token"]').attr('content')
                    },
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr(
                            'content') // Ensure the CSRF token is sent in the header
                    },
                    success: function(response) {
                        Swal.fire("Berhasil!", "Data berhasil diperbarui", "success");

                        // Perbarui tampilan tabel
                        $(".text-menu[data-id='" + positionId + "']").text(cleanMenuText).removeClass(
                            "d-none");
                        $(".input-menu[data-id='" + positionId + "']").addClass("d-none");

                        $(".text-order[data-id='" + positionId + "']").text(newOrder)
                            .removeClass(
                                "d-none");
                        $(".input-order[data-id='" + positionId + "']").addClass("d-none");

                        $(".text-position[data-id='" + positionId + "']").text(newPosition)
                            .removeClass(
                                "d-none");
                        $(".input-position[data-id='" + positionId + "']").addClass("d-none");

                        newActive = newActive == 1 ? 'Aktif' : 'Nonaktif';

                        $(".text-active[data-id='" + positionId + "']").text(newActive)
                            .removeClass(
                                "d-none");
                        $(".input-active[data-id='" + positionId + "']").addClass("d-none");

                        $(".save-position[data-id='" + positionId +
                            "'], .cancel-position[data-id='" +
                            positionId + "']").addClass("d-none");
                        $(".edit-position[data-id='" + positionId +
                            "'], .delete-position[data-id='" +
                            positionId + "']").removeClass("d-none");
                    }
                });
            });

            // 3️⃣ Saat tombol BATAL diklik
            $(document).on("click", ".cancel-position", function() {
                let positionId = $(this).data("id");
                const $menuSelect = $(`.input-menu[data-id='${positionId}']`);
                const originalMenu = $menuSelect.data('original');
                $menuSelect.val(originalMenu);

                $(`.text-menu[data-id='${positionId}']`).removeClass('d-none');
                $menuSelect.addClass('d-none');
                $(".text-menu[data-id='" + positionId + "'], .text-menu[data-id='" + positionId + "']")
                    .removeClass(
                        "d-none");
                $(".input-menu[data-id='" + positionId + "'], .input-menu[data-id='" + positionId + "']")
                    .addClass(
                        "d-none");

                $(".text-order[data-id='" + positionId + "'], .text-order[data-id='" + positionId + "']")
                    .removeClass(
                        "d-none");
                $(".input-order[data-id='" + positionId + "'], .input-order[data-id='" + positionId + "']")
                    .addClass(
                        "d-none");

                $(".text-position[data-id='" + positionId + "'], .text-position[data-id='" + positionId +
                        "']")
                    .removeClass(
                        "d-none");
                $(".input-position[data-id='" + positionId + "'], .input-position[data-id='" + positionId +
                    "']").addClass(
                    "d-none");

                $(".save-position[data-id='" + positionId + "'], .cancel-position[data-id='" + positionId +
                    "']").addClass(
                    "d-none");
                $(".edit-position[data-id='" + positionId + "'], .delete-position[data-id='" + positionId +
                        "']")
                    .removeClass("d-none");

                $(".text-active[data-id='" + positionId + "'], .text-active[data-id='" + positionId + "']")
                    .removeClass(
                        "d-none");
                $(".input-active[data-id='" + positionId + "'], .input-active[data-id='" + positionId +
                    "']").addClass(
                    "d-none");

                $(".save-position[data-id='" + positionId + "'], .cancel-position[data-id='" + positionId +
                    "']").addClass(
                    "d-none");
                $(".edit-position[data-id='" + positionId + "'], .delete-position[data-id='" + positionId +
                        "']")
                    .removeClass("d-none");
            });

            $(document).on("click", ".delete-position", function() {
                let positionId = $(this).data("id");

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
                            url: "/module_positions/delete/" + positionId,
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

            function renderMenuOptions(menus, selectedId = null, prefix = '') {
                let options = '';
                menus.forEach(menu => {
                    const selected = menu.id == selectedId ? 'selected' : '';
                    options += `<option value="${menu.id}" ${selected}>${prefix}${menu.name}</option>`;
                    if (menu.children && menu.children.length > 0) {
                        options += renderMenuOptions(menu.children, selectedId, prefix + '-- ');
                    }
                });
                return options;
            }

            var table = $('#datatable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('module_position.data') }}", // pastikan route ini sesuai
                    type: "GET"
                },
                columns: [{
                        data: null,
                        name: null,
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row, meta) {
                            return meta.row + 1;
                        }
                    },
                    {
                        data: 'menu_landing_page_id',
                        name: 'menu',
                        render: function(data, type, row) {
                            const selectedId = data;
                            const name = row.menu_landing_page?.name ?? '-';
                            const options = renderMenuOptions(menuOptions, selectedId);
                            return `
                                <span class="text-menu" data-id="${row.id}">${name}</span>
                                <select
                                    class="form-control form-control-sm input-menu d-none"
                                    data-id="${row.id}"
                                    data-original="${selectedId}"
                                    style="width: 200px;">
                                    ${options}
                                </select>
                            `;
                        }
                    },


                    {
                        data: 'module',
                        name: 'module'
                    },
                    {
                        data: 'position',
                        name: 'position',
                        render: function(data, type, row) {
                            return `
                                <span class="text-position"  data-id="${row.id}">${data}</span>
                                <input type="text" class="form-control form-control-sm input-position d-none" name="positionEdit" value="${data}" data-id="${row.id}" style="width: 60px;" />
                            `;
                        }
                    },
                    {
                        data: 'order',
                        name: 'order',
                        render: function(data, type, row) {
                            return `
                                <span class="text-order"  data-id="${row.id}">${data}</span>
                                <input type="number" class="form-control form-control-sm input-order d-none" name="orderEdit" value="${data}" data-id="${row.id}" style="width: 60px;" />
                            `;
                        }
                    },
                    {
                        data: 'active',
                        name: 'active',
                        render: function(data, type, row) {
                            const text = data == 1 ? 'Aktif' : 'Nonaktif';
                            return `
                                    <span class="text-active"  data-id="${row.id}">${text}</span>
                                    <select class="form-control form-control-sm input-active d-none" name="activeEdit" data-id="${row.id}" style="width: 80px;">
                                        <option value="1" ${data == 1 ? 'selected' : ''}>Aktif</option>
                                        <option value="0" ${data == 0 ? 'selected' : ''}>Nonaktif</option>
                                    </select>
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
                                <button class="btn btn-sm btn-warning edit-position" data-id="${row.id}"><i class="bi bi-pencil"></i></button>
                                <button class="btn btn-sm btn-success save-position d-none" data-id="${row.id}">Save</button>
                                <button class="btn btn-sm btn-secondary cancel-position d-none" data-id="${row.id}">❌</button>
                                <button class="btn btn-sm btn-danger delete-position" data-id="${row.id}"><i class="bi bi-trash"></i></button>
                `;
                        }
                    }
                ]
            });


        });
    </script>
@endsection
