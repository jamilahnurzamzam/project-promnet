
@extends('layouts.app')

@section('title', 'Monitoring Validasi')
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
        <a href="/admin/monitoring-validasi" class="block bg-slate-700 p-3 rounded-lg">Monitoring Validasi</a>
        <a href="/admin/laporan" class="block hover:bg-slate-700 p-3 rounded-lg">Laporan</a>
    </nav>
@endsection

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Monitoring Validasi</h1>
        <p class="text-slate-500 mt-2">
            Pantau proses dan hasil validasi penelitian mahasiswa.
        </p>
    </div>

    <div class="grid md:grid-cols-3 gap-5 mb-6">
        <div class="bg-white p-5 rounded-xl shadow-sm">
            <p class="text-sm text-slate-500">Total Pengajuan Validasi</p>
            <h2 class="text-3xl font-bold text-slate-800 mt-2">24</h2>
        </div>

        <div class="bg-white p-5 rounded-xl shadow-sm">
            <p class="text-sm text-slate-500">Menunggu Validasi</p>
            <h2 class="text-3xl font-bold text-yellow-600 mt-2">8</h2>
        </div>

        <div class="bg-white p-5 rounded-xl shadow-sm">
            <p class="text-sm text-slate-500">Selesai Divalidasi</p>
            <h2 class="text-3xl font-bold text-green-600 mt-2">16</h2>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6">
        <h2 class="font-bold text-slate-700 mb-5">
            Daftar Status Validasi Penelitian
        </h2>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-100 text-slate-600">
                    <tr>
                        <th class="p-3">No</th>
                        <th class="p-3">NIM</th>
                        <th class="p-3">Nama Mahasiswa</th>
                        <th class="p-3">Validator</th>
                        <th class="p-3">Tanggal Pengajuan</th>
                        <th class="p-3">Hasil Validasi</th>
                        <th class="p-3">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-200">
                    <tr>
                        <td class="p-3">1</td>
                        <td class="p-3">2500001</td>
                        <td class="p-3">Andi Saputra</td>
                        <td class="p-3">Dr. Ahmad</td>
                        <td class="p-3">05-12-2026</td>
                        <td class="p-3">Perlu Revisi</td>
                        <td class="p-3">
                            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs">
                                Dalam Proses
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <td class="p-3">2</td>
                        <td class="p-3">2500002</td>
                        <td class="p-3">Siti Rahmawati</td>
                        <td class="p-3">Dr. Siti</td>
                        <td class="p-3">03-12-2026</td>
                        <td class="p-3">Diterima</td>
                        <td class="p-3">
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs">
                                Selesai
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <td class="p-3">3</td>
                        <td class="p-3">2500003</td>
                        <td class="p-3">Budi Firmansyah</td>
                        <td class="p-3">Dr. Ahmad</td>
                        <td class="p-3">08-12-2026</td>
                        <td class="p-3">Belum dinilai</td>
                        <td class="p-3">
                            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs">
                                Menunggu
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <p class="text-xs text-slate-400 mt-4">
            * Data dan angka di atas hanya contoh tampilan.
        </p>
    </div>
@endsection
