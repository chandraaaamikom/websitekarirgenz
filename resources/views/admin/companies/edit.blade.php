@extends('layouts.admin')

@section('title', 'Edit Company - CareerHub')
@section('page-title', 'Edit Company')

@section('content')

<div class="max-w-5xl">
    <div class="bg-white rounded-3xl shadow p-8">
        <a href="{{ route('admin.companies.index') }}" class="text-indigo-600 font-bold">
            ← Kembali ke Company
        </a>

        <h2 class="text-3xl font-black text-slate-900 mt-4">Edit Company</h2>
        <p class="text-slate-500 mt-2">Admin dapat memperbarui profil dan status verifikasi company.</p>

        <form method="POST" action="{{ route('admin.companies.update', $company) }}" class="grid grid-cols-1 md:grid-cols-2 gap-5 mt-8">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-black text-slate-700 mb-2">Nama Company</label>
                <input type="text" name="name" value="{{ old('name', $company->name) }}"
                       class="w-full rounded-2xl border border-slate-200 px-4 py-3">
                @error('name') <p class="text-red-600 text-sm mt-2">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-black text-slate-700 mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email', $company->email) }}"
                       class="w-full rounded-2xl border border-slate-200 px-4 py-3">
                @error('email') <p class="text-red-600 text-sm mt-2">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-black text-slate-700 mb-2">Phone</label>
                <input type="text" name="phone" value="{{ old('phone', $company->phone) }}"
                       class="w-full rounded-2xl border border-slate-200 px-4 py-3">
                @error('phone') <p class="text-red-600 text-sm mt-2">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-black text-slate-700 mb-2">Website</label>
                <input type="text" name="website" value="{{ old('website', $company->website) }}"
                       class="w-full rounded-2xl border border-slate-200 px-4 py-3">
                @error('website') <p class="text-red-600 text-sm mt-2">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-black text-slate-700 mb-2">Logo URL</label>
                <input type="text" name="logo_url" value="{{ old('logo_url', $company->logo_url) }}"
                       class="w-full rounded-2xl border border-slate-200 px-4 py-3">
                @error('logo_url') <p class="text-red-600 text-sm mt-2">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-black text-slate-700 mb-2">Verification Status</label>
                <select name="verification_status" class="w-full rounded-2xl border border-slate-200 px-4 py-3">
                    <option value="pending" {{ old('verification_status', $company->verification_status) === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ old('verification_status', $company->verification_status) === 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ old('verification_status', $company->verification_status) === 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
                @error('verification_status') <p class="text-red-600 text-sm mt-2">{{ $message }}</p> @enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-black text-slate-700 mb-2">Address</label>
                <textarea name="address" rows="3" class="w-full rounded-2xl border border-slate-200 px-4 py-3">{{ old('address', $company->address) }}</textarea>
                @error('address') <p class="text-red-600 text-sm mt-2">{{ $message }}</p> @enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-black text-slate-700 mb-2">Description</label>
                <textarea name="description" rows="5" class="w-full rounded-2xl border border-slate-200 px-4 py-3">{{ old('description', $company->description) }}</textarea>
                @error('description') <p class="text-red-600 text-sm mt-2">{{ $message }}</p> @enderror
            </div>

            <div class="md:col-span-2 flex gap-3">
                <button type="submit" class="px-6 py-3 rounded-2xl bg-indigo-600 text-white font-black hover:bg-indigo-700">
                    Update Company
                </button>

                <a href="{{ route('admin.companies.index') }}" class="px-6 py-3 rounded-2xl bg-slate-100 text-slate-700 font-black">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

@endsection