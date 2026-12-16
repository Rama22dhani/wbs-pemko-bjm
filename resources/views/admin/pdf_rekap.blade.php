<!DOCTYPE html>
<html>
<head>
    <title>{{ $title }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; line-height: 1.4; color: #333; }
        
        /* STYLE KHUSUS KOP SURAT */
        .kop-surat { width: 100%; padding-bottom: 5px; border-collapse: collapse; }
        .kop-surat td { border: none; padding: 0; vertical-align: middle; }
        .kop-surat h2 { font-size: 13px; margin: 0; text-transform: uppercase; font-weight: bold; letter-spacing: 0.5px; }
        .kop-surat h1 { font-size: 15px; margin: 2px 0; text-transform: uppercase; font-weight: bold; letter-spacing: 0.5px; white-space: nowrap; }
        .kop-surat p { font-size: 9.5px; margin: 1px 0 0 0; color: #333; line-height: 1.3; }
        .garis-kop { border-top: 2.5px solid #000; border-bottom: 1px solid #000; height: 1.5px; margin-bottom: 20px; margin-top: 4px; }

        .title { text-align: center; font-weight: bold; font-size: 12px; margin-bottom: 15px; text-transform: uppercase; text-decoration: underline; }
        
        /* STYLE TABEL DATA REKAP */
        table.data-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        table.data-table th, table.data-table td { padding: 7px 6px; border: 1px solid #333; text-align: left; vertical-align: top; }
        table.data-table th { background-color: #f2f2f2; font-weight: bold; text-align: center; text-transform: uppercase; font-size: 9.5px; }
        
        .center { text-align: center; }
        .ttd-box { page-break-inside: avoid; margin-top: 25px; width: 100%; border-collapse: collapse; }
        .ttd-box td { border: none; }
        
        @if(in_array($kategori, ['master_pegawai', 'log_aktivitas', 'investigasi', 'kasus', 'tindaklanjut', 'tanggapan', 'rekap_kategori_bulanan', 'rekap_waktu_triwulan']))
            @page { size: A4 landscape; margin: 14mm 15mm; }
        @else
            @page { size: A4 portrait; }
        @endif

        @if(in_array($kategori, ['investigasi', 'kasus', 'tindaklanjut', 'tanggapan', 'rekap_kategori_bulanan', 'rekap_waktu_triwulan', 'rekap_persentase_semester']))
            table.data-table th, table.data-table td { padding: 7px 6px; font-size: 9px; line-height: 1.45; word-wrap: break-word; }
            table.data-table th { font-size: 8.5px; letter-spacing: 0.3px; }
        @endif
    </style>
</head>
<body>

    <table class="kop-surat">
        <tr>
            <td style="width: 10%; text-align: center;">
                <img src="{{ public_path('images/logo-bjm.png') }}" alt="Logo Banjarmasin" style="width: 60px; height: auto;">
            </td>
            <td style="width: 90%; text-align: center; padding-right: 10%;">
                <h2>PEMERINTAH KOTA BANJARMASIN</h2>
                <h1>MANAJEMEN PELANGGARAN DAN PELAPORAN PEGAWAI</h1>
                <p>Alamat : Jalan R. E. Martadinata No. 1 - Banjarmasin 70111<br>
                Website : banjarmasinkota.go.id, Email : inspektorat@banjarmasinkota.go.id</p>
            </td>
        </tr>
    </table>
    <div class="garis-kop"></div>

    <div class="title" style="margin-bottom: {{ !empty($filterSummary) ? '4px' : '15px' }};">{{ $title }}</div>
    @if(!empty($filterSummary))
        <div style="text-align: center; font-size: 9px; color: #555; margin-bottom: 14px;">{{ $filterSummary }}</div>
    @endif

    @if($kategori == 'pegawai')
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 35%;">Nama Pengguna / Akses</th>
                    <th style="width: 35%;">Alamat Email (Login)</th>
                    <th style="width: 25%;">Peran Sistem</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $index => $d)
                    <tr>
                        <td class="center">{{ $index + 1 }}</td>
                        <td><strong>{{ $d->name }}</strong></td>
                        <td>{{ $d->email }}</td>
                        <td class="center">{{ strtoupper(str_replace('_', ' ', $d->peran)) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="center" style="font-style: italic; color: #777; padding: 15px;">Belum ada akun pengawas terdaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    @elseif($kategori == 'pengguna')
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 35%;">Nama Pelapor</th>
                    <th style="width: 35%;">Alamat Email</th>
                    <th style="width: 25%;">Tanggal Bergabung</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $index => $d)
                    <tr>
                        <td class="center">{{ $index + 1 }}</td>
                        <td><strong>{{ $d->name }}</strong></td>
                        <td>{{ $d->email }}</td>
                        <td class="center">{{ \Carbon\Carbon::parse($d->created_at)->locale('id')->isoFormat('D MMMM Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="center" style="font-style: italic; color: #777; padding: 15px;">Belum ada pelapor yang mendaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    @elseif($kategori == 'master_pegawai')
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 3%; font-size: 8px;">No</th>
                    <th style="width: 11%; font-size: 8px;">NIP</th>
                    <th style="width: 14%; font-size: 8px;">Nama</th>
                    <th style="width: 9%; font-size: 8px;">Jenis Kelamin</th>
                    <th style="width: 10%; font-size: 8px;">TTL</th>
                    <th style="width: 16%; font-size: 8px;">Alamat</th>
                    <th style="width: 9%; font-size: 8px;">Status</th>
                    <th style="width: 11%; font-size: 8px;">Instansi</th>
                    <th style="width: 10%; font-size: 8px;">Jabatan</th>
                    <th style="width: 7%; font-size: 8px;">Akun</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $index => $d)
                    <tr>
                        <td class="center" style="font-size: 9px;">{{ $index + 1 }}</td>
                        <td style="font-size: 9px; color: #444;">{{ $d->nip }}</td>
                        <td style="font-size: 9px;"><strong>{{ $d->nama_pegawai }}</strong></td>
                        <td style="font-size: 9px;">{{ $d->jenis_kelamin ?? '-' }}</td>
                        <td style="font-size: 9px;">{{ $d->tempat_lahir ? $d->tempat_lahir . ', ' : '' }}{{ $d->tanggal_lahir ? \Carbon\Carbon::parse($d->tanggal_lahir)->format('d-m-Y') : '-' }}</td>
                        <td style="font-size: 9px;">{{ $d->alamat ?? '-' }}</td>
                        <td class="center" style="font-size: 9px;">{{ $d->status_kepegawaian }}</td>
                        <td style="font-size: 9px;">{{ $d->instansi->nama_instansi ?? '-' }}</td>
                        <td style="font-size: 9px;">{{ $d->jabatan }}</td>
                        <td class="center" style="font-size: 9px;">
                            @if($d->user)
                                Terhubung
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="center" style="font-style: italic; color: #777; padding: 15px;">Belum ada master data pegawai.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    @elseif($kategori == 'kategori')
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 30%;">Nama Kategori Pelanggaran</th>
                    <th style="width: 15%;">Total Kasus</th>
                    <th style="width: 50%;">Rincian Status Penanganan</th>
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
                    <tr>
                        <td class="center">{{ $index + 1 }}</td>
                        <td><strong>{{ $d->nama_kategori }}</strong></td>
                        <td class="center"><strong>{{ $total }}</strong> Kasus</td>
                        <td>
                            - Selesai: <strong>{{ $selesai }}</strong><br>
                            - Menunggu Tindak Lanjut: <strong>{{ $tindak_lanjut }}</strong><br>
                            - Proses Audit/Investigasi: <strong>{{ $investigasi }}</strong><br>
                            - Masuk / Verifikasi: <strong>{{ $masuk }}</strong><br>
                            - Ditolak: <strong>{{ $ditolak }}</strong>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="center" style="font-style: italic; color: #777; padding: 15px;">Belum ada data kategori pelanggaran.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    @elseif($kategori == 'instansi')
        <table class="data-table">
            <thead>
                    <th style="width: 5%;">No</th>
                    <th style="width: 35%;">Nama Instansi</th>
                    <th style="width: 20%;">Singkatan</th>
                    <th style="width: 20%;">Total Orang/Pegawai</th>
                    <th style="width: 20%;">Total Kasus</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $index => $d)
                    <tr>
                        <td class="center">{{ $index + 1 }}</td>
                        <td><strong>{{ $d->nama_instansi }}</strong></td>
                        <td class="center">{{ $d->singkatan ?? '-' }}</td>
                        <td class="center"><strong>{{ $d->pegawais_count }}</strong> Orang</td>
                        <td class="center"><strong>{{ $d->pengaduans_count }}</strong> Kasus</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="center" style="font-style: italic; color: #777; padding: 15px;">Belum ada data instansi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    @elseif($kategori == 'log_aktivitas')
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 4%; font-size: 8px;">No</th>
                    <th style="width: 12%; font-size: 8px;">Waktu</th>
                    <th style="width: 15%; font-size: 8px;">Pengguna (Peran)</th>
                    <th style="width: 11%; font-size: 8px;">Modul / Aksi</th>
                    <th style="width: 11%; font-size: 8px;">Kode Kasus</th>
                    <th style="width: 13%; font-size: 8px;">Transisi Status</th>
                    <th style="width: 24%; font-size: 8px;">Deskripsi Aktivitas</th>
                    <th style="width: 10%; font-size: 8px;">IP Address</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $index => $d)
                    <tr>
                        <td class="center" style="font-size: 8.5px;">{{ $index + 1 }}</td>
                        <td class="center" style="font-size: 8.5px; font-family: monospace;">{{ $d->created_at ? $d->created_at->format('d/m/Y H:i:s') : '-' }}</td>
                        <td style="font-size: 8.5px;"><strong>{{ $d->nama_pengguna }}</strong><br><span style="color: #555; text-transform: uppercase;">({{ $d->peran_pengguna ?? 'sistem' }})</span></td>
                        <td class="center" style="font-size: 8.5px;">{{ $d->modul }}<br><strong>{{ $d->aksi }}</strong></td>
                        <td class="center" style="font-size: 8.5px; font-family: monospace; font-weight: bold;">{{ $d->kode_tiket ?? '-' }}</td>
                        <td class="center" style="font-size: 8px; text-transform: uppercase;">
                            @if($d->status_sebelum || $d->status_sesudah)
                                {{ $d->status_sebelum ?? 'BARU' }} &rarr; {{ $d->status_sesudah ?? 'HAPUS' }}
                            @else
                                -
                            @endif
                        </td>
                        <td style="font-size: 8.5px;">{{ $d->deskripsi }}</td>
                        <td class="center" style="font-size: 8px; font-family: monospace;">{{ $d->ip_address ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="center" style="font-style: italic; color: #777; padding: 15px;">Belum ada data log aktivitas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    @elseif($kategori == 'investigasi')
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 3%;">No</th>
                    <th style="width: 11%;">Kode &amp; Investigator</th>
                    <th style="width: 17%;">Judul Kasus &amp; Instansi Terlapor</th>
                    <th style="width: 24%;">Fakta Lapangan</th>
                    <th style="width: 21%;">Pihak Terkait / Saksi</th>
                    <th style="width: 24%;">Kesimpulan Akhir</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $index => $d)
                    <tr>
                        <td class="center">{{ $index + 1 }}</td>
                        <td>
                            <div style="font-family: monospace; font-weight: bold; font-size: 9.5px; white-space: nowrap; margin-bottom: 4px;">{{ $d->kode_tiket }}</div>
                            @if($d->tingkat_pelanggaran)
                                <div style="font-size: 8px; font-weight: bold; text-transform: uppercase; color: #555; margin-bottom: 4px;">Tingkat: {{ $d->tingkat_pelanggaran }}</div>
                            @endif
                            <div style="font-size: 8px; color: #444;">
                                <strong>Investigator:</strong><br>
                                {{ $d->investigator->name ?? 'Tim Lapangan' }}
                            </div>
                        </td>
                        <td>
                            <div style="font-weight: bold; margin-bottom: 5px;">{{ $d->judul_laporan }}</div>
                            <div style="font-size: 8.5px; color: #333; border-top: 1px dashed #ccc; padding-top: 4px;">
                                <strong>Instansi Terlapor:</strong><br>
                                {{ $d->instansi->nama_instansi ?? '-' }}
                                @if($d->instansi && $d->instansi->singkatan)
                                    <span style="color: #555;">({{ $d->instansi->singkatan }})</span>
                                @endif
                            </div>
                        </td>
                        <td style="text-align: justify;">{{ $d->fakta_lapangan ?? '-' }}</td>
                        <td style="text-align: justify;">{{ $d->pihak_terlibat ?? '-' }}</td>
                        <td style="text-align: justify;">{{ $d->kesimpulan ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="center" style="font-style: italic; color: #777; padding: 15px;">Belum ada arsip data untuk kategori rekapitulasi ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    @elseif($kategori == 'kasus')
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 3%;">No</th>
                    <th style="width: 12%;">Kode &amp; Tgl Masuk</th>
                    <th style="width: 12%;">Nama Pelapor</th>
                    <th style="width: 21%;">Judul Kasus &amp; Lokasi</th>
                    <th style="width: 36%;">Deskripsi Laporan</th>
                    <th style="width: 7%;">Tingkat</th>
                    <th style="width: 9%;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $index => $d)
                    <tr>
                        <td class="center">{{ $index + 1 }}</td>
                        <td>
                            <div style="font-family: monospace; font-weight: bold; font-size: 9.5px; white-space: nowrap; margin-bottom: 4px;">{{ $d->kode_tiket }}</div>
                            <div style="font-size: 8px; color: #444;">
                                <strong>Tgl Masuk:</strong><br>
                                {{ \Carbon\Carbon::parse($d->created_at)->format('d/m/Y') }}
                            </div>
                        </td>
                        <td>
                            <div style="font-weight: bold;">{{ $d->user->name ?? ($d->nama_pelapor ?: 'Anonim') }}</div>
                            @if($d->kategori_laporan)
                                <div style="font-size: 8px; color: #555; border-top: 1px dashed #ccc; padding-top: 4px; margin-top: 4px;">
                                    {{ $d->kategori_laporan }}
                                </div>
                            @endif
                        </td>
                        <td>
                            <div style="font-weight: bold; margin-bottom: 5px;">{{ $d->judul_laporan }}</div>
                            <div style="font-size: 8.5px; color: #333; border-top: 1px dashed #ccc; padding-top: 4px;">
                                <strong>Lokasi Kejadian:</strong><br>
                                {{ $d->lokasi_kejadian ?? '-' }}
                            </div>
                        </td>
                        <td style="text-align: justify;">{{ $d->isi_laporan ?? '-' }}</td>
                        <td class="center" style="font-weight: bold;">{{ $d->tingkat_pelanggaran ?? '-' }}</td>
                        <td class="center" style="font-weight: bold; text-transform: uppercase; font-size: 8px;">
                            {{ $d->status == 'tindak_lanjut' ? 'MENUNGGU TINDAK LANJUT' : strtoupper(str_replace('_', ' ', $d->status)) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="center" style="font-style: italic; color: #777; padding: 15px;">Belum ada arsip data untuk kategori rekapitulasi ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    @elseif($kategori == 'tindaklanjut')
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 3%;">No</th>
                    <th style="width: 12%;">Kode &amp; Tgl Eksekusi</th>
                    <th style="width: 23%;">Judul Kasus &amp; Instansi Terlapor</th>
                    <th style="width: 18%;">Instansi Penindak</th>
                    <th style="width: 35%;">Sanksi / Keputusan Final</th>
                    <th style="width: 9%;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $index => $d)
                    <tr>
                        <td class="center">{{ $index + 1 }}</td>
                        <td>
                            <div style="font-family: monospace; font-weight: bold; font-size: 9.5px; white-space: nowrap; margin-bottom: 4px;">{{ $d->kode_tiket }}</div>
                            @if($d->tingkat_pelanggaran)
                                <div style="font-size: 8px; font-weight: bold; text-transform: uppercase; color: #555; margin-bottom: 4px;">Tingkat: {{ $d->tingkat_pelanggaran }}</div>
                            @endif
                            <div style="font-size: 8px; color: #444;">
                                <strong>Tgl Eksekusi:</strong><br>
                                {{ $d->tanggal_tindak_lanjut ? \Carbon\Carbon::parse($d->tanggal_tindak_lanjut)->format('d/m/Y') : '-' }}
                            </div>
                        </td>
                        <td>
                            <div style="font-weight: bold; margin-bottom: 5px;">{{ $d->judul_laporan }}</div>
                            <div style="font-size: 8.5px; color: #333; border-top: 1px dashed #ccc; padding-top: 4px;">
                                <strong>Instansi Terlapor:</strong><br>
                                {{ $d->instansi->nama_instansi ?? '-' }}
                                @if($d->instansi && $d->instansi->singkatan)
                                    <span style="color: #555;">({{ $d->instansi->singkatan }})</span>
                                @endif
                            </div>
                        </td>
                        <td>{{ $d->pihak_penindak ?? '-' }}</td>
                        <td style="text-align: justify;">{{ $d->tindak_lanjut ?? '-' }}</td>
                        <td class="center" style="font-weight: bold; text-transform: uppercase; font-size: 8px;">
                            {{ $d->status == 'tindak_lanjut' ? 'MENUNGGU TINDAK LANJUT' : strtoupper(str_replace('_', ' ', $d->status)) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="center" style="font-style: italic; color: #777; padding: 15px;">Belum ada arsip data untuk kategori rekapitulasi ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    @elseif($kategori == 'tanggapan')
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 3%;">No</th>
                    <th style="width: 11%;">Kode Kasus</th>
                    <th style="width: 25%;">Nama Pengirim &amp; Judul Kasus</th>
                    <th style="width: 42%;">Isi Informasi Tambahan / Susulan</th>
                    <th style="width: 10%;">Tanggal</th>
                    <th style="width: 9%;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $index => $d)
                    <tr>
                        <td class="center">{{ $index + 1 }}</td>
                        <td>
                            <div style="font-family: monospace; font-weight: bold; font-size: 9.5px; white-space: nowrap; margin-bottom: 4px;">{{ $d->kode_tiket }}</div>
                            @if($d->kategori_laporan)
                                <div style="font-size: 8px; color: #555; border-top: 1px dashed #ccc; padding-top: 4px;">
                                    {{ $d->kategori_laporan }}
                                </div>
                            @endif
                        </td>
                        <td>
                            <div style="font-weight: bold; margin-bottom: 5px;">{{ $d->user->name ?? ($d->nama_pelapor ?: 'Anonim') }}</div>
                            <div style="font-size: 8.5px; color: #333; border-top: 1px dashed #ccc; padding-top: 4px;">
                                <strong>Judul Kasus:</strong><br>
                                {{ $d->judul_laporan ?? '-' }}
                            </div>
                        </td>
                        <td style="text-align: justify;">{{ $d->pesan_susulan ?? '-' }}</td>
                        <td style="font-size: 8px; color: #333; white-space: nowrap;">
                            <div style="margin-bottom: 4px;">
                                <strong>Masuk:</strong><br>
                                {{ $d->created_at ? \Carbon\Carbon::parse($d->created_at)->format('d/m/Y') : '-' }}
                            </div>
                            <div style="border-top: 1px dashed #ccc; padding-top: 4px;">
                                <strong>Update:</strong><br>
                                {{ $d->updated_at ? \Carbon\Carbon::parse($d->updated_at)->format('d/m/Y') : '-' }}
                            </div>
                        </td>
                        <td class="center" style="font-weight: bold; text-transform: uppercase; font-size: 8px;">
                            {{ $d->status == 'tindak_lanjut' ? 'MENUNGGU TINDAK LANJUT' : strtoupper(str_replace('_', ' ', $d->status)) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="center" style="font-style: italic; color: #777; padding: 15px;">Belum ada arsip data untuk kategori rekapitulasi ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    @elseif($kategori == 'rekap_kategori_bulanan' && !empty($analitik))
        <p style="font-size: 9.5px; color: #444; margin: 0 0 10px 0;">
            <strong>Periode:</strong> Januari – Desember {{ $analitik['tahun'] }} &nbsp;|&nbsp;
            <strong>Total Pengaduan Masuk:</strong> {{ $analitik['grand_total'] }} Kasus
        </p>
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 4%;">No</th>
                    <th style="width: 24%;">Kategori Pelanggaran</th>
                    @foreach($analitik['bulan_labels'] as $lbl)
                        <th style="width: 5.3%;">{{ $lbl }}</th>
                    @endforeach
                    <th style="width: 8.4%;">Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($analitik['rows'] as $index => $row)
                    <tr>
                        <td class="center">{{ $index + 1 }}</td>
                        <td><strong>{{ $row['nama_kategori'] }}</strong></td>
                        @for($m = 1; $m <= 12; $m++)
                            <td class="center" style="{{ $row['bulan'][$m] > 0 ? 'font-weight: bold; color: #000;' : 'color: #999;' }}">{{ $row['bulan'][$m] }}</td>
                        @endfor
                        <td class="center" style="font-weight: bold; background-color: #f9f9f9;">{{ $row['total'] }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="15" class="center" style="font-style: italic; color: #777; padding: 15px;">Belum ada data kategori pelanggaran.</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr style="background-color: #f2f2f2; font-weight: bold;">
                    <td colspan="2" style="text-align: right; text-transform: uppercase;">Total Pengaduan per Bulan</td>
                    @for($m = 1; $m <= 12; $m++)
                        <td class="center">{{ $analitik['total_per_bulan'][$m] }}</td>
                    @endfor
                    <td class="center" style="background-color: #e9e9e9;">{{ $analitik['grand_total'] }}</td>
                </tr>
            </tfoot>
        </table>
        <p style="font-size: 8.5px; color: #555; margin-top: -10px;">
            <em>Catatan: Jumlah pengaduan dihitung berdasarkan tanggal laporan masuk pada masing-masing bulan dalam tahun {{ $analitik['tahun'] }}.</em>
        </p>

    @elseif($kategori == 'rekap_waktu_triwulan' && !empty($analitik))
        <p style="font-size: 9.5px; color: #444; margin: 0 0 10px 0;">
            <strong>Periode:</strong> Triwulan I – IV Tahun {{ $analitik['tahun'] }} &nbsp;|&nbsp;
            <strong>Total Kasus Selesai:</strong> {{ $analitik['overall_total'] }} Kasus &nbsp;|&nbsp;
            <strong>Rata-Rata Keseluruhan:</strong> {{ $analitik['overall_avg'] !== null ? number_format($analitik['overall_avg'], 1, ',', '.') . ' Hari' : '-' }}
        </p>
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 4%;">No</th>
                    <th style="width: 28%;">Instansi / SKPD Terlapor</th>
                    <th style="width: 13%;">TW I<br>(Jan – Mar)</th>
                    <th style="width: 13%;">TW II<br>(Apr – Jun)</th>
                    <th style="width: 13%;">TW III<br>(Jul – Sep)</th>
                    <th style="width: 13%;">TW IV<br>(Okt – Des)</th>
                    <th style="width: 16%;">Rata-Rata Tahunan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($analitik['rows'] as $index => $row)
                    <tr>
                        <td class="center">{{ $index + 1 }}</td>
                        <td>
                            <strong>{{ $row['nama_instansi'] }}</strong>
                            @if(!empty($row['singkatan']))
                                <span style="color: #555; font-size: 8px;">({{ $row['singkatan'] }})</span>
                            @endif
                        </td>
                        @for($q = 1; $q <= 4; $q++)
                            @php $cell = $row['triwulan'][$q]; @endphp
                            <td class="center">
                                @if($cell['count'] > 0)
                                    <strong>{{ number_format($cell['avg'], 1, ',', '.') }} hari</strong><br>
                                    <span style="font-size: 8px; color: #555;">({{ $cell['count'] }} kasus)</span>
                                @else
                                    <span style="color: #999;">-</span>
                                @endif
                            </td>
                        @endfor
                        <td class="center" style="background-color: #f9f9f9;">
                            @if($row['total_kasus'] > 0)
                                <strong>{{ number_format($row['avg_tahunan'], 1, ',', '.') }} hari</strong><br>
                                <span style="font-size: 8px; color: #555;">({{ $row['total_kasus'] }} kasus)</span>
                            @else
                                <span style="color: #999;">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="center" style="font-style: italic; color: #777; padding: 15px;">Belum ada data instansi.</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr style="background-color: #f2f2f2; font-weight: bold;">
                    <td colspan="2" style="text-align: right; text-transform: uppercase;">Rata-Rata Keseluruhan</td>
                    @for($q = 1; $q <= 4; $q++)
                        @php $ov = $analitik['overall_per_triwulan'][$q]; @endphp
                        <td class="center">
                            @if($ov['count'] > 0)
                                {{ number_format($ov['avg'], 1, ',', '.') }} hari<br>
                                <span style="font-size: 8px; font-weight: normal; color: #444;">({{ $ov['count'] }} kasus)</span>
                            @else
                                -
                            @endif
                        </td>
                    @endfor
                    <td class="center" style="background-color: #e9e9e9;">
                        @if($analitik['overall_total'] > 0)
                            {{ number_format($analitik['overall_avg'], 1, ',', '.') }} hari<br>
                            <span style="font-size: 8px; font-weight: normal; color: #444;">({{ $analitik['overall_total'] }} kasus)</span>
                        @else
                            -
                        @endif
                    </td>
                </tr>
            </tfoot>
        </table>
        <p style="font-size: 8.5px; color: #555; margin-top: -10px;">
            <em>Catatan: Durasi dihitung dari selisih hari antara tanggal pengaduan masuk hingga tanggal tindak lanjut (khusus kasus berstatus Selesai), dikelompokkan berdasarkan triwulan tanggal masuk.</em>
        </p>

    @elseif($kategori == 'rekap_persentase_semester' && !empty($analitik))
        <p style="font-size: 9.5px; color: #444; margin: 0 0 10px 0;">
            <strong>Periode:</strong> Semester I &amp; Semester II Tahun {{ $analitik['tahun'] }} &nbsp;|&nbsp;
            <strong>Rasio Penyelesaian Tahunan:</strong> {{ number_format($analitik['tahunan']['persentase_selesai'], 1, ',', '.') }}%
        </p>
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 28%;">Periode Semester</th>
                    <th style="width: 13%;">Total Masuk</th>
                    <th style="width: 13%;">Selesai</th>
                    <th style="width: 15%;">Dalam Proses</th>
                    <th style="width: 13%;">Ditolak</th>
                    <th style="width: 18%;">Persentase Selesai</th>
                </tr>
            </thead>
            <tbody>
                @foreach($analitik['semesters'] as $sem)
                    <tr>
                        <td>
                            <strong>{{ $sem['kode'] }}</strong><br>
                            <span style="font-size: 8px; color: #555;">{{ $sem['periode'] }}</span>
                        </td>
                        <td class="center"><strong>{{ $sem['total_masuk'] }}</strong></td>
                        <td class="center"><strong>{{ $sem['selesai'] }}</strong></td>
                        <td class="center">{{ $sem['diproses'] }}</td>
                        <td class="center">{{ $sem['ditolak'] }}</td>
                        <td class="center" style="font-weight: bold; background-color: #f9f9f9;">
                            {{ number_format($sem['persentase_selesai'], 1, ',', '.') }}%
                        </td>
                    </tr>
                @endforeach
            </tbody>
            @php $thn = $analitik['tahunan']; @endphp
            <tfoot>
                <tr style="background-color: #f2f2f2; font-weight: bold;">
                    <td style="text-transform: uppercase;">{{ $thn['kode'] }} ({{ $analitik['tahun'] }})</td>
                    <td class="center">{{ $thn['total_masuk'] }}</td>
                    <td class="center">{{ $thn['selesai'] }}</td>
                    <td class="center">{{ $thn['diproses'] }}</td>
                    <td class="center">{{ $thn['ditolak'] }}</td>
                    <td class="center" style="background-color: #e9e9e9;">{{ number_format($thn['persentase_selesai'], 1, ',', '.') }}%</td>
                </tr>
            </tfoot>
        </table>
        <p style="font-size: 8.5px; color: #555; margin-top: -10px;">
            <em>Catatan: Persentase Selesai dihitung dengan rumus (Jumlah Kasus Selesai &divide; Total Kasus Masuk pada semester) &times; 100%.</em>
        </p>

    @else
        <table class="data-table">
            <thead>
                <tr>
                    <th style="width: 5%;">No</th>
                    <th style="width: 15%;">Kode Kasus</th>
                    <th style="width: 25%;">Judul Laporan / Kasus</th>
                    @if($kategori == 'bukti')
                        <th style="width: 18%;">Bukti Awal</th>
                        <th style="width: 18%;">Bukti Tambahan</th>
                        <th style="width: 19%;">Bukti Investigasi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse($data as $index => $d)
                    <tr>
                        <td class="center">{{ $index + 1 }}</td>
                        <td style="font-family: monospace; font-weight: bold;">{{ $d->kode_tiket }}</td>
                        <td>{{ $d->judul_laporan }}</td>
                        
                        @if($kategori == 'bukti')
                                @php
                                    $extBukti = $d->lampiran_bukti ? strtolower(pathinfo($d->lampiran_bukti, PATHINFO_EXTENSION)) : '';
                                    $extSusulan = $d->lampiran_susulan ? strtolower(pathinfo($d->lampiran_susulan, PATHINFO_EXTENSION)) : '';
                                    $extInvestigasi = $d->bukti_investigasi ? strtolower(pathinfo($d->bukti_investigasi, PATHINFO_EXTENSION)) : '';

                                    $labelBukti = '[-] Tidak Ada';
                                    if ($d->lampiran_bukti) {
                                        if ($extBukti === 'pdf') $labelBukti = '[ADA] Tersedia PDF';
                                        elseif (in_array($extBukti, ['doc', 'docx'])) $labelBukti = '[ADA] Tersedia Word';
                                        elseif (in_array($extBukti, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) $labelBukti = '[ADA] Tersedia Foto';
                                        else $labelBukti = '[ADA] Tersedia File';
                                    }

                                    $labelSusulan = '[-] Tidak Ada';
                                    if ($d->lampiran_susulan) {
                                        if ($extSusulan === 'pdf') $labelSusulan = '[ADA] Tersedia PDF';
                                        elseif (in_array($extSusulan, ['doc', 'docx'])) $labelSusulan = '[ADA] Tersedia Word';
                                        elseif (in_array($extSusulan, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) $labelSusulan = '[ADA] Tersedia Foto';
                                        else $labelSusulan = '[ADA] Tersedia File';
                                    }

                                    $labelInvestigasi = '[-] Tidak Ada';
                                    if ($d->bukti_investigasi) {
                                        if ($extInvestigasi === 'pdf') $labelInvestigasi = '[ADA] Tersedia PDF';
                                        elseif (in_array($extInvestigasi, ['doc', 'docx'])) $labelInvestigasi = '[ADA] Tersedia Word';
                                        elseif (in_array($extInvestigasi, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) $labelInvestigasi = '[ADA] Tersedia Foto';
                                        else $labelInvestigasi = '[ADA] Tersedia File';
                                    }
                                @endphp
                                <td class="center" style="font-weight: bold;">{{ $labelBukti }}</td>
                                <td class="center" style="font-weight: bold;">{{ $labelSusulan }}</td>
                                <td class="center" style="font-weight: bold;">{{ $labelInvestigasi }}</td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="center" style="font-style: italic; color: #777; padding: 15px;">Belum ada arsip data untuk kategori rekapitulasi ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    @endif

    <table class="ttd-box">
        <tr>
            <td style="width: 55%;"></td>
            <td style="width: 45%; text-align: center; font-size: 11px; line-height: 1.5;">
                Banjarmasin, {{ \Carbon\Carbon::now()->locale('id')->isoFormat('D MMMM Y') }}<br>
                Mengetahui,<br>
                <strong>Kepala Inspektorat Kota Banjarmasin</strong><br><br><br><br><br>
                <strong style="text-decoration: underline;">Drs. Dolly Syahbana, MM</strong><br>
                NIP. 196606011986021009
            </td>
        </tr>
    </table>

</body>
</html>