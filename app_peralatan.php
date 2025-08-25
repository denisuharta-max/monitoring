<?php
// FILE: app_peralatan.php (VERSI FINAL - GABUNGAN LENGKAP)

// --- BAGIAN LOGIKA BACKEND (PHP) ---
if (isset($_GET['action'])) {
    // Mulai "mode vakum", semua output akan ditampung, bukan langsung dikirim
    ob_start(); 
    
    // --- KONEKSI DATABASE ---
    $hostname = "localhost";
    $username = "root";
    $password = "";
    $database_name = "monitoring_jam";
    $port = 3307;

    $conn = mysqli_connect($hostname, $username, $password, $database_name, $port);

    if (!$conn) {
        ob_end_clean(); // Bersihkan buffer dari output apapun sejauh ini
        header('Content-Type: application/json');
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Koneksi Gagal: ' . mysqli_connect_error()]);
        exit();
    }
    date_default_timezone_set('Asia/Jakarta');
    mysqli_set_charset($conn, "utf8mb4");

    // --- LOGIKA CRUD ---
    $action = $_GET['action'];
    $table_name = 'logbook_peralatan_pendukung'; // Nama tabel yang sudah benar
    $response_data = []; // Variabel untuk menampung data/status respons

    switch ($action) {
        case 'read':
            $sql = "SELECT * FROM `{$table_name}` ORDER BY `datetime_pengecekan` DESC";
            $result = mysqli_query($conn, $sql);
            if ($result) {
                while($row = mysqli_fetch_assoc($result)) {
                    $values = [];
                    for ($i = 1; $i <= 47; $i++) {
                        $values[] = isset($row['val' . $i]) ? $row['val' . $i] : null;
                    }
                    $response_data[] = [
                        'id' => $row['id'],
                        'dateTime' => $row['datetime_pengecekan'],
                        'operator' => $row['operator'],
                        'keterangan' => $row['Keterangan'],
                        'values' => $values
                    ];
                }
            }
            break;

        case 'create':
            $input = json_decode(file_get_contents('php://input'), true);
            $columns = ['datetime_pengecekan', 'operator', 'keterangan'];
            $placeholders = ['?', '?', '?'];
            $types = 'sss';
            $values = [$input['dateTime'], $input['operator'], $input['keterangan']];
            for ($i = 1; $i <= 47; $i++) {
                $columns[] = 'val' . $i;
                $placeholders[] = '?';
                $types .= 's';
                $values[] = $input['values'][$i - 1];
            }
            $sql = "INSERT INTO `{$table_name}` (" . implode(', ', array_map(function($c) { return "`$c`"; }, $columns)) . ") VALUES (" . implode(', ', $placeholders) . ")";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, $types, ...$values);
            if (mysqli_stmt_execute($stmt)) {
                $response_data = ['status' => 'success', 'message' => 'Data berhasil ditambahkan.'];
            } else {
                http_response_code(500);
                $response_data = ['status' => 'error', 'message' => 'Gagal menambahkan data: ' . mysqli_stmt_error($stmt)];
            }
            mysqli_stmt_close($stmt);
            break;

        case 'update':
            $input = json_decode(file_get_contents('php://input'), true);
            $set_parts = ['`datetime_pengecekan` = ?', '`operator` = ?', '`keterangan` = ?'];
            $types = 'sss';
            $values = [$input['dateTime'], $input['operator'], $input['keterangan']];
            for ($i = 1; $i <= 47; $i++) {
                $set_parts[] = '`val' . $i . '` = ?';
                $types .= 's';
                $values[] = $input['values'][$i - 1];
            }
            $types .= 'i';
            $values[] = $input['id'];
            $sql = "UPDATE `{$table_name}` SET " . implode(', ', $set_parts) . " WHERE `id` = ?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, $types, ...$values);
            if (mysqli_stmt_execute($stmt)) {
                $response_data = ['status' => 'success', 'message' => 'Data berhasil diperbarui.'];
            } else {
                http_response_code(500);
                $response_data = ['status' => 'error', 'message' => 'Gagal memperbarui data: ' . mysqli_stmt_error($stmt)];
            }
            mysqli_stmt_close($stmt);
            break;

        case 'delete':
            $input = json_decode(file_get_contents('php://input'), true);
            $id = $input['id'];
            $sql = "DELETE FROM `{$table_name}` WHERE `id` = ?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, 'i', $id);
            if (mysqli_stmt_execute($stmt)) {
                $response_data = ['status' => 'success', 'message' => 'Data berhasil dihapus.'];
            } else {
                http_response_code(500);
                $response_data = ['status' => 'error', 'message' => 'Gagal menghapus data: ' . mysqli_stmt_error($stmt)];
            }
            mysqli_stmt_close($stmt);
            break;

        default:
            http_response_code(400);
            $response_data = ['status' => 'error', 'message' => 'Aksi tidak valid.'];
            break;
    }

    // --- BAGIAN PENGIRIMAN RESPONS FINAL ---
    ob_end_clean(); // Buang semua output "sampah" (spasi, error notice, BOM)
    header('Content-Type: application/json'); // Set header JSON
    echo json_encode($response_data); // Kirim HANYA data JSON yang bersih
    
    mysqli_close($conn);
    exit();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Logbook Peralatan Tanda Waktu</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f4f9; color: #333; margin: 0; padding: 20px; }
        .container { max-width: 95%; margin: auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #0050a0; padding-bottom: 10px; }
        .header h1 { color: #0056b3; margin: 0; }
        .controls-header { display: flex; justify-content: flex-start; gap: 10px; margin-bottom: 20px; }
        .btn, .btn-outline-dark { padding: 10px 15px; border-radius: 5px; font-size: 14px; font-weight: bold; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; text-decoration: none; transition: background-color 0.3s, color 0.3s; }
        .btn { border: none; color: white; }
        .btn-outline-dark { border: 1px solid #343a40; color: #343a40; background-color: transparent; }
        .btn-outline-dark:hover { background-color: #343a40; color: white; }
        .btn-create { background-color: #007bff; }
        .btn-refresh { background-color: #6c757d; }
        .form-entry-container { background-color: #e9ecef; padding: 20px; border-radius: 8px; margin-bottom: 20px; }
        .form-entry-container h2 { text-align: center; margin-top: 0; color: #333; }
        .form-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 15px; }
        .form-group { display: flex; flex-direction: column; }
        .form-group label { margin-bottom: 5px; font-weight: bold; color: #555; font-size: 0.9em; }
        .form-group input, .form-group select { padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
        fieldset { border: 1px solid #ccc; border-radius: 8px; padding: 15px; margin-top: 20px; grid-column: 1 / -1; }
        legend { font-weight: bold; color: #0056b3; padding: 0 10px; }
        .form-actions { display: flex; justify-content: flex-end; gap: 10px; grid-column: 1 / -1; margin-top: 20px; }
        .btn-save { background-color: #28a745; }
        .btn-cancel { background-color: #dc3545; }
        .table-container { width: 100%; overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; white-space: nowrap; }
        th, td { padding: 10px 12px; text-align: center; border: 1px solid #ccc; }
        thead { background-color: #0056b3; color: white; }
        thead th { position: sticky; top: 0; z-index: 2; }
        thead tr:nth-child(2) th { top: 40px; }
        .sub-header { background-color: #0069d9; }
        tbody tr:nth-child(even) { background-color: #f2f2f2; }
        .action-cell { min-width: 140px; }
        .action-btn { border: none; color: white; padding: 6px 10px; border-radius: 4px; cursor: pointer; margin: 0 3px; font-size: 14px; }
        .btn-view { background-color: #17a2b8; }
        .btn-edit { background-color: #ffc107; }
        .btn-delete { background-color: #dc3545; }
        #form-container { display: none; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Form Check List Peralatan Pendukung Sistem Tanda Waktu Nasional</h1>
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
            <a href="export_peralatan.php" class="btn" style="background-color: #1D6F42;">
        <i class="fas fa-file-excel"></i> Export to Excel
    </a>
        </div>
        <div id="form-container" class="form-entry-container">
            <h2 id="form-title">Form Entri Data</h2>
            <div class="form-grid">
                <div class="form-group">
                    <label for="checkDateTime">Tanggal & Waktu Pengecekan</label>
                    <input type="datetime-local" id="checkDateTime" step="1" required>
                </div>
                <div class="form-group">
                    <label for="operatorOpt">Operator (OPT)</label>
                    <input type="text" id="operatorOpt" placeholder="e.g., MDM" required>
                </div>
                <div class="form-group">
                    <label for="keterangan">Keterangan</label>
                    <input type="text" id="keterangan" value="">
                </div>
            </div>
            <fieldset>
                <legend>Status Peralatan</legend>
                <div class="form-grid" id="equipmentStatusForm"></div>
            </fieldset>
            <div class="form-actions">
                <button class="btn btn-cancel" onclick="hideForm()"><i class="fas fa-times"></i> Cancel</button>
                <button class="btn btn-save" onclick="handleSubmit()"><i class="fas fa-save"></i> Save</button>
            </div>
        </div>
        <div class="table-container">
            <table id="logbookTable">
                <thead></thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
    <script>
        const equipmentList = [
            { group: '1. TP Link (switch Hub 1)', items: ['power (On/merah)', 'Sistem (On)'], defaults: ['V', 'V'] },
            { group: '2. Switch Hub 2', items: ['Power (On)'], defaults: ['V'] },
            { group: '3. Freqtime PDA 1 PPS', items: ['power (On)', '1 PPS (On)', '10 MHz (Off)'], defaults: ['V', 'V', '-'] },
            { group: '4. Symetricon PDA 10 MHz', items: ['power (On)', '1 MHz (Off)', '5 MHz (Off)', '10 MHz (On)', 'LED 1-15 (On)'], defaults: ['V', '-', '-', 'V', 'V'] },
            { group: '5. NTP Server (Spectracom)', items: ['Power (On)', 'Sync (On)', 'Fault (Off)'], defaults: ['V', 'V', '-'] },
            { group: '6. NTP Server (S650)', items: ['Sync (On)', 'Network (On)', 'Alarm (On)'], defaults: ['V', 'V', 'V'] },
            { group: '7. Microchip', items: ['Status (On)', 'Alarm (Off)', 'Sync (On)', 'Output (On)'], defaults: ['V', '-', 'V', 'V'] },
            { group: '8. Onogo Data Transync', items: ['Alarm (Off)', '1 PPS (On)', 'Output (Off)'], defaults: ['-', 'V', '-'] },
            { group: '9. Freqtime Switch FT-SW', items: ['Local (On)', 'Remote (Off)', 'Power (On)', 'LED 1 (On)'], defaults: ['V', '-', 'V', 'V'] },
            { group: '10. Universal Freq Counter', items: ['Power (On)'], defaults: ['V'] },
            { group: '11. Keysight', items: ['Power/Run (On)'], defaults: ['V'] },
            { group: '12. CISCO', items: ['PVDM0 (On)', 'Telkom Hub (On)', 'Switch (On)', 'LAN 3 (On)', 'EN (On)', 'TVRI (On)', 'RRI (On)', 'Radio Pantai (On)'], defaults: Array(8).fill('V') },
            { group: '13. UPS 1 (atas)', items: ['Power (On)', 'Status 1-5 (On)'], defaults: ['V', 'V'] },
            { group: '14. UPS 2 (bawah)', items: ['Power (On)', 'Status Baterai (4)', 'Status beban (1)'], defaults: ['V', 'V', 'V'] },
            { group: '15. Display Jam Digital', items: ['Display Jam Lobby Gedung A (On)', 'Display Jam Museum (On)', 'Atas Ruang Jam Tanda Waktu (On)', 'Atas Gedung A (On)'], defaults: Array(4).fill('V') }
        ];
        
        let logbookData = [];
        let currentEditId = null;
        let fieldCounter = 1;
        
        function generateTableHeader() {
            const table = document.getElementById('logbookTable');
            table.innerHTML = '';
            const thead = table.createTHead();
            const headerRow1 = thead.insertRow();
            const headerRow2 = thead.insertRow();
            headerRow2.className = 'sub-header';
            headerRow1.innerHTML = '<th rowspan="2">No</th><th rowspan="2">Date / Time (P/S)</th><th rowspan="2">OPT</th>';
            equipmentList.forEach(equip => {
                const th = document.createElement('th');
                th.textContent = equip.group;
                th.colSpan = equip.items.length;
                headerRow1.appendChild(th);
                equip.items.forEach(item => {
                    const subTh = document.createElement('th');
                    subTh.textContent = item;
                    headerRow2.appendChild(subTh);
                });
            });
            const ketTh = document.createElement('th');
            ketTh.rowSpan = 2;
            ketTh.textContent = 'Keterangan';
            headerRow1.appendChild(ketTh);
            const aksiTh = document.createElement('th');
            aksiTh.rowSpan = 2;
            aksiTh.textContent = 'Aksi';
            headerRow1.appendChild(aksiTh);
        }

        function generateFormFields() {
            const formGrid = document.getElementById('equipmentStatusForm');
            formGrid.innerHTML = '';
            fieldCounter = 1;
            equipmentList.forEach(equip => {
                equip.items.forEach((item, index) => {
                    const formGroup = document.createElement('div');
                    formGroup.className = 'form-group';
                    const label = document.createElement('label');
                    label.setAttribute('for', `val${fieldCounter}`);
                    label.textContent = `${equip.group} - ${item}`;
                    const input = document.createElement('input');
                    input.type = 'text';
                    input.id = `val${fieldCounter}`;
                    input.value = equip.defaults[index];
                    formGroup.appendChild(label);
                    formGroup.appendChild(input);
                    formGrid.appendChild(formGroup);
                    fieldCounter++;
                });
            });
        }

        async function fetchLogbookData() {
            try {
                const response = await fetch(`?action=read&t=${new Date().getTime()}`);
                if (!response.ok) {
                    throw new Error(`Network response was not ok, status: ${response.status}`);
                }
                logbookData = await response.json();
                renderTable();
            } catch (error) {
                console.error("Gagal di fetchLogbookData:", error);
                alert("Gagal memuat data dari server. Silakan cek Console (F12) untuk detail.");
            }
        }
        
        function renderTable() {
            const tableBody = document.querySelector("#logbookTable tbody") || document.getElementById('logbookTable').appendChild(document.createElement('tbody'));
            tableBody.innerHTML = "";
            if (!Array.isArray(logbookData)) {
                console.error("Data untuk ditampilkan bukan array!", logbookData);
                return;
            }
            logbookData.forEach((entry, index) => {
                const newRow = tableBody.insertRow();
                let cellsHTML = `<td>${index + 1}</td><td>${new Date(entry.dateTime).toLocaleString('id-ID', { dateStyle: 'short', timeStyle: 'medium' })}</td><td>${entry.operator}</td>`;
                if(entry.values && Array.isArray(entry.values)) {
                    entry.values.forEach(value => { cellsHTML += `<td>${value || '-'}</td>`; });
                }
                cellsHTML += `<td>${entry.keterangan || '-'}</td>`;
                cellsHTML += `<td class="action-cell">
                                <button class="action-btn btn-view" onclick="handleView(${entry.id})"><i class="fas fa-eye"></i></button>
                                <button class="action-btn btn-edit" onclick="handleEdit(${entry.id})"><i class="fas fa-edit"></i></button>
                                <button class="action-btn btn-delete" onclick="handleDelete(${entry.id})"><i class="fas fa-trash"></i></button>
                              </td>`;
                newRow.innerHTML = cellsHTML;
            });
        }
        
        function showForm() { document.getElementById('form-container').style.display = 'block'; }
        function hideForm() { document.getElementById('form-container').style.display = 'none'; }

        function resetForm() {
            document.getElementById('checkDateTime').value = '';
            document.getElementById('operatorOpt').value = '';
            document.getElementById('keterangan').value = '';
            let counter = 1;
            equipmentList.forEach(equip => {
                equip.items.forEach((item, index) => {
                    document.getElementById(`val${counter}`).value = equip.defaults[index];
                    counter++;
                });
            });
            currentEditId = null; // Perbaikan salah ketik di sini
        }
        
        function handleCreateNew() { resetForm(); document.getElementById('form-title').textContent = 'Form Entri Data Baru'; showForm(); }
        function handleRefresh() { fetchLogbookData(); }

        function handleEdit(id) {
            const entry = logbookData.find(e => e.id == id);
            if (!entry) return;
            currentEditId = id;
            document.getElementById('checkDateTime').value = entry.dateTime.slice(0, 19);
            document.getElementById('operatorOpt').value = entry.operator;
            document.getElementById('keterangan').value = entry.keterangan;
            entry.values.forEach((value, i) => { document.getElementById(`val${i + 1}`).value = value; });
            document.getElementById('form-title').textContent = 'Edit Data Pengecekan';
            showForm();
            window.scrollTo(0, 0);
        }

        function handleView(id) {
            const entry = logbookData.find(e => e.id == id);
            if (!entry) return;
            let details = `Tanggal & Waktu: ${new Date(entry.dateTime).toLocaleString('id-ID')}\n`;
            details += `Operator: ${entry.operator}\n`;
            details += `Keterangan: ${entry.keterangan}\n\n`;
            details += '--- STATUS PERALATAN ---\n';
            let counter = 0;
            equipmentList.forEach(equip => {
                equip.items.forEach(item => {
                    details += `${equip.group} - ${item}: ${entry.values[counter]}\n`;
                    counter++;
                });
            });
            alert(details);
        }

        async function handleDelete(id) {
            const entry = logbookData.find(e => e.id == id);
            if (!entry) return;
            if (confirm(`Apakah Anda yakin ingin menghapus data pengecekan oleh ${entry.operator} pada ${new Date(entry.dateTime).toLocaleString('id-ID')}?`)) {
                try {
                    const response = await fetch('?action=delete', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ id: id })
                    });
                    const result = await response.json();
                    if (result.status === 'success') {
                        await fetchLogbookData();
                    } else {
                        throw new Error(result.message);
                    }
                } catch (error) {
                    console.error("Gagal menghapus data:", error);
                    alert('Gagal menghapus data.');
                }
            }
        }

        async function handleSubmit() {
            const dateTime = document.getElementById('checkDateTime').value;
            const operator = document.getElementById('operatorOpt').value;
            if (!dateTime || !operator) {
                alert("Harap isi Tanggal & Waktu dan Operator.");
                return;
            }
            const values = [];
            for (let i = 1; i < fieldCounter; i++) {
                values.push(document.getElementById(`val${i}`).value);
            }
            const entryData = {
                dateTime: dateTime,
                operator: operator.toUpperCase(),
                keterangan: document.getElementById('keterangan').value,
                values: values
            };
            let url = '';
            if (currentEditId !== null) {
                entryData.id = currentEditId;
                url = '?action=update';
            } else {
                url = '?action=create';
            }
            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(entryData)
                });
                const result = await response.json();
                if (result.status === 'success') {
                    hideForm();
                    resetForm();
                    await fetchLogbookData();
                } else {
                    throw new Error(result.message);
                }
            } catch (error) {
                console.error("Gagal menyimpan data:", error);
                alert('Gagal menyimpan data ke server.');
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            generateTableHeader();
            generateFormFields();
            fetchLogbookData();
        });
    </script>
</body>
</html>