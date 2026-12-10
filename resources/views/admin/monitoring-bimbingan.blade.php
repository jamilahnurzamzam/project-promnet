
@extends('layouts.app')

@section('title', 'Monitoring Bimbingan')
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
        <a href="/admin/monitoring-bimbingan" class="block bg-slate-700 p-3 rounded-lg">Monitoring Bimbingan</a>
        <a href="#" class="block hover:bg-slate-700 p-3 rounded-lg">Monitoring Validasi</a>
        <a href="#" class="block hover:bg-slate-700 p-3 rounded-lg">Laporan</a>
    </nav>
@endsection

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Monitoring Bimbingan</h1>
        <p class="text-slate-500 mt-2">Pantau perkembangan proses bimbingan skripsi mahasiswa.</p>
    </div>

    <div class="grid md:grid-cols-3 gap-5 mb-6">
        <div class="bg-white p-5 rounded-xl shadow-sm">
            <p class="text-sm text-slate-500">Total Mahasiswa</p>
            <h2 class="text-3xl font-bold text-slate-800 mt-2">45</h2>
        </div>

        <div class="bg-white p-5 rounded-xl shadow-sm">
            <p class="text-sm text-slate-500">Sedang Bimbingan</p>
            <h2 class="text-3xl font-bold text-blue-600 mt-2">30</h2>
        </div>

        <div class="bg-white p-5 rounded-xl shadow-sm">
            <p class="text-sm text-slate-500">Belum Memulai</p>
            <h2 class="text-3xl font-bold text-yellow-600 mt-2">15</h2>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="flex justify-between items-center mb-5">
            <h2 class="font-bold text-slate-700">Perkembangan Bimbingan Mahasiswa</h2>

            <input type="text" placeholder="Cari mahasiswa..."
                class="border border-slate-300 rounded-lg px-4 py-2 text-sm">
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-100 text-slate-600">
                    <tr>
                        <th class="p-3">No</th>
                        <th class="p-3">NIM</th>
                        <th class="p-3">Nama Mahasiswa</th>
                        <th class="p-3">Dosen Pembimbing</th>
                        <th class="p-3">Jumlah Bimbingan</th>
                        <th class="p-3">Progres</th>
                        <th class="p-3">Status</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-200">
                    <tr>
                        <td class="p-3">1</td>
                        <td class="p-3">2500001</td>
                        <td class="p-3">Andi Saputra</td>
                        <td class="p-3">Dr. Ahmad</td>
                        <td class="p-3">8 kali</td>
                        <td class="p-3">
                            <div class="w-full bg-slate-200 rounded-full h-2">
                                <div class="bg-blue-600 h-2 rounded-full" style="width: 70%"></div>
                            </div>
                            <span class="text-xs text-slate-500">70%</span>
                        </td>
                        <td class="p-3">
                            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs">Berjalan</span>
                        </td>
                    </tr>

                    <tr>
                        <td class="p-3">2</td>
                        <td class="p-3">2500002</td>
                        <td class="p-3">Siti Rahmawati</td>
                        <td class="p-3">Dr. Siti</td>
                        <td class="p-3">12 kali</td>
                        <td class="p-3">
                            <div class="w-full bg-slate-200 rounded-full h-2">
                                <div class="bg-green-600 h-2 rounded-full" style="width: 100%"></div>
                            </div>
                            <span class="text-xs text-slate-500">100%</span>
                        </td>
                        <td class="p-3">
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs">Selesai</span>
                        </td>
                    </tr>

                    <tr>
                        <td class="p-3">3</td>
                        <td class="p-3">2500003</td>
                        <td class="p-3">Budi Firmansyah</td>
                        <td class="p-3">Belum ditentukan</td>
                        <td class="p-3">0 kali</td>
                        <td class="p-3">
                            <div class="w-full bg-slate-200 rounded-full h-2">
                                <div class="bg-yellow-500 h-2 rounded-full" style="width: 0%"></div>
                            </div>
                            <span class="text-xs text-slate-500">0%</span>
                        </td>
                        <td class="p-3">
                            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs">Belum mulai</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <p class="text-xs text-slate-400 mt-4">* Data dan angka di atas hanya contoh tampilan.</p>
    </div>
@endsection
