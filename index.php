<?php
    /*
================================================================================
|   File: index.php                                                              |
|   Deskripsi: Halaman utama untuk menampilkan data monitoring pengecekan.     |
|   Dimodifikasi ulang sesuai layout gambar yang diberikan.                      |
|   Ditambahkan tombol "Kembali" pada 6 Agustus 2025.                            |
================================================================================
*/
    session_start();
    // Diasumsikan tidak terhubung ke database, menggunakan data contoh.
    // require_once 'db_connect.php'; 

    // Data Contoh (Struktur data tetap sama, hanya urutan tampilan yang berubah)
    $records = [
        1 => [
            'id' => 1,
            'tanggal' => '2025-08-05',
            'waktu_pengambilan' => 'Pagi',
            'operator' => 'MHY-75',
            'status_cesium' => 'NORMAL', // Menambahkan status cesium
            'ion_pump' => 0.4,
            'oven_cbt' => 7.1,
            'oven_osc' => -8.9, // Data untuk VCXO (V)
            'osc_freq' => 0.33, // Data untuk Control Voltage
            'c_field' => 12.14,
            'rf_amp_a' => 35.4,
            'rf_amp_b' => 33.1,
            'electron_multiplier' => 1329,
            'signal_gain' => 14.4,
            'keterangan' => 'Semua parameter normal.',
            'temp_beurer' => 24.5,
            'hum_beurer' => 55.2,
            'temp_honeywell' => 24.8,
            'hum_honeywell' => 54.9,
            'temp_alat' => 25.1,
            'hum_alat' => 56.0,
            'status_db' => 'COMPLETED'
        ],
        2 => [
            'id' => 2,
            'tanggal' => '2025-08-05',
            'waktu_pengambilan' => 'Sore',
            'operator' => 'BSE25',
            'status_cesium' => 'WARNING',
            'ion_pump' => 0.5,
            'oven_cbt' => 7.2,
            'oven_osc' => -8.8,
            'osc_freq' => 0.43,
            'c_field' => 12.15,
            'rf_amp_a' => 35.5,
            'rf_amp_b' => 33.2,
            'electron_multiplier' => 1330,
            'signal_gain' => 14.5,
            'keterangan' => 'Pengecekan rutin sore hari.',
            'temp_beurer' => 25.0,
            'hum_beurer' => 60.1,
            'temp_honeywell' => 25.2,
            'hum_honeywell' => 59.8,
            'temp_alat' => 25.5,
            'hum_alat' => 61.2,
            'status_db' => 'COMPLETED'
        ],
    ];

    // Logika Paginasi dan Pencarian
    $searchTerm = $_GET['search'] ?? '';
    $paginatedRecords = $records; // Untuk contoh ini kita tampilkan semua
    if ($searchTerm) {
        $paginatedRecords = array_filter($records, function ($record) use ($searchTerm) {
            $searchTerm = strtolower($searchTerm);
            return str_contains(strtolower($record['operator']), $searchTerm) ||
                str_contains(strtolower($record['tanggal'] ?? ''), $searchTerm);
        });
    }
    $startIndex = 0;
    ?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring Activity - Detail</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .main-container {
            padding: 1.5rem;
        }

        .page-title {
            color: #343a40;
            font-weight: 600;
            margin-bottom: 1.5rem;
        }

        .card-table {
            border: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            padding: 1.5rem;
            background-color: white;
        }

        .table-controls {
            margin-bottom: 1.5rem;
        }

        /* CSS Khusus untuk Tabel Kompleks */
        .table thead th {
            vertical-align: middle;
            text-align: center;
            padding: 0.5rem;
            border: 1px solid #dee2e6;
            background-color: #a9bccdff;
            /* Warna header abu-abu */
            font-size: 0.8rem;
            font-weight: 600;
        }

        .th-main-group {
            font-size: 0.9rem !important;
        }

        .th-sub-header {
            font-size: 0.75rem !important;
            font-weight: 500;
        }

        .table tbody td {
            vertical-align: middle;
            text-align: center;
            font-size: 0.85rem;
            padding: 0.4rem;
        }

        .table tbody td.operator-col,
        .table tbody td.note-col {
            text-align: left;
        }
    </style>
</head>

<body>
    <div class="main-container">
        <h3 class="page-title">Monitoring Activity</h3>

        <div class="card-table">
            <div class="table-controls d-flex justify-content-between align-items-center">
                <div>
                    <a href="javascript:history.back()" class="btn btn-outline-dark btn-sm"><i class="fas fa-arrow-left me-1"></i> Kembali</a>
                    <a href="monitoringjam1.php" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i> Create New</a>
                    <a href="index.php" class="btn btn-secondary btn-sm"><i class="fas fa-sync-alt me-1"></i> Refresh</a>
                </div>
                <form method="GET" action="index.php" class="d-flex">
                    <input type="search" name="search" class="form-control form-control-sm" placeholder="Search..." value="<?= htmlspecialchars($searchTerm) ?>">
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th rowspan="3">No</th>
                            <th rowspan="3">Date</th>
                            <th rowspan="3">Time <br> [Pagi(P), Sore(S)]</th>
                            <th rowspan="3">OPT <br> (Operator)</th>
                            <th rowspan="3">Status Cesium</th>
                            <th colspan="14" class="th-main-group">Parameter Primary Frequency Standard Cesium Clock</th>
                            <th rowspan="3">Note</th>
                            <th rowspan="3"> <br> (Action)</th>
                        </tr>
                        <tr>
                            <th rowspan="2">Ion Pump (µ)</th>
                            <th colspan="2">Oven Monitor</th>
                            <th rowspan="2">C-Field Current (mA)</th>
                            <th colspan="2">Microwave Signal Strength for CBT</th>
                            <th rowspan="2">Electron Multiplier (v)</th>
                            <th rowspan="2">Signal Gain (%)</th>
                            <th colspan="2">Temperatur & Humidity BEURER HM 16</th>
                            <th colspan="2">Temperatur & Humidity 1 (atas pintu)</th>
                            <th colspan="2">Temperatur & Humidity 2 (atas alat)</th>
                        </tr>
                        <tr class="th-sub-header">
                            <th>Cesium Beam Tube (CBT)</th>
                            <th>VCXO (V) <br> Control Voltage</th>
                            <th>A (%)</th>
                            <th>B (%)</th>
                            <th>°C</th>
                            <th>%</th>
                            <th>°C</th>
                            <th>%</th>
                            <th>°C</th>
                            <th>%</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($paginatedRecords)): ?>
                            <tr>
                                <td colspan="21" class="text-center py-4 text-muted">No data available</td>
                            </tr>
                        <?php else: ?>
                            <?php $i = $startIndex + 1; ?>
                            <?php foreach ($paginatedRecords as $id => $record): ?>
                                <tr>
                                    <td><?= $i++ ?>.</td>
                                    <td><?= $record['tanggal'] ? htmlspecialchars(date("d-m-Y", strtotime($record['tanggal']))) : '-' ?></td>
                                    <td><?= htmlspecialchars($record['waktu_pengambilan'] ?? '-') ?></td>
                                    <td class="operator-col"><strong><?= htmlspecialchars($record['operator'] ?? '-') ?></strong></td>
                                    <td><?= htmlspecialchars($record['status_cesium'] ?? '-') ?></td>
                                    <td><?= htmlspecialchars($record['ion_pump'] ?? '-') ?></td>
                                    <td><?= htmlspecialchars($record['oven_cbt'] ?? '-') ?></td>
                                    <td>
                                        <?= htmlspecialchars($record['oven_osc'] ?? '-') ?>
                                        <br>
                                        <small>(<?= htmlspecialchars($record['osc_freq'] ?? '-') ?>)</small>
                                    </td>
                                    <td><?= htmlspecialchars($record['c_field'] ?? '-') ?></td>
                                    <td><?= htmlspecialchars($record['rf_amp_a'] ?? '-') ?></td>
                                    <td><?= htmlspecialchars($record['rf_amp_b'] ?? '-') ?></td>
                                    <td><?= htmlspecialchars($record['electron_multiplier'] ?? '-') ?></td>
                                    <td><?= htmlspecialchars($record['signal_gain'] ?? '-') ?></td>
                                    <td><?= htmlspecialchars($record['temp_beurer'] ?? '-') ?></td>
                                    <td><?= htmlspecialchars($record['hum_beurer'] ?? '-') ?></td>
                                    <td><?= htmlspecialchars($record['temp_honeywell'] ?? '-') ?></td>
                                    <td><?= htmlspecialchars($record['hum_honeywell'] ?? '-') ?></td>
                                    <td><?= htmlspecialchars($record['temp_alat'] ?? '-') ?></td>
                                    <td><?= htmlspecialchars($record['hum_alat'] ?? '-') ?></td>
                                    <td class="note-col"><?= htmlspecialchars($record['keterangan'] ?? '-') ?></td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="pengecekan.php?view_id=<?= $record['id'] ?>" class="btn btn-sm btn-info" title="Detail"><i class="fas fa-eye"></i></a>
                                            <a href="monitoringjam1.php=<?= $record['id'] ?>" class="btn btn-sm btn-warning" title="Edit"><i class="fas fa-edit"></i></a>
                                            <a href="#" onclick="confirmDelete(<?= $record['id'] ?>)" class="btn btn-sm btn-danger" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        <script>
                            function confirmDelete(id) {
                                if (confirm("Yakin hapus?")) {
                                    const form = document.createElement("form");
                                    form.method = "POST";
                                    form.action = "action.php";

                                    const inputId = document.createElement("input");
                                    inputId.type = "hidden";
                                    inputId.name = "id";
                                    inputId.value = id;

                                    const inputAction = document.createElement("input");
                                    inputAction.type = "hidden";
                                    inputAction.name = "action";
                                    inputAction.value = "delete";

                                    form.appendChild(inputId);
                                    form.appendChild(inputAction);
                                    document.body.appendChild(form);
                                    form.submit();
                                }
                            }
                        </script>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>