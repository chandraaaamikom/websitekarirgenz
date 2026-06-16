<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register Company - CareerHub</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-indigo-50 via-white to-slate-100 text-slate-800">

    <div class="min-h-screen flex items-center justify-center px-6 py-12">
        <div class="w-full max-w-4xl">

            <div class="mb-6 flex flex-wrap items-center gap-3">
                <a href="{{ route('home') }}"
                   class="inline-flex items-center px-4 py-2 rounded-full bg-white border border-slate-200 text-slate-700 text-sm font-black hover:bg-slate-100 transition">
                    ← Kembali ke Menu Awal
                </a>

                <a href="{{ route('login') }}"
                   class="inline-flex items-center px-4 py-2 rounded-full bg-indigo-50 border border-indigo-100 text-indigo-700 text-sm font-black hover:bg-indigo-100 transition">
                    Sudah punya akun? Login
                </a>
            </div>

            <div class="mb-7">
                <h1 class="text-4xl font-black text-slate-950">
                    Register Company
                </h1>
                <p class="text-slate-500 mt-2">
                    Buat akun perusahaan untuk memasang lowongan kerja kampus.
                </p>
            </div>

            @if ($errors->any())
                <div class="mb-6 rounded-2xl bg-red-50 border border-red-200 text-red-700 px-5 py-4">
                    <p class="font-black mb-2">Ada data yang belum sesuai:</p>

                    <ul class="list-disc list-inside text-sm space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST"
                  action="{{ route('register.company.store') }}"
                  enctype="multipart/form-data"
                  class="bg-white rounded-3xl shadow-xl shadow-slate-200/70 border border-slate-100 p-8">

                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <label class="block text-sm font-black text-slate-700 mb-2">
                            Nama Penanggung Jawab
                        </label>
                        <input type="text"
                               name="name"
                               value="{{ old('name') }}"
                               class="w-full rounded-2xl border border-slate-200 px-4 py-3 focus:outline-none focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500"
                               required>
                    </div>

                    <div>
                        <label class="block text-sm font-black text-slate-700 mb-2">
                            Nama Perusahaan
                        </label>
                        <input type="text"
                               name="company_name"
                               value="{{ old('company_name') }}"
                               class="w-full rounded-2xl border border-slate-200 px-4 py-3 focus:outline-none focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500"
                               required>
                    </div>

                    <div>
                        <label class="block text-sm font-black text-slate-700 mb-2">
                            Email Perusahaan
                        </label>
                        <input type="email"
                               name="email"
                               value="{{ old('email') }}"
                               class="w-full rounded-2xl border border-slate-200 px-4 py-3 focus:outline-none focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500"
                               required>
                    </div>

                    <div>
                        <label class="block text-sm font-black text-slate-700 mb-2">
                            Nomor HP
                        </label>
                        <input type="text"
                               name="phone"
                               value="{{ old('phone') }}"
                               class="w-full rounded-2xl border border-slate-200 px-4 py-3 focus:outline-none focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-black text-slate-700 mb-2">
                            Alamat
                        </label>
                        <textarea name="address"
                                  rows="4"
                                  class="w-full rounded-2xl border border-slate-200 px-4 py-3 focus:outline-none focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500">{{ old('address') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-black text-slate-700 mb-2">
                            Website
                        </label>
                        <input type="text"
                               name="website"
                               value="{{ old('website') }}"
                               placeholder="https://company.test"
                               class="w-full rounded-2xl border border-slate-200 px-4 py-3 focus:outline-none focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500">
                    </div>

                    <div>
                        <label class="block text-sm font-black text-slate-700 mb-2">
                            Upload Logo Perusahaan
                        </label>
                        <input type="file"
                               name="logo_file"
                               accept=".jpg,.jpeg,.png,.webp"
                               class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-slate-700 file:mr-4 file:rounded-xl file:border-0 file:bg-indigo-600 file:px-4 file:py-2 file:text-white file:font-black hover:file:bg-indigo-700">

                        <p class="text-xs text-slate-500 mt-2">
                            Format: JPG, PNG, atau WEBP. Maksimal 2MB.
                        </p>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-black text-slate-700 mb-2">
                            Deskripsi Perusahaan
                        </label>
                        <textarea name="description"
                                  rows="5"
                                  placeholder="Ceritakan profil singkat perusahaan."
                                  class="w-full rounded-2xl border border-slate-200 px-4 py-3 focus:outline-none focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500">{{ old('description') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-black text-slate-700 mb-2">
                            Password
                        </label>
                        <input type="password"
                               name="password"
                               class="w-full rounded-2xl border border-slate-200 px-4 py-3 focus:outline-none focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500"
                               required>
                    </div>

                    <div>
                        <label class="block text-sm font-black text-slate-700 mb-2">
                            Konfirmasi Password
                        </label>
                        <input type="password"
                               name="password_confirmation"
                               class="w-full rounded-2xl border border-slate-200 px-4 py-3 focus:outline-none focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500"
                               required>
                    </div>

                </div>

                <button type="submit"
                        class="mt-7 w-full rounded-2xl bg-indigo-600 text-white py-3.5 font-black hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition">
                    Daftar sebagai Company
                </button>

                <p class="text-center text-sm text-slate-500 mt-5">
                    Setelah daftar berhasil, akun company akan diarahkan ke halaman login terlebih dahulu.
                </p>

            </form>
        </div>
    </div>

</body>
</html>