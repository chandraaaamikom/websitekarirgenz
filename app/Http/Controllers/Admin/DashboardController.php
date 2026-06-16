<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Applicant;
use App\Models\Application;
use App\Models\Company;
use App\Models\Job;

class DashboardController extends Controller
{
    public function index()
    {
        $totalJobs = Job::count();
        $totalCompanies = Company::count();
        $totalApplicants = Applicant::count();
        $totalApplications = Application::count();

        $pendingCompanies = Company::where('verification_status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        $latestJobs = Job::with(['company', 'category'])
            ->latest()
            ->take(5)
            ->get();

        $latestApplications = Application::with(['job.company', 'applicant'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalJobs',
            'totalCompanies',
            'totalApplicants',
            'totalApplications',
            'pendingCompanies',
            'latestJobs',
            'latestApplications'
        ));
    }
}