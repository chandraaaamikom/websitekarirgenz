<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\Job;
use App\Models\JobCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class JobController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();
        $company = $user->company;

        if (!$company) {
            return redirect()
                ->route('company.profile.edit')
                ->with('error', 'Lengkapi profil company terlebih dahulu.');
        }

        $jobsQuery = $company->jobs()
            ->with(['category'])
            ->withCount('applications');

        if ($request->filled('search')) {
            $search = $request->search;

            $jobsQuery->where(function ($query) use ($search) {
                $query->where('title', 'like', '%' . $search . '%')
                    ->orWhere('location', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%')
                    ->orWhere('requirements', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('status')) {
            $jobsQuery->where('status', $request->status);
        }

        if ($request->filled('category')) {
            $jobsQuery->whereHas('category', function ($query) use ($request) {
                $query->where('slug', $request->category);
            });
        }

        if ($request->filled('type')) {
            $jobsQuery->where('employment_type', $request->type);
        }

        $jobs = $jobsQuery
            ->latest()
            ->paginate(8)
            ->withQueryString();

        $categories = JobCategory::orderBy('name')->get();

        $totalJobs = $company->jobs()->count();
        $activeJobs = $company->jobs()->where('status', 'active')->count();
        $inactiveJobs = $company->jobs()->where('status', 'inactive')->count();
        $closedJobs = $company->jobs()->where('status', 'closed')->count();

        $totalApplications = $company->jobs()
            ->withCount('applications')
            ->get()
            ->sum('applications_count');

        return view('company.jobs.index', compact(
            'company',
            'jobs',
            'categories',
            'totalJobs',
            'activeJobs',
            'inactiveJobs',
            'closedJobs',
            'totalApplications'
        ));
    }

    public function create()
    {
        $user = auth()->user();
        $company = $user->company;

        if (!$company) {
            return redirect()
                ->route('company.profile.edit')
                ->with('error', 'Lengkapi profil company terlebih dahulu.');
        }

        $categories = JobCategory::orderBy('name')->get();

        return view('company.jobs.create', compact('company', 'categories'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        $company = $user->company;

        if (!$company) {
            return redirect()
                ->route('company.profile.edit')
                ->with('error', 'Lengkapi profil company terlebih dahulu.');
        }

        $validated = $request->validate([
            'category_id' => ['required', 'exists:job_categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'employment_type' => ['required', 'in:full-time,part-time,internship,contract,freelance'],
            'salary_min' => ['nullable', 'numeric', 'min:0'],
            'salary_max' => ['nullable', 'numeric', 'min:0'],
            'deadline' => ['nullable', 'date'],
            'status' => ['required', 'in:active,inactive,closed'],
            'description' => ['required', 'string'],
            'requirements' => ['nullable', 'string'],
        ]);

        $categoryColumn = Schema::hasColumn('jobs', 'job_category_id')
            ? 'job_category_id'
            : 'category_id';

        $job = new Job();
        $job->company_id = $company->id;
        $job->{$categoryColumn} = $validated['category_id'];
        $job->title = $validated['title'];
        $job->location = $validated['location'] ?? null;
        $job->employment_type = $validated['employment_type'];
        $job->salary_min = $validated['salary_min'] ?? null;
        $job->salary_max = $validated['salary_max'] ?? null;
        $job->deadline = $validated['deadline'] ?? null;
        $job->status = $validated['status'];
        $job->description = $validated['description'];
        $job->requirements = $validated['requirements'] ?? null;
        $job->save();

        return redirect()
            ->route('company.jobs.index')
            ->with('success', 'Lowongan baru berhasil diposting.');
    }

    public function edit(Job $job)
    {
        $user = auth()->user();
        $company = $user->company;

        if (!$company || $job->company_id !== $company->id) {
            abort(403);
        }

        $categories = JobCategory::orderBy('name')->get();

        return view('company.jobs.edit', compact('company', 'job', 'categories'));
    }

    public function update(Request $request, Job $job)
    {
        $user = auth()->user();
        $company = $user->company;

        if (!$company || $job->company_id !== $company->id) {
            abort(403);
        }

        $validated = $request->validate([
            'category_id' => ['required', 'exists:job_categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'employment_type' => ['required', 'in:full-time,part-time,internship,contract,freelance'],
            'salary_min' => ['nullable', 'numeric', 'min:0'],
            'salary_max' => ['nullable', 'numeric', 'min:0'],
            'deadline' => ['nullable', 'date'],
            'status' => ['required', 'in:active,inactive,closed'],
            'description' => ['required', 'string'],
            'requirements' => ['nullable', 'string'],
        ]);

        $categoryColumn = Schema::hasColumn('jobs', 'job_category_id')
            ? 'job_category_id'
            : 'category_id';

        $job->{$categoryColumn} = $validated['category_id'];
        $job->title = $validated['title'];
        $job->location = $validated['location'] ?? null;
        $job->employment_type = $validated['employment_type'];
        $job->salary_min = $validated['salary_min'] ?? null;
        $job->salary_max = $validated['salary_max'] ?? null;
        $job->deadline = $validated['deadline'] ?? null;
        $job->status = $validated['status'];
        $job->description = $validated['description'];
        $job->requirements = $validated['requirements'] ?? null;
        $job->save();

        return redirect()
            ->route('company.jobs.index')
            ->with('success', 'Lowongan berhasil diperbarui.');
    }

    public function destroy(Job $job)
    {
        $user = auth()->user();
        $company = $user->company;

        if (!$company || $job->company_id !== $company->id) {
            abort(403);
        }

        $job->delete();

        return redirect()
            ->route('company.jobs.index')
            ->with('success', 'Lowongan berhasil dihapus.');
    }
}