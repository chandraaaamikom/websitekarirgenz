@extends('layouts.app')

@section('title', 'Lowongan Kerja - CareerHub')

@section('content')

@php
    $jobs = $jobs ?? collect();
    $categories = $categories ?? collect();
@endphp

<div class="min-h-screen bg-gradient-to-br from-indigo-50/70 via-white to-slate-100/80">

    <section class="relative overflow-hidden py-12 md:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="relative overflow-hidden rounded-[2.5rem] bg-white/90 backdrop-blur-xl border border-white/70 shadow-2xl shadow-slate-200/70">

                <div class="absolute -top-40 -right-40 w-[520px] h-[520px] bg-indigo-200/50 rounded-full blur-3xl"></div>
                <div class="absolute -bottom-40 -left-40 w-[520px] h-[520px] bg-blue-200/50 rounded-full blur-3xl"></div>

                <div class="relative p-8 md:p-12 lg:p-14">

                    <div class="max-w-4xl">

                        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-indigo-50 border border-indigo-100 text-indigo-700 text-xs font-extrabold uppercase tracking-wide mb-6">
                            <span class="w-2 h-2 rounded-full bg-indigo-600"></span>
                            Job Explore
                        </div>

                        <h1 class="text-4xl md:text-6xl font-extrabold text-slate-950 tracking-tight leading-tight">
                            Temukan lowongan yang cocok untuk langkah kariermu.
                        </h1>

                        <p class="text-slate-600 mt-5 text-lg md:text-xl leading-relaxed max-w-3xl">
                            Cari lowongan berdasarkan posisi, perusahaan, kategori, tipe kerja, dan urutkan sesuai kebutuhanmu.
                        </p>

                    </div>

                    <form method="GET"
                          action="{{ route('jobs.index') }}"
                          class="mt-8 bg-white rounded-[1.5rem] border border-slate-200 shadow-xl shadow-slate-200/70 p-3">

                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-3">

                            <div class="lg:col-span-4 relative">
                                <input type="text"
                                       name="search"
                                       value="{{ request('search') }}"
                                       placeholder="Cari posisi, perusahaan, lokasi..."
                                       class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-5 py-4 pl-12 text-sm font-semibold text-slate-700 placeholder:text-slate-400 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">

                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z">
                                        </path>
                                    </svg>
                                </div>
                            </div>

                            <div class="lg:col-span-2">
                                <select name="category"
                                        class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-5 py-4 text-sm font-semibold text-slate-700 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                                    <option value="">Semua Kategori</option>

                                    @foreach($categories as $category)
                                        <option value="{{ $category->slug }}" {{ request('category') === $category->slug ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="lg:col-span-2">
                                <select name="type"
                                        class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-5 py-4 text-sm font-semibold text-slate-700 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                                    <option value="">Semua Tipe</option>
                                    <option value="full-time" {{ request('type') === 'full-time' ? 'selected' : '' }}>Full-time</option>
                                    <option value="part-time" {{ request('type') === 'part-time' ? 'selected' : '' }}>Part-time</option>
                                    <option value="internship" {{ request('type') === 'internship' ? 'selected' : '' }}>Internship</option>
                                    <option value="contract" {{ request('type') === 'contract' ? 'selected' : '' }}>Contract</option>
                                    <option value="freelance" {{ request('type') === 'freelance' ? 'selected' : '' }}>Freelance</option>
                                </select>
                            </div>

                            <div class="lg:col-span-2">
                                <select name="sort"
                                        class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-5 py-4 text-sm font-semibold text-slate-700 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                                    <option value="latest" {{ request('sort', 'latest') === 'latest' ? 'selected' : '' }}>Terbaru</option>
                                    <option value="deadline" {{ request('sort') === 'deadline' ? 'selected' : '' }}>Deadline Terdekat</option>
                                    <option value="salary_high" {{ request('sort') === 'salary_high' ? 'selected' : '' }}>Gaji Tertinggi</option>
                                    <option value="salary_low" {{ request('sort') === 'salary_low' ? 'selected' : '' }}>Gaji Terendah</option>
                                </select>
                            </div>

                            <div class="lg:col-span-2 flex gap-2">
                                <button type="submit"
                                        class="flex-1 rounded-2xl bg-indigo-600 px-5 py-4 text-sm font-extrabold text-white hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition">
                                    Cari
                                </button>

                                @if(request('search') || request('category') || request('type') || request('sort'))
                                    <a href="{{ route('jobs.index') }}"
                                       class="rounded-2xl bg-slate-100 px-5 py-4 text-sm font-extrabold text-slate-700 hover:bg-slate-200 transition">
                                        Reset
                                    </a>
                                @endif
                            </div>

                        </div>

                    </form>

                </div>

            </div>

        </div>
    </section>

    <section class="pb-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-5 mb-8">
                <div>
                    <p class="text-sm font-extrabold text-indigo-600 uppercase tracking-wider">
                        Daftar Lowongan
                    </p>

                    <h2 class="text-3xl md:text-4xl font-extrabold text-slate-950 mt-2">
                        Lowongan aktif tersedia.
                    </h2>

                    <p class="text-slate-500 mt-3">
                        Menampilkan lowongan yang masih aktif dan bisa dilamar applicant.
                    </p>
                </div>

                <div class="rounded-2xl bg-white border border-slate-200 px-5 py-3 shadow-sm">
                    <p class="text-sm font-bold text-slate-500">
                        Total ditemukan:
                        <span class="text-slate-950">
                            @if(method_exists($jobs, 'total'))
                                {{ $jobs->total() }}
                            @else
                                {{ $jobs->count() }}
                            @endif
                        </span>
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

                <aside class="lg:col-span-3 space-y-5">

                    <div class="bg-white/90 backdrop-blur-xl rounded-[2rem] border border-slate-200 shadow-sm p-6">

                        <h3 class="text-lg font-extrabold text-slate-950">
                            Kategori Populer
                        </h3>

                        <p class="text-sm text-slate-500 font-medium mt-1">
                            Pilih kategori sesuai minat karier.
                        </p>

                        <div class="mt-5 space-y-2">

                            <a href="{{ route('jobs.index') }}"
                               class="flex items-center justify-between px-4 py-3 rounded-2xl text-sm font-extrabold {{ request('category') ? 'text-slate-600 hover:bg-slate-50' : 'bg-indigo-50 text-indigo-700' }}">
                                <span>Semua Kategori</span>
                            </a>

                            @foreach($categories as $category)
                                <a href="{{ route('jobs.index', array_merge(request()->except('page'), ['category' => $category->slug])) }}"
                                   class="flex items-center justify-between px-4 py-3 rounded-2xl text-sm font-extrabold {{ request('category') === $category->slug ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-50' }}">
                                    <span>{{ $category->name }}</span>

                                    @if(isset($category->jobs_count))
                                        <span class="text-xs">
                                            {{ $category->jobs_count }}
                                        </span>
                                    @endif
                                </a>
                            @endforeach

                        </div>

                    </div>

                    <div class="bg-slate-950 text-white rounded-[2rem] shadow-sm p-6 overflow-hidden relative">

                        <div class="absolute -top-20 -right-20 w-52 h-52 rounded-full bg-indigo-500/20 blur-3xl"></div>

                        <div class="relative">
                            <h3 class="text-lg font-extrabold">
                                Tips Melamar
                            </h3>

                            <p class="text-sm text-slate-300 leading-relaxed mt-2">
                                Lengkapi profil dan upload CV sebelum mengirim lamaran agar company lebih mudah menilai kamu.
                            </p>

                            @auth
                                @if(auth()->user()->role === 'applicant')
                                    <a href="{{ route('applicant.profile.edit') }}"
                                       class="mt-5 inline-flex w-full items-center justify-center px-5 py-3 rounded-2xl bg-white text-slate-950 text-sm font-extrabold hover:bg-indigo-50 transition">
                                        Lengkapi Profil
                                    </a>
                                @endif
                            @else
                                <a href="{{ route('register.applicant') }}"
                                   class="mt-5 inline-flex w-full items-center justify-center px-5 py-3 rounded-2xl bg-white text-slate-950 text-sm font-extrabold hover:bg-indigo-50 transition">
                                    Daftar Applicant
                                </a>
                            @endauth
                        </div>

                    </div>

                </aside>

                <main class="lg:col-span-9">

                    <div class="grid grid-cols-1 xl:grid-cols-2 gap-5">

                        @forelse($jobs as $job)

                            @php
                                $salaryText = 'Negotiable';

                                if ($job->salary_min && $job->salary_max) {
                                    $salaryText = 'Rp' . number_format($job->salary_min, 0, ',', '.') . ' - Rp' . number_format($job->salary_max, 0, ',', '.');
                                } elseif ($job->salary_min) {
                                    $salaryText = 'Mulai Rp' . number_format($job->salary_min, 0, ',', '.');
                                } elseif ($job->salary_max) {
                                    $salaryText = 'Sampai Rp' . number_format($job->salary_max, 0, ',', '.');
                                }

                                $deadlineText = $job->deadline
                                    ? \Carbon\Carbon::parse($job->deadline)->format('d M Y')
                                    : 'Tidak ada deadline';

                                $descriptionPreview = $job->description
                                    ? \Illuminate\Support\Str::limit(strip_tags($job->description), 120)
                                    : 'Deskripsi lowongan belum tersedia.';
                            @endphp

                            <article class="group bg-white/90 backdrop-blur-xl rounded-[2rem] border border-slate-200 shadow-sm hover:shadow-xl hover:shadow-slate-200/70 hover:border-indigo-100 transition overflow-hidden">

                                <div class="p-6">

                                    <div class="flex items-start gap-4">

                                        <div class="w-16 h-16 rounded-2xl bg-indigo-50 border border-indigo-100 flex items-center justify-center shrink-0 overflow-hidden">
                                            @if($job->company && $job->company->logo_url)
                                                <img src="{{ asset($job->company->logo_url) }}"
                                                     alt="{{ $job->company->name }}"
                                                     class="w-full h-full object-cover">
                                            @else
                                                <span class="text-2xl font-extrabold text-indigo-700">
                                                    {{ strtoupper(substr($job->company->name ?? 'C', 0, 1)) }}
                                                </span>
                                            @endif
                                        </div>

                                        <div class="flex-1 min-w-0">

                                            <div class="flex flex-wrap gap-2 mb-3">
                                                <span class="inline-flex px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-100 text-xs font-extrabold">
                                                    Active
                                                </span>

                                                <span class="inline-flex px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 border border-indigo-100 text-xs font-extrabold">
                                                    {{ $job->category->name ?? 'Umum' }}
                                                </span>
                                            </div>

                                            <a href="{{ route('jobs.show', $job) }}">
                                                <h3 class="text-xl md:text-2xl font-extrabold text-slate-950 group-hover:text-indigo-600 transition leading-snug">
                                                    {{ $job->title }}
                                                </h3>
                                            </a>

                                            <p class="text-sm text-slate-500 font-semibold mt-2">
                                                {{ $job->company->name ?? '-' }}
                                            </p>

                                        </div>

                                    </div>

                                    <p class="text-sm text-slate-600 leading-relaxed mt-5">
                                        {{ $descriptionPreview }}
                                    </p>

                                    <div class="mt-5 flex flex-wrap gap-2">

                                        <span class="inline-flex px-3 py-1.5 rounded-xl bg-slate-50 border border-slate-100 text-xs font-bold text-slate-600">
                                            📍 {{ $job->location ?? '-' }}
                                        </span>

                                        <span class="inline-flex px-3 py-1.5 rounded-xl bg-slate-50 border border-slate-100 text-xs font-bold text-slate-600">
                                            💼 {{ ucfirst($job->employment_type ?? 'Full-time') }}
                                        </span>

                                        <span class="inline-flex px-3 py-1.5 rounded-xl bg-slate-50 border border-slate-100 text-xs font-bold text-slate-600">
                                            💰 {{ $salaryText }}
                                        </span>

                                        <span class="inline-flex px-3 py-1.5 rounded-xl bg-slate-50 border border-slate-100 text-xs font-bold text-slate-600">
                                            ⏰ {{ $deadlineText }}
                                        </span>

                                    </div>

                                    <div class="mt-6 pt-6 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center gap-3">

                                        <a href="{{ route('jobs.show', $job) }}"
                                           class="flex-1 inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-indigo-600 text-white text-sm font-extrabold hover:bg-indigo-700 shadow-md shadow-indigo-200 transition">
                                            Detail Lowongan
                                        </a>

                                        @guest
                                            <a href="{{ route('login') }}"
                                               class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-slate-100 text-slate-700 text-sm font-extrabold hover:bg-slate-200 transition">
                                                Login untuk Apply
                                            </a>
                                        @else
                                            @if(auth()->user()->role === 'applicant')
                                                <form method="POST" action="{{ route('applicant.bookmarks.store', $job) }}">
                                                    @csrf

                                                    <button type="submit"
                                                            class="w-full sm:w-auto inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-slate-100 text-slate-700 text-sm font-extrabold hover:bg-slate-200 transition">
                                                        Bookmark
                                                    </button>
                                                </form>
                                            @endif
                                        @endguest

                                    </div>

                                </div>

                            </article>

                        @empty

                            <div class="xl:col-span-2 bg-white rounded-[2rem] border-2 border-dashed border-slate-200 p-12 text-center">

                                <div class="w-16 h-16 mx-auto rounded-3xl bg-slate-100 text-slate-400 flex items-center justify-center mb-5">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                </div>

                                <h3 class="text-xl font-extrabold text-slate-900">
                                    Lowongan tidak ditemukan
                                </h3>

                                <p class="text-slate-500 mt-2">
                                    Coba ubah kata kunci, kategori, tipe kerja, atau reset filter pencarian.
                                </p>

                                <a href="{{ route('jobs.index') }}"
                                   class="inline-flex mt-6 px-5 py-3 rounded-2xl bg-indigo-600 text-white text-sm font-extrabold hover:bg-indigo-700">
                                    Reset Filter
                                </a>

                            </div>

                        @endforelse

                    </div>

                    @if(method_exists($jobs, 'hasPages') && $jobs->hasPages())
                        <div class="mt-8 rounded-3xl bg-white/90 backdrop-blur-xl border border-slate-200 shadow-sm p-5">
                            {{ $jobs->withQueryString()->links() }}
                        </div>
                    @endif

                </main>

            </div>

        </div>
    </section>

</div>

@endsection