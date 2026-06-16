@extends('layouts.admin')

@section('title', 'Edit Lowongan - CareerHub')
@section('page-title', 'Edit Lowongan')

@section('content')

<div class="max-w-5xl">
    <div class="bg-white rounded-3xl shadow p-8">
        <a href="{{ route('admin.jobs.index') }}" class="text-indigo-600 font-bold">
            ← Kembali ke Lowongan
        </a>

        <h2 class="text-3xl font-black text-slate-900 mt-4">Edit Lowongan</h2>
        <p class="text-slate-500 mt-2">Perbarui data lowongan dan status publikasinya.</p>

        <form method="POST" action="{{ route('admin.jobs.update', $job) }}" class="grid grid-cols-1 md:grid-cols-2 gap-5 mt-8">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-black text-slate-700 mb-2">Company</label>
                <select name="company_id" class="w-full rounded-2xl border border-slate-200 px-4 py-3">
                    @foreach ($companies as $company)
                        <option value="{{ $company->id }}" {{ old('company_id', $job->company_id) == $company->id ? 'selected' : '' }}>
                            {{ $company->name }}
                        </option>
                    @endforeach
                </select>
                @error('company_id') <p class="text-red-600 text-sm mt-2">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-black text-slate-700 mb-2">Kategori</label>
                <select name="job_category_id" class="w-full rounded-2xl border border-slate-200 px-4 py-3">
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ old('job_category_id', $job->job_category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('job_category_id') <p class="text-red-600 text-sm mt-2">{{ $message }}</p> @enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-black text-slate-700 mb-2">Judul Lowongan</label>
                <input type="text" name="title" value="{{ old('title', $job->title) }}"
                       class="w-full rounded-2xl border border-slate-200 px-4 py-3">
                @error('title') <p class="text-red-600 text-sm mt-2">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-black text-slate-700 mb-2">Lokasi</label>
                <input type="text" name="location" value="{{ old('location', $job->location) }}"
                       class="w-full rounded-2xl border border-slate-200 px-4 py-3">
                @error('location') <p class="text-red-600 text-sm mt-2">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-black text-slate-700 mb-2">Tipe Kerja</label>
                <select name="employment_type" class="w-full rounded-2xl border border-slate-200 px-4 py-3">
                    <option value="full-time" {{ old('employment_type', $job->employment_type) === 'full-time' ? 'selected' : '' }}>Full-time</option>
                    <option value="part-time" {{ old('employment_type', $job->employment_type) === 'part-time' ? 'selected' : '' }}>Part-time</option>
                    <option value="internship" {{ old('employment_type', $job->employment_type) === 'internship' ? 'selected' : '' }}>Internship</option>
                    <option value="freelance" {{ old('employment_type', $job->employment_type) === 'freelance' ? 'selected' : '' }}>Freelance</option>
                    <option value="contract" {{ old('employment_type', $job->employment_type) === 'contract' ? 'selected' : '' }}>Contract</option>
                </select>
                @error('employment_type') <p class="text-red-600 text-sm mt-2">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-black text-slate-700 mb-2">Gaji Minimal</label>
                <input type="number" name="salary_min" value="{{ old('salary_min', $job->salary_min) }}"
                       class="w-full rounded-2xl border border-slate-200 px-4 py-3">
                @error('salary_min') <p class="text-red-600 text-sm mt-2">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-black text-slate-700 mb-2">Gaji Maksimal</label>
                <input type="number" name="salary_max" value="{{ old('salary_max', $job->salary_max) }}"
                       class="w-full rounded-2xl border border-slate-200 px-4 py-3">
                @error('salary_max') <p class="text-red-600 text-sm mt-2">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-black text-slate-700 mb-2">Deadline</label>
                <input type="date" name="deadline" value="{{ old('deadline', $job->deadline ? $job->deadline->format('Y-m-d') : '') }}"
                       class="w-full rounded-2xl border border-slate-200 px-4 py-3">
                @error('deadline') <p class="text-red-600 text-sm mt-2">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-black text-slate-700 mb-2">Status</label>
                <select name="status" class="w-full rounded-2xl border border-slate-200 px-4 py-3">
                    <option value="active" {{ old('status', $job->status) === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ old('status', $job->status) === 'inactive' ? 'selected' : '' }}>Inactive</option>
                    <option value="closed" {{ old('status', $job->status) === 'closed' ? 'selected' : '' }}>Closed</option>
                </select>
                @error('status') <p class="text-red-600 text-sm mt-2">{{ $message }}</p> @enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-black text-slate-700 mb-2">Deskripsi</label>
                <textarea name="description" rows="5" class="w-full rounded-2xl border border-slate-200 px-4 py-3">{{ old('description', $job->description) }}</textarea>
                @error('description') <p class="text-red-600 text-sm mt-2">{{ $message }}</p> @enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-black text-slate-700 mb-2">Requirements</label>
                <textarea name="requirements" rows="5" class="w-full rounded-2xl border border-slate-200 px-4 py-3">{{ old('requirements', $job->requirements) }}</textarea>
                @error('requirements') <p class="text-red-600 text-sm mt-2">{{ $message }}</p> @enderror
            </div>

            <div class="md:col-span-2 flex gap-3">
                <button type="submit" class="px-6 py-3 rounded-2xl bg-indigo-600 text-white font-black hover:bg-indigo-700">
                    Update Lowongan
                </button>

                <a href="{{ route('admin.jobs.index') }}" class="px-6 py-3 rounded-2xl bg-slate-100 text-slate-700 font-black">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

@endsection