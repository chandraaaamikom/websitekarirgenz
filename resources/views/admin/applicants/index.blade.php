@extends('layouts.admin')

@section('title', 'Data Applicant')
@section('page-title', 'Data Applicant')

@section('content')

@php
    $applicants = $applicants ?? collect();
@endphp

<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
        <div>
            <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900 tracking-tight">
                Data Applicant
            </h1>

            <p class="text-sm font-medium text-slate-500 mt-1">
                Kelola dan pantau data pencari kerja yang terdaftar di CareerHub.
            </p>
        </div>

        <div class="rounded-2xl bg-white border border-slate-200 px-5 py-3 shadow-sm">
            <p class="text-sm font-bold text-slate-500">
                Total Applicant:
                <span class="text-slate-950">
                    @if(method_exists($applicants, 'total'))
                        {{ $applicants->total() }}
                    @else
                        {{ $applicants->count() }}
                    @endif
                </span>
            </p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">

        <div class="p-5 border-b border-slate-100 bg-slate-50/50 flex flex-col xl:flex-row gap-4 xl:justify-between xl:items-center">
            <div>
                <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">
                    Manajemen Applicant
                </h2>

                <p class="text-sm text-slate-500 mt-1">
                    Cari applicant berdasarkan nama, email, pendidikan, skill, atau nomor telepon.
                </p>
            </div>

            <form method="GET"
                  action="{{ route('admin.applicants.index') }}"
                  class="w-full xl:w-auto flex flex-col sm:flex-row gap-3">

                <div class="relative w-full sm:w-80">
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari applicant..."
                           class="w-full pl-9 pr-4 py-2.5 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 font-medium">

                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z">
                            </path>
                        </svg>
                    </div>
                </div>

                <div class="flex gap-2">
                    <button type="submit"
                            class="px-4 py-2.5 rounded-xl bg-slate-900 text-white text-sm font-bold hover:bg-slate-800 transition">
                        Filter
                    </button>

                    @if(request('search'))
                        <a href="{{ route('admin.applicants.index') }}"
                           class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-bold hover:bg-slate-200 transition">
                            Reset
                        </a>
                    @endif
                </div>

            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-xs font-bold text-slate-400 uppercase tracking-wider">
                        <th class="py-4 px-6 w-16">No</th>
                        <th class="py-4 px-6">Applicant</th>
                        <th class="py-4 px-6">Kontak</th>
                        <th class="py-4 px-6">Pendidikan</th>
                        <th class="py-4 px-6">Skill</th>
                        <th class="py-4 px-6">CV</th>
                        <th class="py-4 px-6">Aktivitas</th>
                        <th class="py-4 px-6">Terdaftar</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 text-sm font-medium text-slate-700">

                    @forelse($applicants as $applicant)

                        @php
                            $cvUrl = $applicant->cv_url;

                            if ($cvUrl) {
                                $cvLink = str_starts_with($cvUrl, 'http') ? $cvUrl : asset($cvUrl);
                            } else {
                                $cvLink = null;
                            }
                        @endphp

                        <tr class="hover:bg-slate-50/80 transition-colors">

                            <td class="py-4 px-6 text-slate-400">
                                @if(method_exists($applicants, 'firstItem'))
                                    {{ $applicants->firstItem() + $loop->index }}
                                @else
                                    {{ $loop->iteration }}
                                @endif
                            </td>

                            <td class="py-4 px-6">
                                <div class="flex items-start gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-700 border border-indigo-100 flex items-center justify-center font-extrabold shrink-0">
                                        {{ strtoupper(substr($applicant->name ?? 'A', 0, 1)) }}
                                    </div>

                                    <div>
                                        <div class="text-slate-900 font-extrabold leading-snug">
                                            {{ $applicant->name ?? '-' }}
                                        </div>

                                        <div class="text-xs text-slate-400 mt-1">
                                            {{ $applicant->user->email ?? '-' }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td class="py-4 px-6">
                                <div class="text-slate-700 font-bold">
                                    {{ $applicant->phone ?: '-' }}
                                </div>

                                <div class="text-xs text-slate-400 mt-1 max-w-xs truncate">
                                    {{ $applicant->address ?: 'Alamat belum diisi' }}
                                </div>
                            </td>

                            <td class="py-4 px-6">
                                <div class="text-slate-700 font-semibold max-w-xs">
                                    {{ $applicant->education ?: '-' }}
                                </div>
                            </td>

                            <td class="py-4 px-6">
                                <div class="max-w-xs text-slate-600 line-clamp-2">
                                    {{ $applicant->skills ?: '-' }}
                                </div>
                            </td>

                            <td class="py-4 px-6">
                                @if($cvLink)
                                    <a href="{{ $cvLink }}"
                                       target="_blank"
                                       class="inline-flex items-center px-3 py-1.5 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 rounded-lg text-xs font-bold transition-colors">
                                        Lihat CV
                                    </a>
                                @else
                                    <span class="inline-flex items-center px-3 py-1.5 bg-slate-100 text-slate-400 rounded-lg text-xs font-bold">
                                        Belum Ada
                                    </span>
                                @endif
                            </td>

                            <td class="py-4 px-6">
                                <div class="flex flex-col gap-1">
                                    <span class="text-xs font-bold text-slate-600">
                                        Lamaran: {{ $applicant->applications_count ?? 0 }}
                                    </span>

                                    <span class="text-xs font-bold text-slate-600">
                                        Bookmark: {{ $applicant->bookmarks_count ?? 0 }}
                                    </span>
                                </div>
                            </td>

                            <td class="py-4 px-6">
                                @if($applicant->created_at)
                                    <div class="text-slate-700 font-bold">
                                        {{ $applicant->created_at->format('d M Y') }}
                                    </div>

                                    <div class="text-xs text-slate-400 mt-1">
                                        {{ $applicant->created_at->diffForHumans() }}
                                    </div>
                                @else
                                    <span class="text-slate-400 text-xs font-semibold">
                                        -
                                    </span>
                                @endif
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="py-12 px-6 text-center">
                                <div class="max-w-sm mx-auto">
                                    <div class="w-14 h-14 mx-auto rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mb-4">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M17 20h5v-2a4 4 0 00-4-4h-1M9 20H4v-2a4 4 0 014-4h1m6-4a4 4 0 11-8 0 4 4 0 018 0zm6 0a4 4 0 11-8 0">
                                            </path>
                                        </svg>
                                    </div>

                                    <p class="font-extrabold text-slate-700">
                                        Tidak ada data applicant
                                    </p>

                                    <p class="text-sm text-slate-400 mt-1">
                                        Data applicant akan tampil setelah user mendaftar sebagai pencari kerja.
                                    </p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        @if(method_exists($applicants, 'hasPages') && $applicants->hasPages())
            <div class="p-5 border-t border-slate-100 bg-slate-50/30">
                {{ $applicants->withQueryString()->links() }}
            </div>
        @endif

    </div>

</div>

@endsection