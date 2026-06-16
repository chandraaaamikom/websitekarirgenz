@extends('layouts.applicant')

@section('title', 'Bookmark Lowongan')
@section('page-title', 'Bookmark Lowongan')

@section('content')

@php
    $bookmarks = $bookmarks ?? collect();
    $recommendedJobs = $recommendedJobs ?? collect();

    $totalBookmarks = $totalBookmarks ?? 0;
    $activeBookmarks = $activeBookmarks ?? 0;
    $closedBookmarks = $closedBookmarks ?? 0;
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
                        Saved Jobs
                    </div>

                    <h1 class="text-3xl md:text-5xl font-extrabold text-slate-950 tracking-tight leading-tight">
                        Lowongan yang kamu simpan.
                    </h1>

                    <p class="text-slate-600 mt-4 text-lg leading-relaxed max-w-3xl">
                        Simpan lowongan yang menarik, bandingkan peluangnya, lalu lamar ketika profil dan CV kamu sudah siap.
                    </p>

                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('jobs.index') }}"
                           class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-indigo-600 text-white text-sm font-extrabold hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition-all">
                            Cari Lowongan
                        </a>

                        <a href="{{ route('applicant.applications.index') }}"
                           class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-slate-100 text-slate-700 text-sm font-extrabold hover:bg-slate-200 transition-all">
                            Lamaran Saya
                        </a>
                    </div>

                </div>

                <div class="lg:col-span-4">

                    <div class="rounded-3xl bg-slate-950 text-white p-6 shadow-xl shadow-slate-300/50">

                        <p class="text-xs font-bold text-slate-300 uppercase tracking-wider">
                            Total Bookmark
                        </p>

                        <p class="text-5xl font-extrabold mt-3">
                            {{ $totalBookmarks }}
                        </p>

                        <p class="text-sm text-slate-300 mt-4 leading-relaxed">
                            Semua lowongan yang pernah kamu simpan di CareerHub.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <section class="grid grid-cols-1 sm:grid-cols-3 gap-5">

        <div class="rounded-3xl bg-white/90 backdrop-blur-xl border border-slate-200 shadow-sm p-6">
            <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                Semua Bookmark
            </p>

            <p class="text-3xl font-extrabold text-slate-950 mt-2">
                {{ $totalBookmarks }}
            </p>
        </div>

        <div class="rounded-3xl bg-white/90 backdrop-blur-xl border border-slate-200 shadow-sm p-6">
            <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                Masih Aktif
            </p>

            <p class="text-3xl font-extrabold text-emerald-600 mt-2">
                {{ $activeBookmarks }}
            </p>
        </div>

        <div class="rounded-3xl bg-white/90 backdrop-blur-xl border border-slate-200 shadow-sm p-6">
            <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                Closed
            </p>

            <p class="text-3xl font-extrabold text-rose-600 mt-2">
                {{ $closedBookmarks }}
            </p>
        </div>

    </section>

    <section class="grid grid-cols-1 xl:grid-cols-12 gap-8">

        <main class="xl:col-span-8">

            <div class="bg-white/90 backdrop-blur-xl rounded-[2rem] border border-slate-200 shadow-sm overflow-hidden">

                <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <h2 class="text-xl md:text-2xl font-extrabold text-slate-950">
                            Daftar Lowongan Tersimpan
                        </h2>

                        <p class="text-sm text-slate-500 font-medium mt-1">
                            Lowongan yang kamu bookmark akan tampil di sini.
                        </p>
                    </div>

                    <a href="{{ route('jobs.index') }}"
                       class="inline-flex items-center justify-center px-4 py-2.5 rounded-2xl bg-slate-100 text-slate-700 text-sm font-extrabold hover:bg-slate-200 transition">
                        Tambah Bookmark
                    </a>
                </div>

                <div class="divide-y divide-slate-100">

                    @forelse($bookmarks as $bookmark)

                        @php
                            $job = $bookmark->job;

                            $status = $job->status ?? 'active';

                            $statusClass = match ($status) {
                                'active' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
                                'inactive' => 'bg-amber-50 text-amber-700 border-amber-100',
                                'closed' => 'bg-rose-50 text-rose-700 border-rose-100',
                                default => 'bg-slate-50 text-slate-700 border-slate-200',
                            };

                            $salaryText = 'Negotiable';

                            if ($job && $job->salary_min && $job->salary_max) {
                                $salaryText = 'Rp' . number_format($job->salary_min, 0, ',', '.') . ' - Rp' . number_format($job->salary_max, 0, ',', '.');
                            } elseif ($job && $job->salary_min) {
                                $salaryText = 'Mulai Rp' . number_format($job->salary_min, 0, ',', '.');
                            } elseif ($job && $job->salary_max) {
                                $salaryText = 'Sampai Rp' . number_format($job->salary_max, 0, ',', '.');
                            }
                        @endphp

                        <div class="p-6 md:p-7 hover:bg-slate-50/70 transition">

                            @if($job)

                                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                                    <div class="lg:col-span-8">

                                        <div class="flex items-start gap-4">

                                            <div class="w-14 h-14 rounded-2xl bg-indigo-50 border border-indigo-100 flex items-center justify-center shrink-0 overflow-hidden">
                                                @if($job->company && $job->company->logo_url)
                                                    <img src="{{ asset($job->company->logo_url) }}"
                                                         alt="{{ $job->company->name }}"
                                                         class="w-full h-full object-cover">
                                                @else
                                                    <span class="font-extrabold text-indigo-700 text-lg">
                                                        {{ strtoupper(substr($job->company->name ?? 'C', 0, 1)) }}
                                                    </span>
                                                @endif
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

                                                <a href="{{ route('jobs.show', $job) }}">
                                                    <h3 class="text-xl md:text-2xl font-extrabold text-slate-950 hover:text-indigo-600 transition leading-snug">
                                                        {{ $job->title }}
                                                    </h3>
                                                </a>

                                                <p class="text-sm text-slate-500 font-semibold mt-2">
                                                    {{ $job->company->name ?? '-' }}
                                                </p>

                                                <div class="mt-4 flex flex-wrap gap-2">

                                                    <span class="inline-flex px-3 py-1.5 rounded-xl bg-slate-50 border border-slate-100 text-xs font-bold text-slate-600">
                                                        📍 {{ $job->location ?? '-' }}
                                                    </span>

                                                    <span class="inline-flex px-3 py-1.5 rounded-xl bg-slate-50 border border-slate-100 text-xs font-bold text-slate-600">
                                                        💼 {{ ucfirst($job->employment_type ?? 'Full-time') }}
                                                    </span>

                                                    <span class="inline-flex px-3 py-1.5 rounded-xl bg-slate-50 border border-slate-100 text-xs font-bold text-slate-600">
                                                        💰 {{ $salaryText }}
                                                    </span>

                                                </div>

                                                <p class="text-xs text-slate-400 font-medium mt-4">
                                                    Disimpan {{ $bookmark->created_at ? $bookmark->created_at->diffForHumans() : '-' }}
                                                </p>

                                            </div>

                                        </div>

                                    </div>

                                    <div class="lg:col-span-4">

                                        <div class="flex flex-col gap-3">

                                            <a href="{{ route('jobs.show', $job) }}"
                                               class="w-full inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-indigo-600 text-white text-sm font-extrabold hover:bg-indigo-700 shadow-md shadow-indigo-200 transition">
                                                Detail Lowongan
                                            </a>

                                            @if($status === 'active')
                                                <form method="POST" action="{{ route('applicant.applications.store', $job) }}">
                                                    @csrf

                                                    <button type="submit"
                                                            class="w-full inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-slate-950 text-white text-sm font-extrabold hover:bg-slate-800 transition">
                                                        Lamar
                                                    </button>
                                                </form>
                                            @else
                                                <button type="button"
                                                        disabled
                                                        class="w-full inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-slate-200 text-slate-400 text-sm font-extrabold cursor-not-allowed">
                                                    Tidak Aktif
                                                </button>
                                            @endif

                                            <form method="POST"
                                                  action="{{ route('applicant.bookmarks.destroy', $bookmark) }}"
                                                  onsubmit="return confirm('Hapus lowongan ini dari bookmark?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="w-full inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-rose-50 text-rose-700 text-sm font-extrabold hover:bg-rose-100 transition">
                                                    Hapus Bookmark
                                                </button>
                                            </form>

                                        </div>

                                    </div>

                                </div>

                            @else

                                <div class="rounded-3xl border-2 border-dashed border-slate-200 bg-slate-50 p-8 text-center">
                                    <h3 class="text-lg font-extrabold text-slate-900">
                                        Lowongan tidak ditemukan
                                    </h3>

                                    <p class="text-slate-500 mt-2">
                                        Lowongan yang kamu simpan mungkin sudah dihapus oleh admin atau company.
                                    </p>

                                    <form method="POST"
                                          action="{{ route('applicant.bookmarks.destroy', $bookmark) }}"
                                          onsubmit="return confirm('Hapus bookmark rusak ini?')"
                                          class="mt-5">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="inline-flex px-5 py-3 rounded-2xl bg-rose-50 text-rose-700 text-sm font-extrabold hover:bg-rose-100">
                                            Hapus Bookmark
                                        </button>
                                    </form>
                                </div>

                            @endif

                        </div>

                    @empty

                        <div class="p-12 text-center">

                            <div class="w-16 h-16 mx-auto rounded-3xl bg-slate-100 text-slate-400 flex items-center justify-center mb-5">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-4-7 4V5z">
                                    </path>
                                </svg>
                            </div>

                            <h3 class="text-xl font-extrabold text-slate-900">
                                Belum ada bookmark
                            </h3>

                            <p class="text-slate-500 mt-2">
                                Simpan lowongan yang kamu minati agar mudah ditemukan kembali.
                            </p>

                            <a href="{{ route('jobs.index') }}"
                               class="inline-flex mt-6 px-5 py-3 rounded-2xl bg-indigo-600 text-white text-sm font-extrabold hover:bg-indigo-700">
                                Cari Lowongan
                            </a>

                        </div>

                    @endforelse

                </div>

                @if(method_exists($bookmarks, 'hasPages') && $bookmarks->hasPages())
                    <div class="p-6 border-t border-slate-100 bg-slate-50/40">
                        {{ $bookmarks->withQueryString()->links() }}
                    </div>
                @endif

            </div>

        </main>

        <aside class="xl:col-span-4 space-y-6">

            <div class="bg-white/90 backdrop-blur-xl rounded-[2rem] border border-slate-200 shadow-sm overflow-hidden">

                <div class="p-6 border-b border-slate-100">
                    <h2 class="text-xl font-extrabold text-slate-950">
                        Rekomendasi Lowongan
                    </h2>

                    <p class="text-sm text-slate-500 font-medium mt-1">
                        Lowongan aktif terbaru yang bisa kamu pertimbangkan.
                    </p>
                </div>

                <div class="divide-y divide-slate-100">

                    @forelse($recommendedJobs as $job)

                        <a href="{{ route('jobs.show', $job) }}"
                           class="block p-5 hover:bg-slate-50/80 transition">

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
                                    <h3 class="font-extrabold text-slate-950 hover:text-indigo-600 transition leading-snug">
                                        {{ $job->title }}
                                    </h3>

                                    <p class="text-sm text-slate-500 font-semibold mt-1">
                                        {{ $job->company->name ?? '-' }}
                                    </p>

                                    <p class="text-xs text-slate-400 font-medium mt-2">
                                        {{ ucfirst($job->employment_type ?? 'Full-time') }} • {{ $job->location ?? '-' }}
                                    </p>
                                </div>

                            </div>

                        </a>

                    @empty

                        <div class="p-8 text-center">
                            <p class="text-sm text-slate-500 font-semibold">
                                Belum ada rekomendasi.
                            </p>
                        </div>

                    @endforelse

                </div>

            </div>

            <div class="bg-slate-950 text-white rounded-[2rem] shadow-sm p-6 overflow-hidden relative">

                <div class="absolute -top-20 -right-20 w-52 h-52 rounded-full bg-indigo-500/20 blur-3xl"></div>

                <div class="relative">

                    <h2 class="text-lg font-extrabold">
                        Tips Bookmark
                    </h2>

                    <p class="text-sm text-slate-300 leading-relaxed mt-2">
                        Gunakan bookmark untuk membandingkan beberapa lowongan sebelum melamar.
                    </p>

                    <div class="mt-5 space-y-3 text-sm font-bold text-slate-200">
                        <div class="flex gap-2">
                            <span class="text-emerald-400">✓</span>
                            <span>Simpan lowongan yang relevan</span>
                        </div>

                        <div class="flex gap-2">
                            <span class="text-emerald-400">✓</span>
                            <span>Cek deadline sebelum apply</span>
                        </div>

                        <div class="flex gap-2">
                            <span class="text-emerald-400">✓</span>
                            <span>Hapus bookmark yang sudah tidak cocok</span>
                        </div>
                    </div>

                </div>

            </div>

        </aside>

    </section>

</div>

@endsection