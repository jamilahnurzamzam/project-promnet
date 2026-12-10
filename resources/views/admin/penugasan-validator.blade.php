
@extends('layouts.app')

@section('title', 'Penugasan Validator')
@section('role', 'Halaman Admin Prodi')

@section('sidebar')
    <nav class="space-y-3">
        <a href="/admin/dashboard" class="block hover:bg-slate-700 p-3 rounded-lg">Dashboard</a>
        <a href="/admin/data-mahasiswa" class="block hover:bg-slate-700 p-3 rounded-lg">Data Mahasiswa</a>
        <a href="/admin/data-dosen" class="block hover:bg-slate-700 p-3 rounded-lg">Data Dosen</a>
        <a href="/admin/data-prodi" class="block hover:bg-slate-700 p-3 rounded-lg">Data Program Studi</a>
        <a href="/admin/pengajuan-judul" class="block hover:bg-slate-700 p-3 rounded-lg">Pengajuan Judul</a>
        <a href="/admin/penentuan-pembimbing" class="block hover:bg-slate-700 p-3 rounded-lg">Penentuan Pembimbing</a>
        <a href="/admin/penugasan-validator" class="block bg-slate-700 p-3 rounded-lg">Penugasan Validator</a>
        <a href="#" class="block hover:bg-slate-700 p-3 rounded-lg">Monitoring Bimbingan</a>
        <a href="#" class="block hover:bg-slate-700 p-3 rounded-lg">Monitoring Validasi</a>
        <a href="#" class="block hover:bg-slate-700 p-3 rounded-lg">Laporan</a>
    </nav>
@endsection

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Penugasan Validator</h1>
        <p class="text-slate-500 mt-2">Atur dosen yang bertugas memvalidasi penelitian mahasiswa.</p>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 mb-6">
        <h2 class="font-bold text-slate-700 mb-5">Form Penugasan Validator</h2>

        <div class="grid md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium mb-2">Mahasiswa</label>
                <select class="w-full border border-slate-300 rounded-lg p-3">
                    <option>Pilih Mahasiswa</option>
                    <option>2500001 - Andi Saputra</option>
                    <option>2500002 - Siti Rahmawati</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Judul Penelitian</label>
                <input type="text" placeholder="Masukkan judul penelitian"
                    class="w-full border border-slate-300 rounded-lg p-3">
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Validator 1</label>
                <select class="w-full border border-slate-300 rounded-lg p-3">
                    <option>Pilih Validator 1</option>
                    <option>Dr. Ahmad</option>
                    <option>Dr. Siti</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Validator 2</label>
                <select class="w-full border border-slate-300 rounded-lg p-3">
                    <option>Pilih Validator 2</option>
                    <option>Dr. Ahmad</option>
                    <option>Dr. Siti</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-2">Tanggal Penugasan</label>
                <input type="date" class="w-full border border-slate-300 rounded-lg p-3">
            </div>
        </div>

        <button type="button"
            class="mt-6 bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-lg">
            Simpan Penugasan
        </button>
    </div>

    <div class="bg-white rounded-xl shadow-sm p-6">
        <h2 class="font-bold text-slate-700 mb-5">Daftar Penugasan Validator</h2>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-100 text-slate-600">
                    <tr>
                        <th class="p-3">No</th>
                        <th class="p-3">NIM</th>
                        <th class="p-3">Mahasiswa</th>
                        <th class="p-3">Validator 1</th>
                        <th class="p-3">Validator 2</th>
                        <th class="p-3">Tanggal</th>
                        <th class="p-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    <tr>
                        <td class="p-3">1</td>
                        <td class="p-3">2500001</td>
                        <td class="p-3">Andi Saputra</td>
                        <td class="p-3">Dr. Ahmad</td>
                        <td class="p-3">Dr. Siti</td>
                        <td class="p-3">05-12-2026</td>
                        <td class="p-3">
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs">Ditugaskan</span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <p class="text-xs text-slate-400 mt-4">* Data di atas hanya contoh tampilan.</p>
    </div>
@endsection
