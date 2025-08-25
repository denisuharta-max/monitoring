<?php
// Tidak ada PHP yang dibutuhkan di sini lagi, tapi file boleh tetap .php
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Grafik Parameter Cesium Clock 1 & 2</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f0f2f5; }
        .main-container { padding: 20px; }
        .chart-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(450px, 1fr)); gap: 20px; }
        .chart-container { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        .header { padding: 20px; text-align: center; }
        .header h1, .header h2 { margin: 10px 0; color: #333; }
        .header h2 { border-top: 1px solid #ddd; padding-top: 20px; margin-top: 40px; }
    </style>
</head>
<body>
    <div class="main-container">
        <div class="header">
            <h1>Grafik Parameter Primary Frequency Standard Clock</h1>
        </div>

        <div class="header">
            <h2>CESIUM CLOCK 1</h2>
        </div>
        <div class="chart-grid">
            <div class="chart-container"> <p>Ion Pump (µ)</p> <canvas id="c1_ionPumpChart"></canvas> </div>
            <div class="chart-container"> <p>OSC</p> <canvas id="c1_oscChart"></canvas> </div>
            <div class="chart-container"> <p>C-Field Current (mA)</p> <canvas id="c1_cFieldChart"></canvas> </div>
            <div class="chart-container"> <p>Electron Multiplier (v)</p> <canvas id="c1_electronMultiplierChart"></canvas> </div>
            <div class="chart-container"> <p>Cesium Beam Tube (CBT)</p> <canvas id="c1_cbtChart"></canvas> </div>
            <div class="chart-container"> <p>Osc Frequency Control (%)</p> <canvas id="c1_oscFreqChart"></canvas> </div>
            <div class="chart-container"> <p>RF Amplitudo</p> <canvas id="c1_rfAmpChart"></canvas> </div>
            <div class="chart-container"> <p>Signal Gain (%)</p> <canvas id="c1_signalGainChart"></canvas> </div>
        </div>

        <div class="header">
            <h2>CESIUM CLOCK 2</h2>
        </div>
        <div class="chart-grid">
            <div class="chart-container"> <p>Ion Pump (µ)</p> <canvas id="c2_ionPumpChart"></canvas> </div>
            <div class="chart-container"> <p>OSC</p> <canvas id="c2_oscChart"></canvas> </div>
            <div class="chart-container"> <p>C-Field Current (mA)</p> <canvas id="c2_cFieldChart"></canvas> </div>
            <div class="chart-container"> <p>Electron Multiplier (v)</p> <canvas id="c2_electronMultiplierChart"></canvas> </div>
            <div class="chart-container"> <p>Cesium Beam Tube (CBT)</p> <canvas id="c2_cbtChart"></canvas> </div>
            <div class="chart-container"> <p>Osc Frequency Control (%)</p> <canvas id="c2_oscFreqChart"></canvas> </div>
            <div class="chart-container"> <p>RF Amplitudo</p> <canvas id="c2_rfAmpChart"></canvas> </div>
            <div class="chart-container"> <p>Signal Gain (%)</p> <canvas id="c2_signalGainChart"></canvas> </div>
        </div>
    </div>

    <script>
        const charts = {};
        function createChart(canvasId, datasetsConfig) {
            const ctx = document.getElementById(canvasId).getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: datasetsConfig[0].labels,
                    datasets: datasetsConfig
                },
                options: {
                    responsive: true,
                    plugins: { title: { display: false }, legend: { display: datasetsConfig.length > 1, position: 'bottom' } },
                    scales: { y: { beginAtZero: false } },
                    interaction: { mode: 'index', intersect: false },
                }
            });
        }

        async function loadAllCharts() {
            try {
                // Panggil API yang mengambil data kedua jam sekaligus
                const response = await fetch('api_dashboard_charts.php');
                const data = await response.json();

                if (data.error) throw new Error(data.error);

                // --- Render Grafik untuk Cesium 1 ---
                const dataCesium1 = data.cesium1;
                if (dataCesium1 && dataCesium1.labels.length > 0) {
                    createChart('c1_ionPumpChart', [{ labels: dataCesium1.labels, data: dataCesium1.datasets.ion_pump, borderColor: '#0d6efd', backgroundColor: '#0d6efd33', fill: true }]);
                    createChart('c1_oscChart', [{ labels: dataCesium1.labels, data: dataCesium1.datasets.oven_monitor_vcxo, borderColor: '#6f42c1', backgroundColor: '#6f42c133', fill: true }]);
                    createChart('c1_cFieldChart', [{ labels: dataCesium1.labels, data: dataCesium1.datasets.c_field_current, borderColor: '#198754', backgroundColor: '#19875433', fill: true }]);
                    createChart('c1_electronMultiplierChart', [{ labels: dataCesium1.labels, data: dataCesium1.datasets.electron_multiplier, borderColor: '#dc3545', backgroundColor: '#dc354533', fill: true }]);
                    createChart('c1_cbtChart', [{ labels: dataCesium1.labels, data: dataCesium1.datasets.oven_monitor_cbt, borderColor: '#0dcaf0', backgroundColor: '#0dcaf033', fill: true }]);
                    createChart('c1_oscFreqChart', [{ labels: dataCesium1.labels, data: dataCesium1.datasets.vcxo_control_voltage, borderColor: '#fd7e14', backgroundColor: '#fd7e1433', fill: true }]);
                    createChart('c1_signalGainChart', [{ labels: dataCesium1.labels, data: dataCesium1.datasets.signal_gain, borderColor: '#6610f2', backgroundColor: '#6610f233', fill: true }]);
                    createChart('c1_rfAmpChart', [
                        { labels: dataCesium1.labels, label: 'A (%)', data: dataCesium1.datasets.microwave_signal_a, borderColor: '#0d6efd' },
                        { labels: dataCesium1.labels, label: 'B (%)', data: dataCesium1.datasets.microwave_signal_b, borderColor: '#fd7e14' }
                    ]);
                }

                // --- Render Grafik untuk Cesium 2 ---
                const dataCesium2 = data.cesium2;
                if (dataCesium2 && dataCesium2.labels.length > 0) {
                    createChart('c2_ionPumpChart', [{ labels: dataCesium2.labels, data: dataCesium2.datasets.ion_pump, borderColor: '#0d6efd', backgroundColor: '#0d6efd33', fill: true }]);
                    createChart('c2_oscChart', [{ labels: dataCesium2.labels, data: dataCesium2.datasets.oven_monitor_vcxo, borderColor: '#6f42c1', backgroundColor: '#6f42c133', fill: true }]);
                    createChart('c2_cFieldChart', [{ labels: dataCesium2.labels, data: dataCesium2.datasets.c_field_current, borderColor: '#198754', backgroundColor: '#19875433', fill: true }]);
                    createChart('c2_electronMultiplierChart', [{ labels: dataCesium2.labels, data: dataCesium2.datasets.electron_multiplier, borderColor: '#dc3545', backgroundColor: '#dc354533', fill: true }]);
                    createChart('c2_cbtChart', [{ labels: dataCesium2.labels, data: dataCesium2.datasets.oven_monitor_cbt, borderColor: '#0dcaf0', backgroundColor: '#0dcaf033', fill: true }]);
                    createChart('c2_oscFreqChart', [{ labels: dataCesium2.labels, data: dataCesium2.datasets.vcxo_control_voltage, borderColor: '#fd7e14', backgroundColor: '#fd7e1433', fill: true }]);
                    createChart('c2_signalGainChart', [{ labels: dataCesium2.labels, data: dataCesium2.datasets.signal_gain, borderColor: '#6610f2', backgroundColor: '#6610f233', fill: true }]);
                    createChart('c2_rfAmpChart', [
                        { labels: dataCesium2.labels, label: 'A (%)', data: dataCesium2.datasets.microwave_signal_a, borderColor: '#0d6efd' },
                        { labels: dataCesium2.labels, label: 'B (%)', data: dataCesium2.datasets.microwave_signal_b, borderColor: '#fd7e14' }
                    ]);
                }

            } catch(error) {
                console.error("Gagal memuat data semua grafik:", error);
                alert("Gagal memuat data. Pastikan ada data di kedua tabel pengecekan.");
            }
        }

        document.addEventListener('DOMContentLoaded', loadAllCharts);
    </script>
</body>
</html>