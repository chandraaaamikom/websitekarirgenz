<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Job;
use App\Models\JobCategory;

class HomeController extends Controller
{
    public function index()
    {
        $jobs = Job::with(['company', 'category'])
            ->where('status', 'active')
            ->latest()
            ->take(6)
            ->get();

        $categories = JobCategory::withCount(['jobs' => function ($query) {
                $query->where('status', 'active');
            }])
            ->orderBy('name')
            ->take(8)
            ->get();

        $companies = Company::withCount(['jobs' => function ($query) {
                $query->where('status', 'active');
            }])
            ->latest()
            ->take(6)
            ->get();

        $totalJobs = Job::where('status', 'active')->count();
        $totalCompanies = Company::count();
        $totalCategories = JobCategory::count();

        return view('home', compact(
            'jobs',
            'categories',
            'companies',
            'totalJobs',
            'totalCompanies',
            'totalCategories'
        ));
    }
}