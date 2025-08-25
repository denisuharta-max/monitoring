<?php
session_start();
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
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f4f9;
            color: #333;
            margin: 20px;
        }
        .container {
            max-width: 95%; margin: auto; background: #fff; padding: 20px;
            border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center; margin-bottom: 20px; border-bottom: 2px solid #0056b3;
            padding-bottom: 10px;
        }
        .header h1 { color: #0056b3; margin: 0; }
        
        /* ✨ CSS BARU UNTUK TOMBOL KEMBALI DAN KONTROL UTAMA ✨ */
        .main-controls {
            display: flex;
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
        
        .form-section {
            background-color: #e9ecef; padding: 20px; border-radius: 8px; margin-bottom: 20px;
        }
        .form-section h3 { margin-top: 0; text-align: center; }
        .form-container {
            display: flex; gap: 20px; align-items: flex-end;
            justify-content: center; flex-wrap: wrap;
        }
        .form-group { display: flex; flex-direction: column; }
        .form-group label { margin-bottom: 5px; font-weight: bold; }
        .form-group select, .form-group input {
            padding: 10px; border: 1px solid #ccc; border-radius: 4px;
        }
        .btn-display { background-color: #007bff; }
        .btn-add { background-color: #28a745; }
        .btn-refresh { background-color: #6c757d; }
        .btn-edit-main { background-color: #ffc107; color: #333; }
        .btn-save { background-color: #28a745; }
        .btn-cancel { background-color: #dc3545; }
        .btn-download { background-color: #17a2b8; }
        
        .table-container { width: 100%; overflow-x: auto; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        th, td {
            padding: 10px; text-align: center; border: 1px solid #ccc; min-width: 50px;
        }
        td.nama-personel {
            text-align: left; font-weight: bold; background-color: #f8f9fa;
            position: sticky; left: 0; z-index: 1; width: 250px;
        }
        th:first-child {
            position: sticky; left: 0; z-index: 2; background-color: #0056b3;
        }
        .weekend { background-color: #6c757d; color: white; }
        .shift-cell { background-color: #3b82f6; color: white; font-weight: bold; }
        .table-actions { display: flex; justify-content: flex-end; gap: 10px; }
        .edit-mode .table-container { border: 2px dashed #ffc107; }
        .edit-mode td:not(.nama-personel) { cursor: pointer; }
        .edit-mode td:not(.nama-personel):hover { background-color: #fff3cd; }
        #personelList { list-style: none; padding: 0; }
        #personelList li {
            display: flex; justify-content: space-between; align-items: center;
            padding: 8px; border-bottom: 1px solid #ddd;
        }
        .btn-delete-personel { background-color: #dc3545; padding: 5px 10px; font-size: 12px; }
    </style>
</head>
<body>

    <div class="container" id="mainContainer">
        <div class="header">
            <h1>JADWAL SHIFT CHECKLIST PERALATAN TANDA WAKTU</h1>
        </div>

        <div class="main-controls">
            <a href="monitoring.php" class="btn btn-outline-dark">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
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
                    <button class="btn btn-add" onclick="addPersonel()">
                        <i class="fas fa-user-plus"></i> Tambah Personel
                    </button>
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
                <button class="btn btn-display" onclick="tampilkanKalender()">
                    <i class="fas fa-calendar-alt"></i> Tampilkan Jadwal
                </button>
                <button class="btn btn-refresh" onclick="handleRefresh()">
                    <i class="fas fa-sync-alt"></i> Refresh Data
                </button>
            </div>
        </div>
        
        <div class="table-container">
            <table id="jadwalTable">
                <thead></thead>
                <tbody></tbody>
            </table>
        </div>

        <div class="table-actions" id="tableActions"></div>

    </div>

    <script>
        // --- SEMUA KODE JAVASCRIPT LAMA ANDA TETAP SAMA ---
        const selectBulan = document.getElementById('selectBulan');
        const selectTahun = document.getElementById('selectTahun');
        const namaBulan = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];
        let personel = [];
        let shiftData = {};
        let tempShiftData = {};
        let isEditMode = false;

        function saveData() {
            localStorage.setItem('shiftPersonel', JSON.stringify(personel));
            localStorage.setItem('shiftData', JSON.stringify(shiftData));
        }

        function loadData() {
            const savedPersonel = localStorage.getItem('shiftPersonel');
            personel = savedPersonel ? JSON.parse(savedPersonel) : ["Noor (NEF)", "Evy (EVR)", "Devid (DIS)", "Dimash (MDM)", "Woro (FWR)", "Deni (DEN)"];
            const savedShifts = localStorage.getItem('shiftData');
            shiftData = savedShifts ? JSON.parse(savedShifts) : {};
        }

        function renderPersonelList() {
            const personelListUl = document.getElementById('personelList');
            personelListUl.innerHTML = '';
            personel.forEach((nama, index) => {
                const li = document.createElement('li');
                li.innerHTML = `<span>${nama}</span><button class="btn-delete-personel" onclick="deletePersonel(${index})"><i class="fas fa-trash"></i> Hapus</button>`;
                personelListUl.appendChild(li);
            });
        }

        function addPersonel() {
            const inputNama = document.getElementById('inputNamaPersonel');
            const namaBaru = inputNama.value.trim();
            if (namaBaru && !personel.includes(namaBaru)) {
                personel.push(namaBaru);
                saveData();
                renderPersonelList();
                tampilkanKalender();
                inputNama.value = '';
            } else if (!namaBaru) { alert("Nama personel tidak boleh kosong."); }
            else { alert("Nama personel sudah ada."); }
        }

        function deletePersonel(index) {
            if (confirm(`Yakin ingin menghapus ${personel[index]}? Jadwal shift orang ini juga akan terhapus.`)) {
                const namaDihapus = personel[index];
                personel.splice(index, 1);
                for (const key in shiftData) {
                    shiftData[key] = shiftData[key].filter(shift => shift.person !== namaDihapus);
                }
                saveData();
                renderPersonelList();
                tampilkanKalender();
            }
        }

        function tampilkanKalender() {
            const bulan = parseInt(selectBulan.value);
            const tahun = parseInt(selectTahun.value);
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
                const dayOfWeek = tanggal.getDay();
                let thTanggal = document.createElement('th');
                thTanggal.innerHTML = i;
                let thHari = document.createElement('th');
                thHari.innerHTML = hari;
                if (dayOfWeek === 0 || dayOfWeek === 6) {
                    thTanggal.classList.add('weekend');
                    thHari.classList.add('weekend');
                }
                headerRow1.appendChild(thTanggal);
                headerRow2.appendChild(thHari);
            }
            const tbody = table.createTBody();
            personel.forEach(nama => {
                const row = tbody.insertRow();
                row.setAttribute('data-nama', nama);
                const cellNama = row.insertCell();
                cellNama.className = 'nama-personel';
                cellNama.innerHTML = nama;
                for (let i = 1; i <= jumlahHari; i++) {
                    const cell = row.insertCell();
                    cell.setAttribute('data-tanggal', i);
                    if(isEditMode) {
                        const fullDate = `${tahun}-${String(bulan + 1).padStart(2, '0')}-${String(i).padStart(2, '0')}`;
                        cell.setAttribute('onclick', `handleCellClick('${nama}', '${fullDate}')`);
                    }
                }
            });
            const dataSource = isEditMode ? tempShiftData : shiftData;
            displayShiftsOnTable(dataSource);
        }

        function displayShiftsOnTable(dataSource) {
            const bulan = parseInt(selectBulan.value);
            const tahun = parseInt(selectTahun.value);
            const key = `${tahun}-${String(bulan + 1).padStart(2, '0')}`;
            const shiftsForMonth = dataSource[key] || [];
            shiftsForMonth.forEach(shift => {
                const tanggal = new Date(shift.date + 'T00:00:00').getDate();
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
            renderTableActions();
            tampilkanKalender();
        }

        function saveChanges() {
            isEditMode = false;
            shiftData = JSON.parse(JSON.stringify(tempShiftData));
            saveData();
            document.getElementById('mainContainer').classList.remove('edit-mode');
            renderTableActions();
            tampilkanKalender();
            alert("Perubahan jadwal berhasil disimpan!");
        }

        function cancelEdit() {
            isEditMode = false;
            tempShiftData = {};
            document.getElementById('mainContainer').classList.remove('edit-mode');
            renderTableActions();
            tampilkanKalender();
        }
        
        function handleCellClick(person, date) {
            if (!isEditMode) return;
            const tanggalObj = new Date(date);
            const tahun = tanggalObj.getFullYear();
            const bulan = tanggalObj.getMonth();
            const key = `${tahun}-${String(bulan + 1).padStart(2, '0')}`;
            if (!tempShiftData[key]) tempShiftData[key] = [];
            const shiftIndex = tempShiftData[key].findIndex(s => s.person === person && s.date === date);
            if (shiftIndex > -1) {
                tempShiftData[key].splice(shiftIndex, 1);
            } else {
                const newShift = { id: `shift_${new Date().getTime()}`, person: person, date: date };
                tempShiftData[key].push(newShift);
            }
            tampilkanKalender();
        }
        
        function handleRefresh() {
            loadData();
            renderPersonelList();
            tampilkanKalender();
            alert("Data shift dan personel telah dimuat ulang.");
        }
        
        function downloadJadwalAsImage() {
            const table = document.getElementById('jadwalTable');
            const bulanTerpilih = namaBulan[selectBulan.value];
            const tahunTerpilih = selectTahun.value;
            const fileName = `Jadwal Shift - ${bulanTerpilih} ${tahunTerpilih}.png`;
            const options = { scale: 2, useCORS: true, logging: false };
            alert("Sedang memproses gambar jadwal... Mohon tunggu sebentar.");
            html2canvas(table, options).then(canvas => {
                const link = document.createElement('a');
                link.download = fileName;
                link.href = canvas.toDataURL('image/png');
                link.click();
            });
        }

        document.addEventListener('DOMContentLoaded', () => {
            namaBulan.forEach((bulan, index) => {
                selectBulan.add(new Option(bulan, index));
            });
            const today = new Date();
            selectBulan.value = today.getMonth();
            selectTahun.value = today.getFullYear();
            loadData();
            renderPersonelList();
            tampilkanKalender();
            renderTableActions();
        });
    </script>
</body>
</html>