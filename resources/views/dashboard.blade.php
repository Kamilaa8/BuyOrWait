{{-- Menggunakan template utama dari layouts/app.blade.php --}}
@extends('layouts.app')

{{-- Menentukan judul halaman --}}
@section('title', 'Dashboard')

{{-- Awal konten dashboard --}}
@section('content')

    {{-- Banner utama berisi pengenalan website dan tombol mulai analisis --}}
    <div class="relative overflow-hidden rounded-2xl
        bg-gradient-to-r from-emerald-900 to-emerald-600
        p-6 text-white md:p-9">

        <div class="relative z-10 max-w-xl">

            <span class="inline-block rounded-full
                bg-white/15 px-3 py-1 text-xs font-medium">
                Smart Purchase Decision
            </span>

            <h1 class="mt-4 text-3xl font-bold md:text-4xl">
                Belanja Lebih Bijak,
                <br>
                Putuskan dengan Tepat.
            </h1>

            {{-- Deskripsi singkat mengenai tujuan sistem BuyOrWait --}}
            <p class="mt-4 text-sm leading-relaxed
                text-emerald-100 md:text-base">
                Analisis kebutuhan, urgensi, dan kemampuan
                keuangan Anda sebelum memutuskan untuk
                membeli suatu barang.
            </p>

            {{-- Tombol yang mengarahkan pengguna ke form penilaian --}}
            <a href="{{ url('/analisis') }}"
                class="mt-6 inline-flex items-center gap-2
                rounded-xl bg-white px-5 py-3 text-sm
                font-semibold text-emerald-800
                transition hover:bg-emerald-50">
                Mulai Analisis
                <span>&rarr;</span>
            </a>

        </div>

        {{-- Dekorasi lingkaran untuk memperindah banner --}}
        <div class="absolute -right-16 -top-16
            h-64 w-64 rounded-full bg-white/10">
        </div>

        <div class="absolute -bottom-24 right-24
            h-56 w-56 rounded-full bg-white/5">
        </div>

    </div>

    {{-- Bagian panduan penggunaan sistem --}}
    <section class="mt-8">

        <h2 class="text-xl font-bold text-slate-800">
            Bagaimana BuyOrWait Bekerja?
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            Tiga langkah mudah untuk menentukan keputusan pembelian.
        </p>

        {{-- Grid responsif: satu kolom pada mobile dan tiga kolom pada desktop --}}
        <div class="mt-5 grid gap-5 md:grid-cols-3">

            {{-- Data langkah penggunaan disimpan dalam array.
                 Foreach digunakan agar struktur card tidak ditulis berulang. --}}
            @foreach ([
                [
                    'number' => '01',
                    'title' => 'Masukkan Penilaian',
                    'description' => 'Tentukan nilai kebutuhan, urgensi, dan kemampuan keuangan dengan rentang 0–100.'
                ],
                [
                    'number' => '02',
                    'title' => 'Proses Analisis',
                    'description' => 'Sistem mengolah nilai masukan menggunakan metode Fuzzy Mamdani.'
                ],
                [
                    'number' => '03',
                    'title' => 'Lihat Rekomendasi',
                    'description' => 'Dapatkan skor prioritas dan rekomendasi keputusan pembelian barang.'
                ]
            ] as $step)

                {{-- Card untuk setiap langkah penggunaan --}}
                <div class="rounded-2xl border border-slate-200
                    bg-white p-6 shadow-sm">

                    {{-- Menampilkan nomor langkah --}}
                    <div class="flex h-11 w-11 items-center
                        justify-center rounded-xl bg-emerald-100
                        font-bold text-emerald-700">
                        {{ $step['number'] }}
                    </div>

                    {{-- Menampilkan judul langkah --}}
                    <h3 class="mt-4 font-bold text-slate-800">
                        {{ $step['title'] }}
                    </h3>

                    {{-- Menampilkan deskripsi langkah --}}
                    <p class="mt-2 text-sm leading-relaxed
                        text-slate-500">
                        {{ $step['description'] }}
                    </p>

                </div>

            @endforeach

        </div>

    </section>

    {{-- Bagian informasi kategori hasil rekomendasi.
         Rentang skor mengikuti batas keputusan pada laporan Fuzzy Mamdani. --}}
    <section class="mt-8">

        <h2 class="text-xl font-bold text-slate-800">
            Kategori Rekomendasi
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            Kenali hasil keputusan berdasarkan skor prioritas pembelian.
        </p>

        <div class="mt-5 grid gap-5 md:grid-cols-3">

            {{-- Kategori Tunda: skor 0 sampai kurang dari 40.
                 Warna merah menandakan prioritas pembelian rendah. --}}
            <div class="rounded-2xl border border-red-200
                bg-red-50 p-5">

                <span class="rounded-full bg-red-100
                    px-3 py-1 text-xs font-semibold text-red-700">
                    Tunda
                </span>

                <h3 class="mt-4 text-2xl font-bold text-red-700">
                    0 – &lt;40
                </h3>

                <p class="mt-2 text-sm text-red-700">
                    Pembelian belum menjadi prioritas dan
                    sebaiknya ditunda.
                </p>

            </div>

            {{-- Kategori Pertimbangkan: skor 40 sampai kurang dari 65.
                 Warna kuning menandakan perlunya pertimbangan kembali. --}}
            <div class="rounded-2xl border border-amber-200
                bg-amber-50 p-5">

                <span class="rounded-full bg-amber-100
                    px-3 py-1 text-xs font-semibold text-amber-700">
                    Pertimbangkan
                </span>

                <h3 class="mt-4 text-2xl font-bold text-amber-700">
                    40 – &lt;65
                </h3>

                <p class="mt-2 text-sm text-amber-700">
                    Pertimbangkan kembali kebutuhan dan
                    kondisi keuangan sebelum membeli.
                </p>

            </div>

            {{-- Kategori Beli Sekarang: skor 65 sampai 100.
                 Warna hijau menandakan prioritas pembelian tinggi. --}}
            <div class="rounded-2xl border border-emerald-200
                bg-emerald-50 p-5">

                <span class="rounded-full bg-emerald-100
                    px-3 py-1 text-xs font-semibold text-emerald-700">
                    Beli Sekarang
                </span>

                <h3 class="mt-4 text-2xl font-bold text-emerald-700">
                    65 – 100
                </h3>

                <p class="mt-2 text-sm text-emerald-700">
                    Barang memiliki prioritas tinggi
                    untuk segera dibeli.
                </p>

            </div>

        </div>

    </section>

{{-- Akhir konten dashboard --}}
@endsection