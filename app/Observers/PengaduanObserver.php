<?php

namespace App\Observers;

use App\Mail\StatusPengaduanNotification;
use App\Models\Pengaduan;
use App\Services\AuditLogger;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class PengaduanObserver
{
    /**
     * Kirim email konfirmasi penerimaan & kode tiket saat pengaduan baru dibuat.
     */
    public function created(Pengaduan $pengaduan): void
    {
        $this->kirimNotifikasiEmail(
            pengaduan: $pengaduan,
            statusSebelum: null,
            statusSesudah: (string) ($pengaduan->status ?: 'masuk'),
            isBaru: true
        );
    }

    /**
     * Kirim email notifikasi ke pelapor setiap kali kolom status pengaduan berubah.
     */
    public function updated(Pengaduan $pengaduan): void
    {
        if (!$pengaduan->wasChanged('status')) {
            return;
        }

        $statusSebelum = $pengaduan->getOriginal('status');
        $statusSesudah = (string) $pengaduan->status;

        if ($statusSebelum === $statusSesudah) {
            return;
        }

        $this->kirimNotifikasiEmail(
            pengaduan: $pengaduan,
            statusSebelum: $statusSebelum,
            statusSesudah: $statusSesudah,
            isBaru: false
        );
    }

    protected function kirimNotifikasiEmail(
        Pengaduan $pengaduan,
        ?string $statusSebelum,
        string $statusSesudah,
        bool $isBaru
    ): void {
        $recipientEmail = trim((string) ($pengaduan->email ?: ($pengaduan->user->email ?? '')));

        if ($recipientEmail === '' || !filter_var($recipientEmail, FILTER_VALIDATE_EMAIL)) {
            return;
        }

        try {
            Mail::to($recipientEmail)->send(
                new StatusPengaduanNotification($pengaduan, $statusSebelum, $statusSesudah, $isBaru)
            );

            $labelBaru = StatusPengaduanNotification::labelStatus($statusSesudah);
            $deskripsi = $isBaru
                ? "Sistem mengirim email konfirmasi pengaduan baru ({$pengaduan->kode_tiket}) ke {$recipientEmail}."
                : "Sistem mengirim notifikasi email perubahan status kasus {$pengaduan->kode_tiket} menjadi \"{$labelBaru}\" ke {$recipientEmail}.";

            AuditLogger::record(
                modul: 'Notifikasi',
                aksi: 'SEND_EMAIL',
                deskripsi: $deskripsi,
                pengaduan: $pengaduan,
                statusSebelum: $statusSebelum,
                statusSesudah: $statusSesudah,
                dataBaru: [
                    'email_tujuan' => $recipientEmail,
                    'jenis'        => $isBaru ? 'konfirmasi_pengaduan_baru' : 'perubahan_status',
                    'mailer'       => config('mail.default'),
                ]
            );
        } catch (\Throwable $e) {
            Log::warning('Gagal mengirim notifikasi email status pengaduan', [
                'kode_tiket'   => $pengaduan->kode_tiket,
                'email_tujuan' => $recipientEmail,
                'error'        => $e->getMessage(),
            ]);

            AuditLogger::record(
                modul: 'Notifikasi',
                aksi: 'SEND_EMAIL',
                deskripsi: "Gagal mengirim notifikasi email untuk kasus {$pengaduan->kode_tiket} ke {$recipientEmail}: {$e->getMessage()}",
                pengaduan: $pengaduan,
                statusSebelum: $statusSebelum,
                statusSesudah: $statusSesudah,
                dataBaru: [
                    'email_tujuan' => $recipientEmail,
                    'status_kirim' => 'gagal',
                    'mailer'       => config('mail.default'),
                ]
            );
        }
    }
}
