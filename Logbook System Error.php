<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Logbook System Error - Sistem Tanda Waktu Nasional</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f4f9;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 95%;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #0050a0;
            padding-bottom: 10px;
        }
        .header h1 { color: #002dcf; margin: 0; }
        .header h2 { color: #495057; margin: 5px 0; font-weight: 400; }

        .controls-header {
            display: flex;
            justify-content: flex-start;
            gap: 10px;
            margin-bottom: 20px;
        }
        .btn, .btn-outline-dark {
            padding: 10px 15px;
            border-radius: 5px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            transition: background-color 0.3s, color 0.3s;
        }
        .btn { border: none; color: white; }
        
        /* ✨ CSS BARU UNTUK TOMBOL KEMBALI ✨ */
        .btn-outline-dark {
            border: 1px solid #343a40;
            color: #343a40;
            background-color: transparent;
        }
        .btn-outline-dark:hover {
            background-color: #343a40;
            color: white;
        }

        .btn-create { background-color: #007bff; }
        .btn-create:hover { background-color: #0069d9; }
        .btn-refresh { background-color: #6c757d; }
        .btn-refresh:hover { background-color: #5a6268; }

        /* Sisa CSS Anda tetap sama... */
        .form-container { background-color: #e9ecef; padding: 20px; border-radius: 8px; margin-bottom: 20px; }
        .form-container h3 { text-align: center; margin-top: 0; }
        .form-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 15px; }
        .form-group { display: flex; flex-direction: column; }
        .form-group.full-width { grid-column: 1 / -1; }
        .form-group label { margin-bottom: 5px; font-weight: bold; }
        .form-group input, .form-group textarea { padding: 10px; border: 1px solid #ced4da; border-radius: 4px; font-size: 1em; }
        .form-group textarea { resize: vertical; min-height: 80px; }
        #imagePreview { max-width: 200px; max-height: 200px; margin-top: 10px; border: 1px solid #ddd; border-radius: 4px; object-fit: cover; }
        .form-actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 20px; }
        .btn-save { background-color: #28a745; }
        .btn-cancel { background-color: #dc3545; }
        .table-container { width: 100%; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px 15px; text-align: left; border: 1px solid #ccc; vertical-align: top; }
        thead { background-color: #0056b3; color: white; }
        tbody tr:nth-child(even) { background-color: #f8f9fa; }
        td img { max-width: 250px; max-height: 250px; border-radius: 5px; margin-top: 10px; display: block; }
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
        <div class="header">
            <h1>LOGBOOK SYSTEM ERROR</h1>
            <h2>SISTEM TANDA WAKTU NASIONAL</h2>
        </div>

        <div class="controls-header">
            <a href="monitoring.php" class="btn btn-outline-dark">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <button class="btn btn-create" onclick="handleCreateNew()">
                <i class="fas fa-plus"></i> Create New
            </button>
            <button class="btn btn-refresh" onclick="handleRefresh()">
                <i class="fas fa-sync-alt"></i> Refresh
            </button>
        </div>

        <div id="form-wrapper">
            <div class="form-container">
                <h3 id="form-title">Tambah Log Error Baru</h3>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="logHari">Hari</label>
                        <input type="text" id="logHari" placeholder="Contoh: Senin" required>
                    </div>
                    <div class="form-group">
                        <label for="logTanggal">Tanggal</label>
                        <input type="date" id="logTanggal" required>
                    </div>
                    <div class="form-group">
                        <label for="logPukul">Pukul</label>
                        <input type="time" id="logPukul" step="1" required>
                    </div>
                </div>
                <div class="form-group full-width" style="margin-top: 15px;">
                    <label for="logKendala">Update Kendala</label>
                    <textarea id="logKendala" placeholder="Jelaskan kendala yang terjadi" required></textarea>
                </div>
                <div class="form-group full-width">
                    <label for="logSolusi">Update Solusi</label>
                    <textarea id="logSolusi" placeholder="Jelaskan solusi yang diterapkan" required></textarea>
                </div>
                <div class="form-group full-width">
                    <label for="logGambar">Upload Gambar Kendala (Opsional)</label>
                    <input type="file" id="logGambar" accept="image/*">
                    <img id="imagePreview" src="#" alt="Pratinjau Gambar"/>
                </div>
                <div class="form-actions">
                    <button class="btn btn-cancel" onclick="hideForm()"><i class="fas fa-arrow-left"></i> Cancel</button>
                    <button class="btn btn-save" onclick="handleSubmit()"><i class="fas fa-save"></i> Save</button>
                </div>
            </div>
        </div>

        <div class="table-container">
            <table id="logbookTable">
                <thead>
                    <tr>
                        <th>NO</th><th>HARI</th><th>TANGGAL</th><th>PUKUL</th><th>UPDATE KENDALA DAN SOLUSI</th><th>AKSI</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
    
    <script>
        let logbookData = [];
        let currentEditId = null;
        const imageInput = document.getElementById('logGambar');
        const imagePreview = document.getElementById('imagePreview');

        function saveData() { localStorage.setItem('errorLogbookData', JSON.stringify(logbookData)); }
        function loadData() { const data = localStorage.getItem('errorLogbookData'); logbookData = data ? JSON.parse(data) : []; }
        
        function renderTable() {
            const tableBody = document.querySelector("#logbookTable tbody");
            tableBody.innerHTML = "";
            logbookData.forEach((entry, index) => {
                const newRow = tableBody.insertRow();
                const date = new Date(entry.logTanggal + 'T00:00:00');
                const tanggalFormatted = date.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
                const gambarHTML = entry.logGambarData ? `<br><img src="${entry.logGambarData}" alt="Bukti Kendala">` : '';
                newRow.innerHTML = `<td>${index + 1}</td><td>${entry.logHari}</td><td>${tanggalFormatted}</td><td>${entry.logPukul}</td><td><b>Kendala:</b> ${entry.logKendala}<br><br><b>Solusi:</b> ${entry.logSolusi}${gambarHTML}</td><td class="action-cell"><button class="action-btn btn-view" onclick="handleView('${entry.id}')"><i class="fas fa-eye"></i></button><button class="action-btn btn-edit" onclick="handleEdit('${entry.id}')"><i class="fas fa-edit"></i></button><button class="action-btn btn-delete" onclick="handleDelete('${entry.id}')"><i class="fas fa-trash"></i></button></td>`;
            });
        }
        
        imageInput.onchange = evt => { const [file] = imageInput.files; if (file) { imagePreview.src = URL.createObjectURL(file); imagePreview.style.display = 'block'; } };
        function showForm(title) { document.getElementById('form-title').textContent = title; document.getElementById('form-wrapper').style.display = 'block'; window.scrollTo(0, 0); }
        function hideForm() { document.getElementById('form-wrapper').style.display = 'none'; }
        
        function resetForm() {
            document.getElementById('logHari').value = '';
            document.getElementById('logTanggal').value = '';
            document.getElementById('logPukul').value = '';
            document.getElementById('logKendala').value = '';
            document.getElementById('logSolusi').value = '';
            imageInput.value = '';
            imagePreview.src = '#';
            imagePreview.style.display = 'none';
            currentEditId = null;
        }
        
        function handleCreateNew() { resetForm(); showForm('Tambah Log Error Baru'); }
        function handleRefresh() { loadData(); renderTable(); alert('Data has been refreshed from local storage.'); }
        
        function handleEdit(id) {
            const entry = logbookData.find(e => e.id === id);
            if (!entry) return;
            resetForm();
            currentEditId = id;
            document.getElementById('logHari').value = entry.logHari;
            document.getElementById('logTanggal').value = entry.logTanggal;
            document.getElementById('logPukul').value = entry.logPukul;
            document.getElementById('logKendala').value = entry.logKendala;
            document.getElementById('logSolusi').value = entry.logSolusi;
            if (entry.logGambarData) { imagePreview.src = entry.logGambarData; imagePreview.style.display = 'block'; }
            showForm('Edit Log Error');
        }

        function handleView(id) {
            const entry = logbookData.find(e => e.id === id);
            if (!entry) return;
            const date = new Date(entry.logTanggal + 'T00:00:00');
            const tanggalFormatted = date.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
            const gambarInfo = entry.logGambarData ? "Ya (Gambar terlampir)" : "Tidak ada";
            let details = `HARI: ${entry.logHari}\nTANGGAL: ${tanggalFormatted}\nPUKUL: ${entry.logPukul}\n\nKENDALA:\n${entry.logKendala}\n\nSOLUSI:\n${entry.logSolusi}\n\nGAMBAR: ${gambarInfo}`;
            alert(details.replace(/^ +/gm, ''));
        }

        function handleDelete(id) { if (confirm(`Apakah Anda yakin ingin menghapus log ini?`)) { logbookData = logbookData.filter(e => e.id !== id); saveData(); renderTable(); } }
        
        function handleSubmit() {
            const entryData = { id: currentEditId || `log_${new Date().getTime()}`, logHari: document.getElementById('logHari').value, logTanggal: document.getElementById('logTanggal').value, logPukul: document.getElementById('logPukul').value, logKendala: document.getElementById('logKendala').value, logSolusi: document.getElementById('logSolusi').value, logGambarData: null };
            if (!entryData.logHari || !entryData.logTanggal || !entryData.logPukul || !entryData.logKendala || !entryData.logSolusi) { alert("Harap isi semua field teks (Hari, Tanggal, Pukul, Kendala, Solusi)."); return; }
            const gambarFile = imageInput.files[0];
            const saveEntry = (finalEntryData) => { if (currentEditId) { const index = logbookData.findIndex(e => e.id === currentEditId); logbookData[index] = finalEntryData; } else { logbookData.push(finalEntryData); } saveData(); renderTable(); hideForm(); resetForm(); };
            if (gambarFile) { const reader = new FileReader(); reader.onload = function(e) { entryData.logGambarData = e.target.result; saveEntry(entryData); }; reader.readAsDataURL(gambarFile); } else { if (currentEditId) { const oldEntry = logbookData.find(e => e.id === currentEditId); entryData.logGambarData = oldEntry.logGambarData; } saveEntry(entryData); }
        }

        document.addEventListener('DOMContentLoaded', () => { loadData(); renderTable(); });
    </script>
</body>
</html>