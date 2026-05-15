<?php
/**
 * Exim Integrated Club Refined — front controller
 */

declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));

// PSR-4 style autoloader
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $relative = substr($class, strlen($prefix));
    $path = BASE_PATH . '/app/' . str_replace('\\', '/', $relative) . '.php';
    if (is_file($path)) {
        require $path;
    }
});

// Helpers (defines env(), config(), e(), url(), asset(), csrf_field(), old(), etc.)
require BASE_PATH . '/app/Helpers/functions.php';

// Load environment
\App\Core\Env::load(BASE_PATH . '/.env');

// Timezone & error reporting based on environment
date_default_timezone_set((string) (config('app.timezone') ?: 'UTC'));

if (config('app.debug')) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
    ini_set('error_log', BASE_PATH . '/storage/logs/php-error.log');
}

// Initialize core services
\App\Core\Database::init(require BASE_PATH . '/config/database.php');
\App\Core\Session::start();

// Build router
$router = new \App\Core\Router();

/* ------------------------------------------------------------------
 |  Public routes
 * -----------------------------------------------------------------*/
$router->get('/', [\App\Controllers\HomeController::class, 'index']);
$router->get('/about', [\App\Controllers\AboutController::class, 'index']);
$router->get('/contact', [\App\Controllers\ContactController::class, 'index']);
$router->post('/contact', [\App\Controllers\ContactController::class, 'submit'], ['CsrfMiddleware']);

$router->get('/privacy', [\App\Controllers\PolicyController::class, 'privacy']);
$router->get('/terms', [\App\Controllers\PolicyController::class, 'terms']);
$router->get('/refunds', [\App\Controllers\PolicyController::class, 'refunds']);

$router->get('/events', [\App\Controllers\EventsController::class, 'index']);

/* --- Pune June 2026 event (must be declared BEFORE the generic /events/{id} route) --- */
$router->get('/events/pune-june-2026',                            [\App\Controllers\JuneEventController::class, 'index']);
$router->get('/events/pune-june-2026/exhibition-registration',    [\App\Controllers\JuneEventController::class, 'showExhibition']);
$router->post('/events/pune-june-2026/exhibition-registration',   [\App\Controllers\JuneEventController::class, 'submitExhibition'], ['CsrfMiddleware']);
$router->get('/events/pune-june-2026/dinner-registration',        [\App\Controllers\JuneEventController::class, 'showDinner']);
$router->post('/events/pune-june-2026/dinner-registration',       [\App\Controllers\JuneEventController::class, 'submitDinner'], ['CsrfMiddleware']);
$router->post('/events/pune-june-2026/dinner-registration/create-order', [\App\Controllers\JuneEventController::class, 'createDinnerOrder'], ['CsrfMiddleware']);
$router->post('/events/pune-june-2026/check-eic-email',           [\App\Controllers\JuneEventController::class, 'checkEicEmail'], ['CsrfMiddleware']);
$router->get('/events/pune-june-2026/stall-booking',              [\App\Controllers\JuneEventController::class, 'showStall']);
$router->post('/events/pune-june-2026/stall-booking',             [\App\Controllers\JuneEventController::class, 'submitStall'], ['CsrfMiddleware']);
$router->get('/events/pune-june-2026/stall-booking/success',      [\App\Controllers\JuneEventController::class, 'stallSuccess']);
$router->get('/events/pune-june-2026/success',                    [\App\Controllers\JuneEventController::class, 'success']);

$router->get('/qr/{regNo}',          [\App\Controllers\JuneEventController::class, 'qrServe']);
$router->get('/qr/{regNo}/download', [\App\Controllers\JuneEventController::class, 'qrDownload']);
$router->get('/mark-attendance/{regNo}', [\App\Controllers\JuneEventController::class, 'markAttendance']);
$router->any('/cron/send-event-reminders', [\App\Controllers\JuneEventController::class, 'sendReminders']);

$router->get('/events/{id}', [\App\Controllers\EventsController::class, 'show']);

$router->get('/gallery', [\App\Controllers\GalleryController::class, 'index']);
$router->get('/gallery/{id}', [\App\Controllers\GalleryController::class, 'show']);

$router->get('/news', [\App\Controllers\NewsController::class, 'index']);
$router->get('/news/{id}', [\App\Controllers\NewsController::class, 'show']);

$router->get('/press', [\App\Controllers\PressController::class, 'index']);
$router->get('/press/{id}', [\App\Controllers\PressController::class, 'show']);

$router->get('/stall-booking', [\App\Controllers\StallBookingController::class, 'index']);
$router->post('/stall-booking', [\App\Controllers\StallBookingController::class, 'submit'], ['CsrfMiddleware']);

$router->get('/hazmat', [\App\Controllers\HazmatController::class, 'index']);
$router->post('/hazmat', [\App\Controllers\HazmatController::class, 'submit'], ['CsrfMiddleware']);

$router->get('/candidate-registration', [\App\Controllers\CandidateController::class, 'index']);
$router->post('/candidate-registration', [\App\Controllers\CandidateController::class, 'submit'], ['CsrfMiddleware']);

$router->get('/donor-registration', [\App\Controllers\DonorController::class, 'index']);
$router->post('/donor-registration', [\App\Controllers\DonorController::class, 'submit'], ['CsrfMiddleware']);

$router->get('/newsletter/subscribe', [\App\Controllers\NewsletterController::class, 'index']);
$router->post('/newsletter/subscribe', [\App\Controllers\NewsletterController::class, 'subscribe'], ['CsrfMiddleware']);

/* ------------------------------------------------------------------
 |  Member auth
 * -----------------------------------------------------------------*/
$router->get('/login', [\App\Controllers\AuthController::class, 'showLogin'], ['GuestMiddleware']);
$router->post('/login', [\App\Controllers\AuthController::class, 'login'], ['CsrfMiddleware', 'GuestMiddleware']);
$router->get('/register', [\App\Controllers\AuthController::class, 'showRegister'], ['GuestMiddleware']);
$router->post('/register', [\App\Controllers\AuthController::class, 'register'], ['CsrfMiddleware', 'GuestMiddleware']);
$router->post('/logout', [\App\Controllers\AuthController::class, 'logout'], ['CsrfMiddleware']);

$router->get('/forgot-password', [\App\Controllers\AuthController::class, 'showForgot']);
$router->post('/forgot-password', [\App\Controllers\AuthController::class, 'sendReset'], ['CsrfMiddleware']);
$router->get('/reset-password/{token}', [\App\Controllers\AuthController::class, 'showReset']);
$router->post('/reset-password', [\App\Controllers\AuthController::class, 'resetPassword'], ['CsrfMiddleware']);

/* ------------------------------------------------------------------
 |  Member dashboard
 * -----------------------------------------------------------------*/
$router->group('/member', function ($r) {
    $r->get('/dashboard', [\App\Controllers\Member\DashboardController::class, 'index']);
    $r->get('/profile', [\App\Controllers\Member\ProfileController::class, 'edit']);
    $r->post('/profile', [\App\Controllers\Member\ProfileController::class, 'update'], ['CsrfMiddleware']);
    $r->get('/registrations', [\App\Controllers\Member\RegistrationsController::class, 'index']);
    $r->get('/certificates', [\App\Controllers\Member\CertificatesController::class, 'index']);
}, ['AuthMiddleware']);

/* ------------------------------------------------------------------
 |  Admin
 * -----------------------------------------------------------------*/
$router->get('/admin/login', [\App\Controllers\Admin\AuthController::class, 'showLogin']);
$router->post('/admin/login', [\App\Controllers\Admin\AuthController::class, 'login'], ['CsrfMiddleware']);
$router->post('/admin/logout', [\App\Controllers\Admin\AuthController::class, 'logout'], ['CsrfMiddleware']);

$router->group('/admin', function ($r) {
    $r->get('/dashboard', [\App\Controllers\Admin\DashboardController::class, 'index']);
    $r->get('/members', [\App\Controllers\Admin\MembersController::class, 'index']);
    $r->get('/members/{id}', [\App\Controllers\Admin\MembersController::class, 'show']);
    $r->get('/contact-enquiries', [\App\Controllers\Admin\ContactsController::class, 'index']);
    $r->get('/settings', [\App\Controllers\Admin\SettingsController::class, 'index']);

    /* --- Past events CRUD --- */
    $r->get('/events',                [\App\Controllers\Admin\EventsController::class, 'index']);
    $r->get('/events/create',         [\App\Controllers\Admin\EventsController::class, 'create']);
    $r->post('/events/store',         [\App\Controllers\Admin\EventsController::class, 'store'], ['CsrfMiddleware']);
    $r->get('/events/{id}/edit',      [\App\Controllers\Admin\EventsController::class, 'edit']);
    $r->post('/events/{id}/update',   [\App\Controllers\Admin\EventsController::class, 'update'], ['CsrfMiddleware']);
    $r->post('/events/{id}/delete',   [\App\Controllers\Admin\EventsController::class, 'destroy'], ['CsrfMiddleware']);

    /* --- Gallery CRUD --- */
    $r->get('/gallery',                [\App\Controllers\Admin\GalleryController::class, 'index']);
    $r->get('/gallery/create',         [\App\Controllers\Admin\GalleryController::class, 'create']);
    $r->post('/gallery/store',         [\App\Controllers\Admin\GalleryController::class, 'store'], ['CsrfMiddleware']);
    $r->get('/gallery/{id}/edit',      [\App\Controllers\Admin\GalleryController::class, 'edit']);
    $r->post('/gallery/{id}/update',   [\App\Controllers\Admin\GalleryController::class, 'update'], ['CsrfMiddleware']);
    $r->post('/gallery/{id}/delete',   [\App\Controllers\Admin\GalleryController::class, 'destroy'], ['CsrfMiddleware']);
    $r->post('/gallery/image/{imageId}/delete', [\App\Controllers\Admin\GalleryController::class, 'deleteImage'], ['CsrfMiddleware']);

    /* --- News CRUD --- */
    $r->get('/news',                [\App\Controllers\Admin\NewsController::class, 'index']);
    $r->get('/news/create',         [\App\Controllers\Admin\NewsController::class, 'create']);
    $r->post('/news/store',         [\App\Controllers\Admin\NewsController::class, 'store'], ['CsrfMiddleware']);
    $r->get('/news/{id}/edit',      [\App\Controllers\Admin\NewsController::class, 'edit']);
    $r->post('/news/{id}/update',   [\App\Controllers\Admin\NewsController::class, 'update'], ['CsrfMiddleware']);
    $r->post('/news/{id}/delete',   [\App\Controllers\Admin\NewsController::class, 'destroy'], ['CsrfMiddleware']);
    $r->post('/news/image/{imageId}/delete', [\App\Controllers\Admin\NewsController::class, 'deleteImage'], ['CsrfMiddleware']);

    /* --- Press CRUD --- */
    $r->get('/press',                [\App\Controllers\Admin\PressController::class, 'index']);
    $r->get('/press/create',         [\App\Controllers\Admin\PressController::class, 'create']);
    $r->post('/press/store',         [\App\Controllers\Admin\PressController::class, 'store'], ['CsrfMiddleware']);
    $r->get('/press/{id}/edit',      [\App\Controllers\Admin\PressController::class, 'edit']);
    $r->post('/press/{id}/update',   [\App\Controllers\Admin\PressController::class, 'update'], ['CsrfMiddleware']);
    $r->post('/press/{id}/delete',   [\App\Controllers\Admin\PressController::class, 'destroy'], ['CsrfMiddleware']);
    $r->post('/press/image/{imageId}/delete', [\App\Controllers\Admin\PressController::class, 'deleteImage'], ['CsrfMiddleware']);

    /* --- Home page sliders (Promotions + Moments) --- */
    $r->get('/sliders',                              [\App\Controllers\Admin\SliderController::class, 'index']);
    $r->get('/sliders/{type}',                       [\App\Controllers\Admin\SliderController::class, 'manage']);
    $r->post('/sliders/{type}/upload',               [\App\Controllers\Admin\SliderController::class, 'upload'], ['CsrfMiddleware']);
    $r->post('/sliders/{type}/{id}/update',          [\App\Controllers\Admin\SliderController::class, 'update'], ['CsrfMiddleware']);
    $r->post('/sliders/{type}/{id}/toggle',          [\App\Controllers\Admin\SliderController::class, 'toggle'], ['CsrfMiddleware']);
    $r->post('/sliders/{type}/{id}/delete',          [\App\Controllers\Admin\SliderController::class, 'destroy'], ['CsrfMiddleware']);

    /* --- Pune Event hub (replaces /admin/stall-bookings) --- */
    $r->get('/pune-event',                              [\App\Controllers\Admin\PuneEventController::class, 'index']);
    $r->get('/pune-event/exhibition-registrations',     [\App\Controllers\Admin\PuneEventController::class, 'exhibitionRegs']);
    $r->get('/pune-event/dinner-registrations',         [\App\Controllers\Admin\PuneEventController::class, 'dinnerRegs']);
    $r->get('/pune-event/stall-bookings',               [\App\Controllers\Admin\PuneEventController::class, 'stallBookings']);
    $r->get('/pune-event/exhibition-attendance',        [\App\Controllers\Admin\PuneEventController::class, 'exhibitionAttendance']);
    $r->get('/pune-event/dinner-attendance',            [\App\Controllers\Admin\PuneEventController::class, 'dinnerAttendance']);
}, ['AdminMiddleware']);

/* ------------------------------------------------------------------
 |  Dispatch
 * -----------------------------------------------------------------*/
try {
    echo $router->dispatch(\App\Core\Request::method(), \App\Core\Request::uri());
} catch (\Throwable $e) {
    if (config('app.debug')) {
        echo '<pre style="padding:24px;font:14px/1.6 monospace;background:#0a0e1a;color:#fff">';
        echo "<strong>Error:</strong> " . e($e->getMessage()) . "\n\n";
        echo "<strong>File:</strong> " . e($e->getFile()) . ':' . $e->getLine() . "\n\n";
        echo "<strong>Stack:</strong>\n" . e($e->getTraceAsString());
        echo '</pre>';
    } else {
        http_response_code(500);
        echo \App\Core\View::render('errors/500');
        error_log($e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
    }
}
