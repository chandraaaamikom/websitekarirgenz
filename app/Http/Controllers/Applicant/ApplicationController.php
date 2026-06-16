<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Job;
use Illuminate\Http\Request;

class ApplicationController extends Controller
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

    $applications = $applicant->applications()
        ->with(['job.company', 'job.category'])
        ->latest()
        ->paginate(8);

    $totalApplications = $applicant->applications()->count();
    $submittedApplications = $applicant->applications()->where('status', 'submitted')->count();
    $reviewedApplications = $applicant->applications()->where('status', 'reviewed')->count();
    $interviewApplications = $applicant->applications()->where('status', 'interview')->count();
    $acceptedApplications = $applicant->applications()->where('status', 'accepted')->count();
    $rejectedApplications = $applicant->applications()->where('status', 'rejected')->count();

    return view('applicant.applications.index', compact(
        'applications',
        'totalApplications',
        'submittedApplications',
        'reviewedApplications',
        'interviewApplications',
        'acceptedApplications',
        'rejectedApplications'
    ));
    }

    public function store(Request $request, Job $job)
    {
        $applicant = auth()->user()->applicant;

        if (! $applicant) {
            abort(403, 'Profil applicant tidak ditemukan.');
        }

        if ($job->status !== 'active') {
            return redirect()
                ->route('jobs.show', $job)
                ->with('error', 'Lowongan ini tidak sedang aktif.');
        }

        $alreadyApplied = Application::where('job_id', $job->id)
            ->where('applicant_id', $applicant->id)
            ->exists();

        if ($alreadyApplied) {
            return redirect()
                ->route('applicant.applications.index')
                ->with('error', 'Kamu sudah pernah melamar lowongan ini.');
        }

        $validated = $request->validate([
            'cover_letter' => ['nullable', 'string'],
        ]);

        Application::create([
            'job_id' => $job->id,
            'applicant_id' => $applicant->id,
            'cover_letter' => $validated['cover_letter'] ?? 'Saya tertarik dengan lowongan ini dan ingin mengikuti proses seleksi lebih lanjut.',
            'status' => 'submitted',
        ]);

        return redirect()
            ->route('applicant.applications.index')
            ->with('success', 'Lamaran berhasil dikirim.');
    }

    public function show(Application $application)
    {
        $applicant = auth()->user()->applicant;

        if (! $applicant || $application->applicant_id !== $applicant->id) {
            abort(403, 'Kamu tidak memiliki akses ke lamaran ini.');
        }

        $application->load(['job.company', 'job.category', 'applicant.user']);

        return view('applicant.applications.show', compact('application', 'applicant'));
    }
}