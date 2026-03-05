<?php $pageTitle = 'Admin — Bookings'; require __DIR__ . '/../shared/header.php'; ?>

<div class="dashboard-header">
    <div>
        <h1>📅 All Bookings</h1>
        <p>Manage and monitor all platform bookings</p>
    </div>
    <div class="admin-nav-pills">
        <a href="<?= BASE_URL ?>/index.php?page=admin" class="pill">Stays</a>
        <a href="<?= BASE_URL ?>/index.php?page=admin&action=bookings" class="pill pill-active">Bookings</a>
        <a href="<?= BASE_URL ?>/index.php?page=admin&action=users" class="pill">Users</a>
    </div>
</div>

<div class="table-wrapper">
    <table class="data-table">
        <thead>
            <tr>
                <th>#</th><th>Stay</th><th>Guest</th><th>Host</th>
                <th>Check-in</th><th>Check-out</th><th>Nights</th>
                <th>Total</th><th>Status</th><th>Update</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($bookings as $b): ?>
                <tr>
                    <td><?= $b['id'] ?></td>
                    <td><?= htmlspecialchars($b['stay_title']) ?></td>
                    <td><?= htmlspecialchars($b['guest_name']) ?></td>
                    <td><?= htmlspecialchars($b['host_name']) ?></td>
                    <td><?= $b['check_in'] ?></td>
                    <td><?= $b['check_out'] ?></td>
                    <td><?= $b['nights'] ?></td>
                    <td>$<?= number_format($b['total_price'], 2) ?></td>
                    <td><span class="status-badge status-<?= strtolower($b['status']) ?>"><?= $b['status'] ?></span></td>
                    <td>
                        <form method="POST" action="<?= BASE_URL ?>/index.php?page=admin&action=bookings" style="display:flex;gap:6px;">
                            <input type="hidden" name="booking_id" value="<?= $b['id'] ?>">
                            <button name="status" value="Confirmed" class="btn btn-success btn-sm">✓</button>
                            <button name="status" value="Cancelled" class="btn btn-danger btn-sm">✗</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/../shared/footer.php'; ?>
