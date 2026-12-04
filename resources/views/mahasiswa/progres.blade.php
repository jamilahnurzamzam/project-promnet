@extends('layouts.app')

@section('title', 'Progres Skripsi')
@section('role', 'Mahasiswa')

@section('sidebar')
    <a href="/mahasiswa/dashboard">Dashboard</a>
    <a href="/mahasiswa/pengajuan-judul">Pengajuan Judul</a>
    <a href="/mahasiswa/progres">Progres Skripsi</a>
@endsection

@section('content')
    <h1 class="text-2xl font-bold mb-2">Progres Skripsi</h1>
    <p class="text-gray-500 mb-6">
        Catat dan pantau perkembangan pengerjaan skripsi kamu.
    </p>

    <div class="bg-white p-6 rounded-xl shadow mb-6">
        <h2 class="text-lg font-bold mb-4">Tambah Progres Terbaru</h2>

        <form>
            <div class="mb-4">
                <label class="block mb-2">Tahapan Pengerjaan</label>
                <select class="w-full border rounded-lg p-3">
                    <option>Pilih tahapan</option>
                    <option>Penyusunan Proposal</option>
                    <option>Seminar Proposal</option>
                    <option>Pengumpulan Data</option>
                    <option>Analisis Data</option>
                    <option>Penyusunan Laporan</option>
                    <option>Sidang Skripsi</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block mb-2">Deskripsi Progres</label>
                <textarea rows="4"
                    class="w-full border rounded-lg p-3"
                    placeholder="Ceritakan perkembangan skripsi kamu..."></textarea>
            </div>

            <button type="button"
                class="bg-blue-600 text-white px-5 py-3 rounded-lg">
                Simpan Progres
            </button>
        </form>
    </div>

    <div class="bg-white p-6 rounded-xl shadow">
        <h2 class="text-lg font-bold mb-4">Riwayat Progres</h2>

        <p class="text-gray-500">
            Belum ada progres yang dicatat.
        </p>
    </div>
@endsection