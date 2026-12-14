<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\CauseController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DonateController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\DatatableController;
use App\Http\Controllers\ProductsGridController;
use App\Http\Controllers\ApexChartController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;


// Landing & Halaman Publik
Route::get('/', [HomeController::class, 'index'])->name('Home');
Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/movie', [MovieController::class, 'index'])->name('movie.index');
Route::get('/about', [AboutController::class, 'index'])->name('about');

Route::get('/causes', [CauseController::class, 'index'])->name('causes.index');
Route::get('/causes/detail', [CauseController::class, 'detail'])->name('causes.detail');
Route::get('/causes/detail/{slug}', [CauseController::class, 'detail'])->name('causes.slug');

Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/detail', [EventController::class, 'detail'])->name('events.detail');
Route::get('/events/detail/{slug}', [EventController::class, 'detail'])->name('events.slug');

Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');

Route::get('/pages/faq', [PageController::class, 'faq'])->name('pages.faq');
Route::get('/pages/testimonial', [PageController::class, 'testimonial'])->name('pages.testimonial');
Route::get('/pages/gallery', [PageController::class, 'gallery'])->name('pages.gallery');
Route::get('/pages/volunteer', [PageController::class, 'volunteer'])->name('pages.volunteer');
Route::get('/pages/search-result', [PageController::class, 'searchResult'])->name('pages.search-result');
Route::get('/pages/error', [PageController::class, 'error'])->name('pages.error');
Route::get('/pages/coming-soon', [PageController::class, 'comingSoon'])->name('pages.coming-soon');

Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::get('/testimonial', [PageController::class, 'testimonial'])->name('testimonial');
Route::get('/gallery', [PageController::class, 'gallery'])->name('gallery');
Route::get('/volunteer', [PageController::class, 'volunteer'])->name('volunteer');
Route::get('/search-result', [PageController::class, 'searchResult'])->name('search-result');
Route::get('/error', [PageController::class, 'error'])->name('error');
Route::get('/coming-soon', [PageController::class, 'comingSoon'])->name('coming-soon');

// Autentikasi (Login Google, Register + PIN Email, Logout)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google');
    Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');

    Route::get('/register/verify-pin', [AuthController::class, 'showVerifyPinForm'])->name('register.verify-pin');
    Route::post('/register/verify-pin', [AuthController::class, 'verifyPin'])->name('register.verify-pin.submit');
    Route::post('/register/resend-pin', [AuthController::class, 'resendPin'])->name('register.resend-pin');

    // Langsung menuju form pendaftaran
    Route::get('/register/{role?}', [AuthController::class, 'showRegisterForm'])
        ->whereIn('role', ['donatur', 'admin'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Midtrans Webhook Callback (Public, CSRF-exempt)
Route::post('/midtrans/callback', [DonateController::class, 'midtransCallback'])->name('midtrans.callback');

// Profil, Halaman & Proses Donasi (Wajib Login)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::get('/donate', [DonateController::class, 'index'])->name('donate');
    Route::post('/donate', [DonateController::class, 'store'])->name('donate.store');
    Route::get('/donate/checkout/{code}', [DonateController::class, 'checkout'])->name('donate.checkout');
    Route::post('/donate/midtrans/sync/{code}', [DonateController::class, 'syncMidtransStatus'])->name('donate.midtrans.sync');
    Route::get('/donate/status/{code}', [DonateController::class, 'checkStatus'])->name('donate.status');
    Route::get('/donate/receipt/{code}', [DonateController::class, 'receipt'])->name('donate.receipt');
});

// Dashboard & Manajemen Admin (Wajib Login + Role Admin)
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/admin/dashboard', [DashboardController::class, 'index']);

    Route::get('/admin/donations', [DonateController::class, 'adminDonations'])->name('admin.donations');
    Route::get('/admin/donations/verify', [DonateController::class, 'adminVerifications']);
    Route::get('/admin/donations/{id}', [DonateController::class, 'adminDonationDetail'])->name('admin.donations.detail');
    Route::post('/admin/donations/{id}/status', [DonateController::class, 'updateStatus'])->name('admin.donations.status');
    Route::get('/admin/donors', [DonateController::class, 'adminDonors'])->name('admin.donors');
    Route::get('/admin/transactions', [DonateController::class, 'adminTransactions'])->name('admin.transactions');
    Route::get('/admin/payments/verification', [DonateController::class, 'adminVerifications'])->name('admin.payments.verification');
    Route::get('/admin/payments/verifications', [DonateController::class, 'adminVerifications']);
    Route::get('/admin/verifications', [DonateController::class, 'adminVerifications']);
    Route::match(['GET', 'POST'], '/admin/payments/verification/{id}', [DonateController::class, 'verifyPayment'])->name('admin.payments.verify');
    Route::match(['GET', 'POST'], '/admin/payments/verify/{id}', [DonateController::class, 'verifyPayment']);
    Route::post('/admin/payments/{id}/resend-receipt', [DonateController::class, 'resendReceipt'])->name('admin.payments.resend-receipt');

    Route::get('/admin/campaigns', [CauseController::class, 'adminCampaigns'])->name('admin.campaigns');
    Route::get('/admin/campaigns/create', [CauseController::class, 'adminCampaignCreate'])->name('admin.campaigns.create');
    Route::post('/admin/campaigns', [CauseController::class, 'adminCampaignStore'])->name('admin.campaigns.store');
    Route::get('/admin/campaigns/{id}/edit', [CauseController::class, 'adminCampaignEdit'])->name('admin.campaigns.edit');
    Route::post('/admin/campaigns/{id}', [CauseController::class, 'adminCampaignUpdate'])->name('admin.campaigns.update');
    Route::delete('/admin/campaigns/{id}', [CauseController::class, 'adminCampaignDestroy'])->name('admin.campaigns.destroy');

    Route::get('/admin/categories', [CauseController::class, 'adminCategories'])->name('admin.categories');
    Route::post('/admin/categories', [CauseController::class, 'adminCategoryStore'])->name('admin.categories.store');
    Route::post('/admin/categories/{id}', [CauseController::class, 'adminCategoryUpdate'])->name('admin.categories.update');
    Route::delete('/admin/categories/{id}', [CauseController::class, 'adminCategoryDestroy'])->name('admin.categories.destroy');

    Route::get('/admin/events', [EventController::class, 'adminEvents'])->name('admin.events');
    Route::post('/admin/events', [EventController::class, 'adminEventStore'])->name('admin.events.store');
    Route::post('/admin/events/{id}', [EventController::class, 'adminEventUpdate'])->name('admin.events.update');
    Route::delete('/admin/events/{id}', [EventController::class, 'adminEventDestroy'])->name('admin.events.destroy');

    Route::get('/admin/contacts', [ContactController::class, 'adminContacts'])->name('admin.contacts');
    Route::post('/admin/contacts/{id}/status', [ContactController::class, 'adminContactStatus'])->name('admin.contacts.status');
    Route::delete('/admin/contacts/{id}', [ContactController::class, 'adminContactDestroy'])->name('admin.contacts.destroy');

    Route::get('/admin/reports', [AdminController::class, 'reports'])->name('admin.reports');
    Route::get('/admin/search', [AdminController::class, 'search'])->name('admin.search');

    Route::get('/admin/activities', [AdminController::class, 'activities'])->name('admin.activities');
    Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
    Route::post('/admin/users', [AdminController::class, 'userStore'])->name('admin.users.store');
    Route::post('/admin/users/{id}', [AdminController::class, 'userUpdate'])->name('admin.users.update');
    Route::delete('/admin/users/{id}', [AdminController::class, 'userDestroy'])->name('admin.users.destroy');
    Route::get('/admin/settings', [AdminController::class, 'settings'])->name('admin.settings');
    Route::post('/admin/settings', [AdminController::class, 'settingsUpdate'])->name('admin.settings.update');
    Route::get('/admin/help', [AdminController::class, 'help'])->name('admin.help');

    Route::get('/admin/datatable', [DatatableController::class, 'index'])->name('admin.datatable');
    Route::get('/admin/products-grid', [ProductsGridController::class, 'index'])->name('admin.products-grid');
    Route::get('/admin/apex-chart', [ApexChartController::class, 'index'])->name('admin.apex-chart');

    Route::get('/admin/ecommerce-products', [AdminController::class, 'ecommerceProducts'])->name('ecommerce.products');
    Route::get('/admin/ecommerce-order-details', [AdminController::class, 'ecommerceOrderDetails'])->name('ecommerce.orderDetails');
    Route::get('/admin/pricing-table', [AdminController::class, 'pricingTable'])->name('pricingTable');
    Route::get('/admin/table-basic-table', [AdminController::class, 'tableBasic'])->name('tableBasic');
    Route::get('/admin/table-datatable', [AdminController::class, 'tableDatatable'])->name('tableDatatable');
    Route::get('/admin/timeline', [AdminController::class, 'timeline'])->name('timeline');
    Route::get('/admin/user-profile', [AdminController::class, 'userProfile'])->name('userProfile');
    Route::get('/admin/widget-data', [AdminController::class, 'widgetData'])->name('widgetData');
    Route::get('/admin/widget-static', [AdminController::class, 'widgetStatic'])->name('widgetStatic');
    Route::get('/admin/starter-page', [AdminController::class, 'starterPage'])->name('starterPage');
    Route::get('/admin/error-403', [AdminController::class, 'error403'])->name('error403');
    Route::get('/admin/error-404', [AdminController::class, 'error404'])->name('error404');
    Route::get('/admin/error-500', [AdminController::class, 'error500'])->name('error500');

    Route::get('/ecommerce-products', [AdminController::class, 'ecommerceProducts']);
    Route::get('/ecommerce-order-details', [AdminController::class, 'ecommerceOrderDetails']);
    Route::get('/pricing-table', [AdminController::class, 'pricingTable']);
    Route::get('/table-basic-table', [AdminController::class, 'tableBasic']);
    Route::get('/table-datatable', [AdminController::class, 'tableDatatable']);
    Route::get('/timeline', [AdminController::class, 'timeline']);
    Route::get('/user-profile', [AdminController::class, 'userProfile']);
    Route::get('/widget-data', [AdminController::class, 'widgetData']);
    Route::get('/widget-static', [AdminController::class, 'widgetStatic']);
    Route::get('/starter-page', [AdminController::class, 'starterPage']);
    Route::get('/error-403', [AdminController::class, 'error403']);
    Route::get('/error-404', [AdminController::class, 'error404']);
    Route::get('/error-500', [AdminController::class, 'error500']);
});