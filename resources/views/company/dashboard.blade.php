@extends('layouts.company')

@section('title', 'Dashboard Company')
@section('page-title', 'Dashboard Company')

@section('content')

@php
    $company = $company ?? auth()->user()->company;

    $totalJobs = $totalJobs ?? 0;
    $activeJobs = $activeJobs ?? 0;
    $inactiveJobs = $inactiveJobs ?? 0;
    $closedJobs = $closedJobs ?? 0;

    $totalApplications = $totalApplications ?? 0;
    $submittedApplications = $submittedApplications ?? 0;
    $reviewedApplications = $reviewedApplications ?? 0;
    $interviewApplications = $interviewApplications ?? 0;
    $acceptedApplications = $acceptedApplications ?? 0;
    $rejectedApplications = $rejectedApplications ?? 0;

    $latestApplications = $latestApplications ?? collect();
    $recentJobs = $recentJobs ?? collect();

    $verificationStatus = $company->verification_status ?? 'pending';

    $verificationClass = match ($verificationStatus) {
        'approved' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
        'pending' => 'bg-amber-50 text-amber-700 border-amber-100',
        'rejected' => 'bg-rose-50 text-rose-700 border-rose-100',
        default => 'bg-slate-50 text-slate-700 border-slate-200',
    };
@endphp

<div class="space-y-8">

    <section class="relative overflow-hidden rounded-[2rem] bg-white/90 backdrop-blur-xl border border-white/70 shadow-xl shadow-slate-200/60">

        <div class="absolute -top-32 -right-32 w-96 h-96 rounded-full bg-indigo-200/40 blur-3xl"></div>
        <div class="absolute -bottom-32 -left-32 w-96 h-96 rounded-full bg-blue-200/40 blur-3xl"></div>

        <div class="relative p-7 md:p-10">

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">

                <div class="lg:col-span-8">

                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-indigo-50 border border-indigo-100 text-indigo-700 text-xs font-extrabold uppercase tracking-wide mb-5">
                        <span class="w-2 h-2 rounded-full bg-indigo-600"></span>
                        Employer Dashboard
                    </div>

                    <div class="flex flex-col md:flex-row md:items-center gap-5">

                        <div class="w-20 h-20 rounded-3xl bg-white border border-slate-100 flex items-center justify-center overflow-hidden shadow-sm shrink-0">
                            @if($company && $company->logo_url)
                                <img src="{{ asset($company->logo_url) }}"
                                     alt="{{ $company->name }}"
                                     class="w-full h-full object-cover">
                            @else
                                <span class="text-3xl font-extrabold text-indigo-600">
                                    {{ strtoupper(substr($company->name ?? 'C', 0, 1)) }}
                                </span>
                            @endif
                        </div>

                        <div>
                            <div class="flex flex-wrap items-center gap-2 mb-3">
                                <span class="inline-flex items-center px-3 py-1 rounded-full border text-xs font-extrabold {{ $verificationClass }}">
                                    {{ ucfirst($verificationStatus) }}
                                </span>

                                <span class="inline-flex items-center px-3 py-1 rounded-full bg-slate-50 text-slate-700 border border-slate-100 text-xs font-extrabold">
                                    Company Area
                                </span>
                            </div>

                            <h1 class="text-3xl md:text-5xl font-extrabold text-slate-950 tracking-tight leading-tight">
                                Halo, {{ $company->name ?? auth()->user()->name }} 👋
                            </h1>

                            <p class="text-slate-600 mt-4 text-lg leading-relaxed max-w-3xl">
                                Kelola lowongan, pantau pelamar, dan lihat perkembangan proses rekrutmen company kamu.
                            </p>
                        </div>

                    </div>

                    <div class="mt-7 flex flex-wrap gap-3">
                        <a href="{{ route('company.jobs.create') }}"
                           class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-indigo-600 text-white text-sm font-extrabold hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition-all">
                            Posting Lowongan
                        </a>

                        <a href="{{ route('company.applications.index') }}"
                           class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-slate-100 text-slate-700 text-sm font-extrabold hover:bg-slate-200 transition-all">
                            Lihat Pelamar
                        </a>

                        <a href="{{ route('company.profile.edit') }}"
                           class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-white border border-slate-200 text-slate-700 text-sm font-extrabold hover:bg-slate-50 transition-all">
                            Edit Profil Company
                        </a>
                    </div>

                </div>

                <div class="lg:col-span-4">

                    <div class="rounded-3xl bg-slate-950 text-white p-6 shadow-xl shadow-slate-300/50">

                        <p class="text-xs font-bold text-slate-300 uppercase tracking-wider">
                            Total Pelamar Masuk
                        </p>

                        <p class="text-5xl font-extrabold mt-3">
                            {{ $totalApplications }}
                        </p>

                        <p class="text-sm text-slate-300 mt-4 leading-relaxed">
                            Jumlah seluruh applicant yang sudah melamar ke lowongan company kamu.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

        <div class="rounded-3xl bg-white/90 backdrop-blur-xl border border-slate-200 shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                        Total Lowongan
                    </p>

                    <p class="text-3xl font-extrabold text-slate-950 mt-2">
                        {{ $totalJobs }}
                    </p>
                </div>

                <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-700 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                        </path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="rounded-3xl bg-white/90 backdrop-blur-xl border border-slate-200 shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                        Lowongan Aktif
                    </p>

                    <p class="text-3xl font-extrabold text-emerald-600 mt-2">
                        {{ $activeJobs }}
                    </p>
                </div>

                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z">
                        </path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="rounded-3xl bg-white/90 backdrop-blur-xl border border-slate-200 shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                        Interview
                    </p>

                    <p class="text-3xl font-extrabold text-blue-600 mt-2">
                        {{ $interviewApplications }}
                    </p>
                </div>

                <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-700 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z">
                        </path>
                    </svg>
                </div>
            </div>
        </div>

        <div class="rounded-3xl bg-white/90 backdrop-blur-xl border border-slate-200 shadow-sm p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                        Diterima
                    </p>

                    <p class="text-3xl font-extrabold text-emerald-600 mt-2">
                        {{ $acceptedApplications }}
                    </p>
                </div>

                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-700 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M5 13l4 4L19 7">
                        </path>
                    </svg>
                </div>
            </div>
        </div>

    </section>

    <section class="grid grid-cols-1 xl:grid-cols-12 gap-8">

        <main class="xl:col-span-8 space-y-6">

            <div class="bg-white/90 backdrop-blur-xl rounded-[2rem] border border-slate-200 shadow-sm overflow-hidden">

                <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h2 class="text-xl md:text-2xl font-extrabold text-slate-950">
                            Lamaran Terbaru
                        </h2>

                        <p class="text-sm text-slate-500 font-medium mt-1">
                            Applicant terbaru yang melamar ke lowongan company kamu.
                        </p>
                    </div>

                    <a href="{{ route('company.applications.index') }}"
                       class="inline-flex items-center justify-center px-4 py-2.5 rounded-2xl bg-slate-100 text-slate-700 text-sm font-extrabold hover:bg-slate-200 transition">
                        Lihat Semua
                    </a>
                </div>

                <div class="divide-y divide-slate-100">

                    @forelse($latestApplications as $application)

                        @php
                            $status = strtolower($application->status ?? 'submitted');

                            $badgeClass = match ($status) {
                                'submitted' => 'bg-slate-50 text-slate-700 border-slate-200',
                                'reviewed' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                'interview' => 'bg-blue-50 text-blue-700 border-blue-200',
                                'accepted' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'rejected' => 'bg-rose-50 text-rose-700 border-rose-200',
                                default => 'bg-slate-50 text-slate-700 border-slate-200',
                            };
                        @endphp

                        <div class="p-6 hover:bg-slate-50/70 transition">

                            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                                <div class="flex items-start gap-4">

                                    <div class="w-12 h-12 rounded-2xl bg-indigo-50 border border-indigo-100 flex items-center justify-center shrink-0">
                                        <span class="font-extrabold text-indigo-700">
                                            {{ strtoupper(substr($application->applicant->name ?? 'A', 0, 1)) }}
                                        </span>
                                    </div>

                                    <div>
                                        <h3 class="font-extrabold text-slate-950">
                                            {{ $application->applicant->name ?? 'Applicant' }}
                                        </h3>

                                        <p class="text-sm text-slate-500 font-semibold mt-1">
                                            Melamar: {{ $application->job->title ?? '-' }}
                                        </p>

                                        <p class="text-xs text-slate-400 font-medium mt-1">
                                            {{ $application->applicant->user->email ?? '-' }} • {{ $application->created_at ? $application->created_at->diffForHumans() : '-' }}
                                        </p>
                                    </div>

                                </div>

                                <div class="flex items-center gap-3">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full border text-xs font-extrabold uppercase tracking-wide {{ $badgeClass }}">
                                        {{ ucfirst($status) }}
                                    </span>

                                    <a href="{{ route('company.applications.index') }}"
                                       class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-indigo-600 text-white text-xs font-extrabold hover:bg-indigo-700 transition">
                                        Review
                                    </a>
                                </div>

                            </div>

                        </div>

                    @empty

                        <div class="p-12 text-center">
                            <div class="w-16 h-16 mx-auto rounded-3xl bg-slate-100 text-slate-400 flex items-center justify-center mb-5">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293L7.293 13.293A1 1 0 006.586 13H4">
                                    </path>
                                </svg>
                            </div>

                            <h3 class="text-lg font-extrabold text-slate-900">
                                Belum ada lamaran masuk
                            </h3>

                            <p class="text-slate-500 mt-2">
                                Lamaran applicant akan tampil setelah mereka apply lowongan kamu.
                            </p>

                            <a href="{{ route('company.jobs.create') }}"
                               class="inline-flex mt-5 px-5 py-3 rounded-2xl bg-indigo-600 text-white text-sm font-extrabold hover:bg-indigo-700">
                                Posting Lowongan
                            </a>
                        </div>

                    @endforelse

                </div>

            </div>

            <div class="bg-white/90 backdrop-blur-xl rounded-[2rem] border border-slate-200 shadow-sm overflow-hidden">

                <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h2 class="text-xl md:text-2xl font-extrabold text-slate-950">
                            Performa Lowongan
                        </h2>

                        <p class="text-sm text-slate-500 font-medium mt-1">
                            Ringkasan lowongan terbaru dan jumlah pelamarnya.
                        </p>
                    </div>

                    <a href="{{ route('company.jobs.index') }}"
                       class="inline-flex items-center justify-center px-4 py-2.5 rounded-2xl bg-slate-100 text-slate-700 text-sm font-extrabold hover:bg-slate-200 transition">
                        Kelola Lowongan
                    </a>
                </div>

                <div class="divide-y divide-slate-100">

                    @forelse($recentJobs as $job)

                        @php
                            $jobStatus = $job->status ?? 'active';

                            $jobStatusClass = match ($jobStatus) {
                                'active' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
                                'inactive' => 'bg-amber-50 text-amber-700 border-amber-100',
                                'closed' => 'bg-rose-50 text-rose-700 border-rose-100',
                                default => 'bg-slate-50 text-slate-700 border-slate-200',
                            };
                        @endphp

                        <div class="p-6 hover:bg-slate-50/70 transition">

                            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5">

                                <div>
                                    <div class="flex flex-wrap gap-2 mb-3">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full border text-xs font-extrabold {{ $jobStatusClass }}">
                                            {{ ucfirst($jobStatus) }}
                                        </span>

                                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 border border-indigo-100 text-xs font-extrabold">
                                            {{ $job->category->name ?? 'Umum' }}
                                        </span>
                                    </div>

                                    <h3 class="text-lg font-extrabold text-slate-950">
                                        {{ $job->title }}
                                    </h3>

                                    <p class="text-sm text-slate-500 font-semibold mt-1">
                                        {{ $job->location ?? '-' }} • {{ ucfirst($job->employment_type ?? 'Full-time') }}
                                    </p>
                                </div>

                                <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                                    <div class="rounded-2xl bg-slate-50 border border-slate-100 px-5 py-3 text-center">
                                        <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                                            Pelamar
                                        </p>

                                        <p class="text-2xl font-extrabold text-slate-950 mt-1">
                                            {{ $job->applications_count }}
                                        </p>
                                    </div>

                                    <a href="{{ route('company.jobs.edit', $job) }}"
                                       class="inline-flex items-center justify-center px-4 py-3 rounded-2xl bg-indigo-600 text-white text-sm font-extrabold hover:bg-indigo-700 transition">
                                        Edit
                                    </a>
                                </div>

                            </div>

                        </div>

                    @empty

                        <div class="p-12 text-center">
                            <h3 class="text-lg font-extrabold text-slate-900">
                                Belum ada lowongan
                            </h3>

                            <p class="text-slate-500 mt-2">
                                Mulai posting lowongan pertama untuk mendapatkan pelamar.
                            </p>

                            <a href="{{ route('company.jobs.create') }}"
                               class="inline-flex mt-5 px-5 py-3 rounded-2xl bg-indigo-600 text-white text-sm font-extrabold hover:bg-indigo-700">
                                Posting Lowongan
                            </a>
                        </div>

                    @endforelse

                </div>

            </div>

        </main>

        <aside class="xl:col-span-4 space-y-6">

            <div class="bg-white/90 backdrop-blur-xl rounded-[2rem] border border-slate-200 shadow-sm p-6">

                <h2 class="text-xl font-extrabold text-slate-950">
                    Pipeline Seleksi
                </h2>

                <p class="text-sm text-slate-500 font-medium mt-1">
                    Ringkasan status lamaran kandidat.
                </p>

                <div class="mt-5 space-y-4">

                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm font-bold text-slate-600">Submitted</span>
                            <span class="text-sm font-extrabold text-slate-950">{{ $submittedApplications }}</span>
                        </div>
                        <div class="h-3 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-slate-500 rounded-full"
                                 style="width: {{ $totalApplications > 0 ? ($submittedApplications / $totalApplications) * 100 : 0 }}%">
                            </div>
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm font-bold text-slate-600">Reviewed</span>
                            <span class="text-sm font-extrabold text-slate-950">{{ $reviewedApplications }}</span>
                        </div>
                        <div class="h-3 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-indigo-500 rounded-full"
                                 style="width: {{ $totalApplications > 0 ? ($reviewedApplications / $totalApplications) * 100 : 0 }}%">
                            </div>
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm font-bold text-slate-600">Interview</span>
                            <span class="text-sm font-extrabold text-slate-950">{{ $interviewApplications }}</span>
                        </div>
                        <div class="h-3 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-blue-500 rounded-full"
                                 style="width: {{ $totalApplications > 0 ? ($interviewApplications / $totalApplications) * 100 : 0 }}%">
                            </div>
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm font-bold text-slate-600">Accepted</span>
                            <span class="text-sm font-extrabold text-slate-950">{{ $acceptedApplications }}</span>
                        </div>
                        <div class="h-3 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-emerald-500 rounded-full"
                                 style="width: {{ $totalApplications > 0 ? ($acceptedApplications / $totalApplications) * 100 : 0 }}%">
                            </div>
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm font-bold text-slate-600">Rejected</span>
                            <span class="text-sm font-extrabold text-slate-950">{{ $rejectedApplications }}</span>
                        </div>
                        <div class="h-3 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-rose-500 rounded-full"
                                 style="width: {{ $totalApplications > 0 ? ($rejectedApplications / $totalApplications) * 100 : 0 }}%">
                            </div>
                        </div>
                    </div>

                </div>

            </div>

            <div class="bg-white/90 backdrop-blur-xl rounded-[2rem] border border-slate-200 shadow-sm p-6">

                <h2 class="text-xl font-extrabold text-slate-950">
                    Ringkasan Company
                </h2>

                <p class="text-sm text-slate-500 font-medium mt-1">
                    Informasi profil yang tampil di halaman publik.
                </p>

                <div class="mt-5 space-y-4">

                    <div class="rounded-2xl bg-slate-50 border border-slate-100 p-4">
                        <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                            Email Akun
                        </p>

                        <p class="text-sm font-bold text-slate-800 mt-1 break-all">
                            {{ auth()->user()->email }}
                        </p>
                    </div>

                    <div class="rounded-2xl bg-slate-50 border border-slate-100 p-4">
                        <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                            Website
                        </p>

                        <p class="text-sm font-bold text-slate-800 mt-1 break-all">
                            {{ $company->website ?: '-' }}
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
                            Alamat
                        </p>

                        <p class="text-sm font-bold text-slate-800 mt-1 leading-relaxed">
                            {{ $company->address ?: '-' }}
                        </p>
                    </div>

                </div>

                <a href="{{ route('company.profile.edit') }}"
                   class="mt-5 w-full inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-indigo-600 text-white text-sm font-extrabold hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition">
                    Edit Profil
                </a>

            </div>

            <div class="bg-slate-950 text-white rounded-[2rem] shadow-sm p-6 overflow-hidden relative">

                <div class="absolute -top-20 -right-20 w-52 h-52 rounded-full bg-indigo-500/20 blur-3xl"></div>

                <div class="relative">

                    <h2 class="text-lg font-extrabold">
                        Tips Employer
                    </h2>

                    <p class="text-sm text-slate-300 leading-relaxed mt-2">
                        Lowongan dengan deskripsi jelas dan requirement detail biasanya lebih mudah menarik applicant yang sesuai.
                    </p>

                    <div class="mt-5 space-y-3 text-sm font-bold text-slate-200">
                        <div class="flex gap-2">
                            <span class="text-emerald-400">✓</span>
                            <span>Tulis job description dengan jelas</span>
                        </div>

                        <div class="flex gap-2">
                            <span class="text-emerald-400">✓</span>
                            <span>Tambahkan range gaji bila memungkinkan</span>
                        </div>

                        <div class="flex gap-2">
                            <span class="text-emerald-400">✓</span>
                            <span>Review pelamar secara berkala</span>
                        </div>
                    </div>

                </div>

            </div>

        </aside>

    </section>

</div>

@endsection