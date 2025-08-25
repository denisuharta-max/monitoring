<?php
session_start();
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checklist Jam Atom Cesium 1</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f4f9;
            color: #333;
            margin: 20px;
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
        }
        .header h1 {
            color: #0056b3;
            margin: 0;
        }
        /* Form Styling */
        .form-container {
            background-color: #e9ecef;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .form-container h2 {
            text-align: center;
            margin-top: 0;
            color: #333;
        }
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 15px;
        }
        .form-group {
            display: flex;
            flex-direction: column;
        }
        .form-group label {
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
            font-size: 0.9em;
        }
        .form-group input, .form-group select {
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        fieldset {
            border: 1px solid #ccc;
            border-radius: 8px;
            padding: 15px;
            margin-top: 20px;
            grid-column: 1 / -1;
        }
        legend {
            font-weight: bold;
            color: #0056b3;
            padding: 0 10px;
        }
        .submit-button {
            width: 100%;
            padding: 12px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            margin-top: 20px;
        }
        /* Table Styling */
        .table-container {
            width: 100%;
            overflow-x: auto;
            margin-bottom: 30px; /* Jarak antar tabel */
        }
        table {
            width: 100%;
            border-collapse: collapse;
            white-space: nowrap;
        }
        th, td {
            padding: 12px 15px;
            text-align: left;
            border: 1px solid #ddd;
            vertical-align: middle;
        }
        thead {
            background-color: #0056b3;
            color: white;
        }
        thead th {
            position: sticky;
            top: 0;
            background-color: #0056b3;
            text-align: center;
        }
        .parameter-name {
            font-weight: bold;
        }
        .status-input {
            text-align: center;
        }
               .action-buttons {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }
        .action-button {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-back {
            background-color: #e74c3c; /* Merah */
        }
        .btn-save {
            background-color: #1abc9c; /* Hijau/Teal */
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="header">
            <h1>Monitoring - Jam Atom Cesium 1</h1>
        </div>

        <!-- Formulir Entri Data Manual -->
        <div class="form-container">
            <h2>Parameter Primary Frequency Standard Cesium Clock</h2>
            <div class="form-grid">
                <div class="form-group">
                    <label for="checkDate">Tanggal</label>
                    <input type="date" id="checkDate">
                </div>
                <div class="form-group">
                    <label for="checkTime">Waktu</label>
                    <input type="text" id="checkTime" pattern="([01][0-9]|2[0-3]):[0-5][0-9]:[0-5][0-9]" placeholder="JJ:MM:DD" required>
                </div>
                <div class="form-group">
                    <label for="operatorName">Operator</label>
                    <input type="text" id="operatorName" placeholder="Inisial, cth: MDM">
                </div>
                <div class="form-group">
                    <label for="waktuPengambilan">Waktu Pengambilan</label>
                    <select id="waktuPengambilan">
                        <option value="P">Pagi (P)</option>
                        <option value="S">Sore (S)</option>
                    </select>
                </div>
            </div>

            <fieldset>
                <legend>Parameter Status</legend>
                <div class="form-grid" id="parameterForm">
                    <!-- Input untuk setiap parameter akan dibuat oleh JavaScript -->
                </div>
                 <div class="form-group" style="margin-top: 15px;">
                    <label for="keterangan">Keterangan</label>
                    <input type="text" id="keterangan" value="Operating Normally">
                </div>
            </fieldset>
            
            <fieldset>
                <legend>Temperatur & Humidity</legend>
                <div class="form-grid" id="tempHumidForm">
                    <!-- Input untuk Temperatur & Humidity akan dibuat oleh JavaScript -->
                </div>
            </fieldset>

            <button class="submit-button" onclick="submitPengecekan()">Submit Pengecekan</button>
        </div>

        <div class="table-container">
            <h3>Parameter Utama</h3>
            <table id="checklistTable">
                <thead>
                    <tr>
                        <th>Parameter</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>

        <div class="table-container">
            <h3>Temperatur & Humidity</h3>
            <table id="tempHumidTable">
                <thead>
                    <tr>
                        <th colspan="2">BEURER HM 16</th>
                        <th colspan="2">1 (atas pintu)</th>
                        <th colspan="2">2 (atas alat)</th>
                    </tr>
                    <tr>
                        <th>°C</th>
                        <th>%</th>
                        <th>°C</th>
                        <th>%</th>
                        <th>°C</th>
                        <th>%</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Baris data temperatur akan dibuat oleh JavaScript -->
                </tbody>
            </table>
                    </div> <div class="action-buttons">
            <button class="action-button btn-back" onclick="window.history.back()">Back</button>
            <button class="action-button btn-save" onclick="submitPengecekan()">Save</button>
        </div>
        </div>
    </div>

    </div>
    <script>
        const parameters = [
            "Status Cesium (A/CO)", "Ion Pump (µ)", "Oven Monitor(v) (CBT)", "Oven Monitor (VCXO)", 
            "VCXO(%) Control Voltage", "C-Field Current(mA)", "Microwave SIgnal Strength for CB (A%)", 
            "Microwave SIgnal Strength for CB (B%)", "Electron Multiplier(v)", "Signal Gain(%)"
        ];
        
        const tempHumidParams = [
            { id: 'beurerTemp', label: 'Temperatur BEURER HM 16 (°C)' },
            { id: 'beurerHumid', label: 'Humadity BEURER HM 16 (%)' },
            { id: 'pintuTemp', label: 'Temperatur Honeywell (atas pintu) (°C)' },
            { id: 'pintuHumid', label: 'Humadity Honeywell (atas pintu) (%)' },
            { id: 'alatTemp', label: 'Temperatur 2 (atas alat) (°C)' },
            { id: 'alatHumid', label: 'Humadity 2 (atas alat) (%)' }
        ];

        const checklistTableBody = document.querySelector("#checklistTable tbody");
        const parameterForm = document.getElementById("parameterForm");
        const tempHumidForm = document.getElementById("tempHumidForm");
        const tempHumidTableBody = document.querySelector("#tempHumidTable tbody");

        // Generate baris tabel dan field form untuk parameter utama
        parameters.forEach(param => {
            const row = checklistTableBody.insertRow();
            row.insertCell().textContent = param;
            const formGroup = document.createElement('div');
            formGroup.className = 'form-group';
            const inputId = `param-${param.replace(/[^a-zA-Z0-9]/g, "")}`;
            formGroup.innerHTML = `<label for="${inputId}">${param}</label><input type="text" id="${inputId}" placeholder="Masukkan nilai...">`;
            parameterForm.appendChild(formGroup);
        });
        const ketRow = checklistTableBody.insertRow();
        ketRow.insertCell().textContent = 'Keterangan';

        // Generate field form untuk temperatur & humidity
        tempHumidParams.forEach(thParam => {
            const formGroup = document.createElement('div');
            formGroup.className = 'form-group';
            formGroup.innerHTML = `<label for="${thParam.id}">${thParam.label}</label><input type="text" id="${thParam.id}" placeholder="Nilai...">`;
            tempHumidForm.appendChild(formGroup);
        });

        function submitPengecekan() {
            const dateValue = document.getElementById('checkDate').value;
            const timeValue = document.getElementById('checkTime').value;
            const operatorValue = document.getElementById('operatorName').value.toUpperCase();
            const waktuPengambilan = document.getElementById('waktuPengambilan').value;

            if (!dateValue || !timeValue || !operatorValue) {
                alert("Harap isi semua field (Tanggal, Waktu, dan Operator).");
                return;
            }

            const dateParts = dateValue.split('-');
            const formattedDate = `${dateParts[2]}/${dateParts[1]}/${dateParts[0]}`;
            const headerText = `${formattedDate} ${timeValue} (${operatorValue} / ${waktuPengambilan})`;

            // Tambah header ke kedua tabel
            const checklistHeaderRow = document.querySelector('#checklistTable thead tr');
            checklistHeaderRow.insertCell().innerHTML = headerText;
            
            const tempHumidHeaderRow = document.querySelector('#tempHumidTable thead tr:first-child');
            const newTh = document.createElement('th');
            newTh.colSpan = 6;
            newTh.innerHTML = headerText;
            tempHumidHeaderRow.innerHTML = ''; // Kosongkan dulu
            tempHumidHeaderRow.appendChild(newTh);


            // Tambah data ke tabel parameter utama
            parameters.forEach((param, index) => {
                const inputId = `param-${param.replace(/[^a-zA-Z0-9]/g, "")}`;
                const value = document.getElementById(inputId).value;
                document.querySelector(`#checklistTable tbody tr:nth-child(${index + 1})`).insertCell().textContent = value;
            });
            const keteranganValue = document.getElementById('keterangan').value;
            ketRow.insertCell().textContent = keteranganValue;

            // Tambah data ke tabel temperatur & humidity
            const newTempHumidRow = tempHumidTableBody.insertRow(0); // Tambah di atas
            tempHumidParams.forEach(thParam => {
                const value = document.getElementById(thParam.id).value;
                newTempHumidRow.insertCell().textContent = value;
            });

            // Reset form
            document.getElementById('checkDate').value = '';
            document.getElementById('checkTime').value = '';
            document.getElementById('operatorName').value = '';
            document.getElementById('keterangan').value = 'Operating Normally';
            parameters.forEach(param => {
                document.getElementById(`param-${param.replace(/[^a-zA-Z0-9]/g, "")}`).value = '';
            });
            tempHumidParams.forEach(thParam => {
                document.getElementById(thParam.id).value = '';
            });
        }
    </script>
</body>
</html>
