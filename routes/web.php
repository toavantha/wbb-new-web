<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\Admin\AboutPageController as AdminAboutPageController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\BoardMemberController as AdminBoardMemberController;
use App\Http\Controllers\Admin\CareerController as AdminCareerController;
use App\Http\Controllers\Admin\CmsActivityController;
use App\Http\Controllers\Admin\ContactController as AdminContactController;
use App\Http\Controllers\Admin\ContactInformationController as AdminContactInformationController;
use App\Http\Controllers\Admin\ContractAwardController as AdminContractAwardController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DownloadController as AdminDownloadController;
use App\Http\Controllers\Admin\EmailVerificationController;
use App\Http\Controllers\Admin\EmployeeController as AdminEmployeeController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\FaqController as AdminFaqController;
use App\Http\Controllers\Admin\GovernmentAffiliationController as AdminGovernmentAffiliationController;
use App\Http\Controllers\Admin\HeroSlideController as AdminHeroSlideController;
use App\Http\Controllers\Admin\ImportantNoticeController as AdminImportantNoticeController;
use App\Http\Controllers\Admin\InformationOfficerController as AdminInformationOfficerController;
use App\Http\Controllers\Admin\LegalPageController as AdminLegalPageController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\NewsletterController as AdminNewsletterController;
use App\Http\Controllers\Admin\PasswordController as AdminPasswordController;
use App\Http\Controllers\Admin\PasswordResetController as AdminPasswordResetController;
use App\Http\Controllers\Admin\ProcurementController as AdminProcurementController;
use App\Http\Controllers\Admin\PublicationController as AdminPublicationController;
use App\Http\Controllers\Admin\RtiDocumentController as AdminRtiDocumentController;
use App\Http\Controllers\Admin\RtiRegulationDocumentController as AdminRtiRegulationDocumentController;
use App\Http\Controllers\Admin\StoredFileController as AdminStoredFileController;
use App\Http\Controllers\Admin\UserRegistrationController as AdminUserRegistrationController;
use App\Http\Controllers\Admin\VideoController as AdminVideoController;
use App\Http\Controllers\Admin\WelfareSchemeController as AdminWelfareSchemeController;
use App\Http\Controllers\CareerController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ContractAwardController;
use App\Http\Controllers\CspReportController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LegalPageController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\ProcurementController;
use App\Http\Controllers\PublicationController;
use App\Http\Controllers\RtiController;
use App\Http\Controllers\SchemeController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\VideoController;
use App\Http\Middleware\EnsureCmsSessionIsActive;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Official Website Routes
|--------------------------------------------------------------------------
*/

Route::prefix('{language}')
    ->whereIn('language', ['en', 'si', 'ta'])
    ->group(function () {
        Route::get('/', [HomeController::class, 'index'])->name('home');
        Route::get('/about', fn () => redirect()->route('about.vision'))->name('about');
        Route::get('/about/vision', [AboutController::class, 'vision'])->name('about.vision');
        Route::get('/about/history', [AboutController::class, 'history'])->name('about.history');
        Route::get('/about/team', [AboutController::class, 'team'])->name('about.team');
        Route::get('/employees', fn () => redirect()->route('about.team'))->name('employees');
        Route::get('/schemes/{welfareScheme:slug}', [SchemeController::class, 'show'])->name('schemes.show');
        Route::get('/publications', [PublicationController::class, 'index'])->name('publications');
        Route::get('/publications/{publication}/download', [PublicationController::class, 'download'])->name('publications.download');
        Route::get('/faq', [FaqController::class, 'index'])->name('faq');
        Route::view('/social-registry', 'frontend.social-registry')->name('social-registry');
        Route::get('/rti/act', [RtiController::class, 'act'])->name('rti.act');
        Route::get('/rti/regulations', [RtiController::class, 'regulations'])->name('rti.regulations');
        Route::get('/rti/regulations/documents/{rtiRegulationDocument}/file', [RtiController::class, 'regulationFile'])->name('rti.regulations.file');
        Route::get('/rti/regulations/documents/{rtiRegulationDocument}/download', [RtiController::class, 'regulationDownload'])->name('rti.regulations.download');
        Route::get('/rti/application-form', [RtiController::class, 'applicationForm'])->name('rti.application-form');
        Route::get('/rti/information-officer', [RtiController::class, 'informationOfficer'])->name('rti.information-officer');
        Route::get('/rti/{section}/file/{locale?}', [RtiController::class, 'file'])
            ->whereIn('section', ['act', 'regulations', 'application-form'])
            ->whereIn('locale', ['en', 'si', 'ta'])
            ->name('rti.file');
        Route::get('/rti/{section}/download/{locale?}', [RtiController::class, 'download'])
            ->whereIn('section', ['act', 'regulations', 'application-form'])
            ->whereIn('locale', ['en', 'si', 'ta'])
            ->name('rti.download');
        Route::get('/media', [MediaController::class, 'index'])->name('media');
        Route::get('/events', [EventController::class, 'index'])->name('events');
        Route::get('/newsletters', [NewsletterController::class, 'index'])->name('newsletters');
        Route::get('/videos', [VideoController::class, 'index'])->name('videos');
        Route::get('/newsletters/{newsletter}/download/{locale?}', [NewsletterController::class, 'download'])
            ->whereIn('locale', ['en', 'si', 'ta'])
            ->name('newsletters.download');
        Route::get('/media/{slug}', [MediaController::class, 'show'])->name('media.detail');
        Route::get('/careers', [CareerController::class, 'index'])->name('careers');
        Route::get('/careers/{career}/documents/{documentType}', [CareerController::class, 'downloadDocument'])
            ->whereIn('documentType', ['tor', 'details', 'application'])
            ->name('careers.documents.download');
        Route::get('/procurements', [ProcurementController::class, 'index'])->name('procurements');
        Route::get('/contract-awards/{contractAward}/download', [ContractAwardController::class, 'download'])->name('contract-awards.download');
        Route::get('/contract-awards/{contractAward}/view', [ContractAwardController::class, 'view'])->name('contract-awards.view');
        Route::get('/procurements/{procurement}/download/{locale?}', [ProcurementController::class, 'download'])
            ->whereIn('locale', ['en', 'si', 'ta'])
            ->name('procurements.download');
        Route::get('/procurements/{procurement}/view/{locale?}', [ProcurementController::class, 'view'])
            ->whereIn('locale', ['en', 'si', 'ta'])
            ->name('procurements.view');
        Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
        Route::post('/contact/submit', [ContactController::class, 'submit'])->middleware('throttle:3,1')->name('contact.submit');
        Route::get('/search', SearchController::class)->name('search');
        Route::get('/privacy-policy', [LegalPageController::class, 'show'])->defaults('slug', 'privacy-policy')->name('legal.privacy');
        Route::get('/copyright-notice', [LegalPageController::class, 'show'])->defaults('slug', 'copyright-notice')->name('legal.copyright');
        Route::get('/disclaimer', [LegalPageController::class, 'show'])->defaults('slug', 'disclaimer')->name('legal.disclaimer');
    });

Route::get('/', [LocaleController::class, 'root']);
Route::post('/csp-reports', CspReportController::class)
    ->middleware('throttle:60,1')
    ->name('csp-reports');
Route::get('/sitemap.xml', [SitemapController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');
Route::get('/locale/{lang}', [LocaleController::class, 'switch'])
    ->whereIn('lang', ['en', 'si', 'ta'])
    ->name('locale.switch');

/*
|--------------------------------------------------------------------------
| Administrative Content Management Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->group(function () {
    // Admin Guest Auth Routes
    Route::get('/login', [AdminAuthController::class, 'loginForm'])->name('admin.login');
    Route::post('/login', [AdminAuthController::class, 'login'])->middleware('throttle:5,1')->name('admin.login.submit');
    Route::get('/register', [AdminAuthController::class, 'registerForm'])->name('admin.register');
    Route::post('/register', [AdminAuthController::class, 'register'])->middleware('throttle:5,1')->name('admin.register.submit');
    Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');
    Route::post('/email/verification-notification', [EmailVerificationController::class, 'resend'])
        ->middleware('throttle:5,1')
        ->name('verification.send');
    Route::get('/forgot-password', [AdminPasswordResetController::class, 'create'])->name('admin.password.request');
    Route::post('/forgot-password', [AdminPasswordResetController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('admin.password.email');
    Route::get('/reset-password/{token}', [AdminPasswordResetController::class, 'edit'])->name('admin.password.reset');
    Route::post('/reset-password', [AdminPasswordResetController::class, 'update'])
        ->middleware('throttle:5,1')
        ->name('admin.password.reset.submit');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

    // Admin Protected Routes
    Route::middleware(['auth', EnsureCmsSessionIsActive::class])->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index']);
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
        Route::get('/activity', [CmsActivityController::class, 'index'])
            ->middleware('can:manage-cms-users')
            ->name('admin.activity.index');
        Route::get('/activity/export', [CmsActivityController::class, 'export'])
            ->middleware('can:manage-cms-users')
            ->name('admin.activity.export');
        Route::get('/files/{path}', [AdminStoredFileController::class, 'show'])
            ->where('path', '.*')
            ->name('admin.files.show');
        Route::get('/password', [AdminPasswordController::class, 'edit'])->name('admin.password.edit');
        Route::put('/password', [AdminPasswordController::class, 'update'])->name('admin.password.update');

        // News & Press Releases Management
        Route::patch('news/{news}/archive', [AdminNewsController::class, 'archive'])->name('admin.news.archive');
        Route::patch('news/{news}/restore', [AdminNewsController::class, 'restore'])->name('admin.news.restore');
        Route::resource('news', AdminNewsController::class, ['as' => 'admin']);
        Route::resource('events', AdminEventController::class, ['as' => 'admin'])->except('show');
        Route::resource('newsletters', AdminNewsletterController::class, ['as' => 'admin'])->except('show');
        Route::resource('videos', AdminVideoController::class, ['as' => 'admin'])->except('show');
        Route::resource('faqs', AdminFaqController::class, ['as' => 'admin'])->except('show');
        Route::get('/rti/information-officer', [AdminInformationOfficerController::class, 'edit'])->name('admin.rti.information-officer.edit');
        Route::put('/rti/information-officer', [AdminInformationOfficerController::class, 'update'])->name('admin.rti.information-officer.update');
        Route::post('/rti/regulations', [AdminRtiRegulationDocumentController::class, 'store'])->name('admin.rti.regulations.store');
        Route::delete('/rti/regulations/{rtiRegulationDocument}', [AdminRtiRegulationDocumentController::class, 'destroy'])->name('admin.rti.regulations.destroy');
        Route::get('/rti/{section}', [AdminRtiDocumentController::class, 'edit'])
            ->whereIn('section', ['act', 'regulations', 'application-form'])
            ->name('admin.rti.documents.edit');
        Route::put('/rti/{section}', [AdminRtiDocumentController::class, 'update'])
            ->whereIn('section', ['act', 'regulations', 'application-form'])
            ->name('admin.rti.documents.update');
        Route::get('/about/{page}', [AdminAboutPageController::class, 'edit'])
            ->whereIn('page', ['vision', 'history'])
            ->name('admin.about.edit');
        Route::put('/about/{page}', [AdminAboutPageController::class, 'update'])
            ->whereIn('page', ['vision', 'history'])
            ->name('admin.about.update');
        Route::get('/legal/{slug}', [AdminLegalPageController::class, 'edit'])
            ->whereIn('slug', ['privacy-policy', 'copyright-notice', 'disclaimer'])
            ->name('admin.legal.edit');
        Route::put('/legal/{slug}', [AdminLegalPageController::class, 'update'])
            ->whereIn('slug', ['privacy-policy', 'copyright-notice', 'disclaimer'])
            ->name('admin.legal.update');

        // Important Information Ticker Management
        Route::resource('important-information', AdminImportantNoticeController::class, ['as' => 'admin'])->except('show');

        // Homepage hero slideshow photographs
        Route::resource('hero-slides', AdminHeroSlideController::class, ['as' => 'admin'])->except('show');

        // Publications & Circulars Management
        Route::resource('publications', AdminPublicationController::class, ['as' => 'admin']);

        // Downloadable Forms & Guidelines Management
        Route::resource('downloads', AdminDownloadController::class, ['as' => 'admin']);

        // Careers & Vacancies Management
        Route::patch('careers/{career}/extend-deadline', [AdminCareerController::class, 'extendDeadline'])
            ->name('admin.careers.extend-deadline');
        Route::resource('careers', AdminCareerController::class, ['as' => 'admin']);

        // Procurement Notices, Tender Documents & TORs Management
        Route::patch('procurements/{procurement}/extend-deadline', [AdminProcurementController::class, 'extendDeadline'])
            ->name('admin.procurements.extend-deadline');
        Route::resource('procurements', AdminProcurementController::class, ['as' => 'admin']);
        Route::resource('contract-awards', AdminContractAwardController::class, ['as' => 'admin'])
            ->except('show')
            ->parameters(['contract-awards' => 'contractAward']);

        // Employee Directory Management
        Route::resource('employees', AdminEmployeeController::class, ['as' => 'admin'])->except('show');

        // Welfare Schemes Management
        Route::resource('welfare-schemes', AdminWelfareSchemeController::class, ['as' => 'admin'])->except('show');

        Route::middleware('can:manage-cms-users')->group(function () {
            Route::resource('board-members', AdminBoardMemberController::class, ['as' => 'admin'])->except('show');
            Route::resource('government-affiliations', AdminGovernmentAffiliationController::class, ['as' => 'admin'])->except('show');
            Route::get('/contact-information/edit', [AdminContactInformationController::class, 'edit'])->name('admin.contact-information.edit');
            Route::put('/contact-information', [AdminContactInformationController::class, 'update'])->name('admin.contact-information.update');
        });

        Route::middleware('can:view-citizen-inquiries')->group(function () {
            Route::get('/contacts', [AdminContactController::class, 'index'])->name('admin.contacts.index');
            Route::get('/contacts/{id}', [AdminContactController::class, 'show'])->name('admin.contacts.show');
            Route::put('/contacts/{id}', [AdminContactController::class, 'update'])->name('admin.contacts.update');
            Route::delete('/contacts/{id}', [AdminContactController::class, 'destroy'])->name('admin.contacts.destroy');
        });

        Route::middleware('can:manage-cms-users')->group(function () {
            Route::get('/users', [AdminUserRegistrationController::class, 'index'])->name('admin.users.index');
            Route::get('/users/current', [AdminUserRegistrationController::class, 'currentUsers'])->name('admin.users.current');
            Route::get('/users/{user}/edit', [AdminUserRegistrationController::class, 'edit'])->name('admin.users.edit');
            Route::put('/users/{user}', [AdminUserRegistrationController::class, 'update'])->name('admin.users.update');
            Route::post('/users/{user}/temporary-password', [AdminUserRegistrationController::class, 'setTemporaryPassword'])->name('admin.users.temporary-password');
            Route::delete('/users/{user}', [AdminUserRegistrationController::class, 'destroy'])->name('admin.users.destroy');
            Route::put('/users/{user}/approve', [AdminUserRegistrationController::class, 'approve'])->name('admin.users.approve');
            Route::delete('/users/{user}/reject', [AdminUserRegistrationController::class, 'reject'])->name('admin.users.reject');
        });
    });
});
