<?php

namespace App\Services;

use App\Models\LogAktivitas;
use App\Models\Pengaduan;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AuditLogger
{
    /**
     * Catat aktivitas pengguna ke tabel log_aktivitas secara aman (immutable).
     */
    public static function record(
        string $modul,
        string $aksi,
        string $deskripsi,
        ?Pengaduan $pengaduan = null,
        ?string $statusSebelum = null,
        ?string $statusSesudah = null,
        ?array $dataLama = null,
        ?array $dataBaru = null,
        ?User $actor = null,
        ?string $kodeTiket = null
    ): ?LogAktivitas {
        try {
            $user = $actor ?? Auth::user();
            $req = app()->runningInConsole() ? null : request();

            return LogAktivitas::create([
                'user_id'        => $user?->id,
                'nama_pengguna'  => $user?->name ?? 'Sistem / Tamu',
                'peran_pengguna' => $user?->peran ?? ($user ? 'pelapor' : 'sistem'),
                'pengaduan_id'   => $pengaduan?->id,
                'kode_tiket'     => $kodeTiket ?? $pengaduan?->kode_tiket,
                'modul'          => $modul,
                'aksi'           => strtoupper($aksi),
                'status_sebelum' => $statusSebelum,
                'status_sesudah' => $statusSesudah,
                'deskripsi'      => $deskripsi,
                'data_lama'      => self::sanitize($dataLama),
                'data_baru'      => self::sanitize($dataBaru),
                'ip_address'     => $req?->ip(),
                'user_agent'     => $req ? Str::limit((string) $req->userAgent(), 250, '') : 'CLI',
                'created_at'     => now(),
            ]);
        } catch (\Throwable $e) {
            // Jangan sampai kegagalan logging memblokir proses utama bisnis
            report($e);
            return null;
        }
    }

    /**
     * Hapus field sensitif (seperti password/token) sebelum disimpan ke JSON log.
     */
    protected static function sanitize(?array $data): ?array
    {
        if (empty($data)) {
            return null;
        }

        $hiddenKeys = ['password', 'remember_token', '_token', '_method'];
        foreach ($hiddenKeys as $key) {
            if (array_key_exists($key, $data)) {
                $data[$key] = '***';
            }
        }

        return $data;
    }
}
