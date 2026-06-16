@extends('layouts.applicant')

@section('title', 'Detail Lamaran - CareerHub')
@section('page-title', 'Detail Lamaran')

@section('content')

@php
    $status = strtolower($application->status ?? 'submitted');

    $statusClass = match ($status) {
        'submitted' => 'bg-slate-100 text-slate-700',
        'reviewed' => 'bg-indigo-50 text-indigo-700',
        'interview' => 'bg-yellow-50 text-yellow-700',
        'accepted' => 'bg-green-50 text-green-700',
        'rejected' => 'bg-red-50 text-red-700',
        default => 'bg-slate-100 text-slate-700',
    };

    $cvUrl = $application->applicant->cv_url ?? null;

    if ($cvUrl) {
        $cvLink = str_starts_with($cvUrl, 'http') ? $cvUrl : asset($cvUrl);
    } else {
        $cvLink = null;
    }
@endphp

<div class="max-w-5xl">

    <div class="bg-white rounded-3xl shadow p-8">

        <a href="{{ route('applicant.applications.index') }}"
           class="text-indigo-600 font-bold">
            ← Kembali ke Lamaran Saya
        </a>

        <div class="mt-6 flex flex-col md:flex-row md:items-start md:justify-between gap-5">

            <div>
                <span class="inline-flex px-4 py-2 rounded-full text-sm font-black {{ $statusClass }}">
                    {{ ucfirst($status) }}
                </span>

                <h2 class="text-4xl font-black text-slate-900 mt-5">
                    {{ $application->job->title ?? 'Lowongan tidak ditemukan' }}
                </h2>

                <p class="text-slate-500 mt-2">
                    {{ $application->job->company->name ?? '-' }}
                    •
                    {{ $application->job->location ?? '-' }}
                </p>
            </div>

            @if($application->job)
                <a href="{{ route('jobs.show', $application->job) }}"
                   class="px-5 py-3 rounded-2xl bg-indigo-600 text-white font-black">
                    Lihat Lowongan
                </a>
            @endif

        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mt-8">

            <div class="rounded-3xl bg-slate-50 p-5">
                <p class="text-sm text-slate-500">Kategori</p>

                <p class="font-black text-slate-900 mt-1">
                    {{ $application->job->category->name ?? '-' }}
                </p>
            </div>

            <div class="rounded-3xl bg-slate-50 p-5">
                <p class="text-sm text-slate-500">Tipe Kerja</p>

                <p class="font-black text-slate-900 mt-1">
                    {{ ucfirst($application->job->employment_type ?? '-') }}
                </p>
            </div>

            <div class="rounded-3xl bg-slate-50 p-5">
                <p class="text-sm text-slate-500">Tanggal Melamar</p>

                <p class="font-black text-slate-900 mt-1">
                    {{ $application->created_at ? $application->created_at->format('d M Y') : '-' }}
                </p>
            </div>

        </div>

        <div class="mt-10">
            <h3 class="text-2xl font-black text-slate-900">
                Cover Letter
            </h3>

            <div class="mt-4 rounded-3xl bg-slate-50 p-6 text-slate-600 leading-relaxed whitespace-pre-line">
                {{ $application->cover_letter ?: '-' }}
            </div>
        </div>

        <div class="mt-10">
            <h3 class="text-2xl font-black text-slate-900">
                Profil Applicant
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mt-5">

                <div class="rounded-3xl bg-slate-50 p-5">
                    <p class="text-sm text-slate-500">Nama</p>

                    <p class="font-black text-slate-900 mt-1">
                        {{ $application->applicant->name ?? '-' }}
                    </p>
                </div>

                <div class="rounded-3xl bg-slate-50 p-5">
                    <p class="text-sm text-slate-500">Email</p>

                    <p class="font-black text-slate-900 mt-1">
                        {{ $application->applicant->user->email ?? '-' }}
                    </p>
                </div>

                <div class="rounded-3xl bg-slate-50 p-5">
                    <p class="text-sm text-slate-500">Pendidikan</p>

                    <p class="font-black text-slate-900 mt-1">
                        {{ $application->applicant->education ?? '-' }}
                    </p>
                </div>

                <div class="rounded-3xl bg-slate-50 p-5">
                    <p class="text-sm text-slate-500">CV</p>

                    @if($cvLink)
                        <a href="{{ $cvLink }}"
                           target="_blank"
                           class="font-black text-indigo-600 mt-1 inline-block">
                            Lihat CV
                        </a>
                    @else
                        <p class="font-black text-slate-900 mt-1">
                            -
                        </p>
                    @endif
                </div>

            </div>
        </div>

    </div>

</div>

@endsection