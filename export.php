<?php
// Menonaktifkan error reporting agar tidak merusak file Excel
error_reporting(0);
ini_set('display_errors', 0);

// --- KONEKSI DATABASE ---
$hostname = "localhost"; $username = "root"; $password = ""; $database_name = "monitoring_jam"; $port = 3307;
$conn = mysqli_connect($hostname, $username, $password, $database_name, $port);
if (mysqli_connect_errno()) {
    echo "Koneksi Gagal: " . mysqli_connect_error();
    exit();
}
mysqli_set_charset($conn, "utf8mb4");

$report_type = isset($_GET['report']) ? $_GET['report'] : '';
$filename = "laporan_" . $report_type . "_" . date('Y-m-d') . ".xls";

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=\"$filename\"");

echo '<html><head><style>
    body { font-family: sans-serif; }
    table { border-collapse: collapse; width: 100%; }
    th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
    .header-utama { background-color: #0056b3; color: white; font-weight: bold; }
    .sub-header { background-color: #0069d9; color: white; font-weight: bold; }
    .baris-genap { background-color: #f2f2f2; }
</style></head><body>';

echo '<table>';

switch ($report_type) {
    
    case 'peralatan':
        // ... (kode untuk case 'peralatan' yang sudah ada, biarkan saja) ...
        break;

    // ==================================================================
    // --- TAMBAHKAN CASE BARU INI ---
    // ==================================================================
    case 'freqtime':
        $sql = "SELECT * FROM logbook_freqtime ORDER BY waktu_pengecekan DESC";
        $result = mysqli_query($conn, $sql);
        
        // --- Buat Header Tabel ---
        echo '<thead>
                <tr>
                    <th class="header-utama" rowspan="2">No</th>
                    <th class="header-utama" rowspan="2">Tanggal Pengecekan</th>
                    <th class="header-utama" rowspan="2">File Name (MID)</th>
                    <th class="header-utama" rowspan="2">Capacity (Kbps)</th>
                    <th class="header-utama" colspan="7">LED</th>
                    <th class="header-utama" rowspan="2">Keterangan</th>
                    <th class="header-utama" rowspan="2">OPT</th>
                </tr>
                <tr class="sub-header">
                    <th>Power</th><th>OSC</th><th>Ext</th><th>Normal</th><th>XYZ</th><th>GPS</th><th>NM1</th>
                </tr>
              </thead>';
              
        // --- Isi Data ---
        echo '<tbody>';
        $no = 1;
        while($row = mysqli_fetch_assoc($result)) {
            $rowClass = ($no % 2 == 0) ? ' class="baris-genap"' : '';
            echo '<tr' . $rowClass . '>';
            echo '<td>' . $no++ . '</td>';
            // Format tanggal agar lebih mudah dibaca
            $tanggal = date('d-m-Y H:i:s', strtotime($row['waktu_pengecekan']));
            echo '<td>' . htmlspecialchars($tanggal) . '</td>';
            echo '<td>' . htmlspecialchars($row['file_name_mid']) . '</td>';
            echo '<td>' . htmlspecialchars($row['capacity_kbps']) . '</td>';
            echo '<td>' . htmlspecialchars($row['led_power']) . '</td>';
            echo '<td>' . htmlspecialchars($row['led_osc']) . '</td>';
            echo '<td>' . htmlspecialchars($row['led_ext']) . '</td>';
            echo '<td>' . htmlspecialchars($row['led_normal']) . '</td>';
            echo '<td>' . htmlspecialchars($row['led_xyz']) . '</td>';
            echo '<td>' . htmlspecialchars($row['led_gps']) . '</td>';
            echo '<td>' . htmlspecialchars($row['led_nm1']) . '</td>';
            echo '<td>' . htmlspecialchars($row['keterangan']) . '</td>';
            echo '<td>' . htmlspecialchars($row['operator']) . '</td>';
            echo '</tr>';
        }
        echo '</tbody>';
        break;
        
    // ... (case lain bisa ditambahkan di sini) ...

    default:
        echo '<tr><td>Jenis laporan tidak valid.</td></tr>';
        break;
}

echo '</table>';
echo '</body></html>';

mysqli_close($conn);
exit();
?>