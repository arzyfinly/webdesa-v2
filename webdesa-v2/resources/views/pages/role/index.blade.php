@extends('layouts.app')
@section('content')
    <style>
        /* .edit-input{
                width: 100px;
            } */
        .permission-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .permission-container .edit-input {
            width: 200px;
        }

        .permission-container .d-flex {
            justify-content: flex-end;
        }

        #preloader {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 10;
            background: rgba(255, 255, 255, 0.7);
            /* Efek semi-transparan */
            padding: 20px;
            border-radius: 10px;
        }

        .blur-effect {
            filter: blur(5px);
            /* 🔥 Efek blur */
            pointer-events: none;
            /* ❌ Nonaktifkan interaksi */
        }
    </style>

    <div id="preloader" style="display: none;">
        <div class="iq-loader-box">
            <div class="iq-loader-1"></div>
        </div>
    </div>

    <div class="content-inner container-fluid pb-0" id="page_layout">
        <div class="row">
            <div class="col-sm-12">
                <div class="card" id="role_permission">
                    <div class="card-header d-flex justify-content-between flex-wrap align-items-center">
                        <div class="header-title">
                            <h4 class="card-title mb-0">Role & Permission</h4>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <a href="#" class="text-center btn btn-primary d-flex gap-2" data-bs-toggle="modal"
                                data-bs-target="#new-permission">
                                <svg width="20" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                New Permission
                            </a>
                            <a href="#" class="text-center btn btn-primary d-flex gap-2" data-bs-toggle="modal"
                                data-bs-target="#new-role">
                                <svg width="20" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                New Role
                            </a>
                        </div>
                    </div>
                    <div class="card-body">

                        <div class="table-responsive">
                            <table class="table table-bordered" id="role_table">
                                <thead id="role_table_head">
                                    <tr>
                                        <th></th>

                                    </tr>
                                </thead>
                                <tbody id="role_table_body">
                                    <tr>
                                        <!-- <td class="d-flex align-items-center justify-content-between">Role
                                            <div>
                                                <a class="btn btn-sm btn-icon text-primary flex-end" data-bs-toggle="tooltip" title="Edit Role" href="#">
                                                    <span class="btn-inner">
                                                        <svg width="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" >
                                                            <path d="M11.4925 2.78906H7.75349C4.67849 2.78906 2.75049 4.96606 2.75049 8.04806V16.3621C2.75049 19.4441 4.66949 21.6211 7.75349 21.6211H16.5775C19.6625 21.6211 21.5815 19.4441 21.5815 16.3621V12.3341" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                                            <path fill-rule="evenodd" clip-rule="evenodd" d="M8.82812 10.921L16.3011 3.44799C17.2321 2.51799 18.7411 2.51799 19.6721 3.44799L20.8891 4.66499C21.8201 5.59599 21.8201 7.10599 20.8891 8.03599L13.3801 15.545C12.9731 15.952 12.4211 16.181 11.8451 16.181H8.09912L8.19312 12.401C8.20712 11.845 8.43412 11.315 8.82812 10.921Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                                            <path d="M15.1655 4.60254L19.7315 9.16854" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                                        </svg>
                                                    </span>
                                                </a>
                                                <a class="btn btn-sm btn-icon text-danger "  data-bs-toggle="tooltip" title="Delete Role" href="#">
                                                    <span class="btn-inner">
                                                        <svg width="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" stroke="currentColor">
                                                            <path d="M19.3248 9.46826C19.3248 9.46826 18.7818 16.2033 18.4668 19.0403C18.3168 20.3953 17.4798 21.1893 16.1088 21.2143C13.4998 21.2613 10.8878 21.2643 8.27979 21.2093C6.96079 21.1823 6.13779 20.3783 5.99079 19.0473C5.67379 16.1853 5.13379 9.46826 5.13379 9.46826" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                                            <path d="M20.708 6.23975H3.75" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                                            <path d="M17.4406 6.23973C16.6556 6.23973 15.9796 5.68473 15.8256 4.91573L15.5826 3.69973C15.4326 3.13873 14.9246 2.75073 14.3456 2.75073H10.1126C9.53358 2.75073 9.02558 3.13873 8.87558 3.69973L8.63258 4.91573C8.47858 5.68473 7.80258 6.23973 7.01758 6.23973" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                                        </svg>
                                                    </span>
                                                </a>
                                            </div>
                                        </td> -->
                                        <td class="text-center checkbox-role-permissions">
                                            <input class="form-check-input" data-id="" type="checkbox"
                                                name="activePermission">
                                        </td>
                                        <td class="text-center checkbox-role-permissions">
                                            <input class="form-check-input" type="checkbox" name="activePermission">
                                        </td>
                                        <td class="text-center checkbox-role-permissions">
                                            <input class="form-check-input" type="checkbox" name="activePermission">
                                        </td>
                                    </tr>


                                </tbody>
                                <tfoot id="role_table_foot"></tfoot>
                            </table>
                            <div class="text-center">
                                <button id="savePermissions" class="btn btn-primary mt-3">Simpan Permission</button>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- New Permission modal -->
        <div class="modal fade" id="new-permission" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
            aria-labelledby="staticBackdropPermissionLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="staticBackdropPermissionLabel">Add Permission</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form id="form_permission">
                            <div class="form-group">
                                <label class="form-label">Permission title</label>
                                <input type="text" class="form-control" placeholder="Permission Title"
                                    id="permission_name" name="permission_name">
                                <div class="invalid-feedback d-block error-message"></div>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Guard Name</label>
                                <select class="form-control" id="guard_name_permission" name="guard_name_permission"
                                    placeholder="guard name...">
                                    <option disabled selected>-- Pilih Guard Name --</option>
                                    <option value="api">API</option>
                                    <option value="web">WEB</option>
                                </select>
                                <div class="invalid-feedback d-block error-message-guard d-none"></div>
                            </div>
                            <div class="text-start">
                                <button type="submit" class="btn btn-primary">Save</button>
                                <button type="button" class="btn btn-danger">Cancel</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- New Role modal -->
        <div class="modal fade" id="new-role" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1"
            aria-labelledby="staticBackdropRoleLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="staticBackdropRoleLabel">Add Role</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form id="form_role">
                            <div class="form-group">
                                <label class="form-label">Role</label>
                                <input type="text" class="form-control" placeholder="Role Title" name="role_name"
                                    id="role_name">
                                <div class="invalid-feedback d-block error-message"></div>

                            </div>
                            <div class="form-group">
                                <label class="form-label">Guard Name</label>
                                <select class="form-control" placeholder="guard name..." name="guard_name_role"
                                    id="guard_name_role">
                                    <option disabled selected>-- Pilih Guard Name --</option>
                                    <option value="api">API</option>
                                    <option value="web">WEB</option>
                                </select>
                                <div class="invalid-feedback d-block error-message-guard d-none"></div>
                            </div>

                            <div class="text-start mt-2">
                                <button type="submit" class="btn btn-primary">Save</button>
                                <button type="button" class="btn btn-danger">Cancel</button>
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
            function loadRolesPermissions() {
                $("#preloader").show();
                $("#role_permission").addClass("blur-effect");
                $.ajax({
                    url: "role-permission",
                    type: "GET",
                    dataType: "json",
                    success: function(response) {
                        let roleTableHead = $('#role_table_head');
                        let roleTableBody = $('#role_table_body');
                        let roleTableFoot = $('#role_table_foot');

                        roleTableHead.empty();
                        roleTableBody.empty();
                        roleTableFoot.empty();

                        let roleRow = $("<tr></tr>");
                        roleRow.append('<th class="text-center"></th>');


                        $.each(response.roles, function(index, role) {
                            let permissionRow = $("<tr></tr>");
                            roleRow.append(`<td class="text-left">

                            <div class="d-flex align-items-center justify-content-between w-100 role-container">
                                <!-- Bagian Kiri (Input & Error Message) -->
                                <div>
                                    <span class="role-text me-2" data-role-id="${role.id}">${role.name}</span>
                                    <input type="text" class="edit-input form-control d-none me-2" value="${role.name}" data-role-id="${role.id}" style="width: 200px;">
                                    <div class="invalid-feedback d-block error-container"></div>
                                </div>

                                <!-- Bagian Kanan (Tombol) -->
                                <div class="d-flex gap-1">
                                    <button class="btn btn-sm btn-icon text-primary edit-role" data-bs-toggle="tooltip" aria-label="Edit ${role.name}" data-role-id="${role.id}">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button class="btn btn-sm btn-success save-role d-none" data-role-id="${role.id}">
                                        <i class="bi bi-check"></i>
                                    </button>
                                    <button class="btn btn-sm btn-secondary cancel-edit d-none" data-role-id="${role.id}">
                                        <i class="bi bi-x"></i>
                                    </button>
                                    <button class="btn btn-sm btn-icon text-danger delete-role" data-bs-toggle="tooltip" aria-label="Delete ${role.name}" data-role-id="${role.id}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>
                    </td>`);
                        });

                        roleTableHead.append(roleRow);

                        $.each(response.permissions, function(index, permission) {
                            let permissionRow = $("<tr></tr>");
                            permissionRow.append(`<td class="text-left">

                            <div class="d-flex align-items-center justify-content-between w-100 permission-container">
                                <!-- Bagian Kiri (Input & Error Message) -->
                                <div>
                                    <span class="permission-text me-2" data-permission-id="${permission.id}">${permission.name}</span>
                                    <input type="text" class="edit-input form-control d-none me-2" value="${permission.name}" data-permission-id="${permission.id}" style="width: 200px;">
                                    <div class="invalid-feedback d-block error-container"></div>
                                </div>

                                <!-- Bagian Kanan (Tombol) -->
                                <div class="d-flex gap-1">
                                    <button class="btn btn-sm btn-icon text-primary edit-permission" data-bs-toggle="tooltip" aria-label="Edit ${permission.name}" data-permission-id="${permission.id}">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <button class="btn btn-sm btn-success save-permission d-none" data-permission-id="${permission.id}">
                                        <i class="bi bi-check"></i>
                                    </button>
                                    <button class="btn btn-sm btn-secondary cancel-edit d-none" data-permission-id="${permission.id}">
                                        <i class="bi bi-x"></i>
                                    </button>
                                    <button class="btn btn-sm btn-icon text-danger delete-permission" data-bs-toggle="tooltip" aria-label="Delete ${permission.name}" data-permission-id="${permission.id}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>


                    </td>`);

                            $.each(response.roles, function(index, role) {
                                let isChecked = role.permissions.includes(permission
                                        .id) ?
                                    "checked" : "";
                                let totalPermissions = response.permissions.length;

                                let rolePermissions = role.permissions.length;
                                let isAllChecked = totalPermissions ===
                                    rolePermissions ?
                                    "checked" : "";
                                let checkbox = `<td class="text-center">
                                            <input class="form-check-input permission-checkbox" type="checkbox"
                                                   name="permissions[${role.id}][]"
                                                  value="${role.id}"
                               data-role-id="${role.id}"
                               data-permission-id="${permission.id}" ${isChecked}>

                                        </td>`;
                                permissionRow.append(checkbox);
                            });

                            roleTableBody.append(permissionRow);
                        });


                        let footerRow = $("<tr></tr>");
                        footerRow.append('<th class="text-center">Pilih Semua</th>');

                        $.each(response.roles, function(index, role) {
                            let checkAll = `<th class="text-center">
                                        <input class="form-check-input check-all" type="checkbox" data-role-id="${role.id}">
                                    </th>`;
                            footerRow.append(checkAll);
                        });

                        roleTableFoot.append(footerRow);

                    },
                    error: function(xhr, status, error) {
                        console.log("Error:", xhr.responseText);
                        alert("Gagal mengambil data role.");
                    },
                    complete: function() {
                        $("#preloader").hide();
                        $("#role_permission").removeClass(
                            'blur-effect'); // Hapus efek blur setelah selesai
                    }

                });
            }


            $(document).on("submit", "#form_role", function(e) {
                e.preventDefault(); // Mencegah form reload halaman
                var data = $("#form_role").serialize();

                let roleName = $("role_name").val();
                let guardName = $("#guard_name_role").val();
                let errorContainer = $(".error-message"); // Pastikan ada elemen untuk menampilkan error
                let roleTableBody = $('#role_table_body');
                let roleTableFoot = $('#role_table_foot');

                // Reset error message
                errorContainer.text("").addClass("d-none");

                $.ajax({
                    url: "/role-roles/store", // Sesuaikan dengan route di Laravel
                    type: "POST",
                    headers: {
                        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr(
                            "content") // Tambahkan CSRF Token
                    },
                    data: data,

                    success: function(response) {
                        $("#new-role").modal("hide"); // Tutup modal
                        $("#form_role")[0].reset(); // Reset form

                        Toast.fire({
                            icon: "success",
                            title: "Role berhasil ditambahkan!",
                        });
                        loadRolesPermissions()


                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;

                            // Untuk role_name
                            if (errors.role_name) {
                                let inputField = $("#role_name");
                                let errorContainer = inputField.siblings(".error-message");

                                inputField.addClass("is-invalid");
                                errorContainer.text(errors.role_name[0]).removeClass(
                                    "d-none");
                            }

                            // Untuk guard_name_role
                            if (errors.guard_name_role) {
                                let selectGuard = $("#guard_name_role");
                                let errorContainer = selectGuard.siblings(
                                    ".error-message-guard");

                                selectGuard.addClass("is-invalid");
                                errorContainer.text(errors.guard_name_role[0]).removeClass(
                                    "d-none");
                            }
                        }

                    }
                });
            });

            $(document).on("submit", "#form_permission", function(e) {
                e.preventDefault(); // Mencegah form reload halaman
                var data = $("#form_permission").serialize();

                let permissionName = $("permission_name").val();
                let guardName = $("#guard_name_permission").val();
                let errorContainer = $(".error-message"); // Pastikan ada elemen untuk menampilkan error
                let roleTableBody = $('#role_table_body');
                let roleTableFoot = $('#role_table_foot');

                // Reset error message
                errorContainer.text("").addClass("d-none");

                $.ajax({
                    url: "/permissions", // Sesuaikan dengan route di Laravel
                    type: "POST",
                    headers: {
                        "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr(
                            "content") // Tambahkan CSRF Token
                    },
                    data: data,

                    success: function(response) {
                        $("#new-permission").modal("hide"); // Tutup modal
                        // $("#form_permission")[0].reset(); // Reset form
                        $("#form_permission")[0].reset();
                        $("#permission_name, #guard_name_permission").removeClass("is-invalid");
                        $(".error-message, .error-message-guard").text("").addClass("d-none");
                        // roleTableBody.empty();
                        // roleTableFoot.empty();

                        Toast.fire({
                            icon: "success",
                            title: "Permission berhasil ditambahkan!",
                        });


                        loadRolesPermissions();

                    },
                    error: function(xhr) {
                        if (xhr.status === 422) {
                            let errors = xhr.responseJSON.errors;

                            // Untuk permission_name
                            if (errors.permission_name) {
                                let inputField = $("#permission_name");
                                let errorContainer = inputField.siblings(".error-message");

                                inputField.addClass("is-invalid");
                                errorContainer.text(errors.permission_name[0]).removeClass(
                                    "d-none");
                            }

                            // Untuk guard_name_permission
                            if (errors.guard_name_permission) {
                                let selectGuard = $("#guard_name_permission");
                                let errorContainer = selectGuard.siblings(
                                    ".error-message-guard");

                                selectGuard.addClass("is-invalid");
                                errorContainer.text(errors.guard_name_permission[0])
                                    .removeClass(
                                        "d-none");
                            }
                        }

                    }



                });
            });




            // **Event Listener untuk "Pilih Semua"**
            $(document).on("change", ".check-all", function() {
                let roleId = $(this).data("role-id");
                let isChecked = $(this).is(":checked");

                $(`.permission-checkbox[data-role-id='${roleId}']`).prop("checked", isChecked);
            });

            function updatePilihSemua() {
                $(".check-all").each(function() {
                    let roleId = $(this).data("role-id");
                    let totalPermissions = $(`.permission-checkbox[data-role-id='${roleId}']`).length;
                    let checkedPermissions = $(`.permission-checkbox[data-role-id='${roleId}']:checked`)
                        .length;

                    $(this).prop("checked", totalPermissions === checkedPermissions);
                });
            }

            // **Event Listener untuk Individual Checkbox**
            $(document).on("change", ".permission-checkbox", function() {
                let roleId = $(this).data("role-id");
                let totalPermissions = $(`.permission-checkbox[data-role-id='${roleId}']`).length;
                let checkedPermissions = $(`.permission-checkbox[data-role-id='${roleId}']:checked`).length;

                // Jika semua permission dalam satu kolom dicentang, centang "Pilih Semua"
                $(`.check-all[data-role-id='${roleId}']`).prop("checked", totalPermissions ===
                    checkedPermissions);
            });

            $("#savePermissions").click(function() {
                let permissionsByRole = {}; // Gunakan object agar key tidak auto-reset

                $(".permission-checkbox:checked").each(function() {
                    let roleId = $(this).data("role-id");
                    let permissionId = $(this).data("permission-id");

                    // Pastikan key menggunakan roleId sebagai identifier
                    if (!permissionsByRole[roleId]) {
                        permissionsByRole[roleId] = [];
                    }
                    permissionsByRole[roleId].push(permissionId);
                    // console.log("Role ID:", roleId, "Permission ID:", permissionsByRole);

                });

                $.ajax({
                    url: "role-permission/store",
                    type: "POST",
                    data: {
                        _token: $('meta[name="csrf-token"]').attr("content"),
                        permissions: permissionsByRole,
                    },
                    success: function(response) {
                        Toast.fire({
                            icon: "success",
                            title: "Permisson Berhasil di Simpan",
                        });
                        reloadSidebar();
                    },
                    error: function(xhr, status, error) {
                        console.log("Error:", xhr.responseText);
                        alert("Gagal menyimpan permissions.");
                    }
                });
            });

            $(document).on("input click", ".edit-input", function() {
                $(this).removeClass("is-invalid");
                $(this).siblings(".invalid-feedback").text(""); // Hapus pesan error
            });

            $(document).ready(function() {
                $(document).on("click", ".edit-permission", function() {
                    let permissionId = $(this).data("permission-id");
                    $(`.permission-text[data-permission-id='${permissionId}']`).addClass("d-none");
                    $(`.edit-input[data-permission-id='${permissionId}']`).removeClass("d-none");

                    // Ubah tombol
                    $(this).addClass("d-none");
                    $(`.save-permission[data-permission-id='${permissionId}']`).removeClass(
                        "d-none");
                    $(`.cancel-edit[data-permission-id='${permissionId}']`).removeClass("d-none");
                    $(`.delete-permission[data-permission-id='${permissionId}']`).addClass(
                        "d-none");
                });

                $(document).on("click", ".save-permission", function() {
                    let permissionId = $(this).data("permission-id");
                    let inputField = $(`.edit-input[data-permission-id='${permissionId}']`);
                    let errorContainer = inputField.siblings(".error-container");

                    // Reset error sebelum validasi baru
                    inputField.removeClass("is-invalid");
                    errorContainer.addClass("d-none").text("");

                    $.ajax({
                        url: "/permissions/update/" + permissionId,
                        type: "PUT",
                        data: {
                            name: inputField.val(),
                            _token: $('meta[name="csrf-token"]').attr("content"),
                        },
                        success: function(response) {
                            Toast.fire({
                                icon: "success",
                                title: "Permission Berhasil di Perbaruhi "
                            });
                            inputField.removeClass("is-invalid").addClass("is-valid");
                            setTimeout(() => inputField.removeClass("is-valid"), 2000);

                            setTimeout(() => $(
                                `.permission-text[data-permission-id='${permissionId}']`
                            ).removeClass("d-none"), 2000);
                            setTimeout(() => $(
                                    `.edit-input[data-permission-id='${permissionId}']`
                                )
                                .addClass("d-none"), 2000);

                            setTimeout(() => $(
                                `.edit-permission[data-permission-id='${permissionId}']`
                            ).removeClass("d-none"), 2000);
                            setTimeout(() => $(
                                `.save-permission[data-permission-id='${permissionId}']`
                            ).addClass("d-none"), 2000);


                            setTimeout(() => $(
                                `.cancel-edit[data-permission-id='${permissionId}']`
                            ).addClass("d-none"), 2000);
                            setTimeout(() => $(
                                `.delete-permission[data-permission-id='${permissionId}']`
                            ).removeClass("d-none"), 2000);
                            reloadSidebar();
                        },
                        error: function(xhr) {
                            if (xhr.status === 422) {
                                let errors = xhr.responseJSON.errors;
                                // console.log("Full Error Response:", xhr.responseJSON); // Debugging
                                if (errors.name) {
                                    inputField.addClass("is-invalid");
                                    errorContainer.text(errors.name[0]).removeClass(
                                        "d-none");
                                    // console.log("Error Message seharusnya terlihat:", errorContainer.is(":visible")); // Debugging
                                }
                            }
                        }
                    });
                });
                // Event: Klik Batal
                $(document).on("click", ".cancel-edit", function() {
                    let permissionId = $(this).data("permission-id");
                    var input = $(`.edit-input[data-permission-id='${permissionId}']`);
                    input.removeClass("is-invalid");
                    input.siblings(".invalid-feedback").text(""); // Hapus pesan error
                    // Kembalikan teks asli
                    let originalText = $(`.permission-text[data-permission-id='${permissionId}']`)
                        .text();
                    $(`.edit-input[data-permission-id='${permissionId}']`).val(originalText);

                    // Kembalikan tampilan teks
                    $(`.permission-text[data-permission-id='${permissionId}']`).removeClass(
                        "d-none");
                    $(`.edit-input[data-permission-id='${permissionId}']`).addClass("d-none");

                    // Kembalikan tombol
                    $(`.edit-permission[data-permission-id='${permissionId}']`).removeClass(
                        "d-none");
                    $(`.save-permission[data-permission-id='${permissionId}']`).addClass("d-none");
                    $(`.cancel-edit[data-permission-id='${permissionId}']`).addClass("d-none");
                    $(`.delete-permission[data-permission-id='${permissionId}']`).removeClass(
                        "d-none");
                });

                // Event: Klik Hapus
                // $(document).on("click", ".delete-permission", function() {
                //     let permissionId = $(this).data("permission-id");
                //     let button = $(this);
                //     Swal.fire({
                //         title: "Hapus Data?",
                //         text: "Data akan dihapus secara permanen!",
                //         icon: "warning",
                //         showCancelButton: true,
                //         confirmButtonColor: "#d33",
                //         cancelButtonColor: "#3085d6",
                //         confirmButtonText: "Ya, Hapus!",
                //         cancelButtonText: "Batal"
                //     }).then((result) => {
                //         if (result.isConfirmed) {
                //             $.ajax({
                //                 url: "/role-permissions/delete/" + permissionId,
                //                 type: "DELETE",
                //                 data: {
                //                     _token: $('meta[name="csrf-token"]').attr(
                //                         'content')
                //                 },
                //                 success: function(response) {
                //                     // button.closest('tr').remove();
                //                     // Swal.fire("Dihapus!", "Data telah dihapus.",
                //                     //     "success");


                //                 },
                //                 error: function() {
                //                     Swal.fire("Gagal!",
                //                         "Terjadi kesalahan saat menghapus data",
                //                         "error");
                //                 }
                //             });
                //         }
                //     });


                // });
            });

            $(document).ready(function() {
                $(document).on("click", ".edit-permission", function() {
                    let permissionId = $(this).data("permission-id");
                    $(`.permission-text[data-permission-id='${permissionId}']`).addClass("d-none");
                    $(`.edit-input[data-permission-id='${permissionId}']`).removeClass("d-none");

                    // Ubah tombol
                    $(this).addClass("d-none");
                    $(`.save-permission[data-permission-id='${permissionId}']`).removeClass(
                        "d-none");
                    $(`.cancel-edit[data-permission-id='${permissionId}']`).removeClass("d-none");
                    $(`.delete-permission[data-permission-id='${permissionId}']`).addClass(
                        "d-none");
                });

                $(document).on("click", ".save-permission", function() {
                    let permissionId = $(this).data("permission-id");
                    let inputField = $(`.edit-input[data-permission-id='${permissionId}']`);
                    let errorContainer = inputField.siblings(".error-container");

                    // Reset error sebelum validasi baru
                    inputField.removeClass("is-invalid");
                    errorContainer.addClass("d-none").text("");

                    $.ajax({
                        url: "/permissions/update/" + permissionId,
                        type: "PUT",
                        data: {
                            name: inputField.val(),
                            _token: $('meta[name="csrf-token"]').attr("content"),
                        },
                        success: function(response) {
                            console.log(response.data.name);

                            Toast.fire({
                                icon: "success",
                                title: "Permission Berhasil di Perbaruhi "
                            });

                            inputField.removeClass("is-invalid").addClass("is-valid");
                            setTimeout(() => inputField.removeClass("is-valid"), 2000);

                            $(`.permission-text[data-permission-id='${permissionId}']`)
                                .text(response.data.name);

                            setTimeout(() => $(
                                `.permission-text[data-permission-id='${permissionId}']`
                            ).removeClass("d-none"), 2000);
                            setTimeout(() => $(
                                    `.edit-input[data-permission-id='${permissionId}']`
                                )
                                .addClass("d-none"), 2000);

                            setTimeout(() => $(
                                `.edit-permission[data-permission-id='${permissionId}']`
                            ).removeClass("d-none"), 2000);
                            setTimeout(() => $(
                                `.save-permission[data-permission-id='${permissionId}']`
                            ).addClass("d-none"), 2000);


                            setTimeout(() => $(
                                `.cancel-edit[data-permission-id='${permissionId}']`
                            ).addClass("d-none"), 2000);
                            setTimeout(() => $(
                                `.delete-permission[data-permission-id='${permissionId}']`
                            ).removeClass("d-none"), 2000);
                        },
                        error: function(xhr) {
                            if (xhr.status === 422) {
                                let errors = xhr.responseJSON.errors;
                                // console.log("Full Error Response:", xhr.responseJSON); // Debugging
                                if (errors.name) {
                                    inputField.addClass("is-invalid");
                                    errorContainer.text(errors.name[0]).removeClass(
                                        "d-none");
                                    // console.log("Error Message seharusnya terlihat:", errorContainer.is(":visible")); // Debugging
                                }
                            }
                        }
                    });
                });
                // Event: Klik Batal
                $(document).on("click", ".cancel-edit", function() {
                    let permissionId = $(this).data("permission-id");
                    var input = $(`.edit-input[data-permission-id='${permissionId}']`);
                    input.removeClass("is-invalid");
                    input.siblings(".invalid-feedback").text(""); // Hapus pesan error
                    // Kembalikan teks asli
                    let originalText = $(`.permission-text[data-permission-id='${permissionId}']`)
                        .text();
                    $(`.edit-input[data-permission-id='${permissionId}']`).val(originalText);

                    // Kembalikan tampilan teks
                    $(`.permission-text[data-permission-id='${permissionId}']`).removeClass(
                        "d-none");
                    $(`.edit-input[data-permission-id='${permissionId}']`).addClass("d-none");

                    // Kembalikan tombol
                    $(`.edit-permission[data-permission-id='${permissionId}']`).removeClass(
                        "d-none");
                    $(`.save-permission[data-permission-id='${permissionId}']`).addClass("d-none");
                    $(`.cancel-edit[data-permission-id='${permissionId}']`).addClass("d-none");
                    $(`.delete-permission[data-permission-id='${permissionId}']`).removeClass(
                        "d-none");
                });

                // Event: Klik Hapus
                $(document).on("click", ".delete-permission", function() {
                    let permissionId = $(this).data("permission-id");
                    let button = $(this);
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
                                url: "/role-permissions/delete/" + permissionId,
                                type: "DELETE",
                                data: {
                                    _token: $('meta[name="csrf-token"]').attr(
                                        'content')
                                },
                                success: function(response) {
                                    button.closest('tr').remove();
                                    reloadSidebar();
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
            });

            $(document).ready(function() {
                $(document).on("click", ".edit-role", function() {
                    let roleId = $(this).data("role-id");
                    $(`.role-text[data-role-id='${roleId}']`).addClass("d-none");
                    $(`.edit-input[data-role-id='${roleId}']`).removeClass("d-none");

                    // Ubah tombol
                    $(this).addClass("d-none");
                    $(`.save-role[data-role-id='${roleId}']`).removeClass("d-none");
                    $(`.cancel-edit[data-role-id='${roleId}']`).removeClass("d-none");
                    $(`.delete-role[data-role-id='${roleId}']`).addClass("d-none");
                });

                $(document).on("click", ".save-role", function() {
                    let roleId = $(this).data("role-id");
                    let inputField = $(`.edit-input[data-role-id='${roleId}']`);

                    let errorContainer = inputField.siblings(".error-container");

                    // Reset error sebelum validasi baru
                    inputField.removeClass("is-invalid");
                    errorContainer.addClass("d-none").text("");

                    $.ajax({
                        url: "/role/update/" + roleId,
                        type: "PUT",
                        data: {
                            name: inputField.val(),
                            _token: $('meta[name="csrf-token"]').attr("content"),
                        },
                        success: function(response) {
                            Toast.fire({
                                icon: "success",
                                title: "Role Berhasil di Perbaruhi "
                            });

                            inputField.removeClass("is-invalid").addClass("is-valid");
                            setTimeout(() => inputField.removeClass("is-valid"), 2000);
                            $(`.role-text[data-role-id='${roleId}']`).text(response
                                .data);

                            setTimeout(() => $(
                                `.role-text[data-role-id='${roleId}']`
                            ).removeClass("d-none"), 2000);
                            setTimeout(() => $(
                                    `.edit-input[data-role-id='${roleId}']`)
                                .addClass("d-none"), 2000);

                            setTimeout(() => $(
                                `.edit-role[data-role-id='${roleId}']`
                            ).removeClass("d-none"), 2000);
                            setTimeout(() => $(
                                `.save-role[data-role-id='${roleId}']`
                            ).addClass("d-none"), 2000);


                            setTimeout(() => $(
                                `.cancel-edit[data-role-id='${roleId}']`
                            ).addClass("d-none"), 2000);
                            setTimeout(() => $(
                                `.delete-role[data-role-id='${roleId}']`
                            ).removeClass("d-none"), 2000);
                        },
                        error: function(xhr) {
                            if (xhr.status === 422) {
                                let errors = xhr.responseJSON.errors;
                                // console.log("Full Error Response:", xhr.responseJSON); // Debugging
                                if (errors.name) {
                                    inputField.addClass("is-invalid");
                                    errorContainer.text(errors.name[0]).removeClass(
                                        "d-none");
                                    // console.log("Error Message seharusnya terlihat:", errorContainer.is(":visible")); // Debugging
                                }
                            }
                        }
                    });
                });
                // Event: Klik Batal
                // $(document).on("click", ".cancel-edit", function() {
                //     let roleId = $(this).data("role-id");
                //     var input = $(`.edit-input[data-role-id='${roleId}']`);
                //     input.removeClass("is-invalid");
                //     input.siblings(".invalid-feedback").text(""); // Hapus pesan error
                //     // Kembalikan teks asli
                //     let originalText = $(`.role-text[data-role-id='${roleId}']`)
                //         .text();
                //     $(`.edit-input[data-role-id='${roleId}']`).val(originalText);

                //     // Kembalikan tampilan teks
                //     $(`.role-text[data-role-id='${roleId}']`).removeClass("d-none");
                //     $(`.edit-input[data-role-id='${roleId}']`).addClass("d-none");

                //     // Kembalikan tombol
                //     $(`.edit-role[data-role-id='${roleId}']`).removeClass("d-none");
                //     $(`.save-role[data-role-id='${roleId}']`).addClass("d-none");
                //     $(`.cancel-edit[data-role-id='${roleId}']`).addClass("d-none");
                //     $(`.delete-role[data-role-id='${roleId}']`).removeClass("d-none");
                // });

                // Event: Klik Hapus
                $(document).on("click", ".delete-role", function() {
                    let roleId = $(this).data("role-id");
                    let button = $(this);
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
                                url: "/role-roles/delete/" + roleId,
                                type: "DELETE",
                                data: {
                                    _token: $('meta[name="csrf-token"]').attr(
                                        'content')
                                },
                                success: function(response) {
                                    button.closest('tr').remove();
                                    Swal.fire("Dihapus!", "Data telah dihapus.",
                                        "success");
                                    loadRolesPermissions();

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
            });

            loadRolesPermissions();
        });
    </script>
@endsection
