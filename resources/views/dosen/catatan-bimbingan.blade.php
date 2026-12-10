@extends('layouts.app')

@section('title', 'Catatan Bimbingan')
@section('role', 'Halaman Dosen')

@section('sidebar')
    <nav class="space-y-3">
        <a href="/dosen/dashboard" class="block hover:bg-slate-700 p-3 rounded-lg">
            Dashboard
        </a>

        <a href="/dosen/mahasiswa-bimbingan" class="block hover:bg-slate-700 p-3 rounded-lg">
            Mahasiswa Bimbingan
        </a>

        <a href="/dosen/jadwal-bimbingan" class="block hover:bg-slate-700 p-3 rounded-lg">
            Jadwal Bimbingan
        </a>

        <a href="/dosen/catatan-bimbingan" class="block bg-emerald-700 p-3 rounded-lg">
            Catatan Bimbingan
        </a>

        <a href="#" class="block hover:bg-slate-700 p-3 rounded-lg">
            Dokumen Mahasiswa
        </a>

        <a href="#" class="block hover:bg-slate-700 p-3 rounded-lg">
            Validasi Penelitian
        </a>

        <a href="#" class="block hover:bg-slate-700 p-3 rounded-lg">
            Laporan Bimbingan
        </a>
    </nav>
@endsection

@section('content')
    <h1 class="text-2xl font-bold text-slate-800">
        Catatan Bimbingan
    </h1>

    <p class="text-slate-500 mt-2">
        Berikan arahan, masukan, dan catatan revisi kepada mahasiswa.
    </p>

    <div class="bg-white p-6 rounded-xl shadow-sm mt-6">
        <h2 class="font-bold text-lg mb-5">Tambah Catatan Bimbingan</h2>

        <form>
            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">
                    Nama Mahasiswa
                </label>

                <select class="w-full border rounded-lg p-3">
                    <option>Pilih mahasiswa</option>
                    <option>Contoh Mahasiswa</option>
                    <option>Contoh Mahasiswa 2</option>
                    <option>Contoh Mahasiswa 3</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">
                    Tanggal Bimbingan
                </label>

                <input type="date" class="w-full border rounded-lg p-3">
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">
                    Hasil Bimbingan
                </label>

                <textarea rows="3"
                    class="w-full border rounded-lg p-3"
                    placeholder="Tuliskan ringkasan hasil bimbingan..."></textarea>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-2">
                    Catatan Revisi
                </label>

                <textarea rows="3"
                    class="w-full border rounded-lg p-3"
                    placeholder="Tuliskan bagian yang harus diperbaiki mahasiswa..."></textarea>
            </div>

            <div class="mb-5">
                <label class="block text-sm font-medium mb-2">
                    Status Bimbingan
                </label>

                <select class="w-full border rounded-lg p-3">
                    <option>Pilih status</option>
                    <option>Perlu Revisi</option>
                    <option>Menunggu Perbaikan</option>
                    <option>Disetujui</option>
                </select>
            </div>

            <button type="button"
                class="bg-emerald-700 hover:bg-emerald-800 text-white px-5 py-3 rounded-lg">
                Simpan Catatan
            </button>
        </form>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm mt-6">
        <h2 class="font-bold text-lg mb-5">Riwayat Catatan Bimbingan</h2>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-100 text-slate-600">
                    <tr>
                        <th class="p-3">No.</th>
                        <th class="p-3">Mahasiswa</th>
                        <th class="p-3">Tanggal</th>
                        <th class="p-3">Hasil Bimbingan</th>
                        <th class="p-3">Status</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td class="p-3">1</td>
                        <td class="p-3">Contoh Mahasiswa</td>
                        <td class="p-3">10 Desember 2026</td>
                        <td class="p-3">Pembahasan Bab I</td>
                        <td class="p-3">
                            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs">
                                Perlu Revisi
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection