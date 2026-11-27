
<header class="min-h-20 bg-white border-b border-gray-200
               flex items-center justify-between gap-3
               px-4 md:px-6 py-3">

    {{-- Bagian kiri --}}
    <div class="flex items-center gap-3 min-w-0">

        {{-- Hamburger --}}
        <button
            type="button"
            id="adminToggle"
            onclick="toggleAdminSidebar()"
            aria-label="Buka atau tutup menu"
            class="w-10 h-10 shrink-0 rounded-xl
                   flex items-center justify-center
                   border border-gray-200
                   hover:bg-indigo-50 active:bg-indigo-100
                   transition cursor-pointer">

            <i class="ph ph-list text-2xl text-gray-700"></i>

        </button>

        {{-- Judul halaman --}}
        <div class="min-w-0">

            <h2 class="text-base md:text-lg font-semibold text-gray-800 truncate">
                @yield('page-title', 'Dashboard')
            </h2>

            <p class="text-xs text-gray-400 truncate">
                Sistem Manajemen Asset Kelas
            </p>

        </div>

    </div>

    {{-- Bagian kanan --}}
    <div class="flex items-center gap-2 md:gap-5 shrink-0">

        {{-- Notification --}}
        <button
            type="button"
            aria-label="Notifikasi"
            class="relative w-9 h-9 md:w-10 md:h-10 rounded-xl
                   flex items-center justify-center
                   hover:bg-gray-100 transition">

            <i class="ph ph-bell text-xl text-gray-600"></i>

            <span class="absolute top-2 right-2
                         w-2 h-2 bg-red-500 rounded-full">
            </span>

        </button>

        {{-- Profile --}}
        <div class="flex items-center gap-2 md:gap-3
                    md:pl-5 md:border-l border-gray-200">

            <div class="w-9 h-9 md:w-10 md:h-10 rounded-full
                        bg-indigo-100 flex items-center justify-center">

                <i class="ph ph-user text-xl text-indigo-600"></i>

            </div>

            <div class="hidden sm:block max-w-36">

                <p class="text-sm font-semibold text-gray-700 truncate">
                    {{ auth()->user()->nama ?? auth()->user()->name }}
                </p>

                <p class="text-xs text-gray-400">
                    Administrator
                </p>

            </div>

        </div>

    </div>

</header>
