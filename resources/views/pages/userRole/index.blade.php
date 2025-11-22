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
                                    <select class="select2-basic-single js-states form-control" id="userName"
                                        name="name" style="width: 100%;">

                                    </select>
                                    <div class="invalid-feedback">Nama wajib diisi.</div>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="role" class="col-sm-2 col-form-label">Role</label>
                                <div class="col-sm-10">
                                    <select class="select2-basic-multiple js-states form-control" id="user_role"
                                        name="states[]" multiple="multiple" style="width: 100%;">


                                    </select>
                                    <div class="invalid-feedback">Password minimal 6 karakter.</div>
                                </div>
                            </div>



                            <div class="form-group row">
                                <div class="col-sm-12 text-end">
                                    <button type="submit" id="button-submit" class="btn btn-md btn-primary">Simpan</button>
                                    <button type="button" id="button-refresh" class="btn btn-md btn-secondary"><i
                                            class="bi bi-arrow-repeat"></i></button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        $(document).ready(function() {
            // Inisialisasi Select2
            $('#userName').select2({
                placeholder: '-- Pilih Nama Pengguna --'
            });
            $('#user_role').select2({
                placeholder: '-- Pilih Role --'
            });

            // Fungsi untuk me-refresh seluruh form dan data
            function refreshForm() {
                $('#userForm')[0].reset();
                $('#userName').val(null).trigger('change');
                $('#user_role').val(null).trigger('change');

                // Load ulang daftar user
                $.ajax({
                    url: '/user-role-getUsers',
                    type: 'GET',
                    success: function(res) {
                        const userSelect = $('#userName');
                        userSelect.empty();
                        userSelect.append(
                            '<option selected disabled>-- Pilih Nama Pengguna --</option>');
                        res.forEach(user => {
                            userSelect.append(
                                `<option value="${user.id}">${user.name}</option>`);
                        });
                    },
                    error: function(err) {
                        console.error('Gagal load user:', err);
                    }
                });

                // Load ulang daftar role
                $.ajax({
                    url: '/user-role-getRoles',
                    type: 'GET',
                    success: function(res) {
                        const roleSelect = $('#user_role');
                        roleSelect.empty();
                        res.forEach(role => {
                            roleSelect.append(
                                `<option value="${role.id}">${role.name}</option>`);
                        });
                    },
                    error: function(err) {
                        console.error('Gagal load role:', err);
                    }
                });
            }

            // Jalankan refresh saat halaman pertama kali dibuka
            refreshForm();

            // Handle saat user dipilih
            $('#userName').on('change', function() {
                const userId = $(this).val();
                if (!userId) return;

                $.ajax({
                    url: `/user-role-by-user/${userId}`,
                    type: 'GET',
                    success: function(res) {
                        const roleSelect = $('#user_role');
                        roleSelect.empty();
                        res.roles.forEach(role => {
                            const selected = res.user_role_ids.includes(role.id) ?
                                'selected' : '';
                            roleSelect.append(
                                `<option value="${role.id}" ${selected}>${role.name}</option>`
                            );
                        });
                        roleSelect.trigger('change');
                    },
                    error: function(err) {
                        console.error('Gagal load role untuk user:', err);
                    }
                });
            });

            // Handle tombol refresh manual
            $('#button-refresh').on('click', function(e) {
                e.preventDefault();
                refreshForm();
            });

            // Submit form
            $('#userForm').on('submit', function(e) {
                e.preventDefault();

                const userId = $('#userName').val();
                const selectedRoles = $('#user_role').val(); // Bisa null jika kosong

                if (!userId) {
                    alert("Pilih user terlebih dahulu.");
                    return;
                }

                $.ajax({
                    url: '/user-role-update',
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: {
                        user_id: userId,
                        roles: selectedRoles
                    },
                    success: function(res) {
                        Toast.fire({
                            icon: 'success',
                            title: res.message
                        });
                        refreshForm();
                    },
                    error: function(err) {
                        alert("Terjadi kesalahan saat update role.");
                        console.error(err);
                    }
                });
            });
        });
    </script>
@endsection
