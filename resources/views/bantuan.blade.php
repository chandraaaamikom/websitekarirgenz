@extends('layouts.app')

@section('title', 'Bantuan - CareerHub')

@section('content')

<section class="bg-gradient-to-br from-indigo-50 via-white to-slate-100">
    <div class="max-w-7xl mx-auto px-6 py-16">
        <span class="inline-flex px-4 py-2 rounded-full bg-indigo-100 text-indigo-700 font-black text-sm">
            Help Center
        </span>

        <h1 class="text-5xl font-black text-slate-950 mt-5">
            Bantuan CareerHub
        </h1>

        <p class="text-slate-500 mt-3 max-w-2xl">
            Panduan singkat penggunaan CareerHub untuk guest, applicant, company, dan admin.
        </p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-6 py-14">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-3xl shadow p-8">
            <h2 class="text-2xl font-black text-slate-900">Untuk Guest</h2>
            <p class="text-slate-600 mt-4 leading-relaxed">
                Guest dapat melihat landing page, daftar lowongan, detail lowongan, dan profil perusahaan.
                Untuk melamar atau bookmark lowongan, guest harus login terlebih dahulu sebagai applicant.
            </p>
        </div>

        <div class="bg-white rounded-3xl shadow p-8">
            <h2 class="text-2xl font-black text-slate-900">Untuk Applicant</h2>
            <p class="text-slate-600 mt-4 leading-relaxed">
                Applicant dapat membuat akun, login, melihat lowongan, melamar pekerjaan, menyimpan bookmark,
                dan memantau status lamaran pada dashboard applicant.
            </p>
        </div>

        <div class="bg-white rounded-3xl shadow p-8">
            <h2 class="text-2xl font-black text-slate-900">Untuk Company</h2>
            <p class="text-slate-600 mt-4 leading-relaxed">
                Company dapat membuat akun perusahaan, login, membuat lowongan, mengelola lowongan miliknya,
                melihat pelamar, serta mengubah status lamaran.
            </p>
        </div>

        <div class="bg-white rounded-3xl shadow p-8">
            <h2 class="text-2xl font-black text-slate-900">Untuk Admin</h2>
            <p class="text-slate-600 mt-4 leading-relaxed">
                Admin dapat mengelola kategori, company, applicant, lowongan, serta lamaran.
                Admin juga bertugas memverifikasi company yang mendaftar.
            </p>
        </div>
    </div>

    <div class="bg-indigo-600 rounded-3xl shadow-xl p-8 mt-10 text-white">
        <h2 class="text-3xl font-black">Masih bingung?</h2>
        <p class="text-indigo-100 mt-3">
            Hubungi tim CareerHub melalui halaman contact untuk mendapatkan bantuan lebih lanjut.
        </p>

        <a href="{{ route('contact') }}" class="inline-flex mt-6 px-6 py-3 rounded-2xl bg-white text-indigo-700 font-black">
            Hubungi Kami
        </a>
    </div>
</section>

@endsection