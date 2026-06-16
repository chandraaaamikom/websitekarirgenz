<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - CareerHub</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-slate-100 text-slate-800">

    <div class="min-h-screen flex items-center justify-center px-6 py-12">
        <div class="w-full max-w-md">

            <div class="mb-6 flex flex-wrap justify-center gap-3">
                <a href="{{ route('home') }}"
                   class="inline-flex items-center px-4 py-2 rounded-full bg-white border border-slate-200 text-slate-700 text-sm font-black hover:bg-slate-100 transition">
                    ← Kembali ke Menu Awal
                </a>

                <a href="{{ route('jobs.index') }}"
                   class="inline-flex items-center px-4 py-2 rounded-full bg-indigo-50 border border-indigo-100 text-indigo-700 text-sm font-black hover:bg-indigo-100 transition">
                    Lihat Lowongan
                </a>
            </div>

            <div class="text-center mb-8">
                <a href="{{ route('home') }}"
                   class="mx-auto w-14 h-14 rounded-2xl bg-indigo-600 text-white flex items-center justify-center font-black text-2xl shadow-lg shadow-indigo-200 hover:bg-indigo-700 transition">
                    C
                </a>

                <h1 class="text-4xl font-black text-slate-950 mt-6">
                    Login CareerHub
                </h1>

                <p class="text-slate-500 mt-2">
                    Masuk sesuai role kamu: Admin, Company, atau Applicant.
                </p>
            </div>

            @if (session('success'))
                <div class="mb-5 rounded-2xl bg-green-50 border border-green-200 text-green-700 px-5 py-4 text-sm font-semibold">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-5 rounded-2xl bg-red-50 border border-red-200 text-red-700 px-5 py-4 text-sm font-semibold">
                    {{ session('error') }}
                </div>
            @endif

            @if (session('info'))
                <div class="mb-5 rounded-2xl bg-indigo-50 border border-indigo-200 text-indigo-700 px-5 py-4 text-sm font-semibold">
                    {{ session('info') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 rounded-2xl bg-red-50 border border-red-200 text-red-700 px-5 py-4 text-sm">
                    <p class="font-black mb-2">Login gagal:</p>

                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/70 border border-slate-100 p-8">

                <form method="POST" action="{{ route('login.process') }}">
                    @csrf

                    <div>
                        <label class="block text-sm font-black text-slate-700 mb-2">
                            Email
                        </label>

                        <input type="email"
                               name="email"
                               value="{{ old('email') }}"
                               placeholder="Masukkan email kamu"
                               class="w-full rounded-2xl border border-slate-200 px-4 py-3 focus:outline-none focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500"
                               required>
                    </div>

                    <div class="mt-5">
                        <label class="block text-sm font-black text-slate-700 mb-2">
                            Password
                        </label>

                        <input type="password"
                               name="password"
                               placeholder="Masukkan password"
                               class="w-full rounded-2xl border border-slate-200 px-4 py-3 focus:outline-none focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500"
                               required>
                    </div>

                    <button type="submit"
                            class="mt-7 w-full rounded-2xl bg-indigo-600 text-white py-3.5 font-black hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition">
                        Login
                    </button>
                </form>

                <div class="mt-6 grid grid-cols-1 gap-3">
                    <a href="{{ route('register.applicant') }}"
                       class="w-full text-center rounded-2xl bg-slate-100 text-slate-800 py-3.5 font-black hover:bg-slate-200 transition">
                        Daftar sebagai Applicant
                    </a>

                    <a href="{{ route('register.company') }}"
                       class="w-full text-center rounded-2xl bg-indigo-50 text-indigo-700 py-3.5 font-black hover:bg-indigo-100 transition">
                        Daftar sebagai Company
                    </a>
                </div>

            </div>
            </div>

        </div>
    </div>

</body>
</html>