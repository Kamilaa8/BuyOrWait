{{-- Menggunakan layout utama website --}}
@extends('layouts.app')

@section('title', 'Riwayat Analisis')

@section('content')

    {{-- Judul dan penjelasan halaman --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">
            Riwayat Analisis
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            Lihat kembali hasil penilaian pembelian yang telah dilakukan.
        </p>
    </div>

    {{-- Ringkasan jumlah analisis berdasarkan rekomendasi --}}
    <div class="mb-6 grid grid-cols-2 gap-4 xl:grid-cols-4">

        <div class="rounded-2xl border border-slate-200 bg-white p-5">
            <p class="text-sm text-slate-500">Total Analisis</p>
            <p id="totalAnalisis"
                class="mt-2 text-3xl font-bold text-slate-800">
                0
            </p>
        </div>

        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-5">
            <p class="text-sm text-emerald-700">Beli Sekarang</p>
            <p id="totalBeli"
                class="mt-2 text-3xl font-bold text-emerald-700">
                0
            </p>
        </div>

        <div class="rounded-2xl border border-amber-200 bg-amber-50 p-5">
            <p class="text-sm text-amber-700">Pertimbangkan</p>
            <p id="totalPertimbangkan"
                class="mt-2 text-3xl font-bold text-amber-700">
                0
            </p>
        </div>

        <div class="rounded-2xl border border-red-200 bg-red-50 p-5">
            <p class="text-sm text-red-700">Tunda</p>
            <p id="totalTunda"
                class="mt-2 text-3xl font-bold text-red-700">
                0
            </p>
        </div>

    </div>

    {{-- Card untuk menampilkan tabel riwayat --}}
    <div class="overflow-hidden rounded-2xl border
        border-slate-200 bg-white shadow-sm">

        <div class="flex flex-wrap items-center justify-between
            gap-4 border-b border-slate-200 p-6">

            <div>
                <h2 class="text-lg font-bold text-slate-800">
                    Daftar Riwayat
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Hasil analisis yang tersimpan dalam database.
                </p>
            </div>

            {{-- Tombol untuk melakukan analisis baru --}}
            <a href="{{ route('analisis.create') }}"
                class="rounded-xl bg-emerald-600 px-4 py-3
                text-sm font-semibold text-white
                hover:bg-emerald-700">

                + Analisis Baru

            </a>

        </div>
        {{-- Petunjuk untuk melihat seluruh isi tabel pada layar kecil --}}
        <p class="px-6 py-3 text-xs text-slate-500 lg:hidden">
            Geser tabel ke samping untuk melihat data lainnya.
        </p>

        {{-- Tabel dapat digeser ke samping pada layar kecil --}}
        <div class="overflow-x-auto">

            <table class="w-full whitespace-nowrap text-left text-sm">

                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-6 py-4">No.</th>
                        <th class="px-6 py-4">Nama Barang</th>
                        <th class="px-6 py-4">Kebutuhan</th>
                        <th class="px-6 py-4">Urgensi</th>
                        <th class="px-6 py-4">Keuangan</th>
                        <th class="px-6 py-4">Nilai Prioritas</th>
                        <th class="px-6 py-4">Rekomendasi</th>
                        <th class="px-6 py-4">Tanggal</th>
                    </tr>
                </thead>

                {{-- Data riwayat akan dimasukkan melalui JavaScript --}}
                <tbody id="historyTable"
                    class="divide-y divide-slate-100">

                    <tr>
                        <td colspan="8"
                            class="px-6 py-10 text-center text-slate-500">
                            Memuat riwayat analisis...
                        </td>
                    </tr>

                </tbody>

            </table>

        </div>

    </div>

@endsection

@push('scripts')

<script>

    // Mengambil elemen tabel riwayat
    const historyTable = document.getElementById('historyTable');

    // Menampilkan pesan ketika data kosong atau gagal dimuat
    function showTableMessage(message) {
        historyTable.replaceChildren();

        const row = document.createElement('tr');
        const cell = document.createElement('td');

        cell.colSpan = 8;
        cell.className = 'px-6 py-10 text-center text-slate-500';
        cell.textContent = message;

        row.appendChild(cell);
        historyTable.appendChild(row);
    }

    // Menentukan warna sesuai rekomendasi pembelian
    function getRecommendationColor(recommendation) {

        switch (recommendation.toLowerCase()) {

            case 'beli sekarang':
                return 'bg-emerald-100 text-emerald-700';

            case 'pertimbangkan':
                return 'bg-amber-100 text-amber-700';

            case 'tunda':
                return 'bg-red-100 text-red-700';

            default:
                return 'bg-slate-100 text-slate-700';
        }
    }

    // Menghitung jumlah analisis berdasarkan rekomendasi
    function updateSummary(analyses) {

        document.getElementById('totalAnalisis').textContent =
            analyses.length;

        document.getElementById('totalBeli').textContent =
            analyses.filter(item =>
                item.rekomendasi.toLowerCase() === 'beli sekarang'
            ).length;

        document.getElementById('totalPertimbangkan').textContent =
            analyses.filter(item =>
                item.rekomendasi.toLowerCase() === 'pertimbangkan'
            ).length;

        document.getElementById('totalTunda').textContent =
            analyses.filter(item =>
                item.rekomendasi.toLowerCase() === 'tunda'
            ).length;
    }

    // Mengubah format tanggal menjadi format Indonesia
    function formatDate(date) {

        return date
            ? new Date(date).toLocaleDateString('id-ID')
            : '-';
    }

    // Mengambil data riwayat dari backend
    async function loadHistory() {

        try {

            const response = await fetch(
                "{{ route('analisis.index') }}",
                {
                    headers: {
                        'Accept': 'application/json'
                    }
                }
            );

            // Memeriksa apakah data berhasil diambil
            if (!response.ok) {
                throw new Error('Riwayat gagal dimuat.');
            }

            const result = await response.json();
            const analyses = result.data;

            // Memperbarui jumlah analisis pada card ringkasan
            updateSummary(analyses);

            // Menampilkan pesan jika belum ada riwayat
            if (analyses.length === 0) {

                showTableMessage('Belum ada riwayat analisis.');

                return;
            }

            // Menghapus isi tabel sebelum menampilkan data
            historyTable.replaceChildren();

            // Menampilkan setiap data analisis ke dalam tabel
            analyses.forEach((item, index) => {

                const row = document.createElement('tr');

                row.className = 'hover:bg-slate-50';

                const values = [
                    index + 1,
                    item.nama_barang,
                    item.kebutuhan,
                    item.urgensi,
                    item.kemampuan_keuangan,
                    Number(item.nilai_prioritas).toFixed(2)
                ];

                // Membuat kolom untuk setiap nilai penilaian
                values.forEach(value => {

                    const cell = document.createElement('td');

                    cell.className = 'px-6 py-4 text-slate-700';
                    cell.textContent = value;

                    row.appendChild(cell);

                });

                // Menampilkan rekomendasi dengan warna yang sesuai
                const recommendationCell = document.createElement('td');
                recommendationCell.className = 'px-6 py-4';

                const badge = document.createElement('span');

                badge.className =
                    'rounded-full px-3 py-1 text-xs font-semibold ' +
                    getRecommendationColor(item.rekomendasi);

                badge.textContent = item.rekomendasi;

                recommendationCell.appendChild(badge);
                row.appendChild(recommendationCell);

                // Menampilkan tanggal analisis
                const dateCell = document.createElement('td');

                dateCell.className = 'px-6 py-4 text-slate-500';
                dateCell.textContent = formatDate(item.created_at);

                row.appendChild(dateCell);

                historyTable.appendChild(row);

            });

        } catch (error) {

            // Menampilkan pesan jika terjadi kesalahan
            showTableMessage('Gagal mengambil riwayat analisis.');

        }
    }

    // Menampilkan riwayat ketika halaman dibuka
    loadHistory();

</script>

@endpush