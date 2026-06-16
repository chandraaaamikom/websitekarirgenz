@extends('layouts.applicant')

@section('title', 'Lamaran Saya - CareerHub')
@section('page-title', 'Lamaran Saya')

@section('content')

<div class="bg-white rounded-3xl shadow p-6 mb-6">
    <h2 class="text-2xl font-black text-slate-900">Riwayat Lamaran</h2>
    <p class="text-slate-500 mt-1">Pantau status lamaran pekerjaan kamu.</p>

    <form method="GET" action="{{ route('applicant.applications.index') }}" class="mt-6 grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="md:col-span-2">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Cari lowongan, company, lokasi..."
                   class="w-full rounded-2xl border border-slate-200 px-4 py-3">
        </div>

        <div>
            <select name="status" class="w-full rounded-2xl border border-slate-200 px-4 py-3">
                <option value="">Semua Status</option>
                <option value="submitted" {{ request('status') === 'submitted' ? 'selected' : '' }}>Submitted</option>
                <option value="reviewed" {{ request('status') === 'reviewed' ? 'selected' : '' }}>Reviewed</option>
                <option value="interview" {{ request('status') === 'interview' ? 'selected' : '' }}>Interview</option>
                <option value="accepted" {{ request('status') === 'accepted' ? 'selected' : '' }}>Accepted</option>
                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
            </select>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="px-5 py-3 rounded-2xl bg-slate-950 text-white font-black">
                Filter
            </button>

            <a href="{{ route('applicant.applications.index') }}" class="px-5 py-3 rounded-2xl bg-slate-100 text-slate-700 font-black">
                Reset
            </a>
        </div>
    </form>
</div>

<div class="bg-white rounded-3xl shadow overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500">
                <tr>
                    <th class="text-left px-6 py-4 font-black">No</th>
                    <th class="text-left px-6 py-4 font-black">Lowongan</th>
                    <th class="text-left px-6 py-4 font-black">Company</th>
                    <th class="text-left px-6 py-4 font-black">Kategori</th>
                    <th class="text-left px-6 py-4 font-black">Status</th>
                    <th class="text-left px-6 py-4 font-black">Tanggal</th>
                    <th class="text-right px-6 py-4 font-black">Aksi</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">
                @forelse ($applications as $application)
                    @php
                        $statusClass = match ($application->status) {
                            'submitted' => 'bg-slate-100 text-slate-700',
                            'reviewed' => 'bg-indigo-50 text-indigo-700',
                            'interview' => 'bg-yellow-50 text-yellow-700',
                            'accepted' => 'bg-green-50 text-green-700',
                            'rejected' => 'bg-red-50 text-red-700',
                            default => 'bg-slate-100 text-slate-700',
                        };
                    @endphp

                    <tr class="hover:bg-slate-50">
                        <td class="px-6 py-4 text-slate-500">{{ $applications->firstItem() + $loop->index }}</td>

                        <td class="px-6 py-4">
                            <p class="font-black text-slate-900">{{ $application->job->title ?? '-' }}</p>
                            <p class="text-xs text-slate-500">{{ $application->job->location ?? '-' }}</p>
                        </td>

                        <td class="px-6 py-4 text-slate-600">{{ $application->job->company->name ?? '-' }}</td>

                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full bg-indigo-50 text-indigo-700 text-xs font-black">
                                {{ $application->job->category->name ?? '-' }}
                            </span>
                        </td>

                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full text-xs font-black {{ $statusClass }}">
                                {{ ucfirst($application->status) }}
                            </span>
                        </td>

                        <td class="px-6 py-4 text-slate-500">
                            {{ $application->created_at->format('d M Y') }}
                        </td>

                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('applicant.applications.show', $application) }}"
                               class="px-4 py-2 rounded-xl bg-indigo-50 text-indigo-700 font-black">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-10 text-center text-slate-500">
                            Belum ada riwayat lamaran.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="px-6 py-5 border-t border-slate-100">
        {{ $applications->links() }}
    </div>
</div>

@endsection