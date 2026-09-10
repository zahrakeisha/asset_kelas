<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Petugas Panel') - Asset Kelas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/@phosphor-icons/web"></script>
</head>
<body class="bg-gray-50 text-gray-800">

    <div class="flex min-h-screen">
        {{-- Sidebar --}}
        <aside class="fixed top-0 left-0 z-40 w-64 h-screen bg-white border-r border-gray-200 flex flex-col justify-between">
            <div>
                <div class="h-20 px-6 flex items-center border-b border-gray-200">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-indigo-600 flex items-center justify-center shadow-sm">
                            <i class="ph ph-package text-2xl text-white"></i>
                        </div>
                        <div>
                            <h1 class="text-lg font-bold text-gray-800 leading-tight">Asset Kelas</h1>
                            <p class="text-xs text-gray-400">Petugas Panel</p>
                        </div>
                    </div>
                </div>

                <nav class="p-4 space-y-2">
                    <p class="px-3 mb-2 text-xs font-semibold text-gray-400 uppercase tracking-wider">Menu</p>
                    
                    <a href="{{ route('petugas.pengajuan_barang.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition duration-200 {{ request()->routeIs('petugas.pengajuan_barang*') ? 'bg-indigo-50 text-indigo-600 font-semibold' : 'text-gray-600 hover:bg-indigo-50 hover:text-indigo-600' }}">
                        <i class="ph ph-clipboard-text text-xl"></i>
                        <span>Pengajuan Barang</span>
                    </a>
                </nav>
            </div>

            <div class="p-4 border-t border-gray-100 bg-white">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-gray-600 hover:bg-red-50 hover:text-red-600 transition">
                        <i class="ph ph-sign-out text-xl"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Content Container --}}
        <div class="flex-1 ml-64 flex flex-col min-h-screen">
            <header class="h-20 bg-white border-b border-gray-200 flex items-center justify-between px-6">
                <div>
                    <h2 class="text-lg font-semibold text-gray-800">@yield('page-title', 'Dashboard')</h2>
                    <p class="text-xs text-gray-400">Panel Petugas Sistem Asset</p>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold text-sm">
                        {{ substr(auth()->user()->nama ?? auth()->user()->name, 0, 1) }}
                    </div>
                    <span class="text-sm font-semibold text-gray-700">{{ auth()->user()->nama ?? auth()->user()->name }}</span>
                </div>
            </header>

            <main class="flex-1 p-6">
                @yield('content')
            </main>
        </div>
    </div>

</body>
</html>