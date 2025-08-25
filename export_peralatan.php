<?php
// Menonaktifkan error reporting agar tidak merusak file Excel
error_reporting(0);
ini_set('display_errors', 0);

// --- 1. PENGATURAN & KONEKSI DATABASE ---
$hostname = "localhost";
$username = "root";
$password = "";
$database_name = "monitoring_jam";
$port = 3307;
$conn = mysqli_connect($hostname, $username, $password, $database_name, $port);
if (mysqli_connect_errno()) { die("Koneksi Gagal"); }
mysqli_set_charset($conn, "utf8mb4");

// --- 2. PENGATURAN NAMA FILE ---
$tableName = 'logbook_peralatan_pendukung';
$filename = "Laporan_Peralatan_Pendukung_" . date('Y-m-d') . ".xls";

// --- 3. HEADER UNTUK MEMBUAT FILE EXCEL ---
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=\"$filename\"");

// --- 4. DATA HEADER DARI APLIKASI (untuk struktur) ---
$equipmentList = [
    ['group' => '1. TP Link (switch Hub 1)', 'items' => ['power (On/merah)', 'Sistem (On)']],
    ['group' => '2. Switch Hub 2', 'items' => ['Power (On)']],
    ['group' => '3. Freqtime PDA 1 PPS', 'items' => ['power (On)', '1 PPS (On)', '10 MHz (Off)']],
    ['group' => '4. Symetricon PDA 10 MHz', 'items' => ['power (On)', '1 MHz (Off)', '5 MHz (Off)', '10 MHz (On)', 'LED 1-15 (On)']],
    ['group' => '5. NTP Server (Spectracom)', 'items' => ['Power (On)', 'Sync (On)', 'Fault (Off)']],
    ['group' => '6. NTP Server (S650)', 'items' => ['Sync (On)', 'Network (On)', 'Alarm (On)']],
    ['group' => '7. Microchip', 'items' => ['Status (On)', 'Alarm (Off)', 'Sync (On)', 'Output (On)']],
    ['group' => '8. Onogo Data Transync', 'items' => ['Alarm (Off)', '1 PPS (On)', 'Output (Off)']],
    ['group' => '9. Freqtime Switch FT-SW', 'items' => ['Local (On)', 'Remote (Off)', 'Power (On)', 'LED 1 (On)']],
    ['group' => '10. Universal Freq Counter', 'items' => ['Power (On)']],
    ['group' => '11. Keysight', 'items' => ['Power/Run (On)']],
    ['group' => '12. CISCO', 'items' => ['PVDM0 (On)', 'Telkom Hub (On)', 'Switch (On)', 'LAN 3 (On)', 'EN (On)', 'TVRI (On)', 'RRI (On)', 'Radio Pantai (On)']],
    ['group' => '13. UPS 1 (atas)', 'items' => ['Power (On)', 'Status 1-5 (On)']],
    ['group' => '14. UPS 2 (bawah)', 'items' => ['Power (On)', 'Status Baterai (4)', 'Status beban (1)']],
    ['group' => '15. Display Jam Digital', 'items' => ['Display Jam Lobby Gedung A (On)', 'Display Jam Museum (On)', 'Atas Ruang Jam Tanda Waktu (On)', 'Atas Gedung A (On)']]
];

// --- 5. AMBIL DATA DARI DATABASE ---
$sql = "SELECT * FROM {$tableName} ORDER BY datetime_pengecekan DESC";
$result = mysqli_query($conn, $sql);

// --- 6. BUAT STRUKTUR HTML UNTUK FILE EXCEL ---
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
        .sub-header { background-color: #0069d9; color: white; font-weight: normal; font-size: 9pt; }
        .baris-genap { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h3>Form Check List Peralatan Pendukung Sistem Tanda Waktu Nasional</h3>
    <p>Diekspor pada: <?= date('d-m-Y H:i:s') ?></p>
    
    <table>
        <thead>
            <tr>
                <th class="header-utama" rowspan="2">No</th>
                <th class="header-utama" rowspan="2">Date / Time (P/S)</th>
                <th class="header-utama" rowspan="2">OPT</th>
                <?php foreach ($equipmentList as $equip): ?>
                    <th class="header-utama" colspan="<?= count($equip['items']) ?>"><?= htmlspecialchars($equip['group']) ?></th>
                <?php endforeach; ?>
                <th class="header-utama" rowspan="2">Keterangan</th>
            </tr>
            <tr>
                <?php foreach ($equipmentList as $equip): ?>
                    <?php foreach ($equip['items'] as $item): ?>
                        <th class="sub-header"><?= htmlspecialchars($item) ?></th>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php $no = 1; while($row = mysqli_fetch_assoc($result)): ?>
                    <tr<?= ($no % 2 == 0) ? ' class="baris-genap"' : '' ?>>
                        <td><?= $no++ ?></td>
                        <td><?= htmlspecialchars($row['datetime_pengecekan']) ?></td>
                        <td><?= htmlspecialchars($row['operator']) ?></td>
                        <?php for ($i = 1; $i <= 47; $i++): ?>
                            <td><?= htmlspecialchars($row['val' . $i]) ?></td>
                        <?php endfor; ?>
                        <td><?= htmlspecialchars($row['keterangan']) ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr><td colspan="51">Tidak ada data.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
<?php
mysqli_close($conn);
exit();
?>