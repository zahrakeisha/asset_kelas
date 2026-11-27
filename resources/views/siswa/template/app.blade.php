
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

        html,
        body {
            width: 100%;
            min-height: 100%;
            margin: 0;
            overflow-x: hidden;
        }

        .app-layout {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }

        /* Konten utama */
        .app-main {
            flex: 1;
            min-width: 0;
            width: calc(100% - 256px);
            margin-left: 256px;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Sidebar */
        #mobileSidebar {
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1001;
            width: 256px;
            height: 100vh;
            height: 100dvh;
            background: white;
            border-right: 1px solid #e5e7eb;
            overflow-y: auto;
            transform: translateX(0);
            transition: transform 0.3s ease;
        }

        /* Overlay */
        #sidebarOverlay {
            display: none;
        }

        /* Tombol hamburger */
        #sidebarToggle {
            display: none;
        }

        /* Konten halaman */
        .app-content {
            flex: 1;
            min-width: 0;
            padding: 24px;
        }

        /* Tampilan HP dan tablet */
        @media screen and (max-width: 768px) {
            .app-main {
                margin-left: 0;
                width: 100%;
            }

            #mobileSidebar {
                transform: translateX(-100%);
            }

            #mobileSidebar.is-open {
                transform: translateX(0);
            }

            #sidebarOverlay {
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

            #sidebarOverlay.is-visible {
                opacity: 1;
                visibility: visible;
                pointer-events: auto;
            }

            #sidebarToggle {
                display: flex;
                position: relative;
                z-index: 1002;
            }

            .app-content {
                padding: 16px;
            }
        }

        /* Tampilan desktop */
        @media screen and (min-width: 769px) {
            #mobileSidebar {
                transform: translateX(0);
            }

            #sidebarOverlay {
                display: none !important;
            }

            .app-main {
                margin-left: 256px;
            }

            #sidebarToggle {
                display: none;
            }
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800">

    <div class="app-layout">

        {{-- Sidebar --}}
        @include('siswa.template.sidebar')

        {{-- Overlay --}}
        <div id="sidebarOverlay"></div>

        {{-- Bagian kanan --}}
        <div class="app-main">

            {{-- Navbar --}}
            @include('siswa.template.navbar')

            {{-- Content --}}
            <main class="app-content">
                @yield('content')
            </main>

            {{-- Footer --}}
            @include('siswa.template.footer')

        </div>

    </div>

    {{-- Fungsi Sidebar --}}
   
<script>
    window.toggleSidebar = function () {
        const sidebar = document.getElementById('mobileSidebar');
        const overlay = document.getElementById('sidebarOverlay');

        if (!sidebar || !overlay) return;

        sidebar.classList.toggle('is-open');
        overlay.classList.toggle('is-visible');
    };

    window.closeSidebar = function () {
        const sidebar = document.getElementById('mobileSidebar');
        const overlay = document.getElementById('sidebarOverlay');

        if (!sidebar || !overlay) return;

        sidebar.classList.remove('is-open');
        overlay.classList.remove('is-visible');
    };

    document.addEventListener('DOMContentLoaded', function () {
        const overlay = document.getElementById('sidebarOverlay');
        const sidebar = document.getElementById('mobileSidebar');

        if (overlay) {
            overlay.onclick = window.closeSidebar;
        }

        if (sidebar) {
            sidebar.querySelectorAll('a').forEach(function (link) {
                link.addEventListener('click', window.closeSidebar);
            });
        }
    });
</script>


</body>
</html>
