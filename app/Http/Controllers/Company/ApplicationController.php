<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\Application;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function index(Request $request)
    {
        $company = auth()->user()->company;

        if (!$company) {
            return redirect()
                ->route('company.profile.edit')
                ->with('error', 'Lengkapi profil company terlebih dahulu.');
        }

        $jobIds = $company->jobs()->pluck('id');

        $applicationsQuery = Application::with([
                'applicant.user',
                'job.company',
                'job.category',
            ])
            ->whereIn('job_id', $jobIds)
            ->latest();

        if ($request->filled('search')) {
            $search = $request->search;

            $applicationsQuery->where(function ($query) use ($search) {
                $query->whereHas('applicant', function ($applicantQuery) use ($search) {
                    $applicantQuery->where('name', 'like', '%' . $search . '%')
                        ->orWhere('phone', 'like', '%' . $search . '%')
                        ->orWhere('education', 'like', '%' . $search . '%')
                        ->orWhere('skills', 'like', '%' . $search . '%');
                })
                ->orWhereHas('applicant.user', function ($userQuery) use ($search) {
                    $userQuery->where('email', 'like', '%' . $search . '%');
                })
                ->orWhereHas('job', function ($jobQuery) use ($search) {
                    $jobQuery->where('title', 'like', '%' . $search . '%')
                        ->orWhere('location', 'like', '%' . $search . '%');
                });
            });
        }

        if ($request->filled('status')) {
            $applicationsQuery->where('status', $request->status);
        }

        if ($request->filled('job_id')) {
            $applicationsQuery->where('job_id', $request->job_id);
        }

        $applications = $applicationsQuery
            ->paginate(10)
            ->withQueryString();

        $jobs = $company->jobs()
            ->orderBy('title')
            ->get();

        $totalApplications = Application::whereIn('job_id', $jobIds)->count();
        $submittedApplications = Application::whereIn('job_id', $jobIds)->where('status', 'submitted')->count();
        $reviewedApplications = Application::whereIn('job_id', $jobIds)->where('status', 'reviewed')->count();
        $interviewApplications = Application::whereIn('job_id', $jobIds)->where('status', 'interview')->count();
        $acceptedApplications = Application::whereIn('job_id', $jobIds)->where('status', 'accepted')->count();
        $rejectedApplications = Application::whereIn('job_id', $jobIds)->where('status', 'rejected')->count();

        return view('company.applications.index', compact(
            'applications',
            'jobs',
            'totalApplications',
            'submittedApplications',
            'reviewedApplications',
            'interviewApplications',
            'acceptedApplications',
            'rejectedApplications'
        ));
    }

    public function show(Application $application)
    {
        $company = auth()->user()->company;

        if (!$company || !$application->job || $application->job->company_id !== $company->id) {
            abort(403, 'Kamu tidak memiliki akses ke lamaran ini.');
        }

        $application->load([
            'applicant.user',
            'job.company',
            'job.category',
        ]);

        return view('company.applications.show', compact('application', 'company'));
    }

    public function update(Request $request, Application $application)
    {
        $company = auth()->user()->company;

        if (!$company || !$application->job || $application->job->company_id !== $company->id) {
            abort(403, 'Kamu tidak memiliki akses untuk mengubah lamaran ini.');
        }

        $validated = $request->validate([
            'status' => ['required', 'in:submitted,reviewed,interview,accepted,rejected'],
        ]);

        $oldStatus = $application->status;

        $application->update([
            'status' => $validated['status'],
        ]);

        $application->load(['applicant.user', 'job']);

        if ($oldStatus !== $application->status && $application->applicant && $application->applicant->user) {
            AppNotification::create([
                'user_id' => $application->applicant->user->id,
                'title' => 'Status lamaran diperbarui',
                'message' => 'Lamaran kamu untuk posisi ' . ($application->job->title ?? '-') . ' berubah menjadi ' . ucfirst($application->status) . '.',
                'type' => 'application_status',
                'url' => route('applicant.applications.show', $application),
            ]);
        }

        return redirect()
            ->route('company.applications.index')
            ->with('success', 'Status lamaran berhasil diperbarui.');
    }

    public function exportExcel(Request $request)
    {
        $company = auth()->user()->company;

        if (!$company) {
            return redirect()
                ->route('company.profile.edit')
                ->with('error', 'Lengkapi profil company terlebih dahulu.');
        }

        $jobIds = $company->jobs()->pluck('id');

        $applications = Application::with([
                'applicant.user',
                'job.company',
                'job.category',
            ])
            ->whereIn('job_id', $jobIds)
            ->latest()
            ->get();

        $filename = 'data-lamaran-company.xls';

        $html = '<table border="1">';
        $html .= '<tr>
            <th>No</th>
            <th>Applicant</th>
            <th>Email</th>
            <th>Telepon</th>
            <th>Lowongan</th>
            <th>Kategori</th>
            <th>Lokasi</th>
            <th>Status</th>
            <th>Tanggal Lamar</th>
        </tr>';

        foreach ($applications as $index => $application) {
            $html .= '<tr>';
            $html .= '<td>' . ($index + 1) . '</td>';
            $html .= '<td>' . e($application->applicant->name ?? '-') . '</td>';
            $html .= '<td>' . e($application->applicant->user->email ?? '-') . '</td>';
            $html .= '<td>' . e($application->applicant->phone ?? '-') . '</td>';
            $html .= '<td>' . e($application->job->title ?? '-') . '</td>';
            $html .= '<td>' . e($application->job->category->name ?? '-') . '</td>';
            $html .= '<td>' . e($application->job->location ?? '-') . '</td>';
            $html .= '<td>' . e(ucfirst($application->status ?? '-')) . '</td>';
            $html .= '<td>' . e($application->created_at ? $application->created_at->format('d-m-Y') : '-') . '</td>';
            $html .= '</tr>';
        }

        $html .= '</table>';

        return response($html)
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    public function printPdf(Request $request)
    {
        $company = auth()->user()->company;

        if (!$company) {
            return redirect()
                ->route('company.profile.edit')
                ->with('error', 'Lengkapi profil company terlebih dahulu.');
        }

        $jobIds = $company->jobs()->pluck('id');

        $applications = Application::with([
                'applicant.user',
                'job.company',
                'job.category',
            ])
            ->whereIn('job_id', $jobIds)
            ->latest()
            ->get();

        return view('company.applications.print', compact('applications', 'company'));
    }
}