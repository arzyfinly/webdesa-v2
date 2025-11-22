@extends('layouts.app')
@section('content')
    @php

    @endphp
    <div class="content-inner pb-0 container-fluid" id="page_layout">
        <div class="row">
            <div class="col-sm-12" id="form-data" style="display: none;">
                <div class="card">
                    <div class="card-header">
                        <h3>Tambah Data APBdesa Ringkasan Pendapatan </h3>
                    </div>
                    <div class="card-body">
                        <form id="itemsForm">
                            <div class="form-group row">
                                <label for="category_id" class="col-sm-2 col-form-label">Kategori</label>
                                <div class="col-sm-10">
                                    <select name="category_id" id="category_id" class="form-control">
                                        <option value="">Pilih Kategori</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->type }} -
                                                {{ $category->name }} </option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback">Kategori wajib dipilih.</div>
                                </div>
                            </div>

                            <div class="form-group row">
                                <label for="period_id" class="col-sm-2 col-form-label" id="periodLabel">Tahun
                                    Periode</label>

                                <!-- Dropdown & Input Tahun -->
                                <div class="col-sm-6">
                                    <select name="period_id" id="period_id" class="form-control">
                                        @if ($periods != null)
                                            <option disabled selected>-- Pilih Periode -- </option>
                                        @endif
                                        @forelse ($periods as $period)
                                            <option value="{{ $period->id }}">{{ $period->year }}</option>
                                        @empty
                                            <option selected disabled>-- Tidak Ada Periode --</option>
                                        @endforelse
                                    </select>

                                    <select name="period_id" id="deletePeriodData" class="form-control d-none">
                                        @if ($periods != null)
                                            <option disabled selected>-- Pilih Periode yang ingin di Hapus -- </option>
                                        @endif
                                        @forelse ($periods as $period)
                                            <option value="{{ $period->id }}">{{ $period->year }}</option>
                                        @empty
                                            <option selected disabled>-- Tidak Ada Periode --</option>
                                        @endforelse
                                    </select>

                                    <!-- Input tahun baru (disembunyikan) -->
                                    <div class="mt-2 d-none" id="inputPeriodWrapper">
                                        <input type="text" class="form-control" id="tmb-period"
                                            placeholder="Contoh: 2025">
                                        <div class="invalid-feedback">Periode wajib diisi.</div>
                                    </div>

                                    <div class="invalid-feedback">Periode wajib dipilih.</div>
                                </div>

                                <!-- Tombol -->
                                <div class="col-sm-4 d-flex align-items-start gap-2 flex-wrap">
                                    <button class="btn btn-primary" type="button" id="addPeriod">+ Tambah Periode</button>
                                    <button class="btn btn-danger" type="button" id="deletePeriod"><i
                                            class="bi bi-trash"></i></button>
                                    <button class="btn btn-success d-none" type="button" id="savePeriod">✔ Simpan</button>
                                    <button class="btn btn-secondary d-none" type="button" id="cancelPeriod">X
                                        Batal</button>

                                    <button class="btn btn-secondary d-none" type="button" id="kembali">Kembali</button>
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
                            <h4 class="card-title mb-3">Ringkasan Keuangan Desa</h4>
                        </div>
                    </div>
                    <div class="container">

                        <!-- resources/views/your-view.blade.php -->
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Periode</th>
                                    <th>Total Pendapatan</th>
                                    <th>Total Pengeluaran</th>
                                    <th>Saldo Akhir</th>
                                    <th>Rincian</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $row)
                                    <tr>
                                        <td>{{ $row->year }}</td>
                                        <td>Rp {{ number_format($row->total_income, 0, ',', '.') }}</td>
                                        <td>Rp {{ number_format($row->total_expense, 0, ',', '.') }}</td>
                                        <td>Rp {{ number_format($row->saldo_akhir, 0, ',', '.') }}</td>
                                        <td>
                                            <!-- Tombol untuk menampilkan rincian -->
                                            <button class="btn btn-info"
                                                onclick="toggleDetails({{ $row->period_id }})">Lihat Rincian</button>
                                        </td>
                                    </tr>

                                    <!-- Baris untuk menampilkan rincian pendapatan dan pengeluaran -->
                                    <tr id="details-{{ $row->period_id }}" class="details-row" style="display:none;">
                                        <td colspan="5">
                                            <div>
                                                <h5>Rincian Pendapatan</h5>
                                                <ul id="income-details-{{ $row->period_id }}"></ul>
                                            </div>
                                            <div>
                                                <h5>Rincian Pengeluaran</h5>
                                                <ul id="expense-details-{{ $row->period_id }}"></ul>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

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

<script>
    // Fungsi untuk toggle rincian (menampilkan atau menyembunyikan)
    function toggleDetails(periodId) {
        // Ambil elemen baris rincian berdasarkan period_id
        let detailsRow = document.getElementById('details-' + periodId);
        
        // Jika rincian tersembunyi, tampilkan rincian
        if (detailsRow.style.display === 'none') {
            fetchDetails(periodId);
            detailsRow.style.display = 'table-row'; // Tampilkan baris rincian
        } else {
            // Jika rincian sudah ditampilkan, sembunyikan
            detailsRow.style.display = 'none';
        }
    }

    // Fungsi untuk mengambil rincian menggunakan Ajax
    function fetchDetails(periodId) {
        // Menggunakan Ajax untuk mendapatkan rincian pendapatan dan pengeluaran
        $.ajax({
            url: '/get-details/' + periodId,  // Arahkan ke route yang baru dibuat
            method: 'GET',
            success: function(response) {
                let incomeDetails = '';
                let expenseDetails = '';

                // Pisahkan rincian pendapatan dan pengeluaran
                response.forEach(function(detail) {
                    if (detail.type === 'pendapatan') {
                        incomeDetails += `
                            <li>
                                ${detail.name} - Rp ${number_format(detail.realized_amount, 0, ',', '.')}
                            </li>
                        `;
                    } else if (detail.type === 'belanja') {
                        expenseDetails += `
                            <li>
                                ${detail.name} - Rp ${number_format(detail.realized_amount, 0, ',', '.')}
                            </li>
                        `;
                    }
                });

                // Masukkan rincian pendapatan dan pengeluaran ke dalam tabel
                $('#income-details-' + periodId).html(incomeDetails);
                $('#expense-details-' + periodId).html(expenseDetails);
            },
            error: function(xhr, status, error) {
                alert('Terjadi kesalahan saat mengambil data rincian');
            }
        });
    }

    // Fungsi untuk format angka ke format mata uang
    function number_format(number, decimals, dec_point, thousands_sep) {
        number = (number + '').replace(/[^0-9+\-Ee.]/g, '');
        var n = !isFinite(+number) ? 0 : +number,
            prec = !isFinite(+decimals) ? 0 : Math.abs(decimals),
            sep = (typeof thousands_sep === 'undefined') ? ',' : thousands_sep,
            dec = (typeof dec_point === 'undefined') ? '.' : dec_point,
            s = '',
            toFixedFix = function (n, prec) {
                var k = Math.pow(10, prec);
                return '' + Math.round(n * k) / k;
            };
        s = (prec ? toFixedFix(n, prec) : '' + Math.round(n)).split('.');
        if (s[0].length > 3) {
            s[0] = s[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, sep);
        }
        if ((s[1] || '').length < prec) {
            s[1] = s[1] || '';
            s[1] += new Array(prec - s[1].length + 1).join('0');
        }
        return s.join(dec);
    }
</script>

    <script>
        $(document).ready(function() {
            // Tampilkan input
            $('#addPeriod').click(function() {
                $('#inputPeriodWrapper').removeClass('d-none');
                $('#savePeriod').removeClass('d-none');
                $('#cancelPeriod').removeClass('d-none');
                $('#addPeriod').addClass('d-none');
                $('#deletePeriod').addClass('d-none');
            });


            $('#deletePeriod').click(function() {
                $('#deletePeriodData').removeClass('d-none');
                $('#deletePeriod').addClass('d-none');
                $('#period_id').addClass('d-none');
                $('#periodLabel').text('Hapus Periode');
                $('#addPeriod').addClass('d-none');
                $('#kembali').removeClass('d-none');
            });

            // delete kembali
            $('#kembali').click(function() {
                $('#addPeriod').removeClass('d-none');
                $('#period_id').removeClass('d-none');
                $('#deletePeriodData').addClass('d-none');
                $('#deletePeriodData').prop('selectedIndex', 0);
                $('#period_id').prop('selectedIndex', 0);
                $('#deletePeriod').removeClass('d-none');
                $('#periodLabel').text('Tahun Periode');
                $('#kembali').addClass('d-none');
            });


            $('#cancelPeriod').click(function() {
                $('#inputPeriodWrapper').addClass('d-none');
                $('#savePeriod').addClass('d-none');
                $('#cancelPeriod').addClass('d-none');
                $('#addPeriod').removeClass('d-none');
                $('#deletePeriod').removeClass('d-none');
                $('#period_id').prop('selectedIndex', 0);
                $('#deletePeriodData').prop('selectedIndex', 0);

            });

            // Simpan via AJAX
            $('#savePeriod').click(function() {
                let tahun = $('#tmb-period').val();

                if (!tahun) {
                    $('#tmb-period').addClass('is-invalid');
                    return;
                }

                $.ajax({
                    url: "{{ route('periods.store') }}", // sesuaikan dengan route-mu
                    method: 'POST',
                    data: {
                        year: tahun,
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        if (response.success) {
                            // Tambah ke select
                            $('#period_id').append(
                                `<option value="${response.data.id}" selected>${response.data.year}</option>`
                            );
                            $('#tmb-period').val('');
                            $('#inputPeriodWrapper').addClass('d-none');
                            $('#savePeriod').addClass('d-none');
                            $('#addPeriod').removeClass('d-none');
                        } else {
                            alert('Gagal menyimpan data.');
                        }
                    },
                    error: function(xhr) {
                        alert('Terjadi kesalahan: ' + xhr.responseText);
                    }
                });
            });

            $('#deletePeriodData').change(function() {
                const selectedPeriodId = $(this).val();
                if (selectedPeriodId) {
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
                                    Swal.fire("Dihapus!", "Data telah dihapus.",
                                        "success");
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
                }
            });
        });



        function formatRupiah(angka, prefix = 'Rp ') {
            let number_string = angka.replace(/[^,\d]/g, '').toString(),
                split = number_string.split(','),
                sisa = split[0].length % 3,
                rupiah = split[0].substr(0, sisa),
                ribuan = split[0].substr(sisa).match(/\d{3}/gi);

            if (ribuan) {
                let separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }

            rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
            return prefix + rupiah;
        }

        document.querySelectorAll('#planned_amount, #realized_amount').forEach(function(input) {
            input.addEventListener('keyup', function(e) {
                input.value = formatRupiah(this.value);
            });
        });
    </script>

    <script>
        function generateSlug(text) {
            return text
                .toString()
                .toLowerCase() // huruf kecil
                .trim()
                .replace(/[^a-z0-9\s-]/g, '') // hapus karakter spesial
                .replace(/\s+/g, '-') // spasi jadi strip
                .replace(/-+/g, '-'); // hilangkan strip ganda
        }

        $('#name').on('input', function() {
            let nama = $(this).val();
            let slug = generateSlug(nama);
            $('#auto-complate-text').val(slug);
        });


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
                    $('#tambah-data').text('- Data APBdesa Ringkasan Pendapatan');

                } else {
                    $('#tambah-data').text('+ Data APBdesa Ringkasan Pendapatan');
                    $(".form-control, .form-select").removeClass("is-invalid");
                    $(".invalid-feedback").text("");
                }
            });

            $('#itemsForm').submit(function(e) {
                e.preventDefault();

                let formData = new FormData(this);
                $('.form-control').removeClass('is-invalid');
                $('.invalid-feedback').hide();

                $.ajax({
                    type: "POST",
                    url: "{{ route('apbdes_items.store') }}", // Ganti sesuai route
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
                            $('#itemsForm')[0].reset();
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


            $(".delete-category", 'click', function() {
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
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('getApbdesItems') }}",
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
                        data: 'category.name',
                        name: 'category.name',
                        render: function(data, type, row) {
                            return `
                    <span class="text-category" data-id="${row.id}">${data}</span>
                    <input type="text" class="form-control input-category d-none" data-id="${row.id}" value="${data}">
                `;
                        }
                    },
                    {
                        data: 'name',
                        name: 'name',
                        render: function(data, type, row) {
                            return `
                    <span class="text-item" data-id="${row.id}">${data}</span>
                    <input type="text" class="form-control input-item d-none" data-id="${row.id}" value="${data}">
                `;
                        }
                    },
                    {
                        data: 'planned_amount',
                        name: 'planned_amount',
                        render: function(data, type, row) {
                            return `
                    <span class="text-planned_amount" data-id="${row.id}">${data}</span>
                    <input planned_amount="text" class="form-control input-planned_amount d-none" data-id="${row.id}" value="${data}">
                `;
                        }
                    },
                    {
                        data: 'realized_amount',
                        name: 'realized_amount',
                        render: function(data, type, row) {
                            return `
                    <span class="text-realized_amount" data-id="${row.id}">${data}</span>
                    <input type="text" class="form-control input-realized_amount d-none" data-id="${row.id}" value="${data}">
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
                                <button class="btn btn-sm btn-warning edit-item" data-id="${row.id}"><i class="bi bi-pencil"></i></button>
                                <button class="btn btn-sm btn-success save-item d-none" data-id="${row.id}">Save</button>
                                <button class="btn btn-sm btn-secondary cancel-item d-none" data-id="${row.id}">❌</button>
                                <button class="btn btn-sm btn-danger delete-item" data-id="${row.id}"><i class="bi bi-trash"></i></button>
                `;
                        }
                    }
                ]
            });
        });
    </script>
@endsection
