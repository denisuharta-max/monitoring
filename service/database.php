<?php

$hostname = "localhost:3307";
$username = "root";
$password = "";
$database_name = "monitoring_jam";

$db = mysqli_connect($hostname, $username, $password, $database_name);

if($db->connect_error) {
    echo "koneksi database rusak";
    die("error!");

// Tambahkan di file koneksi Anda setelah koneksi berhasil
date_default_timezone_set('Asia/Jakarta');

}
?>