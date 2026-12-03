{{-- Navbar berada di bagian atas halaman dan tetap terlihat saat scroll --}}
<header class="sticky top-0 z-30 flex h-20 items-center
    justify-between border-b border-slate-200 bg-white px-4
    md:px-6 lg:px-8">

    <div class="flex items-center gap-4">

        {{-- Tombol hamburger untuk membuka sidebar pada perangkat mobile.
             lg:hidden berarti tombol disembunyikan pada layar desktop. --}}
        <button id="menu-toggle" type="button"
            aria-label="Buka atau tutup menu"
            aria-controls="sidebar"
            aria-expanded="false"
            class="rounded-lg p-2 text-slate-600
            hover:bg-slate-100 lg:hidden">

            {{-- Ikon hamburger menggunakan SVG --}}
            <svg class="h-6 w-6" fill="none"
                stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round"
                    stroke-linejoin="round" stroke-width="2"
                    d="M4 6h16M4 12h16M4 18h16"/>
            </svg>

        </button>

        {{-- Judul navbar menyesuaikan halaman yang sedang dibuka --}}
        <div>
            <h2 class="text-lg font-bold text-slate-800
                md:text-xl">
                @yield('title', 'Dashboard')
            </h2>

            <p class="hidden text-xs text-slate-500 sm:block">
                Sistem Pendukung Keputusan Prioritas Pembelian
            </p>
        </div>

    </div>

    {{-- Identitas sistem pada bagian kanan navbar --}}
    <div class="flex items-center gap-3">

        <div class="hidden text-right sm:block">
            <p class="text-sm font-semibold text-slate-700">
                BuyOrWait
            </p>
            <p class="text-xs text-slate-500">
                Smart Decision System
            </p>
        </div>

        {{-- Ikon identitas BuyOrWait --}}
        <div class="flex h-10 w-10 items-center
            justify-center rounded-full bg-emerald-100
            font-bold text-emerald-700">
            B
        </div>

    </div>

</header>

{{-- Overlay berupa latar gelap ketika sidebar mobile dibuka --}}
<div id="sidebar-overlay"
    class="fixed inset-0 z-30 hidden bg-black/40 lg:hidden">
</div>

<script>
    // Mengambil elemen sidebar, tombol menu, dan overlay berdasarkan ID
    const sidebar = document.getElementById('sidebar');
    const menuToggle = document.getElementById('menu-toggle');
    const overlay = document.getElementById('sidebar-overlay');

    // Fungsi untuk membuka dan menutup sidebar pada perangkat mobile
    function toggleSidebar() {

        // Menambah atau menghapus class yang menyembunyikan sidebar
        const isClosed = sidebar.classList.toggle('-translate-x-full');

        // Menyesuaikan tampilan overlay dengan kondisi sidebar
        overlay.classList.toggle('hidden', isClosed);

        // Memperbarui status aksesibilitas tombol menu
        menuToggle.setAttribute('aria-expanded', String(!isClosed));
    }

    // Membuka atau menutup sidebar ketika tombol menu diklik
    menuToggle.addEventListener('click', toggleSidebar);

    // Menutup sidebar ketika pengguna mengklik area overlay
    overlay.addEventListener('click', toggleSidebar);
</script>