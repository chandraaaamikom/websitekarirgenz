<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\Bookmark;
use App\Models\Job;
use Illuminate\Http\Request;

class BookmarkController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $applicant = $user->applicant;

        if (!$applicant) {
            return redirect()
                ->route('applicant.profile.edit')
                ->with('error', 'Lengkapi profil applicant terlebih dahulu.');
        }

        $bookmarks = $applicant->bookmarks()
            ->with(['job.company', 'job.category'])
            ->latest()
            ->paginate(8);

        $totalBookmarks = $applicant->bookmarks()->count();

        $activeBookmarks = $applicant->bookmarks()
            ->whereHas('job', function ($query) {
                $query->where('status', 'active');
            })
            ->count();

        $closedBookmarks = $applicant->bookmarks()
            ->whereHas('job', function ($query) {
                $query->where('status', 'closed');
            })
            ->count();

        $recommendedJobs = Job::with(['company', 'category'])
            ->where('status', 'active')
            ->latest()
            ->take(4)
            ->get();

        return view('applicant.bookmarks.index', compact(
            'bookmarks',
            'recommendedJobs',
            'totalBookmarks',
            'activeBookmarks',
            'closedBookmarks'
        ));
    }

    public function store(Job $job)
    {
        $user = auth()->user();
        $applicant = $user->applicant;

        if (!$applicant) {
            return redirect()
                ->route('applicant.profile.edit')
                ->with('error', 'Lengkapi profil applicant terlebih dahulu.');
        }

        $exists = Bookmark::where('applicant_id', $applicant->id)
            ->where('job_id', $job->id)
            ->exists();

        if ($exists) {
            return back()->with('info', 'Lowongan ini sudah ada di bookmark kamu.');
        }

        Bookmark::create([
            'applicant_id' => $applicant->id,
            'job_id' => $job->id,
        ]);

        return back()->with('success', 'Lowongan berhasil disimpan ke bookmark.');
    }

    public function destroy(Bookmark $bookmark)
    {
        $user = auth()->user();
        $applicant = $user->applicant;

        if (!$applicant || $bookmark->applicant_id !== $applicant->id) {
            abort(403);
        }

        $bookmark->delete();

        return back()->with('success', 'Bookmark berhasil dihapus.');
    }
}