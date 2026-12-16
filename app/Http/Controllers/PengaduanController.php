<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan; 
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\Tanggapan; 
use Illuminate\Support\Facades\Storage;
use App\Models\Kategori;
use App\Services\AuditLogger;

class PengaduanController extends Controller
{
    // ==========================================
    // AREA PELAPOR
    // ==========================================

    public function index()
    {
        // Menampilkan Dashboard Pelapor (Riwayat Laporan Sendiri)
        $laporans = Pengaduan::where('user_id', Auth::id())->latest()->get();

        return view('pelapor.dashboard', compact('laporans'));
    }

    // FUNGSI BARU: Menampilkan Halaman Formulir Pengaduan Khusus
    public function create()
    {
        $user = Auth::user();
        $kategoris = Kategori::all();
        return view('pelapor.create', compact('user', 'kategoris'));
    }

    public function store(Request $request)
    {
        // Cek apakah kategori yang dipilih adalah "Lainnya"
        $kategori = \App\Models\Kategori::find($request->kategori_id);
        $isLainnya = $kategori && strtolower($kategori->nama_kategori) === 'lainnya';

        // Validasi Input
        $request->validate([
            'nama_pelapor'      => 'required',
            'nomor_hp'          => 'required',
            'email'             => 'required|email',
            'judul_laporan'     => 'required',
            'isi_laporan'       => 'required',
            'tanggal_kejadian'  => 'required|date',
            'lokasi_kejadian'   => 'required',
            'kategori_id'       => 'required|exists:kategoris,id', 
            'lampiran_bukti'    => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
            'kategori_lainnya'  => $isLainnya ? 'required|string|max:200' : 'nullable',
        ]);

        $pathBukti = null;
        if ($request->hasFile('lampiran_bukti')) {
            $pathBukti = $request->file('lampiran_bukti')->store('bukti_laporan', 'public');
        }
        $kodeTiket = 'KASUS-' . strtoupper(\Illuminate\Support\Str::random(5));

        $isiLaporanFinal = $request->isi_laporan;
        if ($isLainnya && $request->filled('kategori_lainnya')) {
            $isiLaporanFinal = "⚠️ [SPESIFIKASI KATEGORI]: " . strtoupper($request->kategori_lainnya) . "\n--------------------------------------------------\n" . $request->isi_laporan;
        }

        $kategori = \App\Models\Kategori::find($request->kategori_id);
        $namaKategori = $kategori ? $kategori->nama_kategori : '-';

        // Simpan ke Database
        $pengaduan = Pengaduan::create([
            'kode_tiket'       => $kodeTiket,
            'user_id'          => Auth::id(), 
            'nama_pelapor'     => $request->nama_pelapor, 
            'nip'              => $request->nip,
            'nomor_hp'         => $request->nomor_hp,
            'email'            => $request->email,
            'judul_laporan'    => $request->judul_laporan,
            'isi_laporan'      => $isiLaporanFinal, 
            'tanggal_kejadian' => $request->tanggal_kejadian,
            'lokasi_kejadian'  => $request->lokasi_kejadian,
            'kategori_id'      => $request->kategori_id, 
            'kategori_laporan' => $namaKategori,
            'lampiran_bukti'   => $pathBukti,
            'status'           => 'masuk', 
        ]);

        AuditLogger::record(
            modul: 'Pengaduan',
            aksi: 'CREATE',
            deskripsi: 'Pelapor mengirimkan laporan pengaduan baru "' . $pengaduan->judul_laporan . '" (' . $kodeTiket . ').',
            pengaduan: $pengaduan,
            statusSebelum: null,
            statusSesudah: 'masuk',
            dataBaru: [
                'kode_tiket'       => $kodeTiket,
                'judul_laporan'    => $pengaduan->judul_laporan,
                'kategori_laporan' => $namaKategori,
                'lokasi_kejadian'  => $pengaduan->lokasi_kejadian,
            ]
        );

        return redirect()->route('pelapor.dashboard')
            ->with('success', 'Laporan berhasil dikirim! Kode Kasus: ' . $kodeTiket);
    }

        // =========================================================================
        // AREA INVESTIGATOR (REFACTORED & BULLETPROOF)
        // =========================================================================

    public function indexInvestigator()
    {
        $kasusSaya = Pengaduan::with(['instansi', 'user'])
                            ->where('status', 'investigasi')
                            ->where('investigator_id', Auth::id())
                            ->whereNull('kesimpulan')
                            ->orderBy('created_at', 'desc')
                            ->get();

        $riwayatInvestigasi = Pengaduan::with(['instansi', 'user'])
                            ->where('investigator_id', Auth::id())
                            ->whereNotNull('kesimpulan')
                            ->orderBy('updated_at', 'desc')
                            ->get();

        return view('investigator.dashboard', compact('kasusSaya', 'riwayatInvestigasi'));
    }

    public function showInvestigator($id)
    {
        $pengaduan = Pengaduan::findOrFail($id);
        
        if ($pengaduan->investigator_id != Auth::id()) {
            abort(403, 'Anda tidak berhak mengakses kasus ini.');
        }

        if (!empty($pengaduan->kesimpulan)) {
            return redirect()->route('investigator.dashboard')
                ->with('success', 'Laporan investigasi kasus ini sudah selesai Anda kerjakan dan telah berada di meja Admin.');
        }

        $instansis = \App\Models\Instansi::orderBy('nama_instansi', 'asc')->get();
        return view('investigator.detail', compact('pengaduan', 'instansis'));
    }

    public function updateInvestigator(Request $request, $id)
    {
        $request->validate([
            'instansi_id'       => 'nullable|exists:instansis,id',
            'fakta_lapangan'    => 'required|string',
            'pihak_terlibat'    => 'required|string',
            'kesimpulan'        => 'required|string',
            'bukti_investigasi' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120', 
        ]);

        $pengaduan = Pengaduan::findOrFail($id);
        $statusLama = $pengaduan->status;
        
        $dataUpdate = [
            'status'         => 'tindak_lanjut', 
            'instansi_id'    => $request->instansi_id,
            'fakta_lapangan' => $request->fakta_lapangan,
            'pihak_terlibat' => $request->pihak_terlibat,
            'kesimpulan'     => $request->kesimpulan,
        ];

        if ($request->hasFile('bukti_investigasi')) {
            if ($pengaduan->bukti_investigasi && Storage::disk('public')->exists($pengaduan->bukti_investigasi)) {
                Storage::disk('public')->delete($pengaduan->bukti_investigasi);
            }
            $dataUpdate['bukti_investigasi'] = $request->file('bukti_investigasi')->store('bukti_investigasi', 'public');
        }

        $pengaduan->update($dataUpdate);

        AuditLogger::record(
            modul: 'Investigasi',
            aksi: 'INVESTIGATE',
            deskripsi: 'Investigator ' . (Auth::user()->name ?? '-') . ' menyelesaikan kertas kerja investigasi kasus ' . $pengaduan->kode_tiket . ' dan meneruskan ke tahap Tindak Lanjut.',
            pengaduan: $pengaduan,
            statusSebelum: $statusLama,
            statusSesudah: 'tindak_lanjut',
            dataBaru: [
                'instansi_id'    => $request->instansi_id,
                'pihak_terlibat' => $request->pihak_terlibat,
                'kesimpulan'     => $request->kesimpulan,
            ]
        );

        return redirect()->route('investigator.dashboard')
                        ->with('success', 'Kertas kerja hasil pemeriksaan lapangan berhasil disimpan dan masuk ke antrean Tindak Lanjut Verifikator.');
    }

    // ==========================================
    // FITUR UMUM (LACAK & LANDING PAGE)
    // ==========================================

    public function formLacak(Request $request)
    {
        if ($request->filled('kode_tiket')) {
            $tiket = trim((string) $request->query('kode_tiket'));
            $laporan = Pengaduan::where('kode_tiket', $tiket)->first();
            return view('lacak', compact('laporan', 'tiket'));
        }

        return view('lacak');
    }

    public function cariLacak(Request $request)
    {
        $tiket = $request->kode_tiket;
        $laporan = Pengaduan::where('kode_tiket', $tiket)->first();

        return view('lacak', compact('laporan', 'tiket'));
    }

    public function storeInformasiTambahan(Request $request)
    {
        // 1. Validasi inputan dari form
        $request->validate([
            'kode_tiket' => 'required|exists:pengaduans,kode_tiket',
            'isi_pesan' => 'required|string',
            'lampiran_bukti' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
        ]);

        // 2. Cari data kasusnya
        $pengaduan = Pengaduan::where('kode_tiket', $request->kode_tiket)->firstOrFail();

        // 3. Proses upload file jika pelapor melampirkan file
        $lampiranPath = $pengaduan->lampiran_susulan; // Pertahankan file lama jika ada
        if ($request->hasFile('lampiran_bukti')) {
            $file = $request->file('lampiran_bukti');
            $filename = time() . '_susulan_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/pengaduan'), $filename);
            $lampiranPath = $filename;
        }

        // 4. Update data di tabel pengaduan
        $dataLama = [
            'pesan_susulan'    => $pengaduan->pesan_susulan,
            'lampiran_susulan' => $pengaduan->lampiran_susulan,
        ];

        $pengaduan->update([
            'pesan_susulan' => $request->isi_pesan,
            'lampiran_susulan' => $lampiranPath,
        ]);

        AuditLogger::record(
            modul: 'Pengaduan',
            aksi: 'UPDATE',
            deskripsi: 'Pelapor menambahkan informasi/bukti susulan pada kasus ' . $pengaduan->kode_tiket . '.',
            pengaduan: $pengaduan,
            statusSebelum: $pengaduan->status,
            statusSesudah: $pengaduan->status,
            dataLama: $dataLama,
            dataBaru: [
                'pesan_susulan'    => $request->isi_pesan,
                'lampiran_susulan' => $lampiranPath,
            ]
        );

        return redirect()->back()->with('success', 'Informasi dan bukti tambahan berhasil disimpan ke dalam data kasus.');
    }
}