@extends('layouts.admin')

@section('title', 'Tambah Lowongan - CareerHub')
@section('page-title', 'Tambah Lowongan')

@section('content')

<div class="max-w-5xl">
    <div class="bg-white rounded-3xl shadow p-8">
        <a href="{{ route('admin.jobs.index') }}" class="text-indigo-600 font-bold">
            ← Kembali ke Lowongan
        </a>

        <h2 class="text-3xl font-black text-slate-900 mt-4">Tambah Lowongan Baru</h2>
        <p class="text-slate-500 mt-2">Admin dapat membuat lowongan untuk company tertentu.</p>

        <form method="POST" action="{{ route('admin.jobs.store') }}" class="grid grid-cols-1 md:grid-cols-2 gap-5 mt-8">
            @csrf

            <div>
                <label class="block text-sm font-black text-slate-700 mb-2">Company</label>
                <select name="company_id" class="w-full rounded-2xl border border-slate-200 px-4 py-3">
                    <option value="">Pilih Company</option>
                    @foreach ($companies as $company)
                        <option value="{{ $company->id }}" {{ old('company_id') == $company->id ? 'selected' : '' }}>
                            {{ $company->name }}
                        </option>
                    @endforeach
                </select>
                @error('company_id') <p class="text-red-600 text-sm mt-2">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-black text-slate-700 mb-2">Kategori</label>
                <select name="job_category_id" class="w-full rounded-2xl border border-slate-200 px-4 py-3">
                    <option value="">Pilih Kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ old('job_category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('job_category_id') <p class="text-red-600 text-sm mt-2">{{ $message }}</p> @enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-black text-slate-700 mb-2">Judul Lowongan</label>
                <input type="text" name="title" value="{{ old('title') }}"
                       class="w-full rounded-2xl border border-slate-200 px-4 py-3"
                       placeholder="Contoh: Junior Laravel Developer">
                @error('title') <p class="text-red-600 text-sm mt-2">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-black text-slate-700 mb-2">Lokasi</label>
                <input type="text" name="location" value="{{ old('location') }}"
                       class="w-full rounded-2xl border border-slate-200 px-4 py-3"
                       placeholder="Contoh: Yogyakarta">
                @error('location') <p class="text-red-600 text-sm mt-2">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-black text-slate-700 mb-2">Tipe Kerja</label>
                <select name="employment_type" class="w-full rounded-2xl border border-slate-200 px-4 py-3">
                    <option value="">Pilih Tipe</option>
                    <option value="full-time" {{ old('employment_type') === 'full-time' ? 'selected' : '' }}>Full-time</option>
                    <option value="part-time" {{ old('employment_type') === 'part-time' ? 'selected' : '' }}>Part-time</option>
                    <option value="internship" {{ old('employment_type') === 'internship' ? 'selected' : '' }}>Internship</option>
                    <option value="freelance" {{ old('employment_type') === 'freelance' ? 'selected' : '' }}>Freelance</option>
                    <option value="contract" {{ old('employment_type') === 'contract' ? 'selected' : '' }}>Contract</option>
                </select>
                @error('employment_type') <p class="text-red-600 text-sm mt-2">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-black text-slate-700 mb-2">Gaji Minimal</label>
                <input type="number" name="salary_min" value="{{ old('salary_min') }}"
                       class="w-full rounded-2xl border border-slate-200 px-4 py-3"
                       placeholder="Contoh: 3000000">
                @error('salary_min') <p class="text-red-600 text-sm mt-2">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-black text-slate-700 mb-2">Gaji Maksimal</label>
                <input type="number" name="salary_max" value="{{ old('salary_max') }}"
                       class="w-full rounded-2xl border border-slate-200 px-4 py-3"
                       placeholder="Contoh: 6000000">
                @error('salary_max') <p class="text-red-600 text-sm mt-2">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-black text-slate-700 mb-2">Deadline</label>
                <input type="date" name="deadline" value="{{ old('deadline') }}"
                       class="w-full rounded-2xl border border-slate-200 px-4 py-3">
                @error('deadline') <p class="text-red-600 text-sm mt-2">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-black text-slate-700 mb-2">Status</label>
                <select name="status" class="w-full rounded-2xl border border-slate-200 px-4 py-3">
                    <option value="active" {{ old('status') === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    <option value="closed" {{ old('status') === 'closed' ? 'selected' : '' }}>Closed</option>
                </select>
                @error('status') <p class="text-red-600 text-sm mt-2">{{ $message }}</p> @enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-black text-slate-700 mb-2">Deskripsi</label>
                <textarea name="description" rows="5" class="w-full rounded-2xl border border-slate-200 px-4 py-3">{{ old('description') }}</textarea>
                @error('description') <p class="text-red-600 text-sm mt-2">{{ $message }}</p> @enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-black text-slate-700 mb-2">Requirements</label>
                <textarea name="requirements" rows="5" class="w-full rounded-2xl border border-slate-200 px-4 py-3">{{ old('requirements') }}</textarea>
                @error('requirements') <p class="text-red-600 text-sm mt-2">{{ $message }}</p> @enderror
            </div>

            <div class="md:col-span-2 flex gap-3">
                <button type="submit" class="px-6 py-3 rounded-2xl bg-indigo-600 text-white font-black hover:bg-indigo-700">
                    Simpan Lowongan
                </button>

                <a href="{{ route('admin.jobs.index') }}" class="px-6 py-3 rounded-2xl bg-slate-100 text-slate-700 font-black">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

@endsection