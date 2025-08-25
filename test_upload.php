<?php
// FILE: test_upload.php (Hanya untuk diagnosa upload)

// Aktifkan SEMUA laporan error
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Cek jika form sudah disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo '<h1>Hasil Diagnosa Upload:</h1>';

    $upload_dir = 'uploads/';

    // Tes 1: Apakah folder 'uploads' ada?
    echo "<h3>Tes 1: Mengecek folder '{$upload_dir}'...</h3>";
    if (is_dir($upload_dir)) {
        echo "<p style='color:green;'><b>SUKSES:</b> Folder '{$upload_dir}' ditemukan.</p>";
    } else {
        echo "<p style='color:red;'><b>GAGAL:</b> Folder '{$upload_dir}' TIDAK ditemukan. Silakan buat foldernya terlebih dahulu.</p>";
    }

    // Tes 2: Apakah folder 'uploads' bisa ditulisi oleh server?
    echo "<h3>Tes 2: Mengecek izin tulis (permission) folder '{$upload_dir}'...</h3>";
    if (is_writable($upload_dir)) {
        echo "<p style='color:green;'><b>SUKSES:</b> Server memiliki izin untuk menulis ke folder '{$upload_dir}'.</p>";
    } else {
        echo "<p style='color:red;'><b>GAGAL:</b> Server TIDAK memiliki izin untuk menulis ke folder '{$upload_dir}'. Ini adalah masalah permission pada folder.</p>";
    }

    // Tes 3: Apakah PHP menerima file?
    echo "<h3>Tes 3: Mengecek data file dari PHP (\$_FILES)...</h3>";
    echo "<pre>";
    print_r($_FILES);
    echo "</pre>";

    // Tes 4: Mencoba memindahkan file
    if (isset($_FILES['test_image']) && $_FILES['test_image']['error'] == 0) {
        echo "<h3>Tes 4: Mencoba memindahkan file yang di-upload...</h3>";
        $target_file = $upload_dir . basename($_FILES["test_image"]["name"]);

        if (move_uploaded_file($_FILES["test_image"]["tmp_name"], $target_file)) {
            echo "<p style='color:green;'><b>SUKSES:</b> File berhasil di-upload ke '{$target_file}'.</p>";
        } else {
            echo "<p style='color:red;'><b>GAGAL:</b> Fungsi move_uploaded_file() gagal. Kemungkinan besar karena masalah permission.</p>";
        }
    } else {
        echo "<h3>Tes 4: Tidak ada file yang diterima atau terjadi error saat upload.</h3>";
        if(isset($_FILES['test_image']['error'])) {
             echo "<p>Kode Error: " . $_FILES['test_image']['error'] . "</p>";
        }
    }

    echo "<hr><a href='test_upload.php'>Coba Lagi</a>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <title>Tes Upload File</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        form { border: 1px solid #ccc; padding: 20px; border-radius: 5px; }
        input { display: block; margin-top: 10px; font-size: 1.1em; }
    </style>
</head>
<body>
    <h1>Form Tes Upload Sederhana</h1>
    <p>Tes ini akan memeriksa apakah server Anda bisa menerima file dan menyimpannya di folder 'uploads'.</p>
    <form action="test_upload.php" method="post" enctype="multipart/form-data">
        <label for="test_image">Pilih file gambar kecil (di bawah 1MB):</label>
        <input type="file" name="test_image" id="test_image">
        <input type="submit" value="Upload Test">
    </form>
</body>
</html>