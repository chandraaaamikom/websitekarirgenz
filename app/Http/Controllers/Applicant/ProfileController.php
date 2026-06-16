<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = auth()->user();
        $applicant = $user->applicant;

        if (!$applicant) {
            return redirect()
                ->route('applicant.dashboard')
                ->with('error', 'Data applicant tidak ditemukan.');
        }

        return view('applicant.profile.edit', compact('user', 'applicant'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();
        $applicant = $user->applicant;

        if (!$applicant) {
            return redirect()
                ->route('applicant.dashboard')
                ->with('error', 'Data applicant tidak ditemukan.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string'],
            'education' => ['nullable', 'string', 'max:255'],
            'skills' => ['nullable', 'string'],
            'experience' => ['nullable', 'string'],
            'cv_file' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:2048'],
        ]);

        $user->update([
            'name' => $validated['name'],
        ]);

        $cvUrl = $applicant->cv_url;

        if ($request->hasFile('cv_file')) {
            if ($applicant->cv_url && !str_starts_with($applicant->cv_url, 'http')) {
                $oldPath = str_replace('storage/', '', $applicant->cv_url);

                if (Storage::disk('public')->exists($oldPath)) {
                    Storage::disk('public')->delete($oldPath);
                }
            }

            $cvPath = $request->file('cv_file')->store('applicant-cv', 'public');
            $cvUrl = 'storage/' . $cvPath;
        }

        $applicant->update([
            'name' => $validated['name'],
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'education' => $validated['education'] ?? null,
            'skills' => $validated['skills'] ?? null,
            'experience' => $validated['experience'] ?? null,
            'cv_url' => $cvUrl,
        ]);

        return redirect()
            ->route('applicant.profile.edit')
            ->with('success', 'Profil applicant berhasil diperbarui.');
    }
}