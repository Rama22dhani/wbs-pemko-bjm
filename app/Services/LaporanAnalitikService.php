<?php

namespace App\Services;

use App\Models\Instansi;
use App\Models\Kategori;
use App\Models\Pengaduan;
use Carbon\Carbon;

class LaporanAnalitikService
{
    public const BULAN_LABELS = [
        1  => 'Jan',
        2  => 'Feb',
        3  => 'Mar',
        4  => 'Apr',
        5  => 'Mei',
        6  => 'Jun',
        7  => 'Jul',
        8  => 'Agu',
        9  => 'Sep',
        10 => 'Okt',
        11 => 'Nov',
        12 => 'Des',
    ];

    /**
     * Daftar tahun yang tersedia berdasarkan data pengaduan (selalu menyertakan tahun berjalan).
     */
    public function getAvailableYears(): array
    {
        $years = Pengaduan::selectRaw('YEAR(created_at) as tahun')
            ->whereNotNull('created_at')
            ->distinct()
            ->orderByDesc('tahun')
            ->pluck('tahun')
            ->map(fn ($y) => (int) $y)
            ->filter()
            ->values()
            ->all();

        $currentYear = (int) now()->year;
        if (!in_array($currentYear, $years, true)) {
            array_unshift($years, $currentYear);
            rsort($years);
        }

        return $years;
    }

    /**
     * 1. Rekapitulasi Jumlah Pengaduan per Kategori Pelanggaran per Bulan (Jan-Des).
     */
    public function rekapKategoriPerBulan(int $tahun): array
    {
        $kategoris = Kategori::orderBy('nama_kategori', 'asc')->get();
        $pengaduans = Pengaduan::whereYear('created_at', $tahun)->get();

        $rowsMap = [];
        foreach ($kategoris as $kat) {
            $rowsMap['id_' . $kat->id] = [
                'nama_kategori' => $kat->nama_kategori,
                'bulan'         => array_fill(1, 12, 0),
                'total'         => 0,
            ];
        }

        $totalPerBulan = array_fill(1, 12, 0);
        $grandTotal = 0;

        foreach ($pengaduans as $p) {
            $bulan = (int) Carbon::parse($p->created_at)->month;

            if ($p->kategori_id && isset($rowsMap['id_' . $p->kategori_id])) {
                $key = 'id_' . $p->kategori_id;
            } else {
                $fallbackName = trim((string) ($p->kategori_laporan ?? ''));
                if ($fallbackName === '' || $fallbackName === '-') {
                    $fallbackName = 'Lainnya / Belum Dikategorikan';
                }

                // Cek apakah nama cocok dengan salah satu kategori master
                $matchedKey = null;
                foreach ($rowsMap as $k => $row) {
                    if (mb_strtolower($row['nama_kategori']) === mb_strtolower($fallbackName)) {
                        $matchedKey = $k;
                        break;
                    }
                }

                if ($matchedKey !== null) {
                    $key = $matchedKey;
                } else {
                    $key = 'name_' . md5(mb_strtolower($fallbackName));
                    if (!isset($rowsMap[$key])) {
                        $rowsMap[$key] = [
                            'nama_kategori' => $fallbackName,
                            'bulan'         => array_fill(1, 12, 0),
                            'total'         => 0,
                        ];
                    }
                }
            }

            $rowsMap[$key]['bulan'][$bulan]++;
            $rowsMap[$key]['total']++;
            $totalPerBulan[$bulan]++;
            $grandTotal++;
        }

        return [
            'tahun'           => $tahun,
            'bulan_labels'    => self::BULAN_LABELS,
            'rows'            => array_values($rowsMap),
            'total_per_bulan' => $totalPerBulan,
            'grand_total'     => $grandTotal,
        ];
    }

    /**
     * 2. Rata-rata Waktu Penyelesaian Kasus (Hari) per Instansi per Triwulan.
     * Durasi = tanggal masuk (created_at) s/d tanggal tindak lanjut (fallback updated_at) untuk kasus status selesai.
     * Pengelompokan triwulan berdasarkan tanggal pengaduan masuk (created_at).
     */
    public function rekapWaktuPenyelesaianPerInstansiTriwulan(int $tahun): array
    {
        $instansis = Instansi::orderBy('nama_instansi', 'asc')->get();
        $pengaduans = Pengaduan::where('status', 'selesai')
            ->whereYear('created_at', $tahun)
            ->get();

        $emptyQuarters = function () {
            $q = [];
            for ($i = 1; $i <= 4; $i++) {
                $q[$i] = ['sum_hari' => 0, 'count' => 0, 'avg' => null];
            }
            return $q;
        };

        $rowsMap = [];
        foreach ($instansis as $inst) {
            $rowsMap['id_' . $inst->id] = [
                'nama_instansi' => $inst->nama_instansi,
                'singkatan'     => $inst->singkatan,
                'triwulan'      => $emptyQuarters(),
                'sum_hari'      => 0,
                'total_kasus'   => 0,
                'avg_tahunan'   => null,
            ];
        }

        $unassignedKey = 'unassigned';
        $overallPerTriwulan = $emptyQuarters();
        $overallSumHari = 0;
        $overallTotalKasus = 0;

        foreach ($pengaduans as $p) {
            $start = Carbon::parse($p->created_at)->startOfDay();
            $end = ($p->tanggal_tindak_lanjut
                ? Carbon::parse($p->tanggal_tindak_lanjut)
                : Carbon::parse($p->updated_at)
            )->startOfDay();

            $durasiHari = (int) max(0, $start->diffInDays($end, false));
            $quarter = (int) ceil($start->month / 3);

            if ($p->instansi_id && isset($rowsMap['id_' . $p->instansi_id])) {
                $key = 'id_' . $p->instansi_id;
            } else {
                $key = $unassignedKey;
                if (!isset($rowsMap[$unassignedKey])) {
                    $rowsMap[$unassignedKey] = [
                        'nama_instansi' => 'Instansi Belum Ditentukan',
                        'singkatan'     => null,
                        'triwulan'      => $emptyQuarters(),
                        'sum_hari'      => 0,
                        'total_kasus'   => 0,
                        'avg_tahunan'   => null,
                    ];
                }
            }

            $rowsMap[$key]['triwulan'][$quarter]['sum_hari'] += $durasiHari;
            $rowsMap[$key]['triwulan'][$quarter]['count']++;
            $rowsMap[$key]['sum_hari'] += $durasiHari;
            $rowsMap[$key]['total_kasus']++;

            $overallPerTriwulan[$quarter]['sum_hari'] += $durasiHari;
            $overallPerTriwulan[$quarter]['count']++;
            $overallSumHari += $durasiHari;
            $overallTotalKasus++;
        }

        foreach ($rowsMap as &$row) {
            for ($q = 1; $q <= 4; $q++) {
                if ($row['triwulan'][$q]['count'] > 0) {
                    $row['triwulan'][$q]['avg'] = round($row['triwulan'][$q]['sum_hari'] / $row['triwulan'][$q]['count'], 1);
                }
            }
            if ($row['total_kasus'] > 0) {
                $row['avg_tahunan'] = round($row['sum_hari'] / $row['total_kasus'], 1);
            }
        }
        unset($row);

        for ($q = 1; $q <= 4; $q++) {
            if ($overallPerTriwulan[$q]['count'] > 0) {
                $overallPerTriwulan[$q]['avg'] = round($overallPerTriwulan[$q]['sum_hari'] / $overallPerTriwulan[$q]['count'], 1);
            }
        }

        $overallAvg = $overallTotalKasus > 0 ? round($overallSumHari / $overallTotalKasus, 1) : null;

        return [
            'tahun'                => $tahun,
            'rows'                 => array_values($rowsMap),
            'overall_per_triwulan' => $overallPerTriwulan,
            'overall_avg'          => $overallAvg,
            'overall_total'        => $overallTotalKasus,
        ];
    }

    /**
     * 3. Persentase Kasus Selesai per Semester (Semester I: Jan-Jun, Semester II: Jul-Des).
     * Persentase Selesai = (Selesai / Total Masuk) x 100%.
     */
    public function rekapPersentaseSelesaiPerSemester(int $tahun): array
    {
        $pengaduans = Pengaduan::whereYear('created_at', $tahun)->get();

        $semesters = [
            1 => [
                'kode'               => 'Semester I',
                'periode'            => 'Januari – Juni ' . $tahun,
                'total_masuk'        => 0,
                'selesai'            => 0,
                'diproses'           => 0,
                'ditolak'            => 0,
                'persentase_selesai' => 0.0,
            ],
            2 => [
                'kode'               => 'Semester II',
                'periode'            => 'Juli – Desember ' . $tahun,
                'total_masuk'        => 0,
                'selesai'            => 0,
                'diproses'           => 0,
                'ditolak'            => 0,
                'persentase_selesai' => 0.0,
            ],
        ];

        foreach ($pengaduans as $p) {
            $bulan = (int) Carbon::parse($p->created_at)->month;
            $sem = $bulan <= 6 ? 1 : 2;

            $semesters[$sem]['total_masuk']++;
            if ($p->status === 'selesai') {
                $semesters[$sem]['selesai']++;
            } elseif ($p->status === 'ditolak') {
                $semesters[$sem]['ditolak']++;
            } else {
                $semesters[$sem]['diproses']++;
            }
        }

        foreach ($semesters as &$s) {
            $s['persentase_selesai'] = $s['total_masuk'] > 0
                ? round(($s['selesai'] / $s['total_masuk']) * 100, 1)
                : 0.0;
        }
        unset($s);

        $totalMasuk = $semesters[1]['total_masuk'] + $semesters[2]['total_masuk'];
        $totalSelesai = $semesters[1]['selesai'] + $semesters[2]['selesai'];
        $totalDiproses = $semesters[1]['diproses'] + $semesters[2]['diproses'];
        $totalDitolak = $semesters[1]['ditolak'] + $semesters[2]['ditolak'];

        return [
            'tahun'     => $tahun,
            'semesters' => array_values($semesters),
            'tahunan'   => [
                'kode'               => 'Total Tahunan',
                'periode'            => 'Januari – Desember ' . $tahun,
                'total_masuk'        => $totalMasuk,
                'selesai'            => $totalSelesai,
                'diproses'           => $totalDiproses,
                'ditolak'            => $totalDitolak,
                'persentase_selesai' => $totalMasuk > 0 ? round(($totalSelesai / $totalMasuk) * 100, 1) : 0.0,
            ],
        ];
    }

    /**
     * Data Grafik Beranda (Admin & Verifikator):
     * - Tren Pengaduan Bulanan (Masuk & Selesai) per tahun untuk semua tahun tersedia (instant switch di client)
     * - Distribusi Status Kasus keseluruhan (konsisten dengan kartu KPI)
     * - Ringkasan angka KPI akurat dari seluruh pengaduan
     */
    public function dataGrafikBeranda(): array
    {
        $daftarTahun = $this->getAvailableYears();
        $defaultTahun = $daftarTahun[0] ?? (int) now()->year;
        $semuaPengaduan = Pengaduan::select(['id', 'status', 'created_at'])->get();

        // Siapkan bucket tren per tahun
        $trenPerTahun = [];
        foreach ($daftarTahun as $th) {
            $trenPerTahun[(string) $th] = [
                'masuk'   => array_fill(0, 12, 0),
                'selesai' => array_fill(0, 12, 0),
            ];
        }

        // Hitung distribusi status & KPI dari seluruh pengaduan
        $statusCounts = [
            'masuk'         => 0,
            'investigasi'   => 0,
            'tindak_lanjut' => 0,
            'selesai'       => 0,
            'ditolak'       => 0,
        ];

        foreach ($semuaPengaduan as $p) {
            $status = $p->status;
            if (in_array($status, ['masuk', 'pending', 'verifikasi'], true)) {
                $statusCounts['masuk']++;
            } elseif (isset($statusCounts[$status])) {
                $statusCounts[$status]++;
            }

            if ($p->created_at) {
                $dt = Carbon::parse($p->created_at);
                $thKey = (string) $dt->year;
                $mIdx = (int) $dt->month - 1;

                if (!isset($trenPerTahun[$thKey])) {
                    $trenPerTahun[$thKey] = [
                        'masuk'   => array_fill(0, 12, 0),
                        'selesai' => array_fill(0, 12, 0),
                    ];
                }

                $trenPerTahun[$thKey]['masuk'][$mIdx]++;
                if ($status === 'selesai') {
                    $trenPerTahun[$thKey]['selesai'][$mIdx]++;
                }
            }
        }

        $totalSemua = array_sum($statusCounts);

        $distribusiItems = [
            [
                'key'    => 'masuk',
                'label'  => 'Menunggu Verifikasi',
                'count'  => $statusCounts['masuk'],
                'persen' => $totalSemua > 0 ? round(($statusCounts['masuk'] / $totalSemua) * 100, 1) : 0,
                'color'  => '#f59e0b',
                'dot'    => 'bg-amber-500',
            ],
            [
                'key'    => 'investigasi',
                'label'  => 'Proses Investigasi',
                'count'  => $statusCounts['investigasi'],
                'persen' => $totalSemua > 0 ? round(($statusCounts['investigasi'] / $totalSemua) * 100, 1) : 0,
                'color'  => '#3b82f6',
                'dot'    => 'bg-blue-500',
            ],
            [
                'key'    => 'tindak_lanjut',
                'label'  => 'Menunggu Tindak Lanjut',
                'count'  => $statusCounts['tindak_lanjut'],
                'persen' => $totalSemua > 0 ? round(($statusCounts['tindak_lanjut'] / $totalSemua) * 100, 1) : 0,
                'color'  => '#06b6d4',
                'dot'    => 'bg-cyan-500',
            ],
            [
                'key'    => 'selesai',
                'label'  => 'Selesai',
                'count'  => $statusCounts['selesai'],
                'persen' => $totalSemua > 0 ? round(($statusCounts['selesai'] / $totalSemua) * 100, 1) : 0,
                'color'  => '#10b981',
                'dot'    => 'bg-emerald-500',
            ],
            [
                'key'    => 'ditolak',
                'label'  => 'Ditolak',
                'count'  => $statusCounts['ditolak'],
                'persen' => $totalSemua > 0 ? round(($statusCounts['ditolak'] / $totalSemua) * 100, 1) : 0,
                'color'  => '#ef4444',
                'dot'    => 'bg-red-500',
            ],
        ];

        return [
            'daftar_tahun'  => $daftarTahun,
            'default_tahun' => $defaultTahun,
            'bulan_labels'  => array_values(self::BULAN_LABELS),
            'tren_per_tahun'=> $trenPerTahun,
            'distribusi'    => $distribusiItems,
            'kpi'           => [
                'total'         => $totalSemua,
                'masuk'         => $statusCounts['masuk'],
                'investigasi'   => $statusCounts['investigasi'],
                'tindak_lanjut' => $statusCounts['tindak_lanjut'],
                'selesai'       => $statusCounts['selesai'],
                'ditolak'       => $statusCounts['ditolak'],
            ],
        ];
    }
}
