@extends('layouts_frontend.app_frontend')

@php
   $data = DB::table('periods as p')
            ->join('apbdes_items as i', 'p.id', '=', 'i.period_id')
            ->join('apbdesa_categories as c', 'i.category_id', '=', 'c.id')
            ->select(
                'p.id as period_id',
                'p.year',
                DB::raw('SUM(CASE WHEN c.type = "pendapatan" THEN CAST(i.realized_amount AS DECIMAL(15,2)) ELSE 0 END) as total_income'),
                DB::raw('SUM(CASE WHEN c.type = "belanja" THEN CAST(i.realized_amount AS DECIMAL(15,2)) ELSE 0 END) as total_expense'),
                DB::raw('
                    SUM(CASE WHEN c.type = "pendapatan" THEN CAST(i.realized_amount AS DECIMAL(15,2)) ELSE 0 END) -
                    SUM(CASE WHEN c.type = "belanja" THEN CAST(i.realized_amount AS DECIMAL(15,2)) ELSE 0 END) as saldo_akhir
                ')
            )
            ->groupBy('p.id', 'p.year')
            ->orderBy('p.year', 'desc')
            ->get();
@endphp

<style>
    .page-header {
        text-align: center;
        padding: 40px 0;
        background-color: #f8f9fa;
        margin-bottom: 40px;
    }

    .page-header h1 {
        font-size: 36px;
        font-weight: 700;
        color: #333;
    }
</style>

@section('content')
    <div class="courses_section courses-fullwidth">
        <div class="container">
            <div class="page-header">
                <h1>APBdesa</h1>
                <p>Berikut APBdesa Desa Kami.</p>
            </div>

            <div class="row">
                <div class="col-xs-12 courses_right">

                    <div class="courses">
                        <div id="data-table">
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

                    </div><!--End courses-->
                   
                </div>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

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
@endsection
