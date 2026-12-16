<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Pegawai;
use App\Models\Pengaduan;
use App\Models\LogAktivitas;
use App\Services\AuditLogger;
use App\Services\LaporanAnalitikService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\Instansi;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        // 1. DATA AKSES (Sebelumnya bernama Data Pegawai)
        $dataPegawai = User::whereIn('peran', ['admin', 'investigator', 'verifikator'])->latest()->get();

        // 1-B. MASTER DATA PEGAWAI (Profil Fisik Kepegawaian Baru)
        $dataMasterPegawai = \App\Models\Pegawai::with('user')->latest()->get();

        // 2. DATA PELAPOR
        $dataPengguna = User::where('peran', 'pelapor')->latest()->get();

        // 3. DATA KASUS (Hanya melihat yang sudah diverifikasi)
        $dataKasus = Pengaduan::where('status', '!=', 'masuk')->latest()->get();

        // 4. DATA TINGKAT PELANGGARAN (Diambil dari tabel pengaduan)
        $dataPelanggaran = Pengaduan::whereNotNull('tingkat_pelanggaran')->latest()->get();

        // 5. DATA BUKTI
        $dataBukti = Pengaduan::where(function($q) {
                                $q->whereNotNull('lampiran_bukti')
                                ->orWhereNotNull('lampiran_susulan')
                                ->orWhereNotNull('bukti_investigasi');
                            })
                            ->latest()
                            ->get();

        // 6. DATA INVESTIGASI
        $dataInvestigasi = Pengaduan::where(function($q) {
                                        $q->whereNotNull('fakta_lapangan')
                                        ->orWhereNotNull('hasil_investigasi');
                                    })
                                    ->latest()
                                    ->get();

        // 7. ANTREAN INPUT TINDAK LANJUT
        $kasusPerluTindakLanjut = Pengaduan::whereNotNull('kesimpulan')
                                        ->whereNull('tindak_lanjut')
                                        ->latest()
                                        ->get();

        // 8. DATA TINDAK LANJUT
        $dataTindakLanjut = Pengaduan::whereNotNull('tindak_lanjut')
                                    ->latest()
                                    ->get();

        // 9. DATA INFORMASI TAMBAHAN (Revisi Pengganti Tanggapan)
        $dataInfoTambahan = Pengaduan::whereNotNull('pesan_susulan')
                                    ->latest()
                                    ->get();

        // 10. DATA KATEGORI PELANGGARAN
        $kategoris = \App\Models\Kategori::withCount('pengaduans')->latest()->get();

        // 11. DATA INSTANSI
        $instansis = Instansi::orderBy('id', 'asc')->get();

        // 12. DATA LOG AKTIVITAS (JEJAK AUDIT)
        $dataLogAktivitas = LogAktivitas::with(['user', 'pengaduan'])->latest('created_at')->limit(500)->get();

        // 13. LAPORAN ANALITIK & KINERJA PERIODIK
        $analitikService = new LaporanAnalitikService();
        $daftarTahunLaporan = $analitikService->getAvailableYears();
        $tahunLaporan = (int) $request->input('tahun_laporan', $daftarTahunLaporan[0] ?? now()->year);
        if (!in_array($tahunLaporan, $daftarTahunLaporan, true)) {
            $tahunLaporan = $daftarTahunLaporan[0] ?? (int) now()->year;
        }

        $rekapKategoriBulanan = $analitikService->rekapKategoriPerBulan($tahunLaporan);
        $rekapWaktuTriwulan = $analitikService->rekapWaktuPenyelesaianPerInstansiTriwulan($tahunLaporan);
        $rekapPersentaseSemester = $analitikService->rekapPersentaseSelesaiPerSemester($tahunLaporan);
        $grafikBeranda = $analitikService->dataGrafikBeranda();

        return view('admin.dashboard', compact(
            'dataPegawai', 
            'dataMasterPegawai', 
            'dataPengguna', 
            'dataKasus', 
            'dataPelanggaran', 
            'dataBukti', 
            'dataInvestigasi',
            'kasusPerluTindakLanjut',
            'dataTindakLanjut',
            'dataInfoTambahan',
            'kategoris',
            'instansis',
            'dataLogAktivitas',
            'daftarTahunLaporan',
            'tahunLaporan',
            'rekapKategoriBulanan',
            'rekapWaktuTriwulan',
            'rekapPersentaseSemester',
            'grafikBeranda'
        ));
    }

    // FUNGSI MENAMPILKAN BERKAS KASUS (DETAIL ADMIN)
    public function show($id)
    {
        $pengaduan = Pengaduan::with(['instansi', 'investigator', 'user', 'kategori', 'logAktivitas'])->findOrFail($id);
        return view('admin.detail', compact('pengaduan'));
    }

    // FUNGSI HALAMAN INPUT TINDAK LANJUT
    public function editTindakLanjut($id)
    {
        $pengaduan = Pengaduan::with(['instansi', 'investigator'])->findOrFail($id);

        if (empty($pengaduan->kesimpulan)) {
            return redirect()->route('admin.dashboard', ['tab' => 'tindaklanjut'])->with('error', 'Kasus ini belum memiliki Kertas Kerja / Kesimpulan dari tim Investigator!');
        }

        $instansis = \App\Models\Instansi::orderBy('nama_instansi', 'asc')->get();

        return view('admin.tindaklanjut', compact('pengaduan', 'instansis'));
    }

    public function updateTindakLanjut(Request $request, $id)
    {
        $validatedData = $request->validate([
            'instansi_id'           => 'nullable|exists:instansis,id',
            'judul_laporan'         => 'sometimes|required|string|max:255',
            'kategori_id'           => 'sometimes|required|exists:kategoris,id',
            'tanggal_kejadian'      => 'sometimes|required|date',
            'lokasi_kejadian'       => 'sometimes|required|string|max:255',
            'isi_laporan'           => 'sometimes|required|string',
            'tingkat_pelanggaran'   => 'nullable|string',
            'investigator_id'       => 'nullable|exists:users,id',
            'fakta_lapangan'        => 'nullable|string',
            'pihak_terlibat'        => 'nullable|string',
            'kesimpulan'            => 'nullable|string',
            'pihak_penindak'        => 'required|string',
            'tanggal_tindak_lanjut' => 'required|date',
            'tindak_lanjut'         => 'required|string',
            'lampiran_bukti'        => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
            'lampiran_susulan'      => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
            'bukti_investigasi'     => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
            'kategori_lainnya'      => 'nullable|string|max:200',
        ]);

        $kasus = Pengaduan::findOrFail($id);
        $statusLama = $kasus->status;
        $dataLama = $kasus->only(['pihak_penindak', 'tanggal_tindak_lanjut', 'tindak_lanjut', 'status']);

        if ($request->has('kategori_id')) {
            $kategori = \App\Models\Kategori::find($request->kategori_id);
            $validatedData['kategori_id'] = $request->kategori_id;
            $validatedData['kategori_laporan'] = $kategori ? $kategori->nama_kategori : '-';
        }

        $kasus->update($validatedData);

        if ($request->hasFile('lampiran_bukti')) {
            if ($kasus->lampiran_bukti && Storage::disk('public')->exists($kasus->lampiran_bukti)) {
                Storage::disk('public')->delete($kasus->lampiran_bukti);
            }
            $validatedData['lampiran_bukti'] = $request->file('lampiran_bukti')->store('bukti_pengaduan', 'public');
        } elseif ($request->input('delete_lampiran_bukti') == '1') {
            if ($kasus->lampiran_bukti && Storage::disk('public')->exists($kasus->lampiran_bukti)) {
                Storage::disk('public')->delete($kasus->lampiran_bukti);
            }
            $validatedData['lampiran_bukti'] = null;
        }

        if ($request->hasFile('lampiran_susulan')) {
            if ($kasus->lampiran_susulan && Storage::disk('public')->exists($kasus->lampiran_susulan)) {
                Storage::disk('public')->delete($kasus->lampiran_susulan);
            }
            $validatedData['lampiran_susulan'] = $request->file('lampiran_susulan')->store('bukti_susulan', 'public');
        } elseif ($request->input('delete_lampiran_susulan') == '1') {
            if ($kasus->lampiran_susulan && Storage::disk('public')->exists($kasus->lampiran_susulan)) {
                Storage::disk('public')->delete($kasus->lampiran_susulan);
            }
            $validatedData['lampiran_susulan'] = null;
        }

        if ($request->hasFile('bukti_investigasi')) {
            if ($kasus->bukti_investigasi && Storage::disk('public')->exists($kasus->bukti_investigasi)) {
                Storage::disk('public')->delete($kasus->bukti_investigasi);
            }
            $validatedData['bukti_investigasi'] = $request->file('bukti_investigasi')->store('bukti_investigasi', 'public');
        } elseif ($request->input('delete_bukti_investigasi') == '1') {
            if ($kasus->bukti_investigasi && Storage::disk('public')->exists($kasus->bukti_investigasi)) {
                Storage::disk('public')->delete($kasus->bukti_investigasi);
            }
            $validatedData['bukti_investigasi'] = null;
        }

        $kasus->update(array_merge($validatedData, [
            'status' => 'selesai'
        ]));

        AuditLogger::record(
            modul: 'Tindak Lanjut',
            aksi: 'FOLLOW_UP',
            deskripsi: 'Admin memperbarui/menetapkan keputusan tindak lanjut kasus ' . $kasus->kode_tiket . ' (Penindak: ' . $request->pihak_penindak . ').',
            pengaduan: $kasus,
            statusSebelum: $statusLama,
            statusSesudah: 'selesai',
            dataLama: $dataLama,
            dataBaru: $kasus->only(['pihak_penindak', 'tanggal_tindak_lanjut', 'tindak_lanjut', 'status'])
        );

        return redirect()->route('admin.dashboard', ['tab' => 'tindaklanjut'])->with('success', 'Data Tindak Lanjut / Keputusan beserta file bukti berhasil disimpan!');
    }

    // CRUD MASTER DATA PEGAWAI
    public function storePegawai(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'peran' => 'required|in:admin,investigator,verifikator',
        ]);

        $pegawai = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'peran' => $request->peran,
        ]);

        AuditLogger::record(
            modul: 'Master Data',
            aksi: 'CREATE',
            deskripsi: 'Admin membuat akun akses pengawas baru: ' . $pegawai->name . ' (' . $pegawai->peran . ').',
            dataBaru: ['name' => $pegawai->name, 'email' => $pegawai->email, 'peran' => $pegawai->peran]
        );

        return redirect()->back()->with('success', 'Data Pegawai Berhasil Ditambahkan');
    }

    public function updatePegawai(Request $request, $id)
    {
        $pegawai = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$pegawai->id,
            'peran' => 'required|in:admin,investigator,verifikator',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'peran' => $request->peran,
        ];

        if ($request->filled('password')) {
            $request->validate(['password' => 'string|min:8']);
            $data['password'] = Hash::make($request->password);
        }

        $dataLama = $pegawai->only(['name', 'email', 'peran']);
        $pegawai->update($data);

        AuditLogger::record(
            modul: 'Master Data',
            aksi: 'UPDATE',
            deskripsi: 'Admin memperbarui akun akses pengawas: ' . $pegawai->name . ' (' . $pegawai->peran . ').',
            dataLama: $dataLama,
            dataBaru: $pegawai->only(['name', 'email', 'peran'])
        );

        return redirect()->back()->with('success', 'Data Pegawai berhasil diperbarui!');
    }

    public function destroyPegawai($id)
    {
        if (Auth::id() == $id) {
            return redirect()->back()->with('error', 'Peringatan: Anda tidak bisa menghapus akun Anda sendiri!');
        }

        $pegawai = User::findOrFail($id);
        $dataLama = $pegawai->only(['name', 'email', 'peran']);
        $pegawai->delete();

        AuditLogger::record(
            modul: 'Master Data',
            aksi: 'DELETE',
            deskripsi: 'Admin menghapus akun akses pengawas: ' . $dataLama['name'] . ' (' . $dataLama['peran'] . ').',
            dataLama: $dataLama
        );
        
        return redirect()->back()->with('success', 'Data Pegawai berhasil dihapus!');
    }

    // CRUD MASTER DATA PELAPOR
    public function storePengguna(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        $pengguna = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'peran' => 'pelapor', 
        ]);

        AuditLogger::record(
            modul: 'Master Data',
            aksi: 'CREATE',
            deskripsi: 'Admin menambahkan akun pelapor baru: ' . $pengguna->name . ' (' . $pengguna->email . ').',
            dataBaru: ['name' => $pengguna->name, 'email' => $pengguna->email, 'peran' => 'pelapor']
        );

        return redirect()->back()->with('success', 'Data Masyarakat berhasil ditambahkan!');
    }

    public function updatePengguna(Request $request, $id)
    {
        $pengguna = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$pengguna->id,
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $request->validate(['password' => 'string|min:8']);
            $data['password'] = Hash::make($request->password);
        }

        $dataLama = $pengguna->only(['name', 'email']);
        $pengguna->update($data);

        AuditLogger::record(
            modul: 'Master Data',
            aksi: 'UPDATE',
            deskripsi: 'Admin memperbarui data akun pelapor: ' . $pengguna->name . '.',
            dataLama: $dataLama,
            dataBaru: $pengguna->only(['name', 'email'])
        );

        return redirect()->back()->with('success', 'Data Masyarakat berhasil diperbarui!');
    }

    public function destroyPengguna($id)
    {
        $pengguna = User::findOrFail($id);
        $dataLama = $pengguna->only(['name', 'email', 'peran']);
        $pengguna->delete();

        AuditLogger::record(
            modul: 'Master Data',
            aksi: 'DELETE',
            deskripsi: 'Admin menghapus akun pelapor: ' . $dataLama['name'] . ' (' . $dataLama['email'] . ').',
            dataLama: $dataLama
        );

        return redirect()->back()->with('success', 'Data Masyarakat berhasil dihapus!');
    }

    public function updateKasus(Request $request, $id)
    {
        $kasus = Pengaduan::findOrFail($id);
        $statusLama = $kasus->status;
        $dataLama = $kasus->only([
            'kode_tiket', 'judul_laporan', 'kategori_laporan', 'lokasi_kejadian',
            'status', 'tingkat_pelanggaran', 'investigator_id', 'catatan_verifikator',
            'alasan_penolakan', 'tindak_lanjut', 'pihak_penindak'
        ]);

        $request->validate([
            'kode_tiket'            => 'required|string|max:255|unique:pengaduans,kode_tiket,' . $kasus->id,
            'user_id'               => 'nullable|exists:users,id',
            'nama_pelapor'          => 'nullable|string|max:255',
            'nip'                   => 'nullable|string|max:255',
            'nomor_hp'              => 'nullable|string|max:255',
            'email'                 => 'nullable|email|max:255',
            'judul_laporan'         => 'required|string|max:255',
            'kategori_id'           => 'required|exists:kategoris,id',
            'tanggal_kejadian'      => 'required|date',
            'lokasi_kejadian'       => 'required|string|max:255',
            'isi_laporan'           => 'required|string',
            'status'                => 'required|string|in:masuk,verifikasi,investigasi,tindak_lanjut,selesai,ditolak',
            'tingkat_pelanggaran'   => 'nullable|string|in:Ringan,Sedang,Berat',
            'catatan_verifikator'   => 'nullable|string',
            'alasan_penolakan'      => 'nullable|string',
            'investigator_id'       => 'nullable|exists:users,id',
            'pesan_susulan'         => 'nullable|string',
            'hasil_investigasi'     => 'nullable|string',
            'fakta_lapangan'        => 'nullable|string',
            'pihak_terlibat'        => 'nullable|string',
            'kesimpulan'            => 'nullable|string',
            'tindak_lanjut'         => 'nullable|string',
            'pihak_penindak'        => 'nullable|string',
            'tanggal_tindak_lanjut' => 'nullable|date',
            'lampiran_bukti'        => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
            'lampiran_susulan'      => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
            'bukti_investigasi'     => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
            'kategori_lainnya'      => 'nullable|string|max:200',
        ]);

        if ($request->status === 'selesai' && empty($kasus->tindak_lanjut) && empty($request->tindak_lanjut)) {
            return redirect()->back()->with('error', 'Gagal: Status tidak dapat diubah menjadi "Selesai" karena Tindak Lanjut belum diinput. Silakan isi Tindak Lanjut terlebih dahulu sebelum menutup kasus.');
        }

        $kategori = \App\Models\Kategori::find($request->kategori_id);
        
        $data = [
            'kode_tiket'            => $request->kode_tiket,
            'user_id'               => $request->user_id,
            'nama_pelapor'          => $request->nama_pelapor,
            'nip'                   => $request->nip,
            'nomor_hp'              => $request->nomor_hp,
            'email'                 => $request->email,
            'judul_laporan'         => $request->judul_laporan,
            'kategori_id'           => $request->kategori_id,
            'kategori_laporan'      => $kategori ? $kategori->nama_kategori : '-',
            'tanggal_kejadian'      => $request->tanggal_kejadian,
            'lokasi_kejadian'       => $request->lokasi_kejadian,
            'isi_laporan'           => $request->isi_laporan,
            'status'                => $request->status,
            'tingkat_pelanggaran'   => $request->tingkat_pelanggaran,
            'catatan_verifikator'   => $request->catatan_verifikator,
            'alasan_penolakan'      => $request->alasan_penolakan,
            'investigator_id'       => $request->investigator_id,
            'pesan_susulan'         => $request->pesan_susulan,
            'instansi_id'           => $request->has('instansi_id') ? $request->instansi_id : $kasus->instansi_id,
            'hasil_investigasi'     => $request->has('hasil_investigasi') ? $request->hasil_investigasi : $kasus->hasil_investigasi,
            'fakta_lapangan'        => $request->has('fakta_lapangan') ? $request->fakta_lapangan : $kasus->fakta_lapangan,
            'pihak_terlibat'        => $request->has('pihak_terlibat') ? $request->pihak_terlibat : $kasus->pihak_terlibat,
            'kesimpulan'            => $request->has('kesimpulan') ? $request->kesimpulan : $kasus->kesimpulan,
            'tindak_lanjut'         => $request->has('tindak_lanjut') ? $request->tindak_lanjut : $kasus->tindak_lanjut,
            'pihak_penindak'        => $request->has('pihak_penindak') ? $request->pihak_penindak : $kasus->pihak_penindak,
            'tanggal_tindak_lanjut' => $request->has('tanggal_tindak_lanjut') ? $request->tanggal_tindak_lanjut : $kasus->tanggal_tindak_lanjut,
        ];

        // Handle file uploads
        if ($request->hasFile('lampiran_bukti')) {
            if ($kasus->lampiran_bukti && Storage::disk('public')->exists($kasus->lampiran_bukti)) {
                Storage::disk('public')->delete($kasus->lampiran_bukti);
            }
            $data['lampiran_bukti'] = $request->file('lampiran_bukti')->store('bukti_pengaduan', 'public');
        } elseif ($request->input('delete_lampiran_bukti') == '1') {
            if ($kasus->lampiran_bukti && Storage::disk('public')->exists($kasus->lampiran_bukti)) {
                Storage::disk('public')->delete($kasus->lampiran_bukti);
            }
            $data['lampiran_bukti'] = null;
        }

        if ($request->hasFile('lampiran_susulan')) {
            if ($kasus->lampiran_susulan && Storage::disk('public')->exists($kasus->lampiran_susulan)) {
                Storage::disk('public')->delete($kasus->lampiran_susulan);
            }
            $data['lampiran_susulan'] = $request->file('lampiran_susulan')->store('bukti_susulan', 'public');
        } elseif ($request->input('delete_lampiran_susulan') == '1') {
            if ($kasus->lampiran_susulan && Storage::disk('public')->exists($kasus->lampiran_susulan)) {
                Storage::disk('public')->delete($kasus->lampiran_susulan);
            }
            $data['lampiran_susulan'] = null;
        }

        if ($request->hasFile('bukti_investigasi')) {
            if ($kasus->bukti_investigasi && Storage::disk('public')->exists($kasus->bukti_investigasi)) {
                Storage::disk('public')->delete($kasus->bukti_investigasi);
            }
            $data['bukti_investigasi'] = $request->file('bukti_investigasi')->store('bukti_investigasi', 'public');
        } elseif ($request->input('delete_bukti_investigasi') == '1') {
            if ($kasus->bukti_investigasi && Storage::disk('public')->exists($kasus->bukti_investigasi)) {
                Storage::disk('public')->delete($kasus->bukti_investigasi);
            }
            $data['bukti_investigasi'] = null;
        }

        $kasus->update($data);

        AuditLogger::record(
            modul: 'Pengaduan',
            aksi: 'UPDATE',
            deskripsi: 'Admin memperbarui data kasus ' . $kasus->kode_tiket . ($statusLama !== $kasus->status ? ' (status: ' . $statusLama . ' → ' . $kasus->status . ')' : '') . '.',
            pengaduan: $kasus,
            statusSebelum: $statusLama,
            statusSesudah: $kasus->status,
            dataLama: $dataLama,
            dataBaru: $kasus->only([
                'kode_tiket', 'judul_laporan', 'kategori_laporan', 'lokasi_kejadian',
                'status', 'tingkat_pelanggaran', 'investigator_id', 'catatan_verifikator',
                'alasan_penolakan', 'tindak_lanjut', 'pihak_penindak'
            ])
        );

        return redirect()->back()->with('success', 'Seluruh data kasus dan lampiran berhasil diperbarui!');
    }

    public function destroyKasus($id)
    {
        $kasus = Pengaduan::findOrFail($id);
        $kodeTiket = $kasus->kode_tiket;
        $statusLama = $kasus->status;
        $dataLama = $kasus->only(['kode_tiket', 'judul_laporan', 'nama_pelapor', 'kategori_laporan', 'status']);

        if ($kasus->lampiran_bukti && Storage::disk('public')->exists($kasus->lampiran_bukti)) {
            Storage::disk('public')->delete($kasus->lampiran_bukti);
        }
        if ($kasus->bukti_investigasi && Storage::disk('public')->exists($kasus->bukti_investigasi)) {
            Storage::disk('public')->delete($kasus->bukti_investigasi);
        }
        if ($kasus->lampiran_susulan && Storage::disk('public')->exists($kasus->lampiran_susulan)) {
            Storage::disk('public')->delete($kasus->lampiran_susulan);
        }
        $kasus->delete();

        AuditLogger::record(
            modul: 'Pengaduan',
            aksi: 'DELETE',
            deskripsi: 'Admin menghapus permanen kasus ' . $kodeTiket . ' ("' . ($dataLama['judul_laporan'] ?? '-') . '").',
            statusSebelum: $statusLama,
            statusSesudah: null,
            dataLama: $dataLama,
            kodeTiket: $kodeTiket
        );

        return redirect()->back()->with('success', 'Data Kasus beserta seluruh buktinya berhasil dihapus permanen!');
    }

    public function updatePelanggaran(Request $request, $id)
    {
        $request->validate([
            'tingkat_pelanggaran' => 'nullable|string',
            'investigator_id' => 'nullable|exists:users,id',
            'catatan_verifikator' => 'nullable|string',
        ]);

        $kasus = Pengaduan::findOrFail($id);
        $dataLama = $kasus->only(['tingkat_pelanggaran', 'investigator_id', 'catatan_verifikator']);
        $kasus->update([
            'tingkat_pelanggaran' => $request->tingkat_pelanggaran,
            'investigator_id' => $request->investigator_id,
            'catatan_verifikator' => $request->catatan_verifikator,
        ]);

        AuditLogger::record(
            modul: 'Verifikasi',
            aksi: 'UPDATE',
            deskripsi: 'Admin memperbarui data verifikasi pelanggaran kasus ' . $kasus->kode_tiket . '.',
            pengaduan: $kasus,
            statusSebelum: $kasus->status,
            statusSesudah: $kasus->status,
            dataLama: $dataLama,
            dataBaru: $kasus->only(['tingkat_pelanggaran', 'investigator_id', 'catatan_verifikator'])
        );

        return redirect()->back()->with('success', 'Data Verifikasi Pelanggaran berhasil diperbarui!');
    }

    public function destroyPelanggaran($id)
    {
        $kasus = Pengaduan::findOrFail($id);
        $statusLama = $kasus->status;
        $dataLama = $kasus->only(['tingkat_pelanggaran', 'investigator_id', 'catatan_verifikator', 'status']);
        $kasus->update([
            'tingkat_pelanggaran' => null,
            'investigator_id'     => null,
            'catatan_verifikator' => null,
            'status'              => 'masuk', 
        ]);

        AuditLogger::record(
            modul: 'Verifikasi',
            aksi: 'DELETE',
            deskripsi: 'Admin mereset data verifikasi kasus ' . $kasus->kode_tiket . ' kembali ke status masuk.',
            pengaduan: $kasus,
            statusSebelum: $statusLama,
            statusSesudah: 'masuk',
            dataLama: $dataLama
        );

        return redirect()->back()->with('success', 'Data Verifikasi berhasil direset!');
    }

    public function updateInvestigasi(Request $request, $id)
    {
        $request->validate([
            'instansi_id'       => 'nullable|exists:instansis,id',
            'fakta_lapangan'    => 'required|string',
            'pihak_terlibat'    => 'required|string',
            'kesimpulan'        => 'required|string',
            'investigator_id'   => 'required|exists:users,id',
            'bukti_investigasi' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $kasus = Pengaduan::findOrFail($id);
        $dataLama = $kasus->only(['instansi_id', 'fakta_lapangan', 'pihak_terlibat', 'kesimpulan', 'investigator_id']);
        
        $dataUpdate = [
            'instansi_id'     => $request->has('instansi_id') ? $request->instansi_id : $kasus->instansi_id,
            'fakta_lapangan'  => $request->fakta_lapangan,
            'pihak_terlibat'  => $request->pihak_terlibat,
            'kesimpulan'      => $request->kesimpulan,
            'investigator_id' => $request->investigator_id,
        ];

        if ($request->hasFile('bukti_investigasi')) {
            if ($kasus->bukti_investigasi && Storage::disk('public')->exists($kasus->bukti_investigasi)) {
                Storage::disk('public')->delete($kasus->bukti_investigasi);
            }
            $dataUpdate['bukti_investigasi'] = $request->file('bukti_investigasi')->store('bukti_investigasi', 'public');
        } elseif ($request->input('delete_bukti_investigasi') == '1') {
            if ($kasus->bukti_investigasi && Storage::disk('public')->exists($kasus->bukti_investigasi)) {
                Storage::disk('public')->delete($kasus->bukti_investigasi);
            }
            $dataUpdate['bukti_investigasi'] = null;
        }

        $kasus->update($dataUpdate);

        AuditLogger::record(
            modul: 'Investigasi',
            aksi: 'UPDATE',
            deskripsi: 'Admin mengoreksi kertas kerja investigasi kasus ' . $kasus->kode_tiket . '.',
            pengaduan: $kasus,
            statusSebelum: $kasus->status,
            statusSesudah: $kasus->status,
            dataLama: $dataLama,
            dataBaru: $kasus->only(['instansi_id', 'fakta_lapangan', 'pihak_terlibat', 'kesimpulan', 'investigator_id'])
        );

        return redirect()->back()->with('success', 'Kertas kerja investigasi berhasil dikoreksi!');
    }

    public function destroyInvestigasi($id)
    {
        $kasus = Pengaduan::findOrFail($id);
        $statusLama = $kasus->status;
        $dataLama = $kasus->only(['fakta_lapangan', 'pihak_terlibat', 'kesimpulan', 'status']);
        if ($kasus->bukti_investigasi && Storage::disk('public')->exists($kasus->bukti_investigasi)) {
            Storage::disk('public')->delete($kasus->bukti_investigasi);
        }

        $kasus->update([
            'fakta_lapangan' => null,
            'pihak_terlibat' => null,
            'kesimpulan' => null,
            'bukti_investigasi' => null,
            'status' => 'investigasi', 
        ]);

        AuditLogger::record(
            modul: 'Investigasi',
            aksi: 'DELETE',
            deskripsi: 'Admin mereset data investigasi kasus ' . $kasus->kode_tiket . ' kembali ke tahap Investigasi.',
            pengaduan: $kasus,
            statusSebelum: $statusLama,
            statusSesudah: 'investigasi',
            dataLama: $dataLama
        );

        return redirect()->back()->with('success', 'Data investigasi berhasil direset. Status kasus dikembalikan menjadi Proses Investigasi.');
    }

    public function destroyTindakLanjut($id)
    {
        $kasus = Pengaduan::findOrFail($id);
        $statusLama = $kasus->status;
        $dataLama = $kasus->only(['pihak_penindak', 'tanggal_tindak_lanjut', 'tindak_lanjut', 'status']);
        
        $kasus->update([
            'pihak_penindak'        => null,
            'tanggal_tindak_lanjut' => null,
            'tindak_lanjut'         => null,
            'status'                => 'investigasi', // Lebih aman dikembalikan ke investigasi
        ]);

        AuditLogger::record(
            modul: 'Tindak Lanjut',
            aksi: 'DELETE',
            deskripsi: 'Admin membatalkan keputusan tindak lanjut kasus ' . $kasus->kode_tiket . ' (dikembalikan ke status investigasi).',
            pengaduan: $kasus,
            statusSebelum: $statusLama,
            statusSesudah: 'investigasi',
            dataLama: $dataLama
        );

        return redirect()->back()->with('success', 'Keputusan Tindak Lanjut berhasil dibatalkan. Data dikembalikan ke tabel Antrean Input Tindak Lanjut.');
    }

    public function updateBukti(Request $request, $id)
    {
        $request->validate([
            'lampiran_bukti'    => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
            'lampiran_susulan'  => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120', 
            'bukti_investigasi' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:5120',
        ]);

        $kasus = \App\Models\Pengaduan::findOrFail($id);

        // 1. Update Bukti Awal Pelapor
        if ($request->hasFile('lampiran_bukti')) {
            if ($kasus->lampiran_bukti && Storage::disk('public')->exists($kasus->lampiran_bukti)) {
                Storage::disk('public')->delete($kasus->lampiran_bukti);
            }
            $kasus->lampiran_bukti = $request->file('lampiran_bukti')->store('bukti_pengaduan', 'public');
        } elseif ($request->input('delete_lampiran_bukti') == '1') {
            if ($kasus->lampiran_bukti && Storage::disk('public')->exists($kasus->lampiran_bukti)) {
                Storage::disk('public')->delete($kasus->lampiran_bukti);
            }
            $kasus->lampiran_bukti = null;
        }

        // 2. Update Bukti Tambahan (Revisi Baru)
        if ($request->hasFile('lampiran_susulan')) {
            if ($kasus->lampiran_susulan && Storage::disk('public')->exists($kasus->lampiran_susulan)) {
                Storage::disk('public')->delete($kasus->lampiran_susulan);
            }
            $kasus->lampiran_susulan = $request->file('lampiran_susulan')->store('bukti_susulan', 'public');
        } elseif ($request->input('delete_lampiran_susulan') == '1') {
            if ($kasus->lampiran_susulan) {
                $publicPath = public_path('uploads/pengaduan/' . $kasus->lampiran_susulan);
                if (file_exists($publicPath)) {
                    @unlink($publicPath);
                }
                if (Storage::disk('public')->exists($kasus->lampiran_susulan)) {
                    Storage::disk('public')->delete($kasus->lampiran_susulan);
                }
            }
            $kasus->lampiran_susulan = null;
        }

        // 3. Update Bukti Investigasi
        if ($request->hasFile('bukti_investigasi')) {
            if ($kasus->bukti_investigasi && Storage::disk('public')->exists($kasus->bukti_investigasi)) {
                Storage::disk('public')->delete($kasus->bukti_investigasi);
            }
            $kasus->bukti_investigasi = $request->file('bukti_investigasi')->store('bukti_investigasi', 'public');
        } elseif ($request->input('delete_bukti_investigasi') == '1') {
            if ($kasus->bukti_investigasi && Storage::disk('public')->exists($kasus->bukti_investigasi)) {
                Storage::disk('public')->delete($kasus->bukti_investigasi);
            }
            $kasus->bukti_investigasi = null;
        }

        $kasus->save();

        AuditLogger::record(
            modul: 'Bukti',
            aksi: 'UPDATE',
            deskripsi: 'Admin memperbarui berkas bukti pada kasus ' . $kasus->kode_tiket . '.',
            pengaduan: $kasus,
            dataBaru: $kasus->only(['lampiran_bukti', 'lampiran_susulan', 'bukti_investigasi'])
        );

        return redirect()->back()->with('success', 'File bukti berhasil diperbarui!');
    }

    public function destroyBukti($id)
    {
        $kasus = Pengaduan::findOrFail($id);
        $dataLama = $kasus->only(['lampiran_bukti', 'lampiran_susulan', 'bukti_investigasi']);
        
        // 1. Hapus Lampiran Bukti Awal
        if ($kasus->lampiran_bukti && Storage::disk('public')->exists($kasus->lampiran_bukti)) {
            Storage::disk('public')->delete($kasus->lampiran_bukti);
        }
        
        // 2. Hapus Lampiran Bukti Tambahan/Susulan (dari Storage atau public_path)
        if ($kasus->lampiran_susulan) {
            $publicPath = public_path('uploads/pengaduan/' . $kasus->lampiran_susulan);
            if (file_exists($publicPath)) {
                @unlink($publicPath);
            }
            if (Storage::disk('public')->exists($kasus->lampiran_susulan)) {
                Storage::disk('public')->delete($kasus->lampiran_susulan);
            }
        }
        
        // 3. Hapus Bukti Investigasi Lapangan
        if ($kasus->bukti_investigasi && Storage::disk('public')->exists($kasus->bukti_investigasi)) {
            Storage::disk('public')->delete($kasus->bukti_investigasi);
        }

        $kasus->update([
            'lampiran_bukti'    => null,
            'lampiran_susulan'  => null,
            'bukti_investigasi' => null
        ]);

        AuditLogger::record(
            modul: 'Bukti',
            aksi: 'DELETE',
            deskripsi: 'Admin menghapus seluruh berkas bukti pada kasus ' . $kasus->kode_tiket . '.',
            pengaduan: $kasus,
            dataLama: $dataLama
        );

        return redirect()->back()->with('success', 'Seluruh file bukti pada kasus ini berhasil dihapus permanen!');
    }

    // REVISI: Fungsi Tanggapan diubah menjadi Informasi Tambahan
    public function updateInfoTambahan(Request $request, $id)
    {
        $validatedData = $request->validate([
            'pesan_susulan' => 'required|string',
        ]);

        $kasus = Pengaduan::findOrFail($id);
        $dataLama = ['pesan_susulan' => $kasus->pesan_susulan];
        $kasus->update($validatedData);

        AuditLogger::record(
            modul: 'Pengaduan',
            aksi: 'UPDATE',
            deskripsi: 'Admin memperbarui informasi tambahan kasus ' . $kasus->kode_tiket . '.',
            pengaduan: $kasus,
            dataLama: $dataLama,
            dataBaru: $validatedData
        );

        return redirect()->back()->with('success', 'Informasi tambahan berhasil diperbarui!');
    }

    public function destroyInfoTambahan($id)
    {
        $kasus = Pengaduan::findOrFail($id);
        $dataLama = $kasus->only(['pesan_susulan', 'lampiran_susulan']);
        
        if ($kasus->lampiran_susulan && Storage::disk('public')->exists($kasus->lampiran_susulan)) {
            Storage::disk('public')->delete($kasus->lampiran_susulan);
        }

        $kasus->update([
            'pesan_susulan' => null,
            'lampiran_susulan' => null,
        ]);

        AuditLogger::record(
            modul: 'Pengaduan',
            aksi: 'DELETE',
            deskripsi: 'Admin menghapus informasi tambahan beserta lampiran pada kasus ' . $kasus->kode_tiket . '.',
            pengaduan: $kasus,
            dataLama: $dataLama
        );

        return redirect()->back()->with('success', 'Informasi tambahan beserta lampirannya berhasil dihapus permanen!');
    }

    // FUNGSI CETAK PDF DETAIL KASUS
    public function cetakPdf($id)
    {
        $pengaduan = Pengaduan::with(['user', 'user.pegawai', 'investigator', 'investigator.pegawai'])->findOrFail($id);

        AuditLogger::record(
            modul: 'Laporan',
            aksi: 'EXPORT',
            deskripsi: 'Admin mencetak Berita Acara PDF detail kasus ' . $pengaduan->kode_tiket . '.',
            pengaduan: $pengaduan
        );

        $pdf = Pdf::loadView('admin.pdf_detail', compact('pengaduan'));

        return $pdf->stream('Laporan_SAPA_PEMKO_'. $pengaduan->kode_tiket . '.pdf', ['Attachment' => false]);
    }

    // HELPER BERSAMA: MEMBANGUN DATA LAPORAN (PREVIEW & CETAK PDF)
    private function buildLaporanData(Request $request, string $kategori): ?array
    {
        $analitikService = new LaporanAnalitikService();
        $daftarTahun = $analitikService->getAvailableYears();
        $defaultTahun = $daftarTahun[0] ?? (int) now()->year;

        $periodeMode = $request->input('periode_mode', 'semua');
        if (!in_array($periodeMode, ['semua', 'tanggal', 'bulan', 'tahun'], true)) {
            $periodeMode = 'semua';
        }

        $dari = $request->filled('dari') ? trim((string) $request->input('dari')) : '';
        $sampai = $request->filled('sampai') ? trim((string) $request->input('sampai')) : '';
        $bulan = (int) $request->input('bulan', now()->month);
        if ($bulan < 1 || $bulan > 12) {
            $bulan = (int) now()->month;
        }
        $tahun = (int) $request->input('tahun', $defaultTahun);
        if ($tahun < 2000 || $tahun > 2100) {
            $tahun = $defaultTahun;
        }

        $status = trim((string) $request->input('status', ''));
        $tingkat = trim((string) $request->input('tingkat', ''));
        $peran = trim((string) $request->input('peran', ''));
        $modul = trim((string) $request->input('modul', ''));
        $aksi = trim((string) $request->input('aksi', ''));

        $namaBulanList = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $applyPeriode = function ($query, string $dateColumn) use ($periodeMode, $dari, $sampai, $bulan, $tahun) {
            if ($periodeMode === 'tanggal') {
                if ($dari !== '') {
                    $query->whereDate($dateColumn, '>=', $dari);
                }
                if ($sampai !== '') {
                    $query->whereDate($dateColumn, '<=', $sampai);
                }
            } elseif ($periodeMode === 'bulan') {
                $query->whereMonth($dateColumn, $bulan)->whereYear($dateColumn, $tahun);
            } elseif ($periodeMode === 'tahun') {
                $query->whereYear($dateColumn, $tahun);
            }
            return $query;
        };

        $buildPeriodeText = function () use ($periodeMode, $dari, $sampai, $bulan, $tahun, $namaBulanList): string {
            if ($periodeMode === 'tanggal') {
                if ($dari !== '' && $sampai !== '') {
                    return 'Periode: ' . \Carbon\Carbon::parse($dari)->format('d/m/Y') . ' s.d. ' . \Carbon\Carbon::parse($sampai)->format('d/m/Y');
                }
                if ($dari !== '') {
                    return 'Periode: Mulai ' . \Carbon\Carbon::parse($dari)->format('d/m/Y');
                }
                if ($sampai !== '') {
                    return 'Periode: Sampai ' . \Carbon\Carbon::parse($sampai)->format('d/m/Y');
                }
                return 'Periode: Semua Periode';
            }
            if ($periodeMode === 'bulan') {
                return 'Periode: ' . ($namaBulanList[$bulan] ?? $bulan) . ' ' . $tahun;
            }
            if ($periodeMode === 'tahun') {
                return 'Periode: Tahun ' . $tahun;
            }
            return 'Periode: Semua Periode';
        };

        $statusLabelMap = [
            'masuk'         => 'Menunggu Verifikasi',
            'investigasi'   => 'Investigasi',
            'tindak_lanjut' => 'Menunggu Tindak Lanjut',
            'selesai'       => 'Selesai',
            'ditolak'       => 'Ditolak',
        ];

        $title = '';
        $shortTitle = '';
        $subtitle = '';
        $filterType = 'none'; // 'pengaduan' | 'log' | 'analitik' | 'none'
        $statusOptions = [];
        $data = collect();
        $analitik = null;
        $summaryParts = [];

        switch ($kategori) {
            case 'kasus':
                $title = 'LAPORAN REKAPITULASI DATA KASUS';
                $shortTitle = 'Laporan Data Kasus';
                $subtitle = 'Pilih periode dan filter kasus, klik Tampilkan, lalu Cetak PDF.';
                $filterType = 'pengaduan';
                $statusOptions = [
                    'masuk'         => 'Menunggu Verifikasi',
                    'investigasi'   => 'Investigasi',
                    'tindak_lanjut' => 'Menunggu Tindak Lanjut',
                    'selesai'       => 'Selesai',
                    'ditolak'       => 'Ditolak',
                ];
                $q = Pengaduan::with('user');
                $applyPeriode($q, 'created_at');
                if ($status !== '') {
                    $q->where('status', $status);
                }
                if ($tingkat !== '') {
                    $q->where('tingkat_pelanggaran', $tingkat);
                }
                $data = $q->latest()->get();
                $summaryParts[] = $buildPeriodeText();
                $summaryParts[] = 'Status: ' . ($status !== '' ? ($statusLabelMap[$status] ?? ucfirst($status)) : 'Semua');
                $summaryParts[] = 'Tingkat: ' . ($tingkat !== '' ? $tingkat : 'Semua');
                break;

            case 'investigasi':
                $title = 'LAPORAN REKAPITULASI DATA HASIL INVESTIGASI';
                $shortTitle = 'Laporan Hasil Investigasi';
                $subtitle = 'Pilih periode dan filter hasil investigasi, klik Tampilkan, lalu Cetak PDF.';
                $filterType = 'pengaduan';
                $statusOptions = [
                    'investigasi'   => 'Investigasi',
                    'tindak_lanjut' => 'Menunggu Tindak Lanjut',
                    'selesai'       => 'Selesai',
                ];
                $q = Pengaduan::with(['instansi', 'investigator'])->where(function ($sub) {
                    $sub->whereNotNull('fakta_lapangan')->orWhereNotNull('hasil_investigasi');
                });
                $applyPeriode($q, 'updated_at');
                if ($status !== '') {
                    $q->where('status', $status);
                }
                if ($tingkat !== '') {
                    $q->where('tingkat_pelanggaran', $tingkat);
                }
                $data = $q->latest()->get();
                $summaryParts[] = $buildPeriodeText();
                $summaryParts[] = 'Status: ' . ($status !== '' ? ($statusLabelMap[$status] ?? ucfirst($status)) : 'Semua');
                $summaryParts[] = 'Tingkat: ' . ($tingkat !== '' ? $tingkat : 'Semua');
                break;

            case 'tindaklanjut':
                $title = 'LAPORAN REKAPITULASI DATA TINDAK LANJUT';
                $shortTitle = 'Laporan Tindak Lanjut & Sanksi';
                $subtitle = 'Pilih periode eksekusi dan filter tindak lanjut, klik Tampilkan, lalu Cetak PDF.';
                $filterType = 'pengaduan';
                $statusOptions = [
                    'tindak_lanjut' => 'Menunggu Tindak Lanjut',
                    'selesai'       => 'Selesai',
                ];
                $q = Pengaduan::with(['instansi', 'investigator'])->whereNotNull('tindak_lanjut');
                $applyPeriode($q, 'tanggal_tindak_lanjut');
                if ($status !== '') {
                    $q->where('status', $status);
                }
                if ($tingkat !== '') {
                    $q->where('tingkat_pelanggaran', $tingkat);
                }
                $data = $q->latest()->get();
                $summaryParts[] = $buildPeriodeText();
                $summaryParts[] = 'Status: ' . ($status !== '' ? ($statusLabelMap[$status] ?? ucfirst($status)) : 'Semua');
                $summaryParts[] = 'Tingkat: ' . ($tingkat !== '' ? $tingkat : 'Semua');
                break;

            case 'bukti':
                $title = 'LAPORAN REKAPITULASI ARSIP LAMPIRAN BUKTI';
                $shortTitle = 'Laporan Arsip Berkas Bukti';
                $subtitle = 'Pilih periode dan filter arsip bukti, klik Tampilkan, lalu Cetak PDF.';
                $filterType = 'pengaduan';
                $statusOptions = [
                    'masuk'         => 'Menunggu Verifikasi',
                    'investigasi'   => 'Investigasi',
                    'tindak_lanjut' => 'Menunggu Tindak Lanjut',
                    'selesai'       => 'Selesai',
                    'ditolak'       => 'Ditolak',
                ];
                $q = Pengaduan::where(function ($sub) {
                    $sub->whereNotNull('lampiran_bukti')
                        ->orWhereNotNull('lampiran_susulan')
                        ->orWhereNotNull('bukti_investigasi');
                });
                $applyPeriode($q, 'created_at');
                if ($status !== '') {
                    $q->where('status', $status);
                }
                if ($tingkat !== '') {
                    $q->where('tingkat_pelanggaran', $tingkat);
                }
                $data = $q->latest()->get();
                $summaryParts[] = $buildPeriodeText();
                $summaryParts[] = 'Status: ' . ($status !== '' ? ($statusLabelMap[$status] ?? ucfirst($status)) : 'Semua');
                $summaryParts[] = 'Tingkat: ' . ($tingkat !== '' ? $tingkat : 'Semua');
                break;

            case 'tanggapan':
                $title = 'LAPORAN REKAPITULASI DATA INFORMASI TAMBAHAN PELAPOR';
                $shortTitle = 'Laporan Informasi Susulan Pelapor';
                $subtitle = 'Pilih periode dan filter informasi susulan, klik Tampilkan, lalu Cetak PDF.';
                $filterType = 'pengaduan';
                $statusOptions = [
                    'masuk'         => 'Menunggu Verifikasi',
                    'investigasi'   => 'Investigasi',
                    'tindak_lanjut' => 'Menunggu Tindak Lanjut',
                    'selesai'       => 'Selesai',
                    'ditolak'       => 'Ditolak',
                ];
                $q = Pengaduan::whereNotNull('pesan_susulan')->with('user');
                $applyPeriode($q, 'updated_at');
                if ($status !== '') {
                    $q->where('status', $status);
                }
                if ($tingkat !== '') {
                    $q->where('tingkat_pelanggaran', $tingkat);
                }
                $data = $q->latest()->get();
                $summaryParts[] = $buildPeriodeText();
                $summaryParts[] = 'Status: ' . ($status !== '' ? ($statusLabelMap[$status] ?? ucfirst($status)) : 'Semua');
                $summaryParts[] = 'Tingkat: ' . ($tingkat !== '' ? $tingkat : 'Semua');
                break;

            case 'log_aktivitas':
                $title = 'LAPORAN JEJAK AUDIT & LOG AKTIVITAS PENGGUNA';
                $shortTitle = 'Laporan Log Aktivitas (Jejak Audit)';
                $subtitle = 'Pilih periode, peran, modul, atau aksi, klik Tampilkan, lalu Cetak PDF.';
                $filterType = 'log';
                $q = LogAktivitas::with(['user', 'pengaduan']);
                $applyPeriode($q, 'created_at');
                if ($peran !== '') {
                    $q->where('peran_pengguna', $peran);
                }
                if ($modul !== '') {
                    $q->where('modul', $modul);
                }
                if ($aksi !== '') {
                    $q->where('aksi', $aksi);
                }
                $data = $q->latest('created_at')->limit(500)->get();
                $summaryParts[] = $buildPeriodeText();
                $summaryParts[] = 'Peran: ' . ($peran !== '' ? ucfirst($peran) : 'Semua');
                $summaryParts[] = 'Modul: ' . ($modul !== '' ? $modul : 'Semua');
                $summaryParts[] = 'Aksi: ' . ($aksi !== '' ? $aksi : 'Semua');
                break;

            case 'rekap_kategori_bulanan':
                $title = "LAPORAN REKAPITULASI PENGADUAN PER KATEGORI PER BULAN (TAHUN {$tahun})";
                $shortTitle = 'Analitik Pengaduan per Kategori / Bulan';
                $subtitle = 'Pilih tahun laporan untuk menampilkan matriks bulanan, lalu Cetak PDF.';
                $filterType = 'analitik';
                $analitik = $analitikService->rekapKategoriPerBulan($tahun);
                $summaryParts[] = "Periode: Januari – Desember {$tahun}";
                break;

            case 'rekap_waktu_triwulan':
                $title = "LAPORAN RATA-RATA WAKTU PENYELESAIAN KASUS PER INSTANSI PER TRIWULAN (TAHUN {$tahun})";
                $shortTitle = 'Analitik Waktu Penyelesaian / Triwulan';
                $subtitle = 'Pilih tahun laporan untuk melihat rata-rata hari penyelesaian per instansi per triwulan.';
                $filterType = 'analitik';
                $analitik = $analitikService->rekapWaktuPenyelesaianPerInstansiTriwulan($tahun);
                $summaryParts[] = "Periode: Triwulan I – IV Tahun {$tahun}";
                break;

            case 'rekap_persentase_semester':
                $title = "LAPORAN PERSENTASE KASUS SELESAI PER SEMESTER (TAHUN {$tahun})";
                $shortTitle = 'Analitik Persentase Kasus Selesai / Semester';
                $subtitle = 'Pilih tahun laporan untuk melihat rasio penyelesaian kasus Semester I & II.';
                $filterType = 'analitik';
                $analitik = $analitikService->rekapPersentaseSelesaiPerSemester($tahun);
                $summaryParts[] = "Periode: Semester I & II Tahun {$tahun}";
                break;

            case 'pegawai':
                $title = 'LAPORAN REKAPITULASI DATA AKSES PENGAWAS (AKUN)';
                $shortTitle = 'Laporan Data Akses Pengawas';
                $subtitle = 'Pratinjau daftar akun login internal sebelum dicetak ke PDF.';
                $data = User::whereIn('peran', ['admin', 'investigator', 'verifikator'])->latest()->get();
                $summaryParts[] = 'Semua Akun Pengawas Terdaftar';
                break;

            case 'pengguna':
                $title = 'LAPORAN REKAPITULASI DATA PELAPOR';
                $shortTitle = 'Laporan Data Pelapor';
                $subtitle = 'Pratinjau daftar akun pelapor terdaftar sebelum dicetak ke PDF.';
                $data = User::where('peran', 'pelapor')->orWhereNull('peran')->latest()->get();
                $summaryParts[] = 'Semua Pelapor Terdaftar';
                break;

            case 'master_pegawai':
                $title = 'LAPORAN REKAPITULASI MASTER DATA PEGAWAI';
                $shortTitle = 'Laporan Master Data Pegawai';
                $subtitle = 'Pratinjau master data pegawai Pemerintah Kota Banjarmasin.';
                $data = Pegawai::with(['user', 'instansi'])->latest()->get();
                $summaryParts[] = 'Semua Pegawai Terdaftar';
                break;

            case 'kategori':
                $title = 'LAPORAN REKAPITULASI KATEGORI PELANGGARAN';
                $shortTitle = 'Laporan Kategori Pelanggaran';
                $subtitle = 'Pratinjau rekapitulasi kategori pelanggaran beserta rincian status kasus.';
                $data = \App\Models\Kategori::with('pengaduans')->latest()->get();
                $summaryParts[] = 'Semua Kategori Pelanggaran';
                break;

            case 'instansi':
                $title = 'LAPORAN DATA MASTER INSTANSI';
                $shortTitle = 'Laporan Data Master Instansi';
                $subtitle = 'Pratinjau daftar SKPD / Instansi terdaftar beserta jumlah pegawai dan kasus.';
                $data = Instansi::withCount(['pegawais', 'pengaduans'])->orderBy('id', 'asc')->get();
                $summaryParts[] = 'Semua Instansi / SKPD Terdaftar';
                break;

            default:
                return null;
        }

        $filters = [
            'periode_mode' => $periodeMode,
            'dari'         => $dari,
            'sampai'       => $sampai,
            'bulan'        => $bulan,
            'tahun'        => $tahun,
            'status'       => $status,
            'tingkat'      => $tingkat,
            'peran'        => $peran,
            'modul'        => $modul,
            'aksi'         => $aksi,
        ];

        $activeQueryParams = [];
        if ($filterType === 'pengaduan') {
            if ($periodeMode !== 'semua') {
                $activeQueryParams['periode_mode'] = $periodeMode;
                if ($periodeMode === 'tanggal') {
                    if ($dari !== '') $activeQueryParams['dari'] = $dari;
                    if ($sampai !== '') $activeQueryParams['sampai'] = $sampai;
                } elseif ($periodeMode === 'bulan') {
                    $activeQueryParams['bulan'] = $bulan;
                    $activeQueryParams['tahun'] = $tahun;
                } elseif ($periodeMode === 'tahun') {
                    $activeQueryParams['tahun'] = $tahun;
                }
            }
            if ($status !== '') $activeQueryParams['status'] = $status;
            if ($tingkat !== '') $activeQueryParams['tingkat'] = $tingkat;
        } elseif ($filterType === 'log') {
            if ($periodeMode !== 'semua') {
                $activeQueryParams['periode_mode'] = $periodeMode;
                if ($periodeMode === 'tanggal') {
                    if ($dari !== '') $activeQueryParams['dari'] = $dari;
                    if ($sampai !== '') $activeQueryParams['sampai'] = $sampai;
                } elseif ($periodeMode === 'bulan') {
                    $activeQueryParams['bulan'] = $bulan;
                    $activeQueryParams['tahun'] = $tahun;
                } elseif ($periodeMode === 'tahun') {
                    $activeQueryParams['tahun'] = $tahun;
                }
            }
            if ($peran !== '') $activeQueryParams['peran'] = $peran;
            if ($modul !== '') $activeQueryParams['modul'] = $modul;
            if ($aksi !== '') $activeQueryParams['aksi'] = $aksi;
        } elseif ($filterType === 'analitik') {
            $activeQueryParams['tahun'] = $tahun;
        }

        return [
            'kategori'          => $kategori,
            'title'             => $title,
            'shortTitle'        => $shortTitle,
            'subtitle'          => $subtitle,
            'filterType'        => $filterType,
            'statusOptions'     => $statusOptions,
            'data'              => $data,
            'analitik'          => $analitik,
            'tahun'             => $tahun,
            'daftarTahun'       => $daftarTahun,
            'namaBulanList'     => $namaBulanList,
            'filters'           => $filters,
            'filterSummary'     => implode(' • ', $summaryParts),
            'activeQueryParams' => $activeQueryParams,
        ];
    }

    // HALAMAN PREVIEW & FILTER LAPORAN (GAYA SIPELAB)
    public function previewLaporan(Request $request, $kategori)
    {
        $payload = $this->buildLaporanData($request, $kategori);
        if (!$payload) {
            return redirect()->route('admin.dashboard')->with('error', 'Kategori laporan tidak valid!');
        }

        return view('admin.laporan_preview', $payload);
    }

    // FUNGSI CETAK REKAPITULASI (PDF)
    public function cetakRekap(Request $request, $kategori)
    {
        $payload = $this->buildLaporanData($request, $kategori);
        if (!$payload) {
            return redirect()->back()->with('error', 'Kategori rekapitulasi tidak valid!');
        }

        AuditLogger::record(
            modul: 'Laporan',
            aksi: 'EXPORT',
            deskripsi: 'Admin mencetak laporan PDF kategori: ' . strtoupper($kategori) . ' (' . $payload['filterSummary'] . ').'
        );

        $pdf = Pdf::loadView('admin.pdf_rekap', [
            'data'          => $payload['data'],
            'title'         => $payload['title'],
            'kategori'      => $payload['kategori'],
            'tahun'         => $payload['tahun'],
            'analitik'      => $payload['analitik'],
            'filterSummary' => $payload['filterSummary'],
        ]);
        
        return $pdf->stream('Rekap_' . $kategori . '_' . date('Ymd') . '.pdf', ['Attachment' => false]);
    }

    // FUNGSI KHUSUS: ADMIN EKSEKUSI VERIFIKASI & DISPOSISI KASUS
    public function verifikasiKasus(Request $request, $id)
    {
        $kasus = Pengaduan::findOrFail($id);
        $statusLama = $kasus->status;

        if ($request->keputusan == 'tolak') {
            $kasus->update([
                'status' => 'ditolak',
                'catatan_verifikator' => $request->catatan_verifikator
            ]);

            AuditLogger::record(
                modul: 'Verifikasi',
                aksi: 'REJECT',
                deskripsi: 'Admin menolak laporan kasus ' . $kasus->kode_tiket . '.',
                pengaduan: $kasus,
                statusSebelum: $statusLama,
                statusSesudah: 'ditolak',
                dataBaru: ['catatan_verifikator' => $request->catatan_verifikator]
            );

            $pesan = 'Laporan kasus berhasil ditolak & ditutup!';
        } else {
            $request->validate([
                'tingkat_pelanggaran' => 'required|string',
                'investigator_id' => 'required|exists:users,id',
            ]);

            $kasus->update([
                'status' => 'investigasi',
                'tingkat_pelanggaran' => $request->tingkat_pelanggaran,
                'investigator_id' => $request->investigator_id,
                'catatan_verifikator' => $request->catatan_verifikator
            ]);

            $investigator = User::find($request->investigator_id);
            AuditLogger::record(
                modul: 'Verifikasi',
                aksi: 'VERIFY',
                deskripsi: 'Admin memverifikasi kasus ' . $kasus->kode_tiket . ' dan mendisposisikan ke Investigator ' . ($investigator->name ?? '-') . '.',
                pengaduan: $kasus,
                statusSebelum: $statusLama,
                statusSesudah: 'investigasi',
                dataBaru: [
                    'tingkat_pelanggaran' => $request->tingkat_pelanggaran,
                    'investigator_id'     => $request->investigator_id,
                    'catatan_verifikator' => $request->catatan_verifikator,
                ]
            );

            $pesan = 'Laporan berhasil diverifikasi & didisposisikan ke meja Investigator!';
        }

        return redirect()->back()->with('success', $pesan);
    }

    // CRUD MASTER DATA PEGAWAI (PROFIL FISIK)
    public function storeMasterPegawai(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'nip' => 'required|string|unique:pegawais,nip',
            'nama_pegawai' => 'required|string|max:255',
            'jenis_kelamin' => 'nullable|in:Laki-laki,Perempuan',
            'tempat_lahir' => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'alamat' => 'nullable|string',
            'status_kepegawaian' => 'required|in:PNS,PPPK,CPNS,Honorer',
            'instansi_id' => 'required|exists:instansis,id',
            'jabatan' => 'required|string|max:255',
            'nomor_hp' => 'nullable|string|max:20',
            'status_aktif' => 'required|in:Aktif,Nonaktif',
        ]);

        $pegawai = Pegawai::create($validated);

        AuditLogger::record(
            modul: 'Master Data',
            aksi: 'CREATE',
            deskripsi: 'Admin menambahkan Master Data Pegawai: ' . $pegawai->nama_pegawai . ' (NIP: ' . $pegawai->nip . ').',
            dataBaru: $pegawai->only(['nip', 'nama_pegawai', 'status_kepegawaian', 'instansi_id', 'jabatan', 'status_aktif'])
        );

        return redirect()->back()->with('success', 'Master Data Pegawai berhasil ditambahkan!');
    }

    public function updateMasterPegawai(Request $request, $id)
    {
        $pegawai = Pegawai::findOrFail($id);
        $dataLama = $pegawai->only(['nip', 'nama_pegawai', 'status_kepegawaian', 'instansi_id', 'jabatan', 'status_aktif']);
        $validated = $request->validate([
            'user_id' => 'nullable|exists:users,id',
            'nip' => 'required|string|unique:pegawais,nip,'.$id,
            'nama_pegawai' => 'required|string|max:255',
            'jenis_kelamin' => 'nullable|in:Laki-laki,Perempuan',
            'tempat_lahir' => 'nullable|string|max:255',
            'tanggal_lahir' => 'nullable|date',
            'alamat' => 'nullable|string',
            'status_kepegawaian' => 'required|in:PNS,PPPK,CPNS,Honorer',
            'instansi_id' => 'required|exists:instansis,id',
            'jabatan' => 'required|string|max:255',
            'nomor_hp' => 'nullable|string|max:20',
            'status_aktif' => 'required|in:Aktif,Nonaktif',
        ]);

        $pegawai->update($validated);

        AuditLogger::record(
            modul: 'Master Data',
            aksi: 'UPDATE',
            deskripsi: 'Admin memperbarui Master Data Pegawai: ' . $pegawai->nama_pegawai . ' (NIP: ' . $pegawai->nip . ').',
            dataLama: $dataLama,
            dataBaru: $pegawai->only(['nip', 'nama_pegawai', 'status_kepegawaian', 'instansi_id', 'jabatan', 'status_aktif'])
        );

        return redirect()->back()->with('success', 'Master Data Pegawai berhasil diperbarui!');
    }

    public function destroyMasterPegawai($id)
    {
        $pegawai = Pegawai::findOrFail($id);
        $dataLama = $pegawai->only(['nip', 'nama_pegawai', 'status_kepegawaian', 'instansi_id', 'jabatan']);
        $pegawai->delete();

        AuditLogger::record(
            modul: 'Master Data',
            aksi: 'DELETE',
            deskripsi: 'Admin menghapus Master Data Pegawai: ' . $dataLama['nama_pegawai'] . ' (NIP: ' . $dataLama['nip'] . ').',
            dataLama: $dataLama
        );

        return redirect()->back()->with('success', 'Master Data Pegawai berhasil dihapus!');
    }
}