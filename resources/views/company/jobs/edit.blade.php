@extends('layouts.company')

@section('title', 'Edit Lowongan')
@section('page-title', 'Edit Lowongan')

@section('content')

@php
    $selectedCategoryId = old('category_id', $job->job_category_id ?? $job->category_id ?? '');
@endphp

<div class="space-y-8">

    <section class="relative overflow-hidden rounded-[2rem] bg-white/90 backdrop-blur-xl border border-white/70 shadow-xl shadow-slate-200/60">
        <div class="absolute -top-32 -right-32 w-96 h-96 rounded-full bg-indigo-200/40 blur-3xl"></div>
        <div class="absolute -bottom-32 -left-32 w-96 h-96 rounded-full bg-blue-200/40 blur-3xl"></div>

        <div class="relative p-7 md:p-10">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                <div>
                    <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-indigo-50 border border-indigo-100 text-indigo-700 text-xs font-extrabold uppercase tracking-wide mb-5">
                        <span class="w-2 h-2 rounded-full bg-indigo-600"></span>
                        Edit Job
                    </div>

                    <h1 class="text-3xl md:text-5xl font-extrabold text-slate-950 tracking-tight leading-tight">
                        Edit lowongan.
                    </h1>

                    <p class="text-slate-600 mt-4 text-lg leading-relaxed max-w-3xl">
                        Perbarui informasi lowongan agar applicant mendapatkan detail posisi yang paling akurat.
                    </p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('jobs.show', $job) }}"
                       target="_blank"
                       class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-indigo-600 text-white text-sm font-extrabold hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition">
                        Lihat Public
                    </a>

                    <a href="{{ route('company.jobs.index') }}"
                       class="inline-flex items-center justify-center px-5 py-3 rounded-2xl bg-slate-100 text-slate-700 text-sm font-extrabold hover:bg-slate-200 transition">
                        Kembali
                    </a>
                </div>
            </div>
        </div>
    </section>

    @if ($errors->any())
        <div class="rounded-3xl border border-rose-200 bg-rose-50 p-5 text-rose-700">
            <p class="font-extrabold mb-2">Ada input yang belum sesuai:</p>
            <ul class="list-disc list-inside text-sm font-semibold space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('company.jobs.update', $job) }}" class="grid grid-cols-1 xl:grid-cols-12 gap-8">
        @csrf
        @method('PUT')

        <main class="xl:col-span-8 space-y-6">

            <section class="bg-white/90 backdrop-blur-xl rounded-[2rem] border border-slate-200 shadow-sm p-6 md:p-8">
                <h2 class="text-xl md:text-2xl font-extrabold text-slate-950">
                    Informasi Utama
                </h2>

                <p class="text-sm text-slate-500 font-medium mt-1">
                    Ubah informasi dasar lowongan yang tampil di halaman publik.
                </p>

                <div class="mt-6 space-y-5">

                    <div>
                        <label class="block text-sm font-extrabold text-slate-700 mb-2">
                            Judul Lowongan
                        </label>

                        <input type="text"
                               name="title"
                               value="{{ old('title', $job->title) }}"
                               placeholder="Contoh: Junior Web Developer"
                               class="w-full rounded-2xl border border-slate-200 bg-white px-5 py-4 text-sm font-semibold text-slate-700 placeholder:text-slate-400 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-extrabold text-slate-700 mb-2">
                                Kategori
                            </label>

                            <select name="category_id"
                                    class="w-full rounded-2xl border border-slate-200 bg-white px-5 py-4 text-sm font-semibold text-slate-700 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                                <option value="">Pilih Kategori</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ (string) $selectedCategoryId === (string) $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-extrabold text-slate-700 mb-2">
                                Tipe Kerja
                            </label>

                            <select name="employment_type"
                                    class="w-full rounded-2xl border border-slate-200 bg-white px-5 py-4 text-sm font-semibold text-slate-700 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                                <option value="">Pilih Tipe</option>
                                <option value="full-time" {{ old('employment_type', $job->employment_type) === 'full-time' ? 'selected' : '' }}>Full-time</option>
                                <option value="part-time" {{ old('employment_type', $job->employment_type) === 'part-time' ? 'selected' : '' }}>Part-time</option>
                                <option value="internship" {{ old('employment_type', $job->employment_type) === 'internship' ? 'selected' : '' }}>Internship</option>
                                <option value="contract" {{ old('employment_type', $job->employment_type) === 'contract' ? 'selected' : '' }}>Contract</option>
                                <option value="freelance" {{ old('employment_type', $job->employment_type) === 'freelance' ? 'selected' : '' }}>Freelance</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-extrabold text-slate-700 mb-2">
                            Lokasi
                        </label>

                        <input type="text"
                               name="location"
                               value="{{ old('location', $job->location) }}"
                               placeholder="Contoh: Yogyakarta / Remote / Hybrid"
                               class="w-full rounded-2xl border border-slate-200 bg-white px-5 py-4 text-sm font-semibold text-slate-700 placeholder:text-slate-400 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-extrabold text-slate-700 mb-2">
                                Gaji Minimum
                            </label>

                            <input type="number"
                                   name="salary_min"
                                   value="{{ old('salary_min', $job->salary_min) }}"
                                   placeholder="Contoh: 2500000"
                                   class="w-full rounded-2xl border border-slate-200 bg-white px-5 py-4 text-sm font-semibold text-slate-700 placeholder:text-slate-400 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                        </div>

                        <div>
                            <label class="block text-sm font-extrabold text-slate-700 mb-2">
                                Gaji Maksimum
                            </label>

                            <input type="number"
                                   name="salary_max"
                                   value="{{ old('salary_max', $job->salary_max) }}"
                                   placeholder="Contoh: 5000000"
                                   class="w-full rounded-2xl border border-slate-200 bg-white px-5 py-4 text-sm font-semibold text-slate-700 placeholder:text-slate-400 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-extrabold text-slate-700 mb-2">
                                Deadline
                            </label>

                            <input type="date"
                                   name="deadline"
                                   value="{{ old('deadline', $job->deadline ? \Carbon\Carbon::parse($job->deadline)->format('Y-m-d') : '') }}"
                                   class="w-full rounded-2xl border border-slate-200 bg-white px-5 py-4 text-sm font-semibold text-slate-700 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                        </div>

                        <div>
                            <label class="block text-sm font-extrabold text-slate-700 mb-2">
                                Status Lowongan
                            </label>

                            <select name="status"
                                    class="w-full rounded-2xl border border-slate-200 bg-white px-5 py-4 text-sm font-semibold text-slate-700 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                                <option value="active" {{ old('status', $job->status) === 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ old('status', $job->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                <option value="closed" {{ old('status', $job->status) === 'closed' ? 'selected' : '' }}>Closed</option>
                            </select>
                        </div>
                    </div>

                </div>
            </section>

            <section class="bg-white/90 backdrop-blur-xl rounded-[2rem] border border-slate-200 shadow-sm p-6 md:p-8">
                <h2 class="text-xl md:text-2xl font-extrabold text-slate-950">
                    Deskripsi & Requirement
                </h2>

                <p class="text-sm text-slate-500 font-medium mt-1">
                    Ubah deskripsi pekerjaan dan syarat kandidat.
                </p>

                <div class="mt-6 space-y-5">

                    <div>
                        <label class="block text-sm font-extrabold text-slate-700 mb-2">
                            Deskripsi Pekerjaan
                        </label>

                        <textarea name="description"
                                  rows="8"
                                  placeholder="Tuliskan gambaran pekerjaan, tanggung jawab utama, dan lingkungan kerja..."
                                  class="w-full rounded-2xl border border-slate-200 bg-white px-5 py-4 text-sm font-semibold text-slate-700 placeholder:text-slate-400 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">{{ old('description', $job->description) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-extrabold text-slate-700 mb-2">
                            Requirement / Kualifikasi
                        </label>

                        <textarea name="requirements"
                                  rows="8"
                                  placeholder="Contoh:&#10;Menguasai Laravel dasar&#10;Memahami HTML, CSS, dan JavaScript&#10;Mampu bekerja dalam tim"
                                  class="w-full rounded-2xl border border-slate-200 bg-white px-5 py-4 text-sm font-semibold text-slate-700 placeholder:text-slate-400 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">{{ old('requirements', $job->requirements) }}</textarea>

                        <p class="text-xs text-slate-400 font-semibold mt-2">
                            Tips: tulis setiap requirement dalam baris baru agar tampil rapi di halaman detail lowongan.
                        </p>
                    </div>

                </div>
            </section>

        </main>

        <aside class="xl:col-span-4 space-y-6">

            <section class="bg-white/90 backdrop-blur-xl rounded-[2rem] border border-slate-200 shadow-sm p-6 sticky top-24">
                <h2 class="text-xl font-extrabold text-slate-950">
                    Simpan Perubahan
                </h2>

                <p class="text-sm text-slate-500 font-medium mt-2 leading-relaxed">
                    Perubahan akan langsung memengaruhi tampilan lowongan di halaman publik.
                </p>

                <div class="mt-5 space-y-3">
                    <button type="submit"
                            class="w-full inline-flex items-center justify-center px-5 py-4 rounded-2xl bg-indigo-600 text-white text-sm font-extrabold hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition">
                        Update Lowongan
                    </button>

                    <a href="{{ route('company.jobs.index') }}"
                       class="w-full inline-flex items-center justify-center px-5 py-4 rounded-2xl bg-slate-100 text-slate-700 text-sm font-extrabold hover:bg-slate-200 transition">
                        Batal
                    </a>
                </div>

                <div class="mt-6 pt-6 border-t border-slate-100">
                    <h3 class="font-extrabold text-slate-900">
                        Status saat ini
                    </h3>

                    <div class="mt-4 rounded-2xl bg-slate-50 border border-slate-100 p-4">
                        <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                            Lowongan
                        </p>

                        <p class="text-sm font-bold text-slate-800 mt-1">
                            {{ $job->title }}
                        </p>
                    </div>

                    <div class="mt-3 rounded-2xl bg-slate-50 border border-slate-100 p-4">
                        <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                            Status
                        </p>

                        <p class="text-sm font-bold text-slate-800 mt-1">
                            {{ ucfirst($job->status ?? 'active') }}
                        </p>
                    </div>

                    <div class="mt-3 rounded-2xl bg-slate-50 border border-slate-100 p-4">
                        <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                            Dibuat
                        </p>

                        <p class="text-sm font-bold text-slate-800 mt-1">
                            {{ $job->created_at ? $job->created_at->format('d M Y') : '-' }}
                        </p>
                    </div>
                </div>
            </section>

        </aside>

    </form>

</div>

@endsection