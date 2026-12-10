@extends('layouts.app')

@section('title', 'Laporan Bimbingan')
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

        <a href="/dosen/catatan-bimbingan" class="block hover:bg-slate-700 p-3 rounded-lg">
            Catatan Bimbingan
        </a>

        <a href="/dosen/dokumen-mahasiswa" class="block hover:bg-slate-700 p-3 rounded-lg">
            Dokumen Mahasiswa
        </a>

        <a href="/dosen/validasi-penelitian" class="block hover:bg-slate-700 p-3 rounded-lg">
            Validasi Penelitian
        </a>

        <a href="/dosen/laporan-bimbingan" class="block bg-emerald-700 p-3 rounded-lg">
            Laporan Bimbingan
        </a>
    </nav>
@endsection

@section('content')
    <h1 class="text-2xl font-bold text-slate-800">
        Laporan Bimbingan
    </h1>

    <p class="text-slate-500 mt-2">
        Lihat rekap aktivitas dan perkembangan mahasiswa bimbingan.
    </p>

    <div class="grid md:grid-cols-3 gap-5 mt-6">

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <p class="text-sm text-slate-500">Total Mahasiswa</p>
            <h2 class="text-3xl font-bold mt-2">3</h2>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <p class="text-sm text-slate-500">Total Pertemuan</p>
            <h2 class="text-3xl font-bold text-blue-600 mt-2">12</h2>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm">
            <p class="text-sm text-slate-500">Skripsi Selesai</p>
            <h2 class="text-3xl font-bold text-green-600 mt-2">1</h2>
        </div>

    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm mt-6">
        <div class="flex flex-col md:flex-row justify-between gap-3 mb-5">
            <h2 class="font-bold text-lg">Rekap Mahasiswa Bimbingan</h2>

            <select class="border rounded-lg px-4 py-2 text-sm">
                <option>Semua Status</option>
                <option>Dalam Bimbingan</option>
                <option>Menunggu Revisi</option>
                <option>Selesai</option>
            </select>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-100 text-slate-600">
                    <tr>
                        <th class="p-3">No.</th>
                        <th class="p-3">Nama Mahasiswa</th>
                        <th class="p-3">NIM</th>
                        <th class="p-3">Jumlah Bimbingan</th>
                        <th class="p-3">Progres</th>
                        <th class="p-3">Status</th>
                    </tr>
                </thead>

                <tbody>
                    <tr class="border-b">
                        <td class="p-3">1</td>
                        <td class="p-3">Contoh Mahasiswa</td>
                        <td class="p-3">2500001</td>
                        <td class="p-3">5 kali</td>
                        <td class="p-3">Proposal</td>
                        <td class="p-3">
                            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs">
                                Dalam Bimbingan
                            </span>
                        </td>
                    </tr>

                    <tr class="border-b">
                        <td class="p-3">2</td>
                        <td class="p-3">Contoh Mahasiswa 2</td>
                        <td class="p-3">2500002</td>
                        <td class="p-3">4 kali</td>
                        <td class="p-3">Pengumpulan Data</td>
                        <td class="p-3">
                            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs">
                                Dalam Proses
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <td class="p-3">3</td>
                        <td class="p-3">Contoh Mahasiswa 3</td>
                        <td class="p-3">2500003</td>
                        <td class="p-3">3 kali</td>
                        <td class="p-3">Sidang Skripsi</td>
                        <td class="p-3">
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs">
                                Selesai
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm mt-6">
        <h2 class="font-bold text-lg mb-3">Keterangan Laporan</h2>

        <p class="text-sm text-slate-600">
            Laporan ini menyajikan ringkasan aktivitas bimbingan,
            jumlah pertemuan, perkembangan skripsi, dan status
            penyelesaian setiap mahasiswa.
        </p>

        <button type="button"
            class="mt-5 bg-emerald-700 hover:bg-emerald-800 text-white px-5 py-3 rounded-lg">
            Cetak Laporan
        </button>
    </div>
@endsection