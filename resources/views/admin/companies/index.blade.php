@extends('layouts.admin')

@section('title', 'Data Perusahaan')
@section('page-title', 'Data Perusahaan')

@section('content')

<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
        <div>
            <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900 tracking-tight">
                Data Perusahaan Mitra
            </h1>

            <p class="text-sm font-medium text-slate-500 mt-1">
                Kelola akun company yang mendaftar sebagai penyedia lowongan kerja di CareerHub.
            </p>
        </div>

        <a href="{{ route('home') }}"
           target="_blank"
           class="inline-flex items-center justify-center px-4 py-2.5 bg-slate-900 text-white font-bold text-sm rounded-xl hover:bg-slate-800 transition-all hover:-translate-y-0.5">
            Lihat Website
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">

        <div class="p-5 border-b border-slate-100 bg-slate-50/50 flex flex-col lg:flex-row gap-4 lg:justify-between lg:items-center">
            <div>
                <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">
                    List Akun Company
                </h2>

                <p class="text-sm text-slate-500 mt-1">
                    Data company dapat diedit dan diverifikasi melalui tombol edit.
                </p>
            </div>

            <form method="GET"
                  action="{{ route('admin.companies.index') }}"
                  class="w-full lg:w-auto flex flex-col sm:flex-row gap-3">

                <div class="relative w-full sm:w-80">
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari nama, email, website..."
                           class="w-full pl-9 pr-4 py-2.5 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 font-medium">

                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z">
                            </path>
                        </svg>
                    </div>
                </div>

                <button type="submit"
                        class="px-4 py-2.5 rounded-xl bg-slate-900 text-white text-sm font-bold hover:bg-slate-800 transition">
                    Cari
                </button>

                @if(request('search'))
                    <a href="{{ route('admin.companies.index') }}"
                       class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-bold hover:bg-slate-200 transition text-center">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">

                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-xs font-bold text-slate-400 uppercase tracking-wider">
                        <th class="py-4 px-6 w-16">
                            No
                        </th>

                        <th class="py-4 px-6">
                            Nama Perusahaan
                        </th>

                        <th class="py-4 px-6">
                            Email Akun
                        </th>

                        <th class="py-4 px-6">
                            Website / Kontak
                        </th>

                        <th class="py-4 px-6">
                            Status
                        </th>

                        <th class="py-4 px-6 text-center w-36">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 text-sm font-medium text-slate-700">
                    @forelse($companies as $company)

                        @php
                            $status = $company->verification_status ?? 'pending';

                            $statusClass = match ($status) {
                                'approved' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
                                'pending' => 'bg-amber-50 text-amber-700 border-amber-100',
                                'rejected' => 'bg-rose-50 text-rose-700 border-rose-100',
                                default => 'bg-slate-100 text-slate-700 border-slate-200',
                            };
                        @endphp

                        <tr class="hover:bg-slate-50/80 transition-colors">

                            <td class="py-4 px-6 text-slate-400">
                                @if(method_exists($companies, 'firstItem'))
                                    {{ $companies->firstItem() + $loop->index }}
                                @else
                                    {{ $loop->iteration }}
                                @endif
                            </td>

                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    @if($company->logo_url)
                                        <img src="{{ asset($company->logo_url) }}"
                                             alt="{{ $company->name }}"
                                             class="w-11 h-11 rounded-xl object-cover border border-slate-200 bg-white">
                                    @else
                                        <div class="w-11 h-11 rounded-xl bg-indigo-50 text-indigo-700 border border-indigo-100 flex items-center justify-center font-extrabold">
                                            {{ strtoupper(substr($company->name ?? 'C', 0, 1)) }}
                                        </div>
                                    @endif

                                    <div>
                                        <p class="text-slate-900 font-extrabold">
                                            {{ $company->name ?? 'Nama Perusahaan' }}
                                        </p>

                                        <p class="text-xs text-slate-400 mt-0.5">
                                            ID: {{ $company->id }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td class="py-4 px-6">
                                <p class="text-slate-700 font-bold">
                                    {{ $company->user->email ?? '-' }}
                                </p>

                                <p class="text-xs text-slate-400 mt-1">
                                    PIC: {{ $company->user->name ?? '-' }}
                                </p>
                            </td>

                            <td class="py-4 px-6">
                                <div class="text-slate-600 font-semibold">
                                    {{ $company->phone ?? '-' }}
                                </div>

                                @if($company->website)
                                    <a href="{{ $company->website }}"
                                       target="_blank"
                                       class="inline-block text-xs text-indigo-600 hover:text-indigo-700 hover:underline mt-1 font-bold">
                                        {{ $company->website }}
                                    </a>
                                @else
                                    <p class="text-xs text-slate-400 mt-1">
                                        Tidak ada website
                                    </p>
                                @endif

                                @if($company->address)
                                    <p class="text-xs text-slate-400 mt-1 line-clamp-1">
                                        {{ $company->address }}
                                    </p>
                                @endif
                            </td>

                            <td class="py-4 px-6">
                                <span class="inline-flex items-center px-3 py-1 rounded-full border text-xs font-bold {{ $statusClass }}">
                                    {{ ucfirst($status) }}
                                </span>
                            </td>

                            <td class="py-4 px-6">
                                <div class="flex items-center justify-center">
                                    <a href="{{ route('admin.companies.edit', $company) }}"
                                       class="inline-flex items-center px-3 py-1.5 bg-slate-100 hover:bg-indigo-50 text-slate-600 hover:text-indigo-600 rounded-lg text-xs font-bold transition-colors">
                                        Edit Profil
                                    </a>
                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 px-6 text-center">
                                <div class="max-w-sm mx-auto">
                                    <div class="w-14 h-14 mx-auto rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mb-4">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                            </path>
                                        </svg>
                                    </div>

                                    <p class="font-extrabold text-slate-700">
                                        Belum ada data perusahaan
                                    </p>

                                    <p class="text-sm text-slate-400 mt-1">
                                        Company yang melakukan registrasi akan tampil di halaman ini.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        @if(method_exists($companies, 'hasPages') && $companies->hasPages())
            <div class="p-5 border-t border-slate-100 bg-slate-50/30">
                {{ $companies->withQueryString()->links() }}
            </div>
        @endif

    </div>

</div>

@endsection