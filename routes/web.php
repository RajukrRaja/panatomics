<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ProjectTaskController;
use App\Http\Controllers\Admin\InvoiceController;
use App\Http\Controllers\PublicInvoiceController;
use App\Http\Controllers\Api\ChatProxyController;
use App\Http\Controllers\Admin\ServiceCategoryController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\PricingPlanController;
use App\Http\Controllers\Admin\ServicePackageController;
use App\Http\Controllers\Admin\AiCallCOntroller;
use App\Http\Controllers\InstantContactController;
use App\Http\Controllers\PublicServiceController;
use App\Http\Controllers\PublicIndustryController;
use App\Http\Controllers\PublicBlogController;
use App\Http\Controllers\PublicCaseStudyController;
use App\Http\Controllers\PublicTeamController;
use App\Http\Controllers\PublicPageController;

Route::post('/instant-contact', [InstantContactController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('instant-contact.store');

Route::post('/ai/chat', [AiCallController::class, 'chat'])
    ->name('ai.chat');

Route::post('/chat', [ChatProxyController::class, 'chat']);

Route::get('/', [ServiceController::class, 'welcome'])->name('home');

Route::prefix('services')
    ->name('services.')
    ->controller(PublicServiceController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/{slug}', 'show')
            ->where('slug', '[a-z0-9\-]+')
            ->name('show');
    });

Route::prefix('service-categories')
    ->name('service-categories.')
    ->controller(PublicServiceController::class)
    ->group(function () {
        Route::get('/', 'categories')->name('index');
        Route::get('/{slug}', 'byCategory')
            ->where('slug', '[a-z0-9\-]+')
            ->name('show');
    });

Route::prefix('industries')
    ->name('industries.')
    ->controller(PublicIndustryController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/{slug}', 'show')
            ->where('slug', '[a-z0-9\-]+')
            ->name('show');
    });

Route::prefix('blog')
    ->name('blog.')
    ->controller(PublicBlogController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/category/{category}', 'category')
            ->where('category', '[a-z0-9\-]+')
            ->name('category');
        Route::get('/tag/{tag}', 'tag')
            ->where('tag', '[a-z0-9\-]+')
            ->name('tag');
        Route::get('/{slug}', 'show')
            ->where('slug', '[a-z0-9\-]+')
            ->name('show');
    });

Route::prefix('case-studies')
    ->name('case-studies.')
    ->controller(PublicCaseStudyController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/{slug}', 'show')
            ->where('slug', '[a-z0-9\-]+')
            ->name('show');
    });

Route::prefix('team')
    ->name('team.')
    ->controller(PublicTeamController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/{slug}', 'show')
            ->where('slug', '[a-z0-9\-]+')
            ->name('show');
    });

Route::controller(PublicPageController::class)->group(function () {
    Route::get('/about', 'about')->name('about');
    Route::get('/contact', 'contact')->name('contact');
    Route::get('/pricing', 'pricing')->name('pricing');
    Route::get('/faq', 'faq')->name('faq');
    Route::get('/careers', 'careers')->name('careers');
    Route::get('/portfolio', 'portfolio')->name('portfolio');
    Route::get('/testimonials', 'testimonials')->name('testimonials');
    Route::get('/how-we-work', 'howWeWork')->name('how-we-work');
    Route::get('/privacy-policy', 'privacy')->name('privacy');
    Route::get('/terms-and-conditions', 'terms')->name('terms');
    Route::get('/cookie-policy', 'cookies')->name('cookies');
    Route::get('/refund-policy', 'refund')->name('refund');
    Route::get('/sitemap', 'sitemap')->name('sitemap');
});


Route::prefix('solutions')->name('solutions.')->controller(PublicPageController::class)->group(function () {
    Route::get('/client-relationships', 'relationships')->name('relationships');
    Route::get('/business-operations', 'operations')->name('operations');
    Route::get('/team-management', 'teams')->name('teams');
    Route::get('/performance-growth', 'growth')->name('growth');
});

Route::get('/invoice/{token}', [PublicInvoiceController::class, 'show'])
    ->name('public.invoices.show');

Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login']);

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin/users')
    ->name('admin.users.')
    ->group(function () {
        Route::get('/', [UserManagementController::class, 'index'])
            ->name('index');

        Route::get('/create', [UserManagementController::class, 'create'])
            ->name('create');

        Route::post('/', [UserManagementController::class, 'store'])
            ->name('store');

        Route::get('/{user}', [UserManagementController::class, 'show'])
            ->whereNumber('user')
            ->name('show');

        Route::get('/{user}/edit', [UserManagementController::class, 'edit'])
            ->whereNumber('user')
            ->name('edit');

        Route::put('/{user}', [UserManagementController::class, 'update'])
            ->whereNumber('user')
            ->name('update');

        Route::delete('/{user}', [UserManagementController::class, 'destroy'])
            ->whereNumber('user')
            ->name('destroy');
    });

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin/leads')
    ->name('admin.leads.')
    ->group(function () {

        Route::get('/', [LeadController::class, 'index'])
            ->name('index');

        Route::get('/create', [LeadController::class, 'create'])
            ->name('create');

        Route::post('/', [LeadController::class, 'store'])
            ->name('store');

        Route::get('/export-csv', [LeadController::class, 'exportCsv'])
            ->name('export-csv');

        Route::post('/import-csv', [LeadController::class, 'importCsv'])
            ->name('import-csv');

        Route::get('/download-csv-template', [LeadController::class, 'downloadCsvTemplate'])
            ->name('download-csv-template');

        Route::get('/stats', [LeadController::class, 'stats'])
            ->name('stats');

        Route::get('/upcoming-follow-ups', [LeadController::class, 'upcomingFollowUps'])
            ->name('upcoming-follow-ups');

        Route::get('/overdue-follow-ups', [LeadController::class, 'overdueFollowUps'])
            ->name('overdue-follow-ups');

        Route::get('/duplicate-check', [LeadController::class, 'duplicateCheck'])
            ->name('duplicate-check');

        Route::post('/bulk-assign', [LeadController::class, 'bulkAssign'])
            ->name('bulk-assign');

        Route::post('/bulk-update-status', [LeadController::class, 'bulkUpdateStatus'])
            ->name('bulk-update-status');

        Route::post('/bulk-update-priority', [LeadController::class, 'bulkUpdatePriority'])
            ->name('bulk-update-priority');

        Route::delete('/bulk-delete', [LeadController::class, 'bulkDelete'])
            ->name('bulk-delete');

        Route::post('/{lead}/send-email', [LeadController::class, 'sendEmail'])
            ->whereNumber('lead')
            ->name('send-email');

        Route::post('/{lead}/mark-contacted', [LeadController::class, 'markContacted'])
            ->whereNumber('lead')
            ->name('mark-contacted');

        Route::get('/{lead}/edit', [LeadController::class, 'edit'])
            ->whereNumber('lead')
            ->name('edit');

        Route::put('/{lead}', [LeadController::class, 'update'])
            ->whereNumber('lead')
            ->name('update');

        Route::delete('/{lead}', [LeadController::class, 'destroy'])
            ->whereNumber('lead')
            ->name('destroy');

        Route::post('/admin/leads/{lead}/mark-contacted', [LeadController::class, 'markContacted']);

        Route::get('/{lead}', [LeadController::class, 'show'])
            ->whereNumber('lead')
            ->name('show');
    });

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin/projects')
    ->name('admin.projects.')
    ->group(function () {
        Route::get('/', [ProjectController::class, 'index'])
            ->name('index');

        Route::get('/create', [ProjectController::class, 'create'])
            ->name('create');

        Route::post('/', [ProjectController::class, 'store'])
            ->name('store');

        Route::get('/{project}', [ProjectController::class, 'show'])
            ->whereNumber('project')
            ->name('show');

        Route::get('/{project}/edit', [ProjectController::class, 'edit'])
            ->whereNumber('project')
            ->name('edit');

        Route::put('/{project}', [ProjectController::class, 'update'])
            ->whereNumber('project')
            ->name('update');

        Route::delete('/{project}', [ProjectController::class, 'destroy'])
            ->whereNumber('project')
            ->name('destroy');

        Route::prefix('{project}/tasks')
            ->name('tasks.')
            ->whereNumber('project')
            ->group(function () {
                Route::get('/', [ProjectTaskController::class, 'index'])
                    ->name('index');

                Route::get('/create', [ProjectTaskController::class, 'create'])
                    ->name('create');

                Route::post('/', [ProjectTaskController::class, 'store'])
                    ->name('store');

                Route::get('/{task}', [ProjectTaskController::class, 'show'])
                    ->whereNumber('task')
                    ->name('show');

                Route::get('/{task}/edit', [ProjectTaskController::class, 'edit'])
                    ->whereNumber('task')
                    ->name('edit');

                Route::put('/{task}', [ProjectTaskController::class, 'update'])
                    ->whereNumber('task')
                    ->name('update');

                Route::delete('/{task}', [ProjectTaskController::class, 'destroy'])
                    ->whereNumber('task')
                    ->name('destroy');
            });
    });

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin/invoices')
    ->name('admin.invoices.')
    ->controller(InvoiceController::class)
    ->group(function () {
        Route::get('/', 'index')
            ->name('index');

        Route::get('/create', 'create')
            ->name('create');

        Route::post('/', 'store')
            ->name('store');

        Route::get('/pending', 'pending')
            ->name('pending');

        Route::get('/paid', 'paid')
            ->name('paid');

        Route::get('/{invoice}/edit', 'edit')
            ->whereNumber('invoice')
            ->name('edit');

        Route::get('/{invoice}', 'show')
            ->whereNumber('invoice')
            ->name('show');

        Route::put('/{invoice}', 'update')
            ->whereNumber('invoice')
            ->name('update');

        Route::delete('/{invoice}', 'destroy')
            ->whereNumber('invoice')
            ->name('destroy');

        Route::patch('/{invoice}/mark-sent', 'markSent')
            ->whereNumber('invoice')
            ->name('mark-sent');

        Route::patch('/{invoice}/mark-paid', 'markPaid')
            ->whereNumber('invoice')
            ->name('mark-paid');

        Route::post('/{invoice}/send-email', 'sendEmail')
            ->whereNumber('invoice')
            ->name('send-email');
    });

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->group(function () {

        Route::prefix('service-categories')
            ->name('admin.service-categories.')
            ->controller(ServiceCategoryController::class)
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{serviceCategory}/edit', 'edit')->whereNumber('serviceCategory')->name('edit');
                Route::put('/{serviceCategory}', 'update')->whereNumber('serviceCategory')->name('update');
                Route::get('/{serviceCategory}', 'show')->whereNumber('serviceCategory')->name('show');
                Route::delete('/{serviceCategory}', 'destroy')->whereNumber('serviceCategory')->name('destroy');
            });

        Route::prefix('services')
            ->name('admin.services.')
            ->controller(ServiceController::class)
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{service}/edit', 'edit')->whereNumber('service')->name('edit');
                Route::put('/{service}', 'update')->whereNumber('service')->name('update');
                Route::get('/{service}', 'show')->whereNumber('service')->name('show');
                Route::delete('/{service}', 'destroy')->whereNumber('service')->name('destroy');
            });

        Route::prefix('pricing-plans')
            ->name('admin.pricing-plans.')
            ->controller(PricingPlanController::class)
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::get('/{pricing_plan}/edit', 'edit')->whereNumber('pricing_plan')->name('edit');
                Route::put('/{pricing_plan}', 'update')->whereNumber('pricing_plan')->name('update');
                Route::get('/{pricing_plan}', 'show')->whereNumber('pricing_plan')->name('show');
                Route::delete('/{pricing_plan}', 'destroy')->whereNumber('pricing_plan')->name('destroy');
            });

        Route::prefix('service-packages')
            ->name('admin.service-packages.')
            ->controller(ServicePackageController::class)
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/create', 'create')->name('create');
                Route::post('/', 'store')->name('store');
                Route::put('/{servicePackage}/items', 'syncItems')->whereNumber('servicePackage')->name('items.sync');
                Route::get('/{servicePackage}/edit', 'edit')->whereNumber('servicePackage')->name('edit');
                Route::put('/{servicePackage}', 'update')->whereNumber('servicePackage')->name('update');
                Route::get('/{servicePackage}', 'show')->whereNumber('servicePackage')->name('show');
                Route::delete('/{servicePackage}', 'destroy')->whereNumber('servicePackage')->name('destroy');
            });
    });
