<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Applicant;
use Illuminate\Http\Request;

class ApplicantController extends Controller
{
    public function index(Request $request)
    {
        $applicantsQuery = Applicant::with('user')
            ->withCount(['applications', 'bookmarks'])
            ->latest();

        if ($request->filled('search')) {
            $search = $request->search;

            $applicantsQuery->where(function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%')
                    ->orWhere('phone', 'like', '%' . $search . '%')
                    ->orWhere('address', 'like', '%' . $search . '%')
                    ->orWhere('education', 'like', '%' . $search . '%')
                    ->orWhere('skills', 'like', '%' . $search . '%')
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('email', 'like', '%' . $search . '%');
                    });
            });
        }

        $applicants = $applicantsQuery
            ->paginate(10)
            ->withQueryString();

        return view('admin.applicants.index', compact('applicants'));
    }

    public function show(Applicant $applicant)
    {
    $applicant->load([
        'user',
        'applications.job.company',
        'applications.job.category',
        'bookmarks.job.company',
    ]);

    return view('admin.applicants.show', compact('applicant'));
    }
}