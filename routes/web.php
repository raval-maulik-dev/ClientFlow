<?php

use App\Http\Controllers\CatalogAuthController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CatalogEnquiryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FollowUpController;
use App\Http\Controllers\InvitationController;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\UserManagementController;
use App\Models\Plan;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $plans = Plan::active()->get();

    return view('welcome', compact('plans'));
});

Route::middleware(['throttle:60,1', 'catalog.enabled'])->group(function () {
    Route::get('catalog/{slug}', [CatalogController::class, 'show'])->name('catalog.show');
    Route::get('catalog/{slug}/{productSlug}', [CatalogController::class, 'product'])->name('catalog.product');

    Route::get('catalog/{slug}/auth/login', [CatalogAuthController::class, 'showLogin'])->name('catalog.login');
    Route::post('catalog/{slug}/auth/login', [CatalogAuthController::class, 'login'])->name('catalog.login.store');
    Route::get('catalog/{slug}/auth/register', [CatalogAuthController::class, 'showRegister'])->name('catalog.register');
    Route::post('catalog/{slug}/auth/register', [CatalogAuthController::class, 'register'])->name('catalog.register.store');
    Route::post('catalog/{slug}/auth/logout', [CatalogAuthController::class, 'logout'])->name('catalog.logout');

    Route::get('catalog/{slug}/{productSlug}/enquiry', [CatalogEnquiryController::class, 'create'])->name('catalog.enquiry.create');
    Route::post('catalog/{slug}/{productSlug}/enquiry', [CatalogEnquiryController::class, 'store'])->name('catalog.enquiry.store');
});

Route::get('invitations/{token}/accept', [InvitationController::class, 'accept'])->name('invitations.accept');
Route::post('invitations/{token}/accept', [InvitationController::class, 'store'])->name('invitations.store');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
    'set.tenant',
])->group(function () {
    Route::get('/onboarding', [OnboardingController::class, 'show'])->name('onboarding.show');
    Route::post('/onboarding', [OnboardingController::class, 'store'])->name('onboarding.store');

    Route::middleware('onboarding')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('customers', CustomerController::class);
        Route::resource('products', ProductController::class);
        Route::resource('purchases', PurchaseController::class);
        Route::resource('follow-ups', FollowUpController::class)->except(['show']);
        Route::patch('follow-ups/{followUp}/complete', [FollowUpController::class, 'complete'])->name('follow-ups.complete');
        Route::patch('follow-ups/{followUp}/skip', [FollowUpController::class, 'skip'])->name('follow-ups.skip');
        Route::get('reports', [ReportController::class, 'index'])->name('reports.index')->middleware('plan.feature:reports');
        Route::get('settings', [SettingsController::class, 'show'])->name('settings.show');
        Route::put('settings', [SettingsController::class, 'update'])->name('settings.update');
        Route::patch('settings/catalog', [SettingsController::class, 'updateCatalog'])->name('settings.catalog.update');
        Route::get('settings/users', [UserManagementController::class, 'index'])->name('settings.users.index');
        Route::get('settings/users/invite', [UserManagementController::class, 'invite'])->name('settings.users.invite');
        Route::post('settings/users/invite', [UserManagementController::class, 'sendInvite'])->name('settings.users.send-invite');
        Route::delete('settings/users/{user}', [UserManagementController::class, 'destroy'])->name('settings.users.destroy');
    });
});
