
<aside id="adminSidebar">

    <div>

        {{-- Logo --}}
        <div class="h-20 px-6 flex items-center border-b border-gray-200 shrink-0">

            <div class="flex items-center gap-3">

                <div class="w-10 h-10 rounded-xl bg-indigo-600
                            flex items-center justify-center shadow-sm">

                    <i class="ph ph-package text-2xl text-white"></i>

                </div>

                <div>
                    <h1 class="text-lg font-bold text-gray-800 leading-tight">
                        Asset Kelas
                    </h1>

                    <p class="text-xs text-gray-400">
                        Admin Panel
                    </p>
                </div>

            </div>

        </div>

        {{-- Navigation --}}
        <nav class="p-4 space-y-6 overflow-y-auto">

            {{-- Menu Utama --}}
            <div>

                <p class="px-3 mb-2 text-xs font-semibold
                          text-gray-400 uppercase tracking-wider">
                    Menu Utama
                </p>

                {{-- Dashboard --}}
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition duration-200 {{ request()->routeIs('admin.dashboard*') ? 'bg-indigo-50 text-indigo-600 font-semibold' : 'text-gray-600 hover:bg-indigo-50 hover:text-indigo-600' }}">

                    <i class="ph ph-squares-four text-xl"></i>
                    <span>Dashboard</span>

                </a>

                {{-- User --}}
                <a href="{{ route('admin.users.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition duration-200 {{ request()->routeIs('admin.users*') ? 'bg-indigo-50 text-indigo-600 font-semibold' : 'text-gray-600 hover:bg-indigo-50 hover:text-indigo-600' }}">

                    <i class="ph ph-users text-xl"></i>
                    <span>User</span>

                </a>

                {{-- Barang --}}
                <a href="{{ route('admin.barang.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition duration-200 {{ request()->routeIs('admin.barang*') ? 'bg-indigo-50 text-indigo-600 font-semibold' : 'text-gray-600 hover:bg-indigo-50 hover:text-indigo-600' }}">

                    <i class="ph ph-package text-xl"></i>
                    <span>Barang</span>

                </a>

                {{-- Kategori --}}
                <a href="{{ route('admin.kategori.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition duration-200 {{ request()->routeIs('admin.kategori*') ? 'bg-indigo-50 text-indigo-600 font-semibold' : 'text-gray-600 hover:bg-indigo-50 hover:text-indigo-600' }}">

                    <i class="ph ph-folders text-xl"></i>
                    <span>Kategori</span>

                </a>

                {{-- Ruangan --}}
                <a href="{{ route('admin.ruangan.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition duration-200 {{ request()->routeIs('admin.ruangan*') ? 'bg-indigo-50 text-indigo-600 font-semibold' : 'text-gray-600 hover:bg-indigo-50 hover:text-indigo-600' }}">

                    <i class="ph ph-buildings text-xl"></i>
                    <span>Ruangan</span>

                </a>

                {{-- Masa Ekonomis --}}
                <a href="{{ route('admin.masa_ekonomis.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition duration-200 {{ request()->routeIs('admin.masa_ekonomis*') ? 'bg-indigo-50 text-indigo-600 font-semibold' : 'text-gray-600 hover:bg-indigo-50 hover:text-indigo-600' }}">

                    <i class="ph ph-calendar text-xl"></i>
                    <span>Masa Ekonomis</span>

                </a>

            </div>

            {{-- Transaksi --}}
            <div class="pt-2 border-t border-gray-100">

                <p class="px-3 mb-2 text-xs font-semibold
                          text-gray-400 uppercase tracking-wider">
                    Transaksi
                </p>

                {{-- Pengajuan Barang --}}
                <a href="{{ route('admin.pengajuan_barang.index') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition duration-200 {{ request()->routeIs('admin.pengajuan_barang*') ? 'bg-indigo-50 text-indigo-600 font-semibold' : 'text-gray-600 hover:bg-indigo-50 hover:text-indigo-600' }}">

                    <i class="ph ph-clipboard-text text-xl"></i>
                    <span>Pengajuan Barang</span>

                </a>

            </div>

        </nav>

    </div>

    {{-- Logout --}}
    <div class="p-4 border-t border-gray-100 bg-white shrink-0">

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit"
                    class="w-full flex items-center gap-3
                           px-3 py-2.5 rounded-xl text-sm font-medium
                           text-gray-600 hover:bg-red-50
                           hover:text-red-600 transition">

                <i class="ph ph-sign-out text-xl"></i>
                <span>Logout</span>

            </button>

        </form>

    </div>

</aside>
