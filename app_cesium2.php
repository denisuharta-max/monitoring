<?php
/*
================================================================================
|   File: app_cesium1.php
|   Deskripsi: Aplikasi CRUD lengkap untuk Monitoring Activity.
|   - PERBAIKAN FINAL V6: Menambahkan sub-header "Control Voltage" di bawah
|     kolom utama "VCXO (%)" sesuai gambar detail terakhir.
================================================================================
*/
session_start();

// --- 1. PENGATURAN & KONEKSI DATABASE (Tetap sama) ---
$host = 'localhost: 3307';
$user = 'root';
$pass = '';
$db   = 'monitoring_jam';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) { die("Koneksi database gagal: " . $conn->connect_error); }

$tableName = 'pengecekan_cesium2';
$fields = [ 'tanggal', 'waktu', 'operator', 'waktu_pengambilan', 'keterangan', 'status_cesium', 'ion_pump', 'oven_monitor_cbt', 'oven_monitor_vcxo', 'vcxo_control_voltage', 'c_field_current', 'microwave_signal_a', 'microwave_signal_b', 'electron_multiplier', 'signal_gain', 'beurer_temp', 'beurer_humid', 'pintu_temp', 'pintu_humid', 'alat_temp', 'alat_humid' ];

// --- 2. LOGIKA PEMROSESAN AKSI (SAVE, UPDATE, DELETE) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'save') {
        $values = [];
        foreach ($fields as $field) { $values[] = $_POST[$field] ?? null; }
        $types = str_repeat('s', count($fields));
        if (isset($_POST['id']) && !empty($_POST['id'])) {
            $id = $_POST['id'];
            $field_placeholders = implode(' = ?, ', $fields) . ' = ?';
            $sql = "UPDATE $tableName SET $field_placeholders WHERE id = ?";
            $types .= 'i';
            $values[] = $id;
        } else {
            $placeholders = implode(', ', array_fill(0, count($fields), '?'));
            $sql = "INSERT INTO $tableName (" . implode(', ', $fields) . ") VALUES ($placeholders)";
        }
        $stmt = $conn->prepare($sql);
        $stmt->bind_param($types, ...$values);
        if (!$stmt->execute()) { die("Error: " . $stmt->error); }
        $stmt->close();
    } elseif ($action === 'delete') {
        $id = $_POST['id'];
        $stmt = $conn->prepare("DELETE FROM $tableName WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
    $conn->close();
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

// --- 3. LOGIKA UNTUK MENAMPILKAN HALAMAN (READ) ---
$action = $_GET['action'] ?? 'list';
$id = $_GET['id'] ?? null;
$record = [];
if ($action === 'list') {
    $searchTerm = $_GET['search'] ?? '';
    $sql = "SELECT * FROM $tableName";
    if ($searchTerm) { $sql .= " WHERE operator LIKE ? OR tanggal LIKE ?"; }
    $sql .= " ORDER BY tanggal DESC, waktu DESC";
    $stmt = $conn->prepare($sql);
    if ($searchTerm) {
        $likeTerm = "%" . $searchTerm . "%";
        $stmt->bind_param("ss", $likeTerm, $likeTerm);
    }
    $stmt->execute();
    $records = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
} elseif (($action === 'form' || $action === 'detail') && $id) {
    $stmt = $conn->prepare("SELECT * FROM $tableName WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $record = $stmt->get_result()->fetch_assoc();
    if (!$record && $action === 'detail') { die("Data tidak ditemukan."); }
}
function val($field_name) {
    global $record;
    return htmlspecialchars($record[$field_name] ?? '');
}
$parameters = [ "status_cesium" => "Status Cesium", "ion_pump" => "Ion Pump (µ)", "oven_monitor_cbt" => "Oven Monitor (CBT)", "oven_monitor_vcxo" => "Oven Monitor (VCXO)", "vcxo_control_voltage" => "VCXO Control Voltage", "c_field_current" => "C-Field Current (mA)", "microwave_signal_a" => "Microwave Signal (A%)", "microwave_signal_b" => "Microwave Signal (B%)", "electron_multiplier" => "Electron Multiplier (v)", "signal_gain" => "Signal Gain (%)" ];
$tempHumidParams = [ "beurer_temp" => "Temp BEURER (°C)", "beurer_humid" => "Hum BEURER (%)", "pintu_temp" => "Temp Pintu (°C)", "pintu_humid" => "Hum Pintu (%)", "alat_temp" => "Temp Atas Alat (°C)", "alat_humid" => "Hum Atas Alat (%)" ];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring Activity</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { background-color: #eef2f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .main-container { padding: 1.5rem; }
        .page-title { color: #343a40; font-weight: 600; margin-bottom: 1.5rem; }
        .card-table, .card-form, .card-detail { border: none; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); background-color: white; border-radius: 0.75rem; }
        .card-table { padding: 1.5rem; }
        .table-controls { margin-bottom: 1.5rem; }
        .table thead th {
            vertical-align: middle;
            text-align: center;
            padding: 0.75rem 0.5rem;
            border-color: #dee2e6;
            background-color: #495057;
            color: #ffffff;
            font-size: 0.8rem;
            font-weight: 600;
            white-space: nowrap;
        }
        .th-main-group { font-size: 0.9rem !important; background-color: #343a40 !important; }
        .th-sub-header { font-size: 0.75rem !important; font-weight: normal; background-color: #5a6268 !important; }
        .table tbody td {
            vertical-align: middle;
            text-align: center;
            font-size: 0.85rem;
            padding: 0.5rem;
            white-space: nowrap;
        }
        .table tbody td.note-col { text-align: left; white-space: normal; min-width: 200px; }
        .action-btn-group .btn { padding: 0.25rem 0.5rem; font-size: 0.8rem; }
        .detail-box { background-color: #343a40; color: #f8f9fa; font-family: monospace; padding: 20px; border-radius: 8px; white-space: pre; line-height: 1.6; font-size: 14px; }
    </style>
</head>
<body>
    <div class="main-container">

        <?php if ($action === 'list'): ?>
        <h3 class="page-title">Monitoring Activity Jam Atom Cesium 2</h3>
        <div class="card-table">
            <div class="table-controls d-flex justify-content-between align-items-center">
                <div>
                    <a href="monitoring.php" class="btn btn-outline-dark btn-sm"><i class="fas fa-arrow-left me-1"></i> Kembali</a>
                    <a href="?action=form" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i> Create New</a>
                    <a href="<?= $_SERVER['PHP_SELF'] ?>" class="btn btn-secondary btn-sm"><i class="fas fa-sync-alt me-1"></i> Refresh</a>
                    <a href="export_cesium.php?jam=2" class="btn btn-success btn-sm"><i class="fas fa-file-excel me-1"></i> Export to Excel</a>
                </div>
                <form method="GET" action="<?= $_SERVER['PHP_SELF'] ?>" class="d-flex">
                    <input type="search" name="search" class="form-control form-control-sm" placeholder="Search..." value="<?= htmlspecialchars($searchTerm ?? '') ?>">
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead>
                        <tr>
                            <th rowspan="3">No</th>
                            <th rowspan="3">Date</th>
                            <th rowspan="3">Time <br>[P/S]</th>
                            <th rowspan="3">Time</th>
                            <th colspan="10" class="th-main-group">Parameter Primary Frequency Standard Cesium Clock</th>
                            <th colspan="6" class="th-main-group">Temperatur & Humidity</th>
                            <th rowspan="3">Note</th>
                            <th rowspan="3">OPT</th>
                            <th rowspan="3">Action</th>
                        </tr>
                        <tr>
                            <th rowspan="2">Status Cesium<br>(A/CO)</th>
                            <th rowspan="2">Ion Pump<br>(µ)</th>
                            <th colspan="2">Oven Monitor (v)</th>
                            <th>VCXO (%)</th>
                            <th rowspan="2">C-Field Current<br>(mA)</th>
                            <th colspan="2">Microwave Signal for CBT</th>
                            <th rowspan="2">Electron Multiplier<br>(v)</th>
                            <th rowspan="2">Signal Gain<br>(%)</th>
                            <th colspan="2">BEURER HM 16</th>
                            <th colspan="2">1 (atas pintu)</th>
                            <th colspan="2">2 (atas alat)</th>
                        </tr>
                        <tr class="th-sub-header">
                            <th>Cesium Beam Tube<br>(CBT)</th>
                            <th>VCXO</th>
                            <th>Control Voltage</th>
                            <th>A(%)</th>
                            <th>B(%)</th>
                            <th>°C</th>
                            <th>%</th>
                            <th>°C</th>
                            <th>%</th>
                            <th>°C</th>
                            <th>%</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($records)): ?>
                            <tr><td colspan="23" class="text-center py-4 text-muted">No data available</td></tr>
                        <?php else: ?>
                            <?php $i = 1; foreach ($records as $rec): ?>
                                <tr>
                                    <td><?= $i++ ?>.</td>
                                    <td><?= htmlspecialchars(date("d-m-Y", strtotime($rec['tanggal']))) ?></td>
                                    <td><?= htmlspecialchars($rec['waktu_pengambilan']) ?></td>
                                    <td><?= htmlspecialchars($rec['waktu']) ?></td>
                                    <td><?= htmlspecialchars($rec['status_cesium']) ?></td>
                                    <td><?= htmlspecialchars($rec['ion_pump']) ?></td>
                                    <td><?= htmlspecialchars($rec['oven_monitor_cbt']) ?></td>
                                    <td><?= htmlspecialchars($rec['oven_monitor_vcxo']) ?></td>
                                    <td><?= htmlspecialchars($rec['vcxo_control_voltage']) ?></td>
                                    <td><?= htmlspecialchars($rec['c_field_current']) ?></td>
                                    <td><?= htmlspecialchars($rec['microwave_signal_a']) ?></td>
                                    <td><?= htmlspecialchars($rec['microwave_signal_b']) ?></td>
                                    <td><?= htmlspecialchars($rec['electron_multiplier']) ?></td>
                                    <td><?= htmlspecialchars($rec['signal_gain']) ?></td>
                                    <td><?= htmlspecialchars($rec['beurer_temp']) ?></td>
                                    <td><?= htmlspecialchars($rec['beurer_humid']) ?></td>
                                    <td><?= htmlspecialchars($rec['pintu_temp']) ?></td>
                                    <td><?= htmlspecialchars($rec['pintu_humid']) ?></td>
                                    <td><?= htmlspecialchars($rec['alat_temp']) ?></td>
                                    <td><?= htmlspecialchars($rec['alat_humid']) ?></td>
                                    <td class="note-col"><?= htmlspecialchars($rec['keterangan']) ?></td>
                                    <td><strong><?= htmlspecialchars($rec['operator']) ?></strong></td>
                                    <td>
                                        <div class="btn-group action-btn-group">
                                            <a href="?action=detail&id=<?= $rec['id'] ?>" class="btn btn-sm btn-info" title="Detail"><i class="fas fa-eye"></i></a>
                                            <a href="?action=form&id=<?= $rec['id'] ?>" class="btn btn-sm btn-warning" title="Edit"><i class="fas fa-edit"></i></a>
                                            <a href="#" onclick="confirmDelete(<?= $rec['id'] ?>)" class="btn btn-sm btn-danger" title="Delete"><i class="fas fa-trash"></i></a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <?php elseif ($action === 'form'): ?>
        <div class="row justify-content-center">
             <div class="col-lg-10">
                <div class="card card-form">
                    <div class="card-header"><h3 class="card-title"><?= isset($record['id']) ? 'Edit Pengecekan' : 'Create New Pengecekan' ?></h3></div>
                    <div class="card-body">
                        <form action="<?= $_SERVER['PHP_SELF'] ?>" method="POST">
                            <input type="hidden" name="action" value="save">
                            <?php if (isset($record['id'])): ?><input type="hidden" name="id" value="<?= val('id') ?>"><?php endif; ?>
                            <h5>Informasi Umum</h5>
                            <div class="row g-3 mb-4">
                                <div class="col-md-3"><label class="form-label">Tanggal</label><input type="date" class="form-control" name="tanggal" value="<?= val('tanggal') ?>" required></div>
                                <div class="col-md-3"><label class="form-label">Waktu</label><input type="time" class="form-control" name="waktu" value="<?= val('waktu') ?>" step="1" required></div>
                                <div class="col-md-3"><label class="form-label">Operator</label><input type="text" class="form-control" name="operator" value="<?= val('operator') ?>" required></div>
                                <div class="col-md-3"><label class="form-label">Sesi</label><select name="waktu_pengambilan" class="form-select" required><option value="P" <?= (val('waktu_pengambilan') == 'P') ? 'selected' : '' ?>>Pagi</option><option value="S" <?= (val('waktu_pengambilan') == 'S') ? 'selected' : '' ?>>Sore</option></select></div>
                            </div>
                            <h5>Parameter Status</h5>
                            <div class="row g-3 mb-4">
                                <?php foreach ($parameters as $key => $label): ?>
                                <div class="col-md-4"><label class="form-label"><?= $label ?></label><input type="text" class="form-control" name="<?= $key ?>" value="<?= val($key) ?>"></div>
                                <?php endforeach; ?>
                            </div>
                            <h5>Temperatur & Humidity</h5>
                            <div class="row g-3 mb-4">
                                <?php foreach ($tempHumidParams as $key => $label): ?>
                                <div class="col-md-4"><label class="form-label"><?= $label ?></label><input type="text" class="form-control" name="<?= $key ?>" value="<?= val($key) ?>"></div>
                                <?php endforeach; ?>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Keterangan / Note</label>
                                <textarea class="form-control" name="keterangan" rows="3"><?= val('keterangan') ?></textarea>
                            </div>
                            <div class="d-flex justify-content-between">
                                <a href="<?= $_SERVER['PHP_SELF'] ?>" class="btn btn-secondary">Kembali</a>
                                <button type="submit" class="btn btn-primary">Simpan Data</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        
        <?php elseif ($action === 'detail'): ?>
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card card-detail">
                    <div class="card-header"><h3>Detail Pengecekan</h3></div>
                    <div class="card-body">
                        <div class="detail-box">
<?php
$tanggal_formatted = date('d/m/Y', strtotime($record['tanggal']));
$waktu_formatted = $record['waktu'];
echo "Tanggal & Waktu: " . htmlspecialchars($tanggal_formatted . ', ' . $waktu_formatted) . "\n";
echo "Operator: " . htmlspecialchars($record['operator']) . "\n";
echo "Sesi: " . htmlspecialchars($record['waktu_pengambilan'] == 'P' ? 'Pagi' : 'Sore') . "\n\n";
echo "--- PARAMETER UTAMA ---\n";
foreach ($parameters as $key => $label) {
    echo htmlspecialchars(str_pad($label, 30) . ": " . ($record[$key] ?? '-')) . "\n";
}
echo "\n--- TEMPERATUR & HUMIDITY ---\n";
echo htmlspecialchars(str_pad("BEURER HM 16", 30) . ": " . (val('beurer_temp')) . " °C / " . (val('beurer_humid')) . " %") . "\n";
echo htmlspecialchars(str_pad("Pintu", 30) . ": " . (val('pintu_temp')) . " °C / " . (val('pintu_humid')) . " %") . "\n";
echo htmlspecialchars(str_pad("Atas Alat", 30) . ": " . (val('alat_temp')) . " °C / " . (val('alat_humid')) . " %") . "\n\n";
echo "--- KETERANGAN ---\n";
echo htmlspecialchars($record['keterangan'] ?? 'Tidak ada keterangan.');
?>
                        </div>
                    </div>
                    <div class="card-footer text-center">
                        <a href="<?= $_SERVER['PHP_SELF'] ?>" class="btn btn-primary">Kembali ke Daftar</a>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function confirmDelete(id) {
            if (confirm("Apakah Anda yakin ingin menghapus data ini?")) {
                const form = document.createElement("form");
                form.method = "POST";
                form.action = "<?= $_SERVER['PHP_SELF'] ?>";
                form.innerHTML = `<input type="hidden" name="id" value="${id}"><input type="hidden" name="action" value="delete">`;
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
</body>
</html>
<?php $conn->close(); ?>