<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BadgeController as AdminBadgeController;
use App\Http\Controllers\Admin\CertificatController as AdminCertificatController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\OrganizerRequestController as AdminOrganizerRequestController;
use App\Http\Controllers\Admin\RegistrationController as AdminRegistrationController;
use App\Http\Controllers\Admin\SalleController as AdminSalleController;
use App\Http\Controllers\Admin\TicketTypeController as AdminTicketTypeController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\PricingController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\SpeakerController;
use Illuminate\Support\Facades\Route;

// Routes publiques

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/evenements', [EventController::class, 'index'])->name('events.index');
Route::get('/evenements/{event}', [EventController::class, 'show'])->name('events.show');

// Pages éditoriales et publiques

Route::get('/a-propos', [HomeController::class, 'about'])->name('about');
Route::redirect('/about', '/a-propos');

Route::get('/intervenants', [SpeakerController::class, 'index'])->name('speakers.index');
Route::get('/intervenants/{speaker}', [SpeakerController::class, 'show'])->name('speakers.show');

Route::get('/programme', [ScheduleController::class, 'index'])->name('schedule');
Route::redirect('/schedule', '/programme');

Route::get('/tarifs', [PricingController::class, 'index'])->name('pricing');
Route::redirect('/pricing', '/tarifs');

Route::get('/actualites', [PostController::class, 'index'])->name('posts.index');
Route::get('/actualites/{post}', [PostController::class, 'show'])->name('posts.show');
Route::redirect('/blog', '/actualites');

Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('contact.store');

Route::post('/newsletter', [NewsletterController::class, 'subscribe'])
    ->middleware('throttle:10,1')
    ->name('newsletter.subscribe');

// Assistant IA

Route::post('/agent/chat', [AgentController::class, 'chat'])
    ->middleware('throttle:20,1')
    ->name('agent.chat');

// Compte participant

Route::get('/connexion', [AccountController::class, 'showLogin'])->name('login');
Route::post('/connexion', [AccountController::class, 'login'])
    ->middleware('throttle:10,1')
    ->name('login.attempt');
Route::get('/inscription', [AccountController::class, 'showRegister'])->name('register');
Route::post('/inscription', [AccountController::class, 'register'])
    ->middleware('throttle:10,1')
    ->name('register.store');
Route::post('/deconnexion', [AccountController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/mon-espace', [AccountController::class, 'dashboard'])->name('participant.dashboard');
    Route::get('/mon-profil', [AccountController::class, 'profile'])->name('participant.profile');
    Route::patch('/mon-profil', [AccountController::class, 'updateProfile'])->name('participant.profile.update');
});

// Inscriptions aux événements

// Avant /inscriptions/{registration} pour éviter le 404.
Route::redirect('/inscriptions/creer', '/inscriptions/create');

Route::get('/inscriptions/create', [RegistrationController::class, 'create'])->name('registrations.create');
Route::post('/inscriptions', [RegistrationController::class, 'store'])
    ->middleware('throttle:15,1')
    ->name('registrations.store');
Route::get('/inscriptions/{registration}', [RegistrationController::class, 'show'])->name('registrations.show');
Route::get('/inscriptions/{registration}/badge', [RegistrationController::class, 'badge'])->name('registrations.badge');
Route::get('/inscriptions/{registration}/badge/pdf', [RegistrationController::class, 'badgePdf'])->name('registrations.badge.pdf');
Route::get('/inscriptions/{registration}/certificat', [RegistrationController::class, 'certificat'])->name('registrations.certificat');
Route::get('/inscriptions/{registration}/certificat/pdf', [RegistrationController::class, 'certificatPdf'])->name('registrations.certificat.pdf');
Route::post('/inscriptions/{registration}/annuler', [RegistrationController::class, 'cancel'])
    ->name('registrations.cancel');

// Administration

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:6,1')
        ->name('login.attempt');
    Route::post('/logout', [AuthController::class, 'logout'])
        ->middleware('auth')
        ->name('logout');

    // Staff : ses événements et ses inscriptions.
    Route::middleware(['auth', 'staff'])->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::resource('events', AdminEventController::class);

        Route::post('registrations/{registration}/check-in', [AdminRegistrationController::class, 'checkIn'])
            ->name('registrations.check-in');
        Route::resource('registrations', AdminRegistrationController::class)
            ->only(['index', 'show', 'update', 'destroy']);

        Route::get('badges', [AdminBadgeController::class, 'index'])->name('badges.index');
        Route::get('badges/scan', [AdminBadgeController::class, 'scanForm'])->name('badges.scan');
        Route::post('badges/scan', [AdminBadgeController::class, 'scan'])->name('badges.scan.check');
        Route::post('badges/generer/{registration}', [AdminBadgeController::class, 'generer'])->name('badges.generer');
        Route::delete('badges/{badge}', [AdminBadgeController::class, 'destroy'])->name('badges.destroy');

        Route::get('certificats', [AdminCertificatController::class, 'index'])->name('certificats.index');
        Route::post('certificats/generer/{registration}', [AdminCertificatController::class, 'generer'])->name('certificats.generer');
        Route::delete('certificats/{certificat}', [AdminCertificatController::class, 'destroy'])->name('certificats.destroy');
    });

    // Réservé à l'administrateur.
    Route::middleware(['auth', 'admin'])->group(function () {
        Route::resource('tickets', AdminTicketTypeController::class)
            ->parameters(['tickets' => 'ticket'])
            ->except(['show']);

        Route::get('organizer-requests', [AdminOrganizerRequestController::class, 'index'])
            ->name('organizer-requests.index');
        Route::patch('organizer-requests/{organizerRequest}/approve', [AdminOrganizerRequestController::class, 'approve'])
            ->name('organizer-requests.approve');
        Route::patch('organizer-requests/{organizerRequest}/reject', [AdminOrganizerRequestController::class, 'reject'])
            ->name('organizer-requests.reject');

        Route::patch('users/{user}/toggle', [AdminUserController::class, 'toggle'])->name('users.toggle');
        Route::resource('users', AdminUserController::class)->except(['show']);

        Route::resource('salles', AdminSalleController::class)->except(['show']);
    });
});
