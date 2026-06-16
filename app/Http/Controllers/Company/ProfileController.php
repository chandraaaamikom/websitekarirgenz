<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = auth()->user();
        $company = $user->company;

        if (!$company) {
            return redirect()
                ->route('company.dashboard')
                ->with('error', 'Data company tidak ditemukan.');
        }

        return view('company.profile.edit', compact('user', 'company'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();
        $company = $user->company;

        if (!$company) {
            return redirect()
                ->route('company.dashboard')
                ->with('error', 'Data company tidak ditemukan.');
        }

        $validated = $request->validate([
            'pic_name' => ['required', 'string', 'max:255'],
            'company_name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'website' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'logo_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $user->update([
            'name' => $validated['pic_name'],
        ]);

        $logoUrl = $company->logo_url;

        if ($request->hasFile('logo_file')) {
            if ($company->logo_url && !str_starts_with($company->logo_url, 'http')) {
                $oldPath = str_replace('storage/', '', $company->logo_url);

                if (Storage::disk('public')->exists($oldPath)) {
                    Storage::disk('public')->delete($oldPath);
                }
            }

            $logoPath = $request->file('logo_file')->store('company-logos', 'public');
            $logoUrl = 'storage/' . $logoPath;
        }

        $company->update([
            'name' => $validated['company_name'],
            'phone' => $validated['phone'] ?? null,
            'website' => $validated['website'] ?? null,
            'address' => $validated['address'] ?? null,
            'description' => $validated['description'] ?? null,
            'logo_url' => $logoUrl,
        ]);

        return redirect()
            ->route('company.profile.edit')
            ->with('success', 'Profil company berhasil diperbarui.');
    }
}