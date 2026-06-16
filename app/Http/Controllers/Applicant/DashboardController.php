<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\Job;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $applicant = $user->applicant;

        $applications = collect();
        $bookmarks = collect();

        $totalApplications = 0;
        $submittedApplications = 0;
        $reviewedApplications = 0;
        $interviewApplications = 0;
        $acceptedApplications = 0;
        $rejectedApplications = 0;
        $totalBookmarks = 0;

        $profileCompletion = 0;

        if ($applicant) {
            $applications = $applicant->applications()
                ->with(['job.company', 'job.category'])
                ->latest()
                ->take(5)
                ->get();

            $bookmarks = $applicant->bookmarks()
                ->with(['job.company', 'job.category'])
                ->latest()
                ->take(4)
                ->get();

            $totalApplications = $applicant->applications()->count();
            $submittedApplications = $applicant->applications()->where('status', 'submitted')->count();
            $reviewedApplications = $applicant->applications()->where('status', 'reviewed')->count();
            $interviewApplications = $applicant->applications()->where('status', 'interview')->count();
            $acceptedApplications = $applicant->applications()->where('status', 'accepted')->count();
            $rejectedApplications = $applicant->applications()->where('status', 'rejected')->count();
            $totalBookmarks = $applicant->bookmarks()->count();

            $profileFields = [
                $applicant->name,
                $applicant->phone,
                $applicant->address,
                $applicant->education,
                $applicant->skills,
                $applicant->experience,
                $applicant->cv_url,
            ];

            $filledFields = collect($profileFields)->filter(function ($field) {
                return !empty($field);
            })->count();

            $profileCompletion = round(($filledFields / count($profileFields)) * 100);
        }

        $recommendedJobsQuery = Job::query()
            ->with(['company', 'category'])
            ->where('status', 'active');

        if ($applicant && $applicant->skills) {
            $skills = collect(preg_split('/[,;\n]+/', $applicant->skills))
                ->map(fn ($skill) => trim($skill))
                ->filter()
                ->take(6);

            if ($skills->isNotEmpty()) {
                $recommendedJobsQuery->where(function ($query) use ($skills) {
                    foreach ($skills as $skill) {
                        $query->orWhere('title', 'like', '%' . $skill . '%')
                            ->orWhere('description', 'like', '%' . $skill . '%')
                            ->orWhere('requirements', 'like', '%' . $skill . '%');
                    }
                });
            }
        }

        $recommendedJobs = $recommendedJobsQuery
            ->latest()
            ->take(4)
            ->get();

        if ($recommendedJobs->isEmpty()) {
            $recommendedJobs = Job::with(['company', 'category'])
                ->where('status', 'active')
                ->latest()
                ->take(4)
                ->get();
        }

        return view('applicant.dashboard', compact(
            'user',
            'applicant',
            'applications',
            'bookmarks',
            'recommendedJobs',
            'totalApplications',
            'submittedApplications',
            'reviewedApplications',
            'interviewApplications',
            'acceptedApplications',
            'rejectedApplications',
            'totalBookmarks',
            'profileCompletion'
        ));
    }
}