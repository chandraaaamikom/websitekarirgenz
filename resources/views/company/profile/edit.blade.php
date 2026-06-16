@extends('layouts.company')

@section('title', 'Edit Profil Company')
@section('page-title', 'Edit Profil Company')

@section('content')

@php
    $verificationStatus = $company->verification_status ?? 'pending';

    $verificationClass = match ($verificationStatus) {
        'approved' => 'bg-emerald-50 text-emerald-700 border-emerald-100',
        'pending' => 'bg-amber-50 text-amber-700 border-amber-100',
        'rejected' => 'bg-rose-50 text-rose-700 border-rose-100',
        default => 'bg-slate-50 text-slate-700 border-slate-200',
    };

    $websiteUrl = $company->website;

    if ($websiteUrl && !str_starts_with($websiteUrl, 'http')) {
        $websiteUrl = 'https://' . $websiteUrl;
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
                        Company Profile
                    </div>

                    <div class="flex flex-col md:flex-row md:items-center gap-5">

                        <div class="w-24 h-24 rounded-[2rem] bg-white border border-slate-100 shadow-sm flex items-center justify-center overflow-hidden shrink-0">
                            @if($company->logo_url)
                                <img src="{{ asset($company->logo_url) }}"
                                     alt="{{ $company->name }}"
                                     class="w-full h-full object-cover">
                            @else
                                <span class="text-4xl font-extrabold text-indigo-600">
                                    {{ strtoupper(substr($company->name ?? 'C', 0, 1)) }}
                                </span>
                            @endif
                        </div>

                        <div>
                            <div class="flex flex-wrap gap-2 mb-3">
                                <span class="inline-flex items-center px-3 py-1 rounded-full border text-xs font-extrabold {{ $verificationClass }}">
                                    {{ ucfirst($verificationStatus) }}
                                </span>

                                <span class="inline-flex items-center px-3 py-1 rounded-full bg-slate-50 text-slate-700 border border-slate-100 text-xs font-extrabold">
                                    Employer Account
                                </span>
                            </div>

                            <h1 class="text-3xl md:text-5xl font-extrabold text-slate-950 tracking-tight leading-tight">
                                Edit profil {{ $company->name }}
                            </h1>

                            <p class="text-slate-600 mt-4 text-lg leading-relaxed max-w-3xl">
                                Profil company yang lengkap membuat applicant lebih percaya saat melihat lowongan yang kamu posting.
                            </p>
                        </div>

                    </div>

                </div>

                <div class="lg:col-span-4">

                    <div class="rounded-3xl bg-slate-950 text-white p-6 shadow-xl shadow-slate-300/50">

                        <p class="text-xs font-bold text-slate-300 uppercase tracking-wider">
                            Status Verifikasi
                        </p>

                        <p class="text-4xl font-extrabold mt-3">
                            {{ ucfirst($verificationStatus) }}
                        </p>

                        <p class="text-sm text-slate-300 mt-4 leading-relaxed">
                            Status ini dikelola oleh admin. Company yang approved terlihat lebih kredibel di halaman publik.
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
          action="{{ route('company.profile.update') }}"
          enctype="multipart/form-data"
          class="grid grid-cols-1 xl:grid-cols-12 gap-8">

        @csrf
        @method('PUT')

        <main class="xl:col-span-8 space-y-6">

            <section class="bg-white/90 backdrop-blur-xl rounded-[2rem] border border-slate-200 shadow-sm p-6 md:p-8">

                <h2 class="text-xl md:text-2xl font-extrabold text-slate-950">
                    Identitas Company
                </h2>

                <p class="text-sm text-slate-500 font-medium mt-1">
                    Informasi utama yang akan tampil pada halaman profil perusahaan.
                </p>

                <div class="mt-6 space-y-5">

                    <div>
                        <label class="block text-sm font-extrabold text-slate-700 mb-2">
                            Nama PIC / Penanggung Jawab Akun
                        </label>

                        <input type="text"
                               name="pic_name"
                               value="{{ old('pic_name', $user->name) }}"
                               placeholder="Nama admin company"
                               class="w-full rounded-2xl border border-slate-200 bg-white px-5 py-4 text-sm font-semibold text-slate-700 placeholder:text-slate-400 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                    </div>

                    <div>
                        <label class="block text-sm font-extrabold text-slate-700 mb-2">
                            Nama Perusahaan
                        </label>

                        <input type="text"
                               name="company_name"
                               value="{{ old('company_name', $company->name) }}"
                               placeholder="Contoh: CareerHub Indonesia"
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
                            Logo Perusahaan
                        </label>

                        <input type="file"
                               name="logo_file"
                               accept="image/png,image/jpeg,image/jpg,image/webp"
                               class="w-full rounded-2xl border border-slate-200 bg-white px-5 py-4 text-sm font-semibold text-slate-700 file:mr-4 file:rounded-xl file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-extrabold file:text-indigo-700 hover:file:bg-indigo-100 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">

                        <p class="text-xs text-slate-400 font-semibold mt-2">
                            Format: JPG, PNG, WEBP. Maksimal 2MB.
                        </p>
                    </div>

                </div>

            </section>

            <section class="bg-white/90 backdrop-blur-xl rounded-[2rem] border border-slate-200 shadow-sm p-6 md:p-8">

                <h2 class="text-xl md:text-2xl font-extrabold text-slate-950">
                    Kontak & Lokasi
                </h2>

                <p class="text-sm text-slate-500 font-medium mt-1">
                    Informasi ini membantu applicant mengenal dan menghubungi company.
                </p>

                <div class="mt-6 space-y-5">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <div>
                            <label class="block text-sm font-extrabold text-slate-700 mb-2">
                                Nomor Telepon
                            </label>

                            <input type="text"
                                   name="phone"
                                   value="{{ old('phone', $company->phone) }}"
                                   placeholder="Contoh: 08123456789"
                                   class="w-full rounded-2xl border border-slate-200 bg-white px-5 py-4 text-sm font-semibold text-slate-700 placeholder:text-slate-400 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                        </div>

                        <div>
                            <label class="block text-sm font-extrabold text-slate-700 mb-2">
                                Website
                            </label>

                            <input type="text"
                                   name="website"
                                   value="{{ old('website', $company->website) }}"
                                   placeholder="Contoh: https://company.com"
                                   class="w-full rounded-2xl border border-slate-200 bg-white px-5 py-4 text-sm font-semibold text-slate-700 placeholder:text-slate-400 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                        </div>

                    </div>

                    <div>
                        <label class="block text-sm font-extrabold text-slate-700 mb-2">
                            Alamat Perusahaan
                        </label>

                        <textarea name="address"
                                  rows="4"
                                  placeholder="Masukkan alamat kantor atau area operasional perusahaan..."
                                  class="w-full rounded-2xl border border-slate-200 bg-white px-5 py-4 text-sm font-semibold text-slate-700 placeholder:text-slate-400 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">{{ old('address', $company->address) }}</textarea>
                    </div>

                </div>

            </section>

            <section class="bg-white/90 backdrop-blur-xl rounded-[2rem] border border-slate-200 shadow-sm p-6 md:p-8">

                <h2 class="text-xl md:text-2xl font-extrabold text-slate-950">
                    Deskripsi Perusahaan
                </h2>

                <p class="text-sm text-slate-500 font-medium mt-1">
                    Tuliskan profil singkat, bidang usaha, budaya kerja, dan alasan applicant perlu melamar ke company kamu.
                </p>

                <div class="mt-6">
                    <textarea name="description"
                              rows="9"
                              placeholder="Ceritakan tentang perusahaan, bidang industri, budaya kerja, dan peluang karier yang tersedia..."
                              class="w-full rounded-2xl border border-slate-200 bg-white px-5 py-4 text-sm font-semibold text-slate-700 placeholder:text-slate-400 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">{{ old('description', $company->description) }}</textarea>
                </div>

            </section>

        </main>

        <aside class="xl:col-span-4 space-y-6">

            <section class="bg-white/90 backdrop-blur-xl rounded-[2rem] border border-slate-200 shadow-sm p-6 sticky top-24">

                <h2 class="text-xl font-extrabold text-slate-950">
                    Preview Profil
                </h2>

                <p class="text-sm text-slate-500 font-medium mt-2 leading-relaxed">
                    Ringkasan tampilan profil company yang akan dilihat applicant.
                </p>

                <div class="mt-6 rounded-3xl bg-slate-50 border border-slate-100 p-5">

                    <div class="flex items-center gap-4">

                        <div class="w-16 h-16 rounded-2xl bg-white border border-slate-100 flex items-center justify-center overflow-hidden shrink-0">
                            @if($company->logo_url)
                                <img src="{{ asset($company->logo_url) }}"
                                     alt="{{ $company->name }}"
                                     class="w-full h-full object-cover">
                            @else
                                <span class="text-2xl font-extrabold text-indigo-600">
                                    {{ strtoupper(substr($company->name ?? 'C', 0, 1)) }}
                                </span>
                            @endif
                        </div>

                        <div>
                            <h3 class="font-extrabold text-slate-950 leading-snug">
                                {{ $company->name }}
                            </h3>

                            <span class="inline-flex mt-2 items-center px-3 py-1 rounded-full border text-xs font-extrabold {{ $verificationClass }}">
                                {{ ucfirst($verificationStatus) }}
                            </span>
                        </div>

                    </div>

                    <div class="mt-5 space-y-3 text-sm font-semibold text-slate-600">

                        <div class="flex gap-2">
                            <span>☎️</span>
                            <span>{{ $company->phone ?: 'Nomor belum diisi' }}</span>
                        </div>

                        <div class="flex gap-2">
                            <span>🌐</span>

                            @if($company->website)
                                <a href="{{ $websiteUrl }}"
                                   target="_blank"
                                   class="text-indigo-600 hover:underline break-all">
                                    {{ $company->website }}
                                </a>
                            @else
                                <span>Website belum diisi</span>
                            @endif
                        </div>

                        <div class="flex gap-2">
                            <span>📍</span>
                            <span>{{ $company->address ?: 'Alamat belum diisi' }}</span>
                        </div>

                    </div>

                    <div class="mt-5 pt-5 border-t border-slate-200">
                        <p class="text-sm text-slate-600 leading-relaxed">
                            {{ $company->description ? \Illuminate\Support\Str::limit($company->description, 160) : 'Deskripsi company belum diisi.' }}
                        </p>
                    </div>

                </div>

                <div class="mt-5 space-y-3">

                    <button type="submit"
                            class="w-full inline-flex items-center justify-center px-5 py-4 rounded-2xl bg-indigo-600 text-white text-sm font-extrabold hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition">
                        Simpan Perubahan
                    </button>

                    <a href="{{ route('company.dashboard') }}"
                       class="w-full inline-flex items-center justify-center px-5 py-4 rounded-2xl bg-slate-100 text-slate-700 text-sm font-extrabold hover:bg-slate-200 transition">
                        Kembali Dashboard
                    </a>

                    @if($company)
                        <a href="{{ route('companies.show', $company) }}"
                           target="_blank"
                           class="w-full inline-flex items-center justify-center px-5 py-4 rounded-2xl bg-white border border-slate-200 text-slate-700 text-sm font-extrabold hover:bg-slate-50 transition">
                            Lihat Halaman Public
                        </a>
                    @endif

                </div>

                <div class="mt-6 pt-6 border-t border-slate-100">
                    <h3 class="font-extrabold text-slate-900">
                        Tips profil bagus
                    </h3>

                    <ul class="mt-4 space-y-3 text-sm font-semibold text-slate-600">
                        <li>✓ Gunakan logo yang jelas</li>
                        <li>✓ Tulis deskripsi company secara singkat</li>
                        <li>✓ Cantumkan website resmi</li>
                        <li>✓ Lengkapi alamat dan kontak</li>
                    </ul>
                </div>

            </section>

        </aside>

    </form>

</div>

@endsection