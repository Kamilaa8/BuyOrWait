{{-- Sidebar tetap berada di sebelah kiri layar.
     Pada perangkat mobile, sidebar disembunyikan secara default. --}}
<aside id="sidebar"
    class="fixed inset-y-0 left-0 z-40 flex w-64
    -translate-x-full flex-col bg-emerald-950
    text-white transition-transform duration-300
    lg:translate-x-0">

    {{-- Bagian logo dan identitas website --}}
    <div class="flex items-center gap-3 px-6 py-7">
        <div class="flex h-11 w-11 items-center justify-center
            rounded-xl bg-emerald-500">

            {{-- Ikon tas belanja menggunakan SVG --}}
            <svg class="h-6 w-6" fill="none"
                stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round"
                    stroke-linejoin="round" stroke-width="2"
                    d="M5 8h14l1 13H4L5 8zM9 8V6a3 3 0 016 0v2"/>
            </svg>

        </div>

        <div>
            <h1 class="text-xl font-bold tracking-tight">
                BuyOrWait
            </h1>
            <p class="text-xs text-emerald-300">
                Smart Purchase Decision
            </p>
        </div>
    </div>

    {{-- Bagian navigasi untuk berpindah halaman --}}
    <nav class="flex-1 space-y-2 px-4">

        <p class="mb-4 px-3 text-xs font-semibold
            tracking-widest text-emerald-400">
            MENU UTAMA
        </p>

        {{-- Menu Dashboard.
             request()->is() digunakan untuk mengecek halaman aktif.
             Menu aktif diberi warna hijau agar mudah dikenali. --}}
        <a href="{{ url('/') }}"
            class="flex items-center gap-3 rounded-xl px-4 py-3
            transition-colors
            {{ request()->is('/')
                ? 'bg-emerald-600 text-white'
                : 'text-emerald-100 hover:bg-emerald-800' }}">

            <svg class="h-5 w-5" fill="none"
                stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round"
                    stroke-linejoin="round" stroke-width="1.8"
                    d="M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h7v7h-7z"/>
            </svg>

            <span class="text-sm font-medium">Dashboard</span>
        </a>

        {{-- Menu Analisis Pembelian.
             Mengarahkan pengguna ke halaman form penilaian barang. --}}
        <a href="{{ url('/analisis') }}"
            class="flex items-center gap-3 rounded-xl px-4 py-3
            transition-colors
            {{ request()->is('analisis')
                ? 'bg-emerald-600 text-white'
                : 'text-emerald-100 hover:bg-emerald-800' }}">

            <svg class="h-5 w-5" fill="none"
                stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round"
                    stroke-linejoin="round" stroke-width="1.8"
                    d="M9 5H5v16h14V5h-4M9 3h6v4H9zM8 12h8M8 16h8"/>
            </svg>

            <span class="text-sm font-medium">
                Analisis Pembelian
            </span>
        </a>

        {{-- Menu Riwayat Analisis.
             Menggunakan nama route yang telah dibuat oleh backend. --}}
        <a href="{{ route('analisis.index') }}"
            class="flex items-center gap-3 rounded-xl px-4 py-3
            transition-colors
            {{ request()->is('riwayat-analisis')
                ? 'bg-emerald-600 text-white'
                : 'text-emerald-100 hover:bg-emerald-800' }}">

            <svg class="h-5 w-5" fill="none"
                stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round"
                    stroke-linejoin="round" stroke-width="1.8"
                    d="M3 12a9 9 0 109-9M3 4v8h8M12 7v5l3 2"/>
            </svg>

            <span class="text-sm font-medium">
                Riwayat Analisis
            </span>
        </a>

    </nav>

    {{-- Informasi singkat mengenai metode yang digunakan sistem --}}
    <div class="m-4 rounded-xl border border-emerald-800
        bg-emerald-900 p-4">

        <p class="text-sm font-semibold text-emerald-200">
            Fuzzy Mamdani
        </p>

        <p class="mt-1 text-xs leading-relaxed text-emerald-300">
            Bantu menentukan prioritas pembelian barang
            secara lebih bijak.
        </p>

    </div>

    {{-- Copyright website --}}
    <div class="px-6 pb-5 text-xs text-emerald-400">
        &copy; 2026 BuyOrWait
    </div>

</aside>