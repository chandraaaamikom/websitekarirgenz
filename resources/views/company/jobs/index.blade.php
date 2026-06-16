@extends('layouts.company')

@section('title', 'Kelola Lowongan')
@section('page-title', 'Kelola Lowongan')

@section('content')

@php
    $jobs = $jobs ?? collect();
    $categories = $categories ?? collect();

    $totalJobs = $totalJobs ?? 0;
    $activeJobs = $activeJobs ?? 0;
    $inactiveJobs = $inactiveJobs ?? 0;
    $closedJobs = $closedJobs ?? 0;
    $totalApplications = $totalApplications ?? 0;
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
                        Job Management
                    </div>

                    <h1 class="text-3xl md:text-5xl font-extrabold text-slate-950 tracking-tight leading-tight">
                        Kelola semua lowongan company kamu.
                    </h1>

                    <p class="text-slate-600 mt-4 text-lg leading-relaxed max-w-3xl">
                        Buat lowongan baru, ubah informasi posisi, pantau jumlah pelamar, dan atur status lowongan.
                    </p>

                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('company.jobs.create') }}"
                           class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-indigo-600 text-white text-sm font-extrabold hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition-all">
                            Posting Lowongan Baru
                        </a>

                        <a href="{{ route('company.applications.index') }}"
                           class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-slate-100 text-slate-700 text-sm font-extrabold hover:bg-slate-200 transition-all">
                            Review Pelamar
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
                            Jumlah seluruh applicant yang masuk dari semua lowongan company kamu.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

        <div class="rounded-3xl bg-white/90 backdrop-blur-xl border border-slate-200 shadow-sm p-6">
            <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                Total Lowongan
            </p>

            <p class="text-3xl font-extrabold text-slate-950 mt-2">
                {{ $totalJobs }}
            </p>
        </div>

        <div class="rounded-3xl bg-white/90 backdrop-blur-xl border border-slate-200 shadow-sm p-6">
            <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                Active
            </p>

            <p class="text-3xl font-extrabold text-emerald-600 mt-2">
                {{ $activeJobs }}
            </p>
        </div>

        <div class="rounded-3xl bg-white/90 backdrop-blur-xl border border-slate-200 shadow-sm p-6">
            <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                Inactive
            </p>

            <p class="text-3xl font-extrabold text-amber-600 mt-2">
                {{ $inactiveJobs }}
            </p>
        </div>

        <div class="rounded-3xl bg-white/90 backdrop-blur-xl border border-slate-200 shadow-sm p-6">
            <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                Closed
            </p>

            <p class="text-3xl font-extrabold text-rose-600 mt-2">
                {{ $closedJobs }}
            </p>
        </div>

    </section>

    <section class="bg-white/90 backdrop-blur-xl rounded-[2rem] border border-slate-200 shadow-sm overflow-hidden">

        <div class="p-6 border-b border-slate-100">

            <div class="flex flex-col xl:flex-row xl:items-center xl:justify-between gap-5">

                <div>
                    <h2 class="text-xl md:text-2xl font-extrabold text-slate-950">
                        Daftar Lowongan
                    </h2>

                    <p class="text-sm text-slate-500 font-medium mt-1">
                        Filter lowongan berdasarkan kata kunci, kategori, tipe kerja, dan status.
                    </p>
                </div>

                <form method="GET"
                      action="{{ route('company.jobs.index') }}"
                      class="grid grid-cols-1 sm:grid-cols-6 gap-3 w-full xl:w-auto">

                    <div class="relative sm:col-span-2">
                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Cari posisi, lokasi, requirement..."
                               class="w-full pl-9 pr-4 py-2.5 text-sm bg-white border border-slate-200 rounded-2xl focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 font-semibold">

                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z">
                                </path>
                            </svg>
                        </div>
                    </div>

                    <select name="category"
                            class="w-full px-4 py-2.5 text-sm bg-white border border-slate-200 rounded-2xl focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 font-semibold">
                        <option value="">Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->slug }}" {{ request('category') === $category->slug ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>

                    <select name="type"
                            class="w-full px-4 py-2.5 text-sm bg-white border border-slate-200 rounded-2xl focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 font-semibold">
                        <option value="">Tipe</option>
                        <option value="full-time" {{ request('type') === 'full-time' ? 'selected' : '' }}>Full-time</option>
                        <option value="part-time" {{ request('type') === 'part-time' ? 'selected' : '' }}>Part-time</option>
                        <option value="internship" {{ request('type') === 'internship' ? 'selected' : '' }}>Internship</option>
                        <option value="contract" {{ request('type') === 'contract' ? 'selected' : '' }}>Contract</option>
                        <option value="freelance" {{ request('type') === 'freelance' ? 'selected' : '' }}>Freelance</option>
                    </select>

                    <select name="status"
                            class="w-full px-4 py-2.5 text-sm bg-white border border-slate-200 rounded-2xl focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 font-semibold">
                        <option value="">Status</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                        <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Closed</option>
                    </select>

                    <div class="flex gap-2">
                        <button type="submit"
                                class="flex-1 px-4 py-2.5 rounded-2xl bg-slate-900 text-white text-sm font-extrabold hover:bg-slate-800 transition">
                            Filter
                        </button>

                        @if(request('search') || request('category') || request('type') || request('status'))
                            <a href="{{ route('company.jobs.index') }}"
                               class="px-4 py-2.5 rounded-2xl bg-slate-100 text-slate-700 text-sm font-extrabold hover:bg-slate-200 transition">
                                Reset
                            </a>
                        @endif
                    </div>

                </form>

            </div>

        </div>

        <div class="divide-y divide-slate-100">

            @forelse($jobs as $job)

                @php
                    $status = $job->status ?? 'active';

                    $statusClass = match ($status) {
                        'active' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
                        'inactive' => 'bg-amber-50 text-amber-700 border-amber-100',
                        'closed' => 'bg-rose-50 text-rose-700 border-rose-100',
                        default => 'bg-slate-50 text-slate-700 border-slate-200',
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

                <div class="p-6 md:p-7 hover:bg-slate-50/60 transition">

                    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">

                        <div class="xl:col-span-5">

                            <div class="flex items-start gap-4">

                                <div class="w-14 h-14 rounded-2xl bg-indigo-50 border border-indigo-100 flex items-center justify-center shrink-0">
                                    <span class="font-extrabold text-indigo-700 text-lg">
                                        {{ strtoupper(substr($job->title ?? 'L', 0, 1)) }}
                                    </span>
                                </div>

                                <div>
                                    <div class="flex flex-wrap gap-2 mb-3">
                                        <span class="inline-flex items-center px-3 py-1 rounded-full border text-xs font-extrabold {{ $statusClass }}">
                                            {{ ucfirst($status) }}
                                        </span>

                                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 border border-indigo-100 text-xs font-extrabold">
                                            {{ $job->category->name ?? 'Umum' }}
                                        </span>
                                    </div>

                                    <a href="{{ route('jobs.show', $job) }}" target="_blank">
                                        <h3 class="text-xl md:text-2xl font-extrabold text-slate-950 hover:text-indigo-600 transition leading-snug">
                                            {{ $job->title }}
                                        </h3>
                                    </a>

                                    <p class="text-sm text-slate-500 font-semibold mt-2">
                                        Diposting {{ $job->created_at ? $job->created_at->diffForHumans() : '-' }}
                                    </p>
                                </div>

                            </div>

                        </div>

                        <div class="xl:col-span-4">

                            <div class="rounded-3xl bg-slate-50 border border-slate-100 p-5">

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">

                                    <div>
                                        <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                                            Lokasi
                                        </p>

                                        <p class="font-bold text-slate-700 mt-1">
                                            {{ $job->location ?? '-' }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                                            Tipe Kerja
                                        </p>

                                        <p class="font-bold text-slate-700 mt-1">
                                            {{ ucfirst($job->employment_type ?? '-') }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                                            Gaji
                                        </p>

                                        <p class="font-bold text-slate-700 mt-1">
                                            {{ $salaryText }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                                            Deadline
                                        </p>

                                        <p class="font-bold text-slate-700 mt-1">
                                            @if($job->deadline)
                                                {{ \Carbon\Carbon::parse($job->deadline)->format('d M Y') }}
                                            @else
                                                -
                                            @endif
                                        </p>
                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="xl:col-span-3">

                            <div class="rounded-3xl bg-white border border-slate-200 p-5">

                                <div class="flex items-center justify-between gap-4 mb-4">
                                    <div>
                                        <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                                            Pelamar
                                        </p>

                                        <p class="text-3xl font-extrabold text-slate-950 mt-1">
                                            {{ $job->applications_count ?? 0 }}
                                        </p>
                                    </div>

                                    <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-700 flex items-center justify-center">
                                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M17 20h5v-2a4 4 0 00-4-4h-1M9 20H4v-2a4 4 0 014-4h1m6-4a4 4 0 11-8 0 4 4 0 018 0zm6 0a4 4 0 11-8 0">
                                            </path>
                                        </svg>
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 gap-2">

                                    <a href="{{ route('jobs.show', $job) }}"
                                       target="_blank"
                                       class="inline-flex items-center justify-center px-4 py-2.5 rounded-2xl bg-slate-100 text-slate-700 text-sm font-extrabold hover:bg-slate-200 transition">
                                        Lihat Public
                                    </a>

                                    <a href="{{ route('company.jobs.edit', $job) }}"
                                       class="inline-flex items-center justify-center px-4 py-2.5 rounded-2xl bg-indigo-600 text-white text-sm font-extrabold hover:bg-indigo-700 shadow-md shadow-indigo-200 transition">
                                        Edit
                                    </a>

                                    <form method="POST"
                                          action="{{ route('company.jobs.destroy', $job) }}"
                                          onsubmit="return confirm('Hapus lowongan ini? Data lamaran terkait bisa ikut terdampak.')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="w-full inline-flex items-center justify-center px-4 py-2.5 rounded-2xl bg-rose-50 text-rose-700 text-sm font-extrabold hover:bg-rose-100 transition">
                                            Hapus
                                        </button>
                                    </form>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            @empty

                <div class="p-12 text-center">

                    <div class="w-16 h-16 mx-auto rounded-3xl bg-slate-100 text-slate-400 flex items-center justify-center mb-5">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                            </path>
                        </svg>
                    </div>

                    <h3 class="text-xl font-extrabold text-slate-900">
                        Belum ada lowongan
                    </h3>

                    <p class="text-slate-500 mt-2">
                        Mulai posting lowongan pertama agar applicant bisa melamar ke company kamu.
                    </p>

                    <a href="{{ route('company.jobs.create') }}"
                       class="inline-flex mt-6 px-5 py-3 rounded-2xl bg-indigo-600 text-white text-sm font-extrabold hover:bg-indigo-700">
                        Posting Lowongan
                    </a>

                </div>

            @endforelse

        </div>

        @if(method_exists($jobs, 'hasPages') && $jobs->hasPages())
            <div class="p-6 border-t border-slate-100 bg-slate-50/40">
                {{ $jobs->withQueryString()->links() }}
            </div>
        @endif

    </section>

</div>

@endsection