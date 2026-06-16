<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\Company;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect($this->redirectPathByRole(Auth::user()->role));
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()
                ->intended($this->redirectPathByRole(Auth::user()->role))
                ->with('success', 'Login berhasil.');
        }

        return back()
            ->withErrors([
                'email' => 'Email atau password salah.',
            ])
            ->onlyInput('email');
    }

    public function showApplicantRegister()
    {
        if (Auth::check()) {
            return redirect($this->redirectPathByRole(Auth::user()->role));
        }

        return view('auth.register-applicant');
    }

    public function registerApplicant(Request $request)
    {
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        'phone' => ['nullable', 'string', 'max:30'],
        'address' => ['nullable', 'string'],
        'education' => ['nullable', 'string', 'max:255'],
        'skills' => ['nullable', 'string'],
        'experience' => ['nullable', 'string'],
        'cv_file' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:2048'],
        'password' => ['required', 'confirmed', 'min:6'],
    ]);

    $cvPath = null;

    if ($request->hasFile('cv_file')) {
        $cvPath = $request->file('cv_file')->store('applicant-cv', 'public');
    }

    $user = User::create([
    'name' => $validated['name'],
    'email' => $validated['email'],
    'password' => bcrypt($validated['password']),
    'role' => 'applicant',
    ]);

    Applicant::create([
    'user_id' => $user->id,
    'name' => $validated['name'],
    'phone' => $validated['phone'] ?? null,
    'address' => $validated['address'] ?? null,
    'education' => $validated['education'] ?? null,
    'skills' => $validated['skills'] ?? null,
    'experience' => $validated['experience'] ?? null,
    'cv_url' => $cvPath ? 'storage/' . $cvPath : null,
    ]);

    return redirect()
        ->route('login')
        ->with('success', 'Registrasi applicant berhasil. Silakan login terlebih dahulu.');
    }

    public function showCompanyRegister()
    {
        if (Auth::check()) {
            return redirect($this->redirectPathByRole(Auth::user()->role));
        }

        return view('auth.register-company');
    }

    public function registerCompany(Request $request)
    {
    $validated = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'company_name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        'phone' => ['nullable', 'string', 'max:30'],
        'address' => ['nullable', 'string'],
        'website' => ['nullable', 'string', 'max:255'],
        'description' => ['nullable', 'string'],
        'logo_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        'password' => ['required', 'confirmed', 'min:6'],
    ]);

    $logoPath = null;

    if ($request->hasFile('logo_file')) {
        $logoPath = $request->file('logo_file')->store('company-logos', 'public');
    }

    $user = \App\Models\User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'password' => bcrypt($validated['password']),
        'role' => 'company',
    ]);

    \App\Models\Company::create([
        'user_id' => $user->id,
        'name' => $validated['company_name'],
        'phone' => $validated['phone'] ?? null,
        'address' => $validated['address'] ?? null,
        'website' => $validated['website'] ?? null,
        'description' => $validated['description'] ?? null,
        'logo_url' => $logoPath ? 'storage/' . $logoPath : null,
        'verification_status' => 'pending',
    ]);

    return redirect()
        ->route('login')
        ->with('success', 'Registrasi company berhasil. Silakan login terlebih dahulu.');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Logout berhasil.');
    }

    private function redirectPathByRole(string $role): string
    {
        return match ($role) {
            'admin' => '/admin/dashboard',
            'company' => '/company/dashboard',
            'applicant' => '/applicant/dashboard',
            default => '/',
        };
    }
}