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
                Berikan nilai antara 0–100 pada setiap penilaian.
            </p>
        </div>

        {{-- Form untuk mengirim data penilaian ke controller --}}
        <form id="analysisForm"
            action="{{ route('analisis.store') }}"
            method="POST">

            {{-- Token keamanan untuk pengiriman form --}}
            @csrf

            {{-- Daftar pertanyaan yang akan ditampilkan --}}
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

                {{-- Menampilkan setiap pertanyaan penilaian --}}
                <div class="mb-7 border-b border-slate-100 pb-6">

                    <div class="flex items-center justify-between gap-4">

                        {{-- Nama variabel penilaian --}}
                        <label for="{{ $item['id'] }}"
                            class="font-semibold text-slate-800">
                            {{ $item['label'] }}
                        </label>

                        {{-- Menampilkan angka sesuai posisi slider --}}
                        <span id="{{ $item['id'] }}-value"
                            class="rounded-lg bg-emerald-50 px-4 py-2
                            font-bold text-emerald-700">
                            50
                        </span>

                    </div>

                    {{-- Penjelasan untuk membantu pengguna memberi nilai --}}
                    <p class="mt-2 text-sm text-slate-500">
                        {{ $item['description'] }}
                    </p>

                    {{-- Slider dengan nilai minimum 0 dan maksimum 100 --}}
                    <input
                        type="range"
                        id="{{ $item['id'] }}"
                        name="{{ $item['id'] }}"
                        min="0"
                        max="100"
                        step="1"
                        value="50"
                        required
                        class="mt-5 h-2 w-full cursor-pointer
                        accent-emerald-600"
                        oninput="updateValue(this)">

                    {{-- Keterangan nilai terendah dan tertinggi --}}
                    <div class="mt-3 flex justify-between
                        text-xs text-slate-500">

                        <span>0 — {{ $item['min'] }}</span>
                        <span>100 — {{ $item['max'] }}</span>

                    </div>

                </div>

            @endforeach

            {{-- Tombol untuk memulai analisis dan mengatur ulang nilai --}}
            <div class="flex flex-col gap-3 sm:flex-row">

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

            {{-- Menampilkan pesan keberhasilan atau kesalahan --}}
            <p id="message" role="status"
                class="mt-4 hidden rounded-lg p-3 text-sm">
            </p>

        </form>

    </div>

    {{-- Tampilan sementara untuk hasil analisis dari backend --}}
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

    {{-- Informasi tambahan mengenai penilaian --}}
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

    // Mengambil elemen form, tombol, pesan, dan hasil analisis
    const analysisForm = document.getElementById('analysisForm');
    const submitButton = document.getElementById('submitButton');
    const message = document.getElementById('message');
    const result = document.getElementById('result');

    // Memperbarui angka ketika slider digeser
    function updateValue(input) {
        document.getElementById(input.id + '-value').textContent =
            input.value;
    }

    // Mengembalikan semua nilai menjadi 50 ketika tombol reset ditekan
    analysisForm.addEventListener('reset', function () {

        setTimeout(function () {
            analysisForm.querySelectorAll('input[type="range"]')
                .forEach(updateValue);
        }, 0);

        result.classList.add('hidden');
        message.classList.add('hidden');

    });

    // Mengirim data penilaian tanpa memuat ulang halaman
    analysisForm.addEventListener('submit', async function (event) {

        // Mencegah halaman dimuat ulang saat form dikirim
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

            // Mengambil hasil yang dikirim oleh backend
            const data = await response.json();

            // Memeriksa apakah proses analisis berhasil
            if (!response.ok) {
                throw new Error(
                    data.message || 'Analisis gagal dilakukan.'
                );
            }

            // Menampilkan nilai prioritas dan rekomendasi
            document.getElementById('nilaiPrioritas').textContent =
                Number(data.data.nilai_prioritas).toFixed(2);

            document.getElementById('rekomendasi').textContent =
                data.data.rekomendasi;

            // Menampilkan pesan keberhasilan
            message.textContent = 'Analisis berhasil dilakukan.';
            message.className =
                'mt-4 rounded-lg bg-emerald-50 p-3 text-sm text-emerald-700';

            result.classList.remove('hidden');

        } catch (error) {

            // Menampilkan pesan jika terjadi kesalahan
            message.textContent = error.message;
            message.className =
                'mt-4 rounded-lg bg-red-50 p-3 text-sm text-red-700';

        } finally {

            // Mengaktifkan kembali tombol setelah proses selesai
            submitButton.disabled = false;
            submitButton.textContent = 'Analisis Sekarang';

        }

    });

</script>

@endpush