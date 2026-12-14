<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Portal Investigator - Aplikasi Manajemen Pelanggaran dan Pelaporan Pegawai</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
    </style>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'bjm-dark': '#0f172a',
                        'bjm-gold': '#d97706',
                    },
                    fontFamily: { sans: ['Inter', 'sans-serif'] }
                }
            }
        }

        // Helper Filter Client-Side untuk Card Grid (Antrean Investigasi)
        function cardFilterManager(containerId, totalCards) {
            return {
                containerId: containerId,
                search: '',
                filterTingkat: '',
                filterTanggalDari: '',
                filterTanggalSampai: '',
                totalItems: totalCards,
                filteredCount: totalCards,
                get hasActiveFilter() {
                    return Boolean(
                        this.search.trim() ||
                        this.filterTingkat ||
                        this.filterTanggalDari ||
                        this.filterTanggalSampai
                    );
                },
                initCards() { this.updateCards(); },
                resetFilters() {
                    this.search = '';
                    this.filterTingkat = '';
                    this.filterTanggalDari = '';
                    this.filterTanggalSampai = '';
                    this.updateCards();
                },
                updateCards() {
                    const container = document.getElementById(this.containerId);
                    if (!container) return;
                    const cards = Array.from(container.querySelectorAll('[data-card="true"]'));
                    const s = this.search.toLowerCase().trim();
                    const tingkat = this.filterTingkat.toLowerCase();
                    const tglDari = this.filterTanggalDari;
                    const tglSampai = this.filterTanggalSampai;

                    let matched = 0;
                    cards.forEach(card => {
                        const text = card.innerText.toLowerCase();
                        const cTingkat = (card.dataset.tingkat || '').toLowerCase();
                        const cTanggal = card.dataset.tanggal || '';

                        const okSearch = !s || text.includes(s);
                        const okTingkat = !tingkat || cTingkat === tingkat;
                        const okDari = !tglDari || (cTanggal && cTanggal >= tglDari);
                        const okSampai = !tglSampai || (cTanggal && cTanggal <= tglSampai);

                        if (okSearch && okTingkat && okDari && okSampai) {
                            card.style.display = '';
                            matched++;
                        } else {
                            card.style.display = 'none';
                        }
                    });

                    this.filteredCount = matched;
                }
            };
        }

        // Helper DataTables Client-Side Manager (Riwayat Investigasi)
        function tableManager(tableId, totalRows) {
            return {
                tableId: tableId,
                search: '',
                filterStatus: '',
                filterTingkat: '',
                filterTanggalDari: '',
                filterTanggalSampai: '',
                perPage: 10,
                currentPage: 1,
                totalItems: totalRows,
                filteredCount: totalRows,
                get hasActiveFilter() {
                    return Boolean(
                        this.search.trim() ||
                        this.filterStatus ||
                        this.filterTingkat ||
                        this.filterTanggalDari ||
                        this.filterTanggalSampai
                    );
                },
                get totalPages() { return Math.ceil(this.filteredCount / this.perPage) || 1; },
                get startIndex() {
                    if (this.filteredCount === 0) return 0;
                    return (this.currentPage - 1) * this.perPage + 1;
                },
                get endIndex() { return Math.min(this.currentPage * this.perPage, this.filteredCount); },
                initTable() { this.updateTable(); },
                resetFilters() {
                    this.search = '';
                    this.filterStatus = '';
                    this.filterTingkat = '';
                    this.filterTanggalDari = '';
                    this.filterTanggalSampai = '';
                    this.currentPage = 1;
                    this.updateTable();
                },
                updateTable() {
                    const table = document.getElementById(this.tableId);
                    if (!table) return;
                    const rows = Array.from(table.querySelectorAll('tbody tr[data-row="true"]'));
                    const s = this.search.toLowerCase().trim();
                    const status = this.filterStatus.toLowerCase();
                    const tingkat = this.filterTingkat.toLowerCase();
                    const tglDari = this.filterTanggalDari;
                    const tglSampai = this.filterTanggalSampai;

                    let matchedRows = [];
                    rows.forEach(row => {
                        const text = row.innerText.toLowerCase();
                        const rStatus = (row.dataset.status || '').toLowerCase();
                        const rTingkat = (row.dataset.tingkat || '').toLowerCase();
                        const rTanggal = row.dataset.tanggal || '';

                        const okSearch = !s || text.includes(s);
                        const okStatus = !status || rStatus === status;
                        const okTingkat = !tingkat || rTingkat === tingkat;
                        const okDari = !tglDari || (rTanggal && rTanggal >= tglDari);
                        const okSampai = !tglSampai || (rTanggal && rTanggal <= tglSampai);

                        if (okSearch && okStatus && okTingkat && okDari && okSampai) {
                            matchedRows.push(row);
                        } else {
                            row.style.display = 'none';
                        }
                    });

                    this.filteredCount = matchedRows.length;
                    if (this.currentPage > this.totalPages) this.currentPage = this.totalPages || 1;
                    if (this.currentPage < 1) this.currentPage = 1;

                    const start = (this.currentPage - 1) * parseInt(this.perPage);
                    const end = start + parseInt(this.perPage);

                    matchedRows.forEach((row, idx) => {
                        if (idx >= start && idx < end) {
                            row.style.display = '';
                            const noCell = row.querySelector('.col-no');
                            if (noCell) noCell.textContent = (idx + 1);
                        } else {
                            row.style.display = 'none';
                        }
                    });

                    const emptyRow = table.querySelector('.row-empty-search');
                    if (emptyRow) {
                        emptyRow.style.display = (matchedRows.length === 0 && this.totalItems > 0) ? '' : 'none';
                    }
                },
                nextPage() { if (this.currentPage < this.totalPages) { this.currentPage++; this.updateTable(); } },
                prevPage() { if (this.currentPage > 1) { this.currentPage--; this.updateTable(); } },
                goToPage(p) { this.currentPage = p; this.updateTable(); }
            };
        }

        // Helper Sort Column on Header Click
        function sortTable(tableId, colIndex) {
            const table = document.getElementById(tableId);
            if (!table) return;
            const tbody = table.querySelector('tbody');
            const rows = Array.from(tbody.querySelectorAll('tr[data-row="true"]'));
            const currentDir = table.getAttribute('data-sort-dir') === 'asc' ? 'desc' : 'asc';
            table.setAttribute('data-sort-dir', currentDir);

            rows.sort((a, b) => {
                const cellA = a.children[colIndex] ? a.children[colIndex].innerText.trim() : '';
                const cellB = b.children[colIndex] ? b.children[colIndex].innerText.trim() : '';
                return currentDir === 'asc'
                    ? cellA.localeCompare(cellB, undefined, { numeric: true })
                    : cellB.localeCompare(cellA, undefined, { numeric: true });
            });

            rows.forEach(r => tbody.appendChild(r));
            const emptyRow = tbody.querySelector('.row-empty-search');
            if (emptyRow) tbody.appendChild(emptyRow);

            const container = table.closest('[x-data]');
            if (container && container._x_dataStack && container._x_dataStack[0]) {
                container._x_dataStack[0].updateTable();
            }
        }

        const INVESTIGATOR_TAB_STORAGE_KEY = 'investigator_active_tab';
        const INVESTIGATOR_VALID_TABS = ['beranda', 'antrean', 'riwayat'];

        function resolveInitialInvestigatorTab() {
            const params = new URLSearchParams(window.location.search);
            const urlTab = params.get('tab');
            if (urlTab && INVESTIGATOR_VALID_TABS.includes(urlTab)) {
                sessionStorage.setItem(INVESTIGATOR_TAB_STORAGE_KEY, urlTab);
                return urlTab;
            }
            const storedTab = sessionStorage.getItem(INVESTIGATOR_TAB_STORAGE_KEY);
            if (storedTab && INVESTIGATOR_VALID_TABS.includes(storedTab)) {
                return storedTab;
            }
            return 'beranda';
        }

        function investigatorDashboardState() {
            return {
                tab: resolveInitialInvestigatorTab(),
                sidebarOpen: false,
                showModalDetail: false,
                detailKasus: {
                    kode_tiket: '',
                    judul_laporan: '',
                    kategori_laporan: '',
                    tingkat_pelanggaran: '',
                    status: '',
                    pelapor: '',
                    lokasi_kejadian: '',
                    tanggal_masuk: '',
                    tanggal_selesai: '',
                    instansi: '',
                    fakta_lapangan: '',
                    pihak_terlibat: '',
                    kesimpulan: '',
                    bukti_investigasi_url: '',
                    tindak_lanjut: '',
                    pihak_penindak: '',
                    tanggal_tindak_lanjut: ''
                },
                openDetail(data) {
                    this.detailKasus = data;
                    this.showModalDetail = true;
                },
                init() {
                    this.syncUrl(this.tab);
                    window.addEventListener('popstate', () => {
                        const params = new URLSearchParams(window.location.search);
                        const t = params.get('tab');
                        this.tab = (t && INVESTIGATOR_VALID_TABS.includes(t)) ? t : 'beranda';
                        sessionStorage.setItem(INVESTIGATOR_TAB_STORAGE_KEY, this.tab);
                    });
                },
                setTab(target) {
                    if (!INVESTIGATOR_VALID_TABS.includes(target)) return;
                    this.tab = target;
                    this.sidebarOpen = false;
                    sessionStorage.setItem(INVESTIGATOR_TAB_STORAGE_KEY, target);
                    this.syncUrl(target);
                },
                syncUrl(target) {
                    const url = new URL(window.location.href);
                    if (target === 'beranda') {
                        url.searchParams.delete('tab');
                    } else {
                        url.searchParams.set('tab', target);
                    }
                    window.history.replaceState({}, '', url.toString());
                },
                clearTabSession() {
                    sessionStorage.removeItem(INVESTIGATOR_TAB_STORAGE_KEY);
                }
            };
        }
    </script>
</head>
<body class="bg-slate-50 font-sans text-slate-800 antialiased" x-data="investigatorDashboardState()">

    <!-- Mobile Sidebar Backdrop -->
    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 bg-slate-900/50 z-40 lg:hidden"></div>

    <!-- Sidebar Navigasi Investigator -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 w-64 bg-bjm-dark text-slate-300 transition-transform duration-300 z-50 lg:translate-x-0 flex flex-col shadow-xl">

        <!-- Brand Logo -->
        <div class="h-14 flex items-center gap-2.5 px-4 border-b border-slate-700/50 bg-slate-900/50">
            <img src="{{ asset('images/logo-bjm.png') }}" alt="Pemko Banjarmasin" class="w-8 h-auto">
            <div class="leading-tight">
                <span class="text-white font-bold text-sm tracking-wide block">Portal Investigator</span>
                <span class="text-bjm-gold text-[9px] uppercase font-bold tracking-widest block">Kota Banjarmasin</span>
            </div>
        </div>

        <!-- Menu Sidebar -->
        <div class="flex-1 overflow-y-auto py-5 px-3 space-y-1">

            <p class="px-3 text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2 mt-2">Menu Utama</p>
            <button @click="setTab('beranda')" :class="tab === 'beranda' ? 'bg-bjm-gold/10 text-bjm-gold border-l-4 border-bjm-gold' : 'hover:bg-slate-800 hover:text-white border-l-4 border-transparent'" class="w-full flex items-center gap-3 px-3 py-2.5 rounded-r-lg text-sm font-medium transition-colors">
                <svg class="w-5 h-5 opacity-75 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                <span>Beranda</span>
            </button>

            <p class="px-3 text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2 mt-6">Tugas Lapangan</p>
            <button @click="setTab('antrean')" :class="tab === 'antrean' ? 'bg-bjm-gold/10 text-bjm-gold border-l-4 border-bjm-gold' : 'hover:bg-slate-800 hover:text-white border-l-4 border-transparent'" class="w-full flex items-center justify-between gap-2 px-3 py-2.5 rounded-r-lg text-sm font-medium transition-colors">
                <span class="flex items-center gap-3">
                    <svg class="w-5 h-5 opacity-75 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <span>Antrean Investigasi</span>
                </span>
                @if($kasusSaya->count() > 0)
                    <span class="px-2 py-0.5 text-[10px] font-extrabold rounded-full bg-amber-500 text-white animate-pulse">{{ $kasusSaya->count() }}</span>
                @else
                    <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-slate-800 text-slate-400">0</span>
                @endif
            </button>

            <p class="px-3 text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2 mt-6">Arsip & Pemantauan</p>
            <button @click="setTab('riwayat')" :class="tab === 'riwayat' ? 'bg-bjm-gold/10 text-bjm-gold border-l-4 border-bjm-gold' : 'hover:bg-slate-800 hover:text-white border-l-4 border-transparent'" class="w-full flex items-center justify-between gap-2 px-3 py-2.5 rounded-r-lg text-sm font-medium transition-colors">
                <span class="flex items-center gap-3 text-left">
                    <svg class="w-5 h-5 opacity-75 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                    <span>Riwayat Investigasi</span>
                </span>
                <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-slate-800 text-slate-300">{{ $riwayatInvestigasi->count() }}</span>
            </button>

        </div>

        <!-- Ringkasan Tugas di Bawah Sidebar -->
        <div class="p-3 border-t border-slate-800 bg-slate-900/60">
            <div class="bg-slate-800/80 border border-slate-700/70 rounded-xl p-3 flex items-center justify-between">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Kasus Aktif Anda</p>
                    <p class="text-lg font-black text-white leading-tight mt-0.5">{{ $kasusSaya->count() }} Kasus</p>
                </div>
                <div class="p-2 rounded-lg bg-bjm-gold/20 text-amber-400 border border-amber-500/30">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
            </div>
        </div>
    </aside>

    <!-- Main Content Shell -->
    <div class="lg:ml-64 flex flex-col min-h-screen relative">

        <!-- Top Navbar -->
        <header class="h-14 bg-white shadow-sm flex items-center justify-between px-4 sm:px-6 lg:px-8 z-10 border-b border-slate-200 sticky top-0">
            <div class="flex items-center gap-3">
                <button @click="sidebarOpen = true" class="lg:hidden text-slate-500 hover:text-slate-700 focus:outline-none">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
                <div class="hidden sm:flex items-center gap-2 text-xs font-semibold text-slate-600 bg-slate-100/80 border border-slate-200 px-3 py-1.5 rounded-lg shadow-inner">
                    <span class="inline-block w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>Portal Investigator • Kota Banjarmasin</span>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <div class="text-right hidden sm:block leading-tight">
                    <p class="text-xs font-bold text-slate-800">{{ Auth::user()->name }}</p>
                    <p class="text-[10px] font-semibold text-amber-600">Investigator Lapangan</p>
                </div>
                <div class="w-8 h-8 rounded-full bg-slate-900 text-amber-400 border border-amber-500/40 flex items-center justify-center font-bold text-xs shadow-sm">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <form method="POST" action="{{ route('logout') }}" @submit="clearTabSession()" class="m-0">
                    @csrf
                    <button type="submit" class="bg-slate-100 hover:bg-red-50 text-slate-500 hover:text-red-600 p-1.5 rounded-lg transition-all" title="Keluar dari Portal">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    </button>
                </form>
            </div>
        </header>

        <!-- Hero Banner -->
        <div class="bg-gradient-to-r from-slate-950 via-bjm-dark to-slate-900 pt-8 pb-20 px-4 sm:px-6 lg:px-8 border-b-4 border-bjm-gold relative overflow-hidden">
            <div class="absolute top-0 right-0 -mt-6 -mr-6 w-48 h-48 bg-bjm-gold rounded-full blur-3xl opacity-10 pointer-events-none"></div>
            <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-amber-500/20 text-amber-400 border border-amber-500/30 text-[10px] font-bold uppercase tracking-wider mb-2">
                        <span>🕵️‍♂️</span> Ruang Kerja Audit & Investigasi Lapangan
                    </div>
                    <h1 class="text-xl sm:text-2xl font-bold text-white tracking-tight leading-snug">Manajemen Pelanggaran Dan Pelaporan Pegawai</h1>
                    <p class="text-slate-400 text-sm mt-1">Telusuri fakta lapangan secara objektif, himpun keterangan saksi dan bukti, serta susun kertas kerja kesimpulan kasus ASN.</p>
                </div>
            </div>
        </div>

        <!-- Workspace Cards & Tab Panel -->
        <div class="-mt-12 px-4 sm:px-6 lg:px-8 pb-8 relative z-20">

            @if(session('success'))
                <div class="mb-4 bg-emerald-50 border-l-4 border-emerald-500 px-4 py-2.5 rounded-r-lg shadow-sm flex items-center gap-2.5 font-bold text-emerald-800 text-xs">
                    ✅ {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 bg-red-50 border-l-4 border-red-500 px-4 py-2.5 rounded-r-lg shadow-sm flex items-center gap-2.5 font-bold text-red-800 text-xs">
                    ⚠️ {{ session('error') }}
                </div>
            @endif

            <!-- 4 KPI Cards -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                <button type="button" @click="setTab('antrean')" class="text-left bg-white rounded-xl shadow-sm hover:shadow-md hover:border-amber-300 transition border border-slate-200 p-5 sm:p-6 flex flex-col justify-between">
                    <div class="flex justify-between items-start mb-2 w-full">
                        <div>
                            <p class="text-xs font-bold text-amber-600 uppercase tracking-wider mb-1">Kasus Aktif</p>
                            <h3 class="text-2xl sm:text-3xl font-black text-slate-800">{{ $kasusSaya->count() }}</h3>
                        </div>
                        <div class="p-3 bg-amber-50 text-amber-600 rounded-lg shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                    <p class="text-xs text-slate-500 mt-2">Perlu segera ditangani.</p>
                </button>

                <button type="button" @click="setTab('antrean')" class="text-left bg-white rounded-xl shadow-sm hover:shadow-md hover:border-rose-300 transition border border-slate-200 p-5 sm:p-6 flex flex-col justify-between">
                    <div class="flex justify-between items-start mb-2 w-full">
                        <div>
                            <p class="text-xs font-bold text-rose-600 uppercase tracking-wider mb-1">Prioritas Berat</p>
                            <h3 class="text-2xl sm:text-3xl font-black text-slate-800">{{ $kasusSaya->where('tingkat_pelanggaran', 'Berat')->count() }}</h3>
                        </div>
                        <div class="p-3 bg-rose-50 text-rose-600 rounded-lg shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        </div>
                    </div>
                    <p class="text-xs text-slate-500 mt-2">Pelanggaran tingkat berat aktif.</p>
                </button>

                <button type="button" @click="setTab('riwayat')" class="text-left bg-white rounded-xl shadow-sm hover:shadow-md hover:border-cyan-300 transition border border-slate-200 p-5 sm:p-6 flex flex-col justify-between">
                    <div class="flex justify-between items-start mb-2 w-full">
                        <div>
                            <p class="text-xs font-bold text-cyan-600 uppercase tracking-wider mb-1">Proses Putusan</p>
                            <h3 class="text-2xl sm:text-3xl font-black text-slate-800">{{ $riwayatInvestigasi->where('status', 'tindak_lanjut')->count() }}</h3>
                        </div>
                        <div class="p-3 bg-cyan-50 text-cyan-600 rounded-lg shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        </div>
                    </div>
                    <p class="text-xs text-slate-500 mt-2">Menunggu tindak lanjut verifikator.</p>
                </button>

                <button type="button" @click="setTab('riwayat')" class="text-left bg-white rounded-xl shadow-sm hover:shadow-md hover:border-emerald-300 transition border border-slate-200 p-5 sm:p-6 flex flex-col justify-between">
                    <div class="flex justify-between items-start mb-2 w-full">
                        <div>
                            <p class="text-xs font-bold text-emerald-600 uppercase tracking-wider mb-1">Investigasi Selesai</p>
                            <h3 class="text-2xl sm:text-3xl font-black text-slate-800">{{ $riwayatInvestigasi->count() }}</h3>
                        </div>
                        <div class="p-3 bg-emerald-50 text-emerald-600 rounded-lg shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                    </div>
                    <p class="text-xs text-slate-500 mt-2">Total selesai ditindak: {{ $riwayatInvestigasi->where('status', 'selesai')->count() }}.</p>
                </button>
            </div>

            <!-- Main Tab Content Container -->
            <div class="mt-6 bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">

                <!-- ================================================================ -->
                <!-- TAB 0: BERANDA INVESTIGATOR -->
                <!-- ================================================================ -->
                <div x-show="tab === 'beranda'" x-cloak x-transition.opacity>
                    <div class="px-6 py-6 bg-white relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-48 h-48 bg-bjm-gold/5 rounded-full blur-2xl -mr-10 -mt-10 pointer-events-none"></div>
                        <div class="relative z-10">
                            <h2 class="text-base sm:text-lg font-bold text-slate-800 mb-1">Selamat Datang di Ruang Investigasi, {{ explode(' ', Auth::user()->name)[0] }}! 🕵️‍♂️</h2>
                            <p class="text-slate-600 text-sm mb-6 max-w-2xl leading-relaxed">
                                Anda bertugas memeriksa kebenaran laporan pelanggaran yang didisposisikan oleh Tim Verifikator, menghimpun fakta lapangan serta keterangan pihak terkait, dan menyampaikan kesimpulan objektif sebagai dasar penetapan tindak lanjut.
                            </p>

                            <!-- Aksi Cepat Tugas Prioritas -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                                <div class="bg-amber-50/70 border border-amber-200 rounded-2xl p-5 flex items-center justify-between gap-4">
                                    <div>
                                        <p class="text-xs font-extrabold uppercase tracking-wider text-amber-700">1. Antrean Investigasi Aktif</p>
                                        <p class="text-2xl font-black text-slate-900 mt-1">{{ $kasusSaya->count() }} Kasus</p>
                                        <p class="text-xs text-slate-600 mt-1">Kasus yang didisposisikan kepada Anda dan menunggu kertas kerja audit.</p>
                                    </div>
                                    <button type="button" @click="setTab('antrean')" class="shrink-0 px-4 py-2.5 bg-gradient-to-r from-bjm-gold to-amber-500 hover:from-amber-600 hover:to-amber-600 text-white rounded-xl text-xs font-bold shadow-sm transition transform hover:-translate-y-0.5">
                                        Buka Antrean &rarr;
                                    </button>
                                </div>

                                <div class="bg-emerald-50/70 border border-emerald-200 rounded-2xl p-5 flex items-center justify-between gap-4">
                                    <div>
                                        <p class="text-xs font-extrabold uppercase tracking-wider text-emerald-700">2. Riwayat Investigasi Selesai</p>
                                        <p class="text-2xl font-black text-slate-900 mt-1">{{ $riwayatInvestigasi->count() }} Kasus</p>
                                        <p class="text-xs text-slate-600 mt-1">Arsip hasil pemeriksaan lapangan yang telah Anda selesaikan.</p>
                                    </div>
                                    <button type="button" @click="setTab('riwayat')" class="shrink-0 px-4 py-2.5 bg-bjm-dark hover:bg-slate-800 text-amber-400 rounded-xl text-xs font-bold shadow-sm transition transform hover:-translate-y-0.5">
                                        Lihat Riwayat &rarr;
                                    </button>
                                </div>
                            </div>

                            <!-- Panduan Alur Kerja & Standar -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="bg-slate-50 border border-slate-200 rounded-2xl p-6 shadow-sm">
                                    <div class="flex items-center gap-3 mb-4">
                                        <div class="bg-amber-100 p-2.5 rounded-xl text-amber-700 border border-amber-200">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                        </div>
                                        <h3 class="text-base font-bold text-slate-800">Alur Kerja Investigasi</h3>
                                    </div>
                                    <ol class="space-y-2.5 text-xs text-slate-600 leading-relaxed list-decimal list-inside">
                                        <li>Buka tab <strong class="text-slate-800">Antrean Investigasi</strong> dan pelajari berkas laporan serta instruksi verifikator.</li>
                                        <li>Lakukan verifikasi lapangan, wawancara saksi/terlapor, dan dokumentasikan bukti temuan.</li>
                                        <li>Isi <strong class="text-slate-800">Kertas Kerja Investigator</strong> secara objektif lalu simpan untuk meneruskan ke tahap Tindak Lanjut.</li>
                                        <li>Pantau perkembangan putusan kasus yang telah selesai melalui tab <strong class="text-slate-800">Riwayat Investigasi</strong>.</li>
                                    </ol>
                                </div>

                                <div class="bg-slate-50 border border-slate-200 rounded-2xl p-6 shadow-sm">
                                    <div class="flex items-center gap-3 mb-4">
                                        <div class="bg-blue-100 p-2.5 rounded-xl text-blue-700 border border-blue-200">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                                        </div>
                                        <h3 class="text-base font-bold text-slate-800">Standar Objektivitas & Audit</h3>
                                    </div>
                                    <ul class="space-y-2.5 text-xs text-slate-600 leading-relaxed">
                                        <li class="flex items-start gap-2"><span class="text-amber-500 font-bold">•</span> Pastikan identitas pelapor dan isi berkas dijaga kerahasiaannya selama proses pemeriksaan.</li>
                                        <li class="flex items-start gap-2"><span class="text-amber-500 font-bold">•</span> Cantumkan fakta objektif baik jika dugaan pelanggaran terbukti maupun tidak terbukti.</li>
                                        <li class="flex items-start gap-2"><span class="text-amber-500 font-bold">•</span> Setiap penyelesaian kertas kerja tercatat otomatis dalam <strong class="text-slate-800">Log Aktivitas Audit</strong>.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ================================================================ -->
                <!-- TAB 1: ANTREAN INVESTIGASI (CARD GRID + SEARCH & FILTER) -->
                <!-- ================================================================ -->
                <div x-show="tab === 'antrean'" x-cloak x-transition.opacity
                    x-init="initCards()" x-data="cardFilterManager('grid-antrean-investigasi', {{ count($kasusSaya) }})">

                    <div class="px-6 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-white">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-amber-500 inline-block"></span>
                                <h3 class="text-lg font-bold text-slate-800">Antrean Kasus Investigasi Aktif</h3>
                            </div>
                            <p class="text-xs text-slate-500 mt-0.5">Daftar kasus yang didisposisikan kepada Anda untuk pemeriksaan lapangan dan penyusunan kertas kerja.</p>
                        </div>
                        <span class="bg-amber-50 text-amber-700 border border-amber-200 text-xs font-bold px-3 py-1.5 rounded-full w-fit">
                            Total Aktif: {{ $kasusSaya->count() }} Kasus
                        </span>
                    </div>

                    @if($kasusSaya->isEmpty())
                        <div class="py-14 px-6 text-center flex flex-col items-center justify-center">
                            <div class="w-16 h-16 bg-emerald-50 text-emerald-500 rounded-full flex items-center justify-center mb-3 border border-emerald-100">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <h4 class="text-base font-bold text-slate-800">Tidak Ada Kasus Aktif</h4>
                            <p class="text-slate-500 text-xs mt-1 max-w-sm">Belum ada tugas baru yang diserahkan dari tim Verifikasi. Seluruh antrean investigasi Anda bersih.</p>
                        </div>
                    @else
                        <!-- Baris Pencarian & Filter Card Grid -->
                        <div class="px-4 py-3 bg-slate-50/70 border-b border-slate-200 space-y-3 text-xs text-slate-600">
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2.5">
                                <input type="text" x-model="search" @input="updateCards()" placeholder="Cari kode tiket, judul, lokasi, pelapor..." class="lg:col-span-2 bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-xs focus:border-bjm-gold outline-none">
                                <select x-model="filterTingkat" @change="updateCards()" class="bg-white border border-slate-300 rounded-lg px-2.5 py-1.5 text-xs font-medium focus:border-bjm-gold outline-none">
                                    <option value="">Semua Tingkat</option>
                                    <option value="Ringan">Ringan</option>
                                    <option value="Sedang">Sedang</option>
                                    <option value="Berat">Berat</option>
                                </select>
                                <button type="button" @click="resetFilters()" :class="hasActiveFilter ? 'bg-amber-50 text-amber-700 border-amber-300 hover:bg-amber-100' : 'bg-white text-slate-700 border-slate-300 hover:bg-slate-100'" class="border rounded-lg px-3 py-1.5 text-xs font-bold transition">
                                    ↺ Reset Filter
                                </button>
                            </div>
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div class="text-xs text-slate-500 font-medium">
                                    Menampilkan <span class="font-bold text-slate-800" x-text="filteredCount"></span> dari <span class="font-bold text-slate-800" x-text="totalItems"></span> kasus aktif
                                </div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-semibold text-slate-500">Periode Masuk:</span>
                                    <input type="date" x-model="filterTanggalDari" @change="updateCards()" class="bg-white border border-slate-300 rounded px-2 py-1 text-xs focus:border-bjm-gold outline-none">
                                    <span>s/d</span>
                                    <input type="date" x-model="filterTanggalSampai" @change="updateCards()" class="bg-white border border-slate-300 rounded px-2 py-1 text-xs focus:border-bjm-gold outline-none">
                                </div>
                            </div>
                        </div>

                        <!-- Card Grid -->
                        <div class="p-6">
                            <div id="grid-antrean-investigasi" class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                                @foreach($kasusSaya as $kasus)
                                <div data-card="true"
                                    data-tingkat="{{ $kasus->tingkat_pelanggaran ?? '' }}"
                                    data-tanggal="{{ $kasus->created_at ? $kasus->created_at->format('Y-m-d') : '' }}"
                                    class="bg-gradient-to-b from-white to-slate-50 border border-slate-200 rounded-2xl overflow-hidden shadow-sm hover:shadow-lg hover:border-bjm-gold/50 transition duration-300 group flex flex-col relative">

                                    <div class="absolute top-0 right-0 mt-4 mr-4 z-10">
                                        <span class="text-[10px] font-black uppercase tracking-wider px-2.5 py-1 rounded-lg border shadow-xs
                                            {{ $kasus->tingkat_pelanggaran == 'Berat' ? 'bg-red-50 text-red-600 border-red-200' : ($kasus->tingkat_pelanggaran == 'Sedang' ? 'bg-amber-50 text-amber-600 border-amber-200' : 'bg-emerald-50 text-emerald-600 border-emerald-200') }}">
                                            {{ $kasus->tingkat_pelanggaran ?? 'Umum' }}
                                        </span>
                                    </div>

                                    <div class="p-5 border-b border-slate-100 bg-white relative">
                                        <div class="flex items-center gap-2 flex-wrap mb-2.5 pr-16">
                                            <span class="font-mono text-slate-600 text-[11px] font-bold bg-slate-100 border border-slate-200 px-2 py-0.5 rounded">
                                                #{{ $kasus->kode_tiket }}
                                            </span>
                                            @if($kasus->kategori_laporan)
                                            <span class="text-[10px] font-bold bg-amber-50 text-amber-800 border border-amber-200 px-2 py-0.5 rounded">
                                                {{ $kasus->kategori_laporan }}
                                            </span>
                                            @endif
                                        </div>
                                        <h3 class="text-base font-extrabold text-bjm-dark line-clamp-2 leading-snug group-hover:text-amber-600 transition">
                                            {{ $kasus->judul_laporan }}
                                        </h3>
                                        <p class="text-xs font-medium text-slate-500 mt-2.5 flex items-start gap-1.5">
                                            <svg class="w-4 h-4 text-amber-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                            <span class="line-clamp-2">{{ $kasus->lokasi_kejadian }}</span>
                                        </p>
                                    </div>

                                    <div class="p-5 flex-grow flex flex-col justify-between">
                                        <div class="bg-slate-100/80 p-3.5 rounded-xl border border-slate-200 mb-4 shadow-inner">
                                            <p class="text-slate-600 text-xs line-clamp-3 leading-relaxed italic">
                                                "{{ $kasus->isi_laporan }}"
                                            </p>
                                        </div>

                                        <div class="flex items-center justify-between text-[11px] font-semibold text-slate-500 mb-4">
                                            <span class="flex items-center gap-1.5">
                                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                                {{ $kasus->user->name ?? ($kasus->nama_pelapor ?: 'Anonim') }}
                                            </span>
                                            <span class="flex items-center gap-1 bg-slate-100 px-2 py-0.5 rounded border border-slate-200">
                                                <svg class="w-3 h-3 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                                {{ $kasus->created_at->format('d M Y') }}
                                            </span>
                                        </div>

                                        <a href="{{ route('investigator.show', $kasus->id) }}" class="w-full bg-bjm-gold hover:bg-amber-600 text-white text-center font-bold text-xs py-3 rounded-xl transition shadow-sm flex items-center justify-center gap-2 transform hover:-translate-y-0.5">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                            Masukkan Hasil Investigasi
                                        </a>
                                    </div>
                                </div>
                                @endforeach
                            </div>

                            <!-- Empty state saat filter Card Grid menghasilkan 0 -->
                            <div x-show="filteredCount === 0 && totalItems > 0" style="display: none;" class="py-10 text-center">
                                <p class="text-sm font-bold text-slate-700">Tidak ada kasus aktif yang cocok dengan pencarian atau filter Anda.</p>
                                <button type="button" @click="resetFilters()" class="mt-3 px-4 py-1.5 bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 rounded-lg text-xs font-bold transition">
                                    ↺ Reset Filter
                                </button>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- ================================================================ -->
                <!-- TAB 2: RIWAYAT INVESTIGASI (TABEL + SEARCH & FILTER + MODAL DETAIL) -->
                <!-- ================================================================ -->
                <div x-show="tab === 'riwayat'" x-cloak x-transition.opacity
                    x-init="initTable()" x-data="tableManager('table-riwayat-investigasi', {{ count($riwayatInvestigasi) }})">

                    <div class="px-6 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-white">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500 inline-block"></span>
                                <h3 class="text-lg font-bold text-slate-800">Riwayat Kertas Kerja Investigasi</h3>
                            </div>
                            <p class="text-xs text-slate-500 mt-0.5">Arsip seluruh kasus yang telah selesai Anda investigasi beserta perkembangan status tindak lanjutnya.</p>
                        </div>
                        <span class="bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold px-3 py-1.5 rounded-full w-fit">
                            Total Selesai: {{ $riwayatInvestigasi->count() }} Kasus
                        </span>
                    </div>

                    @if($riwayatInvestigasi->isEmpty())
                        <div class="py-12 px-6 text-center text-slate-400 text-xs">Belum ada riwayat kasus yang selesai diinvestigasi.</div>
                    @else
                        <!-- Baris Pencarian & Filter Riwayat Investigasi -->
                        <div class="px-4 py-3 bg-slate-50/70 border-b border-slate-200 space-y-3 text-xs text-slate-600">
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2.5">
                                <input type="text" x-model="search" @input="currentPage = 1; updateTable()" placeholder="Cari tiket, judul, instansi, kesimpulan..." class="lg:col-span-2 bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-xs focus:border-bjm-gold outline-none">
                                <select x-model="filterStatus" @change="currentPage = 1; updateTable()" class="bg-white border border-slate-300 rounded-lg px-2.5 py-1.5 text-xs font-medium focus:border-bjm-gold outline-none">
                                    <option value="">Semua Status</option>
                                    <option value="tindak_lanjut">Menunggu Tindak Lanjut</option>
                                    <option value="selesai">Selesai</option>
                                    <option value="ditolak">Ditolak</option>
                                </select>
                                <select x-model="filterTingkat" @change="currentPage = 1; updateTable()" class="bg-white border border-slate-300 rounded-lg px-2.5 py-1.5 text-xs font-medium focus:border-bjm-gold outline-none">
                                    <option value="">Semua Tingkat</option>
                                    <option value="Ringan">Ringan</option>
                                    <option value="Sedang">Sedang</option>
                                    <option value="Berat">Berat</option>
                                </select>
                                <button type="button" @click="resetFilters()" :class="hasActiveFilter ? 'bg-amber-50 text-amber-700 border-amber-300 hover:bg-amber-100' : 'bg-white text-slate-700 border-slate-300 hover:bg-slate-100'" class="border rounded-lg px-3 py-1.5 text-xs font-bold transition">
                                    ↺ Reset Filter
                                </button>
                            </div>
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <div class="flex items-center gap-1.5 font-medium">
                                    <span>Tampilkan</span>
                                    <select x-model="perPage" @change="currentPage = 1; updateTable()" class="bg-white border border-slate-300 rounded px-2.5 py-1 text-xs font-semibold focus:border-bjm-gold outline-none">
                                        <option value="5">5</option><option value="10">10</option><option value="25">25</option><option value="50">50</option>
                                    </select>
                                    <span>data</span>
                                </div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-semibold text-slate-500">Periode Selesai:</span>
                                    <input type="date" x-model="filterTanggalDari" @change="currentPage = 1; updateTable()" class="bg-white border border-slate-300 rounded px-2 py-1 text-xs focus:border-bjm-gold outline-none">
                                    <span>s/d</span>
                                    <input type="date" x-model="filterTanggalSampai" @change="currentPage = 1; updateTable()" class="bg-white border border-slate-300 rounded px-2 py-1 text-xs focus:border-bjm-gold outline-none">
                                </div>
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table id="table-riwayat-investigasi" class="w-full text-left border-collapse border border-slate-200">
                                <thead class="bg-slate-50 text-slate-500 text-[11px] uppercase font-bold tracking-wider border-b border-slate-200 select-none">
                                    <tr>
                                        <th class="px-3.5 py-2.5 border border-slate-200 text-center w-10">No</th>
                                        <th class="px-3.5 py-2.5 border border-slate-200 cursor-pointer hover:bg-slate-200 transition" onclick="sortTable('table-riwayat-investigasi', 1)">Kode Kasus <span class="text-slate-400">⇅</span></th>
                                        <th class="px-3.5 py-2.5 border border-slate-200 cursor-pointer hover:bg-slate-200 transition" onclick="sortTable('table-riwayat-investigasi', 2)">Tgl Selesai <span class="text-slate-400">⇅</span></th>
                                        <th class="px-3.5 py-2.5 border border-slate-200 cursor-pointer hover:bg-slate-200 transition" onclick="sortTable('table-riwayat-investigasi', 3)">Judul & Instansi <span class="text-slate-400">⇅</span></th>
                                        <th class="px-3.5 py-2.5 border border-slate-200 cursor-pointer hover:bg-slate-200 transition" onclick="sortTable('table-riwayat-investigasi', 4)">Tingkat <span class="text-slate-400">⇅</span></th>
                                        <th class="px-3.5 py-2.5 border border-slate-200 cursor-pointer hover:bg-slate-200 transition" onclick="sortTable('table-riwayat-investigasi', 5)">Kesimpulan Audit <span class="text-slate-400">⇅</span></th>
                                        <th class="px-3.5 py-2.5 border border-slate-200 cursor-pointer hover:bg-slate-200 transition" onclick="sortTable('table-riwayat-investigasi', 6)">Status Progres <span class="text-slate-400">⇅</span></th>
                                        <th class="px-3.5 py-2.5 border border-slate-200 text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="text-xs divide-y divide-slate-200">
                                    @foreach($riwayatInvestigasi as $index => $rw)
                                    <tr data-row="true"
                                        data-status="{{ $rw->status }}"
                                        data-tingkat="{{ $rw->tingkat_pelanggaran ?? '' }}"
                                        data-tanggal="{{ $rw->updated_at ? $rw->updated_at->format('Y-m-d') : '' }}"
                                        class="odd:bg-white even:bg-slate-50/60 hover:bg-amber-50/40 transition duration-150">
                                        <td class="px-3.5 py-2.5 border border-slate-200 text-center text-slate-500 font-medium col-no">{{ $index + 1 }}</td>
                                        <td class="px-3.5 py-2.5 border border-slate-200 font-mono font-bold text-slate-700 whitespace-nowrap">#{{ $rw->kode_tiket }}</td>
                                        <td class="px-3.5 py-2.5 border border-slate-200 whitespace-nowrap text-slate-600">
                                            {{ $rw->updated_at ? $rw->updated_at->format('d/m/Y') : '-' }}
                                        </td>
                                        <td class="px-3.5 py-2.5 border border-slate-200 max-w-xs">
                                            <p class="font-bold text-slate-800 leading-snug line-clamp-1" title="{{ $rw->judul_laporan }}">{{ $rw->judul_laporan }}</p>
                                            <div class="flex items-center gap-1.5 flex-wrap mt-1">
                                                @if($rw->kategori_laporan)
                                                    <span class="px-1.5 py-0.5 bg-amber-50 text-amber-800 border border-amber-200 rounded text-[10px] font-semibold">{{ $rw->kategori_laporan }}</span>
                                                @endif
                                                @if($rw->instansi)
                                                    <span class="px-1.5 py-0.5 bg-slate-100 text-slate-700 border border-slate-200 rounded text-[10px] font-medium">🏢 {{ $rw->instansi->nama_instansi }}</span>
                                                @endif
                                            </div>
                                        </td>
                                        <td class="px-3.5 py-2.5 border border-slate-200 whitespace-nowrap">
                                            @if($rw->tingkat_pelanggaran)
                                                <span class="px-2.5 py-1 text-[10px] uppercase rounded font-bold border
                                                    {{ $rw->tingkat_pelanggaran == 'Berat' ? 'bg-red-50 text-red-600 border-red-200' :
                                                    ($rw->tingkat_pelanggaran == 'Sedang' ? 'bg-amber-50 text-amber-600 border-amber-200' :
                                                    'bg-emerald-50 text-emerald-600 border-emerald-200') }}">
                                                    {{ $rw->tingkat_pelanggaran }}
                                                </span>
                                            @else
                                                <span class="text-slate-400 italic text-[10px]">-</span>
                                            @endif
                                        </td>
                                        <td class="px-3.5 py-2.5 border border-slate-200 max-w-[220px]" title="{{ $rw->kesimpulan }}">
                                            <span class="line-clamp-2 text-[11px] text-slate-600 leading-snug">{{ $rw->kesimpulan }}</span>
                                        </td>
                                        <td class="px-3.5 py-2.5 border border-slate-200 whitespace-nowrap">
                                            <span class="px-2.5 py-1 text-[10px] uppercase rounded-full font-bold border
                                                {{ $rw->status == 'selesai' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' :
                                                    ($rw->status == 'tindak_lanjut' ? 'bg-cyan-50 text-cyan-700 border-cyan-200' :
                                                    ($rw->status == 'ditolak' ? 'bg-red-50 text-red-700 border-red-200' : 'bg-blue-50 text-blue-700 border-blue-200')) }}">
                                                {{ $rw->status == 'tindak_lanjut' ? 'Menunggu Tindak Lanjut' : ucfirst($rw->status) }}
                                            </span>
                                        </td>
                                        <td class="px-3.5 py-2.5 border border-slate-200 text-center whitespace-nowrap">
                                            <button type="button"
                                                @click='openDetail({
                                                    kode_tiket: {{ json_encode($rw->kode_tiket) }},
                                                    judul_laporan: {{ json_encode($rw->judul_laporan) }},
                                                    kategori_laporan: {{ json_encode($rw->kategori_laporan ?? "-") }},
                                                    tingkat_pelanggaran: {{ json_encode($rw->tingkat_pelanggaran ?? "-") }},
                                                    status: {{ json_encode($rw->status) }},
                                                    pelapor: {{ json_encode($rw->user->name ?? ($rw->nama_pelapor ?: "Anonim")) }},
                                                    lokasi_kejadian: {{ json_encode($rw->lokasi_kejadian ?? "-") }},
                                                    tanggal_masuk: {{ json_encode($rw->created_at ? $rw->created_at->format("d M Y") : "-") }},
                                                    tanggal_selesai: {{ json_encode($rw->updated_at ? $rw->updated_at->format("d M Y") : "-") }},
                                                    instansi: {{ json_encode($rw->instansi ? $rw->instansi->nama_instansi : "-") }},
                                                    fakta_lapangan: {{ json_encode($rw->fakta_lapangan ?? "-") }},
                                                    pihak_terlibat: {{ json_encode($rw->pihak_terlibat ?? "-") }},
                                                    kesimpulan: {{ json_encode($rw->kesimpulan ?? "-") }},
                                                    bukti_investigasi_url: {{ json_encode($rw->bukti_investigasi ? asset("storage/" . $rw->bukti_investigasi) : "") }},
                                                    tindak_lanjut: {{ json_encode($rw->tindak_lanjut ?? "") }},
                                                    pihak_penindak: {{ json_encode($rw->pihak_penindak ?? "") }},
                                                    tanggal_tindak_lanjut: {{ json_encode($rw->tanggal_tindak_lanjut ? \Carbon\Carbon::parse($rw->tanggal_tindak_lanjut)->format("d M Y") : "") }}
                                                })'
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-blue-50 hover:bg-blue-600 text-blue-600 hover:text-white border border-blue-200 rounded-lg text-[11px] font-bold transition shadow-xs">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                                Detail
                                            </button>
                                        </td>
                                    </tr>
                                    @endforeach
                                    <tr class="row-empty-search" style="display: none;">
                                        <td colspan="8" class="p-8 text-center text-slate-500 border border-slate-200">
                                            Tidak ada riwayat investigasi yang sesuai dengan pencarian atau filter Anda.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination Footer -->
                        <div class="px-4 py-3 bg-slate-50 border-t border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs text-slate-600">
                            <div>
                                Menampilkan <span class="font-bold text-slate-800" x-text="startIndex"></span> sampai <span class="font-bold text-slate-800" x-text="endIndex"></span> dari <span class="font-bold text-slate-800" x-text="filteredCount"></span> data
                            </div>
                            <div class="flex items-center gap-1.5">
                                <button type="button" @click="prevPage()" :disabled="currentPage === 1" class="px-3 py-1.5 bg-white border border-slate-300 rounded-lg font-semibold hover:bg-slate-100 disabled:opacity-40 disabled:cursor-not-allowed transition">
                                    &larr; Sebelumnya
                                </button>
                                <span class="px-2.5 py-1.5 font-bold text-slate-700">
                                    Hal <span x-text="currentPage"></span> / <span x-text="totalPages"></span>
                                </span>
                                <button type="button" @click="nextPage()" :disabled="currentPage >= totalPages" class="px-3 py-1.5 bg-white border border-slate-300 rounded-lg font-semibold hover:bg-slate-100 disabled:opacity-40 disabled:cursor-not-allowed transition">
                                    Berikutnya &rarr;
                                </button>
                            </div>
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </div>

    <!-- ================================================================ -->
    <!-- MODAL DETAIL RIWAYAT INVESTIGASI (READ-ONLY) -->
    <!-- ================================================================ -->
    <div x-show="showModalDetail" x-cloak class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-sm" @keydown.escape.window="showModalDetail = false">
        <div @click.away="showModalDetail = false" class="bg-white rounded-2xl shadow-2xl border border-slate-200 w-full max-w-2xl max-h-[90vh] overflow-hidden flex flex-col">
            <div class="px-6 py-4 bg-bjm-dark text-white border-b-4 border-bjm-gold flex items-center justify-between">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-widest text-amber-400">Arsip Kertas Kerja Investigasi (Read-Only)</p>
                    <h3 class="text-base font-bold mt-0.5">Kasus <span class="font-mono text-amber-400" x-text="'#' + detailKasus.kode_tiket"></span></h3>
                </div>
                <button type="button" @click="showModalDetail = false" class="text-slate-400 hover:text-white p-1.5 rounded-lg hover:bg-white/10 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div class="p-6 overflow-y-auto space-y-5 text-xs">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 bg-slate-50 border border-slate-200 rounded-xl p-4">
                    <div>
                        <p class="text-[10px] font-bold uppercase text-slate-400">Judul Laporan</p>
                        <p class="font-bold text-slate-800 mt-0.5" x-text="detailKasus.judul_laporan"></p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold uppercase text-slate-400">Instansi Terlapor</p>
                        <p class="font-semibold text-slate-700 mt-0.5" x-text="detailKasus.instansi"></p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold uppercase text-slate-400">Kategori & Tingkat</p>
                        <p class="font-semibold text-slate-700 mt-0.5"><span x-text="detailKasus.kategori_laporan"></span> • <span class="font-bold text-amber-700" x-text="detailKasus.tingkat_pelanggaran"></span></p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold uppercase text-slate-400">Tanggal Masuk / Selesai Audit</p>
                        <p class="font-semibold text-slate-700 mt-0.5"><span x-text="detailKasus.tanggal_masuk"></span> / <span x-text="detailKasus.tanggal_selesai"></span></p>
                    </div>
                    <div class="sm:col-span-2">
                        <p class="text-[10px] font-bold uppercase text-slate-400">Lokasi Kejadian</p>
                        <p class="font-medium text-slate-700 mt-0.5" x-text="detailKasus.lokasi_kejadian"></p>
                    </div>
                </div>

                <div class="space-y-3">
                    <div>
                        <p class="text-[11px] font-extrabold uppercase text-slate-500 mb-1">1. Fakta Objektif Lapangan</p>
                        <div class="bg-slate-50 border border-slate-200 rounded-xl p-3.5 text-slate-700 leading-relaxed whitespace-pre-line" x-text="detailKasus.fakta_lapangan"></div>
                    </div>

                    <div>
                        <p class="text-[11px] font-extrabold uppercase text-slate-500 mb-1">2. Pihak Terkait / Saksi</p>
                        <div class="bg-slate-50 border border-slate-200 rounded-xl p-3.5 text-slate-700 leading-relaxed whitespace-pre-line" x-text="detailKasus.pihak_terlibat"></div>
                    </div>

                    <div>
                        <p class="text-[11px] font-extrabold uppercase text-slate-500 mb-1">3. Kesimpulan & Rekomendasi</p>
                        <div class="bg-amber-50/70 border border-amber-200 rounded-xl p-3.5 text-slate-800 font-medium leading-relaxed whitespace-pre-line" x-text="detailKasus.kesimpulan"></div>
                    </div>

                    <template x-if="detailKasus.bukti_investigasi_url">
                        <div>
                            <p class="text-[11px] font-extrabold uppercase text-slate-500 mb-1">4. Lampiran Bukti Investigasi</p>
                            <a :href="detailKasus.bukti_investigasi_url" target="_blank" class="inline-flex items-center gap-2 px-3.5 py-2 bg-blue-50 hover:bg-blue-600 text-blue-700 hover:text-white border border-blue-200 rounded-lg font-bold transition">
                                📎 Buka Lampiran Bukti Temuan
                            </a>
                        </div>
                    </template>

                    <template x-if="detailKasus.tindak_lanjut">
                        <div class="bg-emerald-50/70 border border-emerald-200 rounded-xl p-4 space-y-1.5">
                            <p class="text-[11px] font-extrabold uppercase text-emerald-700">Keputusan Tindak Lanjut Final</p>
                            <p class="text-slate-700 font-medium whitespace-pre-line" x-text="detailKasus.tindak_lanjut"></p>
                            <p class="text-[11px] text-emerald-700 font-semibold pt-1">
                                Penindak: <span x-text="detailKasus.pihak_penindak || '-'"></span> • Tanggal: <span x-text="detailKasus.tanggal_tindak_lanjut || '-'"></span>
                            </p>
                        </div>
                    </template>
                </div>
            </div>

            <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-200 flex justify-end">
                <button type="button" @click="showModalDetail = false" class="px-4 py-2 bg-bjm-dark hover:bg-slate-800 text-white rounded-lg text-xs font-bold transition">
                    Tutup
                </button>
            </div>
        </div>
    </div>

</body>
</html>
