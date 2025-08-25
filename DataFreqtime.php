<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Form Data Freqtime (Layar Penuh)</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f4f9;
            color: #333;
            margin: 0;
        }

        .container {
            width: 100%;
            max-width: 100%;
            background: #fff;
            padding: 20px;
            box-sizing: border-box;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #0050a0;
            padding-bottom: 10px;
        }

        .header h1 {
            color: #0056b3;
            margin: 0;
        }

        .header p {
            margin: 5px 0 0;
            color: #666;
        }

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
        .btn-refresh { background-color: #6c757d; }

        /* Form Styling */
        .form-container {
            background-color: #e9ecef;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .form-container h2 { text-align: center; margin-top: 0; color: #333; }
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 15px;
        }
        .form-group { display: flex; flex-direction: column; }
        .form-group.full-width { grid-column: 1 / -1; }
        .form-group label { margin-bottom: 5px; font-weight: bold; color: #555; }
        .form-group input, .form-group select { padding: 10px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px; }
        .form-actions { display: flex; justify-content: flex-end; gap: 10px; grid-column: 1 / -1; margin-top: 20px; }
        .btn-save { background-color: #28a745; }
        .btn-cancel { background-color: #dc3545; }

        /* Table Styling */
        .table-container {
            width: 100%;
            overflow-x: auto; /* Scrollbar akan muncul jika tabel lebih lebar dari kontainer */
        }
        table { width: 100%; border-collapse: collapse; }

        th,
        td {
            padding: 12px 15px;
            text-align: center;
            border: 1px solid #ddd;
            white-space: nowrap; /* <-- INI SOLUSINYA */
        }

        thead { background-color: #0056b3; color: white; }
        thead th { position: sticky; top: 0; background-color: #0056b3; z-index: 1; }
        tbody tr:nth-child(even) { background-color: #f8f9fa; }
        tbody tr:hover { background-color: #e9ecef; }
        .action-cell { min-width: 140px; }
        .action-btn { border: none; color: white; padding: 6px 10px; border-radius: 4px; cursor: pointer; margin: 0 3px; font-size: 14px; }
        .btn-view { background-color: #17a2b8; }
        .btn-edit { background-color: #ffc107; }
        .btn-delete { background-color: #dc3545; }
        #form-wrapper { display: none; }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>FORM DATA FREQTIME</h1>
            <p>SISTEM TANDA WAKTU NASIONAL</p>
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
                <h2 id="form-title">Form Entri Data Baru</h2>
                <div class="form-grid">
                    <div class="form-group">
                        <label for="checkDateTime">Tanggal & Waktu</label>
                        <input type="datetime-local" id="checkDateTime" required>
                    </div>
                    <div class="form-group">
                        <label for="fileNameMid">File Name (MID)</label>
                        <input type="number" id="fileNameMid" placeholder="Contoh: 60700" required>
                    </div>
                    <div class="form-group">
                        <label for="capacityKbps">Capacity (Kbps)</label>
                        <input type="number" id="capacityKbps" placeholder="Contoh: 75" required>
                    </div>
                    <div class="form-group">
                        <label for="operatorOpt">Operator (OPT)</label>
                        <input type="text" id="operatorOpt" placeholder="Contoh: MDM" required>
                    </div>
                    <div class="form-group">
                        <label for="ledPower">Power (on)</label>
                        <select id="ledPower">
                            <option value="V">V</option>
                            <option value="-">-</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="ledOsc">OSC (On)</label>
                        <select id="ledOsc">
                            <option value="V">V</option>
                            <option value="-">-</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="ledExt">Ext (On)</label>
                        <select id="ledExt">
                            <option value="V">V</option>
                            <option value="-">-</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="ledNormal">Normal (Off)</label>
                        <select id="ledNormal">
                            <option value="-">-</option>
                            <option value="V">V</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="ledXyz">XYZ (On)</label>
                        <select id="ledXyz">
                            <option value="V">V</option>
                            <option value="-">-</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="ledGps">GPS (On)</label>
                        <select id="ledGps">
                            <option value="V">V</option>
                            <option value="-">-</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="ledNm1">NM1 (Off)</label>
                        <select id="ledNm1">
                            <option value="-">-</option>
                            <option value="V">V</option>
                        </select>
                    </div>
                    <div class="form-group full-width">
                        <label for="keterangan">Keterangan</label>
                        <input type="text" id="keterangan" value="Normal">
                    </div>
                </div>
                <div class="form-actions">
                    <button class="btn btn-cancel" onclick="hideForm()"><i class="fas fa-times"></i> Cancel</button>
                    <button class="btn btn-save" onclick="handleSubmit()"><i class="fas fa-save"></i> Save</button>
                </div>
            </div>
        </div>
        <div class="table-container">
            <table id="freqtimeTable">
                <thead>
                    <tr>
                        <th rowspan="2">No</th><th rowspan="2">Tanggal Pengecekan</th><th rowspan="2">File Name (MID)</th><th rowspan="2">Capacity (Kbps)</th>
                        <th colspan="7">LED</th>
                        <th rowspan="2">Keterangan</th><th rowspan="2">OPT</th><th rowspan="2">Aksi</th>
                    </tr>
                    <tr>
                        <th>Power</th><th>OSC</th><th>Ext</th><th>Normal</th><th>XYZ</th><th>GPS</th><th>NM1</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
    <script>
        // Script JavaScript Anda tidak perlu diubah
        let freqtimeData = [];
        let currentEditId = null;
        const fields = ['checkDateTime', 'fileNameMid', 'capacityKbps', 'operatorOpt', 'ledPower', 'ledOsc', 'ledExt', 'ledNormal', 'ledXyz', 'ledGps', 'ledNm1', 'keterangan'];

        function saveData() { localStorage.setItem('freqtimeData', JSON.stringify(freqtimeData)); }
        function loadData() { const data = localStorage.getItem('freqtimeData'); freqtimeData = data ? JSON.parse(data) : []; }

        function renderTable() {
            const tableBody = document.querySelector("#freqtimeTable tbody");
            tableBody.innerHTML = "";
            freqtimeData.forEach((entry, index) => {
                const newRow = tableBody.insertRow();
                newRow.innerHTML = `<td>${index + 1}</td><td>${new Date(entry.checkDateTime).toLocaleString('id-ID', { dateStyle: 'short', timeStyle: 'medium' })}</td><td>${entry.fileNameMid}</td><td>${entry.capacityKbps}</td><td>${entry.ledPower}</td><td>${entry.ledOsc}</td><td>${entry.ledExt}</td><td>${entry.ledNormal}</td><td>${entry.ledXyz}</td><td>${entry.ledGps}</td><td>${entry.ledNm1}</td><td>${entry.keterangan}</td><td>${entry.operatorOpt}</td><td class="action-cell"><button class="action-btn btn-view" onclick="handleView('${entry.id}')"><i class="fas fa-eye"></i></button><button class="action-btn btn-edit" onclick="handleEdit('${entry.id}')"><i class="fas fa-edit"></i></button><button class="action-btn btn-delete" onclick="handleDelete('${entry.id}')"><i class="fas fa-trash"></i></button></td>`;
            });
        }
        function showForm() { document.getElementById('form-wrapper').style.display = 'block'; }
        function hideForm() { document.getElementById('form-wrapper').style.display = 'none'; }
        function resetForm() { fields.forEach(fieldId => { const element = document.getElementById(fieldId); if (element.tagName === 'SELECT') { element.selectedIndex = (fieldId === 'ledNormal' || fieldId === 'ledNm1') ? 0 : 0; } else { element.value = (fieldId === 'keterangan') ? 'Normal' : ''; } }); currentEditId = null; }
        function handleCreateNew() { resetForm(); document.getElementById('form-title').textContent = 'Form Entri Data Baru'; showForm(); window.scrollTo(0, 0); }
        function handleRefresh() { loadData(); renderTable(); alert('Data has been refreshed from local storage.'); }
        function handleEdit(id) { const entry = freqtimeData.find(e => e.id === id); if (!entry) return; currentEditId = id; fields.forEach(fieldId => { document.getElementById(fieldId).value = entry[fieldId]; }); document.getElementById('form-title').textContent = 'Edit Data Freqtime'; showForm(); window.scrollTo(0, 0); }
        function handleView(id) { const entry = freqtimeData.find(e => e.id === id); if (!entry) return; let details = `Tanggal & Waktu: ${new Date(entry.checkDateTime).toLocaleString('id-ID')}\nFile Name (MID): ${entry.fileNameMid}\nCapacity (Kbps): ${entry.capacityKbps}\nOperator: ${entry.operatorOpt}\nKeterangan: ${entry.keterangan}\n\n--- STATUS LED ---\nPower: ${entry.ledPower}\nOSC: ${entry.ledOsc}\nExt: ${entry.ledExt}\nNormal: ${entry.ledNormal}\nXYZ: ${entry.ledXyz}\nGPS: ${entry.ledGps}\nNM1: ${entry.ledNm1}`; alert(details); }
        function handleDelete(id) { const entryIndex = freqtimeData.findIndex(e => e.id === id); if (entryIndex === -1) return; if (confirm(`Apakah Anda yakin ingin menghapus data ini?`)) { freqtimeData.splice(entryIndex, 1); saveData(); renderTable(); } }
        function handleSubmit() { const newEntry = { id: currentEditId || `freq_${new Date().getTime()}` }; let isValid = true; fields.forEach(fieldId => { newEntry[fieldId] = document.getElementById(fieldId).value; }); if (!newEntry.checkDateTime || !newEntry.fileNameMid || !newEntry.capacityKbps || !newEntry.operatorOpt) { alert("Harap isi field utama (Tanggal & Waktu, File Name, Capacity, dan Operator)."); isValid = false; } if (!isValid) return; if (currentEditId) { const index = freqtimeData.findIndex(e => e.id === currentEditId); freqtimeData[index] = newEntry; } else { freqtimeData.push(newEntry); } saveData(); renderTable(); hideForm(); resetForm(); }
        document.addEventListener('DOMContentLoaded', () => { loadData(); renderTable(); });
    </script>
</body>
</html>