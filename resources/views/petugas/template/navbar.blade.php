
<header class="min-h-20 bg-white border-b border-gray-200 flex items-center justify-between px-4 md:px-6 py-3 gap-3">

    {{-- Bagian kiri --}}
    <div class="flex items-center gap-3 min-w-0">

        {{-- Tombol Hamburger Mobile --}}
        <button id="menuToggle"
            type="button"
            class="md:hidden w-10 h-10 shrink-0 rounded-xl flex items-center justify-center hover:bg-gray-100 transition">
            <i class="ph ph-list text-2xl text-gray-700"></i>
        </button>

        {{-- Judul halaman --}}
        <div class="min-w-0">
            <h2 class="text-base sm:text-lg font-semibold text-gray-800 truncate">
                @yield('page-title', 'Dashboard')
            </h2>

            <p class="text-xs text-gray-400 hidden sm:block">
                Panel Operasional Petugas
            </p>
        </div>

    </div>

    {{-- Bagian kanan --}}
    <div class="flex items-center gap-2 sm:gap-5 shrink-0">

        {{-- Notification --}}
        <button type="button"
            class="relative w-9 h-9 sm:w-10 sm:h-10 rounded-xl flex items-center justify-center hover:bg-gray-100 transition">
            <i class="ph ph-bell text-xl text-gray-600"></i>
            <span class="absolute top-2 right-2 w-2 h-2 bg-red-500 rounded-full"></span>
        </button>

        {{-- Profile --}}
        <div class="flex items-center gap-2 sm:gap-3 sm:pl-5 sm:border-l border-gray-200">

            <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-indigo-100 flex items-center justify-center shrink-0">
                <i class="ph ph-user text-xl text-indigo-600"></i>
            </div>

            <div class="hidden sm:block max-w-[150px]">
                <p class="text-sm font-semibold text-gray-700 truncate">
                    {{ auth()->user()->nama ?? auth()->user()->name }}
                </p>

                <p class="text-xs text-gray-400">
                    Petugas
                </p>
            </div>

        </div>

    </div>

</header>
