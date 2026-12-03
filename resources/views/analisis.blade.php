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

    {{-- Tampilan hasil analisis --}}
    <div id="result"
        class="mt-6 hidden rounded-2xl border
        border-slate-200 bg-white p-6 shadow-sm">

        <h2 class="text-xl font-bold text-slate-800">
            Hasil Analisis
        </h2>

        <p class="mt-4 text-sm text-slate-500">
            Nilai Prioritas Pembelian
        </p>

        <p id="nilaiPrioritas"
            class="mt-2 text-4xl font-bold text-emerald-600">
            -
        </p>

        <p class="mt-4 text-sm text-slate-500">
            Rekomendasi
        </p>

        <p id="rekomendasi"
            class="mt-2 text-xl font-bold text-slate-800">
            -
        </p>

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

            // Menampilkan nilai prioritas
            document.getElementById('nilaiPrioritas').textContent =
                Number(data.data.nilai_prioritas).toFixed(2);

            // Menampilkan rekomendasi
            document.getElementById('rekomendasi').textContent =
                data.data.rekomendasi;

            // Menampilkan pesan keberhasilan
            message.textContent = 'Analisis berhasil dilakukan.';

            message.className =
                'mt-4 rounded-lg bg-emerald-50 p-3 text-sm text-emerald-700';

            result.classList.remove('hidden');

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