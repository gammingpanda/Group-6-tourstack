<?php
// ============================================
// TourStack — Admin Controller
// ============================================
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../models/StayModel.php';
require_once __DIR__ . '/../models/BookingModel.php';

class AdminController {

    private StayModel    $stayModel;
    private BookingModel $bookingModel;

    public function __construct() {
        $this->stayModel    = new StayModel();
        $this->bookingModel = new BookingModel();
    }

    public function dashboard(): void {
        requireRole('admin');
        $stays        = $this->stayModel->getAll();
        $bookingStats = $this->bookingModel->getAdminStats();
        $auditLogs    = $this->getAuditLogs(20);
        $userCount    = $this->getUserCount();
        require __DIR__ . '/../views/admin/dashboard.php';
    }

    public function verifyStay(): void {
        requireRole('admin');
        $id = (int)($_GET['id'] ?? 0);
        if ($this->stayModel->updateStatus($id, 'verified')) {
            logAudit("Verified stay #$id", 'stays');
            $_SESSION['success'] = "Stay verified.";
        }
        header('Location: ' . BASE_URL . '/index.php?page=admin');
        exit;
    }

    public function unverifyStay(): void {
        requireRole('admin');
        $id = (int)($_GET['id'] ?? 0);
        if ($this->stayModel->updateStatus($id, 'unverified')) {
            logAudit("Unverified stay #$id", 'stays');
            $_SESSION['success'] = "Stay unverified.";
        }
        header('Location: ' . BASE_URL . '/index.php?page=admin');
        exit;
    }

    public function bookings(): void {
        requireRole('admin');
        $bookings = $this->bookingModel->getAll();

        // Host can confirm/cancel from admin view
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['booking_id'])) {
            $bid    = (int)$_POST['booking_id'];
            $status = $_POST['status'] ?? '';
            if (in_array($status, ['Confirmed', 'Cancelled'])) {
                $this->bookingModel->updateStatus($bid, $status, 0);
                logAudit("Admin changed booking #$bid to $status", 'bookings');
                $_SESSION['success'] = "Booking updated.";
                header('Location: ' . BASE_URL . '/index.php?page=admin&action=bookings');
                exit;
            }
        }

        require __DIR__ . '/../views/admin/bookings.php';
    }

    public function users(): void {
        requireRole('admin');
        $db     = getDB();
        $result = $db->query("SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC");
        $users  = $result->fetch_all(MYSQLI_ASSOC);
        require __DIR__ . '/../views/admin/users.php';
    }

    private function getAuditLogs(int $limit = 20): array {
        $db     = getDB();
        $stmt   = $db->prepare("SELECT * FROM audit_log ORDER BY created_at DESC LIMIT ?");
        $stmt->bind_param("i", $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        $rows   = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    private function getUserCount(): array {
        $db     = getDB();
        $result = $db->query(
            "SELECT role, COUNT(*) AS cnt FROM users GROUP BY role"
        );
        $counts = [];
        while ($row = $result->fetch_assoc()) {
            $counts[$row['role']] = $row['cnt'];
        }
        return $counts;
    }
}
