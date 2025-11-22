@extends('layouts_frontend.app_frontend')
@php
    $data = DB::table('penduduk')
        ->select(
            'dusun',
            DB::raw('COUNT(DISTINCT no_kk) as jumlah_kk'),
            DB::raw("SUM(CASE WHEN jenis_kelamin = 'Laki-laki' THEN 1 ELSE 0 END) as jumlah_laki"),
            DB::raw("SUM(CASE WHEN jenis_kelamin = 'Perempuan' THEN 1 ELSE 0 END) as jumlah_perempuan"),
        )
        ->groupBy('dusun')
        ->get();
    // dd($data);
    $total = DB::table('penduduk')
        ->selectRaw(
            "
        COUNT(DISTINCT no_kk) as total_kk,
        SUM(CASE WHEN jenis_kelamin = 'Laki-laki' THEN 1 ELSE 0 END) as total_laki,
        SUM(CASE WHEN jenis_kelamin = 'Perempuan' THEN 1 ELSE 0 END) as total_perempuan
    ",
        )
        ->first();

@endphp
@section('content')
    <div class="container" style="margin-top: 60px;">
        <!-- Agama Chart Section -->
        <div class="row text-center" style="margin-bottom: 60px;">
            <div class="col-md-6">
                <div style="height: 700px; width: 400px;">
                    <h4>Data Wilayah Administratif</h4>
                    <br>
                    <h3>Distribusi KK per Dusun</h3>
                    <canvas id="kkChart" width="400" height="400"></canvas>

                    <h3>Distribusi Laki-laki per Dusun</h3>
                    <canvas id="lakiChart" width="400" height="400"></canvas>

                    <h3>Distribusi Perempuan per Dusun</h3>
                    <canvas id="perempuanChart" width="400" height="400"></canvas>
                </div>

            </div>
            <div class="col-md-6">
                <table class="table table-bordered" id="kewargaNegaraanTable">
                    <thead>
                        <tr>
                            <th style="text-align: center">kewarga Negaraan</th>
                            <th style="text-align: center">Jumlah</th>
                            <th style="text-align: center">Laki - laki</th>
                            <th style="text-align: center">Perempuan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $row)
                            <tr>
                                <td>{{ $row->dusun }}</td>
                                <td>{{ $row->jumlah_kk }}</td>
                                <td>{{ $row->jumlah_laki }}</td>
                                <td>{{ $row->jumlah_perempuan }}</td>
                            </tr>
                        @endforeach
                        <tr style="font-weight: bold; background-color: #eee;">
                            <td>Total</td>
                            <td>{{ $total->total_kk }}</td>
                            <td>{{ $total->total_laki }}</td>
                            <td>{{ $total->total_perempuan }}</td>
                        </tr>
                    </tbody>

                </table>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

   <script>
    const dataFromLaravel = @json($data);

    const labels = dataFromLaravel.map(item => item.dusun);
    const jumlahKK = dataFromLaravel.map(item => item.jumlah_kk);
    const jumlahLaki = dataFromLaravel.map(item => item.jumlah_laki);
    const jumlahPerempuan = dataFromLaravel.map(item => item.jumlah_perempuan);

    const backgroundColors = [
        '#FF6384', '#36A2EB', '#FFCE56', '#8BC34A', '#FF9800', '#9C27B0', '#03A9F4'
    ];

    const makePieChart = (ctxId, data, label) => {
        new Chart(document.getElementById(ctxId), {
            type: 'pie',
            data: {
                labels: labels,
                datasets: [{
                    label: label,
                    data: data,
                    backgroundColor: backgroundColors,
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'right'
                    }
                }
            }
        });
    }

    makePieChart('kkChart', jumlahKK, 'Jumlah KK');
    makePieChart('lakiChart', jumlahLaki, 'Jumlah Laki-laki');
    makePieChart('perempuanChart', jumlahPerempuan, 'Jumlah Perempuan');
</script>
@endsection
