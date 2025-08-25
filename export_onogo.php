<?php
// Menonaktifkan error reporting agar tidak merusak file Excel
error_reporting(0);
ini_set('display_errors', 0);

// --- 1. PENGATURAN & KONEKSI DATABASE ---
$hostname = "localhost"; $username = "root"; $password = ""; $database_name = "monitoring_jam"; $port = 3307;
$conn = mysqli_connect($hostname, $username, $password, $database_name, $port);
if (mysqli_connect_errno()) { die("Koneksi Gagal"); }
mysqli_set_charset($conn, "utf8mb4");

// --- 2. TENTUKAN LAPORAN BERDASARKAN PARAMETER URL ---
$report_type = $_GET['report'] ?? '';
$tableName = '';
$judulLaporan = 'Laporan Onogo';

switch ($report_type) {
    case 'tvri':
        $tableName = 'logbook_onogo';
        $judulLaporan = 'Laporan Check Time Signal Onogo (TVRI)';
        break;
    case 'rri':
        $tableName = 'logbook_onogorri';
        $judulLaporan = 'Laporan Check Time Signal Onogo (RRI)';
        break;
    case 'radiopantai':
        $tableName = 'logbook_onogoradio';
        $judulLaporan = 'Laporan Check Time Signal Onogo (Radio Pantai)';
        break;
    default:
        die("Jenis laporan tidak valid.");
}

// --- 3. PENGATURAN NAMA FILE & HEADER ---
$filename = str_replace(' ', '_', $judulLaporan) . "_" . date('Y-m-d') . ".xls";
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=\"$filename\"");

// --- 4. AMBIL DATA DARI TABEL YANG SUDAH DITENTUKAN ---
$sql = "SELECT * FROM `{$tableName}` ORDER BY tanggal_pengecekan DESC, id DESC";
$result = mysqli_query($conn, $sql);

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
        .header-utama { background-color: #0056b3; color: white; font-weight: bold; }
        .sub-header { background-color: #0069d9; color: white; font-weight: bold; }
        .baris-genap { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h3><?= htmlspecialchars($judulLaporan) ?></h3>
    <p>Diekspor pada: <?= date('d-m-Y H:i:s') ?></p>
    <table>
        <thead>
            <tr>
                <th class="header-utama" rowspan="2">No</th><th class="header-utama" rowspan="2">Stakeholder</th><th class="header-utama" rowspan="2">Tanggal Pengecekan</th>
                <th class="header-utama" rowspan="2">OPT</th><th class="header-utama" rowspan="2">Tanggal File Data</th><th class="header-utama" colspan="24">Jam (UTC)</th>
                <th class="header-utama" rowspan="2">Keterangan</th>
            </tr>
            <tr class="sub-header">
                <?php for ($i = 0; $i < 24; $i++): ?><th><?= $i ?></th><?php endfor; ?>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php $no = 1; while($row = mysqli_fetch_assoc($result)): ?>
                    <tr<?= ($no % 2 == 0) ? ' class="baris-genap"' : '' ?>>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['stakeholder']) ?></td>
                        <td><?= htmlspecialchars($row['tanggal_pengecekan']) ?></td>
                        <td><?= htmlspecialchars($row['operator']) ?></td>
                        <td><?= htmlspecialchars(date('d F Y', strtotime($row['tanggal_pengecekan']))) ?></td>
                        <?php for ($i = 0; $i < 24; $i++): ?>
                            <td><?= htmlspecialchars($row['jam_' . $i]) ?></td>
                        <?php endfor; ?>
                        <td><?= htmlspecialchars($row['keterangan']) ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="30">Tidak ada data untuk diekspor.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
<?php
mysqli_close($conn);
exit();
?>