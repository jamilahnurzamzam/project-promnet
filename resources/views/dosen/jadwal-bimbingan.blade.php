@extends('layouts.app')

@section('title', 'Jadwal Bimbingan')
@section('role', 'Halaman Dosen')

@section('sidebar')
    <nav class="space-y-3">
        <a href="/dosen/dashboard" class="block hover:bg-slate-700 p-3 rounded-lg">
            Dashboard
        </a>

        <a href="/dosen/mahasiswa-bimbingan" class="block hover:bg-slate-700 p-3 rounded-lg">
            Mahasiswa Bimbingan
        </a>

        <a href="/dosen/jadwal-bimbingan" class="block bg-emerald-700 p-3 rounded-lg">
            Jadwal Bimbingan
        </a>

        <a href="#" class="block hover:bg-slate-700 p-3 rounded-lg">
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
        Jadwal Bimbingan
    </h1>

    <p class="text-slate-500 mt-2">
        Kelola permintaan dan jadwal pertemuan bimbingan mahasiswa.
    </p>

    <div class="grid md:grid-cols-3 gap-5 mt-6">
        <div class="bg-white p-5 rounded-xl shadow-sm">
            <p class="text-sm text-slate-500">Total Pengajuan</p>
            <h2 class="text-3xl font-bold mt-2">3</h2>
        </div>

        <div class="bg-white p-5 rounded-xl shadow-sm">
            <p class="text-sm text-slate-500">Menunggu Konfirmasi</p>
            <h2 class="text-3xl font-bold text-yellow-600 mt-2">2</h2>
        </div>

        <div class="bg-white p-5 rounded-xl shadow-sm">
            <p class="text-sm text-slate-500">Dikonfirmasi</p>
            <h2 class="text-3xl font-bold text-green-600 mt-2">1</h2>
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm mt-6">
        <h2 class="font-bold text-lg mb-5">Daftar Pengajuan Jadwal</h2>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-100 text-slate-600">
                    <tr>
                        <th class="p-3">No.</th>
                        <th class="p-3">Mahasiswa</th>
                        <th class="p-3">Tanggal</th>
                        <th class="p-3">Waktu</th>
                        <th class="p-3">Topik Bimbingan</th>
                        <th class="p-3">Status</th>
                    </tr>
                </thead>

                <tbody>
                    <tr class="border-b">
                        <td class="p-3">1</td>
                        <td class="p-3">Contoh Mahasiswa</td>
                        <td class="p-3">15 Desember 2026</td>
                        <td class="p-3">10.00</td>
                        <td class="p-3">Konsultasi Bab I</td>
                        <td class="p-3">
                            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs">
                                Menunggu
                            </span>
                        </td>
                    </tr>

                    <tr class="border-b">
                        <td class="p-3">2</td>
                        <td class="p-3">Contoh Mahasiswa 2</td>
                        <td class="p-3">16 Desember 2026</td>
                        <td class="p-3">13.00</td>
                        <td class="p-3">Pembahasan Proposal</td>
                        <td class="p-3">
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs">
                                Dikonfirmasi
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <td class="p-3">3</td>
                        <td class="p-3">Contoh Mahasiswa 3</td>
                        <td class="p-3">17 Desember 2026</td>
                        <td class="p-3">09.00</td>
                        <td class="p-3">Konsultasi Hasil Penelitian</td>
                        <td class="p-3">
                            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs">
                                Menunggu
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection