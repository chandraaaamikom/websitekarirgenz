<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\CompanyPublicController;

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\JobCategoryController as AdminJobCategoryController;
use App\Http\Controllers\Admin\JobController as AdminJobController;
use App\Http\Controllers\Admin\CompanyController as AdminCompanyController;
use App\Http\Controllers\Admin\ApplicantController as AdminApplicantController;
use App\Http\Controllers\Admin\ApplicationController as AdminApplicationController;

use App\Http\Controllers\Company\DashboardController as CompanyDashboardController;
use App\Http\Controllers\Company\JobController as CompanyJobController;
use App\Http\Controllers\Company\ApplicationController as CompanyApplicationController;
use App\Http\Controllers\Company\ProfileController as CompanyProfileController;

use App\Http\Controllers\Applicant\DashboardController as ApplicantDashboardController;
use App\Http\Controllers\Applicant\ProfileController as ApplicantProfileController;
use App\Http\Controllers\Applicant\ApplicationController as ApplicantApplicationController;
use App\Http\Controllers\Applicant\BookmarkController as ApplicantBookmarkController;
use App\Http\Controllers\Applicant\NotificationController as ApplicantNotificationController;

use App\Http\Controllers\Account\PasswordController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
Route::get('/jobs/{job}', [JobController::class, 'show'])->name('jobs.show');

Route::get('/companies/{company}', [CompanyPublicController::class, 'show'])->name('companies.show');

Route::get('/bantuan', function () {
    return view('bantuan');
})->name('bantuan');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');

Route::get('/register/applicant', [AuthController::class, 'showApplicantRegister'])->name('register.applicant');
Route::post('/register/applicant', [AuthController::class, 'registerApplicant'])->name('register.applicant.store');

Route::get('/register/company', [AuthController::class, 'showCompanyRegister'])->name('register.company');
Route::post('/register/company', [AuthController::class, 'registerCompany'])->name('register.company.store');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| ACCOUNT ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/password/edit', [PasswordController::class, 'edit'])->name('password.edit');
    Route::put('/password', [PasswordController::class, 'update'])->name('password.update');
});

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::resource('categories', AdminJobCategoryController::class)
            ->except(['show']);

        Route::resource('jobs', AdminJobController::class)
            ->except(['show']);

        Route::resource('companies', AdminCompanyController::class)
            ->only(['index', 'edit', 'update']);

        Route::resource('applicants', AdminApplicantController::class)
            ->only(['index', 'show']);

        Route::get('/applications/export/excel', [AdminApplicationController::class, 'exportExcel'])
            ->name('applications.export.excel');

        Route::get('/applications/print/pdf', [AdminApplicationController::class, 'printPdf'])
            ->name('applications.print.pdf');

        Route::resource('applications', AdminApplicationController::class)
            ->only(['index', 'update']);
    });

/*
|--------------------------------------------------------------------------
| COMPANY ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'company'])
    ->prefix('company')
    ->name('company.')
    ->group(function () {
        Route::get('/dashboard', [CompanyDashboardController::class, 'index'])->name('dashboard');

        Route::resource('jobs', CompanyJobController::class)
            ->except(['show']);

        Route::get('/applications/export/excel', [CompanyApplicationController::class, 'exportExcel'])
            ->name('applications.export.excel');

        Route::get('/applications/print/pdf', [CompanyApplicationController::class, 'printPdf'])
            ->name('applications.print.pdf');

        Route::get('/applications', [CompanyApplicationController::class, 'index'])
            ->name('applications.index');

        Route::get('/applications/{application}', [CompanyApplicationController::class, 'show'])
            ->name('applications.show');

        Route::put('/applications/{application}', [CompanyApplicationController::class, 'update'])
            ->name('applications.update');

        Route::get('/profile/edit', [CompanyProfileController::class, 'edit'])
            ->name('profile.edit');

        Route::put('/profile', [CompanyProfileController::class, 'update'])
            ->name('profile.update');
    });

/*
|--------------------------------------------------------------------------
| APPLICANT ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'applicant'])
    ->prefix('applicant')
    ->name('applicant.')
    ->group(function () {
        Route::get('/dashboard', [ApplicantDashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/profile/edit', [ApplicantProfileController::class, 'edit'])
            ->name('profile.edit');

        Route::put('/profile', [ApplicantProfileController::class, 'update'])
            ->name('profile.update');

        Route::get('/applications', [ApplicantApplicationController::class, 'index'])
            ->name('applications.index');

        Route::post('/applications/{job}', [ApplicantApplicationController::class, 'store'])
            ->name('applications.store');

        Route::get('/applications/{application}', [ApplicantApplicationController::class, 'show'])
            ->name('applications.show');

        Route::get('/bookmarks', [ApplicantBookmarkController::class, 'index'])
            ->name('bookmarks.index');

        Route::post('/bookmarks/{job}', [ApplicantBookmarkController::class, 'store'])
            ->name('bookmarks.store');

        Route::delete('/bookmarks/{bookmark}', [ApplicantBookmarkController::class, 'destroy'])
            ->name('bookmarks.destroy');

        Route::get('/notifications', [ApplicantNotificationController::class, 'index'])
            ->name('notifications.index');

        Route::put('/notifications/read-all', [ApplicantNotificationController::class, 'readAll'])
            ->name('notifications.readAll');

        Route::get('/notifications/{notification}', [ApplicantNotificationController::class, 'read'])
            ->name('notifications.read');
    });