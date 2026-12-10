
@extends('layouts.app')

@section('title', 'Laporan')
@section('role', 'Halaman Admin Prodi')

@section('sidebar')
    <nav class="space-y-3">
        <a href="/admin/dashboard" class="block hover:bg-slate-700 p-3 rounded-lg">Dashboard</a>
        <a href="/admin/data-mahasiswa" class="block hover:bg-slate-700 p-3 rounded-lg">Data Mahasiswa</a>
        <a href="/admin/data-dosen" class="block hover:bg-slate-700 p-3 rounded-lg">Data Dosen</a>
        <a href="/admin/data-prodi" class="block hover:bg-slate-700 p-3 rounded-lg">Data Program Studi</a>
        <a href="/admin/pengajuan-judul" class="block hover:bg-slate-700 p-3 rounded-lg">Pengajuan Judul</a>
        <a href="/admin/penentuan-pembimbing" class="block hover:bg-slate-700 p-3 rounded-lg">Penentuan Pembimbing</a>
        <a href="/admin/penugasan-validator" class="block hover:bg-slate-700 p-3 rounded-lg">Penugasan Validator</a>
        <a href="/admin/monitoring-bimbingan" class="block hover:bg-slate-700 p-3 rounded-lg">Monitoring Bimbingan</a>
        <a href="/admin/monitoring-validasi" class="block hover:bg-slate-700 p-3 rounded-lg">Monitoring Validasi</a>
        <a href="/admin/laporan" class="block bg-slate-700 p-3 rounded-lg">Laporan</a>
    </nav>
@endsection

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Laporan Sistem</h1>
        <p class="text-slate-500 mt-2">
            Lihat rekapitulasi aktivitas skripsi mahasiswa.
        </p>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
        <h2 class="font-bold text-slate-700 mb-5">Filter Laporan</h2>

        <div class="grid md:grid-cols-3 gap-5">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Jenis Laporan
                </label>
                <select class="w-full border border-slate-300 rounded-lg p-3">
                    <option>Semua Laporan</option>
                    <option>Pengajuan Judul</option>
                    <option>Bimbingan Skripsi</option>
                    <option>Validasi Penelitian</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Tahun Akademik
                </label>
                <select class="w-full border border-slate-300 rounded-lg p-3">
                    <option>2026/2027</option>
                    <option>2025/2026</option>
                    <option>2024/2025</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">
                    Program Studi
                </label>
                <select class="w-full border border-slate-300 rounded-lg p-3">
                    <option>Semua Program Studi</option>
                    <option>Pendidikan Ilmu Komputer</option>
                </select>
            </div>
        </div>

        <button type="button"
            class="mt-5 bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg">
            Tampilkan Laporan
        </button>
    </div>

    <div class="grid md:grid-cols-3 gap-5 mb-6">
        <div class="bg-white p-5 rounded-xl shadow-sm">
            <p class="text-sm text-slate-500">Total Mahasiswa</p>
            <h2 class="text-3xl font-bold text-slate-800 mt-2">45</h2>
        </div>

        <div class="bg-white p-5 rounded-xl shadow-sm">
            <p class="text-sm text-slate-500">Total Bimbingan</p>
            <h2 class="text-3xl font-bold text-blue-600 mt-2">120</h2>
        </div>

        <div class="bg-white p-5 rounded-xl shadow-sm">
            <p class="text-sm text-slate-500">Validasi Selesai</p>
            <h2 class="text-3xl font-bold text-green-600 mt-2">16</h2>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex justify-between items-center mb-5">
            <h2 class="font-bold text-slate-700">
                Rekapitulasi Aktivitas Mahasiswa
            </h2>

            <button type="button"
                class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">
                Unduh Laporan
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-100 text-slate-600">
                    <tr>
                        <th class="p-3">No</th>
                        <th class="p-3">NIM</th>
                        <th class="p-3">Nama Mahasiswa</th>
                        <th class="p-3">Pengajuan Judul</th>
                        <th class="p-3">Jumlah Bimbingan</th>
                        <th class="p-3">Status Validasi</th>
                        <th class="p-3">Status Skripsi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-200">
                    <tr>
                        <td class="p-3">1</td>
                        <td class="p-3">2500001</td>
                        <td class="p-3">Andi Saputra</td>
                        <td class="p-3">Disetujui</td>
                        <td class="p-3">8 kali</td>
                        <td class="p-3">Dalam Proses</td>
                        <td class="p-3">Berjalan</td>
                    </tr>

                    <tr>
                        <td class="p-3">2</td>
                        <td class="p-3">2500002</td>
                        <td class="p-3">Siti Rahmawati</td>
                        <td class="p-3">Disetujui</td>
                        <td class="p-3">12 kali</td>
                        <td class="p-3">Selesai</td>
                        <td class="p-3">Selesai</td>
                    </tr>

                    <tr>
                        <td class="p-3">3</td>
                        <td class="p-3">2500003</td>
                        <td class="p-3">Budi Firmansyah</td>
                        <td class="p-3">Menunggu</td>
                        <td class="p-3">0 kali</td>
                        <td class="p-3">Belum Diajukan</td>
                        <td class="p-3">Belum Mulai</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <p class="text-xs text-slate-400 mt-4">
            * Data dan angka di atas hanya contoh tampilan.
        </p>
    </div>
@endsection
