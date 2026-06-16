@extends('layouts.admin')

@section('title', 'Tambah Kategori - CareerHub')
@section('page-title', 'Tambah Kategori')

@section('content')

<div class="max-w-3xl">
    <div class="bg-white rounded-3xl shadow p-8">
        <div class="mb-8">
            <a href="{{ route('admin.categories.index') }}" class="text-indigo-600 font-bold">
                ← Kembali ke Kategori
            </a>

            <h2 class="text-3xl font-black text-slate-900 mt-4">
                Tambah Kategori Pekerjaan
            </h2>

            <p class="text-slate-500 mt-2">
                Slug akan dibuat otomatis dari nama kategori.
            </p>
        </div>

        <form method="POST" action="{{ route('admin.categories.store') }}" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-black text-slate-700 mb-2">
                    Nama Kategori
                </label>

                <input type="text" name="name" value="{{ old('name') }}"
                       placeholder="Contoh: Information Technology"
                       class="w-full rounded-2xl border border-slate-200 px-4 py-3 focus:outline-none focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500">

                @error('name')
                    <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col md:flex-row gap-3 pt-3">
                <button type="submit"
                        class="px-6 py-3 rounded-2xl bg-indigo-600 text-white font-black hover:bg-indigo-700">
                    Simpan Kategori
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