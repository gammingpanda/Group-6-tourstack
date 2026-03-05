<?php
// ============================================
// TourStack — Stay Model
// ============================================
require_once __DIR__ . '/../../config/database.php';

class StayModel {

    private mysqli $db;

    public function __construct() {
        $this->db = getDB();
    }

    // Get all verified stays (with optional filters)
    public function getVerifiedStays(array $filters = []): array {
        $sql    = "SELECT s.*, u.name AS host_name FROM stays s 
                   JOIN users u ON s.host_id = u.id 
                   WHERE s.status = 'verified'";
        $params = [];
        $types  = "";

        if (!empty($filters['min_price'])) {
            $sql      .= " AND s.price_per_night >= ?";
            $params[]  = $filters['min_price'];
            $types    .= "d";
        }
        if (!empty($filters['max_price'])) {
            $sql      .= " AND s.price_per_night <= ?";
            $params[]  = $filters['max_price'];
            $types    .= "d";
        }
        if (!empty($filters['cultural_tag']) && $filters['cultural_tag'] !== 'all') {
            $sql      .= " AND s.cultural_tag = ?";
            $params[]  = $filters['cultural_tag'];
            $types    .= "s";
        }
        $sql .= " ORDER BY s.created_at DESC";

        $stmt = $this->db->prepare($sql);
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $rows   = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    // Get single stay by ID
    public function getById(int $id): ?array {
        $stmt = $this->db->prepare(
            "SELECT s.*, u.name AS host_name FROM stays s 
             JOIN users u ON s.host_id = u.id WHERE s.id = ?"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $row    = $result->fetch_assoc();
        $stmt->close();
        return $row ?: null;
    }

    // Get stays by host
    public function getByHost(int $hostId): array {
        $stmt = $this->db->prepare(
            "SELECT * FROM stays WHERE host_id = ? ORDER BY created_at DESC"
        );
        $stmt->bind_param("i", $hostId);
        $stmt->execute();
        $result = $stmt->get_result();
        $rows   = $result->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    // Get all stays (admin)
    public function getAll(): array {
        $result = $this->db->query(
            "SELECT s.*, u.name AS host_name FROM stays s 
             JOIN users u ON s.host_id = u.id ORDER BY s.created_at DESC"
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // Create stay
    public function create(array $data): bool {
        $stmt = $this->db->prepare(
            "INSERT INTO stays (host_id, title, description, location, price_per_night, max_guests, cultural_tag, photo_url)
             VALUES (?,?,?,?,?,?,?,?)"
        );
        $stmt->bind_param(
            "issssdss",
            $data['host_id'],
            $data['title'],
            $data['description'],
            $data['location'],
            $data['price_per_night'],
            $data['max_guests'],
            $data['cultural_tag'],
            $data['photo_url']
        );
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    // Update stay
    public function update(int $id, array $data): bool {
        $stmt = $this->db->prepare(
            "UPDATE stays SET title=?, description=?, location=?, price_per_night=?, 
             max_guests=?, cultural_tag=?, photo_url=? WHERE id=? AND host_id=?"
        );
        $stmt->bind_param(
            "ssssdssii",
            $data['title'],
            $data['description'],
            $data['location'],
            $data['price_per_night'],
            $data['max_guests'],
            $data['cultural_tag'],
            $data['photo_url'],
            $id,
            $data['host_id']
        );
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    // Delete stay
    public function delete(int $id, int $hostId): bool {
        $stmt = $this->db->prepare("DELETE FROM stays WHERE id=? AND host_id=?");
        $stmt->bind_param("ii", $id, $hostId);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    // Admin: update stay status
    public function updateStatus(int $id, string $status): bool {
        $stmt = $this->db->prepare("UPDATE stays SET status=? WHERE id=?");
        $stmt->bind_param("si", $status, $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    // Host dashboard stats
    public function getHostStats(int $hostId): array {
        $stays = $this->getByHost($hostId);
        $total = count($stays);
        $verified = count(array_filter($stays, fn($s) => $s['status'] === 'verified'));
        $pending  = count(array_filter($stays, fn($s) => $s['status'] === 'pending'));

        // Total bookings & revenue
        $stmt = $this->db->prepare(
            "SELECT COUNT(*) AS total_bookings, 
                    SUM(CASE WHEN status='Confirmed' THEN total_price ELSE 0 END) AS revenue,
                    SUM(CASE WHEN status='Pending' THEN 1 ELSE 0 END) AS pending_bookings
             FROM bookings b
             JOIN stays s ON b.stay_id = s.id
             WHERE s.host_id = ?"
        );
        $stmt->bind_param("i", $hostId);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return [
            'total_stays'      => $total,
            'verified_stays'   => $verified,
            'pending_stays'    => $pending,
            'total_bookings'   => $result['total_bookings'] ?? 0,
            'pending_bookings' => $result['pending_bookings'] ?? 0,
            'estimated_revenue'=> $result['revenue'] ?? 0,
        ];
    }
}
