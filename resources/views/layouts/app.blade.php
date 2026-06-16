<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CareerHub - @yield('title', 'Platform Lowongan Kerja Kampus')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        indigo: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                            800: '#3730a3',
                        }
                    }
                }
            }
        }
    </script>

    @stack('styles')
</head>

<body class="bg-slate-50 font-sans text-slate-800 antialiased min-h-screen">

    <div class="fixed inset-0 z-0 bg-gradient-to-br from-indigo-50 via-white to-slate-100"></div>

    <div class="fixed inset-0 z-0 overflow-hidden pointer-events-none">
        <div class="absolute -top-32 -right-32 w-[520px] h-[520px] bg-indigo-200/40 rounded-full blur-3xl"></div>
        <div class="absolute top-52 -left-32 w-[420px] h-[420px] bg-blue-200/35 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-1/2 w-[520px] h-[520px] bg-slate-200/40 rounded-full blur-3xl"></div>
    </div>

    <div class="relative z-10 flex flex-col min-h-screen">

        <nav class="sticky top-0 z-50 bg-white/80 backdrop-blur-xl border-b border-slate-200/70">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

                <div class="h-20 flex items-center justify-between gap-6">

                    <a href="{{ route('home') }}" class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-2xl bg-indigo-600 text-white flex items-center justify-center font-extrabold shadow-lg shadow-indigo-200">
                            C
                        </div>

                        <div>
                            <p class="text-lg font-extrabold text-slate-950 leading-none">
                                CareerHub
                            </p>

                            <p class="text-xs font-bold text-slate-400 mt-1">
                                Website Karir Gen Z
                            </p>
                        </div>
                    </a>

                    <div class="hidden lg:flex items-center gap-2">

                        <a href="{{ route('home') }}"
                           class="px-4 py-2 rounded-xl text-sm font-bold {{ request()->routeIs('home') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            Home
                        </a>

                        <a href="{{ route('jobs.index') }}"
                           class="px-4 py-2 rounded-xl text-sm font-bold {{ request()->routeIs('jobs.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                            Lowongan
                        </a>

                        @if(Route::has('bantuan'))
                            <a href="{{ route('bantuan') }}"
                               class="px-4 py-2 rounded-xl text-sm font-bold {{ request()->routeIs('bantuan') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                                Bantuan
                            </a>
                        @endif

                        @if(Route::has('contact'))
                            <a href="{{ route('contact') }}"
                               class="px-4 py-2 rounded-xl text-sm font-bold {{ request()->routeIs('contact') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                                Kontak
                            </a>
                        @endif

                    </div>

                    <div class="flex items-center gap-3">

                        @guest

                            @if(Route::has('login'))
                                <a href="{{ route('login') }}"
                                   class="hidden sm:inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-extrabold hover:bg-slate-200 transition">
                                    Login
                                </a>
                            @endif

                            @if(Route::has('register.applicant'))
                                <a href="{{ route('register.applicant') }}"
                                   class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-indigo-600 text-white text-sm font-extrabold hover:bg-indigo-700 shadow-md shadow-indigo-200 transition">
                                    Daftar
                                </a>
                            @endif

                        @else

                            @if(auth()->user()->role === 'admin' && Route::has('admin.dashboard'))
                                <a href="{{ route('admin.dashboard') }}"
                                   class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-slate-950 text-white text-sm font-extrabold hover:bg-slate-800 transition">
                                    Admin
                                </a>
                            @elseif(auth()->user()->role === 'company' && Route::has('company.dashboard'))
                                <a href="{{ route('company.dashboard') }}"
                                   class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-indigo-600 text-white text-sm font-extrabold hover:bg-indigo-700 shadow-md shadow-indigo-200 transition">
                                    Company
                                </a>
                            @elseif(auth()->user()->role === 'applicant' && Route::has('applicant.dashboard'))
                                <a href="{{ route('applicant.dashboard') }}"
                                   class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-indigo-600 text-white text-sm font-extrabold hover:bg-indigo-700 shadow-md shadow-indigo-200 transition">
                                    Dashboard
                                </a>
                            @endif

                            @if(Route::has('logout'))
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf

                                    <button type="submit"
                                            class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-sm font-extrabold hover:bg-slate-200 transition">
                                        Logout
                                    </button>
                                </form>
                            @endif

                        @endguest

                    </div>

                </div>

            </div>
        </nav>

        @if (session('success'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 w-full">
                <div class="rounded-2xl bg-green-50 border border-green-200 text-green-700 px-5 py-4 text-sm font-semibold">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if (session('error'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 w-full">
                <div class="rounded-2xl bg-red-50 border border-red-200 text-red-700 px-5 py-4 text-sm font-semibold">
                    {{ session('error') }}
                </div>
            </div>
        @endif

        @if (session('info'))
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 w-full">
                <div class="rounded-2xl bg-indigo-50 border border-indigo-200 text-indigo-700 px-5 py-4 text-sm font-semibold">
                    {{ session('info') }}
                </div>
            </div>
        @endif

        <main class="flex-grow">
            @yield('content')
        </main>

        <footer class="bg-white/90 backdrop-blur-md border-t border-slate-200 mt-auto">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">

                    <div class="col-span-1 md:col-span-2">
                        <a href="{{ route('home') }}" class="flex items-center gap-2 mb-4">
                            <div class="w-7 h-7 bg-indigo-600 rounded-lg flex items-center justify-center">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                    </path>
                                </svg>
                            </div>

                            <span class="font-extrabold text-xl text-slate-900 tracking-tight">
                                Career<span class="text-indigo-600">Hub</span>
                            </span>
                        </a>

                        <p class="text-slate-500 text-sm leading-relaxed max-w-sm">
                            Platform karir kampus yang membantu mahasiswa, alumni, dan perusahaan saling terhubung melalui lowongan kerja yang lebih mudah dikelola.
                        </p>
                    </div>

                    <div>
                        <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-4">
                            Pencari Kerja
                        </h3>

                        <ul class="space-y-3">
                            <li>
                                <a href="{{ route('jobs.index') }}"
                                   class="text-sm text-slate-500 hover:text-indigo-600 transition-colors font-medium">
                                    Cari Lowongan
                                </a>
                            </li>

                            @guest
                                @if(Route::has('register.applicant'))
                                    <li>
                                        <a href="{{ route('register.applicant') }}"
                                           class="text-sm text-slate-500 hover:text-indigo-600 transition-colors font-medium">
                                            Buat Profil
                                        </a>
                                    </li>
                                @endif
                            @else
                                @if(auth()->user()->role === 'applicant' && Route::has('applicant.profile.edit'))
                                    <li>
                                        <a href="{{ route('applicant.profile.edit') }}"
                                           class="text-sm text-slate-500 hover:text-indigo-600 transition-colors font-medium">
                                            Edit Profil
                                        </a>
                                    </li>
                                @endif
                            @endguest

                            @if(Route::has('bantuan'))
                                <li>
                                    <a href="{{ route('bantuan') }}"
                                       class="text-sm text-slate-500 hover:text-indigo-600 transition-colors font-medium">
                                        Pusat Bantuan
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </div>

                    <div>
                        <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-4">
                            Perusahaan
                        </h3>

                        <ul class="space-y-3">
                            @guest
                                @if(Route::has('register.company'))
                                    <li>
                                        <a href="{{ route('register.company') }}"
                                           class="text-sm text-slate-500 hover:text-indigo-600 transition-colors font-medium">
                                            Daftar Perusahaan
                                        </a>
                                    </li>
                                @endif
                            @else
                                @if(auth()->user()->role === 'company' && Route::has('company.jobs.create'))
                                    <li>
                                        <a href="{{ route('company.jobs.create') }}"
                                           class="text-sm text-slate-500 hover:text-indigo-600 transition-colors font-medium">
                                            Pasang Lowongan
                                        </a>
                                    </li>
                                @endif
                            @endguest

                            @if(Route::has('login'))
                                <li>
                                    <a href="{{ route('login') }}"
                                       class="text-sm text-slate-500 hover:text-indigo-600 transition-colors font-medium">
                                        Login Company
                                    </a>
                                </li>
                            @endif

                            @if(Route::has('contact'))
                                <li>
                                    <a href="{{ route('contact') }}"
                                       class="text-sm text-slate-500 hover:text-indigo-600 transition-colors font-medium">
                                        Hubungi Kami
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </div>

                </div>

                <div class="border-t border-slate-100 mt-12 pt-8 flex flex-col md:flex-row justify-between items-center gap-4">
                    <p class="text-sm text-slate-400 font-medium">
                        &copy; {{ date('Y') }} CareerHub. All rights reserved.
                    </p>

                    <p class="text-sm text-slate-400 font-medium">
                        Laravel 12 Campus Job Portal
                    </p>
                </div>

            </div>
        </footer>

    </div>

    @stack('scripts')

</body>
</html>