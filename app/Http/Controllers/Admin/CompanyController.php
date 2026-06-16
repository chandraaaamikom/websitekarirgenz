<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CompanyController extends Controller
{
    public function index(Request $request)
    {
        $companiesQuery = Company::with('user')
            ->withCount('jobs')
            ->latest();

        if ($request->filled('search')) {
            $search = $request->search;

            $companiesQuery->where(function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%')
                    ->orWhere('phone', 'like', '%' . $search . '%')
                    ->orWhere('address', 'like', '%' . $search . '%')
                    ->orWhere('website', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%')
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('email', 'like', '%' . $search . '%')
                            ->orWhere('name', 'like', '%' . $search . '%');
                    });
            });
        }

        if ($request->filled('verification_status')) {
            $companiesQuery->where('verification_status', $request->verification_status);
        }

        $companies = $companiesQuery
            ->paginate(10)
            ->withQueryString();

        return view('admin.companies.index', compact('companies'));
    }

    public function edit(Company $company)
    {
        $company->load('user');

        return view('admin.companies.edit', compact('company'));
    }

    public function update(Request $request, Company $company)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($company->user_id),
            ],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string'],
            'website' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'logo_url' => ['nullable', 'string', 'max:255'],
            'verification_status' => ['required', 'in:pending,approved,rejected'],
        ]);

        $company->update([
            'name' => $validated['name'],
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'website' => $validated['website'] ?? null,
            'description' => $validated['description'] ?? null,
            'logo_url' => $validated['logo_url'] ?? null,
            'verification_status' => $validated['verification_status'],
        ]);

        if ($company->user) {
            $company->user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
            ]);
        }

        return redirect()
            ->route('admin.companies.index')
            ->with('success', 'Data company berhasil diperbarui.');
    }

    public function exportExcel(Request $request)
    {
    $company = auth()->user()->company;

    $jobIds = $company->jobs()->pluck('id');

    $applications = Application::with(['applicant.user', 'job.company', 'job.category'])
        ->whereIn('job_id', $jobIds)
        ->latest()
        ->get();

    $filename = 'data-lamaran-company.xls';

    $html = '<table border="1">';
    $html .= '<tr>
        <th>No</th>
        <th>Applicant</th>
        <th>Email</th>
        <th>Lowongan</th>
        <th>Status</th>
        <th>Tanggal Lamar</th>
    </tr>';

    foreach ($applications as $index => $application) {
        $html .= '<tr>';
        $html .= '<td>' . ($index + 1) . '</td>';
        $html .= '<td>' . e($application->applicant->name ?? '-') . '</td>';
        $html .= '<td>' . e($application->applicant->user->email ?? '-') . '</td>';
        $html .= '<td>' . e($application->job->title ?? '-') . '</td>';
        $html .= '<td>' . e(ucfirst($application->status ?? '-')) . '</td>';
        $html .= '<td>' . e($application->created_at ? $application->created_at->format('d-m-Y') : '-') . '</td>';
        $html .= '</tr>';
    }

    $html .= '</table>';

    return response($html)
        ->header('Content-Type', 'application/vnd.ms-excel')
        ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }
}