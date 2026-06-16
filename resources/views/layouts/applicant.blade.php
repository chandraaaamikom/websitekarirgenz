<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Applicant Dashboard') - CareerHub</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>

    @stack('styles')
</head>

<body class="bg-slate-100 text-slate-900 overflow-x-hidden">

@php
    $user = auth()->user();

    $menuBase = 'flex items-center gap-3 px-5 py-3.5 rounded-2xl text-sm font-extrabold transition';
    $menuActive = 'bg-indigo-600 text-white shadow-lg shadow-indigo-900/30';
    $menuNormal = 'text-slate-300 hover:bg-white/10 hover:text-white';

    $iconBase = 'w-5 h-5 shrink-0';
@endphp

<div class="min-h-screen flex">

    <aside id="sidebar"
           class="fixed inset-y-0 left-0 z-40 w-72 bg-slate-950 text-white flex flex-col transform -translate-x-full lg:translate-x-0 transition-transform duration-300">

        <div class="h-24 flex items-center px-6 border-b border-white/10">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-2xl bg-indigo-600 flex items-center justify-center shadow-lg shadow-indigo-900/40">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                        </path>
                    </svg>
                </div>

                <div>
                    <div class="flex items-center gap-2">
                        <h1 class="text-2xl font-black leading-none">
                            CareerHub
                        </h1>

                        <span class="px-2 py-0.5 rounded-md bg-indigo-500/20 text-indigo-500 text-[9px] font-black uppercase">
                            Applicant
                        </span>
                    </div>

                    <p class="text-xs text-slate-400 font-semibold mt-1">
                        Applicant Panel
                    </p>
                </div>
            </div>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-8 overflow-y-auto">

            <div class="space-y-2">
                <a href="{{ route('applicant.dashboard') }}"
                   class="{{ $menuBase }} {{ request()->routeIs('applicant.dashboard') ? $menuActive : $menuNormal }}">
                    <svg class="{{ $iconBase }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 5a1 1 0 011-1h4a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm10 0a1 1 0 011-1h4a1 1 0 011 1v3a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 16a1 1 0 011-1h4a1 1 0 011 1v3a1 1 0 01-1 1H5a1 1 0 01-1-1v-3zm10-3a1 1 0 011-1h4a1 1 0 011 1v6a1 1 0 01-1 1h-4a1 1 0 01-1-1v-6z">
                        </path>
                    </svg>
                    <span>Dashboard</span>
                </a>
            </div>

            <div>
                <p class="px-5 mb-3 text-xs font-black uppercase tracking-wider text-slate-500">
                    Aktivitas Karier
                </p>

                <div class="space-y-2">
                    <a href="{{ route('jobs.index') }}"
                       class="{{ $menuBase }} {{ request()->routeIs('jobs.*') ? $menuActive : $menuNormal }}">
                        <svg class="{{ $iconBase }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M21 21l-4.35-4.35m1.6-5.15a6.75 6.75 0 11-13.5 0 6.75 6.75 0 0113.5 0z">
                            </path>
                        </svg>
                        <span>Cari Lowongan</span>
                    </a>

                    <a href="{{ route('applicant.applications.index') }}"
                       class="{{ $menuBase }} {{ request()->routeIs('applicant.applications.*') ? $menuActive : $menuNormal }}">
                        <svg class="{{ $iconBase }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 12h6m-6 4h6M7 4h7l5 5v11a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2z">
                            </path>
                        </svg>
                        <span>Lamaran Saya</span>
                    </a>

                    <a href="{{ route('applicant.bookmarks.index') }}"
                       class="{{ $menuBase }} {{ request()->routeIs('applicant.bookmarks.*') ? $menuActive : $menuNormal }}">
                        <svg class="{{ $iconBase }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-4-7 4V5z">
                            </path>
                        </svg>
                        <span>Bookmark</span>
                    </a>

                    @if(\Illuminate\Support\Facades\Route::has('applicant.notifications.index'))
                        <a href="{{ route('applicant.notifications.index') }}"
                           class="{{ $menuBase }} {{ request()->routeIs('applicant.notifications.*') ? $menuActive : $menuNormal }}">
                            <svg class="{{ $iconBase }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0a3 3 0 11-6 0m6 0H9">
                                </path>
                            </svg>
                            <span>Notifikasi</span>
                        </a>
                    @endif
                </div>
            </div>

            <div>
                <p class="px-5 mb-3 text-xs font-black uppercase tracking-wider text-slate-500">
                    Akun
                </p>

                <div class="space-y-2">
                    <a href="{{ route('applicant.profile.edit') }}"
                       class="{{ $menuBase }} {{ request()->routeIs('applicant.profile.*') ? $menuActive : $menuNormal }}">
                        <svg class="{{ $iconBase }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M5.121 17.804A8.966 8.966 0 0112 15c2.21 0 4.236.8 5.879 2.129M15 11a3 3 0 11-6 0 3 3 0 016 0z">
                            </path>
                        </svg>
                        <span>Profil Saya</span>
                    </a>

                    @if(\Illuminate\Support\Facades\Route::has('password.edit'))
                        <a href="{{ route('password.edit') }}"
                           class="{{ $menuBase }} {{ request()->routeIs('password.*') ? $menuActive : $menuNormal }}">
                            <svg class="{{ $iconBase }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 11c1.104 0 2-.896 2-2V7a2 2 0 10-4 0v2c0 1.104.896 2 2 2zm6 0H6a2 2 0 00-2 2v7h16v-7a2 2 0 00-2-2z">
                                </path>
                            </svg>
                            <span>Ubah Password</span>
                        </a>
                    @endif
                </div>
            </div>

        </nav>

        <div class="p-4 border-t border-white/10 space-y-2">
            <a href="{{ route('home') }}"
               class="{{ $menuBase }} {{ $menuNormal }}">
                <svg class="{{ $iconBase }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M13.5 6H18m0 0v4.5M18 6l-7.5 7.5M6 8.25V18h9.75">
                    </path>
                </svg>
                <span>Lihat Website Utama</span>
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit"
                        class="w-full flex items-center gap-3 px-5 py-3.5 rounded-2xl text-sm font-extrabold text-rose-300 hover:bg-rose-500/10 hover:text-rose-200 transition">
                    <svg class="{{ $iconBase }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6A2.25 2.25 0 005.25 5.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3-3h-9m9 0l-3-3m3 3l-3 3">
                        </path>
                    </svg>
                    <span>Logout</span>
                </button>
            </form>
        </div>

    </aside>

    <div class="flex-1 lg:ml-72 min-h-screen">

        <header class="h-24 bg-white border-b border-slate-200 flex items-center justify-between px-4 lg:px-8 sticky top-0 z-30">
            <div class="flex items-center min-w-0">
                <button type="button"
                        onclick="toggleSidebar()"
                        class="lg:hidden mr-4 w-10 h-10 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center hover:bg-slate-200 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 6h16M4 12h16M4 18h16">
                        </path>
                    </svg>
                </button>

                <div class="min-w-0">
                    <h2 class="text-lg font-extrabold text-slate-800 truncate">
                        @yield('page-title', 'Dashboard Applicant')
                    </h2>

                    <p class="text-sm text-slate-500 font-medium mt-1 hidden sm:block">
                        Kelola profil, lamaran, dan bookmark lowongan.
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <div class="text-right hidden sm:block">
                    <p class="text-sm font-extrabold text-slate-900">
                        {{ $user->name ?? 'Applicant' }}
                    </p>

                    <p class="text-sm text-slate-500">
                        {{ $user->email ?? '-' }}
                    </p>
                </div>

                <div class="w-12 h-12 rounded-2xl bg-indigo-100 text-indigo-700 flex items-center justify-center font-black">
                    {{ strtoupper(substr($user->name ?? 'A', 0, 1)) }}
                </div>
            </div>
        </header>

        <main class="p-4 lg:p-8">

            @if(session('success'))
                <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-emerald-700 font-semibold">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 px-5 py-4 text-rose-700 font-semibold">
                    {{ session('error') }}
                </div>
            @endif

            @if(session('info'))
                <div class="mb-6 rounded-2xl border border-blue-200 bg-blue-50 px-5 py-4 text-blue-700 font-semibold">
                    {{ session('info') }}
                </div>
            @endif

            @yield('content')

        </main>

    </div>

</div>

<div id="sidebarOverlay"
     onclick="toggleSidebar()"
     class="fixed inset-0 bg-slate-950/50 z-30 hidden lg:hidden"></div>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');

        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');
    }
</script>

@stack('scripts')

</body>
</html>