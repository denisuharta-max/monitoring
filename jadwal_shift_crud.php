<?php
// FILE: jadwal_shift_crud.php (Versi Final dengan Update Warna)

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
    $response_data = []; 

    switch ($action) {
        case 'load':
            $personel_sql = "SELECT id, nama_lengkap FROM `personel_shift` ORDER BY `id` ASC";
            $personel_result = mysqli_query($conn, $personel_sql);
            $personel_list = [];
            while($row = mysqli_fetch_assoc($personel_result)) {
                $personel_list[] = $row;
            }

            $shift_sql = "SELECT js.id_personel, ps.nama_lengkap, js.tanggal_shift FROM `jadwal_shift` js JOIN `personel_shift` ps ON js.id_personel = ps.id";
            $shift_result = mysqli_query($conn, $shift_sql);
            $shift_data = [];
            while($row = mysqli_fetch_assoc($shift_result)) {
                $key = date('Y-m', strtotime($row['tanggal_shift']));
                if (!isset($shift_data[$key])) { $shift_data[$key] = []; }
                $shift_data[$key][] = ['person' => $row['nama_lengkap'], 'date' => $row['tanggal_shift']];
            }
            
            $response_data = ['personel' => $personel_list, 'shiftData' => $shift_data];
            break;

        case 'addPersonel':
            $input = json_decode(file_get_contents('php://input'), true);
            $nama = $input['nama'] ?? '';
            if (!empty($nama)) {
                $sql = "INSERT INTO `personel_shift` (nama_lengkap) VALUES (?)";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, 's', $nama);
                if (mysqli_stmt_execute($stmt)) {
                    $response_data = ['status' => 'success', 'id' => mysqli_insert_id($conn)];
                } else { $response_data = ['status' => 'error', 'message' => 'Nama personel mungkin sudah ada.']; }
                mysqli_stmt_close($stmt);
            }
            break;

        case 'deletePersonel':
            $input = json_decode(file_get_contents('php://input'), true);
            $id = $input['id'] ?? 0;
            if (is_numeric($id)) {
                $sql = "DELETE FROM `personel_shift` WHERE id = ?";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, 'i', $id);
                if (mysqli_stmt_execute($stmt)) { $response_data = ['status' => 'success']; } else { $response_data = ['status' => 'error']; }
                mysqli_stmt_close($stmt);
            }
            break;

        case 'saveShifts':
            $input = json_decode(file_get_contents('php://input'), true);
            $shifts_to_save = $input['shifts'] ?? [];
            $bulan_tahun_key = $input['key'] ?? '';
            
            $personel_map = [];
            $personel_result = mysqli_query($conn, "SELECT id, nama_lengkap FROM `personel_shift`");
            while($row = mysqli_fetch_assoc($personel_result)) { $personel_map[$row['nama_lengkap']] = $row['id']; }

            mysqli_begin_transaction($conn);
            try {
                $sql_delete = "DELETE FROM `jadwal_shift` WHERE DATE_FORMAT(tanggal_shift, '%Y-%m') = ?";
                $stmt_delete = mysqli_prepare($conn, $sql_delete);
                mysqli_stmt_bind_param($stmt_delete, 's', $bulan_tahun_key);
                mysqli_stmt_execute($stmt_delete);
                mysqli_stmt_close($stmt_delete);

                if (!empty($shifts_to_save)) {
                    $sql_insert = "INSERT INTO `jadwal_shift` (id_personel, tanggal_shift) VALUES ";
                    $values = []; $params = []; $types = "";
                    foreach ($shifts_to_save as $shift) {
                        if (isset($personel_map[$shift['person']])) {
                            $values[] = "(?, ?)";
                            $params[] = $personel_map[$shift['person']];
                            $params[] = $shift['date'];
                            $types .= "is";
                        }
                    }
                    if (!empty($values)) {
                        $sql_insert .= implode(', ', $values);
                        $stmt_insert = mysqli_prepare($conn, $sql_insert);
                        mysqli_stmt_bind_param($stmt_insert, $types, ...$params);
                        mysqli_stmt_execute($stmt_insert);
                        mysqli_stmt_close($stmt_insert);
                    }
                }
                mysqli_commit($conn);
                $response_data = ['status' => 'success'];
            } catch (Exception $e) {
                mysqli_rollback($conn);
                $response_data = ['status' => 'error', 'message' => $e->getMessage()];
            }
            break;
    }
    ob_end_clean(); header('Content-Type: application/json');
    echo json_encode($response_data); mysqli_close($conn); exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Jadwal Shift (Save as Image)</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f4f9; color: #333; margin: 20px; }
        .container { max-width: 95%; margin: auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #0056b3; padding-bottom: 10px; }
        .header h1 { color: #0056b3; margin: 0; }
        .main-controls { display: flex; margin-bottom: 20px; }
        .btn, .btn-outline-dark { padding: 10px 15px; border-radius: 5px; font-size: 14px; font-weight: bold; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; text-decoration: none; transition: background-color 0.3s, color 0.3s; }
        .btn { border: none; color: white; }
        .btn-outline-dark { border: 1px solid #343a40; color: #343a40; background-color: transparent; }
        .btn-outline-dark:hover { background-color: #343a40; color: white; }
        .form-section { background-color: #e9ecef; padding: 20px; border-radius: 8px; margin-bottom: 20px; }
        .form-section h3, .form-section h4 { margin-top: 0; text-align: center; }
        .form-container { display: flex; gap: 20px; align-items: flex-end; justify-content: center; flex-wrap: wrap; }
        .form-group { display: flex; flex-direction: column; }
        .form-group label { margin-bottom: 5px; font-weight: bold; }
        .form-group select, .form-group input { padding: 10px; border: 1px solid #ccc; border-radius: 4px; }
        .btn-display { background-color: #007bff; } .btn-add { background-color: #28a745; } .btn-refresh { background-color: #6c757d; } .btn-edit-main { background-color: #ffc107; color: #333; } .btn-save { background-color: #28a745; } .btn-cancel { background-color: #dc3545; } .btn-download { background-color: #17a2b8; }
        .table-container { width: 100%; overflow-x: auto; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        th, td { padding: 10px; text-align: center; border: 1px solid #ccc; min-width: 50px; }
        td.nama-personel { text-align: left; font-weight: bold; background-color: #f8f9fa; position: sticky; left: 0; z-index: 1; width: 250px; }
        th:first-child { position: sticky; left: 0; z-index: 2; background-color: #0056b3; }
        .weekend { background-color: #6c757d; color: white; }
        .shift-cell { background-color: #3b82f6; color: white; font-weight: bold; }
        .table-actions { display: flex; justify-content: flex-end; gap: 10px; }
        .edit-mode .table-container { border: 2px dashed #ffc107; }
        .edit-mode td:not(.nama-personel) { cursor: pointer; }
        .edit-mode td:not(.nama-personel):hover { background-color: #fff3cd; }
        #personelList { list-style: none; padding: 0; }
        #personelList li { display: flex; justify-content: space-between; align-items: center; padding: 8px; border-bottom: 1px solid #ddd; }
        .btn-delete-personel { background-color: #dc3545; padding: 5px 10px; font-size: 12px; }
    </style>
</head>
<body>

    <div class="container" id="mainContainer">
        <div class="header">
            <h1>JADWAL SHIFT CHECKLIST PERALATAN TANDA WAKTU</h1>
        </div>

        <div class="main-controls">
            <a href="monitoring.php" class="btn btn-outline-dark"><i class="fas fa-arrow-left"></i> Kembali</a>
        </div>

        <div class="form-section">
            <h3>Manajemen Personel</h3>
            <div class="form-container" style="justify-content:space-between;">
                <div style="flex-grow: 1;">
                    <h4>Daftar Personel</h4>
                    <ul id="personelList"></ul>
                </div>
                <div style="flex-grow: 1;">
                    <h4>Tambah Personel Baru</h4>
                    <div class="form-group">
                        <label for="inputNamaPersonel">Nama (Inisial)</label>
                        <input type="text" id="inputNamaPersonel" placeholder="Contoh: Nama Baru (NB)">
                    </div>
                    <button class="btn btn-add" onclick="addPersonel()"><i class="fas fa-user-plus"></i> Tambah Personel</button>
                </div>
            </div>
        </div>

        <div class="form-section">
            <h3>Tampilan Jadwal</h3>
            <div class="form-container">
                <div class="form-group">
                    <label for="selectBulan">Pilih Bulan</label>
                    <select id="selectBulan"></select>
                </div>
                <div class="form-group">
                    <label for="selectTahun">Pilih Tahun</label>
                    <input type="number" id="selectTahun">
                </div>
                <button class="btn btn-display" onclick="tampilkanKalender()"><i class="fas fa-calendar-alt"></i> Tampilkan Jadwal</button>
                <button class="btn btn-refresh" onclick="handleRefresh()"><i class="fas fa-sync-alt"></i> Refresh Data</button>
            </div>
        </div>
        
        <div class="table-container" id="schedule-wrapper">
            <table id="jadwalTable">
                <thead></thead>
                <tbody></tbody>
            </table>
        </div>

        <div class="table-actions" id="tableActions"></div>
    </div>

    <script>
        const selectBulan = document.getElementById('selectBulan');
        const selectTahun = document.getElementById('selectTahun');
        const namaBulan = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
        let personel = []; 
        let shiftData = {}; 
        let tempShiftData = {};
        let isEditMode = false;

        async function loadInitialData() {
            try {
                const response = await fetch('?action=load&t=' + new Date().getTime());
                const data = await response.json();
                personel = data.personel || [];
                shiftData = data.shiftData || {};
                renderPersonelList();
                tampilkanKalender();
            } catch (error) {
                console.error("Gagal memuat data awal:", error);
                alert("Gagal memuat data awal dari server.");
            }
        }

        function renderPersonelList() {
            const personelListUl = document.getElementById('personelList');
            personelListUl.innerHTML = '';
            personel.forEach(p => {
                const li = document.createElement('li');
                li.innerHTML = `<span>${p.nama_lengkap}</span><button class="btn btn-delete-personel" onclick="deletePersonel(${p.id}, '${p.nama_lengkap}')"><i class="fas fa-trash"></i> Hapus</button>`;
                personelListUl.appendChild(li);
            });
        }

        async function addPersonel() {
            const inputNama = document.getElementById('inputNamaPersonel');
            const namaBaru = inputNama.value.trim();
            if (!namaBaru) { alert("Nama personel tidak boleh kosong."); return; }
            if (personel.find(p => p.nama_lengkap === namaBaru)) { alert("Nama personel sudah ada."); return; }

            try {
                const response = await fetch('?action=addPersonel', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({ nama: namaBaru })
                });
                const result = await response.json();
                if (result.status === 'success') {
                    personel.push({ id: result.id, nama_lengkap: namaBaru });
                    renderPersonelList();
                    tampilkanKalender();
                    inputNama.value = '';
                } else {
                    alert(result.message || "Gagal menambahkan personel.");
                }
            } catch (error) { console.error("Error:", error); alert("Terjadi kesalahan saat menambahkan personel."); }
        }

        async function deletePersonel(id, nama) {
            if (confirm(`Yakin ingin menghapus ${nama}? Semua jadwal shift orang ini akan ikut terhapus.`)) {
                try {
                    const response = await fetch('?action=deletePersonel', {
                        method: 'POST',
                        headers: {'Content-Type': 'application/json'},
                        body: JSON.stringify({ id: id })
                    });
                    const result = await response.json();
                    if (result.status === 'success') {
                        await loadInitialData();
                    } else { alert("Gagal menghapus personel."); }
                } catch (error) { console.error("Error:", error); alert("Terjadi kesalahan saat menghapus personel."); }
            }
        }
        
        function tampilkanKalender() {
            const bulan = parseInt(selectBulan.value);
            const tahun = parseInt(selectTahun.value);
            if(isNaN(bulan) || isNaN(tahun)) return;
            const jumlahHari = new Date(tahun, bulan + 1, 0).getDate();
            const table = document.getElementById('jadwalTable');
            table.innerHTML = '';
            const thead = table.createTHead();
            const headerRow1 = thead.insertRow();
            const headerRow2 = thead.insertRow();
            let thNama = document.createElement('th');
            thNama.rowSpan = 2; thNama.innerHTML = 'Nama Personel'; headerRow1.appendChild(thNama);
            
            for (let i = 1; i <= jumlahHari; i++) {
                const tanggal = new Date(tahun, bulan, i);
                const hari = tanggal.toLocaleDateString('id-ID', { weekday: 'short' });
                const dayOfWeek = tanggal.getDay(); // 0=Minggu, 1=Senin, ..., 6=Sabtu
                let thTanggal = document.createElement('th'); thTanggal.innerHTML = i;
                let thHari = document.createElement('th'); thHari.innerHTML = hari;
                
                // PERUBAHAN JAVASCRIPT: Hanya warnai akhir pekan
                if (dayOfWeek === 0 || dayOfWeek === 6) {
                    thTanggal.classList.add('weekend'); 
                    thHari.classList.add('weekend'); 
                }

                headerRow1.appendChild(thTanggal); 
                headerRow2.appendChild(thHari);
            }
            const tbody = table.createTBody();
            personel.forEach(p => {
                const row = tbody.insertRow();
                row.setAttribute('data-nama', p.nama_lengkap);
                const cellNama = row.insertCell(); cellNama.className = 'nama-personel'; cellNama.innerHTML = p.nama_lengkap;
                for (let i = 1; i <= jumlahHari; i++) {
                    const cell = row.insertCell();
                    cell.setAttribute('data-tanggal', i);
                    if(isEditMode) {
                        const fullDate = `${tahun}-${String(bulan + 1).padStart(2, '0')}-${String(i).padStart(2, '0')}`;
                        cell.setAttribute('onclick', `handleCellClick('${p.nama_lengkap}', '${fullDate}')`);
                    }
                }
            });
            const dataSource = isEditMode ? tempShiftData : shiftData;
            displayShiftsOnTable(dataSource);
            renderTableActions();
        }

        function displayShiftsOnTable(dataSource) {
            const bulan = parseInt(selectBulan.value);
            const tahun = parseInt(selectTahun.value);
            const key = `${tahun}-${String(bulan + 1).padStart(2, '0')}`;
            const shiftsForMonth = dataSource[key] || [];
            shiftsForMonth.forEach(shift => {
                const tanggal = new Date(shift.date + 'T00:00:00Z').getUTCDate();
                const row = document.querySelector(`tr[data-nama="${shift.person}"]`);
                if (row) {
                    const cell = row.querySelector(`td[data-tanggal="${tanggal}"]`);
                    if (cell) { cell.className = 'shift-cell'; cell.innerHTML = 'V'; }
                }
            });
        }

        function renderTableActions() {
             const actionsDiv = document.getElementById('tableActions');
             let buttonsHTML = `<button class="btn btn-download" onclick="downloadJadwalAsImage()"><i class="fas fa-camera"></i> Download Jadwal (Gambar)</button>`;
             if (isEditMode) {
                 buttonsHTML += `<button class="btn btn-cancel" onclick="cancelEdit()"><i class="fas fa-times"></i> Batalkan</button><button class="btn btn-save" onclick="saveChanges()"><i class="fas fa-save"></i> Simpan Perubahan</button>`;
             } else {
                 buttonsHTML += `<button class="btn btn-edit-main" onclick="startEditMode()"><i class="fas fa-edit"></i> Edit Jadwal</button>`;
             }
             actionsDiv.innerHTML = buttonsHTML;
        }

        function startEditMode() {
            isEditMode = true;
            tempShiftData = JSON.parse(JSON.stringify(shiftData));
            document.getElementById('mainContainer').classList.add('edit-mode');
            tampilkanKalender();
        }
        
        async function saveChanges() {
            const bulan = parseInt(selectBulan.value);
            const tahun = parseInt(selectTahun.value);
            const key = `${tahun}-${String(bulan + 1).padStart(2, '0')}`;
            
            try {
                const response = await fetch('?action=saveShifts', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({ key: key, shifts: tempShiftData[key] || [] })
                });
                const result = await response.json();
                if (result.status === 'success') {
                    isEditMode = false;
                    document.getElementById('mainContainer').classList.remove('edit-mode');
                    await loadInitialData();
                    alert("Perubahan jadwal berhasil disimpan!");
                } else { alert("Gagal menyimpan perubahan jadwal."); }
            } catch (error) { console.error("Error:", error); alert("Terjadi kesalahan saat menyimpan jadwal."); }
        }

        function cancelEdit() {
            isEditMode = false;
            tempShiftData = {};
            document.getElementById('mainContainer').classList.remove('edit-mode');
            tampilkanKalender();
        }
        
        function handleCellClick(person, date) {
            if (!isEditMode) return;
            const tanggalObj = new Date(date + 'T00:00:00Z');
            const tahun = tanggalObj.getUTCFullYear();
            const bulan = tanggalObj.getUTCMonth();
            const key = `${tahun}-${String(bulan + 1).padStart(2, '0')}`;
            if (!tempShiftData[key]) tempShiftData[key] = [];
            const shiftIndex = tempShiftData[key].findIndex(s => s.person === person && s.date === date);
            if (shiftIndex > -1) {
                tempShiftData[key].splice(shiftIndex, 1);
            } else {
                tempShiftData[key].push({ person: person, date: date });
            }
            tampilkanKalender();
        }
        
        async function handleRefresh() {
            await loadInitialData();
            alert("Data shift dan personel telah dimuat ulang.");
        }
        
        function downloadJadwalAsImage() {
            const tableWrapper = document.getElementById('schedule-wrapper');
            const bulanTerpilih = namaBulan[selectBulan.value];
            const tahunTerpilih = selectTahun.value;
            const fileName = `Jadwal Shift - ${bulanTerpilih} ${tahunTerpilih}.png`;
            
            const headerJadwal = document.createElement('div');
            headerJadwal.style.textAlign = 'center';
            headerJadwal.style.padding = '20px';
            headerJadwal.style.backgroundColor = 'white';
            headerJadwal.innerHTML = `<h2>JADWAL SHIFT OPERATOR TANDA WAKTU</h2><h3>Bulan: ${bulanTerpilih} ${tahunTerpilih}</h3>`;
            
            tableWrapper.parentNode.insertBefore(headerJadwal, tableWrapper);

            alert("Sedang memproses gambar jadwal... Mohon tunggu sebentar.");
            
            html2canvas(document.getElementById('mainContainer'), { scale: 2, useCORS: true, logging: false, windowWidth: tableWrapper.scrollWidth, windowHeight: tableWrapper.scrollHeight }).then(canvas => {
                headerJadwal.remove();

                const link = document.createElement('a');
                link.download = fileName;
                link.href = canvas.toDataURL('image/png');
                link.click();
            });
        }

        document.addEventListener('DOMContentLoaded', () => {
            namaBulan.forEach((bulan, index) => selectBulan.add(new Option(bulan, index)));
            const today = new Date();
            selectBulan.value = today.getMonth();
            selectTahun.value = today.getFullYear();
            loadInitialData();
        });
    </script>
</body>
</html>
