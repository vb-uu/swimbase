<?php

use Illuminate\Support\Facades\Route;

// Controllers
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ClubController;
use App\Http\Controllers\ClubProfileController;
use App\Http\Controllers\InstitutionController;
use App\Http\Controllers\InstitutionProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminProfileController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\AthleteController;
use App\Http\Controllers\SubmissionController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AchievementController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\InstitutionAthleteController;
use App\Http\Controllers\PasswordResetController;


/*
|--------------------------------------------------------------------------
| 1. PUBLIC ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/', fn () => view('home'))->name('home');


// Verifikasi
Route::get('/verifikasi', [SubmissionController::class, 'index'])->name('verifikasi');
Route::post('/verifikasi/{id}/setujui', [SubmissionController::class, 'approve'])->name('verifikasi.setujui');
Route::post('/verifikasi/{id}/tolak', [SubmissionController::class, 'reject'])->name('verifikasi.tolak');

// Public data
Route::get('/athletes', [AthleteController::class, 'index'])->name('athlete.index');
Route::get('/showatheles/{id}', [AthleteController::class, 'show_athelete_event'])->name('athlete.event.show');
Route::get('/atlet', [AthleteController::class, 'publicList'])->name('atlet');
Route::get('/achievements', [AchievementController::class, 'index'])->name('achievements.index');
Route::get('/events-list', [EventController::class, 'index'])->name('events.list');

// Login selection
Route::get('/welcome', [LoginController::class, 'welcome_selection'])->name('login.selection');
Route::get('/login', [LoginController::class, 'welcome_selection'])->name('login');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Forgot Password Routes
Route::get('/password/forgot', [PasswordResetController::class, 'showForgotForm'])->name('password.forgot');
Route::post('/password/email', [PasswordResetController::class, 'sendResetLink'])->name('password.email');
Route::get('/password/reset/{token}', [PasswordResetController::class, 'showResetForm'])->name('password.reset');
Route::post('/password/reset', [PasswordResetController::class, 'resetPassword'])->name('password.update');

// Simple Reset Password Routes (tanpa email)
Route::get('/password/reset-simple', [PasswordResetController::class, 'showSimpleResetForm'])->name('password.simple');
Route::post('/password/reset-simple', [PasswordResetController::class, 'simpleResetPassword'])->name('password.simple.update');

/*
|--------------------------------------------------------------------------
| 2. AUTH (GUEST)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {

    Route::prefix('club')->name('club.')->group(function () {
        Route::get('login', [ClubController::class, 'showLoginForm'])->name('login');
        Route::post('login', [ClubController::class, 'loginProcess'])->name('login.process');
        Route::get('register', [ClubController::class, 'showRegisterForm'])->name('register');
        Route::post('register', [ClubController::class, 'registerProcess'])->name('register.process');
    });

    Route::prefix('institution')->name('institution.')->group(function () {
        Route::get('login', [InstitutionController::class, 'showLoginForm'])->name('login');
        Route::post('login', [InstitutionController::class, 'loginProcess'])->name('login.process');
        Route::get('register', [InstitutionController::class, 'showRegisterForm'])->name('register');
        Route::post('register', [InstitutionController::class, 'registerProcess'])->name('register.process');
    });

    Route::get('/admin/login', [AdminController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/admin/login', [AdminController::class, 'loginProcess'])->name('admin.login.process');

    Route::get('/superadmin/login', [SuperAdminController::class, 'showLoginForm'])->name('superadmin.login');
    Route::post('/superadmin/login', [SuperAdminController::class, 'loginProcess'])->name('superadmin.login.process');
});

/*
|--------------------------------------------------------------------------
| 3. SUPER ADMIN 
|--------------------------------------------------------------------------
*/
Route::middleware('auth:super_admin')->prefix('super-admin')->name('super.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'superAdmin'])->name('dashboard');
    Route::get('/audit-log', [SuperAdminController::class, 'viewAuditLog'])->name('audit.log');
    Route::get('/export-audit', [SuperAdminController::class, 'exportAudit'])->name('export.audit');
    Route::get('/users', [SuperAdminController::class, 'manageUsers'])->name('users.index');
    Route::get('/athletes', [SuperAdminController::class, 'superAdminIndex'])->name('athletes.index');
    Route::get('/athletes/{id}/edit', [SuperAdminController::class, 'edit'])->name('athletes.edit');
    Route::delete('/athletes/{id}', [SuperAdminController::class, 'destroy'])->name('athletes.destroy');
    
    Route::prefix('gallery')->name('gallery.')->group(function () {
        Route::get('/', [GaleriController::class, 'index'])->name('index');
        Route::get('/create', [GaleriController::class, 'create'])->name('create');
        Route::post('/', [GaleriController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [GaleriController::class, 'edit'])->name('edit');
        Route::put('/{id}', [GaleriController::class, 'update'])->name('update');
        Route::delete('/{id}', [GaleriController::class, 'destroy'])->name('destroy');

    });

    Route::prefix('institutions/management')->name('institutions.management.')->group(function() {
        Route::get('/', [SuperAdminController::class, 'index_institusion'])->name('index');
        Route::get('/create', [SuperAdminController::class, 'create_institusion'])->name('create');
        Route::post('/', [SuperAdminController::class, 'store_institusion'])->name('store_institusion');
        Route::get('/{institution}', [SuperAdminController::class, 'show_institusions'])->name('show');
        Route::get('/{institution}/edit', [SuperAdminController::class, 'edit_institusion'])->name('edit');
        Route::put('/{institution}', [SuperAdminController::class, 'update_institusion'])->name('update');
        Route::delete('/{institution}', [SuperAdminController::class, 'destroy_institusion'])->name('destroy');
    });

    Route::prefix('clubs/management')->name('clubs.management.')->group(function() {
        Route::get('/', [SuperAdminController::class, 'index_clubs'])->name('index');
        Route::get('/create', [SuperAdminController::class, 'create_clubs'])->name('create');
        Route::post('/', [SuperAdminController::class, 'store_clubs'])->name('store');
        Route::get('/{club}', [SuperAdminController::class, 'show_clubs'])->name('show');
        Route::get('/{club}/edit', [SuperAdminController::class, 'edit_clubs'])->name('edit');
        Route::put('/{club}', [SuperAdminController::class, 'update_clubs'])->name('update');
        Route::delete('/{club}', [SuperAdminController::class, 'destroy_clubs'])->name('destroy');
    });

    Route::prefix('admins/management')->name('admins.management.')->group(function() {
        Route::get('/', [SuperAdminController::class, 'index_admin'])->name('index');
        Route::get('/create', [SuperAdminController::class, 'create_admin'])->name('create');
        Route::post('/', [SuperAdminController::class, 'store_admin'])->name('store');
        Route::get('/{admin}', [SuperAdminController::class, 'show_admin'])->name('show');
        Route::get('/{admin}/edit', [SuperAdminController::class, 'edit_admin'])->name('edit');
        Route::put('/{admin}', [SuperAdminController::class, 'update_admin'])->name('update');
        Route::delete('/{admin}', [SuperAdminController::class, 'destroy_admin'])->name('destroy');
    
    });

    Route::prefix('event')->name('event.')->group(function () {
        Route::get('/', [EventController::class, 'index'])->name('index');
        Route::get('/create', [EventController::class, 'create'])->name('create');
        Route::post('/', [EventController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [EventController::class, 'edit'])->name('edit');
        Route::put('/{id}', [EventController::class, 'update'])->name('update');
        Route::delete('/{id}', [EventController::class, 'destroy'])->name('destroy');
    });
});

/*
|--------------------------------------------------------------------------
| 4. ADMIN 🤩
|--------------------------------------------------------------------------
*/
Route::middleware('auth:admin')->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');

    // Admin Profile Routes
    Route::get('/profile', [AdminProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [AdminProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [AdminProfileController::class, 'update'])->name('profile.update');

    Route::prefix('event')->name('event.')->group(function () {
        Route::get('/', [EventController::class, 'index'])->name('index');
        Route::get('/create', [EventController::class, 'create'])->name('create');
        Route::post('/', [EventController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [EventController::class, 'edit'])->name('edit');
        Route::put('/{id}', [EventController::class, 'update'])->name('update');
        Route::delete('/{id}', [EventController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('kategori')->name('kategori.')->group(function () {
        Route::get('/', [CategoryController::class, 'index'])->name('index');
        Route::get('/create', [CategoryController::class, 'create'])->name('create');
        Route::post('/', [CategoryController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [CategoryController::class, 'edit'])->name('edit');
        Route::put('/{id}', [CategoryController::class, 'update'])->name('update');
        Route::delete('/{id}', [CategoryController::class, 'destroy'])->name('destroy');
    });
});

/*
|--------------------------------------------------------------------------
| 5. CLUB
|--------------------------------------------------------------------------
*/
Route::middleware('auth:club')->prefix('club')->name('club.')->group(function () {
    Route::get('/', [DashboardController::class, 'club'])->name('index');
    
    // Club Profile Routes
    Route::get('/profile/edit', [ClubProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ClubProfileController::class, 'update'])->name('profile.update');
    
    Route::prefix('athlete')->name('athlete.')->group(function () {
        Route::get('/', [AthleteController::class, 'index'])->name('index');
        Route::get('/create', [AthleteController::class, 'create'])->name('create');
        Route::post('/', [AthleteController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [AthleteController::class, 'edit'])->name('edit');
        Route::put('/{id}', [AthleteController::class, 'update'])->name('update');
        Route::post('/{id}/submit_update', [AthleteController::class, 'submitUpdate'])->name('submit_update');
        Route::post('/{id}/submit_delete', [AthleteController::class, 'submitDelete'])->name('submit_delete');
        Route::delete('/{id}', [AthleteController::class, 'destroy'])->name('destroy');
    });
});

/*
|--------------------------------------------------------------------------
| 6. INSTITUTION
|--------------------------------------------------------------------------
*/
Route::middleware('auth:institution')->prefix('institution')->name('institution.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'institution'])->name('dashboard');
    
    // Institution Profile Routes
    Route::get('/profile', [InstitutionProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [InstitutionProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [InstitutionProfileController::class, 'update'])->name('profile.update');
    
    Route::prefix('athlete')->name('athlete.')->group(function () {
        Route::get('/', [InstitutionAthleteController::class, 'index'])->name('index');
        Route::get('/create', [InstitutionAthleteController::class, 'create'])->name('create');
        Route::post('/', [InstitutionAthleteController::class, 'store'])->name('store');
        Route::post('/add-existing', [InstitutionAthleteController::class, 'addExisting'])->name('add-existing');
        Route::get('/{id}/edit', [InstitutionAthleteController::class, 'edit'])->name('edit');
        Route::put('/{id}', [InstitutionAthleteController::class, 'update'])->name('update');
        Route::delete('/{id}', [InstitutionAthleteController::class, 'destroy'])->name('destroy');
    });
});

/*
|--------------------------------------------------------------------------
| 7. GALERI
|--------------------------------------------------------------------------
*/
Route::get('/gallery/index', [GaleriController::class, 'galeriindex'])->name('galleryindex');


Route::prefix('gallery')->name('gallery.')->group(function () {
        Route::get('/', [GaleriController::class, 'index'])->name('index');
        Route::get('/create', [GaleriController::class, 'create'])->name('create');
        Route::post('/', [GaleriController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [GaleriController::class, 'edit'])->name('edit');
        Route::put('/{id}', [GaleriController::class, 'update'])->name('update');
        Route::delete('/{id}', [GaleriController::class, 'destroy'])->name('destroy');
    });
