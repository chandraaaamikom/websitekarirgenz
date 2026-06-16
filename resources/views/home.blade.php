@extends('layouts.app')

@section('title', 'CareerHub - Website Karir Gen Z')

@section('content')
@php
    $jobs = $jobs ?? collect();
    $categories = $categories ?? collect();
    $companies = $companies ?? collect();

    $totalJobs = $totalJobs ?? 0;
    $totalCompanies = $totalCompanies ?? 0;
    $totalCategories = $totalCategories ?? 0;
@endphp

<div class="min-h-screen">

    <section class="relative overflow-hidden pt-10 pb-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="relative rounded-[2.5rem] bg-white/90 backdrop-blur-xl border border-white/70 shadow-2xl shadow-slate-200/70 overflow-hidden">

                <div class="absolute -top-40 -right-40 w-[520px] h-[520px] bg-indigo-200/50 rounded-full blur-3xl"></div>
                <div class="absolute -bottom-40 -left-40 w-[520px] h-[520px] bg-blue-200/50 rounded-full blur-3xl"></div>

                <div class="relative grid grid-cols-1 lg:grid-cols-12 gap-10 items-center p-8 md:p-12 lg:p-14">

                    <div class="lg:col-span-7">

                        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-indigo-50 border border-indigo-100 text-indigo-700 text-xs font-extrabold uppercase tracking-wide mb-6">
                            <span class="w-2 h-2 rounded-full bg-indigo-600"></span>
                            CareerHub for Gen Z
                        </div>

                        <h1 class="text-4xl md:text-6xl font-extrabold text-slate-950 tracking-tight leading-tight">
                            Cari kerja, magang, dan peluang karier dalam satu platform.
                        </h1>

                        <p class="text-slate-600 mt-6 text-lg md:text-xl leading-relaxed max-w-3xl">
                            CareerHub membantu applicant menemukan lowongan yang cocok, menyimpan pekerjaan favorit, dan memantau proses lamaran secara rapi.
                        </p>

                        <form method="GET"
                              action="{{ route('jobs.index') }}"
                              class="mt-8 bg-white rounded-[1.5rem] border border-slate-200 shadow-xl shadow-slate-200/70 p-3">

                            <div class="grid grid-cols-1 md:grid-cols-12 gap-3">

                                <div class="md:col-span-7 relative">
                                    <input type="text"
                                           name="search"
                                           placeholder="Cari posisi, perusahaan, atau lokasi..."
                                           class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-5 py-4 pl-12 text-sm font-semibold text-slate-700 placeholder:text-slate-400 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">

                                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z">
                                            </path>
                                        </svg>
                                    </div>
                                </div>

                                <div class="md:col-span-3">
                                    <select name="type"
                                            class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-5 py-4 text-sm font-semibold text-slate-700 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                                        <option value="">Semua Tipe</option>
                                        <option value="full-time">Full-time</option>
                                        <option value="part-time">Part-time</option>
                                        <option value="internship">Internship</option>
                                        <option value="contract">Contract</option>
                                        <option value="freelance">Freelance</option>
                                    </select>
                                </div>

                                <div class="md:col-span-2">
                                    <button type="submit"
                                            class="w-full rounded-2xl bg-indigo-600 px-5 py-4 text-sm font-extrabold text-white hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition">
                                        Cari
                                    </button>
                                </div>

                            </div>

                        </form>

                        <div class="mt-8 flex flex-wrap gap-3">

                            <a href="{{ route('jobs.index') }}"
                               class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-indigo-600 text-white text-sm font-extrabold hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition">
                                Jelajahi Lowongan
                            </a>

                            @guest
                                <a href="{{ route('register.applicant') }}"
                                   class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-slate-100 text-slate-700 text-sm font-extrabold hover:bg-slate-200 transition">
                                    Daftar Applicant
                                </a>

                                <a href="{{ route('register.company') }}"
                                   class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-white border border-slate-200 text-slate-700 text-sm font-extrabold hover:bg-slate-50 transition">
                                    Daftar Company
                                </a>
                            @endguest

                        </div>

                    </div>

                    <div class="lg:col-span-5">

                        <div class="relative">

                            <div class="rounded-[2rem] bg-slate-950 text-white p-6 md:p-7 shadow-2xl shadow-slate-300/60">

                                <div class="flex items-center justify-between mb-6">
                                    <div>
                                        <p class="text-xs font-bold text-slate-300 uppercase tracking-wider">
                                            Career Overview
                                        </p>

                                        <h2 class="text-2xl font-extrabold mt-1">
                                            Dashboard Karier
                                        </h2>
                                    </div>

                                    <div class="w-12 h-12 rounded-2xl bg-white/10 flex items-center justify-center">
                                        <svg class="w-6 h-6 text-indigo-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                            </path>
                                        </svg>
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-4">

                                    <div class="rounded-3xl bg-white/10 border border-white/10 p-5">
                                        <p class="text-xs font-bold text-slate-300 uppercase tracking-wider">
                                            Lowongan Aktif
                                        </p>

                                        <p class="text-4xl font-extrabold mt-2">
                                            {{ $totalJobs ?? 0 }}
                                        </p>
                                    </div>

                                    <div class="rounded-3xl bg-indigo-500 p-5">
                                        <p class="text-xs font-bold text-indigo-100 uppercase tracking-wider">
                                            Company
                                        </p>

                                        <p class="text-4xl font-extrabold mt-2">
                                            {{ $totalCompanies ?? 0 }}
                                        </p>
                                    </div>

                                    <div class="col-span-2 rounded-3xl bg-white text-slate-950 p-5">
                                        <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                                            Fitur Utama
                                        </p>

                                        <div class="mt-4 space-y-3 text-sm font-bold text-slate-700">
                                            <div class="flex items-center gap-2">
                                                <span class="text-emerald-500">✓</span>
                                                <span>Bookmark lowongan favorit</span>
                                            </div>

                                            <div class="flex items-center gap-2">
                                                <span class="text-emerald-500">✓</span>
                                                <span>Tracking status lamaran</span>
                                            </div>

                                            <div class="flex items-center gap-2">
                                                <span class="text-emerald-500">✓</span>
                                                <span>Dashboard company & applicant</span>
                                            </div>
                                        </div>
                                    </div>

                                </div>

                            </div>

                            <div class="absolute -bottom-6 -left-6 hidden md:block bg-white rounded-3xl border border-slate-200 shadow-xl p-5 max-w-[220px]">
                                <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                                    Smart Matching
                                </p>

                                <p class="text-sm font-bold text-slate-700 mt-2">
                                    Rekomendasi lowongan berdasarkan skill applicant.
                                </p>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>
    </section>

    <section class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">

                <div class="rounded-3xl bg-white/90 backdrop-blur-xl border border-slate-200 shadow-sm p-6">
                    <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                        Lowongan Aktif
                    </p>

                    <p class="text-4xl font-extrabold text-slate-950 mt-2">
                        {{ $totalJobs ?? 0 }}
                    </p>
                </div>

                <div class="rounded-3xl bg-white/90 backdrop-blur-xl border border-slate-200 shadow-sm p-6">
                    <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                        Company Terdaftar
                    </p>

                    <p class="text-4xl font-extrabold text-slate-950 mt-2">
                        {{ $totalCompanies ?? 0 }}
                    </p>
                </div>

                <div class="rounded-3xl bg-white/90 backdrop-blur-xl border border-slate-200 shadow-sm p-6">
                    <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                        Kategori Karier
                    </p>

                    <p class="text-4xl font-extrabold text-slate-950 mt-2">
                        {{ $totalCategories ?? 0 }}
                    </p>
                </div>

            </div>

        </div>
    </section>

    <section class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-5 mb-8">
                <div>
                    <p class="text-sm font-extrabold text-indigo-600 uppercase tracking-wider">
                        Kategori
                    </p>

                    <h2 class="text-3xl md:text-4xl font-extrabold text-slate-950 mt-2">
                        Cari berdasarkan bidang karier.
                    </h2>

                    <p class="text-slate-500 mt-3 max-w-2xl">
                        Pilih kategori yang sesuai dengan minat, skill, dan rencana kariermu.
                    </p>
                </div>

                <a href="{{ route('jobs.index') }}"
                   class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-slate-100 text-slate-700 text-sm font-extrabold hover:bg-slate-200 transition">
                    Lihat Semua
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

                @forelse($categories as $category)

                    <a href="{{ route('jobs.index', ['category' => $category->slug]) }}"
                       class="group rounded-3xl bg-white/90 backdrop-blur-xl border border-slate-200 shadow-sm hover:shadow-xl hover:shadow-slate-200/70 hover:border-indigo-100 transition p-6">

                        <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-700 flex items-center justify-center font-extrabold mb-5">
                            {{ strtoupper(substr($category->name, 0, 1)) }}
                        </div>

                        <h3 class="text-lg font-extrabold text-slate-950 group-hover:text-indigo-600 transition">
                            {{ $category->name }}
                        </h3>

                        <p class="text-sm text-slate-500 font-semibold mt-2">
                            {{ $category->jobs_count ?? 0 }} lowongan aktif
                        </p>

                    </a>

                @empty

                    <div class="col-span-full rounded-3xl bg-white border-2 border-dashed border-slate-200 p-10 text-center">
                        <p class="text-slate-500 font-semibold">
                            Belum ada kategori.
                        </p>
                    </div>

                @endforelse

            </div>

        </div>
    </section>

    <section class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-5 mb-8">
                <div>
                    <p class="text-sm font-extrabold text-indigo-600 uppercase tracking-wider">
                        Lowongan Terbaru
                    </p>

                    <h2 class="text-3xl md:text-4xl font-extrabold text-slate-950 mt-2">
                        Peluang karier yang sedang dibuka.
                    </h2>

                    <p class="text-slate-500 mt-3 max-w-2xl">
                        Jelajahi lowongan terbaru dari company partner yang tersedia di CareerHub.
                    </p>
                </div>

                <a href="{{ route('jobs.index') }}"
                   class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-indigo-600 text-white text-sm font-extrabold hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition">
                    Semua Lowongan
                </a>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

                @forelse($jobs as $job)

                    @php
                        $salaryText = 'Negotiable';

                        if ($job->salary_min && $job->salary_max) {
                            $salaryText = 'Rp' . number_format($job->salary_min, 0, ',', '.') . ' - Rp' . number_format($job->salary_max, 0, ',', '.');
                        } elseif ($job->salary_min) {
                            $salaryText = 'Mulai Rp' . number_format($job->salary_min, 0, ',', '.');
                        } elseif ($job->salary_max) {
                            $salaryText = 'Sampai Rp' . number_format($job->salary_max, 0, ',', '.');
                        }
                    @endphp

                    <a href="{{ route('jobs.show', $job) }}"
                       class="group rounded-3xl bg-white/90 backdrop-blur-xl border border-slate-200 shadow-sm hover:shadow-xl hover:shadow-slate-200/70 hover:border-indigo-100 transition p-6">

                        <div class="flex gap-4">

                            <div class="w-14 h-14 rounded-2xl bg-indigo-50 border border-indigo-100 flex items-center justify-center shrink-0 overflow-hidden">
                                @if($job->company && $job->company->logo_url)
                                    <img src="{{ asset($job->company->logo_url) }}"
                                         alt="{{ $job->company->name }}"
                                         class="w-full h-full object-cover">
                                @else
                                    <span class="text-lg font-extrabold text-indigo-700">
                                        {{ strtoupper(substr($job->company->name ?? 'C', 0, 1)) }}
                                    </span>
                                @endif
                            </div>

                            <div class="flex-1">

                                <div class="flex flex-wrap gap-2 mb-3">
                                    <span class="inline-flex px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-100 text-xs font-extrabold">
                                        Active
                                    </span>

                                    <span class="inline-flex px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 border border-indigo-100 text-xs font-extrabold">
                                        {{ $job->category->name ?? 'Umum' }}
                                    </span>
                                </div>

                                <h3 class="text-xl font-extrabold text-slate-950 group-hover:text-indigo-600 transition leading-snug">
                                    {{ $job->title }}
                                </h3>

                                <p class="text-sm text-slate-500 font-semibold mt-2">
                                    {{ $job->company->name ?? '-' }}
                                </p>

                                <div class="mt-4 flex flex-wrap gap-2">

                                    <span class="inline-flex px-3 py-1.5 rounded-xl bg-slate-50 border border-slate-100 text-xs font-bold text-slate-600">
                                        📍 {{ $job->location ?? '-' }}
                                    </span>

                                    <span class="inline-flex px-3 py-1.5 rounded-xl bg-slate-50 border border-slate-100 text-xs font-bold text-slate-600">
                                        💼 {{ ucfirst($job->employment_type ?? 'Full-time') }}
                                    </span>

                                    <span class="inline-flex px-3 py-1.5 rounded-xl bg-slate-50 border border-slate-100 text-xs font-bold text-slate-600">
                                        💰 {{ $salaryText }}
                                    </span>

                                </div>

                            </div>

                        </div>

                    </a>

                @empty

                    <div class="lg:col-span-2 rounded-3xl bg-white border-2 border-dashed border-slate-200 p-12 text-center">
                        <h3 class="text-xl font-extrabold text-slate-900">
                            Belum ada lowongan aktif
                        </h3>

                        <p class="text-slate-500 mt-2">
                            Lowongan yang aktif akan tampil di bagian ini.
                        </p>
                    </div>

                @endforelse

            </div>

        </div>
    </section>

    <section class="py-10 pb-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-5 mb-8">
                <div>
                    <p class="text-sm font-extrabold text-indigo-600 uppercase tracking-wider">
                        Company Partner
                    </p>

                    <h2 class="text-3xl md:text-4xl font-extrabold text-slate-950 mt-2">
                        Perusahaan yang membuka peluang.
                    </h2>

                    <p class="text-slate-500 mt-3 max-w-2xl">
                        Lihat company yang sudah bergabung dan menyediakan lowongan di CareerHub.
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

                @forelse($companies as $company)

                    <a href="{{ route('companies.show', $company) }}"
                       class="group rounded-3xl bg-white/90 backdrop-blur-xl border border-slate-200 shadow-sm hover:shadow-xl hover:shadow-slate-200/70 hover:border-indigo-100 transition p-6">

                        <div class="flex items-center gap-4">

                            <div class="w-16 h-16 rounded-2xl bg-indigo-50 border border-indigo-100 flex items-center justify-center overflow-hidden shrink-0">
                                @if($company->logo_url)
                                    <img src="{{ asset($company->logo_url) }}"
                                         alt="{{ $company->name }}"
                                         class="w-full h-full object-cover">
                                @else
                                    <span class="text-2xl font-extrabold text-indigo-700">
                                        {{ strtoupper(substr($company->name, 0, 1)) }}
                                    </span>
                                @endif
                            </div>

                            <div>
                                <h3 class="font-extrabold text-slate-950 group-hover:text-indigo-600 transition leading-snug">
                                    {{ $company->name }}
                                </h3>

                                <p class="text-sm text-slate-500 font-semibold mt-1">
                                    {{ $company->jobs_count ?? 0 }} lowongan aktif
                                </p>
                            </div>

                        </div>

                        <p class="text-sm text-slate-500 leading-relaxed mt-5">
                            {{ $company->description ? \Illuminate\Support\Str::limit($company->description, 120) : 'Profil company belum memiliki deskripsi.' }}
                        </p>

                    </a>

                @empty

                    <div class="lg:col-span-3 rounded-3xl bg-white border-2 border-dashed border-slate-200 p-12 text-center">
                        <h3 class="text-xl font-extrabold text-slate-900">
                            Belum ada company approved
                        </h3>

                        <p class="text-slate-500 mt-2">
                            Company yang sudah diverifikasi admin akan tampil di bagian ini.
                        </p>
                    </div>

                @endforelse

            </div>

        </div>
    </section>

    <section class="pb-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="rounded-[2.5rem] bg-slate-950 text-white overflow-hidden relative shadow-2xl shadow-slate-300/60">

                <div class="absolute -top-40 -right-40 w-[520px] h-[520px] bg-indigo-500/20 rounded-full blur-3xl"></div>
                <div class="absolute -bottom-40 -left-40 w-[520px] h-[520px] bg-blue-500/20 rounded-full blur-3xl"></div>

                <div class="relative p-8 md:p-12 lg:p-14 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">

                    <div class="lg:col-span-8">
                        <p class="text-sm font-extrabold text-indigo-300 uppercase tracking-wider">
                            Mulai Sekarang
                        </p>

                        <h2 class="text-3xl md:text-5xl font-extrabold mt-3 leading-tight">
                            Siap membangun karier atau mencari kandidat terbaik?
                        </h2>

                        <p class="text-slate-300 text-lg leading-relaxed mt-5 max-w-3xl">
                            Applicant bisa mencari dan melamar lowongan, sedangkan company bisa memposting pekerjaan dan mengelola kandidat.
                        </p>
                    </div>

                    <div class="lg:col-span-4 flex flex-col gap-3">
                        @guest
                            <a href="{{ route('register.applicant') }}"
                               class="w-full inline-flex items-center justify-center px-5 py-4 rounded-2xl bg-white text-slate-950 text-sm font-extrabold hover:bg-indigo-50 transition">
                                Daftar sebagai Applicant
                            </a>

                            <a href="{{ route('register.company') }}"
                               class="w-full inline-flex items-center justify-center px-5 py-4 rounded-2xl bg-indigo-600 text-white text-sm font-extrabold hover:bg-indigo-700 transition">
                                Daftar sebagai Company
                            </a>
                        @else
                            @if(auth()->user()->role === 'applicant')
                                <a href="{{ route('applicant.dashboard') }}"
                                   class="w-full inline-flex items-center justify-center px-5 py-4 rounded-2xl bg-white text-slate-950 text-sm font-extrabold hover:bg-indigo-50 transition">
                                    Buka Dashboard Applicant
                                </a>
                            @elseif(auth()->user()->role === 'company')
                                <a href="{{ route('company.dashboard') }}"
                                   class="w-full inline-flex items-center justify-center px-5 py-4 rounded-2xl bg-white text-slate-950 text-sm font-extrabold hover:bg-indigo-50 transition">
                                    Buka Dashboard Company
                                </a>
                            @elseif(auth()->user()->role === 'admin')
                                <a href="{{ route('admin.dashboard') }}"
                                   class="w-full inline-flex items-center justify-center px-5 py-4 rounded-2xl bg-white text-slate-950 text-sm font-extrabold hover:bg-indigo-50 transition">
                                    Buka Admin Panel
                                </a>
                            @endif
                        @endguest
                    </div>

                </div>

            </div>

        </div>
    </section>

</div>

@endsection