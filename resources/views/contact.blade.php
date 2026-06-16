@extends('layouts.app')

@section('title', 'Contact - CareerHub')

@section('content')

<section class="bg-gradient-to-br from-indigo-50 via-white to-slate-100">
    <div class="max-w-7xl mx-auto px-6 py-16">
        <span class="inline-flex px-4 py-2 rounded-full bg-indigo-100 text-indigo-700 font-black text-sm">
            Contact
        </span>

        <h1 class="text-5xl font-black text-slate-950 mt-5">
            Hubungi CareerHub
        </h1>

        <p class="text-slate-500 mt-3 max-w-2xl">
            Halaman kontak untuk pertanyaan seputar lowongan, akun company, applicant, dan pengelolaan data.
        </p>
    </div>
</section>

<section class="max-w-7xl mx-auto px-6 py-14">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 bg-white rounded-3xl shadow p-8">
            <h2 class="text-3xl font-black text-slate-900">Kirim Pesan</h2>
            <p class="text-slate-500 mt-2">
                Form ini masih tampilan public. Penyimpanan pesan bisa dikembangkan pada tahap berikutnya.
            </p>

            <form method="POST" action="#" class="grid grid-cols-1 md:grid-cols-2 gap-5 mt-8">
                @csrf

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Nama</label>
                    <input type="text" name="name"
                           class="w-full rounded-2xl border border-slate-200 px-4 py-3 focus:outline-none focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500"
                           placeholder="Nama kamu">
                </div>

                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Email</label>
                    <input type="email" name="email"
                           class="w-full rounded-2xl border border-slate-200 px-4 py-3 focus:outline-none focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500"
                           placeholder="email@example.com">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-slate-700 mb-2">Subjek</label>
                    <input type="text" name="subject"
                           class="w-full rounded-2xl border border-slate-200 px-4 py-3 focus:outline-none focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500"
                           placeholder="Subjek pesan">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-slate-700 mb-2">Pesan</label>
                    <textarea name="message" rows="5"
                              class="w-full rounded-2xl border border-slate-200 px-4 py-3 focus:outline-none focus:ring-4 focus:ring-indigo-100 focus:border-indigo-500"
                              placeholder="Tulis pesan kamu..."></textarea>
                </div>

                <div class="md:col-span-2">
                    <button type="button"
                            class="w-full md:w-auto px-6 py-3 rounded-2xl bg-indigo-600 text-white font-black hover:bg-indigo-700">
                        Kirim Pesan
                    </button>
                </div>
            </form>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-3xl shadow p-6">
                <h3 class="text-xl font-black text-slate-900">Email</h3>
                <p class="text-slate-500 mt-2">support@careerhub.test</p>
            </div>

            <div class="bg-white rounded-3xl shadow p-6">
                <h3 class="text-xl font-black text-slate-900">Lokasi</h3>
                <p class="text-slate-500 mt-2">Yogyakarta, Indonesia</p>
            </div>

            <div class="bg-white rounded-3xl shadow p-6">
                <h3 class="text-xl font-black text-slate-900">Jam Operasional</h3>
                <p class="text-slate-500 mt-2">Senin - Jumat, 08.00 - 16.00 WIB</p>
            </div>
        </div>
    </div>
</section>

@endsection