<!DOCTYPE html>
<html lang="id">
<head>
    {{-- Pengaturan karakter dan tampilan responsif --}}
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Judul mengikuti halaman yang sedang dibuka --}}
    <title>@yield('title', 'Dashboard') | BuyOrWait</title>

    {{-- Memanggil Tailwind CSS dan JavaScript melalui Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-50 text-slate-800 antialiased">

    <div class="min-h-screen">

        {{-- Memanggil komponen sidebar sebagai navigasi utama --}}
        @include('components.sidebar')

        {{-- Kontainer utama, memberikan ruang untuk sidebar pada desktop --}}
        <div class="min-h-screen lg:ml-64">

            {{-- Memanggil komponen navbar --}}
            @include('components.navbar')

            {{-- Menampilkan konten sesuai halaman yang dibuka --}}
            <main class="p-4 md:p-6 lg:p-8">
                @yield('content')
            </main>

        </div>

    </div>

    {{-- Tempat menambahkan JavaScript khusus dari halaman lain --}}
    @stack('scripts')

</body>
</html>