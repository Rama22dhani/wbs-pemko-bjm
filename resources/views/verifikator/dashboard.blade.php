<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Portal Verifikator - Aplikasi Manajemen Pelanggaran dan Pelaporan Pegawai Pemerintah Kota Banjarmasin</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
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

        // Helper Grafik Beranda (Chart.js)
        function berandaChartsManager(payload, trendCanvasId, statusCanvasId) {
            let trendChart = null;
            let statusChart = null;

            return {
                selectedYear: String(payload.default_tahun),
                daftarTahun: payload.daftar_tahun || [],
                bulanLabels: payload.bulan_labels || [],
                trenPerTahun: payload.tren_per_tahun || {},
                distribusi: payload.distribusi || [],
                totalSemua: (payload.kpi && payload.kpi.total) ? payload.kpi.total : 0,
                get totalTahunMasuk() {
                    const bucket = this.trenPerTahun[this.selectedYear];
                    return bucket ? bucket.masuk.reduce((a, b) => a + b, 0) : 0;
                },
                get totalTahunSelesai() {
                    const bucket = this.trenPerTahun[this.selectedYear];
                    return bucket ? bucket.selesai.reduce((a, b) => a + b, 0) : 0;
                },
                initCharts() {
                    this.$nextTick(() => {
                        this.renderTrendChart();
                        this.renderStatusChart();
                    });
                },
                renderTrendChart() {
                    const canvas = document.getElementById(trendCanvasId);
                    if (!canvas || typeof Chart === 'undefined') return;
                    const bucket = this.trenPerTahun[this.selectedYear] || {
                        masuk: Array(12).fill(0),
                        selesai: Array(12).fill(0)
                    };

                    if (trendChart) {
                        trendChart.data.datasets[0].data = bucket.masuk;
                        trendChart.data.datasets[1].data = bucket.selesai;
                        trendChart.update();
                        return;
                    }

                    const ctx = canvas.getContext('2d');
                    trendChart = new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: this.bulanLabels,
                            datasets: [
                                {
                                    label: 'Pengaduan Masuk',
                                    data: bucket.masuk,
                                    borderColor: '#d97706',
                                    backgroundColor: 'rgba(217, 119, 6, 0.14)',
                                    borderWidth: 2.5,
                                    pointRadius: 3.5,
                                    pointHoverRadius: 5,
                                    pointBackgroundColor: '#d97706',
                                    fill: true,
                                    tension: 0.35
                                },
                                {
                                    label: 'Kasus Selesai',
                                    data: bucket.selesai,
                                    borderColor: '#10b981',
                                    backgroundColor: 'rgba(16, 185, 129, 0.10)',
                                    borderWidth: 2.5,
                                    pointRadius: 3.5,
                                    pointHoverRadius: 5,
                                    pointBackgroundColor: '#10b981',
                                    fill: true,
                                    tension: 0.35
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            interaction: { mode: 'index', intersect: false },
                            plugins: {
                                legend: {
                                    position: 'bottom',
                                    labels: { usePointStyle: true, boxWidth: 8, font: { size: 11, family: 'Inter' } }
                                },
                                tooltip: {
                                    backgroundColor: '#0f172a',
                                    titleFont: { size: 12, family: 'Inter' },
                                    bodyFont: { size: 11, family: 'Inter' },
                                    padding: 10,
                                    cornerRadius: 8
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    ticks: { precision: 0, stepSize: 1, font: { size: 11 } },
                                    grid: { color: '#f1f5f9' }
                                },
                                x: {
                                    ticks: { font: { size: 11 } },
                                    grid: { display: false }
                                }
                            }
                        }
                    });
                },
                renderStatusChart() {
                    const canvas = document.getElementById(statusCanvasId);
                    if (!canvas || typeof Chart === 'undefined') return;
                    if (statusChart) {
                        statusChart.resize();
                        return;
                    }

                    const hasData = this.totalSemua > 0;
                    const labels = hasData ? this.distribusi.map(d => d.label) : ['Belum Ada Data'];
                    const values = hasData ? this.distribusi.map(d => d.count) : [1];
                    const colors = hasData ? this.distribusi.map(d => d.color) : ['#e2e8f0'];

                    statusChart = new Chart(canvas.getContext('2d'), {
                        type: 'doughnut',
                        data: {
                            labels: labels,
                            datasets: [{
                                data: values,
                                backgroundColor: colors,
                                borderWidth: 2,
                                borderColor: '#ffffff',
                                hoverOffset: hasData ? 5 : 0
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            cutout: '66%',
                            plugins: {
                                legend: { display: false },
                                tooltip: {
                                    enabled: hasData,
                                    backgroundColor: '#0f172a',
                                    padding: 10,
                                    cornerRadius: 8,
                                    callbacks: {
                                        label: (ctx) => {
                                            const item = this.distribusi[ctx.dataIndex];
                                            return ` ${item.label}: ${item.count} kasus (${item.persen}%)`;
                                        }
                                    }
                                }
                            }
                        }
                    });
                },
                onYearChange() {
                    this.renderTrendChart();
                },
                resizeCharts() {
                    this.$nextTick(() => {
                        if (!trendChart || !statusChart) {
                            this.renderTrendChart();
                            this.renderStatusChart();
                        } else {
                            trendChart.resize();
                            statusChart.resize();
                        }
                    });
                }
            };
        }

        // Helper DataTables Client-Side Manager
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

        // Helper Persistensi Tab Aktif Verifikator (URL Query ?tab=... + fallback sessionStorage)
        const VERIFIKATOR_TAB_STORAGE_KEY = 'wbs_verifikator_active_tab';
        const VERIFIKATOR_VALID_TABS = ['beranda', 'verifikasi', 'tindak_lanjut', 'riwayat'];

        function resolveInitialVerifikatorTab() {
            const params = new URLSearchParams(window.location.search);
            const urlTab = params.get('tab');
            if (urlTab && VERIFIKATOR_VALID_TABS.includes(urlTab)) {
                sessionStorage.setItem(VERIFIKATOR_TAB_STORAGE_KEY, urlTab);
                return urlTab;
            }
            const savedTab = sessionStorage.getItem(VERIFIKATOR_TAB_STORAGE_KEY);
            if (savedTab && VERIFIKATOR_VALID_TABS.includes(savedTab)) {
                return savedTab;
            }
            return 'beranda';
        }

        function verifikatorDashboardState() {
            return {
                tab: resolveInitialVerifikatorTab(),
                sidebarOpen: false,
                showModalVerifikasi: false,
                formVerif: {
                    id: '',
                    judul: '',
                    pelapor: '',
                    keputusan: 'terima',
                    tingkat_pelanggaran: '',
                    investigator_id: '',
                    catatan_verifikator: ''
                },
                init() {
                    this.syncUrl(this.tab);
                    window.addEventListener('popstate', () => {
                        const params = new URLSearchParams(window.location.search);
                        const t = params.get('tab');
                        this.tab = (t && VERIFIKATOR_VALID_TABS.includes(t)) ? t : 'beranda';
                        sessionStorage.setItem(VERIFIKATOR_TAB_STORAGE_KEY, this.tab);
                    });
                },
                setTab(target) {
                    if (!VERIFIKATOR_VALID_TABS.includes(target)) return;
                    this.tab = target;
                    this.sidebarOpen = false;
                    sessionStorage.setItem(VERIFIKATOR_TAB_STORAGE_KEY, target);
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
                    sessionStorage.removeItem(VERIFIKATOR_TAB_STORAGE_KEY);
                }
            };
        }
    </script>
</head>
<body class="bg-slate-50 font-sans text-slate-800 antialiased" x-data="verifikatorDashboardState()">

    <!-- Mobile Sidebar Backdrop -->
    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false" class="fixed inset-0 bg-slate-900/50 z-40 lg:hidden"></div>

    <!-- Sidebar Navigasi Verifikator -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 w-64 bg-bjm-dark text-slate-300 transition-transform duration-300 z-50 lg:translate-x-0 flex flex-col shadow-xl">

        <!-- Brand Logo -->
        <div class="h-14 flex items-center gap-2.5 px-4 border-b border-slate-700/50 bg-slate-900/50">
            <img src="{{ asset('images/logo-bjm.png') }}" alt="Pemko Banjarmasin" class="w-8 h-auto">
            <div class="leading-tight">
                <span class="text-white font-bold text-sm tracking-wide block">Portal Verifikator</span>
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

            <p class="px-3 text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2 mt-6">Tugas Verifikasi</p>
            <button @click="setTab('verifikasi')" :class="tab === 'verifikasi' ? 'bg-bjm-gold/10 text-bjm-gold border-l-4 border-bjm-gold' : 'hover:bg-slate-800 hover:text-white border-l-4 border-transparent'" class="w-full flex items-center justify-between gap-2 px-3 py-2.5 rounded-r-lg text-sm font-medium transition-colors">
                <span class="flex items-center gap-3">
                    <svg class="w-5 h-5 opacity-75 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>Antrean Verifikasi</span>
                </span>
                @if($kasusMasuk->count() > 0)
                    <span class="px-2 py-0.5 text-[10px] font-extrabold rounded-full bg-amber-500 text-white">{{ $kasusMasuk->count() }}</span>
                @else
                    <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-slate-800 text-slate-400">0</span>
                @endif
            </button>

            <button @click="setTab('tindak_lanjut')" :class="tab === 'tindak_lanjut' ? 'bg-bjm-gold/10 text-bjm-gold border-l-4 border-bjm-gold' : 'hover:bg-slate-800 hover:text-white border-l-4 border-transparent'" class="w-full flex items-center justify-between gap-2 px-3 py-2.5 rounded-r-lg text-sm font-medium transition-colors">
                <span class="flex items-center gap-3">
                    <svg class="w-5 h-5 opacity-75 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path></svg>
                    <span>Input Tindak Lanjut</span>
                </span>
                @if($kasusPerluTindakLanjut->count() > 0)
                    <span class="px-2 py-0.5 text-[10px] font-extrabold rounded-full bg-red-500 text-white animate-pulse">{{ $kasusPerluTindakLanjut->count() }}</span>
                @else
                    <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-slate-800 text-slate-400">0</span>
                @endif
            </button>

            <p class="px-3 text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2 mt-6">Arsip & Pemantauan</p>
            <button @click="setTab('riwayat')" :class="tab === 'riwayat' ? 'bg-bjm-gold/10 text-bjm-gold border-l-4 border-bjm-gold' : 'hover:bg-slate-800 hover:text-white border-l-4 border-transparent'" class="w-full flex items-center justify-between gap-2 px-3 py-2.5 rounded-r-lg text-sm font-medium transition-colors">
                <span class="flex items-center gap-3 text-left">
                    <svg class="w-5 h-5 opacity-75 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                    <span>Data Kasus Terverifikasi</span>
                </span>
                <span class="px-2 py-0.5 text-[10px] font-bold rounded-full bg-slate-800 text-slate-300">{{ $dataKasus->count() }}</span>
            </button>

        </div>

        <!-- Ringkasan Tugas di Bawah Sidebar -->
        <div class="p-3 border-t border-slate-800 bg-slate-900/60">
            <div class="bg-slate-800/80 border border-slate-700/70 rounded-xl p-3 flex items-center justify-between">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Tugas Menunggu</p>
                    <p class="text-lg font-black text-white leading-tight mt-0.5">{{ $kasusMasuk->count() + $kasusPerluTindakLanjut->count() }} Kasus</p>
                </div>
                <div class="p-2 rounded-lg bg-bjm-gold/20 text-amber-400 border border-amber-500/30">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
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
                    <span>Portal Verifikator • Kota Banjarmasin</span>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <div class="text-right hidden sm:block leading-tight">
                    <p class="text-xs font-bold text-slate-800">{{ Auth::user()->name }}</p>
                    <p class="text-[10px] font-semibold text-amber-600">Tim Verifikator Kasus</p>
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
                        <span>🛡️</span> Meja Kerja Pengawasan & Verifikasi
                    </div>
                    <h1 class="text-xl sm:text-2xl font-bold text-white tracking-tight leading-snug">Manajemen Pelanggaran Dan Pelaporan Pegawai</h1>
                    <p class="text-slate-400 text-sm mt-1">Saring kelayakan pengaduan masuk, disposisikan ke tim investigator, serta tetapkan putusan sanksi akhir kasus ASN.</p>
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
                <button type="button" @click="setTab('verifikasi')" class="text-left bg-white rounded-xl shadow-sm hover:shadow-md hover:border-amber-300 transition border border-slate-200 p-5 sm:p-6 flex flex-col justify-between">
                    <div class="flex justify-between items-start mb-2 w-full">
                        <div>
                            <p class="text-xs font-bold text-amber-600 uppercase tracking-wider mb-1">Antrean Verifikasi</p>
                            <h3 class="text-2xl sm:text-3xl font-black text-slate-800">{{ $kasusMasuk->count() }}</h3>
                        </div>
                        <div class="p-3 bg-amber-50 text-amber-600 rounded-lg shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                    <p class="text-xs text-slate-500 mt-2">Menunggu penyaringan awal.</p>
                </button>

                <button type="button" @click="setTab('tindak_lanjut')" class="text-left bg-white rounded-xl shadow-sm hover:shadow-md hover:border-rose-300 transition border border-slate-200 p-5 sm:p-6 flex flex-col justify-between">
                    <div class="flex justify-between items-start mb-2 w-full">
                        <div>
                            <p class="text-xs font-bold text-rose-600 uppercase tracking-wider mb-1">Input Tindak Lanjut</p>
                            <h3 class="text-2xl sm:text-3xl font-black text-slate-800">{{ $kasusPerluTindakLanjut->count() }}</h3>
                        </div>
                        <div class="p-3 bg-rose-50 text-rose-600 rounded-lg shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path></svg>
                        </div>
                    </div>
                    <p class="text-xs text-slate-500 mt-2">Menunggu putusan sanksi.</p>
                </button>

                <button type="button" @click="setTab('riwayat')" class="text-left bg-white rounded-xl shadow-sm hover:shadow-md hover:border-blue-300 transition border border-slate-200 p-5 sm:p-6 flex flex-col justify-between">
                    <div class="flex justify-between items-start mb-2 w-full">
                        <div>
                            <p class="text-xs font-bold text-blue-600 uppercase tracking-wider mb-1">Proses Investigasi</p>
                            <h3 class="text-2xl sm:text-3xl font-black text-slate-800">{{ $dataKasus->where('status', 'investigasi')->count() }}</h3>
                        </div>
                        <div class="p-3 bg-blue-50 text-blue-600 rounded-lg shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                    </div>
                    <p class="text-xs text-slate-500 mt-2">Sedang diaudit investigator.</p>
                </button>

                <button type="button" @click="setTab('riwayat')" class="text-left bg-white rounded-xl shadow-sm hover:shadow-md hover:border-emerald-300 transition border border-slate-200 p-5 sm:p-6 flex flex-col justify-between">
                    <div class="flex justify-between items-start mb-2 w-full">
                        <div>
                            <p class="text-xs font-bold text-emerald-600 uppercase tracking-wider mb-1">Selesai Ditindak</p>
                            <h3 class="text-2xl sm:text-3xl font-black text-slate-800">{{ $dataKasus->where('status', 'selesai')->count() }}</h3>
                        </div>
                        <div class="p-3 bg-emerald-50 text-emerald-600 rounded-lg shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                    </div>
                    <p class="text-xs text-slate-500 mt-2">Total terverifikasi: {{ $dataKasus->count() }}.</p>
                </button>
            </div>

            <!-- Main Tab Content Container -->
            <div class="mt-6 bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">

                <!-- ================================================================ -->
                <!-- TAB 0: BERANDA VERIFIKATOR -->
                <!-- ================================================================ -->
                <div x-show="tab === 'beranda'" x-cloak x-transition.opacity
                    x-data="berandaChartsManager(@js($grafikBeranda), 'verifikatorTrendChart', 'verifikatorStatusChart')"
                    x-init="initCharts(); $watch('tab', val => { if (val === 'beranda') resizeCharts(); })">
                    <div class="px-6 py-5 bg-white relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-48 h-48 bg-bjm-gold/5 rounded-full blur-2xl -mr-10 -mt-10 pointer-events-none"></div>
                        <div class="relative z-10">
                            <div class="mb-4">
                                <h2 class="text-base sm:text-lg font-bold text-slate-800">Selamat Datang di Meja Kerja Verifikator, {{ explode(' ', Auth::user()->name)[0] }}! 👋</h2>
                                <p class="text-slate-500 text-xs sm:text-sm mt-0.5">Saring pengaduan masuk, disposisikan ke investigator, dan tetapkan putusan sanksi akhir.</p>
                            </div>

                            <!-- Grid Utama: Kiri (2 Kartu Aksi Bertumpuk) | Kanan (2 Grafik Pemantauan) -->
                            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
                                <!-- KOLOM KIRI: TUGAS PRIORITAS BERTUMPUK -->
                                <div class="lg:col-span-4 flex flex-col gap-4">
                                    <div class="bg-amber-50/70 border border-amber-200 rounded-2xl p-5 flex flex-col justify-between gap-4 flex-1">
                                        <div>
                                            <p class="text-xs font-extrabold uppercase tracking-wider text-amber-700">1. Antrean Verifikasi Masuk</p>
                                            <p class="text-2xl font-black text-slate-900 mt-1">{{ $kasusMasuk->count() }} Kasus</p>
                                            <p class="text-xs text-slate-600 mt-1">Laporan baru menunggu keputusan terima/tolak &amp; disposisi.</p>
                                        </div>
                                        <button type="button" @click="setTab('verifikasi')" class="w-full px-4 py-2.5 bg-gradient-to-r from-bjm-gold to-amber-500 hover:from-amber-600 hover:to-amber-600 text-white rounded-xl text-xs font-bold shadow-sm transition transform hover:-translate-y-0.5">
                                            Buka Antrean &rarr;
                                        </button>
                                    </div>

                                    <div class="bg-rose-50/70 border border-rose-200 rounded-2xl p-5 flex flex-col justify-between gap-4 flex-1">
                                        <div>
                                            <p class="text-xs font-extrabold uppercase tracking-wider text-rose-700">2. Menunggu Putusan Sanksi</p>
                                            <p class="text-2xl font-black text-slate-900 mt-1">{{ $kasusPerluTindakLanjut->count() }} Kasus</p>
                                            <p class="text-xs text-slate-600 mt-1">Kertas kerja investigasi selesai dan siap ditetapkan tindak lanjutnya.</p>
                                        </div>
                                        <button type="button" @click="setTab('tindak_lanjut')" class="w-full px-4 py-2.5 bg-bjm-dark hover:bg-slate-800 text-amber-400 rounded-xl text-xs font-bold shadow-sm transition transform hover:-translate-y-0.5">
                                            Input Putusan &rarr;
                                        </button>
                                    </div>
                                </div>

                                <!-- KOLOM KANAN: GRAFIK TREN BULANAN & DISTRIBUSI STATUS -->
                                <div class="lg:col-span-8 grid grid-cols-1 xl:grid-cols-12 gap-4 items-stretch">
                                    <!-- Grafik 1: Tren Pengaduan Bulanan -->
                                    <div class="xl:col-span-7 bg-white border border-slate-200 rounded-2xl p-5 shadow-xs flex flex-col">
                                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-3">
                                            <div>
                                                <h3 class="text-sm font-bold text-slate-800">Tren Pengaduan Bulanan</h3>
                                                <p class="text-[11px] text-slate-500">
                                                    Masuk: <strong class="text-amber-600" x-text="totalTahunMasuk"></strong> &bull; Selesai: <strong class="text-emerald-600" x-text="totalTahunSelesai"></strong>
                                                </p>
                                            </div>
                                            <div class="flex items-center gap-1.5 shrink-0">
                                                <label for="verif-chart-year" class="text-[11px] font-bold text-slate-500">Tahun:</label>
                                                <select id="verif-chart-year" x-model="selectedYear" @change="onYearChange()" class="bg-slate-50 border border-slate-300 rounded-lg px-2 py-1 text-xs font-bold text-slate-700 focus:border-bjm-gold outline-none">
                                                    @foreach($grafikBeranda['daftar_tahun'] as $th)
                                                        <option value="{{ $th }}">{{ $th }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="relative flex-1 min-h-[250px]">
                                            <canvas id="verifikatorTrendChart"></canvas>
                                        </div>
                                    </div>

                                    <!-- Grafik 2: Distribusi Status Kasus -->
                                    <div class="xl:col-span-5 bg-white border border-slate-200 rounded-2xl p-5 shadow-xs flex flex-col justify-between">
                                        <div class="flex items-center justify-between gap-2 mb-3">
                                            <div>
                                                <h3 class="text-sm font-bold text-slate-800">Distribusi Status</h3>
                                                <p class="text-[11px] text-slate-500">Proporsi seluruh kasus.</p>
                                            </div>
                                            <span class="px-2 py-0.5 bg-slate-100 text-slate-700 rounded-full text-[10px] font-bold border border-slate-200 shrink-0">
                                                {{ $grafikBeranda['kpi']['total'] }} Total
                                            </span>
                                        </div>
                                        <div class="relative h-40 my-2 flex items-center justify-center">
                                            <canvas id="verifikatorStatusChart"></canvas>
                                            <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                                                <span class="text-xl font-black text-slate-800 leading-none">{{ $grafikBeranda['kpi']['total'] }}</span>
                                                <span class="text-[9px] font-semibold text-slate-400 uppercase mt-0.5">Kasus</span>
                                            </div>
                                        </div>
                                        <div class="space-y-1.5 text-[11px] mt-2">
                                            @foreach($grafikBeranda['distribusi'] as $item)
                                            <div class="flex items-center justify-between gap-2">
                                                <div class="flex items-center gap-1.5 min-w-0">
                                                    <span class="w-2 h-2 rounded-full shrink-0 {{ $item['dot'] }}"></span>
                                                    <span class="text-slate-600 truncate">{{ $item['label'] }}</span>
                                                </div>
                                                <div class="flex items-center gap-1 shrink-0 font-semibold text-slate-800">
                                                    <span>{{ $item['count'] }}</span>
                                                    <span class="text-[10px] text-slate-400 font-normal">({{ number_format($item['persen'], 1, ',', '.') }}%)</span>
                                                </div>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ================================================================ -->
                <!-- TAB 1: ANTREAN VERIFIKASI -->
                <!-- ================================================================ -->
                <div x-show="tab === 'verifikasi'" x-cloak x-transition.opacity
                    x-init="initTable()" x-data="tableManager('table-verifikasi', {{ count($kasusMasuk) }})">

                    <div class="px-6 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-white">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-amber-500 inline-block"></span>
                                <h3 class="text-lg font-bold text-slate-800">Antrean Verifikasi Laporan Masuk</h3>
                            </div>
                            <p class="text-xs text-slate-500 mt-0.5">Periksa kelengkapan berkas pengaduan awal sebelum didisposisikan ke Investigator.</p>
                        </div>
                        <span class="bg-amber-50 text-amber-700 border border-amber-200 text-xs font-bold px-3 py-1.5 rounded-full w-fit">
                            Total Antrean: {{ $kasusMasuk->count() }} Kasus
                        </span>
                    </div>

                    @if($kasusMasuk->isEmpty())
                        <div class="py-12 px-6 text-center flex flex-col items-center justify-center">
                            <div class="w-14 h-14 bg-emerald-50 text-emerald-500 rounded-full flex items-center justify-center mb-3">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            </div>
                            <h4 class="text-base font-bold text-slate-800">Semua Laporan Selesai Diverifikasi!</h4>
                            <p class="text-slate-500 text-xs mt-1 max-w-sm">Saat ini tidak ada laporan baru yang membutuhkan verifikasi. Antrean Anda bersih.</p>
                        </div>
                    @else
                        <!-- Baris Pencarian & Filter Antrean Verifikasi -->
                        <div class="px-4 py-3 bg-slate-50/70 border-b border-slate-200 space-y-3 text-xs text-slate-600">
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2.5">
                                <input type="text" x-model="search" @input="currentPage = 1; updateTable()" placeholder="Cari tiket, pelapor, kategori, lokasi, judul..." class="lg:col-span-3 bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-xs focus:border-bjm-gold outline-none">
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
                                    <span class="font-semibold text-slate-500">Periode Masuk:</span>
                                    <input type="date" x-model="filterTanggalDari" @change="currentPage = 1; updateTable()" class="bg-white border border-slate-300 rounded px-2 py-1 text-xs focus:border-bjm-gold outline-none">
                                    <span>s/d</span>
                                    <input type="date" x-model="filterTanggalSampai" @change="currentPage = 1; updateTable()" class="bg-white border border-slate-300 rounded px-2 py-1 text-xs focus:border-bjm-gold outline-none">
                                </div>
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table id="table-verifikasi" class="w-full text-left border-collapse border border-slate-200">
                                <thead class="bg-slate-50 text-slate-500 text-[11px] uppercase font-bold tracking-wider border-b border-slate-200 select-none">
                                    <tr>
                                        <th class="px-3.5 py-2.5 border border-slate-200 text-center w-10">No</th>
                                        <th class="px-3.5 py-2.5 border border-slate-200 cursor-pointer hover:bg-slate-200 transition" onclick="sortTable('table-verifikasi', 1)">Kode Kasus <span class="text-slate-400">⇅</span></th>
                                        <th class="px-3.5 py-2.5 border border-slate-200 cursor-pointer hover:bg-slate-200 transition" onclick="sortTable('table-verifikasi', 2)">Tgl Kejadian & Masuk <span class="text-slate-400">⇅</span></th>
                                        <th class="px-3.5 py-2.5 border border-slate-200 cursor-pointer hover:bg-slate-200 transition" onclick="sortTable('table-verifikasi', 3)">Identitas Pelapor <span class="text-slate-400">⇅</span></th>
                                        <th class="px-3.5 py-2.5 border border-slate-200 cursor-pointer hover:bg-slate-200 transition" onclick="sortTable('table-verifikasi', 4)">Kategori <span class="text-slate-400">⇅</span></th>
                                        <th class="px-3.5 py-2.5 border border-slate-200 cursor-pointer hover:bg-slate-200 transition" onclick="sortTable('table-verifikasi', 5)">Lokasi Kejadian <span class="text-slate-400">⇅</span></th>
                                        <th class="px-3.5 py-2.5 border border-slate-200 cursor-pointer hover:bg-slate-200 transition" onclick="sortTable('table-verifikasi', 6)">Uraian Laporan <span class="text-slate-400">⇅</span></th>
                                        <th class="px-3.5 py-2.5 border border-slate-200">Lampiran Bukti</th>
                                        <th class="px-3.5 py-2.5 border border-slate-200 text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="text-xs divide-y divide-slate-200">
                                    @foreach($kasusMasuk as $index => $km)
                                    <tr data-row="true"
                                        data-status="{{ $km->status }}"
                                        data-tingkat="{{ $km->tingkat_pelanggaran ?? '' }}"
                                        data-tanggal="{{ $km->created_at ? $km->created_at->format('Y-m-d') : '' }}"
                                        class="odd:bg-white even:bg-slate-50/60 hover:bg-amber-50/40 transition duration-150">
                                        <td class="px-3.5 py-2.5 border border-slate-200 text-center text-slate-500 font-medium col-no">{{ $index + 1 }}</td>
                                        <td class="px-3.5 py-2.5 border border-slate-200 font-mono font-bold text-slate-700 whitespace-nowrap">#{{ $km->kode_tiket }}</td>
                                        <td class="px-3.5 py-2.5 border border-slate-200 whitespace-nowrap">
                                            <span class="font-bold text-slate-800 block">{{ $km->created_at->format('d/m/Y') }}</span>
                                            <span class="text-[10px] text-slate-500">Kejadian: {{ $km->tanggal_kejadian ? \Carbon\Carbon::parse($km->tanggal_kejadian)->format('d/m/Y') : '-' }}</span>
                                        </td>
                                        <td class="px-3.5 py-2.5 border border-slate-200 whitespace-nowrap">
                                            @if($km->user_id)
                                                <p class="font-bold text-slate-900 leading-tight">{{ $km->user->name }}</p>
                                                @if($km->nomor_hp)
                                                    <p class="text-[10px] text-slate-500">{{ $km->nomor_hp }}</p>
                                                @endif
                                            @else
                                                <span class="text-slate-600 font-medium">🔒 Anonim</span>
                                            @endif
                                        </td>
                                        <td class="px-3.5 py-2.5 border border-slate-200 whitespace-nowrap">
                                            <span class="px-2 py-0.5 bg-amber-50 text-amber-800 border border-amber-200 rounded text-[11px] font-bold">
                                                {{ $km->kategori_laporan }}
                                            </span>
                                        </td>
                                        <td class="px-3.5 py-2.5 border border-slate-200">{{ $km->lokasi_kejadian }}</td>
                                        <td class="px-3.5 py-2.5 border border-slate-200 max-w-xs">
                                            <p class="text-slate-900 font-bold text-xs leading-snug line-clamp-1">{{ $km->judul_laporan }}</p>
                                            @if($km->nip)
                                                <span class="inline-block mt-0.5 text-[10px] bg-slate-100 text-slate-600 px-1.5 py-0.5 rounded font-mono font-medium">NIP Terlapor: {{ $km->nip }}</span>
                                            @endif
                                            <p class="text-slate-500 text-[11px] mt-0.5 line-clamp-2 italic">{{ $km->isi_laporan }}</p>
                                        </td>
                                        <td class="px-3.5 py-2.5 border border-slate-200 whitespace-nowrap">
                                            @if($km->lampiran_bukti)
                                                <a href="{{ asset('storage/' . $km->lampiran_bukti) }}" target="_blank" class="inline-flex items-center gap-1 text-blue-600 hover:text-blue-800 font-bold text-[11px] underline">
                                                    📎 Bukti Awal
                                                </a>
                                            @else
                                                <span class="text-slate-400 text-[11px] italic">-</span>
                                            @endif
                                            @if($km->lampiran_susulan)
                                                <a href="{{ \Illuminate\Support\Str::startsWith($km->lampiran_susulan, ['bukti_susulan/', 'bukti_pengaduan/']) ? asset('storage/' . $km->lampiran_susulan) : asset('uploads/pengaduan/' . $km->lampiran_susulan) }}" target="_blank" class="block text-cyan-600 hover:text-cyan-800 font-bold text-[10px] underline mt-0.5">
                                                    📎 Bukti Susulan
                                                </a>
                                            @endif
                                        </td>
                                        <td class="px-3.5 py-2.5 border border-slate-200 text-center whitespace-nowrap">
                                            <div class="flex items-center justify-center gap-1.5">
                                                <a href="{{ route('verifikator.show', ['id' => $km->id, 'from' => 'verifikasi']) }}" class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-300 rounded text-xs font-bold transition shadow-sm" title="Lihat Berkas Lengkap">
                                                    <svg class="w-3.5 h-3.5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                                    <span>Detail</span>
                                                </a>

                                                <button @click='showModalVerifikasi = true; formVerif = {
                                                    id: {{ $km->id }},
                                                    judul: {{ json_encode($km->judul_laporan) }},
                                                    pelapor: {{ json_encode($km->user->name ?? "Anonim") }},
                                                    keputusan: "terima",
                                                    tingkat_pelanggaran: "",
                                                    investigator_id: "",
                                                    catatan_verifikator: ""
                                                }' class="inline-flex items-center gap-1 px-3 py-1.5 bg-gradient-to-r from-bjm-gold to-amber-500 hover:from-amber-600 hover:to-amber-600 text-white rounded text-xs font-bold shadow-sm shadow-amber-500/20 hover:-translate-y-0.5 transition-all">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                                                    <span>Verifikasi</span>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                    <tr class="row-empty-search" style="display: none;">
                                        <td colspan="9" class="p-6 text-center text-slate-500 italic border border-slate-200">
                                            Tidak ada data antrean yang cocok dengan pencarian.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="px-4 py-2.5 bg-slate-50 border-t border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs text-slate-600">
                            <div class="font-medium">
                                Menampilkan <span class="font-bold text-slate-800" x-text="startIndex"></span> sampai <span class="font-bold text-slate-800" x-text="endIndex"></span> dari <span class="font-bold text-slate-800" x-text="filteredCount"></span> total data
                            </div>
                            <div class="flex items-center gap-1">
                                <button type="button" @click="prevPage()" :disabled="currentPage <= 1" class="px-3 py-1 border border-slate-300 rounded bg-white hover:bg-slate-100 disabled:opacity-50">Sebelumnya</button>
                                <template x-for="p in totalPages" :key="p">
                                    <button type="button" @click="goToPage(p)" :class="currentPage === p ? 'bg-amber-500 text-white font-bold' : 'bg-white text-slate-700 hover:bg-slate-100'" class="px-3 py-1 border border-slate-300 rounded text-xs transition" x-text="p"></button>
                                </template>
                                <button type="button" @click="nextPage()" :disabled="currentPage >= totalPages" class="px-3 py-1 border border-slate-300 rounded bg-white hover:bg-slate-100 disabled:opacity-50">Selanjutnya</button>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- ================================================================ -->
                <!-- TAB 2: INPUT TINDAK LANJUT -->
                <!-- ================================================================ -->
                <div x-show="tab === 'tindak_lanjut'" x-cloak x-transition.opacity
                    x-init="initTable()" x-data="tableManager('table-tindak-lanjut', {{ count($kasusPerluTindakLanjut) }})">

                    <div class="px-6 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-white">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-red-500 inline-block"></span>
                                <h3 class="text-lg font-bold text-slate-800">Kasus Menunggu Putusan Akhir / Sanksi</h3>
                            </div>
                            <p class="text-xs text-slate-500 mt-0.5">Laporan investigasi selesai. Tinjau kesimpulan dan fakta lapangan untuk memutuskan sanksi final.</p>
                        </div>
                        <span class="bg-rose-50 text-rose-700 border border-rose-200 text-xs font-bold px-3 py-1.5 rounded-full w-fit">
                            Menunggu Putusan: {{ $kasusPerluTindakLanjut->count() }} Kasus
                        </span>
                    </div>

                    @if($kasusPerluTindakLanjut->isEmpty())
                        <div class="py-12 px-6 text-center flex flex-col items-center justify-center">
                            <div class="w-14 h-14 bg-slate-100 text-slate-400 rounded-full flex items-center justify-center mb-3">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                            </div>
                            <h4 class="text-base font-bold text-slate-800">Tidak Ada Kasus Menunggu</h4>
                            <p class="text-slate-500 text-xs mt-1 max-w-sm">Belum ada laporan dari tim investigator yang memerlukan penetapan sanksi tindak lanjut.</p>
                        </div>
                    @else
                        <!-- Baris Pencarian & Filter Antrean Tindak Lanjut -->
                        <div class="px-4 py-3 bg-slate-50/70 border-b border-slate-200 space-y-3 text-xs text-slate-600">
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2.5">
                                <input type="text" x-model="search" @input="currentPage = 1; updateTable()" placeholder="Cari tiket, instansi, investigator, kesimpulan..." class="lg:col-span-2 bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-xs focus:border-bjm-gold outline-none">
                                <select x-model="filterStatus" @change="currentPage = 1; updateTable()" class="bg-white border border-slate-300 rounded-lg px-2.5 py-1.5 text-xs font-medium focus:border-bjm-gold outline-none">
                                    <option value="">Semua Status</option>
                                    <option value="investigasi">Investigasi</option>
                                    <option value="tindak_lanjut">Menunggu Tindak Lanjut</option>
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
                                    <span class="font-semibold text-slate-500">Periode Selesai Audit:</span>
                                    <input type="date" x-model="filterTanggalDari" @change="currentPage = 1; updateTable()" class="bg-white border border-slate-300 rounded px-2 py-1 text-xs focus:border-bjm-gold outline-none">
                                    <span>s/d</span>
                                    <input type="date" x-model="filterTanggalSampai" @change="currentPage = 1; updateTable()" class="bg-white border border-slate-300 rounded px-2 py-1 text-xs focus:border-bjm-gold outline-none">
                                </div>
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table id="table-tindak-lanjut" class="w-full text-left border-collapse border border-slate-200">
                                <thead class="bg-slate-50 text-slate-500 text-[11px] uppercase font-bold tracking-wider border-b border-slate-200 select-none">
                                    <tr>
                                        <th class="px-3.5 py-2.5 border border-slate-200 text-center w-10">No</th>
                                        <th class="px-3.5 py-2.5 border border-slate-200 cursor-pointer hover:bg-slate-200 transition" onclick="sortTable('table-tindak-lanjut', 1)">Kode Kasus <span class="text-slate-400">⇅</span></th>
                                        <th class="px-3.5 py-2.5 border border-slate-200 cursor-pointer hover:bg-slate-200 transition" onclick="sortTable('table-tindak-lanjut', 2)">Kategori & Judul Perkara <span class="text-slate-400">⇅</span></th>
                                        <th class="px-3.5 py-2.5 border border-slate-200 cursor-pointer hover:bg-slate-200 transition" onclick="sortTable('table-tindak-lanjut', 3)">Tgl Selesai Audit <span class="text-slate-400">⇅</span></th>
                                        <th class="px-3.5 py-2.5 border border-slate-200 cursor-pointer hover:bg-slate-200 transition" onclick="sortTable('table-tindak-lanjut', 4)">Tingkat Kasus <span class="text-slate-400">⇅</span></th>
                                        <th class="px-3.5 py-2.5 border border-slate-200 cursor-pointer hover:bg-slate-200 transition" onclick="sortTable('table-tindak-lanjut', 5)">Investigator Lapangan <span class="text-slate-400">⇅</span></th>
                                        <th class="px-3.5 py-2.5 border border-slate-200 cursor-pointer hover:bg-slate-200 transition" onclick="sortTable('table-tindak-lanjut', 6)">Kesimpulan Audit <span class="text-slate-400">⇅</span></th>
                                        <th class="px-3.5 py-2.5 border border-slate-200">Bukti Temuan</th>
                                        <th class="px-3.5 py-2.5 border border-slate-200 text-center">Aksi Penindakan</th>
                                    </tr>
                                </thead>
                                <tbody class="text-xs divide-y divide-slate-200">
                                    @foreach($kasusPerluTindakLanjut as $index => $kpt)
                                    <tr data-row="true"
                                        data-status="{{ $kpt->status }}"
                                        data-tingkat="{{ $kpt->tingkat_pelanggaran ?? '' }}"
                                        data-tanggal="{{ $kpt->updated_at ? $kpt->updated_at->format('Y-m-d') : '' }}"
                                        class="odd:bg-white even:bg-slate-50/60 hover:bg-amber-50/40 transition duration-150">
                                        <td class="px-3.5 py-2.5 border border-slate-200 text-center text-slate-500 font-medium col-no">{{ $index + 1 }}</td>
                                        <td class="px-3.5 py-2.5 border border-slate-200 font-mono font-bold text-slate-700 whitespace-nowrap">#{{ $kpt->kode_tiket }}</td>
                                        <td class="px-3.5 py-2.5 border border-slate-200 max-w-xs">
                                            <div class="flex items-center gap-1.5 flex-wrap">
                                                <span class="px-2 py-0.5 bg-amber-50 text-amber-800 border border-amber-200 rounded text-[10px] font-bold">
                                                    {{ $kpt->kategori_laporan }}
                                                </span>
                                                @if($kpt->instansi)
                                                    <span class="px-2 py-0.5 bg-slate-100 text-slate-700 border border-slate-200 rounded text-[10px] font-semibold inline-flex items-center gap-1">
                                                        <span>🏢</span> {{ $kpt->instansi->nama_instansi }} {{ $kpt->instansi->singkatan ? '('.$kpt->instansi->singkatan.')' : '' }}
                                                    </span>
                                                @endif
                                            </div>
                                            <p class="font-bold text-slate-900 leading-snug line-clamp-1 mt-1">{{ $kpt->judul_laporan }}</p>
                                        </td>
                                        <td class="px-3.5 py-2.5 border border-slate-200 whitespace-nowrap">
                                            <span class="font-bold text-slate-800 block">{{ $kpt->updated_at->format('d/m/Y') }}</span>
                                            <span class="text-[10px] text-slate-400">{{ $kpt->updated_at->format('H:i') }} WITA</span>
                                        </td>
                                        <td class="px-3.5 py-2.5 border border-slate-200 whitespace-nowrap">
                                            @if($kpt->tingkat_pelanggaran)
                                                <span class="px-2 py-0.5 text-[10px] font-bold uppercase rounded border
                                                    {{ $kpt->tingkat_pelanggaran == 'Berat' ? 'bg-red-50 text-red-700 border-red-200' :
                                                    ($kpt->tingkat_pelanggaran == 'Sedang' ? 'bg-amber-50 text-amber-700 border-amber-200' :
                                                    'bg-emerald-50 text-emerald-700 border-emerald-200') }}">
                                                    {{ $kpt->tingkat_pelanggaran }}
                                                </span>
                                            @else
                                                <span class="text-slate-400 text-xs italic">-</span>
                                            @endif
                                        </td>
                                        <td class="px-3.5 py-2.5 border border-slate-200 whitespace-nowrap">
                                            <p class="font-bold text-slate-800 leading-tight">🕵️ {{ $kpt->investigator->name ?? 'Tim Investigator' }}</p>
                                            <p class="text-[10px] text-slate-400">{{ $kpt->investigator->email ?? '-' }}</p>
                                        </td>
                                        <td class="px-3.5 py-2.5 border border-slate-200 max-w-xs">
                                            <p class="line-clamp-2 italic text-slate-600">"{{ $kpt->kesimpulan }}"</p>
                                        </td>
                                        <td class="px-3.5 py-2.5 border border-slate-200 whitespace-nowrap">
                                            @if($kpt->bukti_investigasi)
                                                <a href="{{ asset('storage/' . $kpt->bukti_investigasi) }}" target="_blank" class="inline-flex items-center gap-1 text-purple-600 hover:text-purple-800 font-bold text-[11px] underline">
                                                    📷 Bukti Temuan
                                                </a>
                                            @else
                                                <span class="text-slate-400 text-[11px] italic">-</span>
                                            @endif
                                        </td>
                                        <td class="px-3.5 py-2.5 border border-slate-200 text-center whitespace-nowrap">
                                            <div class="flex items-center justify-center gap-1.5">
                                                <a href="{{ route('verifikator.show', ['id' => $kpt->id, 'from' => 'tindak_lanjut']) }}" class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-300 rounded text-xs font-bold transition shadow-sm" title="Lihat Berkas">
                                                    <svg class="w-3.5 h-3.5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                                    <span>Berkas</span>
                                                </a>
                                                <a href="{{ route('verifikator.tindaklanjut.edit', $kpt->id) }}" class="inline-flex items-center gap-1 px-3 py-1.5 bg-bjm-dark hover:bg-slate-800 text-amber-400 rounded text-xs font-bold shadow-sm hover:-translate-y-0.5 transition-all" title="Ketok Putusan Final Sanksi">
                                                    <svg class="w-3.5 h-3.5 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3"></path></svg>
                                                    <span>Putusan</span>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                    <tr class="row-empty-search" style="display: none;">
                                        <td colspan="9" class="p-6 text-center text-slate-500 italic border border-slate-200">
                                            Tidak ada data tindak lanjut yang cocok dengan pencarian.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="px-4 py-2.5 bg-slate-50 border-t border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs text-slate-600">
                            <div class="font-medium">
                                Menampilkan <span class="font-bold text-slate-800" x-text="startIndex"></span> sampai <span class="font-bold text-slate-800" x-text="endIndex"></span> dari <span class="font-bold text-slate-800" x-text="filteredCount"></span> total data
                            </div>
                            <div class="flex items-center gap-1">
                                <button type="button" @click="prevPage()" :disabled="currentPage <= 1" class="px-3 py-1 border border-slate-300 rounded bg-white hover:bg-slate-100 disabled:opacity-50">Sebelumnya</button>
                                <template x-for="p in totalPages" :key="p">
                                    <button type="button" @click="goToPage(p)" :class="currentPage === p ? 'bg-amber-500 text-white font-bold' : 'bg-white text-slate-700 hover:bg-slate-100'" class="px-3 py-1 border border-slate-300 rounded text-xs transition" x-text="p"></button>
                                </template>
                                <button type="button" @click="nextPage()" :disabled="currentPage >= totalPages" class="px-3 py-1 border border-slate-300 rounded bg-white hover:bg-slate-100 disabled:opacity-50">Selanjutnya</button>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- ================================================================ -->
                <!-- TAB 3: DATA KASUS TERVERIFIKASI -->
                <!-- ================================================================ -->
                <div x-show="tab === 'riwayat'" x-cloak x-transition.opacity
                    x-init="initTable()" x-data="tableManager('table-riwayat', {{ count($dataKasus) }})">

                    <div class="px-6 py-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-white">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="w-2.5 h-2.5 rounded-full bg-blue-500 inline-block"></span>
                                <h3 class="text-lg font-bold text-slate-800">Semua Data Kasus Terverifikasi</h3>
                            </div>
                            <p class="text-xs text-slate-500 mt-0.5">Daftar lengkap seluruh pengaduan yang telah diproses verifikator beserta progres status terkini.</p>
                        </div>
                        <span class="bg-blue-50 text-blue-700 border border-blue-200 text-xs font-bold px-3 py-1.5 rounded-full w-fit">
                            Total Terverifikasi: {{ $dataKasus->count() }} Kasus
                        </span>
                    </div>

                    @if($dataKasus->isEmpty())
                        <div class="py-12 px-6 text-center text-slate-400 text-xs">Belum ada data kasus yang diverifikasi.</div>
                    @else
                        <!-- Baris Pencarian & Filter Data Kasus Terverifikasi -->
                        <div class="px-4 py-3 bg-slate-50/70 border-b border-slate-200 space-y-3 text-xs text-slate-600">
                            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-2.5">
                                <input type="text" x-model="search" @input="currentPage = 1; updateTable()" placeholder="Cari tiket, pelapor, judul, investigator..." class="lg:col-span-2 bg-white border border-slate-300 rounded-lg px-3 py-1.5 text-xs focus:border-bjm-gold outline-none">
                                <select x-model="filterStatus" @change="currentPage = 1; updateTable()" class="bg-white border border-slate-300 rounded-lg px-2.5 py-1.5 text-xs font-medium focus:border-bjm-gold outline-none">
                                    <option value="">Semua Status</option>
                                    <option value="investigasi">Investigasi</option>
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
                                    <span class="font-semibold text-slate-500">Periode Masuk:</span>
                                    <input type="date" x-model="filterTanggalDari" @change="currentPage = 1; updateTable()" class="bg-white border border-slate-300 rounded px-2 py-1 text-xs focus:border-bjm-gold outline-none">
                                    <span>s/d</span>
                                    <input type="date" x-model="filterTanggalSampai" @change="currentPage = 1; updateTable()" class="bg-white border border-slate-300 rounded px-2 py-1 text-xs focus:border-bjm-gold outline-none">
                                </div>
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table id="table-riwayat" class="w-full text-left border-collapse border border-slate-200">
                                <thead class="bg-slate-50 text-slate-500 text-[11px] uppercase font-bold tracking-wider border-b border-slate-200 select-none">
                                    <tr>
                                        <th class="px-3.5 py-2.5 border border-slate-200 text-center w-10">No</th>
                                        <th class="px-3.5 py-2.5 border border-slate-200 cursor-pointer hover:bg-slate-200 transition" onclick="sortTable('table-riwayat', 1)">Kode Kasus <span class="text-slate-400">⇅</span></th>
                                        <th class="px-3.5 py-2.5 border border-slate-200 cursor-pointer hover:bg-slate-200 transition" onclick="sortTable('table-riwayat', 2)">Tanggal Masuk <span class="text-slate-400">⇅</span></th>
                                        <th class="px-3.5 py-2.5 border border-slate-200 cursor-pointer hover:bg-slate-200 transition" onclick="sortTable('table-riwayat', 3)">Pelapor <span class="text-slate-400">⇅</span></th>
                                        <th class="px-3.5 py-2.5 border border-slate-200 cursor-pointer hover:bg-slate-200 transition" onclick="sortTable('table-riwayat', 4)">Kategori <span class="text-slate-400">⇅</span></th>
                                        <th class="px-3.5 py-2.5 border border-slate-200 cursor-pointer hover:bg-slate-200 transition" onclick="sortTable('table-riwayat', 5)">Lokasi Kejadian <span class="text-slate-400">⇅</span></th>
                                        <th class="px-3.5 py-2.5 border border-slate-200 cursor-pointer hover:bg-slate-200 transition" onclick="sortTable('table-riwayat', 6)">Judul Laporan <span class="text-slate-400">⇅</span></th>
                                        <th class="px-3.5 py-2.5 border border-slate-200 cursor-pointer hover:bg-slate-200 transition" onclick="sortTable('table-riwayat', 7)">Tingkat Kasus <span class="text-slate-400">⇅</span></th>
                                        <th class="px-3.5 py-2.5 border border-slate-200 cursor-pointer hover:bg-slate-200 transition" onclick="sortTable('table-riwayat', 8)">Investigator <span class="text-slate-400">⇅</span></th>
                                        <th class="px-3.5 py-2.5 border border-slate-200 cursor-pointer hover:bg-slate-200 transition" onclick="sortTable('table-riwayat', 9)">Status Progres <span class="text-slate-400">⇅</span></th>
                                        <th class="px-3.5 py-2.5 border border-slate-200 text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="text-xs divide-y divide-slate-200">
                                    @foreach($dataKasus as $index => $dk)
                                    <tr data-row="true"
                                        data-status="{{ $dk->status }}"
                                        data-tingkat="{{ $dk->tingkat_pelanggaran ?? '' }}"
                                        data-tanggal="{{ $dk->created_at ? $dk->created_at->format('Y-m-d') : '' }}"
                                        class="odd:bg-white even:bg-slate-50/60 hover:bg-amber-50/40 transition duration-150">
                                        <td class="px-3.5 py-2.5 border border-slate-200 text-center text-slate-500 font-medium col-no">{{ $index + 1 }}</td>
                                        <td class="px-3.5 py-2.5 border border-slate-200 font-mono font-bold text-slate-700 whitespace-nowrap">#{{ $dk->kode_tiket }}</td>
                                        <td class="px-3.5 py-2.5 border border-slate-200 whitespace-nowrap">{{ $dk->created_at->format('d/m/Y') }}</td>
                                        <td class="px-3.5 py-2.5 border border-slate-200 whitespace-nowrap">
                                            @if($dk->user_id)
                                                <span class="font-bold text-slate-800">{{ $dk->user->name }}</span>
                                            @else
                                                <span class="text-slate-500">🔒 Anonim</span>
                                            @endif
                                        </td>
                                        <td class="px-3.5 py-2.5 border border-slate-200 whitespace-nowrap">
                                            <span class="px-2 py-0.5 bg-slate-100 text-slate-700 border border-slate-200 rounded text-[11px] font-semibold">
                                                {{ $dk->kategori_laporan }}
                                            </span>
                                        </td>
                                        <td class="px-3.5 py-2.5 border border-slate-200">{{ $dk->lokasi_kejadian }}</td>
                                        <td class="px-3.5 py-2.5 border border-slate-200 max-w-xs">
                                            <p class="line-clamp-2 font-medium text-slate-800">{{ $dk->judul_laporan }}</p>
                                        </td>
                                        <td class="px-3.5 py-2.5 border border-slate-200 whitespace-nowrap">
                                            @if($dk->tingkat_pelanggaran)
                                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase border
                                                    {{ $dk->tingkat_pelanggaran == 'Berat' ? 'bg-red-50 text-red-700 border-red-200' :
                                                    ($dk->tingkat_pelanggaran == 'Sedang' ? 'bg-amber-50 text-amber-700 border-amber-200' :
                                                    'bg-emerald-50 text-emerald-700 border-emerald-200') }}">
                                                    {{ $dk->tingkat_pelanggaran }}
                                                </span>
                                            @else
                                                <span class="text-slate-400 text-xs italic">-</span>
                                            @endif
                                        </td>
                                        <td class="px-3.5 py-2.5 border border-slate-200 whitespace-nowrap">{{ $dk->investigator->name ?? '-' }}</td>
                                        <td class="px-3.5 py-2.5 border border-slate-200 whitespace-nowrap">
                                            <span class="px-2.5 py-1 text-[10px] uppercase font-bold rounded border
                                                {{ $dk->status == 'selesai' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' :
                                                ($dk->status == 'tindak_lanjut' ? 'bg-cyan-50 text-cyan-700 border-cyan-200' :
                                                ($dk->status == 'investigasi' ? 'bg-blue-50 text-blue-700 border-blue-200' :
                                                ($dk->status == 'ditolak' ? 'bg-rose-50 text-rose-700 border-rose-200' : 'bg-slate-100 text-slate-600 border-slate-200'))) }}">
                                                {{ $dk->status == 'tindak_lanjut' ? 'Menunggu Tindak Lanjut' : $dk->status }}
                                            </span>
                                        </td>
                                        <td class="px-3.5 py-2.5 border border-slate-200 text-center whitespace-nowrap">
                                            <a href="{{ route('verifikator.show', ['id' => $dk->id, 'from' => 'riwayat']) }}" class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-300 rounded text-xs font-bold transition shadow-sm">
                                                <svg class="w-3.5 h-3.5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                                <span>Berkas</span>
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                    <tr class="row-empty-search" style="display: none;">
                                        <td colspan="11" class="p-6 text-center text-slate-500 italic border border-slate-200">
                                            Tidak ada data kasus yang cocok dengan pencarian.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="px-4 py-2.5 bg-slate-50 border-t border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs text-slate-600">
                            <div class="font-medium">
                                Menampilkan <span class="font-bold text-slate-800" x-text="startIndex"></span> sampai <span class="font-bold text-slate-800" x-text="endIndex"></span> dari <span class="font-bold text-slate-800" x-text="filteredCount"></span> total data
                            </div>
                            <div class="flex items-center gap-1">
                                <button type="button" @click="prevPage()" :disabled="currentPage <= 1" class="px-3 py-1 border border-slate-300 rounded bg-white hover:bg-slate-100 disabled:opacity-50">Sebelumnya</button>
                                <template x-for="p in totalPages" :key="p">
                                    <button type="button" @click="goToPage(p)" :class="currentPage === p ? 'bg-amber-500 text-white font-bold' : 'bg-white text-slate-700 hover:bg-slate-100'" class="px-3 py-1 border border-slate-300 rounded text-xs transition" x-text="p"></button>
                                </template>
                                <button type="button" @click="nextPage()" :disabled="currentPage >= totalPages" class="px-3 py-1 border border-slate-300 rounded bg-white hover:bg-slate-100 disabled:opacity-50">Selanjutnya</button>
                            </div>
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </div>

    <!-- Modal Panel Verifikasi Kasus -->
    <div x-show="showModalVerifikasi" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/70 backdrop-blur-sm px-4" x-transition>
        <div @click.away="showModalVerifikasi = false" class="bg-white rounded-xl shadow-2xl w-full max-w-lg overflow-hidden transform transition-all flex flex-col max-h-[90vh]">

            <!-- Modal Header -->
            <div class="bg-bjm-dark p-4 border-b-2 border-bjm-gold flex justify-between items-center sticky top-0 z-10 text-white">
                <div class="flex items-center gap-2">
                    <span class="text-lg">🛡️</span>
                    <div>
                        <h3 class="font-bold text-sm sm:text-base leading-tight">Panel Verifikasi Laporan</h3>
                        <p class="text-amber-400 text-[11px] font-medium">Saring kelayakan dan tentukan disposisi</p>
                    </div>
                </div>
                <button @click="showModalVerifikasi = false" class="text-slate-400 hover:text-white font-bold p-1 rounded-md hover:bg-white/10 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <!-- Modal Form Body -->
            <form :action="'/verifikator/kasus/' + formVerif.id + '/verifikasi'" method="POST" class="p-5 overflow-y-auto space-y-3 text-xs">
                @csrf
                @method('PUT')

                <!-- Detail Pelapor & Judul -->
                <div class="py-3 px-4 bg-slate-50 rounded-lg border border-slate-200">
                    <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider block">Pelapor: <span class="text-amber-600 font-extrabold" x-text="formVerif.pelapor"></span></span>
                    <p class="text-xs font-extrabold text-slate-800 mt-0.5 line-clamp-2" x-text="formVerif.judul"></p>
                </div>

                <!-- Pilihan Keputusan -->
                <div>
                    <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wide mb-1">Ambil Keputusan Verifikasi <span class="text-red-500">*</span></label>
                    <select name="keputusan" x-model="formVerif.keputusan" class="w-full bg-white border-2 border-slate-300 focus:border-amber-500 focus:ring-0 rounded-lg px-3 py-2 font-bold text-xs outline-none transition cursor-pointer">
                        <option value="terima">🟢 TERIMA LAPORAN & DISPOSISIKAN KE INVESTIGATOR</option>
                        <option value="tolak">🔴 TOLAK LAPORAN & TUTUP KASUS INI</option>
                    </select>
                </div>

                <!-- Input Khusus jika Diterima -->
                <div x-show="formVerif.keputusan === 'terima'" x-transition class="space-y-3 pt-1 border-t border-slate-100">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wide mb-1">Tingkat Kasus <span class="text-red-500">*</span></label>
                            <select name="tingkat_pelanggaran" x-model="formVerif.tingkat_pelanggaran" :required="formVerif.keputusan === 'terima'" class="w-full bg-slate-50 border border-slate-300 rounded-lg px-3 py-2 text-xs font-bold focus:border-amber-500 outline-none">
                                <option value="">-- Pilih Tingkat --</option>
                                <option value="Ringan">Ringan (Administrasi/Teguran)</option>
                                <option value="Sedang">Sedang (Etika/Disiplin)</option>
                                <option value="Berat">Berat (Pidana/Korupsi/Pungli)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wide mb-1">Tugaskan Investigator <span class="text-red-500">*</span></label>
                            <select name="investigator_id" x-model="formVerif.investigator_id" :required="formVerif.keputusan === 'terima'" class="w-full bg-slate-50 border border-slate-300 rounded-lg px-3 py-2 text-xs font-bold focus:border-amber-500 outline-none">
                                <option value="">-- Pilih Investigator --</option>
                                @foreach($dataPegawai as $inv)
                                    <option value="{{ $inv->id }}">{{ $inv->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Catatan Verifikator -->
                <div>
                    <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wide mb-1" x-text="formVerif.keputusan === 'terima' ? 'Instruksi Khusus untuk Investigator' : 'Alasan Penolakan Laporan'"></label>
                    <textarea name="catatan_verifikator" x-model="formVerif.catatan_verifikator" rows="3" class="w-full bg-slate-50 border border-slate-300 rounded-lg px-3 py-2 text-xs focus:border-amber-500 outline-none" :placeholder="formVerif.keputusan === 'terima' ? 'Contoh: Periksa bukti fisik dan minta klarifikasi pihak terkait...' : 'Contoh: Laporan tidak memenuhi unsur pelanggaran dinas...'"></textarea>
                </div>

                <!-- Modal Actions -->
                <div class="mt-4 flex justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" @click="showModalVerifikasi = false" class="px-4 py-2 text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-lg transition">Batal</button>
                    <button type="submit" class="px-5 py-2 text-xs font-black text-white rounded-lg shadow-sm transition transform hover:scale-105"
                        :class="formVerif.keputusan === 'terima' ? 'bg-gradient-to-r from-emerald-600 to-emerald-500 hover:from-emerald-700 hover:to-emerald-600 shadow-emerald-500/20' : 'bg-gradient-to-r from-red-600 to-red-500 hover:from-red-700 hover:to-red-600 shadow-red-500/20'"
                        x-text="formVerif.keputusan === 'terima' ? 'ACC & DISPOSISIKAN' : 'KONFIRMASI TOLAK'">
                    </button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>
