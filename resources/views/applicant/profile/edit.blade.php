@extends('layouts.applicant')

@section('title', 'Edit Profil Applicant')
@section('page-title', 'Edit Profil Applicant')

@section('content')

@php
    $profileFields = [
        $applicant->name,
        $applicant->phone,
        $applicant->address,
        $applicant->education,
        $applicant->skills,
        $applicant->experience,
        $applicant->cv_url,
    ];

    $filledFields = collect($profileFields)->filter(fn ($field) => !empty($field))->count();
    $profileCompletion = round(($filledFields / count($profileFields)) * 100);

    $cvLink = null;

    if ($applicant->cv_url) {
        $cvLink = str_starts_with($applicant->cv_url, 'http')
            ? $applicant->cv_url
            : asset($applicant->cv_url);
    }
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
                        Applicant Profile
                    </div>

                    <div class="flex flex-col md:flex-row md:items-center gap-5">

                        <div class="w-24 h-24 rounded-[2rem] bg-white border border-slate-100 shadow-sm flex items-center justify-center shrink-0">
                            <span class="text-4xl font-extrabold text-indigo-600">
                                {{ strtoupper(substr($applicant->name ?? auth()->user()->name ?? 'A', 0, 1)) }}
                            </span>
                        </div>

                        <div>
                            <div class="flex flex-wrap gap-2 mb-3">
                                <span class="inline-flex items-center px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 border border-indigo-100 text-xs font-extrabold">
                                    Applicant Account
                                </span>

                                <span class="inline-flex items-center px-3 py-1 rounded-full bg-slate-50 text-slate-700 border border-slate-100 text-xs font-extrabold">
                                    Job Seeker
                                </span>
                            </div>

                            <h1 class="text-3xl md:text-5xl font-extrabold text-slate-950 tracking-tight leading-tight">
                                Edit profil {{ $applicant->name ?? auth()->user()->name }}
                            </h1>

                            <p class="text-slate-600 mt-4 text-lg leading-relaxed max-w-3xl">
                                Lengkapi data diri, pendidikan, skill, pengalaman, dan CV agar company lebih mudah menilai lamaranmu.
                            </p>
                        </div>

                    </div>

                </div>

                <div class="lg:col-span-4">

                    <div class="rounded-3xl bg-slate-950 text-white p-6 shadow-xl shadow-slate-300/50">

                        <p class="text-xs font-bold text-slate-300 uppercase tracking-wider">
                            Kelengkapan Profil
                        </p>

                        <p class="text-5xl font-extrabold mt-3">
                            {{ $profileCompletion }}%
                        </p>

                        <div class="mt-5 w-full h-3 rounded-full bg-white/10 overflow-hidden">
                            <div class="h-full rounded-full bg-indigo-400"
                                 style="width: {{ $profileCompletion }}%">
                            </div>
                        </div>

                        <p class="text-sm text-slate-300 mt-4 leading-relaxed">
                            @if($profileCompletion >= 100)
                                Profil kamu sudah lengkap dan siap digunakan untuk melamar.
                            @elseif($profileCompletion >= 70)
                                Profil hampir lengkap. Cek bagian CV, skill, atau pengalaman.
                            @else
                                Profil masih perlu dilengkapi agar peluang dilirik company lebih besar.
                            @endif
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>

    @if ($errors->any())
        <div class="rounded-3xl border border-rose-200 bg-rose-50 p-5 text-rose-700">
            <p class="font-extrabold mb-2">
                Ada input yang belum sesuai:
            </p>

            <ul class="list-disc list-inside text-sm font-semibold space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ route('applicant.profile.update') }}"
          enctype="multipart/form-data"
          class="grid grid-cols-1 xl:grid-cols-12 gap-8">

        @csrf
        @method('PUT')

        <main class="xl:col-span-8 space-y-6">

            <section class="bg-white/90 backdrop-blur-xl rounded-[2rem] border border-slate-200 shadow-sm p-6 md:p-8">

                <h2 class="text-xl md:text-2xl font-extrabold text-slate-950">
                    Data Diri
                </h2>

                <p class="text-sm text-slate-500 font-medium mt-1">
                    Informasi dasar yang digunakan company untuk mengenali applicant.
                </p>

                <div class="mt-6 space-y-5">

                    <div>
                        <label class="block text-sm font-extrabold text-slate-700 mb-2">
                            Nama Lengkap
                        </label>

                        <input type="text"
                               name="name"
                               value="{{ old('name', $applicant->name ?? $user->name) }}"
                               placeholder="Masukkan nama lengkap"
                               class="w-full rounded-2xl border border-slate-200 bg-white px-5 py-4 text-sm font-semibold text-slate-700 placeholder:text-slate-400 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                    </div>

                    <div>
                        <label class="block text-sm font-extrabold text-slate-700 mb-2">
                            Email Login
                        </label>

                        <input type="email"
                               value="{{ $user->email }}"
                               disabled
                               class="w-full rounded-2xl border border-slate-200 bg-slate-100 px-5 py-4 text-sm font-semibold text-slate-500 cursor-not-allowed">

                        <p class="text-xs text-slate-400 font-semibold mt-2">
                            Email login tidak diedit dari halaman ini.
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-extrabold text-slate-700 mb-2">
                            Nomor Telepon
                        </label>

                        <input type="text"
                               name="phone"
                               value="{{ old('phone', $applicant->phone) }}"
                               placeholder="Contoh: 08123456789"
                               class="w-full rounded-2xl border border-slate-200 bg-white px-5 py-4 text-sm font-semibold text-slate-700 placeholder:text-slate-400 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                    </div>

                    <div>
                        <label class="block text-sm font-extrabold text-slate-700 mb-2">
                            Alamat
                        </label>

                        <textarea name="address"
                                  rows="4"
                                  placeholder="Masukkan alamat atau domisili saat ini..."
                                  class="w-full rounded-2xl border border-slate-200 bg-white px-5 py-4 text-sm font-semibold text-slate-700 placeholder:text-slate-400 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">{{ old('address', $applicant->address) }}</textarea>
                    </div>

                </div>

            </section>

            <section class="bg-white/90 backdrop-blur-xl rounded-[2rem] border border-slate-200 shadow-sm p-6 md:p-8">

                <h2 class="text-xl md:text-2xl font-extrabold text-slate-950">
                    Pendidikan & Skill
                </h2>

                <p class="text-sm text-slate-500 font-medium mt-1">
                    Bagian ini akan membantu sistem menampilkan rekomendasi lowongan yang lebih sesuai.
                </p>

                <div class="mt-6 space-y-5">

                    <div>
                        <label class="block text-sm font-extrabold text-slate-700 mb-2">
                            Pendidikan Terakhir / Program Studi
                        </label>

                        <input type="text"
                               name="education"
                               value="{{ old('education', $applicant->education) }}"
                               placeholder="Contoh: S1 Sistem Informasi - Universitas AMIKOM Yogyakarta"
                               class="w-full rounded-2xl border border-slate-200 bg-white px-5 py-4 text-sm font-semibold text-slate-700 placeholder:text-slate-400 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                    </div>

                    <div>
                        <label class="block text-sm font-extrabold text-slate-700 mb-2">
                            Skill Utama
                        </label>

                        <textarea name="skills"
                                  rows="5"
                                  placeholder="Contoh: Laravel, MySQL, UI Design, Microsoft Excel, Customer Service"
                                  class="w-full rounded-2xl border border-slate-200 bg-white px-5 py-4 text-sm font-semibold text-slate-700 placeholder:text-slate-400 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">{{ old('skills', $applicant->skills) }}</textarea>

                        <p class="text-xs text-slate-400 font-semibold mt-2">
                            Tips: pisahkan skill dengan koma agar mudah dibaca. Contoh: Laravel, MySQL, Figma.
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-extrabold text-slate-700 mb-2">
                            Pengalaman
                        </label>

                        <textarea name="experience"
                                  rows="7"
                                  placeholder="Ceritakan pengalaman kerja, organisasi, project, freelance, atau magang yang pernah kamu lakukan..."
                                  class="w-full rounded-2xl border border-slate-200 bg-white px-5 py-4 text-sm font-semibold text-slate-700 placeholder:text-slate-400 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">{{ old('experience', $applicant->experience) }}</textarea>
                    </div>

                </div>

            </section>

            <section class="bg-white/90 backdrop-blur-xl rounded-[2rem] border border-slate-200 shadow-sm p-6 md:p-8">

                <h2 class="text-xl md:text-2xl font-extrabold text-slate-950">
                    CV / Resume
                </h2>

                <p class="text-sm text-slate-500 font-medium mt-1">
                    Upload CV terbaru agar company dapat menilai pengalaman dan kemampuanmu dengan lebih lengkap.
                </p>

                <div class="mt-6 space-y-5">

                    @if($cvLink)
                        <div class="rounded-3xl bg-emerald-50 border border-emerald-100 p-5 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                            <div>
                                <p class="text-sm font-extrabold text-emerald-700">
                                    CV sudah tersedia
                                </p>

                                <p class="text-sm text-emerald-600 font-medium mt-1">
                                    Kamu bisa melihat CV saat ini atau upload file baru untuk menggantinya.
                                </p>
                            </div>

                            <a href="{{ $cvLink }}"
                               target="_blank"
                               class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-white text-emerald-700 text-sm font-extrabold hover:bg-emerald-100 transition">
                                Lihat CV
                            </a>
                        </div>
                    @else
                        <div class="rounded-3xl bg-amber-50 border border-amber-100 p-5">
                            <p class="text-sm font-extrabold text-amber-700">
                                CV belum diupload
                            </p>

                            <p class="text-sm text-amber-600 font-medium mt-1">
                                Upload CV agar profil kamu lebih siap digunakan untuk melamar lowongan.
                            </p>
                        </div>
                    @endif

                    <div>
                        <label class="block text-sm font-extrabold text-slate-700 mb-2">
                            Upload CV Baru
                        </label>

                        <input type="file"
                               name="cv_file"
                               accept=".pdf,.doc,.docx"
                               class="w-full rounded-2xl border border-slate-200 bg-white px-5 py-4 text-sm font-semibold text-slate-700 file:mr-4 file:rounded-xl file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-extrabold file:text-indigo-700 hover:file:bg-indigo-100 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">

                        <p class="text-xs text-slate-400 font-semibold mt-2">
                            Format: PDF, DOC, DOCX. Maksimal 2MB.
                        </p>
                    </div>

                </div>

            </section>

        </main>

        <aside class="xl:col-span-4 space-y-6">

            <section class="bg-white/90 backdrop-blur-xl rounded-[2rem] border border-slate-200 shadow-sm p-6 sticky top-24">

                <h2 class="text-xl font-extrabold text-slate-950">
                    Preview Profil
                </h2>

                <p class="text-sm text-slate-500 font-medium mt-2 leading-relaxed">
                    Ringkasan data yang akan dilihat company ketika kamu melamar lowongan.
                </p>

                <div class="mt-6 rounded-3xl bg-slate-50 border border-slate-100 p-5">

                    <div class="flex items-center gap-4">

                        <div class="w-16 h-16 rounded-2xl bg-white border border-slate-100 flex items-center justify-center shrink-0">
                            <span class="text-2xl font-extrabold text-indigo-600">
                                {{ strtoupper(substr($applicant->name ?? $user->name ?? 'A', 0, 1)) }}
                            </span>
                        </div>

                        <div>
                            <h3 class="font-extrabold text-slate-950 leading-snug">
                                {{ $applicant->name ?? $user->name }}
                            </h3>

                            <p class="text-sm text-slate-500 font-semibold mt-1">
                                {{ $user->email }}
                            </p>
                        </div>

                    </div>

                    <div class="mt-5 space-y-4">

                        <div class="rounded-2xl bg-white border border-slate-100 p-4">
                            <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                                Telepon
                            </p>

                            <p class="text-sm font-bold text-slate-800 mt-1">
                                {{ $applicant->phone ?: 'Belum diisi' }}
                            </p>
                        </div>

                        <div class="rounded-2xl bg-white border border-slate-100 p-4">
                            <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                                Pendidikan
                            </p>

                            <p class="text-sm font-bold text-slate-800 mt-1 leading-relaxed">
                                {{ $applicant->education ?: 'Belum diisi' }}
                            </p>
                        </div>

                        <div class="rounded-2xl bg-white border border-slate-100 p-4">
                            <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                                Skill
                            </p>

                            <p class="text-sm font-bold text-slate-800 mt-1 leading-relaxed">
                                {{ $applicant->skills ?: 'Belum diisi' }}
                            </p>
                        </div>

                        <div class="rounded-2xl bg-white border border-slate-100 p-4">
                            <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                                CV
                            </p>

                            @if($cvLink)
                                <a href="{{ $cvLink }}"
                                   target="_blank"
                                   class="inline-flex mt-2 px-4 py-2 rounded-xl bg-indigo-50 text-indigo-700 text-sm font-extrabold hover:bg-indigo-100">
                                    Lihat CV
                                </a>
                            @else
                                <p class="text-sm font-bold text-rose-500 mt-1">
                                    Belum diupload
                                </p>
                            @endif
                        </div>

                    </div>

                </div>

                <div class="mt-5 space-y-3">

                    <button type="submit"
                            class="w-full inline-flex items-center justify-center px-5 py-4 rounded-2xl bg-indigo-600 text-white text-sm font-extrabold hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition">
                        Simpan Profil
                    </button>

                    <a href="{{ route('applicant.dashboard') }}"
                       class="w-full inline-flex items-center justify-center px-5 py-4 rounded-2xl bg-slate-100 text-slate-700 text-sm font-extrabold hover:bg-slate-200 transition">
                        Kembali Dashboard
                    </a>

                    <a href="{{ route('jobs.index') }}"
                       class="w-full inline-flex items-center justify-center px-5 py-4 rounded-2xl bg-white border border-slate-200 text-slate-700 text-sm font-extrabold hover:bg-slate-50 transition">
                        Cari Lowongan
                    </a>

                </div>

                <div class="mt-6 pt-6 border-t border-slate-100">
                    <h3 class="font-extrabold text-slate-900">
                        Tips profil bagus
                    </h3>

                    <ul class="mt-4 space-y-3 text-sm font-semibold text-slate-600">
                        <li>✓ Upload CV terbaru</li>
                        <li>✓ Tulis skill sesuai kemampuan asli</li>
                        <li>✓ Cantumkan pengalaman project atau organisasi</li>
                        <li>✓ Gunakan pendidikan yang jelas</li>
                    </ul>
                </div>

            </section>

        </aside>

    </form>

</div>

@endsection