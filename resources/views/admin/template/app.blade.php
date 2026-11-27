
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') - Asset Kelas</title>

    {{-- Tailwind CSS --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Phosphor Icons --}}
    <script src="https://unpkg.com/@phosphor-icons/web"></script>

    <style>
        * {
            box-sizing: border-box;
        }

        html, body {
            width: 100%;
            min-height: 100%;
            margin: 0;
            overflow-x: hidden;
        }

        /* Layout utama */
        .admin-layout {
            min-height: 100vh;
            width: 100%;
        }

        /* Sidebar */
        #adminSidebar {
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1001;
            width: 256px;
            height: 100vh;
            height: 100dvh;
            background: white;
            border-right: 1px solid #e5e7eb;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow-y: auto;
            transform: translateX(0);
            transition: transform 0.3s ease;
        }

        /* Konten kanan */
        .admin-main {
            min-height: 100vh;
            margin-left: 256px;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        /* Konten halaman */
        .admin-content {
            flex: 1;
            min-width: 0;
            padding: 24px;
        }

        /* Overlay */
        #adminOverlay {
            display: none;
        }

        /* Tombol hamburger */
        #adminToggle {
            display: none;
        }

        /* Tampilan HP dan tablet */
        @media screen and (max-width: 768px) {

            #adminSidebar {
                transform: translateX(-100%);
            }

            #adminSidebar.is-open {
                transform: translateX(0);
            }

            .admin-main {
                margin-left: 0;
                width: 100%;
            }

            .admin-content {
                padding: 16px;
            }

            #adminToggle {
                display: flex;
            }

            #adminOverlay {
                display: block;
                position: fixed;
                inset: 0;
                z-index: 1000;
                background: rgba(0, 0, 0, 0.4);
                opacity: 0;
                visibility: hidden;
                pointer-events: none;
                transition: opacity 0.3s ease,
                            visibility 0.3s ease;
            }

            #adminOverlay.is-visible {
                opacity: 1;
                visibility: visible;
                pointer-events: auto;
            }
        }

        /* Desktop */
        @media screen and (min-width: 769px) {
            #adminSidebar {
                transform: translateX(0);
            }

            #adminOverlay {
                display: none !important;
            }
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800">

    <div class="admin-layout">

        {{-- Sidebar --}}
        @include('admin.template.sidebar')

        {{-- Overlay --}}
        <div id="adminOverlay" onclick="closeAdminSidebar()"></div>

        {{-- Bagian kanan --}}
        <div class="admin-main">

            {{-- Navbar --}}
            @include('admin.template.navbar')

            {{-- Content --}}
            <main class="admin-content">
                @yield('content')
            </main>

            {{-- Footer --}}
            @include('admin.template.footer')

        </div>

    </div>

    {{-- JavaScript Sidebar --}}
    <script>
        function toggleAdminSidebar() {
            const sidebar = document.getElementById('adminSidebar');
            const overlay = document.getElementById('adminOverlay');

            if (!sidebar || !overlay) return;

            sidebar.classList.toggle('is-open');
            overlay.classList.toggle('is-visible');
        }

        function closeAdminSidebar() {
            const sidebar = document.getElementById('adminSidebar');
            const overlay = document.getElementById('adminOverlay');

            if (!sidebar || !overlay) return;

            sidebar.classList.remove('is-open');
            overlay.classList.remove('is-visible');
        }

        // Tutup sidebar setelah memilih menu
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('adminSidebar');

            if (sidebar) {
                sidebar.querySelectorAll('a').forEach(function (link) {
                    link.addEventListener('click', closeAdminSidebar);
                });
            }
        });

        // Tutup menggunakan Escape
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeAdminSidebar();
            }
        });

        // Reset saat kembali ke desktop
        window.addEventListener('resize', function () {
            if (window.innerWidth > 768) {
                closeAdminSidebar();
            }
        });
    </script>

</body>
</html>
