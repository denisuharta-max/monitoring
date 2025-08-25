<?php
// FILE: logbook_error_crud.php (Dengan Perbaikan Layout)
session_start();

// --- BAGIAN LOGIKA BACKEND (PHP) ---
if (isset($_GET['action'])) {
    ob_start(); 
    $hostname = "localhost"; $username = "root"; $password = ""; $database_name = "monitoring_jam"; $port = 3307;
    $conn = mysqli_connect($hostname, $username, $password, $database_name, $port);
    if (!$conn) {
        ob_end_clean(); header('Content-Type: application/json'); http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Koneksi Gagal: ' . mysqli_connect_error()]);
        exit();
    }
    date_default_timezone_set('Asia/Jakarta'); mysqli_set_charset($conn, "utf8mb4");
    $action = $_GET['action'];
    $table_name = 'logbook_error';
    $upload_dir = 'uploads/';
    $response_data = []; 

    switch ($action) {
        case 'read':
            $sql = "SELECT * FROM `{$table_name}` ORDER BY `log_tanggal` DESC, `log_pukul` DESC";
            $result = mysqli_query($conn, $sql);
            if ($result) {
                while($row = mysqli_fetch_assoc($result)) {
                    $response_data[] = [
                        'id' => $row['id'], 'logHari' => $row['log_hari'], 'logTanggal' => $row['log_tanggal'],
                        'logPukul' => $row['log_pukul'], 'logKendala' => $row['log_kendala'], 'logSolusi' => $row['log_solusi'],
                        'logGambar' => $row['log_gambar'] ? $upload_dir . $row['log_gambar'] : null
                    ];
                }
            }
            break;

        case 'create':
            $logHari = $_POST['logHari'] ?? ''; $logTanggal = $_POST['logTanggal'] ?? ''; $logPukul = $_POST['logPukul'] ?? '';
            $logKendala = $_POST['logKendala'] ?? ''; $logSolusi = $_POST['logSolusi'] ?? '';
            $gambar_path = null;
            if (isset($_FILES['logGambar']) && $_FILES['logGambar']['error'] == 0) {
                $file_extension = pathinfo($_FILES["logGambar"]["name"], PATHINFO_EXTENSION);
                $file_name = time() . '_' . uniqid() . '.' . $file_extension;
                $target_file = $upload_dir . $file_name;
                if (move_uploaded_file($_FILES["logGambar"]["tmp_name"], $target_file)) { $gambar_path = $file_name; }
            }
            $sql = "INSERT INTO `{$table_name}` (log_hari, log_tanggal, log_pukul, log_kendala, log_solusi, log_gambar) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, 'ssssss', $logHari, $logTanggal, $logPukul, $logKendala, $logSolusi, $gambar_path);
            if (mysqli_stmt_execute($stmt)) { $response_data = ['status' => 'success']; } else { http_response_code(500); $response_data = ['status' => 'error', 'message' => mysqli_stmt_error($stmt)]; }
            mysqli_stmt_close($stmt);
            break;

        case 'update':
             $id = $_POST['id'] ?? null; $logHari = $_POST['logHari'] ?? ''; $logTanggal = $_POST['logTanggal'] ?? '';
             $logPukul = $_POST['logPukul'] ?? ''; $logKendala = $_POST['logKendala'] ?? ''; $logSolusi = $_POST['logSolusi'] ?? '';
             if(is_numeric($id)) {
                // Catatan: Logika update gambar memerlukan langkah tambahan (menghapus file lama, dll)
                // Kode ini hanya mengupdate data teks untuk menjaga kesederhanaan.
                $sql = "UPDATE `{$table_name}` SET log_hari=?, log_tanggal=?, log_pukul=?, log_kendala=?, log_solusi=? WHERE id=?";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, 'sssssi', $logHari, $logTanggal, $logPukul, $logKendala, $logSolusi, $id);
                if (mysqli_stmt_execute($stmt)) { $response_data = ['status' => 'success']; } else { http_response_code(500); $response_data = ['status' => 'error', 'message' => mysqli_stmt_error($stmt)]; }
                mysqli_stmt_close($stmt);
             } else { http_response_code(400); $response_data = ['status' => 'error', 'message' => 'ID untuk update tidak valid.']; }
             break;

        case 'delete':
            $input = json_decode(file_get_contents('php://input'), true);
            $id = $input['id'];
            if (is_numeric($id)) {
                $sql_select = "SELECT log_gambar FROM `{$table_name}` WHERE id = ?";
                $stmt_select = mysqli_prepare($conn, $sql_select);
                mysqli_stmt_bind_param($stmt_select, 'i', $id);
                mysqli_stmt_execute($stmt_select);
                $result = mysqli_stmt_get_result($stmt_select);
                $row = mysqli_fetch_assoc($result);
                if ($row && $row['log_gambar'] && file_exists($upload_dir . $row['log_gambar'])) {
                    unlink($upload_dir . $row['log_gambar']);
                }
                mysqli_stmt_close($stmt_select);
                $sql = "DELETE FROM `{$table_name}` WHERE id = ?";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, 'i', $id);
                if (mysqli_stmt_execute($stmt)) { $response_data = ['status' => 'success']; } else { http_response_code(500); $response_data = ['status' => 'error', 'message' => mysqli_stmt_error($stmt)]; }
                mysqli_stmt_close($stmt);
            } else { http_response_code(400); $response_data = ['status' => 'error', 'message' => 'ID tidak valid.']; }
            break;
    }

    ob_end_clean();
    header('Content-Type: application/json');
    echo json_encode($response_data);
    mysqli_close($conn);
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Logbook System Error</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f4f9; color: #333; margin: 0; padding: 20px; }
        .container { max-width: 95%; margin: auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #0050a0; padding-bottom: 10px; }
        .header h1 { color: #002dcf; margin: 0; }
        .header h2 { color: #495057; margin: 5px 0; font-weight: 400; }
        .controls-header { display: flex; justify-content: flex-start; gap: 10px; margin-bottom: 20px; }
        .btn, .btn-outline-dark { padding: 10px 15px; border-radius: 5px; font-size: 14px; font-weight: bold; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; text-decoration: none; transition: background-color 0.3s, color 0.3s; }
        .btn { border: none; color: white; }
        .btn-outline-dark { border: 1px solid #343a40; color: #343a40; background-color: transparent; }
        .btn-outline-dark:hover { background-color: #343a40; color: white; }
        .btn-create { background-color: #007bff; }
        .btn-refresh { background-color: #6c757d; }
        .form-container { background-color: #e9ecef; padding: 20px; border-radius: 8px; margin-bottom: 20px; }
        .form-container h3 { text-align: center; margin-top: 0; }
        .form-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 15px; }
        .form-group { display: flex; flex-direction: column; }
        .form-group.full-width { grid-column: 1 / -1; }
        .form-group label { margin-bottom: 5px; font-weight: bold; }
        .form-group input, .form-group textarea { padding: 10px; border: 1px solid #ced4da; border-radius: 4px; font-size: 1em; }
        .form-group textarea { resize: vertical; min-height: 80px; }
        #imagePreview { display: none; max-width: 200px; max-height: 200px; margin-top: 10px; border: 1px solid #ddd; border-radius: 4px; object-fit: cover; }
        .form-actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px; }
        .btn-save { background-color: #28a745; }
        .btn-cancel { background-color: #dc3545; }
        .table-container { width: 100%; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px 15px; text-align: left; border: 1px solid #ccc; vertical-align: top; }
        thead { background-color: #0056b3; color: white; }
        tbody tr:nth-child(even) { background-color: #f8f9fa; }
        td img { max-width: 250px; max-height: 250px; border-radius: 5px; margin-top: 10px; display: block; cursor: pointer; }
        .action-cell { min-width: 140px; text-align: center; }
        .action-btn { border: none; color: white; padding: 6px 10px; border-radius: 4px; cursor: pointer; margin: 2px 3px; font-size: 14px; }
        .btn-view { background-color: #17a2b8; }
        .btn-edit { background-color: #ffc107; }
        .btn-delete { background-color: #dc3545; }
        #form-wrapper { display: none; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header"> <h1>LOGBOOK SYSTEM ERROR</h1> <h2>SISTEM TANDA WAKTU NASIONAL</h2> </div>
        <div class="controls-header">
            <a href="monitoring.php" class="btn btn-outline-dark"><i class="fas fa-arrow-left"></i> Kembali</a>
            <button class="btn btn-create" onclick="handleCreateNew()"><i class="fas fa-plus"></i> Create New</button>
            <button class="btn btn-refresh" onclick="handleRefresh()"><i class="fas fa-sync-alt"></i> Refresh</button>
            <a href="export_log_error.php" class="btn" style="background-color: #1D6F42;"><i class="fas fa-file-excel"></i> Export to Excel</a>
        </div>
        
        <div id="form-wrapper">
            <div class="form-container">
                <h3 id="form-title">Tambah Log Error Baru</h3>
                <form id="logbookForm" onsubmit="event.preventDefault(); handleSubmit();">
                    <div class="form-grid">
                        <div class="form-group"> <label for="logHari">Hari</label> <input type="text" id="logHari" name="logHari" placeholder="Contoh: Senin" required> </div>
                        <div class="form-group"> <label for="logTanggal">Tanggal</label> <input type="date" id="logTanggal" name="logTanggal" required> </div>
                        <div class="form-group"> <label for="logPukul">Pukul</label> <input type="time" id="logPukul" name="logPukul" step="1" required> </div>
                    </div>
                    <div class="form-group full-width" style="margin-top: 15px;"> <label for="logKendala">Update Kendala</label> <textarea id="logKendala" name="logKendala" placeholder="Jelaskan kendala yang terjadi" required></textarea> </div>
                    <div class="form-group full-width"> <label for="logSolusi">Update Solusi</label> <textarea id="logSolusi" name="logSolusi" placeholder="Jelaskan solusi yang diterapkan" required></textarea> </div>
                    <div class="form-group full-width"> <label for="logGambar">Upload Gambar Kendala (Opsional)</label> <input type="file" id="logGambar" name="logGambar" accept="image/*"> <img id="imagePreview" src="#" alt="Pratinjau Gambar"/> </div>
                    <div class="form-actions"> <button type="button" class="btn btn-cancel" onclick="hideForm()"><i class="fas fa-arrow-left"></i> Cancel</button> <button type="submit" class="btn btn-save"><i class="fas fa-save"></i> Save</button> </div>
                </form>
            </div>
        </div>

        <div class="table-container">
            <table id="logbookTable">
                <thead> <tr> <th>NO</th><th>HARI</th><th>TANGGAL</th><th>PUKUL</th><th>UPDATE KENDALA DAN SOLUSI</th><th>AKSI</th> </tr> </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
    
    <script>
        let logbookData = []; let currentEditId = null; const form = document.getElementById('logbookForm'); const imageInput = document.getElementById('logGambar'); const imagePreview = document.getElementById('imagePreview');
        async function fetchLogbookData() { try { const response = await fetch('?action=read&t=' + new Date().getTime()); if (!response.ok) throw new Error('Gagal mengambil data dari server'); logbookData = await response.json(); renderTable(); } catch (error) { console.error("Fetch Error:", error); alert(error.message); } }
        function renderTable() { const tableBody = document.querySelector("#logbookTable tbody"); tableBody.innerHTML = ""; logbookData.forEach((entry, index) => { const newRow = tableBody.insertRow(); const date = new Date(entry.logTanggal + 'T00:00:00'); const tanggalFormatted = date.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }); const gambarHTML = entry.logGambar ? `<br><img src="${entry.logGambar}" alt="Bukti Kendala" onclick="window.open('${entry.logGambar}', '_blank')">` : ''; newRow.innerHTML = `<td>${index + 1}</td><td>${entry.logHari}</td><td>${tanggalFormatted}</td><td>${entry.logPukul}</td><td><b>Kendala:</b> ${entry.logKendala}<br><br><b>Solusi:</b> ${entry.logSolusi}${gambarHTML}</td><td class="action-cell"><button class="action-btn btn-view" onclick="handleView(${entry.id})"><i class="fas fa-eye"></i></button><button class="action-btn btn-edit" onclick="handleEdit(${entry.id})"><i class="fas fa-edit"></i></button><button class="action-btn btn-delete" onclick="handleDelete(${entry.id})"><i class="fas fa-trash"></i></button></td>`; }); }
        imageInput.onchange = evt => { const [file] = imageInput.files; if (file) { imagePreview.src = URL.createObjectURL(file); imagePreview.style.display = 'block'; } else { imagePreview.style.display = 'none'; }};
        function showForm(title) { document.getElementById('form-title').textContent = title; document.getElementById('form-wrapper').style.display = 'block'; window.scrollTo(0, 0); }
        function hideForm() { document.getElementById('form-wrapper').style.display = 'none'; }
        function resetForm() { form.reset(); imagePreview.src = '#'; imagePreview.style.display = 'none'; currentEditId = null; }
        function handleCreateNew() { resetForm(); showForm('Tambah Log Error Baru'); }
        async function handleRefresh() { try { await fetchLogbookData(); alert('Data berhasil dimuat ulang.'); } catch(e) {} }
        function handleEdit(id) { const entry = logbookData.find(e => e.id == id); if (!entry) return; resetForm(); currentEditId = id; document.getElementById('logHari').value = entry.logHari; document.getElementById('logTanggal').value = entry.logTanggal; document.getElementById('logPukul').value = entry.logPukul; document.getElementById('logKendala').value = entry.logKendala; document.getElementById('logSolusi').value = entry.logSolusi; if (entry.logGambar) { imagePreview.src = entry.logGambar; imagePreview.style.display = 'block'; } showForm('Edit Log Error'); }
        function handleView(id) { const entry = logbookData.find(e => e.id == id); if (!entry) return; const date = new Date(entry.logTanggal + 'T00:00:00'); const tanggalFormatted = date.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' }); const gambarInfo = entry.logGambar ? "Ya (Gambar terlampir)" : "Tidak ada"; let details = `HARI: ${entry.logHari}\nTANGGAL: ${tanggalFormatted}\nPUKUL: ${entry.logPukul}\n\nKENDALA:\n${entry.logKendala}\n\nSOLUSI:\n${entry.logSolusi}\n\nGAMBAR: ${gambarInfo}`; alert(details.replace(/^ +/gm, '')); }
        async function handleDelete(id) { if (confirm(`Apakah Anda yakin ingin menghapus log ini?`)) { try { const response = await fetch('?action=delete', { method: 'POST', headers: {'Content-Type': 'application/json'}, body: JSON.stringify({id: id}) }); const result = await response.json(); if(result.status !== 'success') throw new Error(result.message || 'Gagal menghapus data'); await fetchLogbookData(); } catch(error) { console.error("Delete Error:", error); alert(error.message); } } }
        async function handleSubmit() { const formData = new FormData(form); let url = '?action=create'; if (currentEditId) { url = '?action=update'; formData.append('id', currentEditId); } try { const response = await fetch(url, { method: 'POST', body: formData }); const result = await response.json(); if (result.status !== 'success') throw new Error(result.message || 'Gagal menyimpan data'); await fetchLogbookData(); hideForm(); resetForm(); } catch(error) { console.error("Submit Error:", error); alert(error.message); } }
        document.addEventListener('DOMContentLoaded', () => { fetchLogbookData(); });
    </script>
</body>
</html>