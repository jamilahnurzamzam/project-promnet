@extends('layouts.app')

@section('title', 'Validasi Penelitian')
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

        <a href="/dosen/validasi-penelitian" class="block bg-emerald-700 p-3 rounded-lg">
            Validasi Penelitian
        </a>

        <a href="#" class="block hover:bg-slate-700 p-3 rounded-lg">
            Laporan Bimbingan
        </a>
    </nav>
@endsection

@section('content')
    <h1 class="text-2xl font-bold text-slate-800">
        Validasi Penelitian
    </h1>

    <p class="text-slate-500 mt-2">
        Kelola pengajuan dan hasil pemeriksaan validasi penelitian mahasiswa.
    </p>

    <div class="grid md:grid-cols-3 gap-5 mt-6">
        <div class="bg-white p-5 rounded-xl shadow-sm">
            <p class="text-sm text-slate-500">Total Pengajuan</p>
            <h2 class="text-3xl font-bold mt-2">5</h2>
        </div>

        <div class="bg-white p-5 rounded-xl shadow-sm">
            <p class="text-sm text-slate-500">Menunggu Validasi</p>
            <h2 class="text-3xl font-bold text-yellow-600 mt-2">2</h2>
        </div>

        <div class="bg-white p-5 rounded-xl shadow-sm">
            <p class="text-sm text-slate-500">Selesai</p>
            <h2 class="text-3xl font-bold text-green-600 mt-2">3</h2>
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm mt-6">
        <h2 class="font-bold text-lg mb-5">Daftar Pengajuan Validasi</h2>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-100 text-slate-600">
                    <tr>
                        <th class="p-3">No.</th>
                        <th class="p-3">Nama Mahasiswa</th>
                        <th class="p-3">Jenis Validasi</th>
                        <th class="p-3">Tanggal Pengajuan</th>
                        <th class="p-3">Status</th>
                        <th class="p-3">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <tr class="border-b">
                        <td class="p-3">1</td>
                        <td class="p-3">Contoh Mahasiswa</td>
                        <td class="p-3">Validasi Instrumen</td>
                        <td class="p-3">10 Desember 2026</td>
                        <td class="p-3">
                            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs">
                                Menunggu
                            </span>
                        </td>
                        <td class="p-3">
                            <button type="button"
                                class="bg-blue-600 text-white px-3 py-2 rounded-lg">
                                Periksa
                            </button>
                        </td>
                    </tr>

                    <tr class="border-b">
                        <td class="p-3">2</td>
                        <td class="p-3">Contoh Mahasiswa 2</td>
                        <td class="p-3">Validasi Media</td>
                        <td class="p-3">11 Desember 2026</td>
                        <td class="p-3">
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs">
                                Selesai
                            </span>
                        </td>
                        <td class="p-3">
                            <button type="button"
                                class="bg-blue-600 text-white px-3 py-2 rounded-lg">
                                Lihat Hasil
                            </button>
                        </td>
                    </tr>

                    <tr>
                        <td class="p-3">3</td>
                        <td class="p-3">Contoh Mahasiswa 3</td>
                        <td class="p-3">Validasi Materi</td>
                        <td class="p-3">12 Desember 2026</td>
                        <td class="p-3">
                            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-xs">
                                Menunggu
                            </span>
                        </td>
                        <td class="p-3">
                            <button type="button"
                                class="bg-blue-600 text-white px-3 py-2 rounded-lg">
                                Periksa
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm mt-6">
        <h2 class="font-bold text-lg mb-4">Form Hasil Validasi</h2>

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
                    Hasil Validasi
                </label>

                <select class="w-full border rounded-lg p-3">
                    <option>Pilih hasil</option>
                    <option>Layak Digunakan</option>
                    <option>Layak dengan Revisi</option>
                    <option>Tidak Layak</option>
                </select>
            </div>

            <div class="mb-5">
                <label class="block text-sm font-medium mb-2">
                    Catatan Validator
                </label>

                <textarea rows="4"
                    class="w-full border rounded-lg p-3"
                    placeholder="Tuliskan hasil penilaian dan saran perbaikan..."></textarea>
            </div>

            <button type="button"
                class="bg-emerald-700 hover:bg-emerald-800 text-white px-5 py-3 rounded-lg">
                Simpan Hasil Validasi
            </button>
        </form>
    </div>
@endsection