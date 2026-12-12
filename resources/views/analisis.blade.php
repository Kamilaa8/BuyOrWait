{{-- Menggunakan layout utama website --}}
@extends('layouts.app')

@section('title', 'Analisis Pembelian')

@section('content')

<div class="mx-auto max-w-4xl">

    {{-- Judul dan penjelasan halaman --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">
            Analisis Pembelian
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            Tentukan prioritas pembelian berdasarkan kebutuhan,
            urgensi, dan kemampuan keuangan Anda.
        </p>
    </div>

    {{-- Card utama untuk form penilaian --}}
    <div class="rounded-2xl border border-slate-200
        bg-white p-6 shadow-sm md:p-8">

        <div class="mb-6 border-b border-slate-200 pb-5">
            <h2 class="text-xl font-bold text-slate-800">
                Form Penilaian Barang
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Masukkan nilai secara langsung atau gunakan slider
                dengan rentang 0–100.
            </p>
        </div>

        {{-- Form untuk mengirim data penilaian --}}
        <form id="analysisForm"
            action="{{ route('analisis.store') }}"
            method="POST">

            @csrf

            {{-- Input nama barang --}}
            <div class="mb-6">
                <label for="nama_barang"
                    class="mb-2 block text-sm font-semibold text-slate-700">
                    Nama Barang
                </label>

                <input
                    type="text"
                    id="nama_barang"
                    name="nama_barang"
                    placeholder="Contoh: Laptop ASUS"
                    maxlength="255"
                    required
                    class="w-full rounded-xl border border-slate-300
                    px-4 py-3 text-sm text-slate-700
                    outline-none focus:border-emerald-500
                    focus:ring-2 focus:ring-emerald-100"
                >
            </div>

            {{-- Daftar variabel penilaian --}}
            @foreach ([
                [
                    'id' => 'kebutuhan',
                    'label' => 'Tingkat Kebutuhan',
                    'description' => 'Seberapa penting barang tersebut bagi Anda?',
                    'min' => 'Tidak penting',
                    'max' => 'Sangat penting'
                ],
                [
                    'id' => 'urgensi',
                    'label' => 'Urgensi Pembelian',
                    'description' => 'Seberapa mendesak barang tersebut harus dibeli?',
                    'min' => 'Tidak mendesak',
                    'max' => 'Sangat mendesak'
                ],
                [
                    'id' => 'kemampuan_keuangan',
                    'label' => 'Kemampuan Keuangan',
                    'description' => 'Seberapa siap keuangan Anda untuk membeli barang?',
                    'min' => 'Tidak mampu',
                    'max' => 'Sangat mampu'
                ]
            ] as $item)

                {{-- Card setiap variabel penilaian --}}
                <div class="mb-5 rounded-xl border
                    border-slate-200 bg-slate-50 p-5">

                    {{-- Judul, deskripsi, dan input angka --}}
                    <div class="flex items-start justify-between gap-4">

                        <div>
                            <label for="{{ $item['id'] }}"
                                class="font-semibold text-slate-800">
                                {{ $item['label'] }}
                            </label>

                            <p class="mt-1 text-sm text-slate-500">
                                {{ $item['description'] }}
                            </p>
                        </div>

                        {{-- Input nilai secara langsung --}}
                        <div class="shrink-0">
                            <input
                                type="number"
                                id="{{ $item['id'] }}-number"
                                min="0"
                                max="100"
                                step="1"
                                value="50"
                                class="w-20 rounded-lg border
                                border-emerald-200 bg-white
                                px-3 py-2 text-center font-bold
                                text-emerald-700
                                focus:border-emerald-500
                                focus:outline-none
                                focus:ring-2 focus:ring-emerald-100"
                                oninput="updateFromNumber(this)"
                                onchange="normalizeNumber(this)">
                        </div>

                    </div>

                    {{-- Slider penilaian --}}
                    <input
                        type="range"
                        id="{{ $item['id'] }}"
                        name="{{ $item['id'] }}"
                        min="0"
                        max="100"
                        step="1"
                        value="50"
                        required
                        class="mt-6 h-2 w-full cursor-pointer
                        accent-emerald-600"
                        oninput="updateFromSlider(this)">

                    {{-- Keterangan nilai minimum dan maksimum --}}
                    <div class="mt-2 flex justify-between gap-2
                        text-xs text-slate-500">

                        <span>0 — {{ $item['min'] }}</span>
                        <span>100 — {{ $item['max'] }}</span>

                    </div>

                </div>

            @endforeach

            {{-- Tombol analisis dan reset --}}
            <div class="mt-6 flex flex-col gap-3 sm:flex-row">

                <button type="submit" id="submitButton"
                    class="flex-1 rounded-xl bg-emerald-600
                    px-6 py-3 font-semibold text-white
                    transition hover:bg-emerald-700
                    disabled:cursor-not-allowed disabled:opacity-50">

                    Analisis Sekarang

                </button>

                <button type="reset"
                    class="rounded-xl border border-slate-300
                    px-6 py-3 font-semibold text-slate-600
                    transition hover:bg-slate-100">

                    Reset

                </button>

            </div>

            {{-- Pesan keberhasilan atau kesalahan --}}
            <p id="message" role="status"
                class="mt-4 hidden rounded-lg p-3 text-sm">
            </p>

        </form>

    </div>

    <div id="result" class="mt-6 hidden space-y-6">

        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm md:p-8">
            <div class="flex flex-wrap items-start justify-between gap-4 border-b border-slate-200 pb-5">
                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-emerald-600">
                        Hasil Analisis Fuzzy Mamdani
                    </span>
                    <h2 id="resNamaBarang" class="mt-1 text-2xl font-bold text-slate-800">
                        -
                    </h2>
                </div>
                <span id="rekomendasi"
                    class="inline-flex items-center rounded-full px-4 py-1.5 text-sm font-bold">
                    -
                </span>
            </div>

            <div class="mt-6 grid gap-6 md:grid-cols-2">
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                    <p class="text-sm font-medium text-slate-500">
                        Skor Prioritas Pembelian
                    </p>
                    <div class="mt-2 flex items-baseline gap-2">
                        <span id="nilaiPrioritas" class="text-4xl font-bold text-emerald-600">
                            0.00
                        </span>
                        <span class="text-sm font-medium text-slate-400">/ 100</span>
                    </div>
                    <div class="mt-4 h-3 w-full overflow-hidden rounded-full bg-slate-200">
                        <div id="scoreBar"
                            class="h-full rounded-full bg-emerald-600 transition-all duration-500"
                            style="width: 0%">
                        </div>
                    </div>
                    <div class="mt-2 flex justify-between text-xs text-slate-400">
                        <span>0 (Tunda)</span>
                        <span>40</span>
                        <span>65</span>
                        <span>100 (Beli Sekarang)</span>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 text-center">
                        <p class="text-xs font-medium text-slate-500">Kebutuhan</p>
                        <p id="resKebutuhan" class="mt-2 text-2xl font-bold text-slate-800">-</p>
                        <p class="mt-1 text-xs text-slate-400">dari 100</p>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 text-center">
                        <p class="text-xs font-medium text-slate-500">Urgensi</p>
                        <p id="resUrgensi" class="mt-2 text-2xl font-bold text-slate-800">-</p>
                        <p class="mt-1 text-xs text-slate-400">dari 100</p>
                    </div>
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 text-center">
                        <p class="text-xs font-medium text-slate-500">Keuangan</p>
                        <p id="resKeuangan" class="mt-2 text-2xl font-bold text-slate-800">-</p>
                        <p class="mt-1 text-xs text-slate-400">dari 100</p>
                    </div>
                </div>
            </div>

            <div class="mt-5 rounded-xl border border-slate-200 bg-slate-50 p-4">
                <p class="text-sm font-semibold text-slate-700">Ringkasan Keputusan</p>
                <p id="resPenjelasan" class="mt-1 text-sm leading-relaxed text-slate-600">-</p>
            </div>

            <div id="financialWarning"
                class="mt-4 hidden rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                <p class="font-semibold">Pengingat Ketersediaan Dana</p>
                <p id="financialWarningText" class="mt-1 leading-relaxed"></p>
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm md:p-8">
            <h3 class="text-lg font-bold text-slate-800">
                Visualisasi Proses Fuzzy Mamdani
            </h3>
            <p class="mt-1 text-sm text-slate-500">
                Grafik fungsi keanggotaan, hasil implikasi aturan, agregasi kurva, dan posisi titik Centroid (z*).
            </p>

            <div class="mt-6 rounded-xl border border-slate-200 bg-slate-50 p-4">
                <h4 class="text-sm font-semibold text-slate-800">
                    Hasil Agregasi (MAX) &amp; Titik Defuzzifikasi Centroid
                </h4>
                <div class="relative mt-3 h-64 w-full">
                    <canvas id="chartAggregation"></canvas>
                </div>
            </div>

            <div class="mt-5 grid gap-5 lg:grid-cols-2">
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <h4 class="text-sm font-semibold text-slate-800">
                        Hasil Implikasi Mamdani (Clipping)
                    </h4>
                    <div class="relative mt-3 h-56 w-full">
                        <canvas id="chartImplication"></canvas>
                    </div>
                </div>

                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <h4 class="text-sm font-semibold text-slate-800">
                        Fungsi Keanggotaan Output (Prioritas Pembelian)
                    </h4>
                    <div class="relative mt-3 h-56 w-full">
                        <canvas id="chartOutput"></canvas>
                    </div>
                </div>
            </div>

            <div class="mt-5 grid gap-5 lg:grid-cols-3">
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <h4 class="text-sm font-semibold text-slate-800">
                        Keanggotaan Tingkat Kebutuhan
                    </h4>
                    <div class="relative mt-3 h-48 w-full">
                        <canvas id="chartKebutuhan"></canvas>
                    </div>
                </div>

                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <h4 class="text-sm font-semibold text-slate-800">
                        Keanggotaan Urgensi Pembelian
                    </h4>
                    <div class="relative mt-3 h-48 w-full">
                        <canvas id="chartUrgensi"></canvas>
                    </div>
                </div>

                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                    <h4 class="text-sm font-semibold text-slate-800">
                        Keanggotaan Kemampuan Keuangan
                    </h4>
                    <div class="relative mt-3 h-48 w-full">
                        <canvas id="chartKeuangan"></canvas>
                    </div>
                </div>
            </div>
        </section>

        <details class="group rounded-2xl border border-slate-200 bg-white shadow-sm" open>
            <summary class="flex cursor-pointer items-center justify-between p-6 font-bold text-slate-800 md:px-8">
                <span>Detail Perhitungan Fuzzy Mamdani (Fuzzifikasi, Aturan Aktif, Implikasi, Agregasi &amp; Centroid)</span>
                <span class="text-sm font-medium text-emerald-600 group-open:hidden">Tampilkan</span>
                <span class="hidden text-sm font-medium text-slate-400 group-open:inline">Sembunyikan</span>
            </summary>

            <div class="space-y-6 border-t border-slate-200 p-6 md:p-8">

                <div>
                    <h4 class="text-base font-bold text-slate-800">
                        1. Hasil Fuzzifikasi
                    </h4>
                    <div class="mt-3 overflow-x-auto rounded-xl border border-slate-200">
                        <table class="w-full whitespace-nowrap text-left text-sm">
                            <thead class="bg-slate-50 text-slate-600">
                                <tr>
                                    <th class="px-4 py-3">Variabel Input</th>
                                    <th class="px-4 py-3">Nilai Input</th>
                                    <th class="px-4 py-3">Rendah (μ)</th>
                                    <th class="px-4 py-3">Sedang (μ)</th>
                                    <th class="px-4 py-3">Tinggi (μ)</th>
                                </tr>
                            </thead>
                            <tbody id="fuzzificationBody" class="divide-y divide-slate-100"></tbody>
                        </table>
                    </div>
                </div>

                <div>
                    <h4 class="text-base font-bold text-slate-800">
                        2. Aturan Fuzzy Aktif (α-predikat &gt; 0)
                    </h4>
                    <div class="mt-3 overflow-x-auto rounded-xl border border-slate-200">
                        <table class="w-full whitespace-nowrap text-left text-sm">
                            <thead class="bg-slate-50 text-slate-600">
                                <tr>
                                    <th class="px-4 py-3">No. Aturan</th>
                                    <th class="px-4 py-3">Kebutuhan</th>
                                    <th class="px-4 py-3">Urgensi</th>
                                    <th class="px-4 py-3">Keuangan</th>
                                    <th class="px-4 py-3">Konsekuen</th>
                                    <th class="px-4 py-3">α-predikat (MIN)</th>
                                </tr>
                            </thead>
                            <tbody id="activeRulesBody" class="divide-y divide-slate-100"></tbody>
                        </table>
                    </div>
                </div>

                <div class="grid gap-4 md:grid-cols-2">
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <h4 class="text-sm font-bold text-slate-800">
                            3. Ringkasan Implikasi (MIN Clipping)
                        </h4>
                        <dl class="mt-3 space-y-2 text-sm">
                            <div class="flex justify-between">
                                <dt class="text-slate-500">Tunda (max α)</dt>
                                <dd id="impTunda" class="font-semibold text-red-700">0</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-slate-500">Pertimbangkan (max α)</dt>
                                <dd id="impPertimbangkan" class="font-semibold text-amber-700">0</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-slate-500">Beli Sekarang (max α)</dt>
                                <dd id="impBeli" class="font-semibold text-emerald-700">0</dd>
                            </div>
                        </dl>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <h4 class="text-sm font-bold text-slate-800">
                            4. Ringkasan Agregasi (MAX)
                        </h4>
                        <dl class="mt-3 space-y-2 text-sm">
                            <div class="flex justify-between">
                                <dt class="text-slate-500">Operator Agregasi</dt>
                                <dd id="aggOperator" class="font-semibold text-slate-800">MAX</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-slate-500">Domain Output</dt>
                                <dd class="font-semibold text-slate-800">0 – 100</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-slate-500">Derajat Keanggotaan Maksimum</dt>
                                <dd id="aggMax" class="font-semibold text-emerald-700">0</dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <div class="rounded-xl border border-emerald-200 bg-emerald-50/50 p-5">
                    <h4 class="text-base font-bold text-slate-800">
                        5. Hasil Defuzzifikasi (Centroid)
                    </h4>
                    <div class="mt-3 grid gap-3 text-sm sm:grid-cols-2 lg:grid-cols-4">
                        <div class="rounded-lg bg-white p-3 border border-slate-200">
                            <p class="text-xs text-slate-500">Metode &amp; Interval</p>
                            <p id="defuzzMetode" class="mt-1 font-semibold text-slate-800">-</p>
                        </div>
                        <div class="rounded-lg bg-white p-3 border border-slate-200">
                            <p class="text-xs text-slate-500">Pembilang (∫ z·μ(z) dz)</p>
                            <p id="defuzzPembilang" class="mt-1 font-semibold text-slate-800">-</p>
                        </div>
                        <div class="rounded-lg bg-white p-3 border border-slate-200">
                            <p class="text-xs text-slate-500">Penyebut (∫ μ(z) dz)</p>
                            <p id="defuzzPenyebut" class="mt-1 font-semibold text-slate-800">-</p>
                        </div>
                        <div class="rounded-lg bg-white p-3 border border-emerald-200">
                            <p class="text-xs text-slate-500">Skor Akhir (z*)</p>
                            <p id="defuzzSkor" class="mt-1 text-lg font-bold text-emerald-700">-</p>
                        </div>
                    </div>
                    <p id="defuzzInterpretasi" class="mt-3 text-xs leading-relaxed text-slate-600">-</p>
                </div>

            </div>
        </details>

        <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <a href="{{ route('dashboard') }}"
                class="rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
                &larr; Kembali ke Dashboard
            </a>

            <div class="flex flex-wrap gap-3">
                <button type="button" id="analyzeAnotherBtn"
                    class="rounded-xl border border-emerald-600 px-5 py-2.5 text-sm font-semibold text-emerald-700 transition hover:bg-emerald-50">
                    Analisis Barang Baru
                </button>
                <a href="{{ route('riwayat') }}"
                    class="rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-700">
                    Lihat Riwayat Analisis &rarr;
                </a>
            </div>
        </div>

    </div>

    {{-- Informasi tambahan --}}
    <div class="mt-6 rounded-xl border border-emerald-200
        bg-emerald-50 p-5">

        <h3 class="font-semibold text-emerald-800">
            Informasi Penilaian
        </h3>

        <p class="mt-2 text-sm leading-relaxed text-emerald-700">
            Hasil analisis diperoleh menggunakan metode Fuzzy
            Mamdani. Rekomendasi ini membantu Anda mengambil
            keputusan pembelian, tetapi keputusan akhir tetap
            berada di tangan Anda.
        </p>

    </div>

</div>

@endsection

@push('scripts')

<script>

    // Mengambil elemen form dan tombol
    const analysisForm = document.getElementById('analysisForm');
    const submitButton = document.getElementById('submitButton');
    const message = document.getElementById('message');
    const result = document.getElementById('result');

    // Memperbarui input angka ketika slider digeser
    function updateFromSlider(input) {

        document.getElementById(input.id + '-number').value =
            input.value;

    }

    // Memperbarui slider ketika pengguna mengetik angka
    function updateFromNumber(input) {

        const slider = document.getElementById(
            input.id.replace('-number', '')
        );

        if (input.value === '') return;

        const value = Number(input.value);

        if (value >= 0 && value <= 100) {
            slider.value = value;
        }

    }

    // Membatasi nilai input antara 0 sampai 100
    function normalizeNumber(input) {

        const slider = document.getElementById(
            input.id.replace('-number', '')
        );

        let value = Number(input.value);

        if (input.value === '') {
            value = 0;
        }

        value = Math.max(0, Math.min(100, value));

        input.value = value;
        slider.value = value;

    }

    // Mengembalikan semua nilai menjadi 50 ketika reset
    analysisForm.addEventListener('reset', function () {

        setTimeout(function () {

            analysisForm.querySelectorAll('input[type="range"]')
                .forEach(updateFromSlider);

        }, 0);

        result.classList.add('hidden');
        message.classList.add('hidden');

    });

    const analyzeAnotherBtn = document.getElementById('analyzeAnotherBtn');
    if (analyzeAnotherBtn) {
        analyzeAnotherBtn.addEventListener('click', function () {
            analysisForm.reset();
            analysisForm.scrollIntoView({ behavior: 'smooth', block: 'start' });
            document.getElementById('nama_barang')?.focus();
        });
    }

    // Mengirim data penilaian ke backend
    analysisForm.addEventListener('submit', async function (event) {

        event.preventDefault();

        // Menonaktifkan tombol selama proses analisis
        submitButton.disabled = true;
        submitButton.textContent = 'Sedang Menganalisis...';

        message.classList.add('hidden');
        result.classList.add('hidden');

        try {

            // Mengirim data form ke controller
            const response = await fetch(analysisForm.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json'
                },
                body: new FormData(analysisForm)
            });

            // Mengambil hasil dari backend
            const data = await response.json();

            // Memeriksa keberhasilan proses
            if (!response.ok) {
                throw new Error(
                    data.message || 'Analisis gagal dilakukan.'
                );
            }

            const payload = data.data;
            const score = Number(payload.nilai_prioritas);

            document.getElementById('resNamaBarang').textContent = payload.nama_barang;
            document.getElementById('resKebutuhan').textContent = payload.kebutuhan;
            document.getElementById('resUrgensi').textContent = payload.urgensi;
            document.getElementById('resKeuangan').textContent = payload.kemampuan_keuangan;

            const nilaiEl = document.getElementById('nilaiPrioritas');
            const scoreBar = document.getElementById('scoreBar');
            const rekEl = document.getElementById('rekomendasi');

            nilaiEl.textContent = score.toFixed(2);
            scoreBar.style.width = `${Math.max(0, Math.min(100, score))}%`;
            rekEl.textContent = payload.rekomendasi;

            const badgeClass = payload.rekomendasi === 'Beli Sekarang'
                ? 'bg-emerald-100 text-emerald-700'
                : payload.rekomendasi === 'Pertimbangkan'
                    ? 'bg-amber-100 text-amber-700'
                    : 'bg-red-100 text-red-700';

            const barColor = payload.rekomendasi === 'Beli Sekarang'
                ? 'bg-emerald-600'
                : payload.rekomendasi === 'Pertimbangkan'
                    ? 'bg-amber-500'
                    : 'bg-red-600';

            const scoreColor = payload.rekomendasi === 'Beli Sekarang'
                ? 'text-emerald-600'
                : payload.rekomendasi === 'Pertimbangkan'
                    ? 'text-amber-600'
                    : 'text-red-600';

            rekEl.className = `inline-flex items-center rounded-full px-4 py-1.5 text-sm font-bold ${badgeClass}`;
            scoreBar.className = `h-full rounded-full transition-all duration-500 ${barColor}`;
            nilaiEl.className = `text-4xl font-bold ${scoreColor}`;

            const ringkasan = payload.ringkasan_rekomendasi || {};
            document.getElementById('resPenjelasan').textContent = ringkasan.penjelasan || '-';

            const warningBox = document.getElementById('financialWarning');
            if (ringkasan.keuangan_rendah && ringkasan.peringatan_keuangan) {
                document.getElementById('financialWarningText').textContent = ringkasan.peringatan_keuangan;
                warningBox.classList.remove('hidden');
            } else {
                warningBox.classList.add('hidden');
            }

            const fuzzBody = document.getElementById('fuzzificationBody');
            fuzzBody.replaceChildren();
            const fuzzRows = [
                ['Tingkat Kebutuhan', payload.kebutuhan, payload.fuzzifikasi.kebutuhan],
                ['Urgensi Pembelian', payload.urgensi, payload.fuzzifikasi.urgensi],
                ['Kemampuan Keuangan', payload.kemampuan_keuangan, payload.fuzzifikasi.kemampuan_keuangan],
            ];
            fuzzRows.forEach(([label, val, deg]) => {
                const tr = document.createElement('tr');
                [label, val, Number(deg.R).toFixed(4), Number(deg.S).toFixed(4), Number(deg.T).toFixed(4)].forEach((cellVal, idx) => {
                    const td = document.createElement('td');
                    td.className = idx === 0 ? 'px-4 py-3 font-medium text-slate-800' : 'px-4 py-3 text-slate-600';
                    td.textContent = cellVal;
                    tr.appendChild(td);
                });
                fuzzBody.appendChild(tr);
            });

            const labelMap = { R: 'Rendah', S: 'Sedang', T: 'Tinggi' };
            const rulesBody = document.getElementById('activeRulesBody');
            rulesBody.replaceChildren();
            (payload.aturan_aktif || []).forEach((rule) => {
                const tr = document.createElement('tr');
                [
                    `#${rule.rule}`,
                    labelMap[rule.kebutuhan] || rule.kebutuhan,
                    labelMap[rule.urgensi] || rule.urgensi,
                    labelMap[rule.kemampuan_keuangan] || rule.kemampuan_keuangan,
                    rule.output,
                    Number(rule.strength).toFixed(4),
                ].forEach((cellVal, idx) => {
                    const td = document.createElement('td');
                    td.className = idx === 0 || idx === 5
                        ? 'px-4 py-3 font-semibold text-slate-800'
                        : 'px-4 py-3 text-slate-600';
                    td.textContent = cellVal;
                    tr.appendChild(td);
                });
                rulesBody.appendChild(tr);
            });

            const impCat = payload.implikasi?.ringkasan_kategori || {};
            document.getElementById('impTunda').textContent = Number(impCat['Tunda'] ?? 0).toFixed(4);
            document.getElementById('impPertimbangkan').textContent = Number(impCat['Pertimbangkan'] ?? 0).toFixed(4);
            document.getElementById('impBeli').textContent = Number(impCat['Beli Sekarang'] ?? 0).toFixed(4);
            document.getElementById('aggOperator').textContent = payload.agregasi?.operator || 'MAX';
            document.getElementById('aggMax').textContent = Number(payload.agregasi?.nilai_maksimum ?? 0).toFixed(4);

            const defuzz = payload.defuzzifikasi || {};
            document.getElementById('defuzzMetode').textContent =
                `${defuzz.metode || 'Centroid'} - ${defuzz.pendekatan_numerik || 'Integral Analitik Per Segmen'}`;
            document.getElementById('defuzzPembilang').textContent = Number(defuzz.pembilang ?? 0).toFixed(4);
            document.getElementById('defuzzPenyebut').textContent = Number(defuzz.penyebut ?? 0).toFixed(4);
            document.getElementById('defuzzSkor').textContent = score.toFixed(2);

            const outDeg = defuzz.derajat_keanggotaan_output || {};
            document.getElementById('defuzzInterpretasi').textContent =
                `Derajat keanggotaan output pada z* = ${score.toFixed(2)}: Tunda = ${Number(outDeg['Tunda'] ?? 0).toFixed(4)}, Pertimbangkan = ${Number(outDeg['Pertimbangkan'] ?? 0).toFixed(4)}, Beli Sekarang = ${Number(outDeg['Beli Sekarang'] ?? 0).toFixed(4)}. Rekomendasi: ${payload.rekomendasi}. ${ringkasan.catatan || ''}`;

            message.textContent = 'Analisis berhasil dilakukan dan disimpan ke riwayat.';

            message.className =
                'mt-4 rounded-lg bg-emerald-50 p-3 text-sm text-emerald-700';

            result.classList.remove('hidden');

            requestAnimationFrame(() => {
                if (typeof window.renderFuzzyCharts === 'function') {
                    window.renderFuzzyCharts(payload);
                }
            });

            result.scrollIntoView({ behavior: 'smooth', block: 'start' });

        } catch (error) {

            // Menampilkan pesan kesalahan
            message.textContent = error.message;

            message.className =
                'mt-4 rounded-lg bg-red-50 p-3 text-sm text-red-700';

        } finally {

            // Mengaktifkan kembali tombol
            submitButton.disabled = false;
            submitButton.textContent = 'Analisis Sekarang';

        }

    });

</script>

@endpush