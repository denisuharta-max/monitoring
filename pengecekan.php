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
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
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

        .form-group input,
        .form-group select {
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
            margin-bottom: 30px;
            /* Jarak antar tabel */
        }

        table {
            width: 100%;
            border-collapse: collapse;
            white-space: nowrap;
        }

        th,
        td {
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
            background-color: #e74c3c;
            /* Merah */
        }

        .btn-save {
            background-color: #1abc9c;
            /* Hijau/Teal */
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="header">
            <h1>Monitoring - Jam Atom Cesium 1</h1>
        </div>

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
                </div>
                <div class="form-group" style="margin-top: 15px;">
                    <label for="keterangan">Keterangan</label>
                    <input type="text" id="keterangan" value="Operating Normally">
                </div>
            </fieldset>

            <fieldset>
                <legend>Temperatur & Humidity</legend>
                <div class="form-grid" id="tempHumidForm">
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
        </div>
        <div class="action-buttons">
            <button class="action-button btn-back" onclick="window.history.back()">Back</button>
            <button class="action-button btn-save" onclick="submitPengecekan()">Save</button>
        </div>
    </div>
    </div>

    </div>
    <script>
        // Define parameters with valid ID-safe names
        const parameters = [{
                name: "Ion Pump (µ)",
                id: "param_ion_pump"
            },
            {
                name: "Oven Monitor (CBT)",
                id: "param_oven_monitor_cbt"
            },
            {
                name: "Oven Monitor (OSC)",
                id: "param_oven_monitor_osc"
            },
            {
                name: "Osc Freq Control(%)",
                id: "param_osc_freq_control"
            },
            {
                name: "C-Field Current(mA)",
                id: "param_c_field_current"
            },
            {
                name: "RF-Amplitude(A%)",
                id: "param_rf_amplitude_a"
            },
            {
                name: "RF-Amplitude(B%)",
                id: "param_rf_amplitude_b"
            },
            {
                name: "Electron Multiplier(v)",
                id: "param_electron_multiplier"
            },
            {
                name: "Signal Gain(%)",
                id: "param_signal_gain"
            }
        ];

        const tempHumidParams = [{
                id: 'beurerTemp',
                label: 'Temperatur BEURER HM 16 (°C)'
            },
            {
                id: 'beurerHumid',
                label: 'Humadity BEURER HM 16 (%)'
            },
            {
                id: 'pintuTemp',
                label: 'Temperatur Honeywell (atas pintu) (°C)'
            },
            {
                id: 'pintuHumid',
                label: 'Humadity Honeywell (atas pintu) (%)'
            },
            {
                id: 'alatTemp',
                label: 'Temperatur 2 (atas alat) (°C)'
            },
            {
                id: 'alatHumid',
                label: 'Humadity 2 (atas alat) (%)'
            }
        ];

        const checklistTableBody = document.querySelector("#checklistTable tbody");
        const parameterForm = document.getElementById("parameterForm");
        const tempHumidForm = document.getElementById("tempHumidForm");
        const tempHumidTableBody = document.querySelector("#tempHumidTable tbody");

        // Generate table rows and form fields for main parameters
        parameters.forEach(param => {
            const row = checklistTableBody.insertRow();
            row.insertCell().textContent = param.name;
            const formGroup = document.createElement('div');
            formGroup.className = 'form-group';
            formGroup.innerHTML = `<label for="${param.id}">${param.name}</label><input type="text" id="${param.id}" placeholder="Masukkan nilai...">`;
            parameterForm.appendChild(formGroup);
        });
        const ketRow = checklistTableBody.insertRow();
        ketRow.insertCell().textContent = 'Keterangan';

        // Generate form fields for temperature & humidity
        tempHumidParams.forEach(thParam => {
            const formGroup = document.createElement('div');
            formGroup.className = 'form-group';
            formGroup.innerHTML = `<label for="${thParam.id}">${thParam.label}</label><input type="text" id="${thParam.id}" placeholder="Nilai...">`;
            tempHumidForm.appendChild(formGroup);
        });

        async function submitPengecekan() {
            const dateValue = document.getElementById('checkDate').value;
            const timeValue = document.getElementById('checkTime').value;
            const operatorValue = document.getElementById('operatorName').value.toUpperCase();

            if (!dateValue || !timeValue || !operatorValue) {
                alert("Harap isi semua field (Tanggal, Waktu, dan Operator).");
                return;
            }

            // Create a data object with keys matching database columns
            const dataToSend = {
                tanggal: dateValue,
                waktu: timeValue,
                operator: operatorValue,
                waktu_pengambilan: document.getElementById('waktuPengambilan').value,
                keterangan: document.getElementById('keterangan').value,
                status_cesium: document.getElementById('keterangan').value,
                ion_pump: document.getElementById('param_ion_pump').value,
                oven_monitor_cbt: document.getElementById('param_oven_monitor_cbt').value,
                oven_monitor_vcxo: document.getElementById('param_oven_monitor_osc').value,
                vcxo_control_voltage: document.getElementById('param_osc_freq_control').value,
                c_field_current: document.getElementById('param_c_field_current').value,
                microwave_signal_a: document.getElementById('param_rf_amplitude_a').value,
                microwave_signal_b: document.getElementById('param_rf_amplitude_b').value,
                electron_multiplier: document.getElementById('param_electron_multiplier').value,
                signal_gain: document.getElementById('param_signal_gain').value,
                beurer_temp: document.getElementById('beurerTemp').value,
                beurer_humid: document.getElementById('beurerHumid').value,
                pintu_temp: document.getElementById('pintuTemp').value,
                pintu_humid: document.getElementById('pintuHumid').value,
                alat_temp: document.getElementById('alatTemp').value,
                alat_humid: document.getElementById('alatHumid').value
            };

            try {
                const response = await fetch('save_pengecekan.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(dataToSend),
                });

                // Check if the response is ok (status in the range 200-299)
                if (!response.ok) {
                    const errorText = await response.text();
                    throw new Error(`Server responded with status ${response.status}: ${errorText}`);
                }

                const result = await response.json();

                if (result.success) {
                    // Tampilkan pesan sukses
                    alert(result.message);

                    // Alihkan (redirect) browser ke halaman daftar
                    // Ganti 'monitoring.php?page=jam_atom_1' sesuai dengan URL halaman daftar Anda
                    window.location.href = 'monitoring.php?page=jam_atom_1&t=' + new Date().getTime();

                } else {
                    alert('Submission failed: ' + result.message);
                }
            } catch (error) {
                console.error('Failed to submit form:', error);
                alert('An error occurred while submitting the form. Please check the console for details.');
            }
        }

        function updateTablesAfterSubmit(data) {
            const dateParts = data.tanggal.split('-');
            const formattedDate = `${dateParts[2]}/${dateParts[1]}/${dateParts[0]}`;
            const headerText = `${formattedDate} ${data.waktu} (${data.operator} / ${data.waktu_pengambilan})`;

            document.querySelector('#checklistTable thead tr').insertCell().innerHTML = headerText;

            const tempHumidHeaderRow = document.querySelector('#tempHumidTable thead tr:first-child');
            const newTh = document.createElement('th');
            newTh.colSpan = 6;
            newTh.innerHTML = headerText;
            tempHumidHeaderRow.innerHTML = ''; // Clear first
            tempHumidHeaderRow.appendChild(newTh);

            // Add data cells to the main parameter table
            document.querySelector(`#checklistTable tbody tr:nth-child(1)`).insertCell().textContent = data.ion_pump;
            document.querySelector(`#checklistTable tbody tr:nth-child(2)`).insertCell().textContent = data.oven_monitor_cbt;
            document.querySelector(`#checklistTable tbody tr:nth-child(3)`).insertCell().textContent = data.oven_monitor_vcxo;
            document.querySelector(`#checklistTable tbody tr:nth-child(4)`).insertCell().textContent = data.vcxo_control_voltage;
            document.querySelector(`#checklistTable tbody tr:nth-child(5)`).insertCell().textContent = data.c_field_current;
            document.querySelector(`#checklistTable tbody tr:nth-child(6)`).insertCell().textContent = data.microwave_signal_a;
            document.querySelector(`#checklistTable tbody tr:nth-child(7)`).insertCell().textContent = data.microwave_signal_b;
            document.querySelector(`#checklistTable tbody tr:nth-child(8)`).insertCell().textContent = data.electron_multiplier;
            document.querySelector(`#checklistTable tbody tr:nth-child(9)`).insertCell().textContent = data.signal_gain;
            ketRow.insertCell().textContent = data.keterangan;

            // Add data to the temperature & humidity table
            const newTempHumidRow = tempHumidTableBody.insertRow(0); // Add on top
            newTempHumidRow.insertCell().textContent = data.beurer_temp;
            newTempHumidRow.insertCell().textContent = data.beurer_humid;
            newTempHumidRow.insertCell().textContent = data.pintu_temp;
            newTempHumidRow.insertCell().textContent = data.pintu_humid;
            newTempHumidRow.insertCell().textContent = data.alat_temp;
            newTempHumidRow.insertCell().textContent = data.alat_humid;

            // Reset form fields
            document.getElementById('checkDate').value = '';
            document.getElementById('checkTime').value = '';
            document.getElementById('operatorName').value = '';
            document.getElementById('keterangan').value = 'Operating Normally';
            parameters.forEach(param => {
                document.getElementById(param.id).value = '';
            });
            tempHumidParams.forEach(thParam => {
                document.getElementById(thParam.id).value = '';
            });
        }
    </script>
</body>

</html>