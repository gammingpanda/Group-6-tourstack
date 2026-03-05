<?php
// ============================================
// TourStack — Front Controller (Router)
// ============================================
session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/controllers/StayController.php';
require_once __DIR__ . '/../app/controllers/BookingController.php';
require_once __DIR__ . '/../app/controllers/AdminController.php';

$page       = $_GET['page']   ?? 'home';
$action     = $_GET['action'] ?? 'index';

// ============================================
// Route Map
// ============================================
$routes = [
    'home'    => function() { require __DIR__ . '/../app/views/shared/home.php'; },

    // Auth
    'login'   => function() use ($action) {
        $c = new AuthController();
        if ($action === 'post' && $_SERVER['REQUEST_METHOD'] === 'POST') $c->login();
        else require __DIR__ . '/../app/views/shared/login.php';
    },
    'register' => function() use ($action) {
        $c = new AuthController();
        if ($action === 'post' && $_SERVER['REQUEST_METHOD'] === 'POST') $c->register();
        else require __DIR__ . '/../app/views/shared/register.php';
    },
    'logout'  => function() { (new AuthController())->logout(); },

    // Stays (public + host)
    'stays'   => function() use ($action) {
        $c = new StayController();
        match($action) {
            'create' => $c->create(),
            'store'  => $c->store(),
            'edit'   => $c->edit(),
            'update' => $c->update(),
            'delete' => $c->delete(),
            'show'   => $c->show(),
            default  => $c->index(),
        };
    },

    // Bookings
    'bookings' => function() use ($action) {
        $c = new BookingController();
        match($action) {
            'store'  => $c->store(),
            'cancel' => $c->cancel(),
            'history'=> $c->history(),
            default  => $c->index(),
        };
    },

    // Host dashboard
    'host' => function() use ($action) {
        requireRole('host');
        $c = new StayController();
        match($action) {
            'dashboard' => $c->hostDashboard(),
            default     => $c->hostDashboard(),
        };
    },

    // Admin
    'admin' => function() use ($action) {
        requireRole('admin');
        $c = new AdminController();
        match($action) {
            'verify'   => $c->verifyStay(),
            'unverify' => $c->unverifyStay(),
            'users'    => $c->users(),
            'bookings' => $c->bookings(),
            default    => $c->dashboard(),
        };
    },
];

// ============================================
// Dispatch
// ============================================
if (isset($routes[$page])) {
    $routes[$page]();
} else {
    http_response_code(404);
    require __DIR__ . '/../app/views/shared/404.php';
}

// ============================================
// Helper: Role Guard
// ============================================
function requireRole(string $role): void {
    if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== $role) {
        header('Location: ' . BASE_URL . '/index.php?page=login');
        exit;
    }
}

function requireAuth(): void {
    if (!isset($_SESSION['user'])) {
        header('Location: ' . BASE_URL . '/index.php?page=login');
        exit;
    }
}

function isLoggedIn(): bool {
    return isset($_SESSION['user']);
}

function currentUser(): ?array {
    return $_SESSION['user'] ?? null;
}

function logAudit(string $action, string $target = ''): void {
    $user = currentUser();
    if (!$user) return;
    $db   = getDB();
    $stmt = $db->prepare("INSERT INTO audit_log (user_id, user_name, action, target) VALUES (?,?,?,?)");
    $stmt->bind_param("isss", $user['id'], $user['name'], $action, $target);
    $stmt->execute();
    $stmt->close();
}
