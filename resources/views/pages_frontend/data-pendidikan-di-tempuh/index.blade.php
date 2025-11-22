@extends('layouts_frontend.app_frontend')

@section('content')
    <div class="container" style="margin-top: 60px;">
        <!-- Agama Chart Section -->
        <div class="row text-center" style="margin-bottom: 60px;">
            <div class="col-md-6">
                <h4>Pendidikan yang Ditempuh</h4>
                <canvas id="pendidikanChart" height="100"></canvas>
            </div>
            <div class="col-md-6">
                <table class="table table-bordered" id="pendidikanTmphTable">
                    <thead>
                        <tr>
                            <th>Tingkat Pendidikan</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>SD</td>
                            <td>50</td>
                        </tr>
                        <tr>
                            <td>SMP</td>
                            <td>40</td>
                        </tr>
                        <tr>
                            <td>SMA</td>
                            <td>70</td>
                        </tr>
                        <tr>
                            <td>Diploma</td>
                            <td>15</td>
                        </tr>
                        <tr>
                            <td>Sarjana</td>
                            <td>30</td>
                        </tr>
                        <tr>
                            <th>Total</th>
                            <th>{{ 50 + 40 + 70 + 15 + 30 }}</th>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const pendidikanTmphData = @json($data);
        console.log(pendidikanTmphData);

        const pendidikanTmphCount = pendidikanTmphData.reduce((acc, item) => {
            const ag = item.pendidikan.trim().toLowerCase();
            acc[ag] = (acc[ag] || 0) + 1;
            return acc;
        }, {});

        const pendidikanTmphTableBody = document.querySelector('#pendidikanTmphTable tbody');
        pendidikanTmphTableBody.innerHTML = '';
        let total = 0;

        for (const [pendidikanTmph, jumlah] of Object.entries(pendidikanTmphCount)) {
            const row = `
        <tr>
          <td>${pendidikanTmph.charAt(0).toUpperCase() + pendidikanTmph.slice(1).toLowerCase()}</td>
            <td>${jumlah}</td>
        </tr>
     `;
            pendidikanTmphTableBody.innerHTML += row;
            total += jumlah;
        }
        const totalRow = `
                <tr>
                    <th>Total</th>
                    <th>${total}</th>
                </tr>
            `;
        pendidikanTmphTableBody.innerHTML += totalRow;


        const pendidikanTmphLabels = Object.keys(pendidikanTmphCount);
        const pendidikanTmphValues = Object.values(pendidikanTmphCount);
        const pendidikanTmphColor = ["#f39c12", "#3498db", "#9b59b6", "#1abc9c", "#e74c3c"];

        console.log(pendidikanTmphLabels, pendidikanTmphValues);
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
            // Render Gender Chart
            // Render Religion Chart
            renderChart("pendidikanChart", pendidikanTmphLabels, pendidikanTmphValues, pendidikanTmphColor);
            // You can add more chart renders for other statistics like Pendidikan, Pekerjaan, etc.
        });
    </script>
@endsection
