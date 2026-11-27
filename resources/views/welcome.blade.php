
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Asset Kelas - Sistem Manajemen Aset</title>

    {{-- Tailwind CSS --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Phosphor Icons --}}
    <script src="https://unpkg.com/@phosphor-icons/web"></script>

    <style>
        html {
            scroll-behavior: smooth;
        }

        body {
            overflow-x: hidden;
        }

        .hero-gradient {
            background: linear-gradient(135deg, #eef2ff 0%, #ffffff 55%, #f5f3ff 100%);
        }

        .feature-card {
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>

<body class="bg-white text-gray-800">

    {{-- NAVBAR --}}
    <nav class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-gray-100">

        <div class="max-w-7xl mx-auto px-5 lg:px-8">

            <div class="h-20 flex items-center justify-between">

                {{-- Logo --}}
                <a href="/" class="flex items-center gap-3">

                    <div class="w-11 h-11 rounded-xl bg-indigo-600
                                flex items-center justify-center shadow-sm">

                        <i class="ph ph-package text-2xl text-white"></i>

                    </div>

                    <div>
                        <h1 class="text-lg font-bold text-gray-800">
                            Asset Kelas
                        </h1>

                        <p class="text-xs text-gray-400">
                            Sistem Manajemen Aset
                        </p>
                    </div>

                </a>

                {{-- Menu Desktop --}}
                <div class="hidden md:flex items-center gap-8">

                    <a href="#beranda"
                       class="text-sm font-medium text-gray-600 hover:text-indigo-600 transition">
                        Beranda
                    </a>

                    <a href="#fitur"
                       class="text-sm font-medium text-gray-600 hover:text-indigo-600 transition">
                        Fitur
                    </a>

                    <a href="#tentang"
                       class="text-sm font-medium text-gray-600 hover:text-indigo-600 transition">
                        Tentang
                    </a>

                </div>

                {{-- Tombol Login --}}
                <div class="flex items-center gap-2">

                    <a href="{{ route('login') }}"
                       class="px-4 py-2 rounded-xl text-sm font-semibold
                              text-indigo-600 hover:bg-indigo-50 transition">

                        Login

                    </a>

                    <a href="{{ route('register') }}"
                       class="hidden sm:inline-flex items-center gap-2
                              px-5 py-2.5 rounded-xl bg-indigo-600
                              text-white text-sm font-semibold
                              hover:bg-indigo-700 transition shadow-sm">

                        Daftar
                        <i class="ph ph-arrow-right"></i>

                    </a>

                </div>

            </div>

        </div>

    </nav>


    {{-- HERO SECTION --}}
    <section id="beranda" class="hero-gradient">

        <div class="max-w-7xl mx-auto px-5 lg:px-8
                    py-16 md:py-24">

            <div class="grid grid-cols-1 lg:grid-cols-2
                        items-center gap-12">

                {{-- Hero Text --}}
                <div class="text-center lg:text-left">

                    <span class="inline-flex items-center gap-2
                                 px-4 py-2 rounded-full
                                 bg-indigo-100 text-indigo-700
                                 text-xs sm:text-sm font-semibold mb-6">

                        <i class="ph ph-sparkle text-base"></i>
                        Sistem Manajemen Aset Sekolah

                    </span>

                    <h1 class="text-3xl sm:text-4xl lg:text-5xl
                               font-bold text-gray-900
                               leading-tight">

                        Kelola Aset Kelas
                        <span class="text-indigo-600">
                            Lebih Mudah dan Terorganisir
                        </span>

                    </h1>

                    <p class="mt-6 text-sm sm:text-base
                              leading-relaxed text-gray-500
                              max-w-xl mx-auto lg:mx-0">

                        Asset Kelas merupakan sistem informasi berbasis
                        website yang membantu pengelolaan data aset,
                        pendataan barang, ruangan, serta pengajuan
                        kebutuhan barang secara lebih praktis.

                    </p>

                    {{-- CTA --}}
                    <div class="mt-8 flex flex-col sm:flex-row
                                justify-center lg:justify-start gap-3">

                        <a href="{{ route('login') }}"
                           class="inline-flex items-center justify-center
                                  gap-2 px-7 py-3.5 rounded-xl
                                  bg-indigo-600 text-white
                                  font-semibold text-sm
                                  hover:bg-indigo-700 transition
                                  shadow-lg shadow-indigo-200">

                            Mulai Sekarang
                            <i class="ph ph-arrow-right text-lg"></i>

                        </a>

                        <a href="#fitur"
                           class="inline-flex items-center justify-center
                                  gap-2 px-7 py-3.5 rounded-xl
                                  border border-gray-200 bg-white
                                  text-gray-700 font-semibold text-sm
                                  hover:bg-gray-50 transition">

                            Pelajari Fitur
                            <i class="ph ph-arrow-down text-lg"></i>

                        </a>

                    </div>

                    {{-- Info --}}
                    <div class="mt-8 flex flex-wrap
                                justify-center lg:justify-start
                                gap-5 text-xs text-gray-500">

                        <span class="flex items-center gap-2">
                            <i class="ph ph-check-circle text-green-500 text-lg"></i>
                            Mudah Digunakan
                        </span>

                        <span class="flex items-center gap-2">
                            <i class="ph ph-check-circle text-green-500 text-lg"></i>
                            Berbasis Website
                        </span>

                    </div>

                </div>


                {{-- Hero Illustration --}}
                <div class="relative">

                    <div class="absolute inset-0 bg-indigo-200
                                rounded-full blur-3xl opacity-30">
                    </div>

                    <div class="relative bg-white border border-gray-100
                                rounded-3xl shadow-xl p-5 sm:p-8">

                        {{-- Header Preview --}}
                        <div class="flex items-center justify-between
                                    border-b border-gray-100 pb-5">

                            <div>
                                <h3 class="font-bold text-gray-800">
                                    Dashboard Asset Kelas
                                </h3>

                                <p class="text-xs text-gray-400 mt-1">
                                    Ringkasan data aset
                                </p>
                            </div>

                            <div class="w-10 h-10 rounded-xl
                                        bg-indigo-100 flex items-center
                                        justify-center">

                                <i class="ph ph-chart-pie-slice
                                          text-xl text-indigo-600"></i>

                            </div>

                        </div>

                        {{-- Preview Cards --}}
                        <div class="grid grid-cols-2 gap-3 mt-5">

                            <div class="bg-blue-50 rounded-2xl p-4">
                                <div class="w-9 h-9 rounded-lg
                                            bg-blue-100 flex items-center
                                            justify-center">

                                    <i class="ph ph-users text-xl text-blue-600"></i>

                                </div>

                                <p class="text-xs text-gray-500 mt-3">
                                    Data User
                                </p>

                                <h3 class="text-2xl font-bold text-gray-800 mt-1">
                                    <i class="ph ph-users-three text-blue-500"></i>
                                </h3>
                            </div>

                            <div class="bg-green-50 rounded-2xl p-4">
                                <div class="w-9 h-9 rounded-lg
                                            bg-green-100 flex items-center
                                            justify-center">

                                    <i class="ph ph-package text-xl text-green-600"></i>

                                </div>

                                <p class="text-xs text-gray-500 mt-3">
                                    Data Barang
                                </p>

                                <h3 class="text-2xl font-bold text-gray-800 mt-1">
                                    <i class="ph ph-check-circle text-green-500"></i>
                                </h3>
                            </div>

                            <div class="bg-purple-50 rounded-2xl p-4">
                                <div class="w-9 h-9 rounded-lg
                                            bg-purple-100 flex items-center
                                            justify-center">

                                    <i class="ph ph-buildings text-xl text-purple-600"></i>

                                </div>

                                <p class="text-xs text-gray-500 mt-3">
                                    Data Ruangan
                                </p>

                                <h3 class="text-2xl font-bold text-gray-800 mt-1">
                                    <i class="ph ph-house text-purple-500"></i>
                                </h3>
                            </div>

                            <div class="bg-orange-50 rounded-2xl p-4">
                                <div class="w-9 h-9 rounded-lg
                                            bg-orange-100 flex items-center
                                            justify-center">

                                    <i class="ph ph-clipboard-text text-xl text-orange-600"></i>

                                </div>

                                <p class="text-xs text-gray-500 mt-3">
                                    Pengajuan Barang
                                </p>

                                <h3 class="text-2xl font-bold text-gray-800 mt-1">
                                    <i class="ph ph-clock text-orange-500"></i>
                                </h3>
                            </div>

                        </div>

                        {{-- Preview Bottom --}}
                        <div class="mt-5 p-4 rounded-2xl
                                    bg-indigo-600 text-white
                                    flex items-center justify-between">

                            <div>
                                <p class="text-sm font-semibold">
                                    Pengelolaan Lebih Praktis
                                </p>

                                <p class="text-xs text-indigo-100 mt-1">
                                    Semua data dalam satu sistem
                                </p>
                            </div>

                            <i class="ph ph-arrow-up-right text-2xl"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>


    {{-- FITUR SECTION --}}
    <section id="fitur" class="py-16 md:py-20">

        <div class="max-w-7xl mx-auto px-5 lg:px-8">

            {{-- Section Heading --}}
            <div class="text-center max-w-2xl mx-auto mb-12">

                <span class="text-indigo-600 text-sm font-semibold">
                    FITUR UTAMA
                </span>

                <h2 class="text-2xl sm:text-3xl
                           font-bold text-gray-900 mt-3">

                    Kelola Aset dalam Satu Sistem

                </h2>

                <p class="text-sm sm:text-base text-gray-500 mt-4">

                    Berbagai fitur untuk membantu proses pengelolaan
                    aset kelas menjadi lebih terstruktur.

                </p>

            </div>


            {{-- Feature Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2
                        lg:grid-cols-3 gap-5">

                {{-- Fitur 1 --}}
                <div class="feature-card p-6 rounded-2xl
                            border border-gray-200 bg-white">

                    <div class="w-12 h-12 rounded-xl bg-blue-50
                                flex items-center justify-center">

                        <i class="ph ph-package text-2xl text-blue-600"></i>

                    </div>

                    <h3 class="font-bold text-gray-800 mt-5">
                        Manajemen Barang
                    </h3>

                    <p class="text-sm text-gray-500 leading-relaxed mt-2">
                        Mengelola informasi dan pendataan barang
                        yang dimiliki oleh kelas.
                    </p>

                </div>


                {{-- Fitur 2 --}}
                <div class="feature-card p-6 rounded-2xl
                            border border-gray-200 bg-white">

                    <div class="w-12 h-12 rounded-xl bg-purple-50
                                flex items-center justify-center">

                        <i class="ph ph-folders text-2xl text-purple-600"></i>

                    </div>

                    <h3 class="font-bold text-gray-800 mt-5">
                        Kategori Barang
                    </h3>

                    <p class="text-sm text-gray-500 leading-relaxed mt-2">
                        Mengelompokkan barang berdasarkan kategori
                        agar pendataan lebih terorganisir.
                    </p>

                </div>


                {{-- Fitur 3 --}}
                <div class="feature-card p-6 rounded-2xl
                            border border-gray-200 bg-white">

                    <div class="w-12 h-12 rounded-xl bg-green-50
                                flex items-center justify-center">

                        <i class="ph ph-buildings text-2xl text-green-600"></i>

                    </div>

                    <h3 class="font-bold text-gray-800 mt-5">
                        Manajemen Ruangan
                    </h3>

                    <p class="text-sm text-gray-500 leading-relaxed mt-2">
                        Mengelola informasi ruangan sebagai tempat
                        penyimpanan atau penggunaan aset.
                    </p>

                </div>


                {{-- Fitur 4 --}}
                <div class="feature-card p-6 rounded-2xl
                            border border-gray-200 bg-white">

                    <div class="w-12 h-12 rounded-xl bg-orange-50
                                flex items-center justify-center">

                        <i class="ph ph-clipboard-text text-2xl text-orange-600"></i>

                    </div>

                    <h3 class="font-bold text-gray-800 mt-5">
                        Pengajuan Barang
                    </h3>

                    <p class="text-sm text-gray-500 leading-relaxed mt-2">
                        Memudahkan siswa mengajukan kebutuhan
                        barang maupun perbaikan barang.
                    </p>

                </div>


                {{-- Fitur 5 --}}
                <div class="feature-card p-6 rounded-2xl
                            border border-gray-200 bg-white">

                    <div class="w-12 h-12 rounded-xl bg-pink-50
                                flex items-center justify-center">

                        <i class="ph ph-users text-2xl text-pink-600"></i>

                    </div>

                    <h3 class="font-bold text-gray-800 mt-5">
                        Manajemen User
                    </h3>

                    <p class="text-sm text-gray-500 leading-relaxed mt-2">
                        Mengelola akun pengguna sesuai dengan
                        kebutuhan dan hak akses sistem.
                    </p>

                </div>


                {{-- Fitur 6 --}}
                <div class="feature-card p-6 rounded-2xl
                            border border-gray-200 bg-white">

                    <div class="w-12 h-12 rounded-xl bg-indigo-50
                                flex items-center justify-center">

                        <i class="ph ph-calendar-check text-2xl text-indigo-600"></i>

                    </div>

                    <h3 class="font-bold text-gray-800 mt-5">
                        Masa Ekonomis
                    </h3>

                    <p class="text-sm text-gray-500 leading-relaxed mt-2">
                        Membantu pencatatan informasi masa ekonomis
                        dari aset yang dikelola.
                    </p>

                </div>

            </div>

        </div>

    </section>


    {{-- TENTANG SECTION --}}
    <section id="tentang" class="py-16 md:py-20 bg-gray-50">

        <div class="max-w-5xl mx-auto px-5 lg:px-8">

            <div class="bg-white rounded-3xl border border-gray-100
                        shadow-sm p-7 sm:p-10 text-center">

                <div class="w-14 h-14 rounded-2xl bg-indigo-100
                            flex items-center justify-center mx-auto">

                    <i class="ph ph-info text-3xl text-indigo-600"></i>

                </div>

                <h2 class="text-2xl sm:text-3xl
                           font-bold text-gray-900 mt-5">

                    Tentang Asset Kelas

                </h2>

                <p class="text-sm sm:text-base text-gray-500
                          leading-relaxed max-w-3xl mx-auto mt-4">

                    Asset Kelas merupakan aplikasi manajemen aset
                    berbasis website yang dirancang untuk membantu
                    proses pendataan, pengelolaan, dan pengajuan
                    kebutuhan barang dalam lingkungan kelas.
                    Dengan sistem ini, pengelolaan aset diharapkan
                    menjadi lebih mudah, tertata, dan efisien.

                </p>

                <a href="{{ route('login') }}"
                   class="inline-flex items-center justify-center
                          gap-2 mt-7 px-7 py-3 rounded-xl
                          bg-indigo-600 text-white text-sm
                          font-semibold hover:bg-indigo-700 transition">

                    Masuk ke Sistem
                    <i class="ph ph-arrow-right"></i>

                </a>

            </div>

        </div>

    </section>


    {{-- FOOTER --}}
    <footer class="bg-white border-t border-gray-100">

        <div class="max-w-7xl mx-auto px-5 lg:px-8 py-7">

            <div class="flex flex-col sm:flex-row
                        items-center justify-between gap-4">

                <div class="flex items-center gap-3">

                    <div class="w-9 h-9 rounded-lg bg-indigo-600
                                flex items-center justify-center">

                        <i class="ph ph-package text-xl text-white"></i>

                    </div>

                    <div>
                        <h3 class="text-sm font-bold text-gray-800">
                            Asset Kelas
                        </h3>

                        <p class="text-xs text-gray-400">
                            Sistem Manajemen Aset
                        </p>
                    </div>

                </div>

                <p class="text-xs text-gray-400 text-center">
                    © {{ date('Y') }} Asset Kelas. All rights reserved.
                </p>

            </div>

        </div>

    </footer>

</body>
</html>
