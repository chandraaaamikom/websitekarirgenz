@extends('layouts.admin')

@section('title', 'Data Lamaran')
@section('page-title', 'Data Lamaran')

@section('content')

@php
    $applications = $applications ?? collect();
    $jobs = $jobs ?? collect();

    $totalApplications = $totalApplications ?? 0;
    $submittedApplications = $submittedApplications ?? 0;
    $reviewedApplications = $reviewedApplications ?? 0;
    $interviewApplications = $interviewApplications ?? 0;
    $acceptedApplications = $acceptedApplications ?? 0;
    $rejectedApplications = $rejectedApplications ?? 0;
@endphp

<div class="space-y-6 max-w-full overflow-hidden">

    <div class="flex flex-col 2xl:flex-row 2xl:items-center 2xl:justify-between gap-4">
        <div class="min-w-0">
            <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900 tracking-tight">
                Data Lamaran
            </h1>

            <p class="text-sm font-medium text-slate-500 mt-1">
                Pantau seluruh lamaran applicant yang masuk ke lowongan CareerHub.
            </p>

            <div class="mt-4 flex flex-wrap gap-2">
                <a href="{{ route('admin.applications.export.excel') }}"
                   class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-emerald-600 text-white text-sm font-bold hover:bg-emerald-700 transition">
                    Download Excel
                </a>

                <a href="{{ route('admin.applications.print.pdf') }}"
                   target="_blank"
                   class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-slate-900 text-white text-sm font-bold hover:bg-slate-800 transition">
                    Print PDF
                </a>
            </div>
        </div>

        <div class="w-fit rounded-2xl bg-white border border-slate-200 px-5 py-3 shadow-sm shrink-0">
            <p class="text-sm font-bold text-slate-500">
                Total Lamaran:
                <span class="text-slate-950">
                    {{ $totalApplications }}
                </span>
            </p>
        </div>
    </div>

    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4">
        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                Submitted
            </p>

            <p class="text-3xl font-extrabold text-slate-900 mt-2">
                {{ $submittedApplications }}
            </p>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                Reviewed
            </p>

            <p class="text-3xl font-extrabold text-indigo-600 mt-2">
                {{ $reviewedApplications }}
            </p>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                Interview
            </p>

            <p class="text-3xl font-extrabold text-blue-600 mt-2">
                {{ $interviewApplications }}
            </p>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                Accepted
            </p>

            <p class="text-3xl font-extrabold text-emerald-600 mt-2">
                {{ $acceptedApplications }}
            </p>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
            <p class="text-xs font-extrabold text-slate-400 uppercase tracking-wider">
                Rejected
            </p>

            <p class="text-3xl font-extrabold text-rose-600 mt-2">
                {{ $rejectedApplications }}
            </p>
        </div>
    </section>

    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden max-w-full">

        <div class="p-5 border-b border-slate-100 bg-slate-50/50 flex flex-col 2xl:flex-row gap-4 2xl:justify-between 2xl:items-center">
            <div class="min-w-0">
                <h2 class="text-sm font-bold text-slate-900 uppercase tracking-wider">
                    Manajemen Lamaran
                </h2>

                <p class="text-sm text-slate-500 mt-1">
                    Cari, filter, dan ubah status lamaran applicant.
                </p>
            </div>

            <form method="GET"
                  action="{{ route('admin.applications.index') }}"
                  class="w-full 2xl:w-auto grid grid-cols-1 md:grid-cols-5 gap-3">

                <div class="relative md:col-span-2">
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari applicant, email, lowongan, company, lokasi..."
                           class="w-full pl-9 pr-4 py-2.5 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 font-medium">

                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z">
                            </path>
                        </svg>
                    </div>
                </div>

                <select name="status"
                        class="w-full px-4 py-2.5 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 font-medium">
                    <option value="">Semua Status</option>
                    <option value="submitted" {{ request('status') === 'submitted' ? 'selected' : '' }}>Submitted</option>
                    <option value="reviewed" {{ request('status') === 'reviewed' ? 'selected' : '' }}>Reviewed</option>
                    <option value="interview" {{ request('status') === 'interview' ? 'selected' : '' }}>Interview</option>
                    <option value="accepted" {{ request('status') === 'accepted' ? 'selected' : '' }}>Accepted</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>

                <select name="job_id"
                        class="w-full px-4 py-2.5 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 font-medium">
                    <option value="">Semua Lowongan</option>

                    @foreach($jobs as $job)
                        <option value="{{ $job->id }}" {{ request('job_id') == $job->id ? 'selected' : '' }}>
                            {{ $job->title }}
                        </option>
                    @endforeach
                </select>

                <div class="flex gap-2">
                    <button type="submit"
                            class="flex-1 px-4 py-2.5 rounded-xl bg-slate-900 text-white text-sm font-bold hover:bg-slate-800 transition">
                        Filter
                    </button>

                    @if(request('search') || request('status') || request('job_id'))
                        <a href="{{ route('admin.applications.index') }}"
                           class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-bold hover:bg-slate-200 transition">
                            Reset
                        </a>
                    @endif
                </div>

            </form>
        </div>

        <div class="w-full overflow-x-auto">
            <table class="w-full table-fixed text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-xs font-bold text-slate-400 uppercase tracking-wider">
                        <th class="py-4 px-3 w-[4%]">No</th>
                        <th class="py-4 px-3 w-[18%]">Applicant</th>
                        <th class="py-4 px-3 w-[16%]">Lowongan</th>
                        <th class="py-4 px-3 w-[13%]">Company</th>
                        <th class="py-4 px-3 w-[9%]">Lokasi</th>
                        <th class="py-4 px-3 w-[14%]">Cover</th>
                        <th class="py-4 px-3 w-[7%]">CV</th>
                        <th class="py-4 px-3 w-[11%]">Status</th>
                        <th class="py-4 px-3 w-[8%]">Tanggal</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 text-sm font-medium text-slate-700">

                    @forelse($applications as $application)

                        @php
                            $status = strtolower($application->status ?? 'submitted');

                            $statusClass = match ($status) {
                                'submitted' => 'bg-slate-50 text-slate-700 border-slate-200',
                                'reviewed' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                'interview' => 'bg-blue-50 text-blue-700 border-blue-200',
                                'accepted' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'rejected' => 'bg-rose-50 text-rose-700 border-rose-200',
                                default => 'bg-slate-50 text-slate-700 border-slate-200',
                            };

                            $cvUrl = $application->applicant->cv_url ?? null;

                            if ($cvUrl) {
                                $cvLink = str_starts_with($cvUrl, 'http') ? $cvUrl : asset($cvUrl);
                            } else {
                                $cvLink = null;
                            }
                        @endphp

                        <tr class="hover:bg-slate-50/80 transition-colors">

                            <td class="py-4 px-3 text-slate-400">
                                @if(method_exists($applications, 'firstItem'))
                                    {{ $applications->firstItem() + $loop->index }}
                                @else
                                    {{ $loop->iteration }}
                                @endif
                            </td>

                            <td class="py-4 px-3">
                                <div class="flex items-start gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-700 border border-indigo-100 flex items-center justify-center font-extrabold shrink-0">
                                        {{ strtoupper(substr($application->applicant->name ?? 'A', 0, 1)) }}
                                    </div>

                                    <div class="min-w-0">
                                        <div class="text-slate-900 font-extrabold leading-snug truncate">
                                            {{ $application->applicant->name ?? '-' }}
                                        </div>

                                        <div class="text-xs text-slate-400 mt-1 truncate">
                                            {{ $application->applicant->user->email ?? '-' }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <td class="py-4 px-3">
                                <div class="text-slate-700 font-bold leading-snug break-words">
                                    {{ $application->job->title ?? '-' }}
                                </div>

                                <div class="text-xs text-slate-400 mt-1 break-words">
                                    {{ $application->job->category->name ?? 'Umum' }}
                                </div>
                            </td>

                            <td class="py-4 px-3">
                                <div class="text-slate-700 font-bold leading-snug break-words">
                                    {{ $application->job->company->name ?? '-' }}
                                </div>
                            </td>

                            <td class="py-4 px-3">
                                <div class="text-slate-700 font-bold leading-snug break-words">
                                    {{ $application->job->location ?? '-' }}
                                </div>
                            </td>

                            <td class="py-4 px-3">
                                <div class="text-slate-600 line-clamp-2 break-words">
                                    {{ $application->cover_letter ?: '-' }}
                                </div>
                            </td>

                            <td class="py-4 px-3">
                                @if($cvLink)
                                    <a href="{{ $cvLink }}"
                                       target="_blank"
                                       class="inline-flex items-center justify-center px-2.5 py-1.5 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 rounded-lg text-xs font-bold transition-colors">
                                        CV
                                    </a>
                                @else
                                    <span class="inline-flex items-center justify-center px-2.5 py-1.5 bg-slate-100 text-slate-400 rounded-lg text-xs font-bold">
                                        -
                                    </span>
                                @endif
                            </td>

                            <td class="py-4 px-3">
                                <form method="POST" action="{{ route('admin.applications.update', $application) }}">
                                    @csrf
                                    @method('PUT')

                                    <select name="status"
                                            onchange="this.form.submit()"
                                            class="w-full px-2 py-2 text-xs font-bold rounded-xl border {{ $statusClass }} focus:outline-none focus:ring-2 focus:ring-indigo-100">
                                        <option value="submitted" {{ $status === 'submitted' ? 'selected' : '' }}>Submitted</option>
                                        <option value="reviewed" {{ $status === 'reviewed' ? 'selected' : '' }}>Reviewed</option>
                                        <option value="interview" {{ $status === 'interview' ? 'selected' : '' }}>Interview</option>
                                        <option value="accepted" {{ $status === 'accepted' ? 'selected' : '' }}>Accepted</option>
                                        <option value="rejected" {{ $status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                                    </select>
                                </form>
                            </td>

                            <td class="py-4 px-3">
                                @if($application->created_at)
                                    <div class="text-slate-700 font-bold text-xs leading-tight whitespace-nowrap">
                                        {{ $application->created_at->format('d/m/y') }}
                                    </div>

                                    <div class="text-[11px] text-slate-400 mt-1 leading-tight whitespace-nowrap">
                                        {{ $application->created_at->format('H:i') }}
                                    </div>
                                @else
                                    <span class="text-slate-400 text-xs font-semibold">
                                        -
                                    </span>
                                @endif
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="py-12 px-6 text-center">
                                <div class="max-w-sm mx-auto">
                                    <div class="w-14 h-14 mx-auto rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mb-4">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293L7.293 13.293A1 1 0 006.586 13H4">
                                            </path>
                                        </svg>
                                    </div>

                                    <p class="font-extrabold text-slate-700">
                                        Belum ada data lamaran
                                    </p>

                                    <p class="text-sm text-slate-400 mt-1">
                                        Data lamaran akan tampil setelah applicant melamar lowongan.
                                    </p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        @if(method_exists($applications, 'hasPages') && $applications->hasPages())
            <div class="p-5 border-t border-slate-100 bg-slate-50/30">
                {{ $applications->withQueryString()->links() }}
            </div>
        @endif

    </div>

</div>

@endsection