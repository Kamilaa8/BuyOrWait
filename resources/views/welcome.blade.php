
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>BuyOrWait - Analisis Pembelian</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6fb;
            color: #252b42;
            padding: 30px 16px;
        }

        .container {
            max-width: 850px;
            margin: auto;
        }

        .header {
            margin-bottom: 25px;
        }

        .header h1 {
            font-size: 30px;
            color: #3546a5;
            margin-bottom: 8px;
        }

        .header p {
            color: #69718a;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 22px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.05);
        }

        .card h2 {
            font-size: 20px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #d6dbea;
            border-radius: 7px;
            font-size: 15px;
        }

        input:focus {
            outline: none;
            border-color: #5366d6;
        }

        small {
            display: block;
            color: #7b8298;
            margin-top: 6px;
        }

        button {
            background: #4356bd;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 7px;
            cursor: pointer;
            font-size: 15px;
        }

        button:hover {
            background: #34449e;
        }

        button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .result {
            display: none;
            margin-top: 22px;
            padding: 18px;
            border-radius: 8px;
            background: #f0f3ff;
        }

        .result h3 {
            margin-bottom: 12px;
        }

        .result-value {
            font-size: 28px;
            font-weight: bold;
            color: #3546a5;
            margin: 8px 0;
        }

        .error {
            color: #c62828;
            margin-top: 12px;
        }

        .success {
            color: #247a45;
            margin-top: 12px;
        }

        pre {
            white-space: pre-wrap;
            overflow-wrap: anywhere;
            font-size: 12px;
            margin-top: 15px;
            background: white;
            padding: 12px;
            border-radius: 6px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #e8eaf1;
            text-align: left;
            white-space: nowrap;
        }

        th {
            background: #f5f6fb;
        }

        @media (max-width: 600px) {
            body {
                padding: 20px 12px;
            }

            .card {
                padding: 18px;
            }
        }
    </style>
</head>

<body>
<div class="container">

    <header class="header">
        <h1>BuyOrWait</h1>
        <p>Sistem Pendukung Keputusan Prioritas Pembelian Barang</p>
    </header>

    <section class="card">
        <h2>Analisis Prioritas Pembelian</h2>

        <form id="analysisForm">
            <div class="form-group">
                <label for="kebutuhan">Tingkat Kebutuhan</label>
                <input type="number" id="kebutuhan" name="kebutuhan"
                    min="0" max="100" step="1" required>
                <small>Masukkan nilai kebutuhan antara 0–100.</small>
            </div>

            <div class="form-group">
                <label for="urgensi">Urgensi Pembelian</label>
                <input type="number" id="urgensi" name="urgensi"
                    min="0" max="100" step="1" required>
                <small>Masukkan nilai urgensi antara 0–100.</small>
            </div>

            <div class="form-group">
                <label for="kemampuan_keuangan">Kemampuan Keuangan</label>
                <input type="number" id="kemampuan_keuangan"
                    name="kemampuan_keuangan"
                    min="0" max="100" step="1" required>
                <small>Masukkan nilai kemampuan keuangan antara 0–100.</small>
            </div>

            <button type="submit" id="submitButton">
                Analisis Sekarang
            </button>

            <p id="message"></p>
        </form>

        <div class="result" id="result">
            <h3>Hasil Analisis</h3>
            <p>Nilai Prioritas Pembelian:</p>
            <div class="result-value" id="nilaiPrioritas">-</div>
            <p>Rekomendasi: <strong id="rekomendasi">-</strong></p>
            <pre id="detailHasil"></pre>
        </div>
    </section>

    <section class="card">
        <h2>Riwayat Analisis</h2>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kebutuhan</th>
                        <th>Urgensi</th>
                        <th>Keuangan</th>
                        <th>Nilai Prioritas</th>
                        <th>Rekomendasi</th>
                    </tr>
                </thead>
                <tbody id="historyBody">
                    <tr>
                        <td colspan="6">Memuat riwayat...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

</div>

<script>
    const form = document.getElementById('analysisForm');
    const button = document.getElementById('submitButton');
    const message = document.getElementById('message');
    const result = document.getElementById('result');
    const historyBody = document.getElementById('historyBody');

    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    ).content;

    form.addEventListener('submit', async function(event) {
        event.preventDefault();

        button.disabled = true;
        button.textContent = 'Sedang menganalisis...';
        message.textContent = '';
        message.className = '';
        result.style.display = 'none';

        const formData = {
            kebutuhan: document.getElementById('kebutuhan').value,
            urgensi: document.getElementById('urgensi').value,
            kemampuan_keuangan: document.getElementById('kemampuan_keuangan').value
        };

        try {
            const response = await fetch('/analisis', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify(formData)
            });

            const data = await response.json();

            if (!response.ok) {
                if (data.errors) {
                    throw new Error(
                        Object.values(data.errors).flat().join('\n')
                    );
                }

                throw new Error(data.message || 'Analisis gagal dilakukan.');
            }

            document.getElementById('nilaiPrioritas').textContent =
                data.data.nilai_prioritas;

            document.getElementById('rekomendasi').textContent =
                data.data.rekomendasi;

            document.getElementById('detailHasil').textContent =
                JSON.stringify({
                    fuzzifikasi: data.data.fuzzifikasi,
                    aturan_aktif: data.data.aturan_aktif
                }, null, 2);

            result.style.display = 'block';

            message.textContent = data.message;
            message.className = 'success';

            loadHistory();

        } catch (error) {
            message.textContent = error.message;
            message.className = 'error';
        } finally {
            button.disabled = false;
            button.textContent = 'Analisis Sekarang';
        }
    });

    async function loadHistory() {
        try {
            const response = await fetch('/riwayat-analisis', {
                headers: {
                    'Accept': 'application/json'
                }
            });

            const result = await response.json();

            if (!response.ok) {
                throw new Error('Gagal mengambil riwayat.');
            }

            historyBody.replaceChildren();

            if (result.data.length === 0) {
                const row = document.createElement('tr');
                const cell = document.createElement('td');

                cell.colSpan = 6;
                cell.textContent = 'Belum ada riwayat analisis.';
                row.appendChild(cell);
                historyBody.appendChild(row);
                return;
            }

            result.data.forEach((item, index) => {
                const row = document.createElement('tr');

                const values = [
                    index + 1,
                    item.kebutuhan,
                    item.urgensi,
                    item.kemampuan_keuangan,
                    item.nilai_prioritas,
                    item.rekomendasi
                ];

                values.forEach(value => {
                    const cell = document.createElement('td');
                    cell.textContent = value;
                    row.appendChild(cell);
                });

                historyBody.appendChild(row);
            });

        } catch (error) {
            historyBody.textContent = error.message;
        }
    }

    loadHistory();
</script>

</body>
</html>
