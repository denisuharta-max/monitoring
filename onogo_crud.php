<?php
// FILE: onogo_crud.php (Versi Lengkap)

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
    $table_name = 'logbook_onogo';
    $response_data = []; 

    switch ($action) {
        case 'read':
            $sql = "SELECT * FROM `{$table_name}` ORDER BY `tanggal_pengecekan` DESC, `id` DESC";
            $result = mysqli_query($conn, $sql);
            if ($result) {
                while($row = mysqli_fetch_assoc($result)) {
                    $jamStatus = [];
                    for ($i = 0; $i < 24; $i++) {
                        $jamStatus[] = $row['jam_' . $i];
                    }
                    $response_data[] = [
                        'id' => $row['id'],
                        'stakeholder' => $row['stakeholder'],
                        'checkDate' => $row['tanggal_pengecekan'],
                        'operatorOpt' => $row['operator'],
                        'keterangan' => $row['keterangan'],
                        'jamStatus' => $jamStatus // Data jam dikembalikan sebagai array
                    ];
                }
            }
            break;

        case 'create':
            $input = json_decode(file_get_contents('php://input'), true);
            // Membuat query dengan 24 placeholder untuk jam
            $jam_columns = implode(', ', array_map(function($i) { return "`jam_$i`"; }, range(0, 23)));
            $jam_placeholders = implode(', ', array_fill(0, 24, '?'));

            $sql = "INSERT INTO `{$table_name}` (`stakeholder`, `tanggal_pengecekan`, `operator`, `keterangan`, {$jam_columns}) VALUES (?, ?, ?, ?, {$jam_placeholders})";
            $stmt = mysqli_prepare($conn, $sql);
            
            $types = 'ssss' . str_repeat('s', 24); // 4 string utama + 24 string untuk jam
            $params = array_merge(
                [$input['stakeholder'], $input['checkDate'], $input['operatorOpt'], $input['keterangan']],
                $input['jamStatus']
            );

            mysqli_stmt_bind_param($stmt, $types, ...$params);
            if (mysqli_stmt_execute($stmt)) { $response_data = ['status' => 'success']; } else { http_response_code(500); $response_data = ['status' => 'error', 'message' => mysqli_stmt_error($stmt)]; }
            mysqli_stmt_close($stmt);
            break;

        case 'update':
            $input = json_decode(file_get_contents('php://input'), true);
            $jam_set_parts = implode(', ', array_map(function($i) { return "`jam_$i` = ?"; }, range(0, 23)));

            $sql = "UPDATE `{$table_name}` SET `stakeholder`=?, `tanggal_pengecekan`=?, `operator`=?, `keterangan`=?, {$jam_set_parts} WHERE id=?";
            $stmt = mysqli_prepare($conn, $sql);

            $types = 'ssss' . str_repeat('s', 24) . 'i'; // 4 string, 24 jam, 1 integer (id)
            $params = array_merge(
                [$input['stakeholder'], $input['checkDate'], $input['operatorOpt'], $input['keterangan']],
                $input['jamStatus'],
                [$input['id']]
            );
            
            mysqli_stmt_bind_param($stmt, $types, ...$params);
            if (mysqli_stmt_execute($stmt)) { $response_data = ['status' => 'success']; } else { http_response_code(500); $response_data = ['status' => 'error', 'message' => mysqli_stmt_error($stmt)]; }
            mysqli_stmt_close($stmt);
            break;

        case 'delete':
            $input = json_decode(file_get_contents('php://input'), true);
            $sql = "DELETE FROM `{$table_name}` WHERE id = ?";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, 'i', $input['id']);
            if (mysqli_stmt_execute($stmt)) { $response_data = ['status' => 'success']; } else { http_response_code(500); $response_data = ['status' => 'error', 'message' => mysqli_stmt_error($stmt)];}
            mysqli_stmt_close($stmt);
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
    <title>CRUD Form Check List Time Signal Onogo</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        /* ... CSS Anda dari file asli ... */
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f4f9; color: #333; margin: 0; padding: 20px; } .container { max-width: 95%; margin: auto; background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); } .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #0050a0; padding-bottom: 10px; } .header h1, .header h2 { margin: 5px 0; color: #0056b3; } .controls-header { display: flex; justify-content: flex-start; gap: 10px; margin-bottom: 20px; } .btn, .btn-outline-dark { padding: 10px 15px; border-radius: 5px; font-size: 14px; font-weight: bold; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; text-decoration: none; transition: background-color 0.3s, color 0.3s; } .btn { border: none; color: white; } .btn-outline-dark { border: 1px solid #343a40; color: #343a40; background-color: transparent; } .btn-outline-dark:hover { background-color: #343a40; color: white; } .btn-create { background-color: #007bff; } .btn-create:hover { background-color: #0069d9; } .btn-refresh { background-color: #6c757d; } .btn-refresh:hover { background-color: #5a6268; } .form-entry-container { background-color: #e9ecef; padding: 20px; border-radius: 8px; margin-bottom: 20px; } .form-entry-container h3 { text-align: center; margin-top: 0; } .form-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 15px; } .form-group { display: flex; flex-direction: column; } .form-group label { margin-bottom: 5px; font-weight: bold; color: #555; font-size: 0.9em; } .form-group input, .form-group select { padding: 8px; border: 1px solid #ccc; border-radius: 4px; } fieldset { border: 1px solid #ccc; border-radius: 8px; padding: 15px; margin-top: 20px; grid-column: 1 / -1; } legend { font-weight: bold; color: #0056b3; padding: 0 10px; } .form-actions { display: flex; justify-content: flex-end; gap: 10px; grid-column: 1 / -1; margin-top: 20px; } .btn-save { background-color: #28a745; } .btn-cancel { background-color: #dc3545; } .table-container { width: 100%; overflow-x: auto; } table { width: 100%; border-collapse: collapse; white-space: nowrap; } th, td { padding: 10px 12px; text-align: center; border: 1px solid #ccc; } thead { background-color: #0056b3; color: white; } thead th { position: sticky; top: 0; z-index: 2; background-color: #0056b3; } thead tr:nth-child(2) th { top: 40px; } tbody tr:nth-child(even) { background-color: #f2f2f2; } .action-cell { min-width: 140px; } .action-btn { border: none; color: white; padding: 6px 10px; border-radius: 4px; cursor: pointer; margin: 0 3px; font-size: 14px; } .btn-view { background-color: #17a2b8; } .btn-edit { background-color: #ffc107; } .btn-delete { background-color: #dc3545; } #form-wrapper { display: none; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header"> <h1>FORM CHECK LIST</h1> <h2>CHECK TIME SIGNAL ONOGO (TVRI)</h2> </div> <div class="controls-header">
    <a href="monitoring.php" class="btn btn-outline-dark">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
    <button class="btn btn-create" onclick="handleCreateNew()">
        <i class="fas fa-plus"></i> Create New
    </button>
    <button class="btn btn-refresh" onclick="handleRefresh()">
        <i class="fas fa-sync-alt"></i> Refresh
    </button>
    <a href="export_onogo.php?report=tvri" class="btn" style="background-color: #1D6F42;">
        <i class="fas fa-file-excel"></i> Export to Excel
    </a>
</div> <div id="form-wrapper"> <div class="form-entry-container"> <h3 id="form-title">Sistem Tanda Waktu Nasional</h3> <div class="form-grid"> <div class="form-group"> <label for="stakeholder">Stakeholder</label> <select id="stakeholder"> <option>TVRI: (http://10.10.202.2/)</option> <option>RRI: (http://10.10.202.34/)</option> <option>Radio Pantai(http://10.10.202.66/)</option> </select> </div> <div class="form-group"> <label for="checkDate">Tanggal Pengecekan</label> <input type="date" id="checkDate" required> </div> <div class="form-group"> <label for="operatorOpt">Operator (OPT)</label> <input type="text" id="operatorOpt" placeholder="e.g., DIS" required> </div> <div class="form-group"> <label for="keterangan">Keterangan</label> <input type="text" id="keterangan" placeholder="Opsional"> </div> </div> <fieldset> <legend>Status Jam (UTC)</legend> <div class="form-grid" id="jamStatusForm"></div> </fieldset> <div class="form-actions"> <button class="btn btn-cancel" onclick="hideForm()"><i class="fas fa-arrow-left"></i> Cancel</button> <button class="btn btn-save" onclick="handleSubmit()"><i class="fas fa-save"></i> Save</button> </div> </div> </div> <div class="table-container"> <table id="onogoTable"> <thead> <tr> <th rowspan="2">No</th><th rowspan="2">Stakeholder</th><th rowspan="2">Tanggal Pengecekan</th> <th rowspan="2">OPT</th><th rowspan="2">Tanggal File Data</th><th colspan="24">Jam (UTC)</th> <th rowspan="2">Keterangan</th><th rowspan="2">Aksi</th> </tr> <tr> <th>0</th><th>1</th><th>2</th><th>3</th><th>4</th><th>5</th><th>6</th><th>7</th><th>8</th><th>9</th><th>10</th><th>11</th> <th>12</th><th>13</th><th>14</th><th>15</th><th>16</th><th>17</th><th>18</th><th>19</th><th>20</th><th>21</th><th>22</th><th>23</th> </tr> </thead> <tbody></tbody> </table> </div>
    </div>
    <script>
        let onogoData = [];
        let currentEditId = null;

        function generateHourFields() {
            const jamFormGrid = document.getElementById('jamStatusForm');
            jamFormGrid.innerHTML = '';
            for (let i = 0; i < 24; i++) {
                const formGroup = document.createElement('div');
                formGroup.className = 'form-group';
                const label = document.createElement('label');
                label.setAttribute('for', `jam${i}`);
                label.textContent = `Jam ${i}`;
                const select = document.createElement('select');
                select.id = `jam${i}`;
                select.innerHTML = '<option value="V">V</option><option value="-">-</option>';
                formGroup.appendChild(label);
                formGroup.appendChild(select);
                jamFormGrid.appendChild(formGroup);
            }
        }

        async function fetchOnogoData() {
            try {
                const response = await fetch('?action=read&t=' + new Date().getTime());
                if (!response.ok) throw new Error('Gagal mengambil data dari server');
                onogoData = await response.json();
                renderTable();
            } catch (error) {
                console.error("Fetch Error:", error);
                alert(error.message);
            }
        }

        function renderTable() {
            const tableBody = document.querySelector("#onogoTable tbody");
            tableBody.innerHTML = "";
            onogoData.forEach((entry, index) => {
                const newRow = tableBody.insertRow();
                const checkDate = new Date(entry.checkDate + 'T00:00:00');
                let jamCells = '';
                entry.jamStatus.forEach(status => { jamCells += `<td>${status}</td>`; });
                newRow.innerHTML = `<td>${index + 1}</td>
                    <td>${entry.stakeholder}</td>
                    <td>${checkDate.toLocaleDateString('id-ID')}</td>
                    <td>${entry.operatorOpt}</td>
                    <td>${checkDate.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' })}</td>
                    ${jamCells}
                    <td>${entry.keterangan}</td>
                    <td class="action-cell">
                        <button class="action-btn btn-view" onclick="handleView(${entry.id})"><i class="fas fa-eye"></i></button>
                        <button class="action-btn btn-edit" onclick="handleEdit(${entry.id})"><i class="fas fa-edit"></i></button>
                        <button class="action-btn btn-delete" onclick="handleDelete(${entry.id})"><i class="fas fa-trash"></i></button>
                    </td>`;
            });
        }

        function showForm(title) { document.getElementById('form-title').textContent = title; document.getElementById('form-wrapper').style.display = 'block'; window.scrollTo(0, 0); }
        function hideForm() { document.getElementById('form-wrapper').style.display = 'none'; }
        
        function resetForm() {
            document.getElementById('stakeholder').selectedIndex = 0;
            document.getElementById('checkDate').value = '';
            document.getElementById('operatorOpt').value = '';
            document.getElementById('keterangan').value = '';
            for (let i = 0; i < 24; i++) {
                document.getElementById(`jam${i}`).selectedIndex = 0;
            }
            currentEditId = null;
        }

        function handleCreateNew() { resetForm(); showForm('Form Entri Data Baru'); }
        
        async function handleRefresh() {
            try {
                await fetchOnogoData();
                alert('Data telah berhasil dimuat ulang dari server.');
            } catch (error) { console.error("Gagal me-refresh data."); }
        }

        function handleEdit(id) {
            const entry = onogoData.find(e => e.id == id);
            if (!entry) return;
            currentEditId = id;
            document.getElementById('stakeholder').value = entry.stakeholder;
            document.getElementById('checkDate').value = entry.checkDate;
            document.getElementById('operatorOpt').value = entry.operatorOpt;
            document.getElementById('keterangan').value = entry.keterangan;
            entry.jamStatus.forEach((status, i) => {
                document.getElementById(`jam${i}`).value = status;
            });
            showForm('Edit Data Pengecekan');
        }

        function handleView(id) {
            const entry = onogoData.find(e => e.id == id);
            if (!entry) return;
            let jamDetails = entry.jamStatus.map((status, i) => `Jam ${i}: ${status}`).join('\n');
            let details = `Stakeholder: ${entry.stakeholder}\n` +
                          `Tanggal Pengecekan: ${new Date(entry.checkDate + 'T00:00:00').toLocaleDateString('id-ID')}\n` +
                          `Operator: ${entry.operatorOpt}\n` +
                          `Keterangan: ${entry.keterangan}\n\n` +
                          `--- STATUS JAM (UTC) ---\n${jamDetails}`;
            alert(details);
        }

        async function handleDelete(id) {
            if (confirm(`Apakah Anda yakin ingin menghapus data ini?`)) {
                try {
                    const response = await fetch('?action=delete', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ id: id })
                    });
                    const result = await response.json();
                    if (result.status !== 'success') throw new Error(result.message || 'Gagal menghapus data.');
                    await fetchOnogoData();
                } catch (error) {
                    console.error("Delete Error:", error);
                    alert(error.message);
                }
            }
        }

        async function handleSubmit() {
            const checkDate = document.getElementById('checkDate').value;
            const operator = document.getElementById('operatorOpt').value;
            if (!checkDate || !operator) {
                alert("Harap isi Tanggal Pengecekan dan Operator.");
                return;
            }
            const jamStatus = [];
            for (let i = 0; i < 24; i++) {
                jamStatus.push(document.getElementById(`jam${i}`).value);
            }
            const entryData = {
                stakeholder: document.getElementById('stakeholder').value,
                checkDate: checkDate,
                operatorOpt: operator.toUpperCase(),
                keterangan: document.getElementById('keterangan').value,
                jamStatus: jamStatus
            };

            const url = currentEditId ? '?action=update' : '?action=create';
            if (currentEditId) {
                entryData.id = currentEditId;
            }

            try {
                const response = await fetch(url, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(entryData)
                });
                const result = await response.json();
                if (result.status !== 'success') throw new Error(result.message || 'Gagal menyimpan data.');
                
                await fetchOnogoData();
                hideForm();
                resetForm();
            } catch (error) {
                console.error("Submit Error:", error);
                alert(error.message);
            }
        }
        
        document.addEventListener('DOMContentLoaded', () => {
            generateHourFields();
            document.getElementById('stakeholder').selectedIndex = 0;
            fetchOnogoData();
        });
    </script>
</body>
</html>