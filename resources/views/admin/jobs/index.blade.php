@extends('layouts.admin')

@section('title', 'Lowongan Kerja')
@section('page-title', 'Lowongan Kerja')

@section('content')

@php
    $jobs = $jobs ?? collect();
    $categories = $categories ?? collect();
@endphp

<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
        <div>
            <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900 tracking-tight">
                Lowongan Kerja
            </h1>

            <p class="text-sm font-medium text-slate-500 mt-1">
                Kelola semua data lowongan kerja yang tampil di aplikasi CareerHub.
            </p>
        </div>

        <a href="{{ route('admin.jobs.create') }}"
           class="inline-flex items-center justify-center px-4 py-2.5 bg-indigo-600 text-white font-bold text-sm rounded-xl hover:bg-indigo-700 shadow-md shadow-indigo-600/10 transition-all hover:-translate-y-0.5">
            Tambah Lowongan
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">

        <div class="p-5 border-b border-slate-100 bg-slate-50/50 flex flex-col xl:flex-row gap-4 xl:justify-between xl:items-center">
            <div>
                <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">
                    Manajemen Lowongan
                </h2>

                <p class="text-sm text-slate-500 mt-1">
                    Cari, filter, edit, atau hapus data lowongan kerja.
                </p>
            </div>

            <form method="GET"
                  action="{{ route('admin.jobs.index') }}"
                  class="w-full xl:w-auto grid grid-cols-1 sm:grid-cols-6 gap-3">

                <div class="relative sm:col-span-2">
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari posisi, perusahaan, lokasi..."
                           class="w-full pl-9 pr-4 py-2.5 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 font-medium">

                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z">
                            </path>
                        </svg>
                    </div>
                </div>

                <select name="category"
                        class="w-full px-4 py-2.5 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 font-medium">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                <select name="employment_type"
                        class="w-full px-4 py-2.5 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 font-medium">
                    <option value="">Semua Tipe</option>
                    <option value="full-time" {{ request('employment_type') === 'full-time' ? 'selected' : '' }}>Full-time</option>
                    <option value="part-time" {{ request('employment_type') === 'part-time' ? 'selected' : '' }}>Part-time</option>
                    <option value="internship" {{ request('employment_type') === 'internship' ? 'selected' : '' }}>Internship</option>
                    <option value="freelance" {{ request('employment_type') === 'freelance' ? 'selected' : '' }}>Freelance</option>
                    <option value="contract" {{ request('employment_type') === 'contract' ? 'selected' : '' }}>Contract</option>
                </select>

                <select name="status"
                        class="w-full px-4 py-2.5 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 font-medium">
                    <option value="">Semua Status</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Closed</option>
                </select>

                <div class="flex gap-2">
                    <button type="submit"
                            class="flex-1 px-4 py-2.5 rounded-xl bg-slate-900 text-white text-sm font-bold hover:bg-slate-800 transition">
                        Filter
                    </button>

                    @if(request('search') || request('status') || request('employment_type') || request('category'))
                        <a href="{{ route('admin.jobs.index') }}"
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
                        <th class="py-4 px-6">Posisi Lowongan</th>
                        <th class="py-4 px-6">Perusahaan</th>
                        <th class="py-4 px-6">Kategori</th>
                        <th class="py-4 px-6">Tipe / Gaji</th>
                        <th class="py-4 px-6">Status</th>
                        <th class="py-4 px-6">Deadline</th>
                        <th class="py-4 px-6 text-center w-44">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 text-sm font-medium text-slate-700">
                    @forelse($jobs as $job)

                        @php
                            $statusClass = match ($job->status ?? 'active') {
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
                        @endphp

                        <tr class="hover:bg-slate-50/80 transition-colors">

                            <td class="py-4 px-6 text-slate-400">
                                @if(method_exists($jobs, 'firstItem'))
                                    {{ $jobs->firstItem() + $loop->index }}
                                @else
                                    {{ $loop->iteration }}
                                @endif
                            </td>

                            <td class="py-4 px-6">
                                <div class="flex items-start gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-700 border border-indigo-100 flex items-center justify-center font-extrabold shrink-0">
                                        {{ strtoupper(substr($job->title ?? 'L', 0, 1)) }}
                                    </div>

                                    <div>
                                        <div class="text-slate-900 font-extrabold leading-snug">
                                            {{ $job->title }}
                                        </div>

                                        <div class="text-xs text-slate-400 mt-1">
                                            {{ $job->location ?? 'Remote / On-site' }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td class="py-4 px-6">
                                <div class="text-slate-700 font-bold">
                                    {{ $job->company->name ?? 'N/A' }}
                                </div>

                                <div class="text-xs text-slate-400 mt-1">
                                    {{ $job->company->user->email ?? '-' }}
                                </div>
                            </td>

                            <td class="py-4 px-6">
                                <span class="px-3 py-1 bg-slate-100 border border-slate-200 rounded-lg text-xs font-bold text-slate-600">
                                    {{ $job->category->name ?? 'Umum' }}
                                </span>
                            </td>

                            <td class="py-4 px-6">
                                <div class="text-indigo-600 font-extrabold text-xs uppercase">
                                    {{ ucfirst($job->employment_type ?? 'Full Time') }}
                                </div>

                                <div class="text-xs text-slate-500 mt-1 font-semibold">
                                    {{ $salaryText }}
                                </div>
                            </td>

                            <td class="py-4 px-6">
                                <span class="inline-flex items-center px-3 py-1 rounded-full border text-xs font-bold {{ $statusClass }}">
                                    {{ ucfirst($job->status ?? 'Active') }}
                                </span>
                            </td>

                            <td class="py-4 px-6">
                                @if($job->deadline)
                                    <div class="text-slate-700 font-bold">
                                        {{ \Carbon\Carbon::parse($job->deadline)->format('d M Y') }}
                                    </div>

                                    <div class="text-xs text-slate-400 mt-1">
                                        {{ \Carbon\Carbon::parse($job->deadline)->diffForHumans() }}
                                    </div>
                                @else
                                    <span class="text-slate-400 text-xs font-semibold">
                                        Tidak ada deadline
                                    </span>
                                @endif
                            </td>

                            <td class="py-4 px-6">
                                <div class="flex items-center justify-center gap-2">

                                    <a href="{{ route('admin.jobs.edit', $job) }}"
                                       class="inline-flex items-center px-3 py-1.5 bg-slate-100 hover:bg-indigo-50 text-slate-600 hover:text-indigo-600 rounded-lg text-xs font-bold transition-colors">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.jobs.destroy', $job) }}"
                                          method="POST"
                                          onsubmit="return confirm('Hapus lowongan ini dari sistem?')"
                                          class="inline">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="inline-flex items-center px-3 py-1.5 bg-slate-100 hover:bg-rose-50 text-slate-600 hover:text-rose-600 rounded-lg text-xs font-bold transition-colors">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="py-12 px-6 text-center">
                                <div class="max-w-sm mx-auto">
                                    <div class="w-14 h-14 mx-auto rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mb-4">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                            </path>
                                        </svg>
                                    </div>

                                    <p class="font-extrabold text-slate-700">
                                        Tidak ada data lowongan
                                    </p>

                                    <p class="text-sm text-slate-400 mt-1">
                                        Tambahkan lowongan baru agar data pekerjaan tampil di halaman publik.
                                    </p>

                                    <a href="{{ route('admin.jobs.create') }}"
                                       class="inline-flex mt-5 px-4 py-2.5 rounded-xl bg-indigo-600 text-white text-sm font-bold hover:bg-indigo-700">
                                        Tambah Lowongan
                                    </a>
                                </div>
                            </td>
                        </tr>

                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($jobs, 'hasPages') && $jobs->hasPages())
            <div class="p-5 border-t border-slate-100 bg-slate-50/30">
                {{ $jobs->withQueryString()->links() }}
            </div>
        @endif

    </div>

</div>

@endsection