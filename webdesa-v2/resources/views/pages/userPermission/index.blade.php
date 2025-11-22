@extends('layouts.app')
@section('content')
    <div class="content-inner pb-0 container-fluid" id="page_layout">
        <div class="row w-100 justify-content-center">
            <div class="col-sm-10" id="form-data">
                <div class="card">
                    <div class="card-body">
                        <form id="userForm">
                            <div class="form-group row">
                                <label for="name" class="col-sm-2 col-form-label">Nama</label>
                                <div class="col-sm-10">
                                    <select class="select2-basic-single form-control" id="userName" name="name" style="width: 100%;">
                                    </select>
                                    <div class="invalid-feedback">Nama wajib diisi.</div>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="permission" class="col-sm-2 col-form-label">Permission</label>
                                <div class="col-sm-10">
                                    <select class="select2-basic-multiple form-control" id="user_permission"
                                            name="permission[]" multiple="multiple" style="width: 100%;">
                                    </select>
                                    <div class="invalid-feedback">Permission tidak boleh kosong.</div>
                                </div>
                            </div>

                            <div class="form-group row">
                                <div class="col-sm-12 text-end">
                                    <button type="submit" id="button-submit" class="btn btn-md btn-primary">Simpan</button>
                                    <button type="button" id="button-refresh" class="btn btn-md btn-secondary">
                                        <i class="bi bi-arrow-repeat"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- CSRF Token --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- jQuery --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    {{-- Script --}}
    <script>
        $(document).ready(function () {
            const userSelect = $('#userName');
            const permissionSelect = $('#user_permission');

            // Inisialisasi Select2
            userSelect.select2({ placeholder: '-- Pilih Nama Pengguna --' });
            permissionSelect.select2({ placeholder: 'Pilih Permission' });

            // Fungsi untuk refresh/reset form & reload data
            function refreshForm() {
                // Reset form & select
                $('#userForm')[0].reset();
                userSelect.val(null).trigger('change');
                permissionSelect.empty().trigger('change');

                // Ambil data user
                $.ajax({
                    url: '/user-permission-getUsers',
                    type: 'GET',
                    success: function (res) {
                        userSelect.empty().append('<option selected disabled>-- Pilih Nama Pengguna --</option>');
                        res.forEach(user => {
                            userSelect.append(`<option value="${user.id}">${user.name}</option>`);
                        });
                    },
                    error: function (err) {
                        console.error("Gagal load user", err);
                    }
                });

                // Ambil semua permission (jika perlu untuk pre-populasi)
                $.ajax({
                    url: '/user-permission-getAllPermissions',
                    type: 'GET',
                    success: function (res) {
                        res.forEach(permission => {
                            permissionSelect.append(`<option value="${permission.id}">${permission.name}</option>`);
                        });
                    },
                    error: function (err) {
                        console.error("Gagal load semua permission", err);
                    }
                });
            }

            // Load awal
            refreshForm();

            // Saat user dipilih → ambil permission user tsb
            userSelect.on('change', function () {
                const userId = $(this).val();
                if (!userId) return;

                $.ajax({
                    url: `/user-permission-by-user/${userId}`,
                    type: 'GET',
                    success: function (res) {
                        permissionSelect.empty();
                        res.permission.forEach(permission => {
                            const selected = res.user_permission_ids.includes(permission.id) ? 'selected' : '';
                            permissionSelect.append(`<option value="${permission.id}" ${selected}>${permission.name}</option>`);
                        });
                        permissionSelect.trigger('change');
                    },
                    error: function (err) {
                        console.error("Gagal load permission user", err);
                    }
                });
            });

            // Submit form
            $('#userForm').on('submit', function (e) {
                e.preventDefault();
                const userId = userSelect.val();
                const selectedPermissions = permissionSelect.val();

                if (!userId) {
                    alert("Pilih user terlebih dahulu.");
                    return;
                }

                $.ajax({
                    url: '/user-permission-update',
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        user_id: userId,
                        permissions: selectedPermissions
                    },
                    success: function (res) {
                        Toast.fire({
                            icon: "success",
                            title: res.message
                        });
                        refreshForm();
                    },
                    error: function (err) {
                        alert("Terjadi kesalahan saat update permission.");
                        console.error(err);
                    }
                });
            });

            // Tombol reset manual
            $('#button-refresh').on('click', function () {
                refreshForm();
            });
        });
    </script>
@endsection
