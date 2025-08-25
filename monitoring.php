<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Monitoring - BMKG</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

    <style>
        body { background-color: #f0f2f5; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .sidebar { background-color: #2c3e50; color: white; width: 280px; min-height: 100vh; }
        .sidebar .nav-link { color: rgba(255, 255, 255, 0.7); font-size: 0.95rem; transition: all 0.2s ease-in-out; }
        .sidebar .nav-link.active, .sidebar .nav-link:hover { color: white; background-color: #34495e; border-radius: 5px; }
        .sidebar .nav-link .fa-chevron-down { font-size: 12px; transition: transform 0.3s ease; }
        .sidebar .nav-link[aria-expanded="true"] .fa-chevron-down { transform: rotate(180deg); }
        .sidebar .submenu .nav-link::before { content: "•"; margin-right: 10px; color: #7f8c8d; }
        .main-content { width: calc(100% - 280px); }
        .header { background-color: white; color: #34495e; padding: 1rem 1.5rem; border-bottom: 1px solid #dee2e6; display: flex; justify-content: space-between; align-items: center; }
        .card, .stat-card, .chart-card { border: none; box-shadow: 0 0 15px rgba(0,0,0,0.05); background-color: white; border-radius: 12px; padding: 20px; margin-bottom: 20px; }
        #map { height: 400px; border-radius: 12px; }
                .header .jam-digital {
    font-family:'DS-Digital', sans-serif;
    src:url("./DS-DIGI.TTF") format("truetype");
    font-display:swap;
            font-size: 3.5em; /* Ukuran font disesuaikan agar pas di header */
            font-weight: bold;
            color: black;
            background-color: white;
            padding: 10px;
            text-align: center;
            border: 2px solid #ffffffff;
            flex-grow: 1; /* Membuat jam mengisi ruang yang tersedia */
            margin: 0 20px; /* Jarak kiri kanan */
            border-radius: 8px;
        }
        /* Gaya dasar untuk body dan container */
        body {
            background-color: #f8f9fa; /* Warna latar belakang */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .main-container {
            max-width: 960px;
            margin: auto;
            text-align: center;
            padding: 40px 20px;
        }

        /* Gaya untuk logo dan judul utama */
        .header-content {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 40px;
        }

        .header-content .logo-bmkg {
            /* Menyesuaikan ukuran dan posisi logo BMKG */
            width: 150px;
            height: auto;
        }
        
        .header-content .logo-inatime {
            /* Menyesuaikan ukuran dan posisi logo Inatime */
            width: 150px;
            height: auto;
        }

        .header-content h1 {
            font-size: 2.5rem;
            color: #34495e;
            font-weight: 600;
            margin: 0 20px;
            text-align: center;
        }
        
        /* Gaya untuk tombol-tombol zona waktu */
        .timezone-buttons {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 20px;
        }

        .timezone-buttons .btn {
            width: 150px;
            padding: 15px 10px;
            font-size: 1.1rem;
            font-weight: 600;
            color: #34495e;
            background-color: white;
            border: 1px solid #ced4da;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }

        .timezone-buttons .btn:hover {
            background-color: #e9ecef;
            border-color: #adb5bd;
        }
    </style>
</head>
<body>
    <div class="d-flex">
        <div class="d-flex flex-column flex-shrink-0 p-3 sidebar">
            <a href="dashboard.php" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
                <img src="https://ptsp.bmkg.go.id/resources/themes/frontend_ptsp/images/icons/katalog.png" alt="Logo BMKG" width="40" height="40" class="me-2">
                <span class="fs-4">BMKG</span>
            </a>
            <hr>
            <ul class="nav nav-pills flex-column mb-auto">
                <li class="nav-item mb-1"><a href="#" class="nav-link active" aria-current="page"><i class="fas fa-tachometer-alt fa-fw me-2"></i> Dashboard</a></li>
                <li class="nav-item mb-1"><a class="nav-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#jamAtomSubmenu" role="button"><span><i class="fas fa-clock fa-fw me-2"></i> Jam Atom</span><i class="fas fa-chevron-down"></i></a><div class="collapse submenu" id="jamAtomSubmenu"><ul class="nav flex-column ms-3"><li class="nav-item"><a class="nav-link" href="app_cesium1.php">Jam Atom Cesium 1</a></li><li class="nav-item"><a class="nav-link" href="app_cesium2.php">Jam Atom Cesium 2</a></li></ul></div></li>
                <li class="nav-item mb-1"><a href="app_peralatan.php" class="nav-link"><i class="fas fa-cogs fa-fw me-2"></i> Sistem Peralatan</a></li>
                <li class="nav-item mb-1"><a href="freqtime_crud.php" class="nav-link"><i class="fas fa-chart-line fa-fw me-2"></i> Data Freqtime</a></li>
                <li class="nav-item mb-1"><a class="nav-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#onogoSubmenu" role="button"><span><i class="fas fa-wave-square fa-fw me-2"></i> Time Signal Onogo</span><i class="fas fa-chevron-down"></i></a><div class="collapse submenu" id="onogoSubmenu"><ul class="nav flex-column ms-3"><li class="nav-item"><a class="nav-link" href="onogo_crud.php">Onogo TVRI</a></li><li class="nav-item"><a class="nav-link" href="onogo_rri_crud.php">Onogo RRI</a></li><li class="nav-item"><a class="nav-link" href="onogo_radiopantai_crud.php">Onogo Radio Pantai</a></li></ul></div></li>
                <li class="nav-item mb-1"><a href="logbook_error_crud.php" class="nav-link"><i class="fas fa-book fa-fw me-2"></i> Logbook Error</a></li>
                <li class="nav-item"><a href="jadwal_shift_crud.php" class="nav-link"><i class="fas fa-calendar-alt fa-fw me-2"></i> Jadwal Shift</a></li>
            </ul>
            <hr>
        </div>

<div class="main-content">
    
    <div class="header">
        <span style="min-width: 150px;"></span> <div class="jam-digital" id="jam-display"></div>
        <div class="dropdown" style="min-width: 150px; text-align: right;">
            <a href="#" class="d-flex align-items-center text-dark text-decoration-none dropdown-toggle justify-content-end" data-bs-toggle="dropdown" aria-expanded="false">
                <span class="me-2 d-none d-lg-inline">Selamat datang, <strong><?= htmlspecialchars($_SESSION['username'] ?? 'Pengguna')?></strong></span>
                <i class="fas fa-user-circle fs-4"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end text-small shadow">
                <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt fa-fw me-2"></i>Logout</a></li>
            </ul>
        </div>
    </div>
    
    <div class="container-fluid p-4">

        <div class="row mb-4">
            <div class="col-lg-8">
                <div class="row">
                    <div class="col-md-6 mb-4"><div class="stat-card h-100"><h5>Status Jam Atom 1</h5><p class="fs-4 text-danger mb-0">Fatal Error</p></div></div>
                    <div class="col-md-6 mb-4"><div class="stat-card h-100"><h5>Status Jam Atom 2</h5><p class="fs-4 text-success mb-0">Operating Normally</p></div></div>
                    <div class="col-md-6 mb-4"><div class="stat-card h-100"><h5>Sinyal GPS</h5><p class="fs-4 text-success mb-0">Terkunci</p></div></div>
                    <div class="col-md-6 mb-4"><div class="stat-card h-100"><h5>Server NTP</h5><p class="fs-4 text-success mb-0">Online</p></div></div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="chart-card h-100">
                    <h5 class="mb-3">Lokasi Monitoring</h5>
                    <div id="map"></div>
                </div>
            </div>
        </div>

        <ul class="nav nav-tabs" id="dashboardTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="c1-charts-tab" data-bs-toggle="tab" data-bs-target="#c1-charts-pane" type="button" role="tab">Grafik Cesium 1</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="c2-charts-tab" data-bs-toggle="tab" data-bs-target="#c2-charts-pane" type="button" role="tab">Grafik Cesium 2</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="refgps-tab" data-bs-toggle="tab" data-bs-target="#refgps-pane" type="button" role="tab">Time & RefGPS</button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="national-time-tab" data-bs-toggle="tab" data-bs-target="#national-time-pane" type="button" role="tab">Tanda Waktu Nasional</button>
            </li>
        </ul>

<div class="tab-content card" id="dashboardTabContent" style="border-top-left-radius: 0;">
    
    <div class="tab-pane fade p-4" id="c1-charts-pane" role="tabpanel">
        <h4 class="mb-3">Grafik Parameter Primary Frequency Standard Clock Cesium 1</h4>
        <div class="row">
            <div class="col-lg-3 col-md-6"><div class="chart-card"><canvas id="c1_ionPumpChart"></canvas></div></div>
            <div class="col-lg-3 col-md-6"><div class="chart-card"><canvas id="c1_oscChart"></canvas></div></div>
            <div class="col-lg-3 col-md-6"><div class="chart-card"><canvas id="c1_cFieldChart"></canvas></div></div>
            <div class="col-lg-3 col-md-6"><div class="chart-card"><canvas id="c1_electronMultiplierChart"></canvas></div></div>
            <div class="col-lg-3 col-md-6"><div class="chart-card"><canvas id="c1_cbtChart"></canvas></div></div>
            <div class="col-lg-3 col-md-6"><div class="chart-card"><canvas id="c1_oscFreqChart"></canvas></div></div>
            <div class="col-lg-3 col-md-6"><div class="chart-card"><canvas id="c1_rfAmpChart"></canvas></div></div>
            <div class="col-lg-3 col-md-6"><div class="chart-card"><canvas id="c1_signalGainChart"></canvas></div></div>
        </div>
    </div>

    <div class="tab-pane fade p-4" id="c2-charts-pane" role="tabpanel">
        <h4 class="mb-3">Grafik Parameter Primary Frequency Standard Clock Cesium 2</h4>
        <div class="row">
            <div class="col-lg-3 col-md-6"><div class="chart-card"><canvas id="c2_ionPumpChart"></canvas></div></div>
            <div class="col-lg-3 col-md-6"><div class="chart-card"><canvas id="c2_oscChart"></canvas></div></div>
            <div class="col-lg-3 col-md-6"><div class="chart-card"><canvas id="c2_cFieldChart"></canvas></div></div>
            <div class="col-lg-3 col-md-6"><div class="chart-card"><canvas id="c2_electronMultiplierChart"></canvas></div></div>
            <div class="col-lg-3 col-md-6"><div class="chart-card"><canvas id="c2_cbtChart"></canvas></div></div>
            <div class="col-lg-3 col-md-6"><div class="chart-card"><canvas id="c2_oscFreqChart"></canvas></div></div>
            <div class="col-lg-3 col-md-6"><div class="chart-card"><canvas id="c2_rfAmpChart"></canvas></div></div>
            <div class="col-lg-3 col-md-6"><div class="chart-card"><canvas id="c2_signalGainChart"></canvas></div></div>
        </div>
    </div>

    <div class="tab-pane fade p-4" id="refgps-pane" role="tabpanel">
        <h4 class="mb-3">Gambar Real-time Time and RefGPS</h4>
        <div class="text-center" id="refgps-container">
            <p id="refgps-loading-text">Memuat gambar terbaru...</p>
            <img id="realtime-refgps-img" alt="Real-time Time and RefGPS" class="img-fluid" style="max-height: 400px; display: none;">
        </div>
    </div>

    <div class="tab-pane fade p-4" id="national-time-pane" role="tabpanel">
       <div class="header-content">
            <img src="bmkg-logo-png_seeklogo-549743.png" alt="Logo BMKG" class="logo-bmkg">
            <h1>TANDA WAKTU NASIONAL</h1>
            <img src="Ina-TIME_logo_rev_2022_fix-01-removebg-preview.png" alt="InaTime" class="logo-inatime">
        </div>
        <div class="timezone-buttons">
            <a href="https://jam.bmkg.go.id/JamServerFD.html" class="btn">WAKTU WIB</a>
            <a href="https://jam.bmkg.go.id/wita.bmkg" class="btn">WAKTU WITA</a>
            <a href="https://time.bmkg.go.id/wit.bmkg" class="btn">WAKTU WIT</a>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0"></script>
    <script>
        function getMJD(d) {
            let year = d.getUTCFullYear(), month = d.getUTCMonth() + 1, day = d.getUTCDate();
            if (month < 3) { year--; month += 12; }
            const A = Math.floor(year / 100);
            const B = 2 - A + Math.floor(A / 4);
            const JD = Math.floor(365.25 * (year + 4716)) + Math.floor(30.6001 * (month + 1)) + day + B - 1524.5;
            return Math.floor(JD - 2400000.5);
        }

        // Fungsi untuk memuat gambar real-time berdasarkan MJD
        function loadRealtimeImageByDate() {
            const imgElement = document.getElementById('realtime-refgps-img');
            const loadingText = document.getElementById('refgps-loading-text');
            const mjd = getMJD(new Date());
            const baseUrl = 'http://202.90.198.87/qc_tw/';
            const imageUrl = `${baseUrl}${mjd}.png`;
             }
                function updateTime() {
            const now = new Date();
            const jam = String(now.getHours()).padStart(2, '0');
            const menit = String(now.getMinutes()).padStart(2, '0');
            const detik = String(now.getSeconds()).padStart(2, '0');
            const milidetik = String(now.getMilliseconds()).padStart(3, '0');
            const tanggal = String(now.getDate()).padStart(2, '0');
            const bulan = String(now.getMonth() + 1).padStart(2, '0');
            const tahun = now.getFullYear();

            const timeString = `${tanggal}-${bulan}-${tahun} ${jam}:${menit}:${detik}:${milidetik}`;
            document.getElementById('jam-display').textContent = timeString;
        }

        setInterval(updateTime, 1);
        updateTime();

        const charts = {};
        function createLineChart(canvasId, title, subtitle, datasetsConfig) {
            const ctx = document.getElementById(canvasId).getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: { labels: datasetsConfig[0].labels, datasets: datasetsConfig },
                options: {
                    responsive: true,
                    plugins: { 
                        title: { display: true, text: title, font: {size: 16, weight: '600'}, color: '#343a40', padding: { bottom: 5 } },
                        subtitle: { display: true, text: subtitle, color: '#6c757d', padding: { bottom: 10 } },
                        legend: { display: datasetsConfig.length > 1, position: 'bottom' } 
                    },
                    scales: { y: { beginAtZero: false } },
                    interaction: { mode: 'index', intersect: false }
                }
            });
        }

        async function loadAllCharts() {
            try {
                const response = await fetch('api_dashboard_charts.php');
                const data = await response.json();
                if (data.error) throw new Error(data.error);

                // --- Render Grafik Cesium 1 ---
                const dataCesium1 = data.cesium1;
                if (dataCesium1 && dataCesium1.labels.length > 0) {
                    createLineChart('c1_ionPumpChart', 'Ion Pump (µ)', '(Range: 0-40)', [{ labels: dataCesium1.labels, data: dataCesium1.datasets.ion_pump, borderColor: '#0d6efd', backgroundColor: '#0d6efd33', fill: true }]);
                    createLineChart('c1_oscChart', 'OSC', '(Range: -5 - (-10))', [{ labels: dataCesium1.labels, data: dataCesium1.datasets.oven_monitor_vcxo, borderColor: '#6f42c1', backgroundColor: '#6f42c133', fill: true }]);
                    createLineChart('c1_cFieldChart', 'C-Field Current (mA)', '(Range: 10.00-14.05)', [{ labels: dataCesium1.labels, data: dataCesium1.datasets.c_field_current, borderColor: '#198754', backgroundColor: '#19875433', fill: true }]);
                    createLineChart('c1_electronMultiplierChart', 'Electron Multiplier (v)', '(Range: 1000-2553)', [{ labels: dataCesium1.labels, data: dataCesium1.datasets.electron_multiplier, borderColor: '#dc3545', backgroundColor: '#dc354533', fill: true }]);
                    createLineChart('c1_cbtChart', 'Cesium Beam Tube (CBT)', '(Range: 0-10)', [{ labels: dataCesium1.labels, data: dataCesium1.datasets.oven_monitor_cbt, borderColor: '#0dcaf0', backgroundColor: '#0dcaf033', fill: true }]);
                    createLineChart('c1_oscFreqChart', 'Osc Frequency Control (%)', '(Range: -95-95)', [{ labels: dataCesium1.labels, data: dataCesium1.datasets.vcxo_control_voltage, borderColor: '#fd7e14', backgroundColor: '#fd7e1433', fill: true }]);
                    createLineChart('c1_signalGainChart', 'Signal Gain (%)', '(Range: 14.4-58)', [{ labels: dataCesium1.labels, data: dataCesium1.datasets.signal_gain, borderColor: '#6610f2', backgroundColor: '#6610f233', fill: true }]);
                    createLineChart('c1_rfAmpChart', 'RF Amplitudo', '(Rentang: 0-100)', [
                        { labels: dataCesium1.labels, label: 'A (%)', data: dataCesium1.datasets.microwave_signal_a, borderColor: '#0d6efd' },
                        { labels: dataCesium1.labels, label: 'B (%)', data: dataCesium1.datasets.microwave_signal_b, borderColor: '#fd7e14' }
                    ]);
                }

                // --- Render Grafik Cesium 2 ---
                const dataCesium2 = data.cesium2;
                if (dataCesium2 && dataCesium2.labels.length > 0) {
                    createLineChart('c2_ionPumpChart', 'Ion Pump (µ)', '(Range: 0-40)', [{ labels: dataCesium2.labels, data: dataCesium2.datasets.ion_pump, borderColor: '#0d6efd', backgroundColor: '#0d6efd33', fill: true }]);
                    createLineChart('c2_oscChart', 'OSC', '(Range: -5 - (-10))', [{ labels: dataCesium2.labels, data: dataCesium2.datasets.oven_monitor_vcxo, borderColor: '#6f42c1', backgroundColor: '#6f42c133', fill: true }]);
                    createLineChart('c2_cFieldChart', 'C-Field Current (mA)', '(Range: 10.00-14.05)', [{ labels: dataCesium2.labels, data: dataCesium2.datasets.c_field_current, borderColor: '#198754', backgroundColor: '#19875433', fill: true }]);
                    createLineChart('c2_electronMultiplierChart', 'Electron Multiplier (v)', '(Range: 1000-2553)', [{ labels: dataCesium2.labels, data: dataCesium2.datasets.electron_multiplier, borderColor: '#dc3545', backgroundColor: '#dc354533', fill: true }]);
                    createLineChart('c2_cbtChart', 'Cesium Beam Tube (CBT)', '(Range: 0-10)', [{ labels: dataCesium2.labels, data: dataCesium2.datasets.oven_monitor_cbt, borderColor: '#0dcaf0', backgroundColor: '#0dcaf033', fill: true }]);
                    createLineChart('c2_oscFreqChart', 'Osc Frequency Control (%)', '(Range: -95-95)', [{ labels: dataCesium2.labels, data: dataCesium2.datasets.vcxo_control_voltage, borderColor: '#fd7e14', backgroundColor: '#fd7e1433', fill: true }]);
                    createLineChart('c2_signalGainChart', 'Signal Gain (%)', '(Range: 14.4-58)', [{ labels: dataCesium2.labels, data: dataCesium2.datasets.signal_gain, borderColor: '#6610f2', backgroundColor: '#6610f233', fill: true }]);
                    createLineChart('c2_rfAmpChart', 'RF Amplitudo', '(Rentang: 0-100)', [
                        { labels: dataCesium2.labels, label: 'A (%)', data: dataCesium2.datasets.microwave_signal_a, borderColor: '#0d6efd' },
                        { labels: dataCesium2.labels, label: 'B (%)', data: dataCesium2.datasets.microwave_signal_b, borderColor: '#fd7e14' }
                    ]);
                }
            } catch(error) {
                console.error("Gagal memuat data semua grafik:", error);
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            // Inisialisasi Peta Leaflet (TETAP SAMA)
            const map = L.map('map').setView([-6.200000, 106.816666], 10);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OpenStreetMap contributors' }).addTo(map);
            L.marker([-6.155698, 106.841643]).addTo(map).bindPopup('<b>BMKG Pusat</b><br>Kemayoran, Jakarta.').openPopup();
            
            // PANGGIL FUNGSI UTAMA UNTUK MEMUAT SEMUA GRAFIK DINAMIS
            loadAllCharts();

        });
    </script>
</body>
</html>