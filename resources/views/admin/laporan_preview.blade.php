<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $shortTitle }} - Admin Pengawasan Pemko Banjarmasin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>[x-cloak] { display: none !important; }</style>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        'bjm-dark': '#0f172a',
                        'bjm-light': '#1e293b',
                        'bjm-gold': '#d97706',
                    }
                }
            }
        };
    </script>
</head>
<body class="bg-slate-100 font-sans text-slate-800 antialiased"
    x-data="{
        sidebarOpen: false,
        laporanOpen: true,
        periodeMode: '{{ $filters['periode_mode'] }}'
    }">

    <!-- Mobile Backdrop -->
    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 bg-slate-900/50 z-40 lg:hidden"></div>

    <!-- Sidebar Navigasi Admin -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 w-64 bg-bjm-dark text-slate-300 transition-transform duration-300 z-50 lg:translate-x-0 flex flex-col shadow-xl">

        <div class="h-14 flex items-center gap-2.5 px-4 border-b border-slate-700/50 bg-slate-900/50 shrink-0">
            <img src="{{ asset('images/logo-bjm.png') }}" alt="Pemko Banjarmasin" class="w-8 h-auto">
            <div class="leading-tight">
                <span class="text-white font-bold text-sm tracking-wide block">Admin Pengawasan</span>
                <span class="text-bjm-gold text-[9px] uppercase font-bold tracking-widest block">Kota Banjarmasin</span>
            </div>
        </div>

        <div class="flex-1 overflow-y-auto py-5 px-3 space-y-1">

            <p class="px-3 text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2 mt-2">Menu Utama</p>
            <a href="{{ route('admin.dashboard', ['tab' => 'beranda']) }}" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-r-lg text-sm font-medium transition-colors hover:bg-slate-800 hover:text-white border-l-4 border-transparent">
                <svg class="w-5 h-5 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                Beranda Admin
            </a>

            <p class="px-3 text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2 mt-6">Master Data</p>
            <a href="{{ route('admin.dashboard', ['tab' => 'pegawai']) }}" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-r-lg text-sm font-medium transition-colors hover:bg-slate-800 hover:text-white border-l-4 border-transparent">
                <svg class="w-5 h-5 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                Data Akses (Akun)
            </a>
            <a href="{{ route('admin.dashboard', ['tab' => 'pengguna']) }}" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-r-lg text-sm font-medium transition-colors hover:bg-slate-800 hover:text-white border-l-4 border-transparent">
                <svg class="w-5 h-5 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                Data Pelapor
            </a>
            <a href="{{ route('admin.dashboard', ['tab' => 'master_pegawai']) }}" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-r-lg text-sm font-medium transition-colors hover:bg-slate-800 hover:text-white border-l-4 border-transparent">
                <svg class="w-5 h-5 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0"></path></svg>
                Data Pegawai
            </a>
            <a href="{{ route('admin.dashboard', ['tab' => 'instansi']) }}" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-r-lg text-sm font-medium transition-colors hover:bg-slate-800 hover:text-white border-l-4 border-transparent">
                <svg class="w-5 h-5 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5"></path></svg>
                Data Instansi
            </a>
            <a href="{{ route('admin.dashboard', ['tab' => 'kategori']) }}" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-r-lg text-sm font-medium transition-colors hover:bg-slate-800 hover:text-white border-l-4 border-transparent">
                <svg class="w-5 h-5 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path></svg>
                Data Kategori
            </a>

            <p class="px-3 text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2 mt-6">Data Layanan Pengaduan</p>
            <a href="{{ route('admin.dashboard', ['tab' => 'kasus']) }}" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-r-lg text-sm font-medium transition-colors hover:bg-slate-800 hover:text-white border-l-4 border-transparent">
                <svg class="w-5 h-5 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                Data Kasus
            </a>
            <a href="{{ route('admin.dashboard', ['tab' => 'investigasi']) }}" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-r-lg text-sm font-medium transition-colors hover:bg-slate-800 hover:text-white border-l-4 border-transparent">
                <svg class="w-5 h-5 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                Data Investigasi
            </a>
            <a href="{{ route('admin.dashboard', ['tab' => 'tindaklanjut']) }}" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-r-lg text-sm font-medium transition-colors hover:bg-slate-800 hover:text-white border-l-4 border-transparent">
                <svg class="w-5 h-5 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                Data Tindak Lanjut
            </a>
            <a href="{{ route('admin.dashboard', ['tab' => 'bukti']) }}" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-r-lg text-sm font-medium transition-colors hover:bg-slate-800 hover:text-white border-l-4 border-transparent">
                <svg class="w-5 h-5 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                Data Bukti
            </a>

            <p class="px-3 text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2 mt-6">Laporan &amp; Audit</p>
            <a href="{{ route('admin.dashboard', ['tab' => 'log_aktivitas']) }}" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-r-lg text-sm font-medium transition-colors hover:bg-slate-800 hover:text-white border-l-4 border-transparent">
                <svg class="w-5 h-5 opacity-75" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Log Aktivitas
            </a>

            <!-- Accordion Dropdown Laporan -->
            <div>
                <button type="button" @click="laporanOpen = !laporanOpen" class="w-full flex items-center justify-between gap-2 px-3 py-2.5 rounded-r-lg text-sm font-semibold transition-colors bg-bjm-gold/15 text-bjm-gold border-l-4 border-bjm-gold">
                    <span class="flex items-center gap-3">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                        <span>Laporan</span>
                    </span>
                    <svg class="w-4 h-4 transition-transform duration-200" :class="laporanOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                </button>

                <div x-show="laporanOpen" x-transition class="mt-1 pl-4 space-y-0.5 border-l border-slate-700/70 ml-5">
                    <p class="px-2.5 pt-2 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-500">Master Data</p>
                    <a href="{{ route('admin.laporan.preview', 'pegawai') }}" class="block px-2.5 py-1.5 rounded-lg text-xs font-medium transition {{ $kategori === 'pegawai' ? 'bg-bjm-gold text-white font-bold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">Data Akses Pengawas</a>
                    <a href="{{ route('admin.laporan.preview', 'pengguna') }}" class="block px-2.5 py-1.5 rounded-lg text-xs font-medium transition {{ $kategori === 'pengguna' ? 'bg-bjm-gold text-white font-bold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">Data Pelapor</a>
                    <a href="{{ route('admin.laporan.preview', 'master_pegawai') }}" class="block px-2.5 py-1.5 rounded-lg text-xs font-medium transition {{ $kategori === 'master_pegawai' ? 'bg-bjm-gold text-white font-bold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">Master Pegawai</a>
                    <a href="{{ route('admin.laporan.preview', 'instansi') }}" class="block px-2.5 py-1.5 rounded-lg text-xs font-medium transition {{ $kategori === 'instansi' ? 'bg-bjm-gold text-white font-bold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">Data Instansi</a>
                    <a href="{{ route('admin.laporan.preview', 'kategori') }}" class="block px-2.5 py-1.5 rounded-lg text-xs font-medium transition {{ $kategori === 'kategori' ? 'bg-bjm-gold text-white font-bold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">Data Kategori</a>

                    <p class="px-2.5 pt-2.5 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-500">Analitik Periodik</p>
                    <a href="{{ route('admin.laporan.preview', 'rekap_kategori_bulanan') }}" class="block px-2.5 py-1.5 rounded-lg text-xs font-medium transition {{ $kategori === 'rekap_kategori_bulanan' ? 'bg-bjm-gold text-white font-bold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">Kategori per Bulan</a>
                    <a href="{{ route('admin.laporan.preview', 'rekap_waktu_triwulan') }}" class="block px-2.5 py-1.5 rounded-lg text-xs font-medium transition {{ $kategori === 'rekap_waktu_triwulan' ? 'bg-bjm-gold text-white font-bold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">Waktu / Triwulan</a>
                    <a href="{{ route('admin.laporan.preview', 'rekap_persentase_semester') }}" class="block px-2.5 py-1.5 rounded-lg text-xs font-medium transition {{ $kategori === 'rekap_persentase_semester' ? 'bg-bjm-gold text-white font-bold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">Persentase / Semester</a>

                    <p class="px-2.5 pt-2.5 pb-1 text-[10px] font-bold uppercase tracking-wider text-slate-500">Layanan Pengaduan &amp; Audit</p>
                    <a href="{{ route('admin.laporan.preview', 'kasus') }}" class="block px-2.5 py-1.5 rounded-lg text-xs font-medium transition {{ $kategori === 'kasus' ? 'bg-bjm-gold text-white font-bold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">Data Kasus</a>
                    <a href="{{ route('admin.laporan.preview', 'investigasi') }}" class="block px-2.5 py-1.5 rounded-lg text-xs font-medium transition {{ $kategori === 'investigasi' ? 'bg-bjm-gold text-white font-bold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">Hasil Investigasi</a>
                    <a href="{{ route('admin.laporan.preview', 'tindaklanjut') }}" class="block px-2.5 py-1.5 rounded-lg text-xs font-medium transition {{ $kategori === 'tindaklanjut' ? 'bg-bjm-gold text-white font-bold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">Tindak Lanjut &amp; Sanksi</a>
                    <a href="{{ route('admin.laporan.preview', 'bukti') }}" class="block px-2.5 py-1.5 rounded-lg text-xs font-medium transition {{ $kategori === 'bukti' ? 'bg-bjm-gold text-white font-bold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">Arsip Berkas Bukti</a>
                    <a href="{{ route('admin.laporan.preview', 'tanggapan') }}" class="block px-2.5 py-1.5 rounded-lg text-xs font-medium transition {{ $kategori === 'tanggapan' ? 'bg-bjm-gold text-white font-bold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">Informasi Susulan</a>
                    <a href="{{ route('admin.laporan.preview', 'log_aktivitas') }}" class="block px-2.5 py-1.5 rounded-lg text-xs font-medium transition {{ $kategori === 'log_aktivitas' ? 'bg-bjm-gold text-white font-bold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">Log Aktivitas</a>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Shell -->
    <div class="lg:ml-64 flex flex-col min-h-screen">

        <!-- Top Navbar -->
        <header class="h-14 bg-white shadow-sm flex items-center justify-between px-4 sm:px-6 lg:px-8 sticky top-0 z-20 border-b border-slate-200">
            <div class="flex items-center gap-3">
                <button @click="sidebarOpen = true" class="lg:hidden text-slate-500 hover:text-slate-700 focus:outline-none">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
                <div class="hidden sm:flex items-center gap-2 text-xs font-semibold text-slate-600 bg-slate-100/80 border border-slate-200 px-3 py-1.5 rounded-lg">
                    <span class="inline-block w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>Portal Administrator • Pratinjau &amp; Cetak Laporan</span>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <div class="text-right hidden sm:block leading-tight">
                    <p class="text-xs font-bold text-slate-800">{{ Auth::user()->name }}</p>
                    <p class="text-[10px] font-semibold text-amber-600">Administrator Utama</p>
                </div>
                <div class="w-8 h-8 rounded-full bg-slate-900 text-amber-400 border border-amber-500/40 flex items-center justify-center font-bold text-xs shadow-sm">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="bg-slate-100 hover:bg-red-50 text-slate-500 hover:text-red-600 p-1.5 rounded-lg transition-all" title="Keluar">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    </button>
                </form>
            </div>
        </header>

        <!-- Content Workspace -->
        <main class="p-4 sm:p-6 lg:p-8 space-y-5 flex-1">

            <!-- Judul Halaman -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h1 class="text-xl sm:text-2xl font-extrabold text-slate-800 tracking-tight">{{ $shortTitle }}</h1>
                    <p class="text-xs sm:text-sm text-slate-500 mt-0.5">{{ $subtitle }}</p>
                </div>
                <a href="{{ route('admin.dashboard', ['tab' => 'beranda']) }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-white hover:bg-slate-50 border border-slate-300 rounded-lg text-xs font-bold text-slate-700 transition w-fit">
                    &larr; Kembali ke Dasbor
                </a>
            </div>

            <!-- Filter Bar Card (Gaya SIPELAB) -->
            <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-4 sm:p-5">
                @if($filterType === 'pengaduan')
                    <form method="GET" action="{{ route('admin.laporan.preview', $kategori) }}" class="space-y-3">
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Mode Periode</label>
                                <select name="periode_mode" x-model="periodeMode" class="w-full bg-white border border-slate-300 rounded-lg px-2.5 py-2 text-xs font-semibold text-slate-700 focus:border-bjm-gold outline-none">
                                    <option value="semua">Semua Periode</option>
                                    <option value="tanggal">Rentang Tanggal</option>
                                    <option value="bulan">Per Bulan</option>
                                    <option value="tahun">Per Tahun</option>
                                </select>
                            </div>

                            <!-- Input Rentang Tanggal -->
                            <div x-show="periodeMode === 'tanggal'" x-cloak>
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Dari Tanggal</label>
                                <input type="date" name="dari" value="{{ $filters['dari'] }}" class="w-full bg-white border border-slate-300 rounded-lg px-2.5 py-2 text-xs focus:border-bjm-gold outline-none">
                            </div>
                            <div x-show="periodeMode === 'tanggal'" x-cloak>
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Sampai Tanggal</label>
                                <input type="date" name="sampai" value="{{ $filters['sampai'] }}" class="w-full bg-white border border-slate-300 rounded-lg px-2.5 py-2 text-xs focus:border-bjm-gold outline-none">
                            </div>

                            <!-- Input Bulan -->
                            <div x-show="periodeMode === 'bulan'" x-cloak>
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Bulan</label>
                                <select name="bulan" class="w-full bg-white border border-slate-300 rounded-lg px-2.5 py-2 text-xs font-medium focus:border-bjm-gold outline-none">
                                    @foreach($namaBulanList as $num => $namaBln)
                                        <option value="{{ $num }}" {{ (int)$filters['bulan'] === $num ? 'selected' : '' }}>{{ $namaBln }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Input Tahun (dipakai oleh mode bulan & tahun) -->
                            <div x-show="periodeMode === 'bulan' || periodeMode === 'tahun'" x-cloak>
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Tahun</label>
                                <select name="tahun" class="w-full bg-white border border-slate-300 rounded-lg px-2.5 py-2 text-xs font-medium focus:border-bjm-gold outline-none">
                                    @foreach($daftarTahun as $th)
                                        <option value="{{ $th }}" {{ (int)$filters['tahun'] === (int)$th ? 'selected' : '' }}>{{ $th }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Status</label>
                                <select name="status" class="w-full bg-white border border-slate-300 rounded-lg px-2.5 py-2 text-xs font-medium focus:border-bjm-gold outline-none">
                                    <option value="">Semua Status</option>
                                    @foreach($statusOptions as $val => $lbl)
                                        <option value="{{ $val }}" {{ $filters['status'] === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Tingkat Pelanggaran</label>
                                <select name="tingkat" class="w-full bg-white border border-slate-300 rounded-lg px-2.5 py-2 text-xs font-medium focus:border-bjm-gold outline-none">
                                    <option value="">Semua Tingkat</option>
                                    <option value="Ringan" {{ $filters['tingkat'] === 'Ringan' ? 'selected' : '' }}>Ringan</option>
                                    <option value="Sedang" {{ $filters['tingkat'] === 'Sedang' ? 'selected' : '' }}>Sedang</option>
                                    <option value="Berat" {{ $filters['tingkat'] === 'Berat' ? 'selected' : '' }}>Berat</option>
                                </select>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-slate-100">
                            <span class="text-xs text-slate-500">Ditemukan <strong class="text-slate-800">{{ $data->count() }}</strong> data sesuai filter.</span>
                            <div class="flex flex-wrap items-center gap-2">
                                <a href="{{ route('admin.laporan.preview', $kategori) }}" class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-300 rounded-lg text-xs font-bold transition">
                                    ↺ Reset
                                </a>
                                <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-bold shadow-xs transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                                    Tampilkan
                                </button>
                                <a href="{{ route('admin.rekap.cetak', array_merge(['kategori' => $kategori], $activeQueryParams)) }}" target="_blank" class="inline-flex items-center gap-1.5 px-4 py-2 bg-bjm-dark hover:bg-slate-800 text-amber-400 rounded-lg text-xs font-bold shadow-xs transition">
                                    🖨️ Cetak PDF
                                </a>
                            </div>
                        </div>
                    </form>

                @elseif($filterType === 'log')
                    <form method="GET" action="{{ route('admin.laporan.preview', $kategori) }}" class="space-y-3">
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Mode Periode</label>
                                <select name="periode_mode" x-model="periodeMode" class="w-full bg-white border border-slate-300 rounded-lg px-2.5 py-2 text-xs font-semibold text-slate-700 focus:border-bjm-gold outline-none">
                                    <option value="semua">Semua Periode</option>
                                    <option value="tanggal">Rentang Tanggal</option>
                                    <option value="bulan">Per Bulan</option>
                                    <option value="tahun">Per Tahun</option>
                                </select>
                            </div>

                            <div x-show="periodeMode === 'tanggal'" x-cloak>
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Dari Tanggal</label>
                                <input type="date" name="dari" value="{{ $filters['dari'] }}" class="w-full bg-white border border-slate-300 rounded-lg px-2.5 py-2 text-xs focus:border-bjm-gold outline-none">
                            </div>
                            <div x-show="periodeMode === 'tanggal'" x-cloak>
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Sampai Tanggal</label>
                                <input type="date" name="sampai" value="{{ $filters['sampai'] }}" class="w-full bg-white border border-slate-300 rounded-lg px-2.5 py-2 text-xs focus:border-bjm-gold outline-none">
                            </div>

                            <div x-show="periodeMode === 'bulan'" x-cloak>
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Bulan</label>
                                <select name="bulan" class="w-full bg-white border border-slate-300 rounded-lg px-2.5 py-2 text-xs font-medium focus:border-bjm-gold outline-none">
                                    @foreach($namaBulanList as $num => $namaBln)
                                        <option value="{{ $num }}" {{ (int)$filters['bulan'] === $num ? 'selected' : '' }}>{{ $namaBln }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div x-show="periodeMode === 'bulan' || periodeMode === 'tahun'" x-cloak>
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Tahun</label>
                                <select name="tahun" class="w-full bg-white border border-slate-300 rounded-lg px-2.5 py-2 text-xs font-medium focus:border-bjm-gold outline-none">
                                    @foreach($daftarTahun as $th)
                                        <option value="{{ $th }}" {{ (int)$filters['tahun'] === (int)$th ? 'selected' : '' }}>{{ $th }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Peran</label>
                                <select name="peran" class="w-full bg-white border border-slate-300 rounded-lg px-2.5 py-2 text-xs font-medium focus:border-bjm-gold outline-none">
                                    <option value="">Semua Peran</option>
                                    @foreach(['admin' => 'Admin', 'verifikator' => 'Verifikator', 'investigator' => 'Investigator', 'pelapor' => 'Pelapor'] as $val => $lbl)
                                        <option value="{{ $val }}" {{ $filters['peran'] === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Modul</label>
                                <select name="modul" class="w-full bg-white border border-slate-300 rounded-lg px-2.5 py-2 text-xs font-medium focus:border-bjm-gold outline-none">
                                    <option value="">Semua Modul</option>
                                    @foreach(['Auth', 'Pengaduan', 'Verifikasi', 'Investigasi', 'Tindak Lanjut', 'Bukti', 'Master Data', 'Laporan', 'Notifikasi'] as $m)
                                        <option value="{{ $m }}" {{ $filters['modul'] === $m ? 'selected' : '' }}>{{ $m }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Aksi</label>
                                <select name="aksi" class="w-full bg-white border border-slate-300 rounded-lg px-2.5 py-2 text-xs font-medium focus:border-bjm-gold outline-none">
                                    <option value="">Semua Aksi</option>
                                    @foreach(['LOGIN', 'LOGOUT', 'REGISTER', 'CREATE', 'UPDATE', 'DELETE', 'VERIFY', 'REJECT', 'INVESTIGATE', 'FOLLOW_UP', 'EXPORT', 'SEND_EMAIL'] as $a)
                                        <option value="{{ $a }}" {{ $filters['aksi'] === $a ? 'selected' : '' }}>{{ $a }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-slate-100">
                            <span class="text-xs text-slate-500">Ditemukan <strong class="text-slate-800">{{ $data->count() }}</strong> log aktivitas (maks. 500 terbaru).</span>
                            <div class="flex flex-wrap items-center gap-2">
                                <a href="{{ route('admin.laporan.preview', $kategori) }}" class="px-3.5 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-300 rounded-lg text-xs font-bold transition">
                                    ↺ Reset
                                </a>
                                <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-bold shadow-xs transition">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                                    Tampilkan
                                </button>
                                <a href="{{ route('admin.rekap.cetak', array_merge(['kategori' => $kategori], $activeQueryParams)) }}" target="_blank" class="inline-flex items-center gap-1.5 px-4 py-2 bg-bjm-dark hover:bg-slate-800 text-amber-400 rounded-lg text-xs font-bold shadow-xs transition">
                                    🖨️ Cetak PDF
                                </a>
                            </div>
                        </div>
                    </form>

                @elseif($filterType === 'analitik')
                    <form method="GET" action="{{ route('admin.laporan.preview', $kategori) }}" class="flex flex-wrap items-end justify-between gap-3">
                        <div class="flex items-end gap-3">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 mb-1">Tahun Analitik</label>
                                <select name="tahun" class="bg-white border border-slate-300 rounded-lg px-3 py-2 text-xs font-bold text-slate-800 focus:border-bjm-gold outline-none min-w-[140px]">
                                    @foreach($daftarTahun as $th)
                                        <option value="{{ $th }}" {{ (int)$tahun === (int)$th ? 'selected' : '' }}>Tahun {{ $th }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="inline-flex items-center gap-1.5 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-xs font-bold shadow-xs transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path></svg>
                                Tampilkan
                            </button>
                        </div>
                        <a href="{{ route('admin.rekap.cetak', array_merge(['kategori' => $kategori], $activeQueryParams)) }}" target="_blank" class="inline-flex items-center gap-1.5 px-4 py-2 bg-bjm-dark hover:bg-slate-800 text-amber-400 rounded-lg text-xs font-bold shadow-xs transition">
                            🖨️ Cetak PDF
                        </a>
                    </form>

                @else
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <span class="text-xs text-slate-600">Total <strong class="text-slate-800">{{ $data->count() }}</strong> data siap dicetak.</span>
                        <a href="{{ route('admin.rekap.cetak', $kategori) }}" target="_blank" class="inline-flex items-center gap-1.5 px-4 py-2 bg-bjm-dark hover:bg-slate-800 text-amber-400 rounded-lg text-xs font-bold shadow-xs transition">
                            🖨️ Cetak PDF
                        </a>
                    </div>
                @endif
            </div>

            <!-- ================================================================= -->
            <!-- LEMBAR PRATINJAU DOKUMEN RESMI (PRINT PREVIEW SHEET) -->
            <!-- ================================================================= -->
            <div class="bg-white border border-slate-200 rounded-xl shadow-md p-6 sm:p-10">

                <!-- Kop Surat -->
                <div class="flex items-center gap-4 pb-3 border-b-4 border-double border-slate-900">
                    <img src="{{ asset('images/logo-bjm.png') }}" alt="Logo Banjarmasin" class="w-14 sm:w-16 h-auto shrink-0">
                    <div class="flex-1 text-center pr-0 sm:pr-16">
                        <p class="text-xs sm:text-sm font-bold uppercase tracking-wider text-slate-800">PEMERINTAH KOTA BANJARMASIN</p>
                        <h2 class="text-sm sm:text-lg font-extrabold uppercase tracking-wide text-slate-900">MANAJEMEN PELANGGARAN DAN PELAPORAN PEGAWAI</h2>
                        <p class="text-[10px] sm:text-xs text-slate-600 mt-0.5">
                            Alamat : Jalan R. E. Martadinata No. 1 - Banjarmasin 70111<br>
                            Website : banjarmasinkota.go.id, Email : inspektorat@banjarmasinkota.go.id
                        </p>
                    </div>
                </div>

                <!-- Judul Laporan & Info Filter -->
                <div class="text-center my-5">
                    <h3 class="text-sm sm:text-base font-extrabold uppercase underline tracking-wide text-slate-900">{{ $title }}</h3>
                    <p class="text-xs text-slate-500 mt-1">{{ $filterSummary }}</p>
                </div>

                <!-- Tabel Data Sesuai Kategori -->
                <div class="overflow-x-auto">
                    @if($kategori === 'kasus')
                        <table class="w-full text-left border-collapse border border-slate-400 text-xs">
                            <thead class="bg-slate-100 text-slate-800 text-[11px] uppercase font-bold">
                                <tr>
                                    <th class="px-2.5 py-2 border border-slate-400 text-center w-10">No</th>
                                    <th class="px-2.5 py-2 border border-slate-400">Kode &amp; Tgl Masuk</th>
                                    <th class="px-2.5 py-2 border border-slate-400">Nama Pelapor</th>
                                    <th class="px-2.5 py-2 border border-slate-400">Judul Kasus &amp; Lokasi</th>
                                    <th class="px-2.5 py-2 border border-slate-400">Deskripsi Laporan</th>
                                    <th class="px-2.5 py-2 border border-slate-400 text-center">Tingkat</th>
                                    <th class="px-2.5 py-2 border border-slate-400 text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($data as $index => $d)
                                <tr class="odd:bg-white even:bg-slate-50/50 align-top">
                                    <td class="px-2.5 py-2 border border-slate-300 text-center">{{ $index + 1 }}</td>
                                    <td class="px-2.5 py-2 border border-slate-300 whitespace-nowrap">
                                        <span class="font-mono font-bold block">{{ $d->kode_tiket }}</span>
                                        <span class="text-[11px] text-slate-500">{{ \Carbon\Carbon::parse($d->created_at)->format('d/m/Y') }}</span>
                                    </td>
                                    <td class="px-2.5 py-2 border border-slate-300">
                                        <span class="font-bold block">{{ $d->user->name ?? ($d->nama_pelapor ?: 'Anonim') }}</span>
                                        @if($d->kategori_laporan)
                                            <span class="text-[11px] text-slate-500">{{ $d->kategori_laporan }}</span>
                                        @endif
                                    </td>
                                    <td class="px-2.5 py-2 border border-slate-300 max-w-xs">
                                        <span class="font-bold block">{{ $d->judul_laporan }}</span>
                                        <span class="text-[11px] text-slate-500 block mt-1 pt-1 border-t border-dashed border-slate-300">Lokasi: {{ $d->lokasi_kejadian ?? '-' }}</span>
                                    </td>
                                    <td class="px-2.5 py-2 border border-slate-300 text-justify max-w-md leading-relaxed">{{ $d->isi_laporan ?? '-' }}</td>
                                    <td class="px-2.5 py-2 border border-slate-300 text-center font-bold">{{ $d->tingkat_pelanggaran ?? '-' }}</td>
                                    <td class="px-2.5 py-2 border border-slate-300 text-center font-bold uppercase text-[11px]">
                                        {{ $d->status == 'tindak_lanjut' ? 'MENUNGGU TINDAK LANJUT' : strtoupper(str_replace('_', ' ', $d->status)) }}
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="7" class="p-6 text-center text-slate-500 italic border border-slate-300">Tidak ada data kasus pada periode/filter yang dipilih.</td></tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr class="bg-slate-100 font-bold">
                                    <td colspan="6" class="px-3 py-2 border border-slate-400 text-right">Jumlah Kasus</td>
                                    <td class="px-3 py-2 border border-slate-400 text-center">{{ $data->count() }}</td>
                                </tr>
                            </tfoot>
                        </table>

                    @elseif($kategori === 'investigasi')
                        <table class="w-full text-left border-collapse border border-slate-400 text-xs">
                            <thead class="bg-slate-100 text-slate-800 text-[11px] uppercase font-bold">
                                <tr>
                                    <th class="px-2.5 py-2 border border-slate-400 text-center w-10">No</th>
                                    <th class="px-2.5 py-2 border border-slate-400">Kode &amp; Investigator</th>
                                    <th class="px-2.5 py-2 border border-slate-400">Judul Kasus &amp; Instansi</th>
                                    <th class="px-2.5 py-2 border border-slate-400">Fakta Lapangan</th>
                                    <th class="px-2.5 py-2 border border-slate-400">Pihak Terkait / Saksi</th>
                                    <th class="px-2.5 py-2 border border-slate-400">Kesimpulan Akhir</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($data as $index => $d)
                                <tr class="odd:bg-white even:bg-slate-50/50 align-top">
                                    <td class="px-2.5 py-2 border border-slate-300 text-center">{{ $index + 1 }}</td>
                                    <td class="px-2.5 py-2 border border-slate-300 whitespace-nowrap">
                                        <span class="font-mono font-bold block">{{ $d->kode_tiket }}</span>
                                        @if($d->tingkat_pelanggaran)
                                            <span class="text-[10px] font-bold uppercase text-slate-500 block">Tingkat: {{ $d->tingkat_pelanggaran }}</span>
                                        @endif
                                        <span class="text-[11px] text-slate-600 block mt-1">{{ $d->investigator->name ?? 'Tim Lapangan' }}</span>
                                    </td>
                                    <td class="px-2.5 py-2 border border-slate-300 max-w-xs">
                                        <span class="font-bold block">{{ $d->judul_laporan }}</span>
                                        <span class="text-[11px] text-slate-500 block mt-1 pt-1 border-t border-dashed border-slate-300">
                                            Instansi: {{ $d->instansi->nama_instansi ?? '-' }} {{ ($d->instansi && $d->instansi->singkatan) ? '('.$d->instansi->singkatan.')' : '' }}
                                        </span>
                                    </td>
                                    <td class="px-2.5 py-2 border border-slate-300 text-justify leading-relaxed">{{ $d->fakta_lapangan ?? '-' }}</td>
                                    <td class="px-2.5 py-2 border border-slate-300 text-justify leading-relaxed">{{ $d->pihak_terlibat ?? '-' }}</td>
                                    <td class="px-2.5 py-2 border border-slate-300 text-justify leading-relaxed">{{ $d->kesimpulan ?? '-' }}</td>
                                </tr>
                                @empty
                                <tr><td colspan="6" class="p-6 text-center text-slate-500 italic border border-slate-300">Tidak ada data investigasi pada periode/filter yang dipilih.</td></tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr class="bg-slate-100 font-bold">
                                    <td colspan="5" class="px-3 py-2 border border-slate-400 text-right">Jumlah Hasil Investigasi</td>
                                    <td class="px-3 py-2 border border-slate-400 text-center">{{ $data->count() }}</td>
                                </tr>
                            </tfoot>
                        </table>

                    @elseif($kategori === 'tindaklanjut')
                        <table class="w-full text-left border-collapse border border-slate-400 text-xs">
                            <thead class="bg-slate-100 text-slate-800 text-[11px] uppercase font-bold">
                                <tr>
                                    <th class="px-2.5 py-2 border border-slate-400 text-center w-10">No</th>
                                    <th class="px-2.5 py-2 border border-slate-400">Kode &amp; Tgl Eksekusi</th>
                                    <th class="px-2.5 py-2 border border-slate-400">Judul Kasus &amp; Instansi Terlapor</th>
                                    <th class="px-2.5 py-2 border border-slate-400">Instansi Penindak</th>
                                    <th class="px-2.5 py-2 border border-slate-400">Sanksi / Keputusan Final</th>
                                    <th class="px-2.5 py-2 border border-slate-400 text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($data as $index => $d)
                                <tr class="odd:bg-white even:bg-slate-50/50 align-top">
                                    <td class="px-2.5 py-2 border border-slate-300 text-center">{{ $index + 1 }}</td>
                                    <td class="px-2.5 py-2 border border-slate-300 whitespace-nowrap">
                                        <span class="font-mono font-bold block">{{ $d->kode_tiket }}</span>
                                        @if($d->tingkat_pelanggaran)
                                            <span class="text-[10px] font-bold uppercase text-slate-500 block">Tingkat: {{ $d->tingkat_pelanggaran }}</span>
                                        @endif
                                        <span class="text-[11px] text-slate-600 block mt-1">{{ $d->tanggal_tindak_lanjut ? \Carbon\Carbon::parse($d->tanggal_tindak_lanjut)->format('d/m/Y') : '-' }}</span>
                                    </td>
                                    <td class="px-2.5 py-2 border border-slate-300 max-w-xs">
                                        <span class="font-bold block">{{ $d->judul_laporan }}</span>
                                        <span class="text-[11px] text-slate-500 block mt-1 pt-1 border-t border-dashed border-slate-300">
                                            Instansi: {{ $d->instansi->nama_instansi ?? '-' }}
                                        </span>
                                    </td>
                                    <td class="px-2.5 py-2 border border-slate-300">{{ $d->pihak_penindak ?? '-' }}</td>
                                    <td class="px-2.5 py-2 border border-slate-300 text-justify leading-relaxed">{{ $d->tindak_lanjut ?? '-' }}</td>
                                    <td class="px-2.5 py-2 border border-slate-300 text-center font-bold uppercase text-[11px]">
                                        {{ $d->status == 'tindak_lanjut' ? 'MENUNGGU TINDAK LANJUT' : strtoupper(str_replace('_', ' ', $d->status)) }}
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="6" class="p-6 text-center text-slate-500 italic border border-slate-300">Tidak ada data tindak lanjut pada periode/filter yang dipilih.</td></tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr class="bg-slate-100 font-bold">
                                    <td colspan="5" class="px-3 py-2 border border-slate-400 text-right">Jumlah Tindak Lanjut</td>
                                    <td class="px-3 py-2 border border-slate-400 text-center">{{ $data->count() }}</td>
                                </tr>
                            </tfoot>
                        </table>

                    @elseif($kategori === 'bukti')
                        <table class="w-full text-left border-collapse border border-slate-400 text-xs">
                            <thead class="bg-slate-100 text-slate-800 text-[11px] uppercase font-bold">
                                <tr>
                                    <th class="px-2.5 py-2 border border-slate-400 text-center w-10">No</th>
                                    <th class="px-2.5 py-2 border border-slate-400">Kode Kasus</th>
                                    <th class="px-2.5 py-2 border border-slate-400">Judul Laporan / Kasus</th>
                                    <th class="px-2.5 py-2 border border-slate-400 text-center">Bukti Awal</th>
                                    <th class="px-2.5 py-2 border border-slate-400 text-center">Bukti Tambahan</th>
                                    <th class="px-2.5 py-2 border border-slate-400 text-center">Bukti Investigasi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($data as $index => $d)
                                @php
                                    $fmtBukti = function ($path) {
                                        if (!$path) return '[-] Tidak Ada';
                                        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
                                        if ($ext === 'pdf') return '[ADA] Tersedia PDF';
                                        if (in_array($ext, ['doc', 'docx'])) return '[ADA] Tersedia Word';
                                        if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) return '[ADA] Tersedia Foto';
                                        return '[ADA] Tersedia File';
                                    };
                                @endphp
                                <tr class="odd:bg-white even:bg-slate-50/50">
                                    <td class="px-2.5 py-2 border border-slate-300 text-center">{{ $index + 1 }}</td>
                                    <td class="px-2.5 py-2 border border-slate-300 font-mono font-bold whitespace-nowrap">{{ $d->kode_tiket }}</td>
                                    <td class="px-2.5 py-2 border border-slate-300">{{ $d->judul_laporan }}</td>
                                    <td class="px-2.5 py-2 border border-slate-300 text-center font-bold">{{ $fmtBukti($d->lampiran_bukti) }}</td>
                                    <td class="px-2.5 py-2 border border-slate-300 text-center font-bold">{{ $fmtBukti($d->lampiran_susulan) }}</td>
                                    <td class="px-2.5 py-2 border border-slate-300 text-center font-bold">{{ $fmtBukti($d->bukti_investigasi) }}</td>
                                </tr>
                                @empty
                                <tr><td colspan="6" class="p-6 text-center text-slate-500 italic border border-slate-300">Tidak ada arsip bukti pada periode/filter yang dipilih.</td></tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr class="bg-slate-100 font-bold">
                                    <td colspan="5" class="px-3 py-2 border border-slate-400 text-right">Jumlah Kasus Berbukti</td>
                                    <td class="px-3 py-2 border border-slate-400 text-center">{{ $data->count() }}</td>
                                </tr>
                            </tfoot>
                        </table>

                    @elseif($kategori === 'tanggapan')
                        <table class="w-full text-left border-collapse border border-slate-400 text-xs">
                            <thead class="bg-slate-100 text-slate-800 text-[11px] uppercase font-bold">
                                <tr>
                                    <th class="px-2.5 py-2 border border-slate-400 text-center w-10">No</th>
                                    <th class="px-2.5 py-2 border border-slate-400">Kode Kasus</th>
                                    <th class="px-2.5 py-2 border border-slate-400">Nama Pengirim &amp; Judul Kasus</th>
                                    <th class="px-2.5 py-2 border border-slate-400">Isi Informasi Tambahan / Susulan</th>
                                    <th class="px-2.5 py-2 border border-slate-400">Tanggal</th>
                                    <th class="px-2.5 py-2 border border-slate-400 text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($data as $index => $d)
                                <tr class="odd:bg-white even:bg-slate-50/50 align-top">
                                    <td class="px-2.5 py-2 border border-slate-300 text-center">{{ $index + 1 }}</td>
                                    <td class="px-2.5 py-2 border border-slate-300 whitespace-nowrap">
                                        <span class="font-mono font-bold block">{{ $d->kode_tiket }}</span>
                                        @if($d->kategori_laporan)
                                            <span class="text-[11px] text-slate-500">{{ $d->kategori_laporan }}</span>
                                        @endif
                                    </td>
                                    <td class="px-2.5 py-2 border border-slate-300 max-w-xs">
                                        <span class="font-bold block">{{ $d->user->name ?? ($d->nama_pelapor ?: 'Anonim') }}</span>
                                        <span class="text-[11px] text-slate-500 block mt-1 pt-1 border-t border-dashed border-slate-300">Judul: {{ $d->judul_laporan ?? '-' }}</span>
                                    </td>
                                    <td class="px-2.5 py-2 border border-slate-300 text-justify leading-relaxed">{{ $d->pesan_susulan ?? '-' }}</td>
                                    <td class="px-2.5 py-2 border border-slate-300 whitespace-nowrap text-[11px]">
                                        <span class="block"><strong>Masuk:</strong> {{ $d->created_at ? \Carbon\Carbon::parse($d->created_at)->format('d/m/Y') : '-' }}</span>
                                        <span class="block mt-1 pt-1 border-t border-dashed border-slate-300"><strong>Update:</strong> {{ $d->updated_at ? \Carbon\Carbon::parse($d->updated_at)->format('d/m/Y') : '-' }}</span>
                                    </td>
                                    <td class="px-2.5 py-2 border border-slate-300 text-center font-bold uppercase text-[11px]">
                                        {{ $d->status == 'tindak_lanjut' ? 'MENUNGGU TINDAK LANJUT' : strtoupper(str_replace('_', ' ', $d->status)) }}
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="6" class="p-6 text-center text-slate-500 italic border border-slate-300">Tidak ada informasi susulan pada periode/filter yang dipilih.</td></tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr class="bg-slate-100 font-bold">
                                    <td colspan="5" class="px-3 py-2 border border-slate-400 text-right">Jumlah Informasi Susulan</td>
                                    <td class="px-3 py-2 border border-slate-400 text-center">{{ $data->count() }}</td>
                                </tr>
                            </tfoot>
                        </table>

                    @elseif($kategori === 'log_aktivitas')
                        <table class="w-full text-left border-collapse border border-slate-400 text-xs">
                            <thead class="bg-slate-100 text-slate-800 text-[11px] uppercase font-bold">
                                <tr>
                                    <th class="px-2.5 py-2 border border-slate-400 text-center w-10">No</th>
                                    <th class="px-2.5 py-2 border border-slate-400">Waktu</th>
                                    <th class="px-2.5 py-2 border border-slate-400">Pengguna (Peran)</th>
                                    <th class="px-2.5 py-2 border border-slate-400 text-center">Modul / Aksi</th>
                                    <th class="px-2.5 py-2 border border-slate-400 text-center">Kode Kasus</th>
                                    <th class="px-2.5 py-2 border border-slate-400 text-center">Transisi Status</th>
                                    <th class="px-2.5 py-2 border border-slate-400">Deskripsi Aktivitas</th>
                                    <th class="px-2.5 py-2 border border-slate-400 text-center">IP Address</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($data as $index => $d)
                                <tr class="odd:bg-white even:bg-slate-50/50 align-top">
                                    <td class="px-2.5 py-2 border border-slate-300 text-center">{{ $index + 1 }}</td>
                                    <td class="px-2.5 py-2 border border-slate-300 font-mono text-[11px] whitespace-nowrap">{{ $d->created_at ? $d->created_at->format('d/m/Y H:i:s') : '-' }}</td>
                                    <td class="px-2.5 py-2 border border-slate-300 whitespace-nowrap">
                                        <span class="font-bold block">{{ $d->nama_pengguna }}</span>
                                        <span class="text-[10px] uppercase text-slate-500">({{ $d->peran_pengguna ?? 'sistem' }})</span>
                                    </td>
                                    <td class="px-2.5 py-2 border border-slate-300 text-center whitespace-nowrap">
                                        <span class="block text-[11px]">{{ $d->modul }}</span>
                                        <span class="font-bold">{{ $d->aksi }}</span>
                                    </td>
                                    <td class="px-2.5 py-2 border border-slate-300 text-center font-mono font-bold whitespace-nowrap">{{ $d->kode_tiket ?? '-' }}</td>
                                    <td class="px-2.5 py-2 border border-slate-300 text-center uppercase text-[10px] font-bold">
                                        @if($d->status_sebelum || $d->status_sesudah)
                                            {{ $d->status_sebelum ?? 'BARU' }} &rarr; {{ $d->status_sesudah ?? 'HAPUS' }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="px-2.5 py-2 border border-slate-300">{{ $d->deskripsi }}</td>
                                    <td class="px-2.5 py-2 border border-slate-300 text-center font-mono text-[11px]">{{ $d->ip_address ?? '-' }}</td>
                                </tr>
                                @empty
                                <tr><td colspan="8" class="p-6 text-center text-slate-500 italic border border-slate-300">Tidak ada log aktivitas pada periode/filter yang dipilih.</td></tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr class="bg-slate-100 font-bold">
                                    <td colspan="7" class="px-3 py-2 border border-slate-400 text-right">Jumlah Log Aktivitas</td>
                                    <td class="px-3 py-2 border border-slate-400 text-center">{{ $data->count() }}</td>
                                </tr>
                            </tfoot>
                        </table>

                    @elseif($kategori === 'rekap_kategori_bulanan' && !empty($analitik))
                        <table class="w-full text-left border-collapse border border-slate-400 text-xs">
                            <thead class="bg-slate-100 text-slate-800 text-[11px] uppercase font-bold">
                                <tr>
                                    <th class="px-2.5 py-2 border border-slate-400 text-center w-10">No</th>
                                    <th class="px-2.5 py-2 border border-slate-400">Kategori Pelanggaran</th>
                                    @foreach($analitik['bulan_labels'] as $lbl)
                                        <th class="px-2 py-2 border border-slate-400 text-center">{{ $lbl }}</th>
                                    @endforeach
                                    <th class="px-2.5 py-2 border border-slate-400 text-center">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($analitik['rows'] as $index => $row)
                                <tr class="odd:bg-white even:bg-slate-50/50">
                                    <td class="px-2.5 py-2 border border-slate-300 text-center">{{ $index + 1 }}</td>
                                    <td class="px-2.5 py-2 border border-slate-300 font-bold">{{ $row['nama_kategori'] }}</td>
                                    @for($m = 1; $m <= 12; $m++)
                                        <td class="px-2 py-2 border border-slate-300 text-center {{ $row['bulan'][$m] > 0 ? 'font-bold text-slate-900' : 'text-slate-400' }}">{{ $row['bulan'][$m] }}</td>
                                    @endfor
                                    <td class="px-2.5 py-2 border border-slate-300 text-center font-bold bg-slate-50">{{ $row['total'] }}</td>
                                </tr>
                                @empty
                                <tr><td colspan="15" class="p-6 text-center text-slate-500 italic border border-slate-300">Belum ada data kategori pelanggaran.</td></tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr class="bg-slate-100 font-bold">
                                    <td colspan="2" class="px-3 py-2 border border-slate-400 text-right uppercase">Total per Bulan</td>
                                    @for($m = 1; $m <= 12; $m++)
                                        <td class="px-2 py-2 border border-slate-400 text-center">{{ $analitik['total_per_bulan'][$m] }}</td>
                                    @endfor
                                    <td class="px-2.5 py-2 border border-slate-400 text-center">{{ $analitik['grand_total'] }}</td>
                                </tr>
                            </tfoot>
                        </table>

                    @elseif($kategori === 'rekap_waktu_triwulan' && !empty($analitik))
                        <table class="w-full text-left border-collapse border border-slate-400 text-xs">
                            <thead class="bg-slate-100 text-slate-800 text-[11px] uppercase font-bold">
                                <tr>
                                    <th class="px-2.5 py-2 border border-slate-400 text-center w-10">No</th>
                                    <th class="px-2.5 py-2 border border-slate-400">Instansi / SKPD Terlapor</th>
                                    <th class="px-2.5 py-2 border border-slate-400 text-center">TW I (Jan–Mar)</th>
                                    <th class="px-2.5 py-2 border border-slate-400 text-center">TW II (Apr–Jun)</th>
                                    <th class="px-2.5 py-2 border border-slate-400 text-center">TW III (Jul–Sep)</th>
                                    <th class="px-2.5 py-2 border border-slate-400 text-center">TW IV (Okt–Des)</th>
                                    <th class="px-2.5 py-2 border border-slate-400 text-center">Rata-Rata Tahunan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($analitik['rows'] as $index => $row)
                                <tr class="odd:bg-white even:bg-slate-50/50">
                                    <td class="px-2.5 py-2 border border-slate-300 text-center">{{ $index + 1 }}</td>
                                    <td class="px-2.5 py-2 border border-slate-300 font-bold">
                                        {{ $row['nama_instansi'] }}
                                        @if(!empty($row['singkatan']))
                                            <span class="font-normal text-slate-500">({{ $row['singkatan'] }})</span>
                                        @endif
                                    </td>
                                    @for($q = 1; $q <= 4; $q++)
                                        @php $cell = $row['triwulan'][$q]; @endphp
                                        <td class="px-2.5 py-2 border border-slate-300 text-center">
                                            @if($cell['count'] > 0)
                                                <strong>{{ number_format($cell['avg'], 1, ',', '.') }} hari</strong>
                                                <span class="block text-[10px] text-slate-500">({{ $cell['count'] }} kasus)</span>
                                            @else
                                                <span class="text-slate-400">-</span>
                                            @endif
                                        </td>
                                    @endfor
                                    <td class="px-2.5 py-2 border border-slate-300 text-center bg-slate-50">
                                        @if($row['total_kasus'] > 0)
                                            <strong>{{ number_format($row['avg_tahunan'], 1, ',', '.') }} hari</strong>
                                            <span class="block text-[10px] text-slate-500">({{ $row['total_kasus'] }} kasus)</span>
                                        @else
                                            <span class="text-slate-400">-</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="7" class="p-6 text-center text-slate-500 italic border border-slate-300">Belum ada data instansi.</td></tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr class="bg-slate-100 font-bold">
                                    <td colspan="2" class="px-3 py-2 border border-slate-400 text-right uppercase">Rata-Rata Keseluruhan</td>
                                    @for($q = 1; $q <= 4; $q++)
                                        @php $ov = $analitik['overall_per_triwulan'][$q]; @endphp
                                        <td class="px-2.5 py-2 border border-slate-400 text-center">
                                            @if($ov['count'] > 0)
                                                {{ number_format($ov['avg'], 1, ',', '.') }} hari
                                                <span class="block text-[10px] font-normal text-slate-600">({{ $ov['count'] }} kasus)</span>
                                            @else
                                                -
                                            @endif
                                        </td>
                                    @endfor
                                    <td class="px-2.5 py-2 border border-slate-400 text-center">
                                        @if($analitik['overall_total'] > 0)
                                            {{ number_format($analitik['overall_avg'], 1, ',', '.') }} hari
                                            <span class="block text-[10px] font-normal text-slate-600">({{ $analitik['overall_total'] }} kasus)</span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                            </tfoot>
                        </table>

                    @elseif($kategori === 'rekap_persentase_semester' && !empty($analitik))
                        <table class="w-full text-left border-collapse border border-slate-400 text-xs">
                            <thead class="bg-slate-100 text-slate-800 text-[11px] uppercase font-bold">
                                <tr>
                                    <th class="px-3 py-2 border border-slate-400">Periode Semester</th>
                                    <th class="px-3 py-2 border border-slate-400 text-center">Total Masuk</th>
                                    <th class="px-3 py-2 border border-slate-400 text-center">Selesai</th>
                                    <th class="px-3 py-2 border border-slate-400 text-center">Dalam Proses</th>
                                    <th class="px-3 py-2 border border-slate-400 text-center">Ditolak</th>
                                    <th class="px-3 py-2 border border-slate-400 text-center">Persentase Selesai</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($analitik['semesters'] as $sem)
                                <tr class="odd:bg-white even:bg-slate-50/50">
                                    <td class="px-3 py-2.5 border border-slate-300">
                                        <span class="font-bold block">{{ $sem['kode'] }}</span>
                                        <span class="text-[11px] text-slate-500">{{ $sem['periode'] }}</span>
                                    </td>
                                    <td class="px-3 py-2.5 border border-slate-300 text-center font-bold">{{ $sem['total_masuk'] }}</td>
                                    <td class="px-3 py-2.5 border border-slate-300 text-center font-bold text-emerald-700">{{ $sem['selesai'] }}</td>
                                    <td class="px-3 py-2.5 border border-slate-300 text-center">{{ $sem['diproses'] }}</td>
                                    <td class="px-3 py-2.5 border border-slate-300 text-center">{{ $sem['ditolak'] }}</td>
                                    <td class="px-3 py-2.5 border border-slate-300 text-center font-bold bg-slate-50">{{ number_format($sem['persentase_selesai'], 1, ',', '.') }}%</td>
                                </tr>
                                @endforeach
                            </tbody>
                            @php $thn = $analitik['tahunan']; @endphp
                            <tfoot>
                                <tr class="bg-slate-100 font-bold">
                                    <td class="px-3 py-2.5 border border-slate-400 uppercase">{{ $thn['kode'] }} ({{ $analitik['tahun'] }})</td>
                                    <td class="px-3 py-2.5 border border-slate-400 text-center">{{ $thn['total_masuk'] }}</td>
                                    <td class="px-3 py-2.5 border border-slate-400 text-center">{{ $thn['selesai'] }}</td>
                                    <td class="px-3 py-2.5 border border-slate-400 text-center">{{ $thn['diproses'] }}</td>
                                    <td class="px-3 py-2.5 border border-slate-400 text-center">{{ $thn['ditolak'] }}</td>
                                    <td class="px-3 py-2.5 border border-slate-400 text-center">{{ number_format($thn['persentase_selesai'], 1, ',', '.') }}%</td>
                                </tr>
                            </tfoot>
                        </table>

                    @elseif($kategori === 'pegawai')
                        <table class="w-full text-left border-collapse border border-slate-400 text-xs">
                            <thead class="bg-slate-100 text-slate-800 text-[11px] uppercase font-bold">
                                <tr>
                                    <th class="px-3 py-2 border border-slate-400 text-center w-10">No</th>
                                    <th class="px-3 py-2 border border-slate-400">Nama Pengguna / Akses</th>
                                    <th class="px-3 py-2 border border-slate-400">Alamat Email (Login)</th>
                                    <th class="px-3 py-2 border border-slate-400 text-center">Peran Sistem</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($data as $index => $d)
                                <tr class="odd:bg-white even:bg-slate-50/50">
                                    <td class="px-3 py-2 border border-slate-300 text-center">{{ $index + 1 }}</td>
                                    <td class="px-3 py-2 border border-slate-300 font-bold">{{ $d->name }}</td>
                                    <td class="px-3 py-2 border border-slate-300">{{ $d->email }}</td>
                                    <td class="px-3 py-2 border border-slate-300 text-center uppercase font-bold">{{ str_replace('_', ' ', $d->peran) }}</td>
                                </tr>
                                @empty
                                <tr><td colspan="4" class="p-6 text-center text-slate-500 italic border border-slate-300">Belum ada akun pengawas terdaftar.</td></tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr class="bg-slate-100 font-bold">
                                    <td colspan="3" class="px-3 py-2 border border-slate-400 text-right">Jumlah Akun Pengawas</td>
                                    <td class="px-3 py-2 border border-slate-400 text-center">{{ $data->count() }}</td>
                                </tr>
                            </tfoot>
                        </table>

                    @elseif($kategori === 'pengguna')
                        <table class="w-full text-left border-collapse border border-slate-400 text-xs">
                            <thead class="bg-slate-100 text-slate-800 text-[11px] uppercase font-bold">
                                <tr>
                                    <th class="px-3 py-2 border border-slate-400 text-center w-10">No</th>
                                    <th class="px-3 py-2 border border-slate-400">Nama Pelapor</th>
                                    <th class="px-3 py-2 border border-slate-400">Alamat Email</th>
                                    <th class="px-3 py-2 border border-slate-400 text-center">Tanggal Bergabung</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($data as $index => $d)
                                <tr class="odd:bg-white even:bg-slate-50/50">
                                    <td class="px-3 py-2 border border-slate-300 text-center">{{ $index + 1 }}</td>
                                    <td class="px-3 py-2 border border-slate-300 font-bold">{{ $d->name }}</td>
                                    <td class="px-3 py-2 border border-slate-300">{{ $d->email }}</td>
                                    <td class="px-3 py-2 border border-slate-300 text-center">{{ \Carbon\Carbon::parse($d->created_at)->locale('id')->isoFormat('D MMMM Y') }}</td>
                                </tr>
                                @empty
                                <tr><td colspan="4" class="p-6 text-center text-slate-500 italic border border-slate-300">Belum ada pelapor terdaftar.</td></tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr class="bg-slate-100 font-bold">
                                    <td colspan="3" class="px-3 py-2 border border-slate-400 text-right">Jumlah Pelapor</td>
                                    <td class="px-3 py-2 border border-slate-400 text-center">{{ $data->count() }}</td>
                                </tr>
                            </tfoot>
                        </table>

                    @elseif($kategori === 'master_pegawai')
                        <table class="w-full text-left border-collapse border border-slate-400 text-xs">
                            <thead class="bg-slate-100 text-slate-800 text-[11px] uppercase font-bold">
                                <tr>
                                    <th class="px-2 py-2 border border-slate-400 text-center w-8">No</th>
                                    <th class="px-2 py-2 border border-slate-400">NIP</th>
                                    <th class="px-2 py-2 border border-slate-400">Nama</th>
                                    <th class="px-2 py-2 border border-slate-400">JK</th>
                                    <th class="px-2 py-2 border border-slate-400">TTL</th>
                                    <th class="px-2 py-2 border border-slate-400">Alamat</th>
                                    <th class="px-2 py-2 border border-slate-400 text-center">Status</th>
                                    <th class="px-2 py-2 border border-slate-400">Instansi</th>
                                    <th class="px-2 py-2 border border-slate-400">Jabatan</th>
                                    <th class="px-2 py-2 border border-slate-400 text-center">Akun</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($data as $index => $d)
                                <tr class="odd:bg-white even:bg-slate-50/50">
                                    <td class="px-2 py-2 border border-slate-300 text-center">{{ $index + 1 }}</td>
                                    <td class="px-2 py-2 border border-slate-300 font-mono text-[11px] whitespace-nowrap">{{ $d->nip }}</td>
                                    <td class="px-2 py-2 border border-slate-300 font-bold">{{ $d->nama_pegawai }}</td>
                                    <td class="px-2 py-2 border border-slate-300">{{ $d->jenis_kelamin ?? '-' }}</td>
                                    <td class="px-2 py-2 border border-slate-300">{{ $d->tempat_lahir ? $d->tempat_lahir . ', ' : '' }}{{ $d->tanggal_lahir ? \Carbon\Carbon::parse($d->tanggal_lahir)->format('d-m-Y') : '-' }}</td>
                                    <td class="px-2 py-2 border border-slate-300">{{ $d->alamat ?? '-' }}</td>
                                    <td class="px-2 py-2 border border-slate-300 text-center">{{ $d->status_kepegawaian }}</td>
                                    <td class="px-2 py-2 border border-slate-300">{{ $d->instansi->nama_instansi ?? '-' }}</td>
                                    <td class="px-2 py-2 border border-slate-300">{{ $d->jabatan }}</td>
                                    <td class="px-2 py-2 border border-slate-300 text-center">{{ $d->user ? 'Terhubung' : '-' }}</td>
                                </tr>
                                @empty
                                <tr><td colspan="10" class="p-6 text-center text-slate-500 italic border border-slate-300">Belum ada master data pegawai.</td></tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr class="bg-slate-100 font-bold">
                                    <td colspan="9" class="px-3 py-2 border border-slate-400 text-right">Jumlah Pegawai</td>
                                    <td class="px-3 py-2 border border-slate-400 text-center">{{ $data->count() }}</td>
                                </tr>
                            </tfoot>
                        </table>

                    @elseif($kategori === 'instansi')
                        <table class="w-full text-left border-collapse border border-slate-400 text-xs">
                            <thead class="bg-slate-100 text-slate-800 text-[11px] uppercase font-bold">
                                <tr>
                                    <th class="px-3 py-2 border border-slate-400 text-center w-10">No</th>
                                    <th class="px-3 py-2 border border-slate-400">Nama Instansi</th>
                                    <th class="px-3 py-2 border border-slate-400 text-center">Singkatan</th>
                                    <th class="px-3 py-2 border border-slate-400 text-center">Total Pegawai</th>
                                    <th class="px-3 py-2 border border-slate-400 text-center">Total Kasus</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($data as $index => $d)
                                <tr class="odd:bg-white even:bg-slate-50/50">
                                    <td class="px-3 py-2 border border-slate-300 text-center">{{ $index + 1 }}</td>
                                    <td class="px-3 py-2 border border-slate-300 font-bold">{{ $d->nama_instansi }}</td>
                                    <td class="px-3 py-2 border border-slate-300 text-center">{{ $d->singkatan ?? '-' }}</td>
                                    <td class="px-3 py-2 border border-slate-300 text-center font-bold">{{ $d->pegawais_count }} Orang</td>
                                    <td class="px-3 py-2 border border-slate-300 text-center font-bold">{{ $d->pengaduans_count }} Kasus</td>
                                </tr>
                                @empty
                                <tr><td colspan="5" class="p-6 text-center text-slate-500 italic border border-slate-300">Belum ada data instansi.</td></tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr class="bg-slate-100 font-bold">
                                    <td colspan="4" class="px-3 py-2 border border-slate-400 text-right">Jumlah Instansi</td>
                                    <td class="px-3 py-2 border border-slate-400 text-center">{{ $data->count() }}</td>
                                </tr>
                            </tfoot>
                        </table>

                    @elseif($kategori === 'kategori')
                        <table class="w-full text-left border-collapse border border-slate-400 text-xs">
                            <thead class="bg-slate-100 text-slate-800 text-[11px] uppercase font-bold">
                                <tr>
                                    <th class="px-3 py-2 border border-slate-400 text-center w-10">No</th>
                                    <th class="px-3 py-2 border border-slate-400">Nama Kategori Pelanggaran</th>
                                    <th class="px-3 py-2 border border-slate-400 text-center">Total Kasus</th>
                                    <th class="px-3 py-2 border border-slate-400">Rincian Status Penanganan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($data as $index => $d)
                                @php
                                    $total = $d->pengaduans->count();
                                    $selesai = $d->pengaduans->where('status', 'selesai')->count();
                                    $investigasi = $d->pengaduans->where('status', 'investigasi')->count();
                                    $ditolak = $d->pengaduans->where('status', 'ditolak')->count();
                                    $tindak_lanjut = $d->pengaduans->where('status', 'tindak_lanjut')->count();
                                    $masuk = $d->pengaduans->whereIn('status', ['masuk', 'verifikasi'])->count();
                                @endphp
                                <tr class="odd:bg-white even:bg-slate-50/50 align-top">
                                    <td class="px-3 py-2 border border-slate-300 text-center">{{ $index + 1 }}</td>
                                    <td class="px-3 py-2 border border-slate-300 font-bold">{{ $d->nama_kategori }}</td>
                                    <td class="px-3 py-2 border border-slate-300 text-center font-bold">{{ $total }} Kasus</td>
                                    <td class="px-3 py-2 border border-slate-300 leading-relaxed">
                                        - Selesai: <strong>{{ $selesai }}</strong> &bull;
                                        Menunggu Tindak Lanjut: <strong>{{ $tindak_lanjut }}</strong> &bull;
                                        Investigasi: <strong>{{ $investigasi }}</strong> &bull;
                                        Masuk: <strong>{{ $masuk }}</strong> &bull;
                                        Ditolak: <strong>{{ $ditolak }}</strong>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="4" class="p-6 text-center text-slate-500 italic border border-slate-300">Belum ada data kategori pelanggaran.</td></tr>
                                @endforelse
                            </tbody>
                            <tfoot>
                                <tr class="bg-slate-100 font-bold">
                                    <td colspan="3" class="px-3 py-2 border border-slate-400 text-right">Jumlah Kategori</td>
                                    <td class="px-3 py-2 border border-slate-400 text-center">{{ $data->count() }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    @endif
                </div>

                <!-- Blok Tanda Tangan -->
                <div class="mt-10 flex justify-end">
                    <div class="text-center text-xs sm:text-sm leading-relaxed w-64">
                        <p>Banjarmasin, {{ \Carbon\Carbon::now()->locale('id')->isoFormat('D MMMM Y') }}</p>
                        <p>Mengetahui,</p>
                        <p class="font-bold">Kepala Inspektorat Kota Banjarmasin</p>
                        <div class="h-16"></div>
                        <p class="font-bold underline">Drs. Dolly Syahbana, MM</p>
                        <p class="text-xs text-slate-600">NIP. 196606011986021009</p>
                    </div>
                </div>

            </div>
        </main>
    </div>

</body>
</html>
