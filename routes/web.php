<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\BeneficiaryController as AdminBeneficiaryController;
use App\Http\Controllers\Admin\ProgramController as AdminProgramController;
use App\Http\Controllers\Admin\ApplicationController as AdminApplicationController;
use App\Http\Controllers\Admin\DistributionController as AdminDistributionController;
use App\Http\Controllers\Admin\CaseManagementController as AdminCaseController;
use App\Http\Controllers\Admin\GrievanceController as AdminGrievanceController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\SettingsController as AdminSettingsController;
use App\Http\Controllers\Admin\ApiController as AdminApiController;
use App\Http\Controllers\Beneficiary\DashboardController as BeneficiaryDashboardController;
use App\Http\Controllers\Beneficiary\ApplicationController as BeneficiaryApplicationController;
use App\Http\Controllers\Beneficiary\DistributionController as BeneficiaryDistributionController;
use App\Http\Controllers\Beneficiary\GrievanceController as BeneficiaryGrievanceController;
use App\Http\Controllers\Beneficiary\ProfileController as BeneficiaryProfileController;
use App\Http\Controllers\Beneficiary\MessageController as BeneficiaryMessageController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing.index');
})->name('landing');

Route::get('/programs', function () {
    return view('landing.programs');
})->name('programs');

Route::get('/faq', function () {
    return view('landing.faq');
})->name('faq');

Route::get('/contact', function () {
    return view('landing.contact');
})->name('contact');

Route::get('/announcements', function () {
    return view('landing.announcements');
})->name('announcements');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'verified', 'check.role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('beneficiaries', AdminBeneficiaryController::class);
    Route::post('/beneficiaries/{beneficiary}/verify', [AdminBeneficiaryController::class, 'verify'])->name('beneficiaries.verify');
    Route::post('/beneficiaries/{beneficiary}/documents', [AdminBeneficiaryController::class, 'uploadDocument'])->name('beneficiaries.documents');
    Route::get('/beneficiaries/{beneficiary}/documents/{document}/download', [AdminBeneficiaryController::class, 'downloadDocument'])->name('beneficiaries.documents.download');

    Route::resource('programs', AdminProgramController::class);

    Route::resource('applications', AdminApplicationController::class);
    Route::post('/applications/{application}/approve', [AdminApplicationController::class, 'approve'])->name('applications.approve');
    Route::post('/applications/{application}/reject', [AdminApplicationController::class, 'reject'])->name('applications.reject');
    Route::post('/applications/{application}/schedule-interview', [AdminApplicationController::class, 'scheduleInterview'])->name('applications.schedule-interview');
    Route::post('/applications/{application}/request-documents', [AdminApplicationController::class, 'requestDocuments'])->name('applications.request-documents');
    Route::post('/applications/{application}/assessment', [AdminApplicationController::class, 'assessment'])->name('applications.assessment');

    Route::resource('distributions', AdminDistributionController::class);
    Route::get('/distributions/{distribution}/receipt', [AdminDistributionController::class, 'printReceipt'])->name('distributions.receipt');

    Route::resource('cases', AdminCaseController::class);
    Route::post('/cases/{case}/assign', [AdminCaseController::class, 'assignWorker'])->name('cases.assign');
    Route::post('/cases/{case}/close', [AdminCaseController::class, 'close'])->name('cases.close');

    Route::resource('grievances', AdminGrievanceController::class);
    Route::post('/grievances/{grievance}/assign', [AdminGrievanceController::class, 'assignInvestigator'])->name('grievances.assign');
    Route::post('/grievances/{grievance}/resolve', [AdminGrievanceController::class, 'resolve'])->name('grievances.resolve');
    Route::post('/grievances/{grievance}/dismiss', [AdminGrievanceController::class, 'dismiss'])->name('grievances.dismiss');

    Route::get('/reports/beneficiaries', [AdminReportController::class, 'beneficiaries'])->name('reports.beneficiaries');
    Route::get('/reports/beneficiaries/export/{format}', [AdminReportController::class, 'exportBeneficiaries'])->name('reports.beneficiaries.export');
    Route::get('/reports/distributions', [AdminReportController::class, 'distributions'])->name('reports.distributions');
    Route::get('/reports/distributions/export/{format}', [AdminReportController::class, 'exportDistributions'])->name('reports.distributions.export');
    Route::get('/reports/programs', [AdminReportController::class, 'programs'])->name('reports.programs');
    Route::get('/reports/demographics', [AdminReportController::class, 'demographics'])->name('reports.demographics');
    Route::get('/reports/cases', [AdminReportController::class, 'cases'])->name('reports.cases');
    Route::get('/reports/financial', [AdminReportController::class, 'financial'])->name('reports.financial');
    Route::get('/reports/grievances', [AdminReportController::class, 'grievances'])->name('reports.grievances');

    Route::get('/settings', [AdminSettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings', [AdminSettingsController::class, 'update'])->name('settings.update');

    Route::get('/api/chart-data', [AdminApiController::class, 'chartData'])->name('api.chart-data');
    Route::get('/api/beneficiary-map', [AdminApiController::class, 'beneficiaryMap'])->name('api.beneficiary-map');
    Route::get('/api/notifications', [AdminApiController::class, 'notifications'])->name('api.notifications');
    Route::post('/api/notifications/read-all', [AdminApiController::class, 'markAllNotificationsRead'])->name('api.notifications.read-all');
});

Route::middleware(['auth', 'verified', 'check.role:beneficiary'])->prefix('beneficiary')->name('beneficiary.')->group(function () {
    Route::get('/dashboard', [BeneficiaryDashboardController::class, 'index'])->name('dashboard');

    Route::resource('applications', BeneficiaryApplicationController::class);
    Route::post('/applications/{application}/submit', [BeneficiaryApplicationController::class, 'submit'])->name('applications.submit');

    Route::resource('distributions', BeneficiaryDistributionController::class)->only(['index', 'show']);
    Route::get('/distributions/{distribution}/receipt', [BeneficiaryDistributionController::class, 'downloadReceipt'])->name('distributions.receipt');

    Route::resource('grievances', BeneficiaryGrievanceController::class);

    Route::get('/profile', [BeneficiaryProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [BeneficiaryProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [BeneficiaryProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/documents', [BeneficiaryProfileController::class, 'uploadDocument'])->name('profile.documents');

    Route::get('/messages', [BeneficiaryMessageController::class, 'index'])->name('messages.index');
    Route::post('/messages', [BeneficiaryMessageController::class, 'store'])->name('messages.store');
});

require __DIR__.'/auth.php';
