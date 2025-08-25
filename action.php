<?php
// action.php

// Pastikan Anda punya file ini dan konfigurasinya benar
require_once 'db_connect.php'; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Memproses permintaan penghapusan
    if (isset($_POST['action']) && $_POST['action'] === 'delete' && isset($_POST['id'])) {
        $id = (int)$_POST['id'];
        
        if ($id > 0) {
            // Gunakan prepared statement untuk keamanan
            $stmt = $conn->prepare("DELETE FROM pengecekan WHERE id = ?");
            $stmt->bind_param("i", $id);
            
            // Eksekusi query
            if ($stmt->execute()) {
                // Jika berhasil, kembali ke halaman utama
                header("Location: index.php");
                exit();
            } else {
                // Jika gagal, tampilkan pesan error
                die("Error deleting record: " . $stmt->error);
            }
            $stmt->close();
        }
    }
}

// Jika akses tidak sah, arahkan kembali
header("Location: index.php");
exit();

?>