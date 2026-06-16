@extends('layouts.applicant')

@section('title', 'Notifikasi')
@section('page-title', 'Notifikasi')

@section('content')

<div class="space-y-6">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl md:text-3xl font-extrabold text-slate-900">
                Notifikasi
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Informasi terbaru tentang status lamaran kamu.
            </p>
        </div>

        <form method="POST" action="{{ route('applicant.notifications.readAll') }}">
            @csrf
            @method('PUT')

            <button type="submit"
                    class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-slate-900 text-white text-sm font-bold hover:bg-slate-800 transition">
                Tandai Semua Dibaca
            </button>
        </form>
    </div>

    <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
        <div class="divide-y divide-slate-100">

            @forelse($notifications as $notification)

                <a href="{{ route('applicant.notifications.read', $notification) }}"
                   class="block p-6 hover:bg-slate-50 transition {{ $notification->read_at ? '' : 'bg-indigo-50/40' }}">

                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h3 class="font-extrabold text-slate-900">
                                {{ $notification->title }}
                            </h3>

                            <p class="text-sm text-slate-600 mt-1">
                                {{ $notification->message }}
                            </p>

                            <p class="text-xs text-slate-400 mt-2">
                                {{ $notification->created_at->diffForHumans() }}
                            </p>
                        </div>

                        @if(!$notification->read_at)
                            <span class="px-3 py-1 rounded-full bg-indigo-600 text-white text-xs font-bold">
                                Baru
                            </span>
                        @endif
                    </div>

                </a>

            @empty
                <div class="p-10 text-center">
                    <p class="font-bold text-slate-600">
                        Belum ada notifikasi.
                    </p>
                </div>
            @endforelse

        </div>

        @if($notifications->hasPages())
            <div class="p-5 border-t border-slate-100">
                {{ $notifications->links() }}
            </div>
        @endif
    </div>

</div>

@endsection