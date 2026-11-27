
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') - Asset Kelas (Petugas)</title>

    {{-- Tailwind CSS --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Phosphor Icons --}}
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
</head>

<body class="bg-gray-50 text-gray-800">

    <div class="flex min-h-screen">

        {{-- Overlay Sidebar Mobile --}}
        <div id="sidebarOverlay"
            class="fixed inset-0 bg-black/50 z-40 hidden md:hidden">
        </div>

        {{-- Sidebar --}}
        @include('petugas.template.sidebar')

        {{-- Bagian kanan --}}
        <div class="flex-1 min-w-0 md:ml-64 flex flex-col min-h-screen">

            {{-- Navbar --}}
            @include('petugas.template.navbar')

            {{-- Content --}}
            <main class="flex-1 p-4 sm:p-5 md:p-6">
                @yield('content')
            </main>

            {{-- Footer --}}
            @include('petugas.template.footer')

        </div>

    </div>

    {{-- Script Sidebar Mobile --}}
    <script>
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        const menuToggle = document.getElementById('menuToggle');

        function openSidebar() {
            sidebar.classList.remove('-translate-x-full');
            sidebarOverlay.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');
        }

        function closeSidebar() {
            sidebar.classList.add('-translate-x-full');
            sidebarOverlay.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }

        menuToggle.addEventListener('click', function () {
            if (sidebar.classList.contains('-translate-x-full')) {
                openSidebar();
            } else {
                closeSidebar();
            }
        });

        sidebarOverlay.addEventListener('click', closeSidebar);

        // Tutup sidebar setelah memilih menu di HP
        sidebar.querySelectorAll('nav a').forEach(function (link) {
            link.addEventListener('click', function () {
                if (window.innerWidth < 768) {
                    closeSidebar();
                }
            });
        });

        // Atur ulang sidebar ketika ukuran layar berubah
        window.addEventListener('resize', function () {
            if (window.innerWidth >= 768) {
                sidebar.classList.remove('-translate-x-full');
                sidebarOverlay.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
            }
        });
    </script>

</body>
</html>
