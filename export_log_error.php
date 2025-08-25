<?php
// FILE: export_log_error_url.php
session_start();
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=logbook_error_' . date('Ymd_His') . '.csv');

// Koneksi ke database
$hostname = "localhost";
$username = "root";
$password = "";
$database_name = "monitoring_jam";
$port = 3307;
$conn = mysqli_connect($hostname, $username, $password, $database_name, $port);

if (!$conn) {
    die("Koneksi Gagal: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

$output = fopen('php://output', 'w');
fputcsv($output, ['NO', 'HARI', 'TANGGAL', 'PUKUL', 'KENDALA', 'SOLUSI', 'URL GAMBAR']);

$table_name = 'logbook_error';
$upload_dir = 'http://' . $_SERVER['HTTP_HOST'] . '/uploads/'; // Ubah ini sesuai URL server Anda
$sql = "SELECT id, log_hari, log_tanggal, log_pukul, log_kendala, log_solusi, log_gambar FROM `{$table_name}` ORDER BY `log_tanggal` DESC, `log_pukul` DESC";
$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    $row_number = 1;
    while ($row = mysqli_fetch_assoc($result)) {
        $tanggal_formatted = date('d F Y', strtotime($row['log_tanggal']));
        $gambar_url = $row['log_gambar'] ? $upload_dir . $row['log_gambar'] : 'Tidak Ada';

        $data_row = [
            $row_number++,
            $row['log_hari'],
            $tanggal_formatted,
            $row['log_pukul'],
            $row['log_kendala'],
            $row['log_solusi'],
            $gambar_url
        ];
        fputcsv($output, $data_row);
    }
}

mysqli_close($conn);
fclose($output);
exit();
?>