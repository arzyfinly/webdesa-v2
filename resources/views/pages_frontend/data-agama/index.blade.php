@extends('layouts_frontend.app_frontend')

@section('content')
    <div class="container" style="margin-top: 60px;">
        <!-- Agama Chart Section -->
        <div class="row text-center" style="margin-bottom: 60px;">
            <div class="col-md-6">
                <h4>Agama</h4>
                <canvas id="religionChart" height="200"></canvas>
            </div>
            <div class="col-md-6">
                <table class="table table-bordered" id="agamaTable">
                    <thead>
                        <tr>
                            <th>Agama</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Islam</td>
                            <td>180</td>
                        </tr>
                        <tr>
                            <td>Kristen</td>
                            <td>10</td>
                        </tr>
                        <tr>
                            <td>Katolik</td>
                            <td>5</td>
                        </tr>
                        <tr>
                            <td>Hindu</td>
                            <td>3</td>
                        </tr>
                        <tr>
                            <td>Buddha</td>
                            <td>2</td>
                        </tr>
                        <tr>
                            <th>Total</th>
                            <th>{{ 180 + 10 + 5 + 3 + 2 }}</th>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const agamaData = @json($data);
        const agamaCount = agamaData.reduce((acc, item) => {
            const ag = item.agama.trim().toLowerCase();
            acc[ag] = (acc[ag] || 0) + 1;
            return acc;
        }, {});

        const agamaTableBody = document.querySelector('#agamaTable tbody');
        agamaTableBody.innerHTML = '';
        let total = 0;

        for (const [agama, jumlah] of Object.entries(agamaCount)) {
            const row = `
        <tr>
          <td>${agama.charAt(0).toUpperCase() + agama.slice(1).toLowerCase()}</td>
            <td>${jumlah}</td>
        </tr>
     `;
            agamaTableBody.innerHTML += row;
            total += jumlah;
        }
        const totalRow = `
                <tr>
                    <th>Total</th>
                    <th>${total}</th>
                </tr>
            `;
        agamaTableBody.innerHTML += totalRow;


        const agamaLabels = Object.keys(agamaCount);
        const agamaValues = Object.values(agamaCount);
        const agamaColor = ["#f39c12", "#3498db", "#9b59b6", "#1abc9c", "#e74c3c"];


        // const colors = ['#3498db', '#e74c3c']; // Atur sesuai urutan label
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
            // Render Gender Chart
            // Render Religion Chart
            renderChart("religionChart", agamaLabels, agamaValues, agamaColor);

            // You can add more chart renders for other statistics like Pendidikan, Pekerjaan, etc.
        });
    </script>
@endsection
