<?php

namespace App\Mail;

use App\Models\Pengaduan;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class StatusPengaduanNotification extends Mailable
{
    use Queueable, SerializesModels;

    public Pengaduan $pengaduan;
    public ?string $statusSebelum;
    public string $statusSesudah;
    public bool $isBaru;

    public function __construct(
        Pengaduan $pengaduan,
        ?string $statusSebelum,
        string $statusSesudah,
        bool $isBaru = false
    ) {
        $this->pengaduan = $pengaduan;
        $this->statusSebelum = $statusSebelum;
        $this->statusSesudah = $statusSesudah;
        $this->isBaru = $isBaru;
    }

    public static function labelStatus(?string $status): string
    {
        return match ($status) {
            'masuk', 'pending', 'verifikasi' => 'Menunggu Verifikasi',
            'investigasi'                    => 'Proses Investigasi',
            'tindak_lanjut'                  => 'Menunggu Tindak Lanjut',
            'selesai'                        => 'Selesai Ditindaklanjuti',
            'ditolak'                        => 'Ditolak',
            default                          => $status ? ucfirst(str_replace('_', ' ', $status)) : '-',
        };
    }

    public static function warnaStatus(?string $status): array
    {
        return match ($status) {
            'masuk', 'pending', 'verifikasi' => ['bg' => '#fef3c7', 'text' => '#92400e', 'border' => '#fcd34d'],
            'investigasi'                    => ['bg' => '#dbeafe', 'text' => '#1e40af', 'border' => '#93c5fd'],
            'tindak_lanjut'                  => ['bg' => '#cffafe', 'text' => '#155e75', 'border' => '#67e8f9'],
            'selesai'                        => ['bg' => '#d1fae5', 'text' => '#065f46', 'border' => '#6ee7b7'],
            'ditolak'                        => ['bg' => '#fee2e2', 'text' => '#991b1b', 'border' => '#fca5a5'],
            default                          => ['bg' => '#f1f5f9', 'text' => '#334155', 'border' => '#cbd5e1'],
        };
    }

    public function envelope(): Envelope
    {
        $labelBaru = self::labelStatus($this->statusSesudah);

        $subject = $this->isBaru
            ? "[WBS Pemko Banjarmasin] Konfirmasi Pengaduan Diterima (#{$this->pengaduan->kode_tiket})"
            : "[WBS Pemko Banjarmasin] Pembaruan Status Kasus #{$this->pengaduan->kode_tiket}: {$labelBaru}";

        return new Envelope(
            subject: $subject,
        );
    }

    public function content(): Content
    {
        $labelSebelum = $this->statusSebelum ? self::labelStatus($this->statusSebelum) : null;
        $labelSesudah = self::labelStatus($this->statusSesudah);
        $warnaSesudah = self::warnaStatus($this->statusSesudah);

        $ringkasanPesan = match (true) {
            $this->isBaru => 'Laporan pengaduan Anda telah berhasil diterima oleh sistem WBS Pemerintah Kota Banjarmasin dan saat ini masuk dalam antrean pemeriksaan Tim Verifikator. Simpan kode tiket di bawah ini untuk memantau perkembangan kasus.',
            $this->statusSesudah === 'investigasi' => 'Laporan pengaduan Anda telah lolos tahap verifikasi awal dan didisposisikan kepada Tim Investigator Lapangan untuk dilakukan pemeriksaan lebih lanjut.',
            $this->statusSesudah === 'tindak_lanjut' => 'Tim Investigator telah menyelesaikan pemeriksaan lapangan beserta kertas kerja audit. Berkas kasus saat ini diteruskan ke tahap penetapan keputusan / tindak lanjut akhir.',
            $this->statusSesudah === 'selesai' => 'Penanganan laporan pengaduan Anda telah selesai dilaksanakan dan keputusan tindak lanjut final telah ditetapkan oleh pihak berwenang.',
            $this->statusSesudah === 'ditolak' => 'Setelah melalui telaah kelayakan oleh Tim Verifikator, laporan pengaduan Anda dinyatakan ditolak dan tidak dilanjutkan ke tahap investigasi.',
            default => 'Terdapat pembaruan status penanganan pada laporan pengaduan Anda di sistem WBS Pemerintah Kota Banjarmasin.',
        };

        $urlLacak = route('lacak', ['kode_tiket' => $this->pengaduan->kode_tiket]);

        return new Content(
            view: 'emails.status_pengaduan',
            with: [
                'pengaduan'      => $this->pengaduan,
                'isBaru'         => $this->isBaru,
                'labelSebelum'   => $labelSebelum,
                'labelSesudah'   => $labelSesudah,
                'warnaSesudah'   => $warnaSesudah,
                'ringkasanPesan' => $ringkasanPesan,
                'urlLacak'       => $urlLacak,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
