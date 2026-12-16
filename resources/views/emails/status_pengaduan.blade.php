<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi WBS Pemko Banjarmasin</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f1f5f9; font-family: Arial, Helvetica, sans-serif; color: #1e293b;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #f1f5f9; padding: 24px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellspacing="0" cellpadding="0" border="0" style="max-width: 600px; width: 100%; background-color: #ffffff; border-radius: 12px; overflow: hidden; border: 1px solid #e2e8f0;">

                    <!-- Header WBS Pemko Banjarmasin -->
                    <tr>
                        <td style="background-color: #0f172a; padding: 24px 28px; border-bottom: 4px solid #d97706;">
                            <p style="margin: 0; font-size: 11px; font-weight: bold; letter-spacing: 1.5px; text-transform: uppercase; color: #f59e0b;">
                                PEMERINTAH KOTA BANJARMASIN
                            </p>
                            <h1 style="margin: 6px 0 2px 0; font-size: 19px; font-weight: bold; color: #ffffff; line-height: 1.3;">
                                WBS — Whistleblowing System
                            </h1>
                            <p style="margin: 0; font-size: 12px; color: #cbd5e1;">
                                Aplikasi Manajemen Pelanggaran dan Pelaporan Pegawai
                            </p>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding: 28px;">
                            <p style="margin: 0 0 14px 0; font-size: 14px; line-height: 1.6; color: #1e293b;">
                                Yth. <strong>{{ $pengaduan->nama_pelapor ?: ($pengaduan->user->name ?? 'Pelapor') }}</strong>,
                            </p>

                            <p style="margin: 0 0 20px 0; font-size: 13.5px; line-height: 1.65; color: #475569;">
                                {{ $ringkasanPesan }}
                            </p>

                            <!-- Kotak Status -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; margin-bottom: 20px;">
                                <tr>
                                    <td style="padding: 16px 18px;">
                                        <p style="margin: 0 0 8px 0; font-size: 11px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.8px; color: #64748b;">
                                            {{ $isBaru ? 'Status Laporan Saat Ini' : 'Perubahan Status Pengaduan' }}
                                        </p>
                                        <div>
                                            @if(!$isBaru && $labelSebelum)
                                                <span style="display: inline-block; padding: 5px 10px; font-size: 11px; font-weight: bold; background-color: #e2e8f0; color: #475569; border-radius: 6px;">
                                                    {{ $labelSebelum }}
                                                </span>
                                                <span style="display: inline-block; margin: 0 6px; font-size: 13px; font-weight: bold; color: #94a3b8;">&rarr;</span>
                                            @endif
                                            <span style="display: inline-block; padding: 5px 12px; font-size: 11.5px; font-weight: bold; background-color: {{ $warnaSesudah['bg'] }}; color: {{ $warnaSesudah['text'] }}; border: 1px solid {{ $warnaSesudah['border'] }}; border-radius: 6px;">
                                                {{ $labelSesudah }}
                                            </span>
                                        </div>
                                    </td>
                                </tr>
                            </table>

                            <!-- Ringkasan Data Kasus -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border-collapse: collapse; margin-bottom: 20px; font-size: 13px;">
                                <tr>
                                    <td style="padding: 8px 0; border-bottom: 1px solid #f1f5f9; color: #64748b; width: 38%;">Kode Tiket</td>
                                    <td style="padding: 8px 0; border-bottom: 1px solid #f1f5f9; font-family: 'Courier New', monospace; font-weight: bold; color: #0f172a;">#{{ $pengaduan->kode_tiket }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 8px 0; border-bottom: 1px solid #f1f5f9; color: #64748b;">Judul Laporan</td>
                                    <td style="padding: 8px 0; border-bottom: 1px solid #f1f5f9; font-weight: bold; color: #0f172a;">{{ $pengaduan->judul_laporan }}</td>
                                </tr>
                                <tr>
                                    <td style="padding: 8px 0; border-bottom: 1px solid #f1f5f9; color: #64748b;">Kategori Pelanggaran</td>
                                    <td style="padding: 8px 0; border-bottom: 1px solid #f1f5f9; color: #334155;">{{ $pengaduan->kategori_laporan ?? '-' }}</td>
                                </tr>
                                @if($pengaduan->tingkat_pelanggaran)
                                <tr>
                                    <td style="padding: 8px 0; border-bottom: 1px solid #f1f5f9; color: #64748b;">Tingkat Pelanggaran</td>
                                    <td style="padding: 8px 0; border-bottom: 1px solid #f1f5f9; font-weight: bold; color: #334155;">{{ $pengaduan->tingkat_pelanggaran }}</td>
                                </tr>
                                @endif
                                <tr>
                                    <td style="padding: 8px 0; color: #64748b;">Waktu Pembaruan</td>
                                    <td style="padding: 8px 0; color: #334155;">{{ now()->locale('id')->isoFormat('D MMMM Y, HH:mm') }} WITA</td>
                                </tr>
                            </table>

                            <!-- Catatan / Detail Kontekstual -->
                            @if($pengaduan->status === 'ditolak' && ($pengaduan->catatan_verifikator || $pengaduan->alasan_penolakan))
                                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #fef2f2; border-left: 4px solid #ef4444; border-radius: 6px; margin-bottom: 22px;">
                                    <tr>
                                        <td style="padding: 14px 16px;">
                                            <p style="margin: 0 0 4px 0; font-size: 11px; font-weight: bold; text-transform: uppercase; color: #991b1b;">Alasan / Catatan Penolakan</p>
                                            <p style="margin: 0; font-size: 13px; line-height: 1.55; color: #7f1d1d;">{{ $pengaduan->catatan_verifikator ?: $pengaduan->alasan_penolakan }}</p>
                                        </td>
                                    </tr>
                                </table>
                            @elseif($pengaduan->status === 'investigasi' && $pengaduan->catatan_verifikator)
                                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #eff6ff; border-left: 4px solid #3b82f6; border-radius: 6px; margin-bottom: 22px;">
                                    <tr>
                                        <td style="padding: 14px 16px;">
                                            <p style="margin: 0 0 4px 0; font-size: 11px; font-weight: bold; text-transform: uppercase; color: #1e40af;">Catatan Verifikator</p>
                                            <p style="margin: 0; font-size: 13px; line-height: 1.55; color: #1e3a8a;">{{ $pengaduan->catatan_verifikator }}</p>
                                        </td>
                                    </tr>
                                </table>
                            @elseif($pengaduan->status === 'selesai' && $pengaduan->tindak_lanjut)
                                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #ecfdf5; border-left: 4px solid #10b981; border-radius: 6px; margin-bottom: 22px;">
                                    <tr>
                                        <td style="padding: 14px 16px;">
                                            <p style="margin: 0 0 6px 0; font-size: 11px; font-weight: bold; text-transform: uppercase; color: #065f46;">Ringkasan Keputusan &amp; Tindak Lanjut</p>
                                            <p style="margin: 0 0 8px 0; font-size: 13px; line-height: 1.55; color: #064e3b;">{{ $pengaduan->tindak_lanjut }}</p>
                                            <p style="margin: 0; font-size: 11.5px; color: #047857;">
                                                <strong>Pihak Penindak:</strong> {{ $pengaduan->pihak_penindak ?? '-' }}
                                                @if($pengaduan->tanggal_tindak_lanjut)
                                                    &bull; <strong>Tanggal Eksekusi:</strong> {{ \Carbon\Carbon::parse($pengaduan->tanggal_tindak_lanjut)->locale('id')->isoFormat('D MMMM Y') }}
                                                @endif
                                            </p>
                                        </td>
                                    </tr>
                                </table>
                            @endif

                            <!-- Tombol CTA Lacak -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin: 24px 0 8px 0;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ $urlLacak }}" target="_blank" style="display: inline-block; background-color: #d97706; color: #ffffff; text-decoration: none; font-size: 13px; font-weight: bold; padding: 12px 26px; border-radius: 8px;">
                                            Lacak Perkembangan Kasus
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f8fafc; padding: 18px 28px; border-top: 1px solid #e2e8f0; text-align: center;">
                            <p style="margin: 0 0 4px 0; font-size: 11px; color: #64748b; line-height: 1.5;">
                                Email ini dikirim secara otomatis oleh sistem <strong>WBS Pemerintah Kota Banjarmasin</strong>. Mohon tidak membalas email ini.
                            </p>
                            <p style="margin: 0; font-size: 10.5px; color: #94a3b8;">
                                Kerahasiaan identitas pelapor dan isi pengaduan dijamin oleh Inspektorat Kota Banjarmasin.
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
