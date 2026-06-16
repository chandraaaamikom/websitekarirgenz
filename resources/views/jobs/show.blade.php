@extends('layouts.app')

@section('title', $job->title ?? 'Detail Lowongan')

@section('content')

@php
    $status = $job->status ?? 'active';

    $statusClass = match ($status) {
        'active' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
        'inactive' => 'bg-amber-50 text-amber-700 border-amber-100',
        'closed' => 'bg-rose-50 text-rose-700 border-rose-100',
        default => 'bg-slate-100 text-slate-700 border-slate-200',
    };

    $salaryText = 'Negotiable';

    if ($job->salary_min && $job->salary_max) {
        $salaryText = 'Rp' . number_format($job->salary_min, 0, ',', '.') . ' - Rp' . number_format($job->salary_max, 0, ',', '.');
    } elseif ($job->salary_min) {
        $salaryText = 'Mulai Rp' . number_format($job->salary_min, 0, ',', '.');
    } elseif ($job->salary_max) {
        $salaryText = 'Sampai Rp' . number_format($job->salary_max, 0, ',', '.');
    }

    $requirements = preg_split('/\r\n|\r|\n/', $job->requirements ?? '');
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

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

            <main class="lg:col-span-8 space-y-6">

                <section class="relative overflow-hidden rounded-[2rem] bg-white/90 backdrop-blur-xl border border-white/70 shadow-xl shadow-slate-200/60">

                    <div class="absolute -top-28 -right-28 w-80 h-80 rounded-full bg-indigo-200/40 blur-3xl"></div>
                    <div class="absolute -bottom-28 -left-28 w-80 h-80 rounded-full bg-blue-200/40 blur-3xl"></div>

                    <div class="relative p-7 md:p-9">

                        <div class="flex flex-col md:flex-row md:items-start gap-5">

                            <div class="w-20 h-20 rounded-3xl bg-slate-50 border border-slate-100 flex items-center justify-center shrink-0 overflow-hidden shadow-sm">
                                @if($job->company && $job->company->logo_url)
                                    <img src="{{ asset($job->company->logo_url) }}"
                                         alt="{{ $job->company->name }}"
                                         class="w-full h-full object-cover">
                                @else
                                    <span class="text-3xl font-extrabold text-indigo-600">
                                        {{ strtoupper(substr($job->company->name ?? 'C', 0, 1)) }}
                                    </span>
                                @endif
                            </div>

                            <div class="flex-1">

                                <div class="flex flex-wrap gap-2 mb-4">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full border text-xs font-extrabold {{ $statusClass }}">
                                        {{ ucfirst($status) }}
                                    </span>

                                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 border border-indigo-100 text-xs font-extrabold">
                                        {{ $job->category->name ?? 'Umum' }}
                                    </span>

                                    <span class="inline-flex items-center px-3 py-1 rounded-full bg-slate-50 text-slate-700 border border-slate-100 text-xs font-extrabold">
                                        {{ ucfirst($job->employment_type ?? 'Full-time') }}
                                    </span>
                                </div>

                                <h1 class="text-3xl md:text-5xl font-extrabold text-slate-950 tracking-tight leading-tight">
                                    {{ $job->title }}
                                </h1>

                                <div class="mt-4 flex flex-wrap gap-x-5 gap-y-2 text-sm md:text-base font-semibold text-slate-500">

                                    @if($job->company)
                                        <a href="{{ route('companies.show', $job->company) }}"
                                           class="hover:text-indigo-600 transition">
                                            {{ $job->company->name }}
                                        </a>
                                    @else
                                        <span>Perusahaan</span>
                                    @endif

                                    <span>
                                        📍 {{ $job->location ?? '-' }}
                                    </span>

                                    <span>
                                        💼 {{ ucfirst($job->employment_type ?? 'Full-time') }}
                                    </span>

                                </div>

                                <div class="mt-6 grid grid-cols-1 sm:grid-cols-3 gap-3">

                                    <div class="rounded-2xl bg-slate-50 border border-slate-100 p-4">
                                        <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                                            Gaji
                                        </p>
                                        <p class="text-sm font-extrabold text-slate-900 mt-1">
                                            {{ $salaryText }}
                                        </p>
                                    </div>

                                    <div class="rounded-2xl bg-slate-50 border border-slate-100 p-4">
                                        <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                                            Deadline
                                        </p>
                                        <p class="text-sm font-extrabold text-slate-900 mt-1">
                                            @if($job->deadline)
                                                {{ \Carbon\Carbon::parse($job->deadline)->format('d M Y') }}
                                            @else
                                                Tidak ditentukan
                                            @endif
                                        </p>
                                    </div>

                                    <div class="rounded-2xl bg-slate-50 border border-slate-100 p-4">
                                        <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                                            Diposting
                                        </p>
                                        <p class="text-sm font-extrabold text-slate-900 mt-1">
                                            {{ $job->created_at ? $job->created_at->diffForHumans() : 'Baru saja' }}
                                        </p>
                                    </div>

                                </div>

                            </div>
                        </div>

                    </div>
                </section>

                <section class="bg-white/90 backdrop-blur-xl rounded-[2rem] border border-slate-200 shadow-sm p-7 md:p-8">

                    <div class="flex items-center gap-3 mb-5">
                        <div class="w-11 h-11 rounded-2xl bg-indigo-50 text-indigo-700 flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                </path>
                            </svg>
                        </div>

                        <div>
                            <h2 class="text-xl md:text-2xl font-extrabold text-slate-950">
                                Deskripsi Pekerjaan
                            </h2>
                            <p class="text-sm text-slate-500 font-medium">
                                Informasi umum mengenai posisi ini.
                            </p>
                        </div>
                    </div>

                    <div class="prose prose-slate max-w-none">
                        <p class="text-slate-600 leading-relaxed whitespace-pre-line">
                            {{ $job->description ?? 'Belum ada deskripsi pekerjaan.' }}
                        </p>
                    </div>

                </section>

                <section class="bg-white/90 backdrop-blur-xl rounded-[2rem] border border-slate-200 shadow-sm p-7 md:p-8">

                    <div class="flex items-center gap-3 mb-5">
                        <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z">
                                </path>
                            </svg>
                        </div>

                        <div>
                            <h2 class="text-xl md:text-2xl font-extrabold text-slate-950">
                                Kualifikasi & Requirement
                            </h2>
                            <p class="text-sm text-slate-500 font-medium">
                                Syarat yang perlu diperhatikan sebelum melamar.
                            </p>
                        </div>
                    </div>

                    @if($job->requirements)
                        <div class="space-y-3">
                            @foreach($requirements as $requirement)
                                @if(trim($requirement) !== '')
                                    <div class="flex items-start gap-3 rounded-2xl bg-slate-50 border border-slate-100 p-4">
                                        <div class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0 mt-0.5">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                                                      d="M5 13l4 4L19 7">
                                                </path>
                                            </svg>
                                        </div>

                                        <p class="text-slate-600 font-medium leading-relaxed">
                                            {{ trim($requirement) }}
                                        </p>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @else
                        <div class="rounded-2xl bg-slate-50 border border-slate-100 p-5">
                            <p class="text-slate-500 font-medium">
                                Requirement belum ditambahkan oleh company.
                            </p>
                        </div>
                    @endif

                </section>

            </main>

            <aside class="lg:col-span-4">

                <div class="sticky top-24 space-y-6">

                    <section class="bg-white/95 backdrop-blur-xl rounded-[2rem] border border-slate-200 shadow-xl shadow-slate-200/50 p-6">

                        <h2 class="text-lg font-extrabold text-slate-950">
                            Lamar posisi ini
                        </h2>

                        <p class="text-sm text-slate-500 font-medium mt-2 leading-relaxed">
                            Pastikan profil dan CV kamu sudah lengkap sebelum mengirim lamaran.
                        </p>

                        <div class="mt-5 space-y-3">

                            @auth
                                @if(auth()->user()->role === 'applicant')

                                    @if($status === 'active')
                                        <form method="POST" action="{{ route('applicant.applications.store', $job) }}">
                                            @csrf

                                            <button type="submit"
                                                    class="w-full inline-flex items-center justify-center px-5 py-4 rounded-2xl bg-indigo-600 text-white text-sm font-extrabold hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition-all">
                                                Lamar Sekarang
                                            </button>
                                        </form>
                                    @else
                                        <button type="button"
                                                disabled
                                                class="w-full inline-flex items-center justify-center px-5 py-4 rounded-2xl bg-slate-200 text-slate-400 text-sm font-extrabold cursor-not-allowed">
                                            Lowongan Tidak Aktif
                                        </button>
                                    @endif

                                    <form method="POST" action="{{ route('applicant.bookmarks.store', $job) }}">
                                        @csrf

                                        <button type="submit"
                                                class="w-full inline-flex items-center justify-center px-5 py-4 rounded-2xl bg-slate-100 text-slate-700 text-sm font-extrabold hover:bg-slate-200 transition-all">
                                            Simpan Lowongan
                                        </button>
                                    </form>

                                    <a href="{{ route('applicant.profile.edit') }}"
                                       class="w-full inline-flex items-center justify-center px-5 py-4 rounded-2xl bg-white border border-slate-200 text-slate-700 text-sm font-extrabold hover:bg-slate-50 transition-all">
                                        Lengkapi Profil
                                    </a>

                                @elseif(auth()->user()->role === 'company')

                                    <div class="rounded-2xl bg-amber-50 border border-amber-100 p-4">
                                        <p class="text-sm font-bold text-amber-700">
                                            Kamu sedang login sebagai company. Akun company tidak bisa melamar lowongan.
                                        </p>
                                    </div>

                                    <a href="{{ route('company.dashboard') }}"
                                       class="w-full inline-flex items-center justify-center px-5 py-4 rounded-2xl bg-slate-900 text-white text-sm font-extrabold hover:bg-slate-800 transition-all">
                                        Ke Dashboard Company
                                    </a>

                                @elseif(auth()->user()->role === 'admin')

                                    <div class="rounded-2xl bg-slate-50 border border-slate-100 p-4">
                                        <p class="text-sm font-bold text-slate-600">
                                            Kamu sedang login sebagai admin.
                                        </p>
                                    </div>

                                    <a href="{{ route('admin.jobs.index') }}"
                                       class="w-full inline-flex items-center justify-center px-5 py-4 rounded-2xl bg-slate-900 text-white text-sm font-extrabold hover:bg-slate-800 transition-all">
                                        Kelola Lowongan
                                    </a>

                                @endif
                            @else

                                <a href="{{ route('login') }}"
                                   class="w-full inline-flex items-center justify-center px-5 py-4 rounded-2xl bg-indigo-600 text-white text-sm font-extrabold hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition-all">
                                    Login untuk Melamar
                                </a>

                                <a href="{{ route('register.applicant') }}"
                                   class="w-full inline-flex items-center justify-center px-5 py-4 rounded-2xl bg-slate-100 text-slate-700 text-sm font-extrabold hover:bg-slate-200 transition-all">
                                    Daftar Applicant
                                </a>

                            @endauth

                        </div>

                    </section>

                    <section class="bg-white/95 backdrop-blur-xl rounded-[2rem] border border-slate-200 shadow-sm p-6">

                        <h2 class="text-lg font-extrabold text-slate-950 mb-5">
                            Tentang Perusahaan
                        </h2>

                        <div class="flex items-center gap-4">

                            <div class="w-14 h-14 rounded-2xl bg-slate-50 border border-slate-100 flex items-center justify-center overflow-hidden shrink-0">
                                @if($job->company && $job->company->logo_url)
                                    <img src="{{ asset($job->company->logo_url) }}"
                                         alt="{{ $job->company->name }}"
                                         class="w-full h-full object-cover">
                                @else
                                    <span class="text-xl font-extrabold text-indigo-600">
                                        {{ strtoupper(substr($job->company->name ?? 'C', 0, 1)) }}
                                    </span>
                                @endif
                            </div>

                            <div>
                                <h3 class="font-extrabold text-slate-950">
                                    {{ $job->company->name ?? 'Perusahaan' }}
                                </h3>

                                <p class="text-sm text-slate-500 font-medium mt-0.5">
                                    {{ ucfirst($job->company->verification_status ?? 'pending') }}
                                </p>
                            </div>

                        </div>

                        @if($job->company && $job->company->description)
                            <p class="text-sm text-slate-600 leading-relaxed mt-5">
                                {{ \Illuminate\Support\Str::limit($job->company->description, 180) }}
                            </p>
                        @else
                            <p class="text-sm text-slate-500 leading-relaxed mt-5">
                                Deskripsi perusahaan belum tersedia.
                            </p>
                        @endif

                        <div class="mt-5 space-y-3 text-sm font-medium text-slate-600">

                            @if($job->company && $job->company->address)
                                <div class="flex gap-2">
                                    <span>📍</span>
                                    <span>{{ $job->company->address }}</span>
                                </div>
                            @endif

                            @if($job->company && $job->company->phone)
                                <div class="flex gap-2">
                                    <span>☎️</span>
                                    <span>{{ $job->company->phone }}</span>
                                </div>
                            @endif

                            @if($job->company && $job->company->website)
                                <div class="flex gap-2">
                                    <span>🌐</span>
                                    <a href="{{ $job->company->website }}"
                                       target="_blank"
                                       class="text-indigo-600 hover:underline">
                                        {{ $job->company->website }}
                                    </a>
                                </div>
                            @endif

                        </div>

                        @if($job->company)
                            <a href="{{ route('companies.show', $job->company) }}"
                               class="mt-6 w-full inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-slate-100 text-slate-700 text-sm font-extrabold hover:bg-slate-200 transition-all">
                                Lihat Profil Company
                            </a>
                        @endif

                    </section>

                    <section class="bg-slate-950 text-white rounded-[2rem] shadow-sm p-6 overflow-hidden relative">

                        <div class="absolute -top-20 -right-20 w-52 h-52 rounded-full bg-indigo-500/20 blur-3xl"></div>

                        <div class="relative">
                            <h2 class="text-lg font-extrabold">
                                Tips cepat
                            </h2>

                            <p class="text-sm text-slate-300 leading-relaxed mt-2">
                                Company biasanya lebih tertarik pada profil yang lengkap, CV yang jelas, dan skill yang sesuai dengan requirement.
                            </p>

                            <div class="mt-5 space-y-3 text-sm font-bold text-slate-200">
                                <div class="flex gap-2">
                                    <span class="text-emerald-400">✓</span>
                                    <span>Gunakan CV terbaru</span>
                                </div>

                                <div class="flex gap-2">
                                    <span class="text-emerald-400">✓</span>
                                    <span>Lengkapi skill utama</span>
                                </div>

                                <div class="flex gap-2">
                                    <span class="text-emerald-400">✓</span>
                                    <span>Tulis pengalaman singkat</span>
                                </div>
                            </div>
                        </div>

                    </section>

                </div>

            </aside>

        </div>

    </div>

</div>

@endsection