<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\MortgageController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\PropertyVisitController;
use App\Http\Controllers\PropertyReportController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\PanoramaProxyController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PropertyApprovalController;

// ==================== PUBLIC ROUTES ====================
Route::get('/', [PropertyController::class, 'index'])->name('home');
Route::get('/properties', [PropertyController::class, 'index'])->name('properties.index');
Route::get('/properties/{slug}', [PropertyController::class, 'show'])->name('properties.show');
Route::get('/compare', [PropertyController::class, 'compare'])->name('compare');
Route::get('/map-search', fn () => view('properties.map-search'))->name('properties.map-search');
Route::get('/panorama-proxy', [PanoramaProxyController::class, 'show'])
    ->name('panorama.proxy')
    ->middleware('throttle:60,1');
Route::get('/mortgage-calculator', [MortgageController::class, 'index'])->name('mortgage.calculator');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

// Rate-limited public API Routes
Route::middleware('throttle:mortgage')->group(function () {
    Route::post('/mortgage/calculate', [MortgageController::class, 'calculate'])->name('mortgage.calculate');
});

Route::middleware('throttle:leads')->group(function () {
    Route::post('/leads', [LeadController::class, 'store'])->name('leads.store');
});

Route::post('/api/properties/geosearch', [PropertyController::class, 'geospatialSearch'])
    ->name('api.properties.geosearch')
    ->middleware('throttle:60,1');

// Public review API
Route::get('/api/reviews/{propertyId}', [ReviewController::class, 'forProperty'])
    ->name('api.reviews.property')
    ->middleware('throttle:60,1');

// ==================== AUTHENTICATION ROUTES ====================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:register');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ==================== AUTHENTICATED ROUTES (ALL ROLES) ====================
Route::middleware(['auth'])->group(function () {
    // Dashboard (universal — controller adjusts per role)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Become an Agent (buyer only — controller enforces)
    Route::get('/become-agent', [AuthController::class, 'showBecomeAgent'])->name('become-agent');
    Route::post('/become-agent', [AuthController::class, 'applyBecomeAgent'])->name('become-agent.apply');

    // Favorites (any authenticated user)
    Route::post('/favorites/toggle', [FavoriteController::class, 'toggle'])->name('favorites.toggle');
    Route::get('/dashboard/favorites', [FavoriteController::class, 'index'])->name('dashboard.favorites');

    // Reviews (any authenticated user — controller prevents self-review)
    Route::post('/reviews', [ReviewController::class, 'store'])->name('reviews.store');

    // Schedule Visit (any authenticated user)
    Route::post('/visits', [PropertyVisitController::class, 'store'])->name('visits.store');
    Route::get('/dashboard/my-visits', [PropertyVisitController::class, 'myVisits'])->name('dashboard.my-visits');

    // Report listing (any authenticated user)
    Route::post('/reports', [PropertyReportController::class, 'store'])->name('reports.store');

    // Recently viewed
    Route::get('/dashboard/recently-viewed', [DashboardController::class, 'recentlyViewed'])->name('dashboard.recently-viewed');
});

// ==================== AGENT-ONLY ROUTES ====================
Route::middleware(['auth', 'agent'])->group(function () {
    // Agent Dashboard sections
    Route::get('/dashboard/performance', [DashboardController::class, 'performance'])->name('dashboard.performance');
    Route::get('/dashboard/analytics', [DashboardController::class, 'analytics'])->name('dashboard.analytics');

    // Property Management (agents create/edit/delete their own listings)
    Route::get('/dashboard/properties', [PropertyController::class, 'myProperties'])->name('dashboard.properties');
    Route::get('/properties-create', [PropertyController::class, 'create'])->name('properties.create');
    Route::post('/properties', [PropertyController::class, 'store'])->name('properties.store');
    Route::get('/properties/{slug}/edit', [PropertyController::class, 'edit'])->name('properties.edit');
    Route::put('/properties/{slug}', [PropertyController::class, 'update'])->name('properties.update');
    Route::delete('/properties/{slug}', [PropertyController::class, 'destroy'])->name('properties.destroy');

    // Lead Management (agents manage their own leads)
    Route::get('/dashboard/leads', [LeadController::class, 'myLeads'])->name('dashboard.leads');
    Route::get('/leads', [LeadController::class, 'index'])->name('leads.index');
    Route::get('/leads/{id}', [LeadController::class, 'show'])->name('leads.show');
    Route::put('/leads/{id}/status', [LeadController::class, 'updateStatus'])->name('leads.update-status');
    Route::put('/leads/{id}/pipeline', [LeadController::class, 'updatePipeline'])->name('leads.update-pipeline');

    // Task Management (agents manage their own tasks)
    Route::get('/dashboard/tasks', [TaskController::class, 'index'])->name('dashboard.tasks');
    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
    Route::get('/tasks/{id}', [TaskController::class, 'show'])->name('tasks.show');
    Route::put('/tasks/{id}', [TaskController::class, 'update'])->name('tasks.update');
    Route::delete('/tasks/{id}', [TaskController::class, 'destroy'])->name('tasks.destroy');
    Route::patch('/tasks/{id}/complete', [TaskController::class, 'complete'])->name('tasks.complete');
    Route::get('/tasks-calendar', [TaskController::class, 'calendar'])->name('tasks.calendar');
    Route::get('/tasks-statistics', [TaskController::class, 'statistics'])->name('tasks.statistics');

    // Visit Management (agent side)
    Route::get('/dashboard/visits', [PropertyVisitController::class, 'agentVisits'])->name('dashboard.visits');
    Route::put('/visits/{id}/status', [PropertyVisitController::class, 'updateStatus'])->name('visits.update-status');
});

// ==================== ADMIN ROUTES ====================
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Property Approvals
    Route::get('/properties/pending', [PropertyApprovalController::class, 'index'])->name('properties.pending');
    Route::post('/properties/approve/{id}', [PropertyApprovalController::class, 'approve'])->name('properties.approve');
    Route::post('/properties/reject/{id}', [PropertyApprovalController::class, 'reject'])->name('properties.reject');
    Route::post('/properties/bulk-approve', [PropertyApprovalController::class, 'bulkApprove'])->name('properties.bulk-approve');

    // Property CRUD (admin full access)
    Route::get('/properties', [AdminDashboardController::class, 'properties'])->name('properties');
    Route::get('/properties/create', [AdminDashboardController::class, 'propertyCreate'])->name('property.create');
    Route::post('/properties', [AdminDashboardController::class, 'propertyStore'])->name('property.store');
    Route::get('/properties/{id}/edit', [AdminDashboardController::class, 'propertyEdit'])->name('property.edit');
    Route::put('/properties/{id}', [AdminDashboardController::class, 'propertyUpdate'])->name('property.update');
    Route::delete('/properties/{id}', [AdminDashboardController::class, 'propertyDestroy'])->name('property.destroy');
    Route::delete('/properties/{propertyId}/images/{imageId}', [AdminDashboardController::class, 'propertyDeleteImage'])->name('property.delete-image');
    Route::get('/properties/{id}', [AdminDashboardController::class, 'propertyShow'])->name('property.show');

    // User Management
    Route::get('/users', [AdminDashboardController::class, 'users'])->name('users');
    Route::post('/users/{id}/make-admin', [AdminDashboardController::class, 'userMakeAdmin'])->name('users.make-admin');
    Route::post('/users/{id}/make-agent', [AdminDashboardController::class, 'userMakeAgent'])->name('users.make-agent');
    Route::post('/users/{id}/toggle-active', [AdminDashboardController::class, 'toggleUserActive'])->name('users.toggle-active');
    Route::post('/users/{id}/approve-agent', [AdminDashboardController::class, 'approveAgentApplication'])->name('users.approve-agent');
    Route::post('/users/{id}/reject-agent', [AdminDashboardController::class, 'rejectAgentApplication'])->name('users.reject-agent');

    // Lead Management (admin sees all)
    Route::get('/leads', [AdminDashboardController::class, 'leads'])->name('leads');
    Route::get('/leads/{id}', [AdminDashboardController::class, 'leadShow'])->name('lead.show');
    Route::post('/leads/{id}/assign', [AdminDashboardController::class, 'assignLead'])->name('lead.assign');

    // Review Moderation
    Route::get('/reviews', [AdminDashboardController::class, 'reviews'])->name('reviews');
    Route::post('/reviews/{id}/approve', [AdminDashboardController::class, 'approveReview'])->name('reviews.approve');
    Route::post('/reviews/{id}/reject', [AdminDashboardController::class, 'rejectReview'])->name('reviews.reject');

    // Property Reports
    Route::get('/reports', [AdminDashboardController::class, 'reports'])->name('reports');
    Route::put('/reports/{id}', [AdminDashboardController::class, 'updateReport'])->name('reports.update');
});

Route::fallback(function () {
    return view('errors.404');
});