<?php
// 1. Selalu mulai sesi di awal untuk bisa memanipulasinya
session_start();

// 2. Hapus semua variabel yang tersimpan dalam sesi
$_SESSION = array();

// 3. Hancurkan sesi secara permanen
session_destroy();

// 4. Arahkan pengguna kembali ke halaman login
// Ganti 'login.php' jika nama file login Anda berbeda (misal: index.php)
header("location: login.php");
exit; // Pastikan untuk keluar dari script setelah redirect
?>