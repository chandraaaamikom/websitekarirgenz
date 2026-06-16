<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\JobCategory;
use Illuminate\Http\Request;

class JobController extends Controller
{
    public function index(Request $request)
    {
        $jobsQuery = Job::with(['company', 'category'])
            ->where('status', 'active');

        if ($request->filled('search')) {
            $search = $request->search;

            $jobsQuery->where(function ($query) use ($search) {
                $query->where('title', 'like', '%' . $search . '%')
                    ->orWhere('location', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%')
                    ->orWhere('requirements', 'like', '%' . $search . '%')
                    ->orWhereHas('company', function ($q) use ($search) {
                        $q->where('name', 'like', '%' . $search . '%');
                    })
                    ->orWhereHas('category', function ($q) use ($search) {
                        $q->where('name', 'like', '%' . $search . '%');
                    });
            });
        }

        if ($request->filled('category')) {
            $jobsQuery->whereHas('category', function ($query) use ($request) {
                $query->where('slug', $request->category);
            });
        }

        if ($request->filled('type')) {
            $jobsQuery->where('employment_type', $request->type);
        }

        if ($request->filled('sort')) {
            if ($request->sort === 'deadline') {
                $jobsQuery->orderByRaw('deadline IS NULL, deadline ASC');
            } elseif ($request->sort === 'salary_high') {
                $jobsQuery->orderByDesc('salary_max');
            } elseif ($request->sort === 'salary_low') {
                $jobsQuery->orderBy('salary_min');
            } else {
                $jobsQuery->latest();
            }
        } else {
            $jobsQuery->latest();
        }

        $jobs = $jobsQuery
            ->paginate(8)
            ->withQueryString();

        $categories = JobCategory::orderBy('name')->get();

        return view('jobs.index', compact('jobs', 'categories'));
    }

    public function show(Job $job)
    {
        if ($job->status !== 'active') {
            if (!auth()->check() || auth()->user()->role === 'applicant') {
                abort(404);
            }
        }

        $job->load(['company', 'category']);

        return view('jobs.show', compact('job'));
    }
}