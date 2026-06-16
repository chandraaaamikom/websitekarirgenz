@extends('layouts.applicant')

@section('title', 'Dashboard Applicant')
@section('page-title', 'Dashboard Applicant')

@section('content')

@php
    $applicant = $applicant ?? auth()->user()->applicant;
    $applications = $applications ?? collect();
    $bookmarks = $bookmarks ?? collect();
    $recommendedJobs = $recommendedJobs ?? collect();

    $profileCompletion = $profileCompletion ?? 0;
    $totalApplications = $totalApplications ?? 0;
    $submittedApplications = $submittedApplications ?? 0;
    $reviewedApplications = $reviewedApplications ?? 0;
    $interviewApplications = $interviewApplications ?? 0;
    $acceptedApplications = $acceptedApplications ?? 0;
    $rejectedApplications = $rejectedApplications ?? 0;
    $totalBookmarks = $totalBookmarks ?? 0;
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
                        Applicant Area
                    </div>

                    <h1 class="text-3xl md:text-5xl font-extrabold text-slate-950 tracking-tight leading-tight">
                        Halo, {{ auth()->user()->name }} 👋
                    </h1>

                    <p class="text-slate-600 mt-4 text-lg leading-relaxed max-w-3xl">
                        Pantau lamaran, simpan lowongan favorit, dan lengkapi profil agar peluang diterima semakin besar.
                    </p>

                    <div class="mt-6 flex flex-wrap gap-3">

                        <a href="{{ route('jobs.index') }}"
                           class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-indigo-600 text-white text-sm font-extrabold hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition-all">
                            Cari Lowongan
                        </a>

                        <a href="{{ route('applicant.profile.edit') }}"
                           class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-slate-100 text-slate-700 text-sm font-extrabold hover:bg-slate-200 transition-all">
                            Lengkapi Profil
                        </a>

                    </div>

                </div>

                <div class="lg:col-span-4">

                    <div class="rounded-3xl bg-slate-950 text-white p-6 shadow-xl shadow-slate-300/50">

                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <p class="text-xs font-bold text-slate-300 uppercase tracking-wider">
                                    Kelengkapan Profil
                                </p>

                                <p class="text-4xl font-extrabold mt-2">
                                    {{ $profileCompletion }}%
                                </p>
                            </div>

                            <div class="w-16 h-16 rounded-2xl bg-white/10 flex items-center justify-center">
                                <svg class="w-8 h-8 text-indigo-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M5.121 17.804A9.001 9.001 0 1118.88 6.196M15 11a3 3 0 11-6 0 3 3 0 016 0z">
                                    </path>
                                </svg>
                            </div>
                        </div>

                        <div class="mt-5 w-full h-3 rounded-full bg-white/10 overflow-hidden">
                            <div class="h-full rounded-full bg-indigo-400"
                                 style="width: {{ $profileCompletion }}%">
                            </div>
                        </div>

                        <p class="text-sm text-slate-300 mt-4 leading-relaxed">
                            @if($profileCompletion >= 100)
                                Profil kamu sudah lengkap. Kamu siap melamar lowongan terbaik.
                            @elseif($profileCompletion >= 70)
                                Profil kamu hampir lengkap. Cek lagi bagian CV, skill, atau pengalaman.
                            @else
                                Lengkapi profil, skill, pengalaman, dan CV agar company lebih mudah menilai.
                            @endif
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
                        Total Lamaran
                    </p>

                    <p class="text-3xl font-extrabold text-slate-950 mt-2">
                        {{ $totalApplications }}
                    </p>
                </div>

                <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-700 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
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

                    <p class="text-3xl font-extrabold text-slate-950 mt-2">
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

                    <p class="text-3xl font-extrabold text-slate-950 mt-2">
                        {{ $acceptedApplications }}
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
                        Bookmark
                    </p>

                    <p class="text-3xl font-extrabold text-slate-950 mt-2">
                        {{ $totalBookmarks }}
                    </p>
                </div>

                <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-700 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-4-7 4V5z">
                        </path>
                    </svg>
                </div>
            </div>
        </div>

    </section>

    <section class="grid grid-cols-1 xl:grid-cols-12 gap-8">

        <div class="xl:col-span-8 space-y-6">

            <div class="bg-white/90 backdrop-blur-xl rounded-[2rem] border border-slate-200 shadow-sm overflow-hidden">

                <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-extrabold text-slate-950">
                            Lamaran Terbaru
                        </h2>

                        <p class="text-sm text-slate-500 font-medium mt-1">
                            Status proses seleksi dari lowongan yang kamu lamar.
                        </p>
                    </div>

                    <a href="{{ route('applicant.applications.index') }}"
                       class="inline-flex items-center justify-center px-4 py-2.5 rounded-2xl bg-slate-100 text-slate-700 text-sm font-extrabold hover:bg-slate-200 transition">
                        Lihat Semua
                    </a>
                </div>

                <div class="divide-y divide-slate-100">

                    @forelse($applications as $application)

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

                                    <div class="w-12 h-12 rounded-2xl bg-indigo-50 border border-indigo-100 flex items-center justify-center shrink-0 overflow-hidden">
                                        @if($application->job && $application->job->company && $application->job->company->logo_url)
                                            <img src="{{ asset($application->job->company->logo_url) }}"
                                                 alt="{{ $application->job->company->name }}"
                                                 class="w-full h-full object-cover">
                                        @else
                                            <span class="font-extrabold text-indigo-700">
                                                {{ strtoupper(substr($application->job->company->name ?? 'C', 0, 1)) }}
                                            </span>
                                        @endif
                                    </div>

                                    <div>
                                        <a href="{{ $application->job ? route('jobs.show', $application->job) : '#' }}">
                                            <h3 class="font-extrabold text-slate-950 hover:text-indigo-600 transition">
                                                {{ $application->job->title ?? 'Lowongan tidak ditemukan' }}
                                            </h3>
                                        </a>

                                        <p class="text-sm text-slate-500 font-semibold mt-1">
                                            {{ $application->job->company->name ?? '-' }}
                                        </p>

                                        <p class="text-xs text-slate-400 font-medium mt-1">
                                            Dilamar {{ $application->created_at ? $application->created_at->diffForHumans() : '-' }}
                                        </p>
                                    </div>

                                </div>

                                <div class="flex items-center gap-3">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full border text-xs font-extrabold uppercase tracking-wide {{ $badgeClass }}">
                                        {{ ucfirst($status) }}
                                    </span>
                                </div>

                            </div>

                        </div>

                    @empty

                        <div class="p-10 text-center">
                            <div class="w-16 h-16 mx-auto rounded-3xl bg-slate-100 text-slate-400 flex items-center justify-center mb-5">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293L7.293 13.293A1 1 0 006.586 13H4">
                                    </path>
                                </svg>
                            </div>

                            <h3 class="text-lg font-extrabold text-slate-900">
                                Belum ada lamaran
                            </h3>

                            <p class="text-slate-500 mt-2">
                                Mulai cari lowongan dan kirim lamaran pertamamu.
                            </p>

                            <a href="{{ route('jobs.index') }}"
                               class="inline-flex mt-5 px-5 py-3 rounded-2xl bg-indigo-600 text-white text-sm font-extrabold hover:bg-indigo-700">
                                Cari Lowongan
                            </a>
                        </div>

                    @endforelse

                </div>

            </div>

            <div class="bg-white/90 backdrop-blur-xl rounded-[2rem] border border-slate-200 shadow-sm overflow-hidden">

                <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-extrabold text-slate-950">
                            Rekomendasi Lowongan
                        </h2>

                        <p class="text-sm text-slate-500 font-medium mt-1">
                            Lowongan aktif yang mungkin cocok dengan profil kamu.
                        </p>
                    </div>

                    <a href="{{ route('jobs.index') }}"
                       class="inline-flex items-center justify-center px-4 py-2.5 rounded-2xl bg-slate-100 text-slate-700 text-sm font-extrabold hover:bg-slate-200 transition">
                        Jelajahi
                    </a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 p-6">

                    @forelse($recommendedJobs as $job)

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
                           class="group rounded-3xl border border-slate-200 bg-white hover:border-indigo-100 hover:shadow-xl hover:shadow-slate-200/60 transition-all p-5">

                            <div class="flex gap-4">
                                <div class="w-12 h-12 rounded-2xl bg-indigo-50 border border-indigo-100 flex items-center justify-center shrink-0 overflow-hidden">
                                    @if($job->company && $job->company->logo_url)
                                        <img src="{{ asset($job->company->logo_url) }}"
                                             alt="{{ $job->company->name }}"
                                             class="w-full h-full object-cover">
                                    @else
                                        <span class="font-extrabold text-indigo-700">
                                            {{ strtoupper(substr($job->company->name ?? 'C', 0, 1)) }}
                                        </span>
                                    @endif
                                </div>

                                <div>
                                    <h3 class="font-extrabold text-slate-950 group-hover:text-indigo-600 transition leading-snug">
                                        {{ $job->title }}
                                    </h3>

                                    <p class="text-sm text-slate-500 font-semibold mt-1">
                                        {{ $job->company->name ?? '-' }}
                                    </p>
                                </div>
                            </div>

                            <div class="mt-4 flex flex-wrap gap-2">
                                <span class="inline-flex px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 border border-indigo-100 text-xs font-extrabold">
                                    {{ $job->category->name ?? 'Umum' }}
                                </span>

                                <span class="inline-flex px-3 py-1 rounded-full bg-slate-50 text-slate-600 border border-slate-100 text-xs font-extrabold">
                                    {{ ucfirst($job->employment_type ?? 'Full-time') }}
                                </span>
                            </div>

                            <p class="text-sm text-slate-500 font-semibold mt-4">
                                📍 {{ $job->location ?? '-' }}
                            </p>

                            <p class="text-sm text-slate-700 font-extrabold mt-2">
                                {{ $salaryText }}
                            </p>

                        </a>

                    @empty

                        <div class="md:col-span-2 rounded-3xl border-2 border-dashed border-slate-200 bg-slate-50 p-10 text-center">
                            <h3 class="text-lg font-extrabold text-slate-900">
                                Belum ada rekomendasi
                            </h3>

                            <p class="text-slate-500 mt-2">
                                Lengkapi skill di profil agar rekomendasi lebih sesuai.
                            </p>
                        </div>

                    @endforelse

                </div>

            </div>

        </div>

        <aside class="xl:col-span-4 space-y-6">

            <div class="bg-white/90 backdrop-blur-xl rounded-[2rem] border border-slate-200 shadow-sm p-6">

                <h2 class="text-xl font-extrabold text-slate-950">
                    Ringkasan Profil
                </h2>

                <p class="text-sm text-slate-500 font-medium mt-1">
                    Data ini dilihat company saat kamu melamar.
                </p>

                <div class="mt-5 space-y-4">

                    <div class="rounded-2xl bg-slate-50 border border-slate-100 p-4">
                        <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                            Nama
                        </p>

                        <p class="text-sm font-bold text-slate-800 mt-1">
                            {{ $applicant->name ?? auth()->user()->name }}
                        </p>
                    </div>

                    <div class="rounded-2xl bg-slate-50 border border-slate-100 p-4">
                        <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                            Pendidikan
                        </p>

                        <p class="text-sm font-bold text-slate-800 mt-1">
                            {{ $applicant->education ?? '-' }}
                        </p>
                    </div>

                    <div class="rounded-2xl bg-slate-50 border border-slate-100 p-4">
                        <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                            Skills
                        </p>

                        <p class="text-sm font-bold text-slate-800 mt-1 leading-relaxed">
                            {{ $applicant->skills ?? '-' }}
                        </p>
                    </div>

                    <div class="rounded-2xl bg-slate-50 border border-slate-100 p-4">
                        <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                            CV
                        </p>

                        @if($applicant && $applicant->cv_url)
                            @php
                                $cvLink = str_starts_with($applicant->cv_url, 'http')
                                    ? $applicant->cv_url
                                    : asset($applicant->cv_url);
                            @endphp

                            <a href="{{ $cvLink }}"
                               target="_blank"
                               class="inline-flex mt-2 px-4 py-2 rounded-xl bg-indigo-50 text-indigo-700 text-sm font-extrabold hover:bg-indigo-100">
                                Lihat CV
                            </a>
                        @else
                            <p class="text-sm font-bold text-rose-500 mt-1">
                                CV belum diupload
                            </p>
                        @endif
                    </div>

                </div>

                <a href="{{ route('applicant.profile.edit') }}"
                   class="mt-5 w-full inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-indigo-600 text-white text-sm font-extrabold hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition">
                    Edit Profil
                </a>

            </div>

            <div class="bg-white/90 backdrop-blur-xl rounded-[2rem] border border-slate-200 shadow-sm overflow-hidden">

                <div class="p-6 border-b border-slate-100 flex items-center justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-extrabold text-slate-950">
                            Bookmark
                        </h2>

                        <p class="text-sm text-slate-500 font-medium mt-1">
                            Lowongan yang kamu simpan.
                        </p>
                    </div>

                    <a href="{{ route('applicant.bookmarks.index') }}"
                       class="text-sm font-extrabold text-indigo-600 hover:text-indigo-700">
                        Semua
                    </a>
                </div>

                <div class="divide-y divide-slate-100">

                    @forelse($bookmarks as $bookmark)

                        <a href="{{ $bookmark->job ? route('jobs.show', $bookmark->job) : '#' }}"
                           class="block p-5 hover:bg-slate-50/80 transition">

                            <h3 class="font-extrabold text-slate-950 hover:text-indigo-600 transition">
                                {{ $bookmark->job->title ?? 'Lowongan tidak ditemukan' }}
                            </h3>

                            <p class="text-sm text-slate-500 font-semibold mt-1">
                                {{ $bookmark->job->company->name ?? '-' }}
                            </p>

                            <p class="text-xs text-slate-400 font-medium mt-2">
                                Disimpan {{ $bookmark->created_at ? $bookmark->created_at->diffForHumans() : '-' }}
                            </p>

                        </a>

                    @empty

                        <div class="p-8 text-center">
                            <p class="text-sm text-slate-500 font-semibold">
                                Belum ada bookmark.
                            </p>

                            <a href="{{ route('jobs.index') }}"
                               class="inline-flex mt-4 px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-sm font-extrabold hover:bg-slate-200">
                                Cari Lowongan
                            </a>
                        </div>

                    @endforelse

                </div>

            </div>

            <div class="bg-slate-950 text-white rounded-[2rem] shadow-sm p-6 overflow-hidden relative">

                <div class="absolute -top-20 -right-20 w-52 h-52 rounded-full bg-indigo-500/20 blur-3xl"></div>

                <div class="relative">

                    <h2 class="text-lg font-extrabold">
                        Tips CareerHub
                    </h2>

                    <p class="text-sm text-slate-300 leading-relaxed mt-2">
                        Profil yang lengkap membuat company lebih mudah menilai kesesuaianmu dengan posisi yang dibuka.
                    </p>

                    <div class="mt-5 space-y-3 text-sm font-bold text-slate-200">
                        <div class="flex gap-2">
                            <span class="text-emerald-400">✓</span>
                            <span>Upload CV terbaru</span>
                        </div>

                        <div class="flex gap-2">
                            <span class="text-emerald-400">✓</span>
                            <span>Tulis skill utama dengan jelas</span>
                        </div>

                        <div class="flex gap-2">
                            <span class="text-emerald-400">✓</span>
                            <span>Bookmark lowongan yang menarik</span>
                        </div>
                    </div>

                </div>

            </div>

        </aside>

    </section>

</div>

@endsection