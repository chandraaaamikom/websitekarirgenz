<?php

namespace App\Http\Controllers;

use App\Models\Company;

class CompanyPublicController extends Controller
{
    public function show(Company $company)
    {
        $company->load(['jobs.category']);

        $jobs = $company->jobs()
            ->with('category')
            ->where('status', 'active')
            ->latest()
            ->paginate(6);

        return view('companies.show', compact('company', 'jobs'));
    }
}