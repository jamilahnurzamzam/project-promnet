@extends('layouts.app')

@section('title', 'Validasi Penelitian')
@section('role', 'Mahasiswa')

@section('sidebar')
    <a href="/mahasiswa/dashboard">Dashboard</a>
    <a href="/mahasiswa/pengajuan-judul">Pengajuan Judul</a>
    <a href="/mahasiswa/progres">Progres Skripsi</a>
    <a href="/mahasiswa/jadwal-bimbingan">Jadwal Bimbingan</a>
    <a href="/mahasiswa/dokumen">Dokumen Skripsi</a>
    <a href="/mahasiswa/validasi">Validasi Penelitian</a>
@endsection

@section('content')
    <h1 class="text-2xl font-bold mb-2">Validasi Penelitian</h1>
    <p class="text-gray-500 mb-6">
        Ajukan validasi penelitian dan pantau hasil pemeriksaannya.
    </p>

    <div class="bg-white p-6 rounded-xl shadow mb-6">
        <h2 class="text-lg font-bold mb-4">Pengajuan Validasi</h2>

        <form>
            <div class="mb-4">
                <label class="block mb-2">Jenis Validasi</label>
                <select class="w-full border rounded-lg p-3">
                    <option>Pilih jenis validasi</option>
                    <option>Validasi Instrumen Penelitian</option>
                    <option>Validasi Materi</option>
                    <option>Validasi Media</option>
                    <option>Validasi Lainnya</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block mb-2">Deskripsi Pengajuan</label>
                <textarea rows="4"
                    class="w-full border rounded-lg p-3"
                    placeholder="Jelaskan validasi yang ingin diajukan..."></textarea>
            </div>

            <button type="button"
                class="bg-blue-600 text-white px-5 py-3 rounded-lg">
                Kirim Pengajuan
            </button>
        </form>
    </div>

    <div class="bg-white p-6 rounded-xl shadow">
        <h2 class="text-lg font-bold mb-4">Status Validasi</h2>

        <p class="text-gray-500">
            Belum ada pengajuan validasi.
        </p>
    </div>
@endsection