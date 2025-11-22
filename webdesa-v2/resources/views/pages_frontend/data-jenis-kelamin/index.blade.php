@extends('layouts_frontend.app_frontend')

@section('content')
    <div class="container" style="margin-top: 60px;">
        <div class="row text-center">
            <div class="col-md-8 col-md-offset-2">
                <h3 class="section-title">Statistik Masyarakat</h3>
                <p class="text-muted">Berdasarkan Data Sosial & Demografis</p>
            </div>
        </div>

        {{-- JENIS KELAMIN --}}
        <div class="row text-center">
            <div class="col-md-6">
                <h4>Jenis Kelamin</h4>
                <canvas id="genderChart" height="100"></canvas>
            </div>
            <div class="col-md-6">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Jenis Kelamin</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Laki-laki</td>
                            <td id="laki-laki">120</td>
                        </tr>
                        <tr>
                            <td>Perempuan</td>
                            <td id="perempuan"></td>
                        </tr>
                        <tr>
                            <th>Total</th>
                            <th id="total"></th>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const genderData = @json($data);
        const genderCount = genderData.reduce((acc, item) => {
            const jk = item.jenis_kelamin;
            acc[jk] = (acc[jk] || 0) + 1;
            return acc;
        }, {});


        const labels = Object.keys(genderCount); // ['Laki-laki', 'Perempuan']
        const data = Object.values(genderCount); // [jumlah_laki, jumlah_perempuan]
        const colors = ['#3498db', '#e74c3c']; // Atur sesuai urutan label
        // console.log(data);

        $('#laki-laki').text(data[1]);
        $('#perempuan').text(data[0]);
        $('#total').text(data[0] + data[1]);

        const renderChart = (ctxId, labels, data, colors) => {
            new Chart(document.getElementById(ctxId), {
                type: 'pie',
                data: {
                    labels: labels,
                    datasets: [{
                        data: data,
                        backgroundColor: colors,
                        hoverOffset: 8
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const value = context.raw;
                                    const percentage = ((value / total) * 100).toFixed(2);
                                    return `${context.label}: ${value} orang (${percentage}%)`;
                                }
                            }
                        }
                    }
                }
            });
        };

        document.addEventListener("DOMContentLoaded", function() {
            renderChart("genderChart", labels, data, colors);
        });
    </script>
@endsection
