@extends('layouts_frontend.app_frontend')

@section('content')
    <div class="container" style="margin-top: 60px;">
        <!-- Agama Chart Section -->
        <div class="row text-center" style="margin-bottom: 60px;">
            <div class="col-md-6">
                <h4>Data Pekerjaan</h4>
                <canvas id="jobChart" style="height:1000px;"></canvas>
            </div>
            <div class="col-md-6">
                <table class="table table-bordered" id="pekerjaanTable">
                    <thead>
                        <tr>
                            <th>Agama</th>
                            <th>Jumlah</th>
                        </tr>
                    </thead>
                    <tbody>

                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const pekerjaanData = @json($data);
        console.log(pekerjaanData);

        const pekerjaanCount = pekerjaanData.reduce((acc, item) => {
            const ag = item.pekerjaan.trim().toLowerCase();
            acc[ag] = (acc[ag] || 0) + 1;
            return acc;
        }, {});

        const pekerjaanTableBody = document.querySelector('#pekerjaanTable tbody');
        pekerjaanTableBody.innerHTML = '';
        let total = 0;

        for (const [pekerjaan, jumlah] of Object.entries(pekerjaanCount)) {
            const row = `
        <tr>
          <td>${pekerjaan.charAt(0).toUpperCase() + pekerjaan.slice(1).toLowerCase()}</td>
            <td>${jumlah}</td>
        </tr>
     `;
            pekerjaanTableBody.innerHTML += row;
            total += jumlah;
        }
        const totalRow = `
                <tr>
                    <th>Total</th>
                    <th>${total}</th>
                </tr>
            `;
        pekerjaanTableBody.innerHTML += totalRow;


        const pekerjaanLabels = Object.keys(pekerjaanCount);
        const banyakPekerjaan = pekerjaanLabels.length;
        const pekerjaanValues = Object.values(pekerjaanCount);


        function generateRandomColors(count) {
            const colors = [];
            for (let i = 0; i < count; i++) {
                const color = '#' + Math.floor(Math.random() * 16777215).toString(16).padStart(6, '0');
                colors.push(color);
            }
            return colors;
        }

        const pekerjaanColor = generateRandomColors(banyakPekerjaan);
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
            renderChart("jobChart", pekerjaanLabels, pekerjaanValues, pekerjaanColor);


            // You can add more chart renders for other statistics like Pendidikan, Pekerjaan, etc.
        });
    </script>
@endsection
