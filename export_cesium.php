<?php
// Menonaktifkan error reporting agar tidak merusak file Excel
error_reporting(0);
ini_set('display_errors', 0);

// --- 1. PENGATURAN & KONEKSI DATABASE ---
$host = 'localhost:3307';
$user = 'root';
$pass = '';
$db   = 'monitoring_jam';
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) { die("Koneksi gagal"); }

// --- 2. TENTUKAN TABEL BERDASARKAN PARAMETER URL ---
$jam = $_GET['jam'] ?? '1'; // Default ke jam 1 jika tidak dispesifikasi
$tableName = ($jam == '2') ? 'pengecekan_cesium2' : 'pengecekan';
$judul = "Monitoring Activity Jam Atom Cesium " . $jam;
$filename = "Laporan_Cesium_" . $jam . "_" . date('Y-m-d') . ".xls";

// --- 3. HEADER UNTUK MEMBUAT FILE EXCEL ---
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=\"$filename\"");

// --- 4. AMBIL DATA DARI DATABASE ---
$sql = "SELECT * FROM {$tableName} ORDER BY tanggal DESC, waktu DESC";
$result = $conn->query($sql);

// --- 5. BUAT STRUKTUR HTML UNTUK FILE EXCEL ---
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: sans-serif; font-size: 10pt; }
        table { border-collapse: collapse; }
        th, td { border: 1px solid #999; padding: 5px; text-align: center; vertical-align: middle; }
        .header-utama { background-color: #343a40; color: #ffffff; font-weight: bold; font-size: 11pt; }
        .sub-header1 { background-color: #495057; color: #ffffff; font-weight: bold; }
        .sub-header2 { background-color: #5a6268; color: #ffffff; font-weight: normal; font-size: 9pt; }
        .note-col { text-align: left; white-space: normal; width: 250px; }
    </style>
</head>
<body>
    <h3><?= htmlspecialchars($judul) ?></h3>
    <p>Diekspor pada: <?= date('d-m-Y H:i:s') ?></p>
    
    <table>
        <thead>
            <tr>
                <th class="header-utama" rowspan="3">No</th>
                <th class="header-utama" rowspan="3">Date</th>
                <th class="header-utama" rowspan="3">Time [P/S]</th>
                <th class="header-utama" rowspan="3">Time</th>
                <th class="header-utama" colspan="10">Parameter Primary Frequency Standard Cesium Clock</th>
                <th class="header-utama" colspan="6">Temperatur & Humidity</th>
                <th class="header-utama" rowspan="3">Note</th>
                <th class="header-utama" rowspan="3">OPT</th>
            </tr>
            <tr>
                <th class="sub-header1" rowspan="2">Status Cesium (A/CO)</th>
                <th class="sub-header1" rowspan="2">Ion Pump (µ)</th>
                <th class="sub-header1" colspan="2">Oven Monitor (v)</th>
                <th class="sub-header1">VCXO (%)</th>
                <th class="sub-header1" rowspan="2">C-Field Current (mA)</th>
                <th class="sub-header1" colspan="2">Microwave Signal for CBT</th>
                <th class="sub-header1" rowspan="2">Electron Multiplier (v)</th>
                <th class="sub-header1" rowspan="2">Signal Gain (%)</th>
                <th class="sub-header1" colspan="2">BEURER HM 16</th>
                <th class="sub-header1" colspan="2">1 (atas pintu)</th>
                <th class="sub-header1" colspan="2">2 (atas alat)</th>
            </tr>
            <tr class="sub-header2">
                <th>Cesium Beam Tube (CBT)</th>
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
            <?php if ($result->num_rows > 0): ?>
                <?php $i = 1; while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $i++ ?>.</td>
                        <td><?= htmlspecialchars(date("d-m-Y", strtotime($row['tanggal']))) ?></td>
                        <td><?= htmlspecialchars($row['waktu_pengambilan']) ?></td>
                        <td><?= htmlspecialchars($row['waktu']) ?></td>
                        <td><?= htmlspecialchars($row['status_cesium']) ?></td>
                        <td><?= htmlspecialchars($row['ion_pump']) ?></td>
                        <td><?= htmlspecialchars($row['oven_monitor_cbt']) ?></td>
                        <td><?= htmlspecialchars($row['oven_monitor_vcxo']) ?></td>
                        <td><?= htmlspecialchars($row['vcxo_control_voltage']) ?></td>
                        <td><?= htmlspecialchars($row['c_field_current']) ?></td>
                        <td><?= htmlspecialchars($row['microwave_signal_a']) ?></td>
                        <td><?= htmlspecialchars($row['microwave_signal_b']) ?></td>
                        <td><?= htmlspecialchars($row['electron_multiplier']) ?></td>
                        <td><?= htmlspecialchars($row['signal_gain']) ?></td>
                        <td><?= htmlspecialchars($row['beurer_temp']) ?></td>
                        <td><?= htmlspecialchars($row['beurer_humid']) ?></td>
                        <td><?= htmlspecialchars($row['pintu_temp']) ?></td>
                        <td><?= htmlspecialchars($row['pintu_humid']) ?></td>
                        <td><?= htmlspecialchars($row['alat_temp']) ?></td>
                        <td><?= htmlspecialchars($row['alat_humid']) ?></td>
                        <td class="note-col"><?= htmlspecialchars($row['keterangan']) ?></td>
                        <td><?= htmlspecialchars($row['operator']) ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="22">Tidak ada data untuk diekspor.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
<?php
$conn->close();
exit();
?>