<?php
// FILE: freqtime_crud.php (Versi Final dengan perbaikan tombol refresh)

// --- BAGIAN LOGIKA BACKEND (PHP) ---
if (isset($_GET['action'])) {
    ob_start();
    $hostname = "localhost";
    $username = "root";
    $password = "";
    $database_name = "monitoring_jam";
    $port = 3307;
    $conn = mysqli_connect($hostname, $username, $password, $database_name, $port);
    if (!$conn) {
        ob_end_clean();
        header('Content-Type: application/json');
        http_response_code(500);
        echo json_encode(['status' => 'error', 'message' => 'Koneksi Gagal: ' . mysqli_connect_error()]);
        exit();
    }
    date_default_timezone_set('Asia/Jakarta');
    mysqli_set_charset($conn, "utf8mb4");
    $action = $_GET['action'];
    $table_name = 'logbook_freqtime';
    $response_data = [];
    switch ($action) {
        case 'read':
            $sql = "SELECT * FROM `{$table_name}` ORDER BY `waktu_pengecekan` DESC";
            $result = mysqli_query($conn, $sql);
            if ($result) {
                while ($row = mysqli_fetch_assoc($result)) {
                    $response_data[] = [
                        'id' => $row['id'],
                        'checkDateTime' => $row['waktu_pengecekan'],
                        'fileNameMid' => $row['file_name_mid'],
                        'capacityKbps' => $row['capacity_kbps'],
                        'operatorOpt' => $row['operator'],
                        'ledPower' => $row['led_power'],
                        'ledOsc' => $row['led_osc'],
                        'ledExt' => $row['led_ext'],
                        'ledNormal' => $row['led_normal'],
                        'ledXyz' => $row['led_xyz'],
                        'ledGps' => $row['led_gps'],
                        'ledNm1' => $row['led_nm1'],
                        'keterangan' => $row['keterangan']
                    ];
                }
            }
            break;
        case 'create':
            $input = json_decode(file_get_contents('php://input'), true);
            $sql = "INSERT INTO `{$table_name}` (waktu_pengecekan, file_name_mid, capacity_kbps, operator, led_power, led_osc, led_ext, led_normal, led_xyz, led_gps, led_nm1, keterangan) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, 'siisssssssss', $input['checkDateTime'], $input['fileNameMid'], $input['capacityKbps'], $input['operatorOpt'], $input['ledPower'], $input['ledOsc'], $input['ledExt'], $input['ledNormal'], $input['ledXyz'], $input['ledGps'], $input['ledNm1'], $input['keterangan']);
            if (mysqli_stmt_execute($stmt)) {
                $response_data = ['status' => 'success'];
            } else {
                http_response_code(500);
                $response_data = ['status' => 'error', 'message' => mysqli_stmt_error($stmt)];
            }
            mysqli_stmt_close($stmt);
            break;
        case 'update':
            $input = json_decode(file_get_contents('php://input'), true);
            $sql = "UPDATE `{$table_name}` SET waktu_pengecekan=?, file_name_mid=?, capacity_kbps=?, operator=?, led_power=?, led_osc=?, led_ext=?, led_normal=?, led_xyz=?, led_gps=?, led_nm1=?, keterangan=? WHERE id=?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, 'siisssssssssi', $input['checkDateTime'], $input['fileNameMid'], $input['capacityKbps'], $input['operatorOpt'], $input['ledPower'], $input['ledOsc'], $input['ledExt'], $input['ledNormal'], $input['ledXyz'], $input['ledGps'], $input['ledNm1'], $input['keterangan'], $input['id']);
            if (mysqli_stmt_execute($stmt)) {
                $response_data = ['status' => 'success'];
            } else {
                http_response_code(500);
                $response_data = ['status' => 'error', 'message' => mysqli_stmt_error($stmt)];
            }
            mysqli_stmt_close($stmt);
            break;
        case 'delete':
            $input = json_decode(file_get_contents('php://input'), true);
            $sql = "DELETE FROM `{$table_name}` WHERE id = ?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, 'i', $input['id']);
            if (mysqli_stmt_execute($stmt)) {
                $response_data = ['status' => 'success'];
            } else {
                http_response_code(500);
                $response_data = ['status' => 'error', 'message' => mysqli_stmt_error($stmt)];
            }
            mysqli_stmt_close($stmt);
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
    <title>CRUD Form Data Freqtime</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f4f9;
            color: #333;
            margin: 0
        }

        .container {
            width: 100%;
            max-width: 100%;
            background: #fff;
            padding: 20px;
            box-sizing: border-box
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #0050a0;
            padding-bottom: 10px
        }

        .header h1 {
            color: #0056b3;
            margin: 0
        }

        .header p {
            margin: 5px 0 0;
            color: #666
        }

        .controls-header {
            display: flex;
            justify-content: flex-start;
            gap: 10px;
            margin-bottom: 20px
        }

        .btn,
        .btn-outline-dark {
            padding: 10px 15px;
            border-radius: 5px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            transition: background-color .3s, color .3s
        }

        .btn {
            border: none;
            color: white
        }

        .btn-outline-dark {
            border: 1px solid #343a40;
            color: #343a40;
            background-color: transparent
        }

        .btn-outline-dark:hover {
            background-color: #343a40;
            color: white
        }

        .btn-create {
            background-color: #007bff
        }

        .btn-refresh {
            background-color: #6c757d
        }

        .form-container {
            background-color: #e9ecef;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px
        }

        .form-container h2 {
            text-align: center;
            margin-top: 0;
            color: #333
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 15px
        }

        .form-group {
            display: flex;
            flex-direction: column
        }

        .form-group.full-width {
            grid-column: 1 / -1
        }

        .form-group label {
            margin-bottom: 5px;
            font-weight: bold;
            color: #555
        }

        .form-group input,
        .form-group select {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px
        }

        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            grid-column: 1 / -1;
            margin-top: 20px
        }

        .btn-save {
            background-color: #28a745
        }

        .btn-cancel {
            background-color: #dc3545
        }

        .table-container {
            width: 100%;
            overflow-x: auto
        }

        table {
            width: 100%;
            border-collapse: collapse
        }

        th,
        td {
            padding: 12px 15px;
            text-align: center;
            border: 1px solid #ddd;
            white-space: nowrap
        }

        thead {
            background-color: #0056b3;
            color: white
        }

        thead th {
            position: sticky;
            top: 0;
            background-color: #0056b3;
            z-index: 1
        }

        tbody tr:nth-child(even) {
            background-color: #f8f9fa
        }

        tbody tr:hover {
            background-color: #e9ecef
        }

        .action-cell {
            min-width: 140px
        }

        .action-btn {
            border: none;
            color: white;
            padding: 6px 10px;
            border-radius: 4px;
            cursor: pointer;
            margin: 0 3px;
            font-size: 14px
        }

        .btn-view {
            background-color: #17a2b8
        }

        .btn-edit {
            background-color: #ffc107
        }

        .btn-delete {
            background-color: #dc3545
        }

        #form-wrapper {
            display: none
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>FORM DATA FREQTIME</h1>
            <p>SISTEM TANDA WAKTU NASIONAL</p>
        </div>
        <div class="controls-header"> <a href="monitoring.php" class="btn btn-outline-dark"> <i class="fas fa-arrow-left"></i> Kembali </a> <button class="btn btn-create" onclick="handleCreateNew()"> <i class="fas fa-plus"></i> Create New </button> <button class="btn btn-refresh" onclick="handleRefresh()"> <i class="fas fa-sync-alt"></i> Refresh </button> <a href="export.php?report=freqtime" class="btn" style="background-color: #1D6F42;">
                <i class="fas fa-file-excel"></i> Export to Excel
            </a> </div>
        <div id="form-wrapper">
            <div class="form-container">
                <h2 id="form-title">Form Entri Data Baru</h2>
                <div class="form-grid">
                    <div class="form-group"> <label for="checkDateTime">Tanggal & Waktu</label> <input type="datetime-local" id="checkDateTime" required> </div>
                    <div class="form-group"> <label for="fileNameMid">File Name (MID)</label> <input type="number" id="fileNameMid" placeholder="Contoh: 60700" required> </div>
                    <div class="form-group"> <label for="capacityKbps">Capacity (Kbps)</label> <input type="number" id="capacityKbps" placeholder="Contoh: 75" required> </div>
                    <div class="form-group"> <label for="operatorOpt">Operator (OPT)</label> <input type="text" id="operatorOpt" placeholder="Contoh: MDM" required> </div>
                    <div class="form-group"> <label for="ledPower">Power (on)</label> <select id="ledPower">
                            <option value="V">V</option>
                            <option value="-">-</option>
                        </select> </div>
                    <div class="form-group"> <label for="ledOsc">OSC (On)</label> <select id="ledOsc">
                            <option value="V">V</option>
                            <option value="-">-</option>
                        </select> </div>
                    <div class="form-group"> <label for="ledExt">Ext (On)</label> <select id="ledExt">
                            <option value="V">V</option>
                            <option value="-">-</option>
                        </select> </div>
                    <div class="form-group"> <label for="ledNormal">Normal (Off)</label> <select id="ledNormal">
                            <option value="-">-</option>
                            <option value="V">V</option>
                        </select> </div>
                    <div class="form-group"> <label for="ledXyz">XYZ (On)</label> <select id="ledXyz">
                            <option value="V">V</option>
                            <option value="-">-</option>
                        </select> </div>
                    <div class="form-group"> <label for="ledGps">GPS (On)</label> <select id="ledGps">
                            <option value="V">V</option>
                            <option value="-">-</option>
                        </select> </div>
                    <div class="form-group"> <label for="ledNm1">NM1 (Off)</label> <select id="ledNm1">
                            <option value="-">-</option>
                            <option value="V">V</option>
                        </select> </div>
                    <div class="form-group full-width"> <label for="keterangan">Keterangan</label> <input type="text" id="keterangan" value="Normal"> </div>
                </div>
                <div class="form-actions"> <button class="btn btn-cancel" onclick="hideForm()"><i class="fas fa-times"></i> Cancel</button> <button class="btn btn-save" onclick="handleSubmit()"><i class="fas fa-save"></i> Save</button> </div>
            </div>
        </div>
        <div class="table-container">
            <table id="freqtimeTable">
                <thead>
                    <tr>
                        <th rowspan="2">No</th>
                        <th rowspan="2">Tanggal Pengecekan</th>
                        <th rowspan="2">File Name (MID)</th>
                        <th rowspan="2">Capacity (Kbps)</th>
                        <th colspan="7">LED</th>
                        <th rowspan="2">Keterangan</th>
                        <th rowspan="2">OPT</th>
                        <th rowspan="2">Aksi</th>
                    </tr>
                    <tr>
                        <th>Power</th>
                        <th>OSC</th>
                        <th>Ext</th>
                        <th>Normal</th>
                        <th>XYZ</th>
                        <th>GPS</th>
                        <th>NM1</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
    <script>
        let freqtimeData = [];
        let currentEditId = null;
        const fields = ['checkDateTime', 'fileNameMid', 'capacityKbps', 'operatorOpt', 'ledPower', 'ledOsc', 'ledExt', 'ledNormal', 'ledXyz', 'ledGps', 'ledNm1', 'keterangan'];

        async function fetchFreqtimeData() {
            try {
                const response = await fetch('?action=read&t=' + new Date().getTime());
                if (!response.ok) throw new Error('Gagal mengambil data dari server');
                freqtimeData = await response.json();
                renderTable();
            } catch (error) {
                console.error("Fetch Error:", error);
                alert(error.message);
            }
        }

        function renderTable() {
            const tableBody = document.querySelector("#freqtimeTable tbody");
            tableBody.innerHTML = "";
            freqtimeData.forEach((entry, index) => {
                const newRow = tableBody.insertRow();
                newRow.innerHTML = `<td>${index + 1}</td>
                    <td>${new Date(entry.checkDateTime).toLocaleString('id-ID', { dateStyle: 'short', timeStyle: 'medium' })}</td>
                    <td>${entry.fileNameMid}</td>
                    <td>${entry.capacityKbps}</td>
                    <td>${entry.ledPower}</td>
                    <td>${entry.ledOsc}</td>
                    <td>${entry.ledExt}</td>
                    <td>${entry.ledNormal}</td>
                    <td>${entry.ledXyz}</td>
                    <td>${entry.ledGps}</td>
                    <td>${entry.ledNm1}</td>
                    <td>${entry.keterangan}</td>
                    <td>${entry.operatorOpt}</td>
                    <td class="action-cell">
                        <button class="action-btn btn-view" onclick="handleView(${entry.id})"><i class="fas fa-eye"></i></button>
                        <button class="action-btn btn-edit" onclick="handleEdit(${entry.id})"><i class="fas fa-edit"></i></button>
                        <button class="action-btn btn-delete" onclick="handleDelete(${entry.id})"><i class="fas fa-trash"></i></button>
                    </td>`;
            });
        }

        function showForm() {
            document.getElementById('form-wrapper').style.display = 'block';
        }

        function hideForm() {
            document.getElementById('form-wrapper').style.display = 'none';
        }

        function resetForm() {
            fields.forEach(fieldId => {
                const element = document.getElementById(fieldId);
                if (element.tagName === 'SELECT') {
                    element.selectedIndex = 0;
                } else if (fieldId === 'keterangan') {
                    element.value = 'Normal';
                } else {
                    element.value = '';
                }
            });
            document.getElementById('ledNormal').value = '-';
            document.getElementById('ledNm1').value = '-';
            currentEditId = null;
        }

        function handleCreateNew() {
            resetForm();
            document.getElementById('form-title').textContent = 'Form Entri Data Baru';
            showForm();
            window.scrollTo(0, 0);
        }

        async function handleRefresh() {
            try {
                await fetchFreqtimeData();
                alert('Data telah berhasil dimuat ulang dari server.');
            } catch (error) {
                // Alert error sudah ditangani di dalam fetchFreqtimeData, cukup log di console.
                console.error("Gagal me-refresh data.");
            }
        }

        function handleEdit(id) {
            const entry = freqtimeData.find(e => e.id == id);
            if (!entry) return;
            currentEditId = id;
            fields.forEach(fieldId => {
                document.getElementById(fieldId).value = entry[fieldId];
            });
            document.getElementById('form-title').textContent = 'Edit Data Freqtime';
            showForm();
            window.scrollTo(0, 0);
        }

        function handleView(id) {
            const entry = freqtimeData.find(e => e.id == id);
            if (!entry) return;
            let details = `Tanggal & Waktu: ${new Date(entry.checkDateTime).toLocaleString('id-ID')}\n` +
                `File Name (MID): ${entry.fileNameMid}\n` +
                `Capacity (Kbps): ${entry.capacityKbps}\n` +
                `Operator: ${entry.operatorOpt}\n` +
                `Keterangan: ${entry.keterangan}\n\n` +
                `--- STATUS LED ---\n` +
                `Power: ${entry.ledPower}\nOSC: ${entry.ledOsc}\nExt: ${entry.ledExt}\n` +
                `Normal: ${entry.ledNormal}\nXYZ: ${entry.ledXyz}\nGPS: ${entry.ledGps}\nNM1: ${entry.ledNm1}`;
            alert(details);
        }

        async function handleDelete(id) {
            const entryIndex = freqtimeData.findIndex(e => e.id == id);
            if (entryIndex === -1) return;

            if (confirm(`Apakah Anda yakin ingin menghapus data ini?`)) {
                try {
                    const response = await fetch('?action=delete', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({
                            id: id
                        })
                    });
                    const result = await response.json();
                    if (result.status !== 'success') throw new Error(result.message || 'Gagal menghapus data.');
                    await fetchFreqtimeData();
                } catch (error) {
                    console.error("Delete Error:", error);
                    alert(error.message);
                }
            }
        }

        async function handleSubmit() {
            const entryData = {};
            fields.forEach(fieldId => {
                entryData[fieldId] = document.getElementById(fieldId).value;
            });

            if (!entryData.checkDateTime || !entryData.fileNameMid || !entryData.capacityKbps || !entryData.operatorOpt) {
                alert("Harap isi field utama (Tanggal & Waktu, File Name, Capacity, dan Operator).");
                return;
            }

            const url = currentEditId ? '?action=update' : '?action=create';
            if (currentEditId) {
                entryData.id = currentEditId;
            }

            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(entryData)
                });
                const result = await response.json();
                if (result.status !== 'success') throw new Error(result.message || 'Gagal menyimpan data.');

                await fetchFreqtimeData();
                hideForm();
                resetForm();
            } catch (error) {
                console.error("Submit Error:", error);
                alert(error.message);
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            fetchFreqtimeData();
        });
    </script>
</body>

</html>