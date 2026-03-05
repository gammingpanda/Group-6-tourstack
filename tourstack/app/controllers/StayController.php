<?php
// ============================================
// TourStack — Stay Controller
// ============================================
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../models/StayModel.php';
require_once __DIR__ . '/../models/BookingModel.php';

class StayController {

    private StayModel $model;

    public function __construct() {
        $this->model = new StayModel();
    }

    // Public listing with filters
    public function index(): void {
        $filters = [
            'min_price'    => $_GET['min_price']    ?? '',
            'max_price'    => $_GET['max_price']    ?? '',
            'cultural_tag' => $_GET['cultural_tag'] ?? 'all',
        ];
        $stays = $this->model->getVerifiedStays($filters);
        require __DIR__ . '/../views/guest/stays_list.php';
    }

    // Single stay detail
    public function show(): void {
        $id   = (int)($_GET['id'] ?? 0);
        $stay = $this->model->getById($id);
        if (!$stay || $stay['status'] !== 'verified') {
            require __DIR__ . '/../views/shared/404.php';
            return;
        }
        require __DIR__ . '/../views/guest/stay_detail.php';
    }

    // Host: show create form
    public function create(): void {
        requireRole('host');
        require __DIR__ . '/../views/host/stay_form.php';
    }

    // Host: store new stay
    public function store(): void {
        requireRole('host');
        $user    = currentUser();
        $data    = $this->sanitizeStayInput();
        $data['host_id'] = $user['id'];

        if ($this->model->create($data)) {
            logAudit("Created stay: " . $data['title'], 'stays');
            $_SESSION['success'] = "Stay listing submitted for review!";
        } else {
            $_SESSION['error'] = "Failed to create listing.";
        }
        header('Location: ' . BASE_URL . '/index.php?page=host&action=dashboard');
        exit;
    }

    // Host: show edit form
    public function edit(): void {
        requireRole('host');
        $id   = (int)($_GET['id'] ?? 0);
        $stay = $this->model->getById($id);
        $user = currentUser();
        if (!$stay || $stay['host_id'] !== $user['id']) {
            $_SESSION['error'] = "Stay not found or access denied.";
            header('Location: ' . BASE_URL . '/index.php?page=host&action=dashboard');
            exit;
        }
        require __DIR__ . '/../views/host/stay_form.php';
    }

    // Host: update stay
    public function update(): void {
        requireRole('host');
        $user    = currentUser();
        $id      = (int)($_POST['id'] ?? 0);
        $data    = $this->sanitizeStayInput();
        $data['host_id'] = $user['id'];

        if ($this->model->update($id, $data)) {
            logAudit("Updated stay #$id", 'stays');
            $_SESSION['success'] = "Stay updated successfully!";
        } else {
            $_SESSION['error'] = "Failed to update stay.";
        }
        header('Location: ' . BASE_URL . '/index.php?page=host&action=dashboard');
        exit;
    }

    // Host: delete stay
    public function delete(): void {
        requireRole('host');
        $user = currentUser();
        $id   = (int)($_GET['id'] ?? 0);
        if ($this->model->delete($id, $user['id'])) {
            logAudit("Deleted stay #$id", 'stays');
            $_SESSION['success'] = "Stay deleted.";
        } else {
            $_SESSION['error'] = "Delete failed.";
        }
        header('Location: ' . BASE_URL . '/index.php?page=host&action=dashboard');
        exit;
    }

    // Host dashboard
    public function hostDashboard(): void {
        requireRole('host');
        $user     = currentUser();
        $stays    = $this->model->getByHost($user['id']);
        $stats    = $this->model->getHostStats($user['id']);
        $bookings = (new BookingModel())->getByHost($user['id']);
        require __DIR__ . '/../views/host/dashboard.php';
    }

    // Sanitize & extract stay form input
    private function sanitizeStayInput(): array {
        return [
            'title'           => htmlspecialchars(trim($_POST['title']           ?? '')),
            'description'     => htmlspecialchars(trim($_POST['description']     ?? '')),
            'location'        => htmlspecialchars(trim($_POST['location']        ?? '')),
            'price_per_night' => (float)($_POST['price_per_night'] ?? 0),
            'max_guests'      => (int)($_POST['max_guests']        ?? 1),
            'cultural_tag'    => in_array($_POST['cultural_tag'] ?? '', ['Imigongo','volcanic_stone','traditional','none'])
                                    ? $_POST['cultural_tag'] : 'none',
            'photo_url'       => htmlspecialchars(trim($_POST['photo_url'] ?? '')),
        ];
    }
}
