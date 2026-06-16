@extends('layouts.app')

@section('title', $company->name ?? 'Profil Perusahaan')

@section('content')

@php
    $status = $company->verification_status ?? 'pending';

    $statusClass = match ($status) {
        'approved' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
        'pending' => 'bg-amber-50 text-amber-700 border-amber-100',
        'rejected' => 'bg-rose-50 text-rose-700 border-rose-100',
        default => 'bg-slate-100 text-slate-700 border-slate-200',
    };

    $jobs = $company->jobs ?? collect();

    $activeJobs = $jobs->where('status', 'active');
    $totalJobs = $jobs->count();
    $totalActiveJobs = $activeJobs->count();

    $websiteUrl = $company->website;

    if ($websiteUrl && !str_starts_with($websiteUrl, 'http')) {
        $websiteUrl = 'https://' . $websiteUrl;
    }
@endphp

<div class="min-h-screen py-10">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="mb-6">
            <a href="{{ route('jobs.index') }}"
               class="inline-flex items-center gap-2 text-sm font-bold text-slate-500 hover:text-indigo-600 transition">
                <span>←</span>
                Kembali ke daftar lowongan
            </a>
        </div>

        <section class="relative overflow-hidden rounded-[2rem] bg-white/90 backdrop-blur-xl border border-white/70 shadow-xl shadow-slate-200/60 mb-8">

            <div class="absolute -top-28 -right-28 w-96 h-96 rounded-full bg-indigo-200/40 blur-3xl"></div>
            <div class="absolute -bottom-28 -left-28 w-96 h-96 rounded-full bg-blue-200/40 blur-3xl"></div>

            <div class="relative p-7 md:p-10">

                <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-8">

                    <div class="flex flex-col md:flex-row md:items-center gap-6">

                        <div class="w-24 h-24 md:w-28 md:h-28 rounded-[2rem] bg-white border border-slate-100 shadow-sm flex items-center justify-center overflow-hidden shrink-0">
                            @if($company->logo_url)
                                <img src="{{ asset($company->logo_url) }}"
                                     alt="{{ $company->name }}"
                                     class="w-full h-full object-cover">
                            @else
                                <span class="text-4xl font-extrabold text-indigo-600">
                                    {{ strtoupper(substr($company->name ?? 'C', 0, 1)) }}
                                </span>
                            @endif
                        </div>

                        <div>
                            <div class="flex flex-wrap gap-2 mb-4">
                                <span class="inline-flex items-center px-3 py-1 rounded-full border text-xs font-extrabold {{ $statusClass }}">
                                    {{ ucfirst($status) }}
                                </span>

                                <span class="inline-flex items-center px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 border border-indigo-100 text-xs font-extrabold">
                                    Company Partner
                                </span>
                            </div>

                            <h1 class="text-4xl md:text-5xl font-extrabold text-slate-950 tracking-tight leading-tight">
                                {{ $company->name ?? 'Nama Perusahaan' }}
                            </h1>

                            <p class="text-slate-600 mt-4 max-w-2xl leading-relaxed">
                                {{ $company->description ?: 'Perusahaan ini belum menambahkan deskripsi profil. Informasi detail akan tampil setelah company melengkapi profil.' }}
                            </p>
                        </div>

                    </div>

                    <div class="grid grid-cols-2 gap-4 lg:min-w-[300px]">

                        <div class="rounded-3xl bg-slate-950 text-white p-5">
                            <p class="text-xs font-bold text-slate-300 uppercase tracking-wider">
                                Total Lowongan
                            </p>

                            <p class="text-3xl font-extrabold mt-2">
                                {{ $totalJobs }}
                            </p>
                        </div>

                        <div class="rounded-3xl bg-indigo-600 text-white p-5">
                            <p class="text-xs font-bold text-indigo-100 uppercase tracking-wider">
                                Lowongan Aktif
                            </p>

                            <p class="text-3xl font-extrabold mt-2">
                                {{ $totalActiveJobs }}
                            </p>
                        </div>

                    </div>

                </div>

            </div>

        </section>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

            <main class="lg:col-span-8 space-y-6">

                <section class="bg-white/90 backdrop-blur-xl rounded-[2rem] border border-slate-200 shadow-sm p-7 md:p-8">

                    <div class="flex items-center gap-3 mb-5">
                        <div class="w-11 h-11 rounded-2xl bg-indigo-50 text-indigo-700 flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1">
                                </path>
                            </svg>
                        </div>

                        <div>
                            <h2 class="text-xl md:text-2xl font-extrabold text-slate-950">
                                Tentang Perusahaan
                            </h2>

                            <p class="text-sm text-slate-500 font-medium">
                                Informasi profil company penyedia lowongan.
                            </p>
                        </div>
                    </div>

                    <div class="text-slate-600 leading-relaxed whitespace-pre-line">
                        {{ $company->description ?: 'Belum ada deskripsi perusahaan.' }}
                    </div>

                </section>

                <section class="bg-white/90 backdrop-blur-xl rounded-[2rem] border border-slate-200 shadow-sm p-7 md:p-8">

                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                        <div>
                            <h2 class="text-xl md:text-2xl font-extrabold text-slate-950">
                                Lowongan dari {{ $company->name }}
                            </h2>

                            <p class="text-sm text-slate-500 font-medium mt-1">
                                Daftar posisi yang sedang dibuka oleh perusahaan ini.
                            </p>
                        </div>

                        <a href="{{ route('jobs.index') }}"
                           class="inline-flex items-center justify-center px-4 py-2.5 rounded-2xl bg-slate-100 text-slate-700 text-sm font-extrabold hover:bg-slate-200 transition">
                            Semua Lowongan
                        </a>
                    </div>

                    <div class="space-y-4">

                        @forelse($activeJobs as $job)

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

                            <div class="group rounded-3xl border border-slate-200 bg-white hover:border-indigo-100 hover:shadow-xl hover:shadow-slate-200/60 transition-all overflow-hidden">
                                <div class="p-6">

                                    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-5">

                                        <div>
                                            <div class="flex flex-wrap gap-2 mb-3">
                                                <span class="inline-flex items-center px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-100 text-xs font-extrabold">
                                                    Active
                                                </span>

                                                <span class="inline-flex items-center px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 border border-indigo-100 text-xs font-extrabold">
                                                    {{ $job->category->name ?? 'Umum' }}
                                                </span>

                                                <span class="inline-flex items-center px-3 py-1 rounded-full bg-slate-50 text-slate-700 border border-slate-100 text-xs font-extrabold">
                                                    {{ ucfirst($job->employment_type ?? 'Full-time') }}
                                                </span>
                                            </div>

                                            <a href="{{ route('jobs.show', $job) }}">
                                                <h3 class="text-xl md:text-2xl font-extrabold text-slate-950 group-hover:text-indigo-600 transition leading-snug">
                                                    {{ $job->title }}
                                                </h3>
                                            </a>

                                            <div class="mt-3 flex flex-wrap gap-x-4 gap-y-2 text-sm text-slate-500 font-semibold">
                                                <span>📍 {{ $job->location ?? '-' }}</span>
                                                <span>💰 {{ $salaryText }}</span>

                                                @if($job->deadline)
                                                    <span>
                                                        ⏳ Deadline {{ \Carbon\Carbon::parse($job->deadline)->format('d M Y') }}
                                                    </span>
                                                @endif
                                            </div>
                                        </div>

                                        <a href="{{ route('jobs.show', $job) }}"
                                           class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-indigo-600 text-white text-sm font-extrabold hover:bg-indigo-700 shadow-md shadow-indigo-200 transition">
                                            Detail
                                        </a>

                                    </div>

                                </div>
                            </div>

                        @empty

                            <div class="rounded-3xl border-2 border-dashed border-slate-200 bg-slate-50/60 p-10 text-center">
                                <div class="w-16 h-16 mx-auto rounded-3xl bg-white text-slate-400 flex items-center justify-center mb-5">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                </div>

                                <h3 class="text-lg font-extrabold text-slate-900">
                                    Belum ada lowongan aktif
                                </h3>

                                <p class="text-slate-500 mt-2">
                                    Perusahaan ini belum membuka lowongan aktif saat ini.
                                </p>
                            </div>

                        @endforelse

                    </div>

                </section>

            </main>

            <aside class="lg:col-span-4">

                <div class="sticky top-24 space-y-6">

                    <section class="bg-white/95 backdrop-blur-xl rounded-[2rem] border border-slate-200 shadow-sm p-6">

                        <h2 class="text-lg font-extrabold text-slate-950 mb-5">
                            Informasi Company
                        </h2>

                        <div class="space-y-4">

                            <div class="rounded-2xl bg-slate-50 border border-slate-100 p-4">
                                <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                                    Email Akun
                                </p>

                                <p class="text-sm font-bold text-slate-800 mt-1 break-all">
                                    {{ $company->user->email ?? '-' }}
                                </p>
                            </div>

                            <div class="rounded-2xl bg-slate-50 border border-slate-100 p-4">
                                <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                                    Kontak
                                </p>

                                <p class="text-sm font-bold text-slate-800 mt-1">
                                    {{ $company->phone ?: '-' }}
                                </p>
                            </div>

                            <div class="rounded-2xl bg-slate-50 border border-slate-100 p-4">
                                <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                                    Website
                                </p>

                                @if($company->website)
                                    <a href="{{ $websiteUrl }}"
                                       target="_blank"
                                       class="text-sm font-bold text-indigo-600 hover:underline break-all mt-1 inline-block">
                                        {{ $company->website }}
                                    </a>
                                @else
                                    <p class="text-sm font-bold text-slate-800 mt-1">
                                        -
                                    </p>
                                @endif
                            </div>

                            <div class="rounded-2xl bg-slate-50 border border-slate-100 p-4">
                                <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                                    Alamat
                                </p>

                                <p class="text-sm font-bold text-slate-800 mt-1 leading-relaxed">
                                    {{ $company->address ?: '-' }}
                                </p>
                            </div>

                        </div>

                    </section>

                    <section class="bg-slate-950 text-white rounded-[2rem] shadow-sm p-6 overflow-hidden relative">

                        <div class="absolute -top-20 -right-20 w-52 h-52 rounded-full bg-indigo-500/20 blur-3xl"></div>

                        <div class="relative">

                            <h2 class="text-lg font-extrabold">
                                Mau melamar?
                            </h2>

                            <p class="text-sm text-slate-300 leading-relaxed mt-2">
                                Pilih lowongan aktif dari perusahaan ini, lalu kirim lamaran menggunakan profil applicant kamu.
                            </p>

                            @auth
                                @if(auth()->user()->role === 'applicant')
                                    <a href="{{ route('jobs.index') }}"
                                       class="mt-5 w-full inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-white text-slate-950 text-sm font-extrabold hover:bg-indigo-50 transition">
                                        Cari Lowongan
                                    </a>
                                @elseif(auth()->user()->role === 'company')
                                    <a href="{{ route('company.dashboard') }}"
                                       class="mt-5 w-full inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-white text-slate-950 text-sm font-extrabold hover:bg-indigo-50 transition">
                                        Dashboard Company
                                    </a>
                                @elseif(auth()->user()->role === 'admin')
                                    <a href="{{ route('admin.companies.index') }}"
                                       class="mt-5 w-full inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-white text-slate-950 text-sm font-extrabold hover:bg-indigo-50 transition">
                                        Kelola Company
                                    </a>
                                @endif
                            @else
                                <a href="{{ route('register.applicant') }}"
                                   class="mt-5 w-full inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-white text-slate-950 text-sm font-extrabold hover:bg-indigo-50 transition">
                                    Daftar Applicant
                                </a>
                            @endauth

                        </div>

                    </section>

                </div>

            </aside>

        </div>

    </div>

</div>

@endsection