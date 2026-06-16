@extends('layouts.admin')

@section('title', 'Admin Dashboard - CareerHub')
@section('page-title', 'Dashboard Admin')

@section('content')

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">
    <div class="bg-white rounded-3xl shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-slate-500 font-bold">Total Lowongan</p>
                <h2 class="text-4xl font-black text-slate-900 mt-2">{{ $totalJobs }}</h2>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-indigo-100 text-indigo-700 flex items-center justify-center text-2xl">
                💼
            </div>
        </div>
    </div>

    <div class="bg-white rounded-3xl shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-slate-500 font-bold">Total Perusahaan</p>
                <h2 class="text-4xl font-black text-slate-900 mt-2">{{ $totalCompanies }}</h2>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-green-100 text-green-700 flex items-center justify-center text-2xl">
                🏢
            </div>
        </div>
    </div>

    <div class="bg-white rounded-3xl shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-slate-500 font-bold">Total Pelamar</p>
                <h2 class="text-4xl font-black text-slate-900 mt-2">{{ $totalApplicants }}</h2>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-yellow-100 text-yellow-700 flex items-center justify-center text-2xl">
                👤
            </div>
        </div>
    </div>

    <div class="bg-white rounded-3xl shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-slate-500 font-bold">Total Lamaran</p>
                <h2 class="text-4xl font-black text-slate-900 mt-2">{{ $totalApplications }}</h2>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-red-100 text-red-700 flex items-center justify-center text-2xl">
                📩
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 xl:grid-cols-2 gap-6 mt-8">
    <div class="bg-white rounded-3xl shadow overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="text-xl font-black text-slate-900">Company Pending Verification</h2>
                <p class="text-sm text-slate-500 mt-1">Perusahaan yang menunggu verifikasi admin.</p>
            </div>
        </div>

        <div class="divide-y divide-slate-100">
            @forelse ($pendingCompanies as $company)
                <div class="p-6 flex items-center gap-4">
                    <img src="{{ $company->logo_url ?: 'https://placehold.co/100x100?text=C' }}"
                         class="w-14 h-14 rounded-2xl object-cover bg-slate-100"
                         alt="{{ $company->name }}">

                    <div class="flex-1">
                        <p class="font-black text-slate-900">{{ $company->name }}</p>
                        <p class="text-sm text-slate-500">{{ $company->email }}</p>
                    </div>

                    <span class="px-3 py-1 rounded-full bg-yellow-50 text-yellow-700 text-xs font-black">
                        Pending
                    </span>
                </div>
            @empty
                <div class="p-8 text-center text-slate-500">
                    Tidak ada company pending.
                </div>
            @endforelse
        </div>
    </div>

    <div class="bg-white rounded-3xl shadow overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-100">
            <h2 class="text-xl font-black text-slate-900">Lowongan Terbaru</h2>
            <p class="text-sm text-slate-500 mt-1">Data lowongan terbaru di CareerHub.</p>
        </div>

        <div class="divide-y divide-slate-100">
            @forelse ($latestJobs as $job)
                <div class="p-6">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="font-black text-slate-900">{{ $job->title }}</p>
                            <p class="text-sm text-slate-500 mt-1">
                                {{ $job->company->name ?? '-' }} • {{ $job->category->name ?? '-' }}
                            </p>
                        </div>

                        @php
                            $statusClass = match ($job->status) {
                                'active' => 'bg-green-50 text-green-700',
                                'inactive' => 'bg-yellow-50 text-yellow-700',
                                'closed' => 'bg-red-50 text-red-700',
                                default => 'bg-slate-100 text-slate-700',
                            };
                        @endphp

                        <span class="px-3 py-1 rounded-full text-xs font-black {{ $statusClass }}">
                            {{ ucfirst($job->status) }}
                        </span>
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-slate-500">
                    Belum ada lowongan.
                </div>
            @endforelse
        </div>
    </div>
</div>

<div class="bg-white rounded-3xl shadow overflow-hidden mt-8">
    <div class="px-6 py-5 border-b border-slate-100">
        <h2 class="text-xl font-black text-slate-900">Lamaran Terbaru</h2>
        <p class="text-sm text-slate-500 mt-1">Aktivitas lamaran terbaru dari applicant.</p>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500">
                <tr>
                    <th class="text-left px-6 py-4 font-black">Applicant</th>
                    <th class="text-left px-6 py-4 font-black">Lowongan</th>
                    <th class="text-left px-6 py-4 font-black">Company</th>
                    <th class="text-left px-6 py-4 font-black">Status</th>
                    <th class="text-left px-6 py-4 font-black">Tanggal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($latestApplications as $application)
                    <tr>
                        <td class="px-6 py-4 font-bold text-slate-900">
                            {{ $application->applicant->name ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-slate-600">
                            {{ $application->job->title ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-slate-600">
                            {{ $application->job->company->name ?? '-' }}
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 text-xs font-black">
                                {{ ucfirst($application->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-slate-500">
                            {{ $application->created_at->format('d M Y') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center text-slate-500">
                            Belum ada lamaran.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection