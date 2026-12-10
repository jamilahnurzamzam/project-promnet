@extends('layouts.app')

@section('title', 'Data Mahasiswa')
@section('role', 'Halaman Admin Prodi')

@section('sidebar')
    <nav class="space-y-3">
        <a href="/admin/dashboard"
            class="block hover:bg-slate-700 p-3 rounded-lg">
            Dashboard
        </a>

        <a href="/admin/data-mahasiswa"
            class="block bg-slate-700 p-3 rounded-lg">
            Data Mahasiswa
        </a>

        <a href="#" class="block hover:bg-slate-700 p-3 rounded-lg">
            Data Dosen
        </a>

        <a href="#" class="block hover:bg-slate-700 p-3 rounded-lg">
            Data Program Studi
        </a>

        <a href="#" class="block hover:bg-slate-700 p-3 rounded-lg">
            Pengajuan Judul
        </a>

        <a href="#" class="block hover:bg-slate-700 p-3 rounded-lg">
            Penentuan Pembimbing
        </a>

        <a href="#" class="block hover:bg-slate-700 p-3 rounded-lg">
            Penugasan Validator
        </a>

        <a href="#" class="block hover:bg-slate-700 p-3 rounded-lg">
            Monitoring Bimbingan
        </a>

        <a href="#" class="block hover:bg-slate-700 p-3 rounded-lg">
            Monitoring Validasi
        </a>

        <a href="#" class="block hover:bg-slate-700 p-3 rounded-lg">
            Laporan
        </a>
    </nav>
@endsection

@section('content')
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                Data Mahasiswa
            </h1>
            <p class="text-slate-500 mt-2">
                Kelola data mahasiswa program studi.
            </p>
        </div>

        <button type="button"
            class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg">
            + Tambah Mahasiswa
        </button>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6">

        <div class="flex justify-between items-center mb-5">
            <h2 class="font-bold text-slate-700">
                Daftar Mahasiswa
            </h2>

            <input
                type="text"
                placeholder="Cari mahasiswa..."
                class="border border-slate-300 rounded-lg px-4 py-2 text-sm"
            >
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-100 text-slate-600">
                    <tr>
                        <th class="p-3">No</th>
                        <th class="p-3">NIM</th>
                        <th class="p-3">Nama Mahasiswa</th>
                        <th class="p-3">Program Studi</th>
                        <th class="p-3">Angkatan</th>
                        <th class="p-3">Status Skripsi</th>
                        <th class="p-3 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-200">
                    <tr>
                        <td class="p-3">1</td>
                        <td class="p-3">2500001</td>
                        <td class="p-3">Andi Saputra</td>
                        <td class="p-3">Pendidikan Ilmu Komputer</td>
                        <td class="p-3">2025</td>
                        <td class="p-3">
                            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs">
                                Proses Bimbingan
                            </span>
                        </td>
                        <td class="p-3">
                            <div class="flex justify-center gap-2">
                                <button type="button"
                                    class="bg-amber-500 text-white px-3 py-1 rounded">
                                    Edit
                                </button>
                                <button type="button"
                                    class="bg-red-600 text-white px-3 py-1 rounded">
                                    Hapus
                                </button>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td class="p-3">2</td>
                        <td class="p-3">2500002</td>
                        <td class="p-3">Siti Rahmawati</td>
                        <td class="p-3">Pendidikan Ilmu Komputer</td>
                        <td class="p-3">2025</td>
                        <td class="p-3">
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs">
                                Selesai
                            </span>
                        </td>
                        <td class="p-3">
                            <div class="flex justify-center gap-2">
                                <button type="button"
                                    class="bg-amber-500 text-white px-3 py-1 rounded">
                                    Edit
                                </button>
                                <button type="button"
                                    class="bg-red-600 text-white px-3 py-1 rounded">
                                    Hapus
                                </button>
                            </div>
                        </td>
                    </tr>

                    <tr>
                        <td class="p-3">3</td>
                        <td class="p-3">2500003</td>
                        <td class="p-3">Budi Firmansyah</td>
                        <td class="p-3">Pendidikan Ilmu Komputer</td>
                        <td class="p-3">2025</td>
                        <td class="p-3">
                            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs">
                                Belum Mulai
                            </span>
                        </td>
                        <td class="p-3">
                            <div class="flex justify-center gap-2">
                                <button type="button"
                                    class="bg-amber-500 text-white px-3 py-1 rounded">
                                    Edit
                                </button>
                                <button type="button"
                                    class="bg-red-600 text-white px-3 py-1 rounded">
                                    Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <p class="text-xs text-slate-400 mt-4">
            * Data di atas hanya contoh tampilan.
        </p>

    </div>
@endsection
