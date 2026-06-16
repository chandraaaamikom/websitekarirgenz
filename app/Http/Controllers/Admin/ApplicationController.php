<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\Application;
use App\Models\Job;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function index(Request $request)
    {
        $applicationsQuery = Application::with([
                'job.company',
                'job.category',
                'applicant.user',
            ])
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
                })
                ->orWhereHas('job.company', function ($companyQuery) use ($search) {
                    $companyQuery->where('name', 'like', '%' . $search . '%');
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

        $jobs = Job::orderBy('title')->get();

        $totalApplications = Application::count();
        $submittedApplications = Application::where('status', 'submitted')->count();
        $reviewedApplications = Application::where('status', 'reviewed')->count();
        $interviewApplications = Application::where('status', 'interview')->count();
        $acceptedApplications = Application::where('status', 'accepted')->count();
        $rejectedApplications = Application::where('status', 'rejected')->count();

        return view('admin.applications.index', compact(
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

    public function update(Request $request, Application $application)
    {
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
            ->route('admin.applications.index')
            ->with('success', 'Status lamaran berhasil diperbarui.');
    }

    public function exportExcel(Request $request)
    {
        $applications = Application::with(['applicant.user', 'job.company', 'job.category'])
            ->latest()
            ->get();

        $filename = 'data-lamaran-careerhub.xls';

        $html = '<table border="1">';
        $html .= '<tr>
            <th>No</th>
            <th>Applicant</th>
            <th>Email</th>
            <th>Lowongan</th>
            <th>Company</th>
            <th>Kategori</th>
            <th>Status</th>
            <th>Tanggal Lamar</th>
        </tr>';

        foreach ($applications as $index => $application) {
            $html .= '<tr>';
            $html .= '<td>' . ($index + 1) . '</td>';
            $html .= '<td>' . e($application->applicant->name ?? '-') . '</td>';
            $html .= '<td>' . e($application->applicant->user->email ?? '-') . '</td>';
            $html .= '<td>' . e($application->job->title ?? '-') . '</td>';
            $html .= '<td>' . e($application->job->company->name ?? '-') . '</td>';
            $html .= '<td>' . e($application->job->category->name ?? '-') . '</td>';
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
        $applications = Application::with(['applicant.user', 'job.company', 'job.category'])
            ->latest()
            ->get();

        return view('admin.applications.print', compact('applications'));
    }
}