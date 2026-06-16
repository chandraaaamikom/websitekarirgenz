@extends('layouts.company')

@section('title', 'Review Pelamar')
@section('page-title', 'Review Pelamar')

@section('content')

@php
    $applications = $applications ?? collect();
    $jobs = $jobs ?? collect();

    $totalApplications = $totalApplications ?? 0;
    $submittedApplications = $submittedApplications ?? 0;
    $reviewedApplications = $reviewedApplications ?? 0;
    $interviewApplications = $interviewApplications ?? 0;
    $acceptedApplications = $acceptedApplications ?? 0;
    $rejectedApplications = $rejectedApplications ?? 0;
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
                        Candidate Pipeline
                    </div>

                    <h1 class="text-3xl md:text-5xl font-extrabold text-slate-950 tracking-tight leading-tight">
                        Review pelamar yang masuk ke lowongan company.
                    </h1>

                    <p class="text-slate-600 mt-4 text-lg leading-relaxed max-w-3xl">
                        Lihat profil kandidat, cek CV, baca cover letter, lalu ubah status seleksi sesuai proses rekrutmen.
                    </p>

                    <div class="mt-6 flex flex-wrap gap-3">

                        <a href="{{ route('company.jobs.index') }}"
                           class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-indigo-600 text-white text-sm font-extrabold hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition-all">
                            Kelola Lowongan
                        </a>

                        <a href="{{ route('company.jobs.create') }}"
                           class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-slate-100 text-slate-700 text-sm font-extrabold hover:bg-slate-200 transition-all">
                            Posting Lowongan
                        </a>

                        <a href="{{ route('company.applications.export.excel') }}"
                           class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-emerald-600 text-white text-sm font-extrabold hover:bg-emerald-700 shadow-lg shadow-emerald-200 transition-all">
                            Download Excel
                        </a>

                        <a href="{{ route('company.applications.print.pdf') }}"
                           target="_blank"
                           class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-slate-950 text-white text-sm font-extrabold hover:bg-slate-800 shadow-lg shadow-slate-200 transition-all">
                            Print PDF
                        </a>

                    </div>

                </div>

                <div class="lg:col-span-4">

                    <div class="rounded-3xl bg-slate-950 text-white p-6 shadow-xl shadow-slate-300/50">

                        <p class="text-xs font-bold text-slate-300 uppercase tracking-wider">
                            Total Pelamar
                        </p>

                        <p class="text-5xl font-extrabold mt-3">
                            {{ $totalApplications }}
                        </p>

                        <p class="text-sm text-slate-300 mt-4 leading-relaxed">
                            Jumlah seluruh lamaran yang masuk ke lowongan company kamu.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-5">

        <div class="rounded-3xl bg-white/90 backdrop-blur-xl border border-slate-200 shadow-sm p-6">
            <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                Submitted
            </p>

            <p class="text-3xl font-extrabold text-slate-950 mt-2">
                {{ $submittedApplications }}
            </p>
        </div>

        <div class="rounded-3xl bg-white/90 backdrop-blur-xl border border-slate-200 shadow-sm p-6">
            <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                Reviewed
            </p>

            <p class="text-3xl font-extrabold text-indigo-600 mt-2">
                {{ $reviewedApplications }}
            </p>
        </div>

        <div class="rounded-3xl bg-white/90 backdrop-blur-xl border border-slate-200 shadow-sm p-6">
            <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                Interview
            </p>

            <p class="text-3xl font-extrabold text-blue-600 mt-2">
                {{ $interviewApplications }}
            </p>
        </div>

        <div class="rounded-3xl bg-white/90 backdrop-blur-xl border border-slate-200 shadow-sm p-6">
            <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                Accepted
            </p>

            <p class="text-3xl font-extrabold text-emerald-600 mt-2">
                {{ $acceptedApplications }}
            </p>
        </div>

        <div class="rounded-3xl bg-white/90 backdrop-blur-xl border border-slate-200 shadow-sm p-6">
            <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                Rejected
            </p>

            <p class="text-3xl font-extrabold text-rose-600 mt-2">
                {{ $rejectedApplications }}
            </p>
        </div>

    </section>

    <section class="bg-white/90 backdrop-blur-xl rounded-[2rem] border border-slate-200 shadow-sm overflow-hidden">

        <div class="p-6 border-b border-slate-100">

            <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-5">

                <div>
                    <h2 class="text-xl md:text-2xl font-extrabold text-slate-950">
                        Daftar Kandidat
                    </h2>

                    <p class="text-sm text-slate-500 font-medium mt-1">
                        Filter kandidat berdasarkan status, lowongan, atau kata kunci tertentu.
                    </p>

                    <div class="mt-4 flex flex-wrap gap-2">

                        <a href="{{ route('company.applications.export.excel') }}"
                           class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-bold hover:bg-emerald-700 transition">
                            Download Excel
                        </a>

                        <a href="{{ route('company.applications.print.pdf') }}"
                           target="_blank"
                           class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-slate-900 text-white text-sm font-bold hover:bg-slate-800 transition">
                            Print PDF
                        </a>

                    </div>
                </div>

                <form method="GET"
                      action="{{ route('company.applications.index') }}"
                      class="grid grid-cols-1 sm:grid-cols-5 gap-3 w-full xl:w-auto">

                    <div class="relative sm:col-span-2">
                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Cari kandidat, skill, posisi..."
                               class="w-full pl-9 pr-4 py-2.5 text-sm bg-white border border-slate-200 rounded-2xl focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 font-semibold">

                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z">
                                </path>
                            </svg>
                        </div>
                    </div>

                    <select name="status"
                            class="w-full px-4 py-2.5 text-sm bg-white border border-slate-200 rounded-2xl focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 font-semibold">
                        <option value="">Semua Status</option>
                        <option value="submitted" {{ request('status') === 'submitted' ? 'selected' : '' }}>Submitted</option>
                        <option value="reviewed" {{ request('status') === 'reviewed' ? 'selected' : '' }}>Reviewed</option>
                        <option value="interview" {{ request('status') === 'interview' ? 'selected' : '' }}>Interview</option>
                        <option value="accepted" {{ request('status') === 'accepted' ? 'selected' : '' }}>Accepted</option>
                        <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>

                    <select name="job_id"
                            class="w-full px-4 py-2.5 text-sm bg-white border border-slate-200 rounded-2xl focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 font-semibold">
                        <option value="">Semua Lowongan</option>

                        @foreach($jobs as $job)
                            <option value="{{ $job->id }}" {{ request('job_id') == $job->id ? 'selected' : '' }}>
                                {{ $job->title }}
                            </option>
                        @endforeach
                    </select>

                    <div class="flex gap-2">
                        <button type="submit"
                                class="flex-1 px-4 py-2.5 rounded-2xl bg-slate-900 text-white text-sm font-extrabold hover:bg-slate-800 transition">
                            Filter
                        </button>

                        @if(request('search') || request('status') || request('job_id'))
                            <a href="{{ route('company.applications.index') }}"
                               class="px-4 py-2.5 rounded-2xl bg-slate-100 text-slate-700 text-sm font-extrabold hover:bg-slate-200 transition">
                                Reset
                            </a>
                        @endif
                    </div>

                </form>

            </div>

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

                    $cvUrl = $application->applicant->cv_url ?? null;

                    if ($cvUrl) {
                        $cvLink = str_starts_with($cvUrl, 'http') ? $cvUrl : asset($cvUrl);
                    } else {
                        $cvLink = null;
                    }
                @endphp

                <div class="p-6 md:p-7 hover:bg-slate-50/60 transition">

                    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">

                        <div class="xl:col-span-4">

                            <div class="flex items-start gap-4">

                                <div class="w-14 h-14 rounded-2xl bg-indigo-50 border border-indigo-100 flex items-center justify-center shrink-0">
                                    <span class="font-extrabold text-indigo-700 text-lg">
                                        {{ strtoupper(substr($application->applicant->name ?? 'A', 0, 1)) }}
                                    </span>
                                </div>

                                <div>
                                    <h3 class="text-xl font-extrabold text-slate-950 leading-snug">
                                        {{ $application->applicant->name ?? 'Applicant' }}
                                    </h3>

                                    <p class="text-sm text-slate-500 font-semibold mt-1">
                                        {{ $application->applicant->user->email ?? '-' }}
                                    </p>

                                    <p class="text-sm text-slate-500 font-semibold mt-1">
                                        {{ $application->applicant->phone ?? '-' }}
                                    </p>

                                    <div class="mt-3">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full border text-xs font-extrabold uppercase tracking-wide {{ $badgeClass }}">
                                            {{ ucfirst($status) }}
                                        </span>
                                    </div>
                                </div>

                            </div>

                        </div>

                        <div class="xl:col-span-4">

                            <div class="rounded-3xl bg-slate-50 border border-slate-100 p-5 h-full">

                                <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                                    Lowongan Dilamar
                                </p>

                                @if($application->job)
                                    <a href="{{ route('jobs.show', $application->job) }}"
                                       target="_blank">
                                        <h3 class="font-extrabold text-slate-950 hover:text-indigo-600 transition mt-2 leading-snug">
                                            {{ $application->job->title }}
                                        </h3>
                                    </a>
                                @else
                                    <h3 class="font-extrabold text-slate-950 mt-2 leading-snug">
                                        Lowongan tidak ditemukan
                                    </h3>
                                @endif

                                <p class="text-sm text-slate-500 font-semibold mt-2">
                                    {{ $application->job->category->name ?? 'Umum' }}
                                </p>

                                <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">

                                    <div>
                                        <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                                            Lokasi
                                        </p>

                                        <p class="font-bold text-slate-700 mt-1">
                                            {{ $application->job->location ?? '-' }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                                            Tipe
                                        </p>

                                        <p class="font-bold text-slate-700 mt-1">
                                            {{ ucfirst($application->job->employment_type ?? '-') }}
                                        </p>
                                    </div>

                                </div>

                                <p class="text-xs text-slate-400 font-semibold mt-4">
                                    Dilamar {{ $application->created_at ? $application->created_at->diffForHumans() : '-' }}
                                </p>

                            </div>

                        </div>

                        <div class="xl:col-span-4">

                            <div class="rounded-3xl bg-white border border-slate-200 p-5 h-full">

                                <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider mb-4">
                                    Profil Kandidat
                                </p>

                                <div class="space-y-4">

                                    <div>
                                        <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                                            Pendidikan
                                        </p>

                                        <p class="text-sm font-bold text-slate-700 mt-1">
                                            {{ $application->applicant->education ?: '-' }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                                            Skills
                                        </p>

                                        <p class="text-sm font-bold text-slate-700 mt-1 line-clamp-2">
                                            {{ $application->applicant->skills ?: '-' }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                                            Experience
                                        </p>

                                        <p class="text-sm font-bold text-slate-700 mt-1 line-clamp-2">
                                            {{ $application->applicant->experience ?: '-' }}
                                        </p>
                                    </div>

                                    @if($application->cover_letter)
                                        <div class="pt-4 border-t border-slate-100">
                                            <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                                                Cover Letter
                                            </p>

                                            <p class="text-sm text-slate-600 leading-relaxed mt-2 line-clamp-3">
                                                {{ $application->cover_letter }}
                                            </p>
                                        </div>
                                    @endif

                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="mt-6 pt-6 border-t border-slate-100 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

                        <div class="flex flex-wrap gap-3">

                            @if($cvLink)
                                <a href="{{ $cvLink }}"
                                   target="_blank"
                                   class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-indigo-50 text-indigo-700 text-sm font-extrabold hover:bg-indigo-100 transition">
                                    Lihat CV
                                </a>
                            @else
                                <span class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-slate-100 text-slate-400 text-sm font-extrabold">
                                    CV Tidak Ada
                                </span>
                            @endif

                            @if($application->job)
                                <a href="{{ route('jobs.show', $application->job) }}"
                                   target="_blank"
                                   class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-slate-100 text-slate-700 text-sm font-extrabold hover:bg-slate-200 transition">
                                    Detail Lowongan
                                </a>
                            @endif

                            <a href="{{ route('company.applications.show', $application) }}"
                               class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-slate-950 text-white text-sm font-extrabold hover:bg-slate-800 transition">
                                Detail Lamaran
                            </a>

                        </div>

                        <form method="POST"
                              action="{{ route('company.applications.update', $application) }}"
                              class="flex flex-col sm:flex-row gap-3">

                            @csrf
                            @method('PUT')

                            <select name="status"
                                    class="px-4 py-3 text-sm bg-white border border-slate-200 rounded-2xl focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 font-bold">
                                <option value="submitted" {{ $status === 'submitted' ? 'selected' : '' }}>Submitted</option>
                                <option value="reviewed" {{ $status === 'reviewed' ? 'selected' : '' }}>Reviewed</option>
                                <option value="interview" {{ $status === 'interview' ? 'selected' : '' }}>Interview</option>
                                <option value="accepted" {{ $status === 'accepted' ? 'selected' : '' }}>Accepted</option>
                                <option value="rejected" {{ $status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>

                            <button type="submit"
                                    class="px-5 py-3 rounded-2xl bg-indigo-600 text-white text-sm font-extrabold hover:bg-indigo-700 shadow-md shadow-indigo-200 transition">
                                Update Status
                            </button>

                        </form>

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

                    <h3 class="text-xl font-extrabold text-slate-900">
                        Belum ada pelamar
                    </h3>

                    <p class="text-slate-500 mt-2">
                        Pelamar akan tampil setelah applicant mengirim lamaran ke lowongan company kamu.
                    </p>

                    <a href="{{ route('company.jobs.create') }}"
                       class="inline-flex mt-6 px-5 py-3 rounded-2xl bg-indigo-600 text-white text-sm font-extrabold hover:bg-indigo-700">
                        Posting Lowongan
                    </a>

                </div>

            @endforelse

        </div>

        @if(method_exists($applications, 'hasPages') && $applications->hasPages())
            <div class="p-6 border-t border-slate-100 bg-slate-50/40">
                {{ $applications->withQueryString()->links() }}
            </div>
        @endif

    </section>

</div>

@endsection