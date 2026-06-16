@extends(
    auth()->user()->role === 'admin'
        ? 'layouts.admin'
        : (auth()->user()->role === 'company' ? 'layouts.company' : 'layouts.applicant')
)

@section('title', 'Ubah Password')
@section('page-title', 'Ubah Password')

@section('content')

<div class="max-w-2xl">

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

        <div class="p-6 border-b border-slate-100">
            <h1 class="text-2xl font-extrabold text-slate-900">
                Ubah Password
            </h1>

            <p class="text-sm text-slate-500 mt-1">
                Perbarui password akun kamu secara aman.
            </p>
        </div>

        <form method="POST" action="{{ route('password.update') }}" class="p-6 space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">
                    Password Lama
                </label>

                <input type="password"
                       name="current_password"
                       class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                @error('current_password')
                    <p class="text-sm text-rose-600 mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">
                    Password Baru
                </label>

                <input type="password"
                       name="password"
                       class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">

                @error('password')
                    <p class="text-sm text-rose-600 mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2">
                    Konfirmasi Password Baru
                </label>

                <input type="password"
                       name="password_confirmation"
                       class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-100">
            </div>

            <button type="submit"
                    class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-indigo-600 text-white text-sm font-bold hover:bg-indigo-700 transition">
                Simpan Password
            </button>
        </form>

    </div>

</div>

@endsection