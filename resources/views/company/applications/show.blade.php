@extends('layouts.company')

@section('title', 'Detail Lamaran')
@section('page-title', 'Detail Lamaran')

@section('content')

@php
    $status = strtolower($application->status ?? 'submitted');

    $badgeClass = match ($status) {
        'submitted' => 'bg-slate-100 text-slate-700 border-slate-200',
        'reviewed' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
        'interview' => 'bg-blue-50 text-blue-700 border-blue-200',
        'accepted' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'rejected' => 'bg-rose-50 text-rose-700 border-rose-200',
        default => 'bg-slate-100 text-slate-700 border-slate-200',
    };

    $cvUrl = $application->applicant->cv_url ?? null;

    if ($cvUrl) {
        $cvLink = str_starts_with($cvUrl, 'http') ? $cvUrl : asset($cvUrl);
    } else {
        $cvLink = null;
    }
@endphp

<div class="space-y-6">

    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <a href="{{ route('company.applications.index') }}"
               class="inline-flex items-center text-sm font-extrabold text-indigo-600 hover:text-indigo-700 mb-3">
                ← Kembali ke Lamaran Masuk
            </a>

            <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900">
                Detail Lamaran
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Detail kandidat, lowongan, CV, cover letter, dan status seleksi.
            </p>
        </div>

        <span class="inline-flex w-fit items-center px-4 py-2 rounded-full border text-xs font-extrabold uppercase tracking-wide {{ $badgeClass }}">
            {{ ucfirst($status) }}
        </span>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">

        <section class="xl:col-span-2 space-y-6">

            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-slate-100">
                    <h2 class="text-xl font-extrabold text-slate-900">
                        Data Applicant
                    </h2>
                </div>

                <div class="p-6">
                    <div class="flex items-start gap-4">
                        <div class="w-16 h-16 rounded-2xl bg-indigo-50 border border-indigo-100 flex items-center justify-center shrink-0">
                            <span class="text-2xl font-extrabold text-indigo-700">
                                {{ strtoupper(substr($application->applicant->name ?? 'A', 0, 1)) }}
                            </span>
                        </div>

                        <div>
                            <h3 class="text-2xl font-extrabold text-slate-950">
                                {{ $application->applicant->name ?? '-' }}
                            </h3>

                            <p class="text-sm text-slate-500 font-semibold mt-1">
                                {{ $application->applicant->user->email ?? '-' }}
                            </p>

                            <p class="text-sm text-slate-500 font-semibold mt-1">
                                {{ $application->applicant->phone ?? '-' }}
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6">
                        <div class="rounded-2xl bg-slate-50 border border-slate-100 p-4">
                            <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                                Pendidikan
                            </p>

                            <p class="font-bold text-slate-800 mt-1">
                                {{ $application->applicant->education ?: '-' }}
                            </p>
                        </div>

                        <div class="rounded-2xl bg-slate-50 border border-slate-100 p-4">
                            <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                                CV
                            </p>

                            @if($cvLink)
                                <a href="{{ $cvLink }}"
                                   target="_blank"
                                   class="inline-flex mt-2 text-sm font-extrabold text-indigo-600 hover:text-indigo-700">
                                    Lihat CV
                                </a>
                            @else
                                <p class="font-bold text-slate-800 mt-1">
                                    CV belum tersedia
                                </p>
                            @endif
                        </div>

                        <div class="md:col-span-2 rounded-2xl bg-slate-50 border border-slate-100 p-4">
                            <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                                Skills
                            </p>

                            <p class="font-bold text-slate-800 mt-1 whitespace-pre-line">
                                {{ $application->applicant->skills ?: '-' }}
                            </p>
                        </div>

                        <div class="md:col-span-2 rounded-2xl bg-slate-50 border border-slate-100 p-4">
                            <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                                Experience
                            </p>

                            <p class="font-bold text-slate-800 mt-1 whitespace-pre-line">
                                {{ $application->applicant->experience ?: '-' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-slate-100">
                    <h2 class="text-xl font-extrabold text-slate-900">
                        Cover Letter
                    </h2>
                </div>

                <div class="p-6">
                    <div class="rounded-2xl bg-slate-50 border border-slate-100 p-5 text-slate-700 leading-relaxed whitespace-pre-line">
                        {{ $application->cover_letter ?: 'Tidak ada cover letter.' }}
                    </div>
                </div>
            </div>

        </section>

        <aside class="space-y-6">

            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-slate-100">
                    <h2 class="text-xl font-extrabold text-slate-900">
                        Lowongan Dilamar
                    </h2>
                </div>

                <div class="p-6 space-y-4">
                    <div>
                        <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                            Posisi
                        </p>

                        <h3 class="text-lg font-extrabold text-slate-950 mt-1">
                            {{ $application->job->title ?? '-' }}
                        </h3>
                    </div>

                    <div>
                        <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                            Kategori
                        </p>

                        <p class="font-bold text-slate-700 mt-1">
                            {{ $application->job->category->name ?? '-' }}
                        </p>
                    </div>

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
                            Tipe Kerja
                        </p>

                        <p class="font-bold text-slate-700 mt-1">
                            {{ ucfirst($application->job->employment_type ?? '-') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                            Tanggal Lamar
                        </p>

                        <p class="font-bold text-slate-700 mt-1">
                            {{ $application->created_at ? $application->created_at->format('d M Y H:i') : '-' }}
                        </p>
                    </div>

                    @if($application->job)
                        <a href="{{ route('jobs.show', $application->job) }}"
                           target="_blank"
                           class="inline-flex w-full items-center justify-center px-4 py-3 rounded-2xl bg-slate-100 text-slate-700 text-sm font-extrabold hover:bg-slate-200 transition">
                            Lihat Lowongan
                        </a>
                    @endif
                </div>
            </div>

            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="p-6 border-b border-slate-100">
                    <h2 class="text-xl font-extrabold text-slate-900">
                        Update Status
                    </h2>
                </div>

                <form method="POST"
                      action="{{ route('company.applications.update', $application) }}"
                      class="p-6 space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">
                            Status Lamaran
                        </label>

                        <select name="status"
                                class="w-full px-4 py-3 text-sm bg-white border border-slate-200 rounded-2xl focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 font-bold">
                            <option value="submitted" {{ $status === 'submitted' ? 'selected' : '' }}>Submitted</option>
                            <option value="reviewed" {{ $status === 'reviewed' ? 'selected' : '' }}>Reviewed</option>
                            <option value="interview" {{ $status === 'interview' ? 'selected' : '' }}>Interview</option>
                            <option value="accepted" {{ $status === 'accepted' ? 'selected' : '' }}>Accepted</option>
                            <option value="rejected" {{ $status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                        </select>
                    </div>

                    <button type="submit"
                            class="w-full inline-flex items-center justify-center px-4 py-3 rounded-2xl bg-indigo-600 text-white text-sm font-extrabold hover:bg-indigo-700 shadow-md shadow-indigo-200 transition">
                        Simpan Status
                    </button>
                </form>
            </div>

        </aside>

    </div>

</div>

@endsection