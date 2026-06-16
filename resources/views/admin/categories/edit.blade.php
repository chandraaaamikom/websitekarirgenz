@extends('layouts.admin')

@section('title', 'Edit Kategori - CareerHub')
@section('page-title', 'Edit Kategori')

@section('content')

<div class="max-w-3xl">
    <div class="bg-white rounded-3xl shadow p-8">
        <div class="mb-8">
            <a href="{{ route('admin.categories.index') }}" class="text-indigo-600 font-bold">
                ← Kembali ke Kategori
            </a>

            <h2 class="text-3xl font-black text-slate-900 mt-4">
                Edit Kategori Pekerjaan
            </h2>

            <p class="text-slate-500 mt-2">
                Slug akan diperbarui otomatis sesuai nama kategori.
            </p>
        </div>

        <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-black text-slate-700 mb-2">
                    Nama Kategori
                </label>

                <input type="text" name="name" value="{{ old('name', $category->name) }}"
                       class="w-full rounded-2xl border border-slate-200 px-4 py-3 focus:outline-none focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500">

                @error('name')
                    <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-black text-slate-700 mb-2">
                    Slug Saat Ini
                </label>

                <input type="text" value="{{ $category->slug }}" disabled
                       class="w-full rounded-2xl border border-slate-200 bg-slate-100 px-4 py-3 text-slate-500">
            </div>

            <div class="flex flex-col md:flex-row gap-3 pt-3">
                <button type="submit"
                        class="px-6 py-3 rounded-2xl bg-indigo-600 text-white font-black hover:bg-indigo-700">
                    Update Kategori
                </button>

                <a href="{{ route('admin.categories.index') }}"
                   class="px-6 py-3 rounded-2xl bg-slate-100 text-slate-700 font-black hover:bg-slate-200 text-center">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

@endsection