<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\Application;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $company = $user->company;

        if (!$company) {
            return redirect()
                ->route('company.profile.edit')
                ->with('error', 'Lengkapi profil company terlebih dahulu.');
        }

        $jobIds = $company->jobs()->pluck('id');

        $totalJobs = $company->jobs()->count();
        $activeJobs = $company->jobs()->where('status', 'active')->count();
        $inactiveJobs = $company->jobs()->where('status', 'inactive')->count();
        $closedJobs = $company->jobs()->where('status', 'closed')->count();

        $totalApplications = Application::whereIn('job_id', $jobIds)->count();
        $submittedApplications = Application::whereIn('job_id', $jobIds)->where('status', 'submitted')->count();
        $reviewedApplications = Application::whereIn('job_id', $jobIds)->where('status', 'reviewed')->count();
        $interviewApplications = Application::whereIn('job_id', $jobIds)->where('status', 'interview')->count();
        $acceptedApplications = Application::whereIn('job_id', $jobIds)->where('status', 'accepted')->count();
        $rejectedApplications = Application::whereIn('job_id', $jobIds)->where('status', 'rejected')->count();

        $latestApplications = Application::with(['applicant.user', 'job.category'])
            ->whereIn('job_id', $jobIds)
            ->latest()
            ->take(6)
            ->get();

        $recentJobs = $company->jobs()
            ->with(['category'])
            ->withCount('applications')
            ->latest()
            ->take(5)
            ->get();

        return view('company.dashboard', compact(
            'user',
            'company',
            'totalJobs',
            'activeJobs',
            'inactiveJobs',
            'closedJobs',
            'totalApplications',
            'submittedApplications',
            'reviewedApplications',
            'interviewApplications',
            'acceptedApplications',
            'rejectedApplications',
            'latestApplications',
            'recentJobs'
        ));
    }
}