<?php
header('Content-Type: application/json');

// --- PENGATURAN & KONEKSI DATABASE ---
$host = 'localhost:3307';
$user = 'root';
$pass = '';
$db   = 'monitoring_jam';
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    echo json_encode(['error' => 'Koneksi Gagal']);
    exit();
}
mysqli_set_charset($conn, "utf8mb4");

// Fungsi bantuan untuk mengambil data dari tabel tertentu
function getCesiumData($conn, $tableName, $limit = 15) {
    $sql = "SELECT * FROM (SELECT * FROM `{$tableName}` ORDER BY `tanggal` DESC, `waktu` DESC LIMIT ?) AS sub ORDER BY `tanggal` ASC, `waktu` ASC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $limit);
    $stmt->execute();
    $result = $stmt->get_result();

    $labels = [];
    $datasets = [
        'ion_pump' => [], 'vcxo_control_voltage' => [], 'c_field_current' => [], 'electron_multiplier' => [],
        'oven_monitor_cbt' => [], 'microwave_signal_a' => [], 'microwave_signal_b' => [], 'signal_gain' => [], 'oven_monitor_vcxo' => []
    ];

    while($row = $result->fetch_assoc()) {
        $labels[] = date('d/m', strtotime($row['tanggal']));
        foreach($datasets as $key => &$value) {
            $value[] = (float)($row[$key] ?? null);
        }
    }
    $stmt->close();
    return ['labels' => $labels, 'datasets' => $datasets];
}

// Ambil data untuk kedua jam
$cesium1_data = getCesiumData($conn, 'pengecekan');
$cesium2_data = getCesiumData($conn, 'pengecekan_cesium2');

$conn->close();

// Kembalikan data dalam format JSON yang berisi data untuk kedua jam
echo json_encode([
    'cesium1' => $cesium1_data,
    'cesium2' => $cesium2_data
]);
?>