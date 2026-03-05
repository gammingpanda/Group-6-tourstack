<?php
// ============================================
// TourStack — Booking Controller
// ============================================
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../models/BookingModel.php';
require_once __DIR__ . '/../models/StayModel.php';

class BookingController {

    private BookingModel $model;

    public function __construct() {
        $this->model = new BookingModel();
    }

    public function index(): void {
        requireAuth();
        $user     = currentUser();
        $bookings = $this->model->getByGuest($user['id']);
        require __DIR__ . '/../views/guest/bookings.php';
    }

    // Guest booking history
    public function history(): void {
        requireRole('guest');
        $user     = currentUser();
        $bookings = $this->model->getByGuest($user['id']);
        require __DIR__ . '/../views/guest/bookings.php';
    }

    // Store new booking
    public function store(): void {
        requireRole('guest');
        $user     = currentUser();
        $stay_id  = (int)($_POST['stay_id']  ?? 0);
        $check_in = $_POST['check_in']  ?? '';
        $check_out= $_POST['check_out'] ?? '';
        $message  = htmlspecialchars(trim($_POST['message'] ?? ''));

        // Basic validation
        if (!$stay_id || !$check_in || !$check_out) {
            $_SESSION['error'] = "Please fill all booking fields.";
            header('Location: ' . BASE_URL . '/index.php?page=stays&action=show&id=' . $stay_id);
            exit;
        }

        $cin  = new DateTime($check_in);
        $cout = new DateTime($check_out);
        $nights = (int)$cin->diff($cout)->days;

        if ($nights <= 0) {
            $_SESSION['error'] = "Check-out must be after check-in.";
            header('Location: ' . BASE_URL . '/index.php?page=stays&action=show&id=' . $stay_id);
            exit;
        }

        $stay        = (new StayModel())->getById($stay_id);
        $total_price = $nights * $stay['price_per_night'];

        $data = [
            'stay_id'     => $stay_id,
            'guest_id'    => $user['id'],
            'check_in'    => $check_in,
            'check_out'   => $check_out,
            'nights'      => $nights,
            'total_price' => $total_price,
            'message'     => $message,
        ];

        if ($this->model->create($data)) {
            logAudit("Booked stay #$stay_id for $nights night(s)", 'bookings');
            $_SESSION['success'] = "Booking request submitted! Total: $" . number_format($total_price, 2);
        } else {
            $_SESSION['error'] = "Booking failed. Please try again.";
        }
        header('Location: ' . BASE_URL . '/index.php?page=bookings&action=history');
        exit;
    }

    // Guest cancel
    public function cancel(): void {
        requireRole('guest');
        $user = currentUser();
        $id   = (int)($_GET['id'] ?? 0);
        if ($this->model->cancelByGuest($id, $user['id'])) {
            logAudit("Cancelled booking #$id", 'bookings');
            $_SESSION['success'] = "Booking cancelled.";
        } else {
            $_SESSION['error'] = "Could not cancel booking.";
        }
        header('Location: ' . BASE_URL . '/index.php?page=bookings&action=history');
        exit;
    }
}
