@extends('templates.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Welcome Banner -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-3-strong" style="background: linear-gradient(135deg, #00c6ff, #0072ff); border: none;">
                <div class="card-body text-white p-4">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2 class="mb-2 fw-bold">Dashboard Admin <i class="fa-solid fa-user-tie ms-2"></i></h2>
                            <p class="mb-0 opacity-75">Analisis data pembuatan quiz</p>
                        </div>
                        <div class="col-md-4 text-md-end d-none d-md-block">
                            <i class="fas fa-chart-bar fa-4x opacity-25"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart Section -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-2-strong">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold"><i class="fas fa-chart-bar me-2 text-primary"></i> Data Pembuatan Quiz</h5>
                </div>
                <div class="card-body">
                    <div style="height: 400px;">
                        <canvas id="chartCanvas"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        border-radius: 12px;
    }
</style>
@endsection

@push('script')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        initChart();
    });

    function initChart() {
        const canvas = document.getElementById('chartCanvas');
        if (!canvas) {
            console.error('Canvas element not found');
            return;
        }

        // Coba ambil data dari API
        fetch("{{ route('admin.results.chart') }}")
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                console.log('Data from API:', data);
                createChart(canvas, data.labels || [], data.data || []);
            })
            .catch(error => {
                console.error('Error fetching chart data:', error);
                // Gunakan data demo jika API error
                useDemoData(canvas);
            });
    }

    function createChart(canvas, labels, data) {
        // Hancurkan chart sebelumnya jika ada
        if (window.chartInstance) {
            window.chartInstance.destroy();
        }

        window.chartInstance = new Chart(canvas, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Jumlah Quiz Dibuat',
                    data: data,
                    backgroundColor: '#00c6ff',
                    borderColor: '#0072ff',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }

    function useDemoData(canvas) {
        const labels = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni'];
        const data = [15, 22, 18, 25, 30, 28];

        createChart(canvas, labels, data);

        // Tampilkan pesan warning
        const cardBody = canvas.closest('.card-body');
        if (cardBody) {
            const warning = document.createElement('div');
            warning.className = 'alert alert-warning mt-3';
            warning.innerHTML = '<i class="fas fa-exclamation-triangle me-2"></i>Menampilkan data demo karena server tidak merespons.';
            cardBody.appendChild(warning);
        }
    }
</script>
@endpush
