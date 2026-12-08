<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Instansi;
use App\Services\AuditLogger;

class InstansiController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nama_instansi' => 'required|string|max:255|unique:instansis',
            'singkatan' => 'nullable|string|max:50',
        ]);

        $instansi = Instansi::create($request->all());

        AuditLogger::record(
            modul: 'Master Data',
            aksi: 'CREATE',
            deskripsi: 'Menambahkan master data instansi baru: ' . $instansi->nama_instansi . '.',
            dataBaru: ['nama_instansi' => $instansi->nama_instansi, 'singkatan' => $instansi->singkatan]
        );

        return redirect()->back()->with('success', 'Data Instansi berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $instansi = Instansi::findOrFail($id);

        $request->validate([
            'nama_instansi' => 'required|string|max:255|unique:instansis,nama_instansi,' . $instansi->id,
            'singkatan' => 'nullable|string|max:50',
        ]);

        $dataLama = ['nama_instansi' => $instansi->nama_instansi, 'singkatan' => $instansi->singkatan];
        $instansi->update($request->all());

        AuditLogger::record(
            modul: 'Master Data',
            aksi: 'UPDATE',
            deskripsi: 'Memperbarui master data instansi: ' . $instansi->nama_instansi . '.',
            dataLama: $dataLama,
            dataBaru: ['nama_instansi' => $instansi->nama_instansi, 'singkatan' => $instansi->singkatan]
        );

        return redirect()->back()->with('success', 'Data Instansi berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $instansi = Instansi::findOrFail($id);
        $dataLama = ['nama_instansi' => $instansi->nama_instansi, 'singkatan' => $instansi->singkatan];
        $instansi->delete();

        AuditLogger::record(
            modul: 'Master Data',
            aksi: 'DELETE',
            deskripsi: 'Menghapus master data instansi: ' . $dataLama['nama_instansi'] . '.',
            dataLama: $dataLama
        );

        return redirect()->back()->with('success', 'Data Instansi berhasil dihapus!');
    }
}
