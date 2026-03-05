<?php
// ============================================
// TourStack — Booking Model
// ============================================
require_once __DIR__ . '/../../config/database.php';

class BookingModel {

    private mysqli $db;

    public function __construct() {
        $this->db = getDB();
    }

    // Create booking
    public function create(array $data): bool {
        $stmt = $this->db->prepare(
            "INSERT INTO bookings (stay_id, guest_id, check_in, check_out, nights, total_price, message)
             VALUES (?,?,?,?,?,?,?)"
        );
        $stmt->bind_param(
            "iissids",
            $data['stay_id'],
            $data['guest_id'],
            $data['check_in'],
            $data['check_out'],
            $data['nights'],
            $data['total_price'],
            $data['message']
        );
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    // Get bookings by guest
    public function getByGuest(int $guestId): array {
        $stmt = $this->db->prepare(
            "SELECT b.*, s.title AS stay_title, s.location, s.price_per_night, u.name AS host_name
             FROM bookings b
             JOIN stays s ON b.stay_id = s.id
             JOIN users u ON s.host_id = u.id
             WHERE b.guest_id = ?
             ORDER BY b.created_at DESC"
        );
        $stmt->bind_param("i", $guestId);
        $stmt->execute();
        $result = $stmt->get_result();
        $rows   = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    // Get bookings by stay (for host)
    public function getByStay(int $stayId): array {
        $stmt = $this->db->prepare(
            "SELECT b.*, u.name AS guest_name, u.email AS guest_email
             FROM bookings b
             JOIN users u ON b.guest_id = u.id
             WHERE b.stay_id = ?
             ORDER BY b.created_at DESC"
        );
        $stmt->bind_param("i", $stayId);
        $stmt->execute();
        $result = $stmt->get_result();
        $rows   = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    // Get bookings for host's stays
    public function getByHost(int $hostId): array {
        $stmt = $this->db->prepare(
            "SELECT b.*, s.title AS stay_title, u.name AS guest_name, u.email AS guest_email
             FROM bookings b
             JOIN stays s ON b.stay_id = s.id
             JOIN users u ON b.guest_id = u.id
             WHERE s.host_id = ?
             ORDER BY b.created_at DESC"
        );
        $stmt->bind_param("i", $hostId);
        $stmt->execute();
        $result = $stmt->get_result();
        $rows   = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    // All bookings (admin)
    public function getAll(): array {
        $result = $this->db->query(
            "SELECT b.*, s.title AS stay_title, 
                    g.name AS guest_name, g.email AS guest_email,
                    h.name AS host_name
             FROM bookings b
             JOIN stays s  ON b.stay_id  = s.id
             JOIN users g  ON b.guest_id = g.id
             JOIN users h  ON s.host_id  = h.id
             ORDER BY b.created_at DESC"
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Update booking status
    public function updateStatus(int $id, string $status, int $actorId): bool {
        $stmt = $this->db->prepare("UPDATE bookings SET status=? WHERE id=?");
        $stmt->bind_param("si", $status, $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    // Cancel booking (guest can only cancel their own)
    public function cancelByGuest(int $id, int $guestId): bool {
        $status = 'Cancelled';
        $stmt   = $this->db->prepare(
            "UPDATE bookings SET status=? WHERE id=? AND guest_id=? AND status='Pending'"
        );
        $stmt->bind_param("sii", $status, $id, $guestId);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    // Host confirm/cancel
    public function updateStatusByHost(int $id, string $status, int $hostId): bool {
        $stmt = $this->db->prepare(
            "UPDATE bookings b
             JOIN stays s ON b.stay_id = s.id
             SET b.status = ?
             WHERE b.id = ? AND s.host_id = ?"
        );
        $stmt->bind_param("sii", $status, $id, $hostId);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    // Admin stats
    public function getAdminStats(): array {
        $result = $this->db->query(
            "SELECT 
                COUNT(*) AS total,
                SUM(status='Pending')   AS pending,
                SUM(status='Confirmed') AS confirmed,
                SUM(status='Cancelled') AS cancelled,
                SUM(CASE WHEN status='Confirmed' THEN total_price ELSE 0 END) AS revenue
             FROM bookings"
        );
        return $result->fetch_assoc();
    }
}
