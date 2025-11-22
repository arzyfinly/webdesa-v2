@extends('layouts.app')
@section('content')
    <div class="content-inner pb-0 container-fluid" id="page_layout">
        <div class="row">
            <div class="col-sm-12" id="form-data" style="display: none;">
                <div class="card">
                    <div class="card-body">
                        <form id="moduleForm" enctype="multipart/form-data">
                            <div class="form-group row">
                                <label for="module_type_id" class="col-sm-2 col-form-label">Jenis Modul</label>
                                <div class="col-sm-10">
                                    <select name="module_type_id" id="module_type_id" class="form-control">
                                        <option value="">-- Pilih Jenis Modul --</option>
                                        @foreach ($moduleTypes as $type)
                                            <option value="{{ $type->id }}">{{ $type->name }}</option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback">Module Type.</div>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="title" class="col-sm-2 col-form-label">Judul</label>
                                <div class="col-sm-5">
                                    <input type="text" class="form-control" id="title" name="title"
                                        placeholder="Masukkan Judul!">
                                    <div class="invalid-feedback">Judul wajib diisi.</div>
                                </div>
                                <div class="col-sm-5">
                                    <input type="text" id="auto-complate-text" class="form-control" readonly
                                        name="slug" placeholder="slug">
                                    <div class="invalid-feedback">Slug otomatis diisi.</div>

                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="content" class="col-sm-2 col-form-label">Konten</label>
                                <div class="col-sm-10">
                                    <div id="editor" class="mb-5"></div>
                                    <textarea name="content" id="editorContent" class="d-none"></textarea>
                                    <div class="invalid-feedback">content wajib diisi.</div>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="date" class="col-sm-2 col-form-label">Tanggal & Waktu</label>

                                <div class="col-sm-5">
                                    <input type="text" class="form-control datetimepicker" name="tanggal"
                                        placeholder="Pilih tanggal & waktu">

                                    <div class="invalid-feedback">Tanggal wajib diisi.</div>
                                </div>

                                <div class="col-sm-5">
                                    <input type="text" class="form-control timepicker" name="mulai"
                                        placeholder="Pilih waktu">
                                    <div class="invalid-feedback">Waktu wajib diisi.</div>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="random" class="col-sm-2 col-form-label">Random Input</label>
                                <div class="col-sm-7">
                                    <input type="text" class="form-control" name="random" id="randomInput"
                                        placeholder="masukkan input">
                                    <div class="invalid-feedback">Waktu wajib diisi.</div>
                                </div>
                                <div class="col-sm-3">
                                    <input class="form-check-input" type="checkbox" id="isHumanCheckbox"
                                        name="isHumanCheckbox">
                                    <label class="form-check-label" for="isHumanCheckbox">
                                        is Human?
                                    </label>
                                </div>
                            </div>


                            <div class="form-group row">
                                <label for="image" class="col-sm-2 col-form-label">Gambar</label>
                                <div class="col-sm-10">
                                    <input type="file" class="form-control" id="image" name="image">
                                    <div class="invalid-feedback">Gambar wajib diisi.</div>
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
                            <h4 class="card-title">Daftar Module</h4>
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
                                        <th>Tipe</th>
                                        <th>Judul</th>
                                        <th>Konten</th>
                                        <th>Gambar</th>
                                        <th>Dibuat Pada</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody id="addnew">

                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th>No</th>
                                        <th>Tipe</th>
                                        <th>Judul</th>
                                        <th>Konten</th>
                                        <th>Gambar</th>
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
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/froala-editor@3.2.6/css/froala_editor.pkgd.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/froala-editor@3.2.6/js/froala_editor.pkgd.min.js"></script>


    <script>
        $(document).ready(function() {
            $('#isHumanCheckbox').on('change', function() {
                if ($(this).is(':checked')) {
                    $('#randomInput').prop('disabled', true);
                    $('#randomInput').val('');
                } else {
                    $('#randomInput').prop('disabled', false);
                }
            });
        });
        flatpickr(".timepicker", {
            enableTime: true,
            noCalendar: true, // ini membuat hanya muncul time picker saja
            dateFormat: "H:i", // format jam dan menit (24 jam)
            time_24hr: true,
            locale: "id"
        });
        flatpickr(".datetimepicker", {
            locale: "id", // Bahasa Indonesia
            dateFormat: "d-m-Y",
        });

        $('#title').on('input', function() {
            let title = $(this).val();
            let slug = generateSlug(title);
            $('#auto-complate-text').val(slug);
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
            let editorInstance;

            new FroalaEditor('#editor', {
                imageUploadURL: '/upload-image',
                imageUploadMethod: 'POST',
                imageUploadParam: 'image',
                heightMin: 200,
                events: {
                    initialized: function() {
                        editorInstance = this;
                    }
                },
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                        'content'),
                    'Accept': 'application/json',
                }
            });

            // Form submit handler
            $('#moduleForm').on('submit', function(e) {
                e.preventDefault();

                // ⛳️ Ambil isi Froala dan masukkan ke textarea hidden
                const htmlContent = editorInstance.html.get();
                console.log("Konten Editor:", htmlContent); // Debug
                $('#editorContent').val(htmlContent);

                let formData = new FormData(this);

                // Reset error
                $('#moduleForm').find('.form-control').removeClass('is-invalid');
                $('#moduleForm').find('.invalid-feedback').text('');

                $.ajax({
                    type: 'POST',
                    url: '/module/store',
                    data: formData,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        alert(response.message);
                        $('#moduleForm')[0].reset();
                        editorInstance.html.set(''); // Kosongkan Froala
                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;
                            $.each(errors, function(field, message) {
                                let input = $(`[name="${field}"]`);
                                input.addClass('is-invalid');
                                input.closest('.form-group').find('.invalid-feedback')
                                    .text(message[0]);
                            });
                        } else {
                            alert('Terjadi kesalahan. Silakan coba lagi.');
                        }
                    }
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

                $(".text-name[data-id='" + userId + "'], .text-email[data-id='" + userId + "']")
                    .removeClass(
                        "d-none");
                $(".input-name[data-id='" + userId + "'], .input-email[data-id='" + userId + "']").addClass(
                    "d-none");

                $(".save-user[data-id='" + userId + "'], .cancel-user[data-id='" + userId + "']").addClass(
                    "d-none");
                $(".edit-user[data-id='" + userId + "'], .delete-user[data-id='" + userId + "']")
                    .removeClass("d-none");
            });

            $(document).on("click", ".delete-module", function() {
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
                            url: "/module/delete/" + userId,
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

            $('#datatable').on('draw.dt', function() {
                const tooltipTriggerList = [].slice.call(document.querySelectorAll(
                    '[data-bs-toggle="tooltip"]'));
                tooltipTriggerList.map(function(tooltipTriggerEl) {
                    return new bootstrap.Tooltip(tooltipTriggerEl, {
                        boundary: 'window', // penting untuk mencegah tooltip terpotong
                        placement: 'auto'
                    });
                });
            });


            var table = $('#datatable').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('module.data') }}", // pastikan route ini sesuai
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
                        data: 'module_type',
                        name: 'type.name'
                    },
                    {
                        data: 'title',
                        name: 'title'
                    },
                    {
                        data: 'content',
                        name: 'content',
                        render: function(data, type, row) {
                            if (type === 'display' && data) {
                                let shortText = data.length > 50 ? data.substring(0, 50) + '...' :
                                    data;

                                // Bersihkan tanda kutip agar tidak error di attribute title
                                let safeFullText = data.replace(/"/g, '&quot;').replace(/'/g,
                                    '&#39;');

                                return `<span data-bs-toggle="tooltip" title="${safeFullText}">${shortText}</span>`;
                            }
                            return data;
                        }
                    },

                    {
                        data: 'image',
                        name: 'image',
                        render: function(data) {
                            return data ?
                                `<img src="/${data}" width="60" height="60" style="object-fit:cover;border-radius:8px;" />` :
                                '-';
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
                        searchable: false
                    }
                ]
            });


        });
    </script>
@endsection
