@extends('layouts.admin')

@section('title', 'Detail Applicant')
@section('page-title', 'Detail Applicant')

@section('content')

<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900">
                Detail Applicant
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Data lengkap pelamar dan aktivitas lamarannya.
            </p>
        </div>

        <a href="{{ route('admin.applicants.index') }}"
           class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-bold hover:bg-slate-200">
            Kembali
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <h2 class="text-xl font-extrabold text-slate-900">
            {{ $applicant->name }}
        </h2>

        <p class="text-slate-500 mt-1">
            {{ $applicant->user->email ?? '-' }}
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-6">
            <div class="rounded-2xl bg-slate-50 border border-slate-100 p-4">
                <p class="text-xs font-extrabold text-slate-400 uppercase">Telepon</p>
                <p class="font-bold text-slate-800 mt-1">{{ $applicant->phone ?: '-' }}</p>
            </div>

            <div class="rounded-2xl bg-slate-50 border border-slate-100 p-4">
                <p class="text-xs font-extrabold text-slate-400 uppercase">Pendidikan</p>
                <p class="font-bold text-slate-800 mt-1">{{ $applicant->education ?: '-' }}</p>
            </div>

            <div class="md:col-span-2 rounded-2xl bg-slate-50 border border-slate-100 p-4">
                <p class="text-xs font-extrabold text-slate-400 uppercase">Skill</p>
                <p class="font-bold text-slate-800 mt-1">{{ $applicant->skills ?: '-' }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100">
            <h2 class="text-xl font-extrabold text-slate-900">
                Riwayat Lamaran
            </h2>
        </div>

        <div class="divide-y divide-slate-100">
            @forelse($applicant->applications as $application)
                <div class="p-6 flex items-center justify-between">
                    <div>
                        <h3 class="font-extrabold text-slate-900">
                            {{ $application->job->title ?? '-' }}
                        </h3>
                        <p class="text-sm text-slate-500">
                            {{ $application->job->company->name ?? '-' }}
                        </p>
                    </div>

                    <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-700 text-xs font-bold">
                        {{ ucfirst($application->status ?? '-') }}
                    </span>
                </div>
            @empty
                <div class="p-10 text-center text-slate-500 font-bold">
                    Belum ada lamaran.
                </div>
            @endforelse
        </div>
    </div>

</div>

@endsection