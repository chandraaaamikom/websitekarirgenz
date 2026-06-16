@extends('layouts.admin')

@section('title', 'Kategori Pekerjaan')
@section('page-title', 'Kategori Pekerjaan')

@section('content')

<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-4">
        <div>
            <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900 tracking-tight">
                Kategori Pekerjaan
            </h1>

            <p class="text-sm font-medium text-slate-500 mt-1">
                Kelola pembagian kategori lowongan kerja yang tersedia di CareerHub.
            </p>
        </div>

        <a href="{{ route('admin.categories.create') }}"
           class="inline-flex items-center justify-center px-4 py-2.5 bg-indigo-600 text-white font-bold text-sm rounded-xl hover:bg-indigo-700 shadow-md shadow-indigo-600/10 transition-all hover:-translate-y-0.5">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                      d="M12 4v16m8-8H4">
                </path>
            </svg>
            Tambah Kategori
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">

        <div class="p-5 border-b border-slate-100 bg-slate-50/50 flex flex-col lg:flex-row gap-4 lg:justify-between lg:items-center">
            <div>
                <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">
                    Daftar Kategori
                </h2>

                <p class="text-sm text-slate-500 mt-1">
                    Data kategori digunakan untuk filter lowongan pada halaman publik.
                </p>
            </div>

            <form method="GET"
                  action="{{ route('admin.categories.index') }}"
                  class="w-full lg:w-auto flex flex-col sm:flex-row gap-3">

                <div class="relative w-full sm:w-80">
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari nama kategori atau slug..."
                           class="w-full pl-9 pr-4 py-2.5 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 font-medium">

                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z">
                            </path>
                        </svg>
                    </div>
                </div>

                <button type="submit"
                        class="px-4 py-2.5 rounded-xl bg-slate-900 text-white text-sm font-bold hover:bg-slate-800 transition">
                    Cari
                </button>

                @if(request('search'))
                    <a href="{{ route('admin.categories.index') }}"
                       class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-bold hover:bg-slate-200 transition text-center">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">

                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-xs font-bold text-slate-400 uppercase tracking-wider">
                        <th class="py-4 px-6 w-20">
                            No
                        </th>

                        <th class="py-4 px-6">
                            Nama Kategori
                        </th>

                        <th class="py-4 px-6">
                            Slug
                        </th>

                        <th class="py-4 px-6">
                            Status
                        </th>

                        <th class="py-4 px-6 text-center w-44">
                            Aksi
                        </th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 text-sm font-medium text-slate-700">
                    @forelse($categories as $category)
                        <tr class="hover:bg-slate-50/80 transition-colors">

                            <td class="py-4 px-6 text-slate-400">
                                @if(method_exists($categories, 'firstItem'))
                                    {{ $categories->firstItem() + $loop->index }}
                                @else
                                    {{ $loop->iteration }}
                                @endif
                            </td>

                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-700 border border-indigo-100 flex items-center justify-center font-extrabold">
                                        {{ strtoupper(substr($category->name, 0, 1)) }}
                                    </div>

                                    <div>
                                        <p class="text-slate-900 font-extrabold">
                                            {{ $category->name }}
                                        </p>

                                        <p class="text-xs text-slate-400 mt-0.5">
                                            ID: {{ $category->id }}
                                        </p>
                                    </div>
                                </div>
                            </td>

                            <td class="py-4 px-6">
                                <span class="inline-flex items-center px-3 py-1 rounded-lg bg-slate-100 text-slate-600 text-xs font-bold">
                                    {{ $category->slug ?? '-' }}
                                </span>
                            </td>

                            <td class="py-4 px-6">
                                <span class="inline-flex items-center px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-100 text-xs font-bold">
                                    Aktif
                                </span>
                            </td>

                            <td class="py-4 px-6">
                                <div class="flex items-center justify-center gap-2">

                                    <a href="{{ route('admin.categories.edit', $category) }}"
                                       class="inline-flex items-center px-3 py-1.5 bg-slate-100 hover:bg-indigo-50 text-slate-600 hover:text-indigo-600 rounded-lg text-xs font-bold transition-colors">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.categories.destroy', $category) }}"
                                          method="POST"
                                          onsubmit="return confirm('Apakah kamu yakin ingin menghapus kategori ini?')"
                                          class="inline">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="inline-flex items-center px-3 py-1.5 bg-slate-100 hover:bg-rose-50 text-slate-600 hover:text-rose-600 rounded-lg text-xs font-bold transition-colors">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 px-6 text-center">
                                <div class="max-w-sm mx-auto">
                                    <div class="w-14 h-14 mx-auto rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mb-4">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M7 7h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                            </path>
                                        </svg>
                                    </div>

                                    <p class="font-extrabold text-slate-700">
                                        Data kategori tidak ditemukan
                                    </p>

                                    <p class="text-sm text-slate-400 mt-1">
                                        Tambahkan kategori baru agar lowongan bisa dikelompokkan dengan rapi.
                                    </p>

                                    <a href="{{ route('admin.categories.create') }}"
                                       class="inline-flex mt-5 px-4 py-2.5 rounded-xl bg-indigo-600 text-white text-sm font-bold hover:bg-indigo-700">
                                        Tambah Kategori
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        @if(method_exists($categories, 'hasPages') && $categories->hasPages())
            <div class="p-5 border-t border-slate-100 bg-slate-50/30">
                {{ $categories->withQueryString()->links() }}
            </div>
        @endif

    </div>

</div>

@endsection