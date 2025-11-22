@extends('layouts_frontend.app_frontend')

@section('content')
    <div class="container" style="margin-top: 60px;">
        <!-- Agama Chart Section -->
        <div class="row text-center" style="margin-bottom: 60px;">
            <div class="col-md-6">
                <h4>Pendidikan dalam Kartu Keluarga</h4>
                <canvas id="kkChart" height="100"></canvas>
            </div>
            <div class="col-md-6">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Tingkat Pendidikan (KK)</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>SD</td>
                            <td>60</td>
                        </tr>
                        <tr>
                            <td>SMP</td>
                            <td>55</td>
                        </tr>
                        <tr>
                            <td>SMA</td>
                            <td>65</td>
                        </tr>
                        <tr>
                            <td>Sarjana</td>
                            <td>20</td>
                        </tr>
                        <tr>
                            <th>Total</th>
                            <th>{{ 60 + 55 + 65 + 20 }}</th>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // Function to render charts
        const renderChart = (ctxId, labels, data, colors) => {
            new Chart(document.getElementById(ctxId), {
                type: 'pie', // You can change this to 'bar', 'line', etc. based on your needs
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

        // Initialize charts after DOM content is loaded
        document.addEventListener("DOMContentLoaded", function() {
            renderChart("kkChart", ["SD", "SMP", "SMA", "Sarjana"], [60, 55, 65, 20], ["#16a085", "#27ae60",
                "#2980b9", "#8e44ad"
            ]);
        });
    </script>
@endsection
