<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kertas Kerja Investigasi #{{ $pengaduan->kode_tiket }} - Portal Investigator</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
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
    </script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen font-sans antialiased">

    <!-- Top Navbar (Seragam dengan Portal Verifikator & Admin) -->
    <header class="h-14 bg-white shadow-sm flex items-center justify-between px-4 sm:px-6 lg:px-8 z-30 border-b border-slate-200 sticky top-0">
        <div class="flex items-center gap-3">
            <a href="{{ route('investigator.dashboard', ['tab' => 'antrean']) }}" class="inline-flex items-center gap-1.5 text-slate-600 hover:text-bjm-dark bg-slate-100 hover:bg-slate-200 border border-slate-200 px-3 py-1.5 rounded-lg text-xs font-bold transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Kembali ke Antrean
            </a>
            <div class="hidden sm:flex items-center gap-2 pl-2 border-l border-slate-200">
                <img src="{{ asset('images/logo-bjm.png') }}" alt="Pemko Banjarmasin" class="w-7 h-auto">
                <span class="font-bold text-xs text-slate-800">Portal Investigator</span>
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
        </div>
    </header>

    <!-- Hero Banner -->
    <div class="bg-gradient-to-r from-slate-950 via-bjm-dark to-slate-900 pt-7 pb-16 px-4 sm:px-6 lg:px-8 border-b-4 border-bjm-gold relative overflow-hidden">
        <div class="absolute top-0 right-0 -mt-6 -mr-6 w-48 h-48 bg-bjm-gold rounded-full blur-3xl opacity-10 pointer-events-none"></div>
        <div class="max-w-7xl mx-auto relative z-10 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-amber-500/20 text-amber-400 border border-amber-500/30 text-[10px] font-bold uppercase tracking-wider mb-2">
                    <span>🕵️‍♂️</span> Pemeriksaan Lapangan & Kertas Kerja
                </div>
                <h1 class="text-xl sm:text-2xl font-bold text-white tracking-tight">
                    Investigasi Kasus <span class="font-mono text-amber-400">#{{ $pengaduan->kode_tiket }}</span>
                </h1>
                <p class="text-slate-400 text-xs sm:text-sm mt-1">Pelajari berkas laporan dan lengkapi hasil pemeriksaan lapangan secara objektif.</p>
            </div>
            <div class="shrink-0">
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-extrabold uppercase tracking-wider border
                    {{ $pengaduan->tingkat_pelanggaran == 'Berat' ? 'bg-red-500/20 text-red-300 border-red-400/40' : ($pengaduan->tingkat_pelanggaran == 'Sedang' ? 'bg-amber-500/20 text-amber-300 border-amber-400/40' : 'bg-emerald-500/20 text-emerald-300 border-emerald-400/40') }}">
                    Tingkat: {{ $pengaduan->tingkat_pelanggaran ?? 'Umum' }}
                </span>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-10 pb-12 relative z-20">

        @if($errors->any())
            <div class="mb-5 bg-red-50 border-l-4 border-red-500 px-4 py-3 rounded-r-xl shadow-sm text-xs text-red-800">
                <p class="font-bold mb-1">Mohon periksa kembali isian Anda:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- SIDEBAR KIRI: BERKAS LAPORAN -->
            <div class="lg:col-span-1 space-y-5">

                <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
                    <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 flex items-center gap-2">
                        <svg class="w-4 h-4 text-bjm-gold" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        <h3 class="text-xs font-extrabold text-slate-800 uppercase tracking-wider">Berkas Laporan</h3>
                    </div>

                    <div class="p-5 space-y-4 text-xs">
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase mb-0.5">Pelapor</p>
                                <p class="text-slate-800 font-bold">{{ $pengaduan->nama_pelapor }}</p>
                                <p class="text-slate-500 text-[10px] mt-0.5 break-all">{{ $pengaduan->nomor_hp }} | {{ $pengaduan->email }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase mb-0.5">Kategori</p>
                                <p class="text-slate-800 font-bold">{{ $pengaduan->kategori_laporan }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase mb-0.5">Tgl Kejadian</p>
                                <p class="text-slate-700 font-medium">{{ \Carbon\Carbon::parse($pengaduan->tanggal_kejadian)->format('d M Y') }}</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold text-slate-400 uppercase mb-0.5">Tingkat</p>
                                <span class="text-[10px] font-black uppercase tracking-wider px-2 py-0.5 rounded border inline-block
                                    {{ $pengaduan->tingkat_pelanggaran == 'Berat' ? 'bg-red-50 text-red-600 border-red-200' : ($pengaduan->tingkat_pelanggaran == 'Sedang' ? 'bg-amber-50 text-amber-600 border-amber-200' : 'bg-emerald-50 text-emerald-600 border-emerald-200') }}">
                                    {{ $pengaduan->tingkat_pelanggaran ?? 'Umum' }}
                                </span>
                            </div>
                        </div>

                        <div class="pt-3 border-t border-slate-100">
                            <p class="text-[10px] font-bold text-slate-400 uppercase mb-0.5">Judul Laporan</p>
                            <p class="text-slate-800 font-bold text-sm leading-snug">{{ $pengaduan->judul_laporan }}</p>
                        </div>

                        <div>
                            <p class="text-[10px] font-bold text-slate-400 uppercase mb-0.5">Lokasi Kejadian</p>
                            <p class="text-slate-700 font-medium">{{ $pengaduan->lokasi_kejadian }}</p>
                        </div>

                        <div class="pt-3 border-t border-slate-100">
                            <p class="text-[10px] font-bold text-slate-400 uppercase mb-1.5">Kronologi / Isi Laporan</p>
                            <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-200 max-h-48 overflow-y-auto shadow-inner">
                                <p class="text-slate-700 leading-relaxed whitespace-pre-line">{{ $pengaduan->isi_laporan }}</p>
                            </div>
                        </div>

                        @if($pengaduan->lampiran_bukti)
                        <div class="pt-3 border-t border-slate-100">
                            <a href="{{ asset('storage/' . $pengaduan->lampiran_bukti) }}" target="_blank" class="flex items-center justify-center gap-2 w-full bg-blue-50 hover:bg-blue-600 text-blue-600 hover:text-white py-2.5 rounded-xl text-xs transition border border-blue-200 shadow-xs font-bold">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                                Lihat Bukti Pelapor
                            </a>
                        </div>
                        @endif
                    </div>
                </div>

                @if($pengaduan->catatan_verifikator)
                <div class="bg-amber-50 border border-amber-200 rounded-xl p-5 shadow-sm border-l-4 border-l-amber-500">
                    <h3 class="text-xs font-extrabold text-amber-800 uppercase tracking-wider mb-1.5 flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Instruksi Verifikator
                    </h3>
                    <p class="text-amber-900 text-xs font-medium leading-relaxed">
                        "{{ $pengaduan->catatan_verifikator }}"
                    </p>
                </div>
                @endif

                @if($pengaduan->pesan_susulan)
                <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
                    <div class="px-5 py-3.5 bg-cyan-50/70 border-b border-cyan-100 flex items-center gap-2">
                        <svg class="w-4 h-4 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <h3 class="text-xs font-extrabold text-cyan-900 uppercase tracking-wider">Informasi Tambahan Pelapor</h3>
                    </div>
                    <div class="p-5 space-y-3 text-xs">
                        <div class="bg-slate-50 p-3.5 rounded-xl border border-slate-200 text-slate-700 leading-relaxed italic">
                            "{{ $pengaduan->pesan_susulan }}"
                        </div>
                        @if($pengaduan->lampiran_susulan)
                            @php
                                $isStorageFile = \Illuminate\Support\Str::startsWith($pengaduan->lampiran_susulan, ['bukti_susulan/', 'bukti_pengaduan/']);
                                $filePath = $isStorageFile ? asset('storage/' . $pengaduan->lampiran_susulan) : asset('uploads/pengaduan/' . $pengaduan->lampiran_susulan);
                            @endphp
                            <a href="{{ $filePath }}" target="_blank" class="inline-flex items-center gap-1.5 bg-cyan-50 hover:bg-cyan-600 border border-cyan-200 text-cyan-700 hover:text-white font-bold px-3 py-2 rounded-lg text-[11px] transition shadow-xs">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                                Lihat Lampiran Bukti Tambahan
                            </a>
                        @endif
                    </div>
                </div>
                @endif

            </div>

            <!-- KANAN: KERTAS KERJA INVESTIGATOR -->
            <div class="lg:col-span-2">
                <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
                    <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex items-center gap-3">
                        <div class="bg-bjm-gold p-2 rounded-lg text-white shadow-xs">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-slate-800">Kertas Kerja Investigator</h3>
                            <p class="text-xs text-slate-500">Lengkapi temuan lapangan, keterangan pihak terkait, serta kesimpulan audit.</p>
                        </div>
                    </div>

                    <form action="{{ route('investigator.update', $pengaduan->id) }}" method="POST" enctype="multipart/form-data" class="p-6">
                        @csrf
                        @method('PUT')

                        <div class="space-y-5 mb-6">
                            <!-- KOLOM 1: INSTANSI -->
                            <div>
                                <label class="block text-xs font-extrabold uppercase tracking-wider mb-1 text-slate-700">1. Instansi Terlapor</label>
                                <p class="text-[11px] text-slate-500 mb-2">Pilih instansi tempat kejadian / terlapor berada.</p>
                                <select name="instansi_id" required
                                    class="w-full bg-white border border-slate-300 text-slate-800 rounded-xl px-3.5 py-2.5 focus:border-bjm-gold focus:ring-1 focus:ring-bjm-gold outline-none shadow-xs transition text-xs sm:text-sm">
                                    <option value="" disabled {{ old('instansi_id', $pengaduan->instansi_id) ? '' : 'selected' }}>-- Pilih Instansi Terlapor --</option>
                                    @foreach($instansis as $instansi)
                                        <option value="{{ $instansi->id }}" {{ old('instansi_id', $pengaduan->instansi_id) == $instansi->id ? 'selected' : '' }}>
                                            {{ $instansi->nama_instansi }} {{ $instansi->singkatan ? '('.$instansi->singkatan.')' : '' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- KOLOM 2 -->
                            <div>
                                <label class="block text-xs font-extrabold uppercase tracking-wider mb-1 text-slate-700">2. Fakta Objektif yang Ditemukan di Lapangan</label>
                                <p class="text-[11px] text-slate-500 mb-2">Uraikan kondisi nyata di lokasi. Jika tidak ada bukti pelanggaran, sebutkan secara jujur.</p>
                                <textarea name="fakta_lapangan" rows="4" required
                                    class="w-full bg-white border border-slate-300 text-slate-800 rounded-xl p-3.5 focus:border-bjm-gold focus:ring-1 focus:ring-bjm-gold outline-none leading-relaxed shadow-xs transition text-xs sm:text-sm"
                                    placeholder="Contoh Terbukti: Ditemukan 2 unit laptop dinas di rumah terlapor...&#10;Contoh Tidak Terbukti: Hasil sidak gudang hari Sabtu jam 10 pagi, seluruh 50 unit komputer komplet bersegel resmi. Tidak ada aset yang hilang.">{{ old('fakta_lapangan', $pengaduan->fakta_lapangan ?? '') }}</textarea>
                            </div>

                            <!-- KOLOM 3 -->
                            <div>
                                <label class="block text-xs font-extrabold uppercase tracking-wider mb-1 text-slate-700">3. Pihak Terkait yang Dimintai Keterangan</label>
                                <p class="text-[11px] text-slate-500 mb-2">Sebutkan saksi/terlapor beserta esensi keterangan mereka.</p>
                                <textarea name="pihak_terlibat" rows="3" required
                                    class="w-full bg-white border border-slate-300 text-slate-800 rounded-xl p-3.5 focus:border-bjm-gold focus:ring-1 focus:ring-bjm-gold outline-none leading-relaxed shadow-xs transition text-xs sm:text-sm"
                                    placeholder="Contoh: Bapak Hendra (Kepala Gudang) menyatakan bahwa seluruh barang baru disortir dan tidak pernah dikeluarkan tanpa surat izin...">{{ old('pihak_terlibat', $pengaduan->pihak_terlibat ?? '') }}</textarea>
                            </div>

                            <!-- KOLOM 4 -->
                            <div>
                                <label class="block text-xs font-extrabold uppercase tracking-wider mb-1 text-slate-700">4. Kesimpulan Materiil & Rekomendasi</label>
                                <p class="text-[11px] text-slate-500 mb-2">Tuliskan putusan investigasi Anda secara tegas agar Verifikator mudah mengambil keputusan.</p>
                                <textarea name="kesimpulan" rows="4" required
                                    class="w-full bg-white border border-slate-300 text-slate-800 rounded-xl p-3.5 focus:border-bjm-gold focus:ring-1 focus:ring-bjm-gold outline-none leading-relaxed shadow-xs transition text-xs sm:text-sm font-medium"
                                    placeholder="Jika Terbukti: TERBUKTI MELANGGAR. Direkomendasikan pemanggilan terlapor ke Inspektorat...&#10;&#10;Jika Tidak Terbukti: TIDAK TERBUKTI. Dugaan pelapor tidak akurat / salah identifikasi aset. Direkomendasikan penutupan laporan tanpa sanksi.">{{ old('kesimpulan', $pengaduan->kesimpulan ?? '') }}</textarea>
                            </div>

                            <!-- KOLOM 5: BUKTI TEMUAN DENGAN PREVIEW AKTIF -->
                            <div class="pt-4 border-t border-slate-200">
                                <label class="block text-xs font-extrabold uppercase tracking-wider mb-1 text-slate-700">5. Lampiran Bukti Temuan Lapangan (Opsional)</label>
                                <p class="text-[11px] text-slate-500 mb-3">Unggah foto kondisi lapangan atau dokumen klarifikasi dari terlapor.</p>

                                <div class="flex items-center justify-center w-full">
                                    <label id="dropzone-label" for="dropzone-file" class="flex flex-col items-center justify-center w-full h-32 border-2 border-slate-300 border-dashed rounded-xl cursor-pointer bg-slate-50 hover:bg-slate-100 hover:border-bjm-gold transition shadow-inner relative overflow-hidden">
                                        <div id="default-dropzone-content" class="flex flex-col items-center justify-center pt-4 pb-5 text-center px-4">
                                            <svg class="w-8 h-8 mb-2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                                            <p class="mb-0.5 text-xs text-slate-600"><span class="font-bold text-bjm-gold">Klik untuk unggah</span> foto atau berkas temuan</p>
                                            <p class="text-[11px] text-slate-400 font-medium">Mendukung: PDF, JPG, PNG, DOC, DOCX (Maks. 5MB)</p>
                                        </div>

                                        <div id="selected-dropzone-content" class="hidden flex flex-col items-center justify-center w-full h-full bg-emerald-50 text-center px-4">
                                            <div class="w-10 h-10 rounded-full bg-emerald-500 text-white flex items-center justify-center mb-1.5 shadow-sm">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                            </div>
                                            <p class="text-xs font-bold text-emerald-900 truncate max-w-md" id="display-file-name">Nama_File.jpg</p>
                                            <p class="text-[11px] font-semibold text-emerald-600 mt-0.5">✔ File siap diunggah saat Anda menyimpan laporan</p>
                                        </div>

                                        <input id="dropzone-file" type="file" name="bukti_investigasi" class="hidden" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx" />
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="bg-amber-50 border border-amber-200 p-4 rounded-xl mb-5">
                            <p class="text-xs text-amber-800 font-medium flex items-start gap-2 leading-relaxed">
                                <svg class="w-4 h-4 shrink-0 text-amber-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                Pastikan seluruh Kertas Kerja Investigator telah diisi objektif. Setelah disimpan, kasus akan diteruskan ke antrean Tindak Lanjut Verifikator dan tercatat dalam Log Aktivitas.
                            </p>
                        </div>

                        <div class="border-t border-slate-200 pt-5 flex flex-col sm:flex-row items-center justify-end gap-3">
                            <a href="{{ route('investigator.dashboard', ['tab' => 'antrean']) }}" class="w-full sm:w-auto text-center px-5 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-xs transition">
                                Batal
                            </a>
                            <button type="submit" onclick="return confirm('Tutup tahap investigasi lapangan? Pastikan Kertas Kerja sudah terisi lengkap.')"
                                class="w-full sm:w-auto px-6 py-3 bg-emerald-600 hover:bg-emerald-500 text-white font-bold rounded-xl shadow-md shadow-emerald-600/20 transition flex justify-center items-center gap-2 text-xs sm:text-sm tracking-wide">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Selesaikan Investigasi & Simpan Laporan
                            </button>
                        </div>
                    </form>

                </div>
            </div>

        </div>
    </div>

    <!-- SCRIPT PREVIEW FILE INPUT -->
    <script>
        document.getElementById('dropzone-file').addEventListener('change', function(e) {
            const fileName = e.target.files[0]?.name;
            const dropLabel = document.getElementById('dropzone-label');
            const defaultContent = document.getElementById('default-dropzone-content');
            const selectedContent = document.getElementById('selected-dropzone-content');
            const displaySpan = document.getElementById('display-file-name');

            if (fileName) {
                defaultContent.classList.add('hidden');
                selectedContent.classList.remove('hidden');
                displaySpan.textContent = fileName;
                dropLabel.classList.remove('border-slate-300', 'border-dashed', 'bg-slate-50');
                dropLabel.classList.add('border-emerald-500', 'border-solid');
            } else {
                defaultContent.classList.remove('hidden');
                selectedContent.classList.add('hidden');
                dropLabel.classList.add('border-slate-300', 'border-dashed', 'bg-slate-50');
                dropLabel.classList.remove('border-emerald-500', 'border-solid');
            }
        });
    </script>

</body>
</html>
