@extends('layouts.app')
@section('content')
    <style>
        .scrollable-icon {
            max-height: 500px;
            overflow-y: auto;
            padding: 10px;
            border: 1px solid #eee;
        }

        /* Gaya striped hanya untuk parent */
        .custom-striped {
            background-color: #f9f9f9 !important;
        }
    </style>
    {{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/nestable2@1.6.0/jquery.nestable.min.css"> --}}
    <div class="content-inner pb-0 container-fluid" id="page_layout">
        <div class="row">
            <div class="col-sm-12" id="form-data" style="display: none;">
                <div class="card">
                    <div class="card-body">
                        <form id="menuForm">
                            <div class="form-group row">
                                <label for="title" class="col-sm-2 col-form-label">Menu Title</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="title" name="title"
                                        placeholder="Masukkan Nama Menu">
                                    <div class="invalid-feedback">Menu wajib diisi.</div>
                                </div>
                                <div class="col-sm-2">
                                    <div class="form-check mt-2">
                                        <input class="form-check-input" type="checkbox" id="subMenuCheckbox">
                                        <label class="form-check-label" for="subMenuCheckbox">Sub Menu?</label>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row" id="parentMenuGroup" style="display:none;">
                                <label for="parent_id" class="col-sm-2 col-form-label">Parent Menu</label>
                                <div class="col-sm-8">
                                    <select class="form-control" id="parent_id" name="parent_id">
                                        <option value="">-- Pilih Parent Menu --</option>
                                        <!-- Isi dari server -->
                                    </select>
                                    <div class="invalid-feedback">Parent menu wajib dipilih jika submenu.</div>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="route" class="col-sm-2 col-form-label">Route / URL</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="route" name="route"
                                        placeholder="Masukkan Route/URL">
                                    <div class="invalid-feedback">Route atau URL wajib diisi.</div>
                                </div>
                            </div>

                            <div class="form-group row" id="iconGroup">
                                <label for="icon" class="col-sm-2 col-form-label">Icon</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="icon" name="icon"
                                        placeholder="Klik untuk pilih icon!" data-bs-toggle="modal"
                                        data-bs-target="#iconModal" readonly>
                                    <div class="invalid-feedback">Icon wajib diisi.</div>
                                </div>
                                <div class="col-sm-2">
                                    <button type="button" id="button-refresh" class="btn btn-secondary">
                                        <i class="bi bi-arrow-repeat"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="form-group row section-group">
                                <label for="section" class="col-sm-2 col-form-label">Section</label>
                                <div class="col-sm-8">
                                    <input type="text" class="form-control" id="section" name="section"
                                        placeholder="Masukkan Section Menu">
                                    <div class="invalid-feedback">Section wajib diisi.</div>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="visibility" class="col-sm-2 col-form-label">Visibility</label>
                                <div class="col-sm-8">
                                    <select class="form-control" id="visibility" name="visibility">
                                        <option value="">-- Pilih Visibility --</option>
                                        <option value="role">Role</option>
                                        <option value="permission">Permission</option>
                                    </select>
                                    <div class="invalid-feedback">Visibility wajib dipilih.</div>
                                </div>
                            </div>

                            <div class="form-group row" id="roleGroup" style="display:none;">
                                <label for="role_name" class="col-sm-2 col-form-label">Role Name</label>
                                <div class="col-sm-8">
                                    <select class="form-control select2-basic-multiple js-states" style="width: 100%;"
                                        id="role_name" name="role_name[]" multiple="multiple">
                                        <!-- Isi dari server -->
                                    </select>
                                    <div class="invalid-feedback">Role Name wajib dipilih jika visibility Role.</div>
                                </div>
                            </div>

                            <div class="form-group row" id="permissionGroup" style="display:none;">
                                <label for="permission_name" class="col-sm-2 col-form-label">Permission Name</label>
                                <div class="col-sm-8">
                                    <select class="form-control select2-basic-multiple js-states" style="width: 100%;"
                                        id="permission_name" name="permission_name[]" multiple="multiple">
                                        <!-- Isi dari server -->
                                    </select>
                                    <div class="invalid-feedback">Permission Name wajib dipilih jika visibility Permission.
                                    </div>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="order" class="col-sm-2 col-form-label">Order</label>
                                <div class="col-sm-8">
                                    <input type="number" class="form-control" id="order" name="order"
                                        placeholder="Masukkan Urutan Tampilan">
                                    <div class="invalid-feedback">Order wajib diisi.</div>
                                </div>
                            </div>

                            <div class="form-group row">
                                <div class="col-sm-12 text-end">
                                    <button type="submit" id="button-submit" class="btn btn-primary">Simpan</button>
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
                            <h4 class="card-title">Edit Tata Letak</h4>
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn btn-sm btn-success" id="edit-tata_letak"><i class="bi bi-pencil"></i> Edit
                                Tata Letak</button>
                            <button class="btn btn-sm btn-secondary" id="filter-data"><i class="bi bi-filter-right"></i>
                                Filter</button>
                            <button class="btn btn-sm btn-primary" id="tambah-data">+ Tambah Anggota</button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="menuTable" class="table dataTable w-100">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Judul Menu</th>
                                        <th>Route</th>
                                        <th>Tipe</th>
                                        <th>Parent</th>
                                        <th>Section</th> <!-- Kolom baru untuk section -->
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="addnew">
                                    <!-- Data akan dimuat melalui DataTables -->
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th>No</th>
                                        <th>Judul Menu</th>
                                        <th>Route</th>
                                        <th>Tipe</th>
                                        <th>Parent</th>
                                        <th>Section</th> <!-- Kolom baru untuk section -->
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

    <div class="modal fade" id="nestableModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">Edit Menu Group
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body" id="nestableContainer">
                    {{-- Content from AJAX --}}
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="button" class="btn btn-primary" id="saveChangesBtn" disabled>Simpan Perubahan</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal -->
    <div class="modal fade" id="iconModal" tabindex="-1" aria-labelledby="iconModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="iconModalLabel">Pilih Icon</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="icon-list scrollable-icon">
                        @include('layouts.component.icon')
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- jQuery UI (optional) -->
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>

    <!-- Nestable -->

    <!-- resources/views/menu/index.blade.php -->

    <script>
        $(document).ready(function() {
            $('#subMenuCheckbox').change(function() {
                if ($(this).is(':checked')) {
                    $('#parentMenuGroup').show();
                    $('#iconGroup').hide(); // Submenu biasanya tidak perlu icon
                    $('.section-group').addClass('d-none');

                    $.ajax({
                        type: "GET",
                        url: "{{ route('menu.getparentmenus') }}",
                        dataType: "json",
                        success: function(response) {
                            let options =
                                `<option value="">-- Pilih Parent Menu --</option>`;
                            response.forEach(menu => {
                                options +=
                                    `<option value="${menu.id}">${menu.title}</option>`;
                            });
                            $('#parent_id').html(options);
                        },
                        error: function() {
                            alert("Gagal memuat parent menu.");
                        }
                    });

                } else {
                    $('#parentMenuGroup').hide();
                    $('#iconGroup').show();
                    $('.section-group').removeClass('d-none');
                }
            });
        });

        $('#visibility').change(function() {
            if ($(this).val() === 'role') {
                $('#roleGroup').show();
                $('#permissionGroup').hide();
            } else if ($(this).val() === 'permission') {
                $('#permissionGroup').show();
                $('#roleGroup').hide();
            } else {
                $('#roleGroup, #permissionGroup').hide();
            }
        });



        $(document).ready(function() {
            $('#permission_name').select2({
                placeholder: '-- Pilih Permission --'
            });
            $('#role_name').select2({
                placeholder: '-- Pilih Role --'
            });

            $.ajax({
                url: '/get-role-menus',
                type: 'GET',
                success: function(res) {
                    const roleSelect = $('#role_name');
                    roleSelect.empty();
                    // roleSelect.append(
                    //     '<option selected disabled>-- Pilih Role --</option>');
                    res.forEach(role => {
                        roleSelect.append(
                            `<option value="${role.id}">${role.name}</option>`);
                    });
                },
                error: function(err) {
                    console.error('Gagal load role:', err);
                }
            });

            $.ajax({
                url: '/get-permission-menus',
                type: 'GET',
                success: function(res) {
                    const permissionSelect = $('#permission_name');
                    permissionSelect.empty();
                    // permissionSelect.append(
                    //     '<option selected disabled>-- Pilih permission --</option>');
                    res.forEach(permission => {
                        permissionSelect.append(
                            `<option value="${permission.id}">${permission.name}</option>`);
                    });
                },
                error: function(err) {
                    console.error('Gagal load permission:', err);
                }
            });
        });



        $(document).ready(function() {
            $('#button-refresh').on('click', function() {
                $('#icon').val('');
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



        document.addEventListener('DOMContentLoaded', function() {
            const subMenuCheckbox = document.getElementById('subMenuCheckbox');
            const iconGroup = document.getElementById('iconGroup');
            const parentGroup = $('#parentMenuGroup');
            // console.log(parentGroup);

            subMenuCheckbox.addEventListener('change', function() {
                if (this.checked) {
                    iconGroup.style.display = 'none'; // sembunyikan
                    $('#icon').val('');
                    parentGroup.removeClass('d-none');
                    $.ajax({
                        type: "GET",
                        url: "{{ route('menu.getparentmenus') }}",
                        dataType: "json",
                        success: function(response) {
                            let options =
                                `<option value="">-- Pilih Parent Menu --</option>`;
                            response.forEach(menu => {
                                options +=
                                    `<option value="${menu.id}">${menu.title}</option>`;
                            });
                            $('#parent').html(options);
                        },
                        error: function() {
                            alert("Gagal memuat parent menu.");
                        }
                    });

                } else {
                    iconGroup.style.display = ''; // tampilkan kembali
                    parentGroup.addClass('d-none');
                    $('#parent').html(''); // reset options
                }
            });
        });


        document.addEventListener('DOMContentLoaded', function() {
            const iconInput = document.getElementById('icon');
            if (!iconInput) return;

            document.querySelectorAll('[data-copy-target]').forEach(function(button) {
                button.addEventListener('click', function() {
                    const targetSelector = button.getAttribute('data-copy-target');
                    const targetElement = document.querySelector(targetSelector);

                    if (targetElement && targetElement.querySelector('svg')) {
                        let svg = targetElement.querySelector('svg').cloneNode(true);

                        // Ganti atribut width jadi 20
                        svg.setAttribute('width', '20');

                        // Bersihkan spasi berlebihan dan newline
                        let svgHTML = svg.outerHTML
                            .replace(/\s{2,}/g, ' ')
                            .replace(/>\s+</g, '><')
                            .replace(/\n/g, '')
                            .replace(/\s*(\/?>)/g, '$1');

                        // Isi ke input
                        iconInput.value = svgHTML;

                        // Feedback visual
                        button.innerText = 'Copied!';
                        setTimeout(() => button.innerText = 'Copy', 1000);
                    }
                });
            });
        });

        $(document).on('click', '.btn-edit-menu', function() {
            const menuId = $(this).data('id');
            console.log(menuId);

            // Panggil controller edit pakai AJAX
            $.get('/menu/' + menuId + '/edit', function(res) {
                if (res.has_children) {
                    $('#nestableModal').modal('show');
                    $('#nestableContainer').html(res.nestable_html);
                } else {
                    $('#inlineForm').html(res.form_html).slideDown();
                }
            });
        });

        $('#menuForm').on('submit', function(e) {
            e.preventDefault(); // Mencegah form reload halaman

            // Ambil data form
            var formData = {
                title: $('#title').val(),
                icon: $('#icon').val(),
                route: $('#route').val(),
                visibility: $('#visibility').val(),
                role_name: $('#role').val(), // select2, ambil array
                permission_name: $('#permission').val(),
                section: $('#section').val(),
                order: $('#order').val(),
                parent_id: $('#parent_id').val(), // kalau submenu
            };

            // Kirim data pakai Ajax
            $.ajax({
                type: "POST",
                url: "{{ route('menu.store') }}", // Ganti dengan route kamu untuk simpan menu
                data: formData,
                dataType: "json",
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') // jangan lupa csrf
                },
                success: function(response) {
                    if (response.success) {
                        reloadSidebar();
                        Toast.fire({
                            icon: 'success',
                            title: 'Menu berhasil di simpan !'
                        });
                        $('#menuForm')[0].reset(); // Reset form
                        // Kalau perlu refresh data, bisa reload table/menu
                    } else {
                        alert('Gagal menyimpan menu.');
                    }
                },
                error: function(xhr) {
                    // Tampilkan error dari server kalau ada
                    var errors = xhr.responseJSON.errors;
                    let errorMessage = 'Gagal menyimpan data:\n';
                    $.each(errors, function(key, value) {
                        errorMessage += '- ' + value + '\n';
                    });
                    alert(errorMessage);
                }
            });
        });


        $(document).ready(function() {
            let isEditLayoutMode = false;
            $('#edit-tata_letak').on('click', function() {
                isEditLayoutMode = !isEditLayoutMode;

                $(this).html(
                    isEditLayoutMode ?
                    `<i class="bi bi-check2-square"></i> Selesai Edit Tata Letak` :
                    `<i class="bi bi-pencil"></i> Edit Tata Letak`
                );

                // Reload ulang isi tabel
                $('#menuTable').DataTable().ajax.reload(null, false);
            });


            if ($.fn.DataTable.isDataTable('#menuTable')) {
                $('#menuTable').DataTable().clear().destroy();
            }

            $('#menuTable').DataTable({
                ajax: '/get-menus-tree',
                columns: [{
                        data: 'no'
                    },
                    {
                        data: 'title'
                    },
                    {
                        data: 'route'
                    },
                    {
                        data: 'type'
                    },
                    {
                        data: 'parent'
                    },
                    {
                        data: 'section'
                    },
                    {
                        render: function(data, type, row) {
                            if (isEditLayoutMode) {
                                if (row.type === 'Parent' && row.child_count > 0) {
                                    return `
                                <button class="btn btn-sm btn-warning btn-edit-menu" data-id="${row.id}">
                                    Edit Tata Letak
                                </button>
                            `;
                                } else {
                                    return '';
                                }
                            } else {
                                return `
                            <button class="btn btn-sm btn-primary btn-edit-inline" data-id="${row.id}">
                                Edit
                            </button>
                            <button class="btn btn-sm btn-danger btn-delete-inline" data-id="${row.id}">
                                Delete
                            </button>
                    `;
                            }
                        }
                    }





                ],
                rowCallback: function(row, data, index) {
                    // Buat efek striping hanya untuk baris Parent
                    if (data.type === 'Parent') {
                        $(row).addClass('custom-striped');
                    }
                }
            });

        });
    </script>
@endsection
