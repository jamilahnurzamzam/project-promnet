@extends('layouts.app')

@section('title', 'Mahasiswa Bimbingan')
@section('role', 'Halaman Dosen')

@section('sidebar')
    <nav class="space-y-3">
        <a href="/dosen/dashboard"
            class="block hover:bg-slate-700 p-3 rounded-lg">
            Dashboard
        </a>

        <a href="/dosen/mahasiswa-bimbingan"
            class="block bg-emerald-700 p-3 rounded-lg">
            Mahasiswa Bimbingan
        </a>

        <a href="#" class="block hover:bg-slate-700 p-3 rounded-lg">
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
        Mahasiswa Bimbingan
    </h1>

    <p class="text-slate-500 mt-2">
        Daftar mahasiswa yang menjadi tanggung jawab bimbinganmu.
    </p>

    <div class="bg-white rounded-xl shadow-sm p-6 mt-6">
        <div class="flex flex-col md:flex-row justify-between gap-3 mb-5">
            <h2 class="font-bold text-lg">Daftar Mahasiswa</h2>

            <input
                type="text"
                placeholder="Cari nama atau NIM..."
                class="border rounded-lg px-4 py-2 text-sm"
            >
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-100 text-slate-600">
                    <tr>
                        <th class="p-3">No.</th>
                        <th class="p-3">Nama Mahasiswa</th>
                        <th class="p-3">NIM</th>
                        <th class="p-3">Judul Skripsi</th>
                        <th class="p-3">Status</th>
                    </tr>
                </thead>

                <tbody>
                    <tr class="border-b">
                        <td class="p-3">1</td>
                        <td class="p-3 font-medium">Contoh Mahasiswa</td>
                        <td class="p-3">2500001</td>
                        <td class="p-3">
                            Sistem Informasi Monitoring Akademik
                        </td>
                        <td class="p-3">
                            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs">
                                Dalam Bimbingan
                            </span>
                        </td>
                    </tr>

                    <tr class="border-b">
                        <td class="p-3">2</td>
                        <td class="p-3 font-medium">Contoh Mahasiswa 2</td>
                        <td class="p-3">2500002</td>
                        <td class="p-3">
                            Pengembangan Media Pembelajaran Digital
                        </td>
                        <td class="p-3">
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs">
                                Proposal Selesai
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <td class="p-3">3</td>
                        <td class="p-3 font-medium">Contoh Mahasiswa 3</td>
                        <td class="p-3">2500003</td>
                        <td class="p-3">
                            Analisis Penggunaan Teknologi Pendidikan
                        </td>
                        <td class="p-3">
                            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs">
                                Pengumpulan Data
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection