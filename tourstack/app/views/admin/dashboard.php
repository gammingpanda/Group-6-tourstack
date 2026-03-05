<?php $pageTitle = 'Admin Dashboard'; require __DIR__ . '/../shared/header.php'; ?>

<div class="dashboard-header">
    <div>
        <h1>⚙️ Admin Dashboard</h1>
        <p>TourStack platform overview</p>
    </div>
    <div class="admin-nav-pills">
        <a href="<?= BASE_URL ?>/index.php?page=admin" class="pill pill-active">Stays</a>
        <a href="<?= BASE_URL ?>/index.php?page=admin&action=bookings" class="pill">Bookings</a>
        <a href="<?= BASE_URL ?>/index.php?page=admin&action=users" class="pill">Users</a>
    </div>
</div>

<!-- PLATFORM STATS -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">🏠</div>
        <div class="stat-value"><?= count($stays) ?></div>
        <div class="stat-label">Total Stays</div>
    </div>
    <div class="stat-card stat-green">
        <div class="stat-icon">✅</div>
        <div class="stat-value"><?= count(array_filter($stays, fn($s) => $s['status'] === 'verified')) ?></div>
        <div class="stat-label">Verified Stays</div>
    </div>
    <div class="stat-card stat-yellow">
        <div class="stat-icon">⏳</div>
        <div class="stat-value"><?= $bookingStats['pending'] ?? 0 ?></div>
        <div class="stat-label">Pending Bookings</div>
    </div>
    <div class="stat-card stat-blue">
        <div class="stat-icon">💰</div>
        <div class="stat-value">$<?= number_format($bookingStats['revenue'] ?? 0, 0) ?></div>
        <div class="stat-label">Platform Revenue</div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">👥</div>
        <div class="stat-value"><?= array_sum($userCount) ?></div>
        <div class="stat-label">Total Users</div>
    </div>
    <div class="stat-card stat-green">
        <div class="stat-icon">🧳</div>
        <div class="stat-value"><?= $bookingStats['confirmed'] ?? 0 ?></div>
        <div class="stat-label">Confirmed Bookings</div>
    </div>
</div>

<!-- STAYS MANAGEMENT TABLE -->
<section class="dashboard-section">
    <h2>Stay Listings — Verify / Unverify</h2>
    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr>
                    <th>#</th><th>Title</th><th>Host</th><th>Location</th><th>Price</th><th>Cultural Tag</th><th>Status</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($stays as $s): ?>
                    <tr>
                        <td><?= $s['id'] ?></td>
                        <td><?= htmlspecialchars($s['title']) ?></td>
                        <td><?= htmlspecialchars($s['host_name']) ?></td>
                        <td><?= htmlspecialchars($s['location']) ?></td>
                        <td>$<?= number_format($s['price_per_night'], 2) ?></td>
                        <td><span class="tag-pill"><?= htmlspecialchars(str_replace('_',' ',$s['cultural_tag'])) ?></span></td>
                        <td><span class="status-badge status-<?= $s['status'] ?>"><?= ucfirst($s['status']) ?></span></td>
                        <td class="action-btns">
                            <?php if ($s['status'] !== 'verified'): ?>
                                <a href="<?= BASE_URL ?>/index.php?page=admin&action=verify&id=<?= $s['id'] ?>" class="btn btn-success btn-sm">Verify</a>
                            <?php else: ?>
                                <a href="<?= BASE_URL ?>/index.php?page=admin&action=unverify&id=<?= $s['id'] ?>" class="btn btn-danger btn-sm">Unverify</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<!-- AUDIT LOG -->
<section class="dashboard-section">
    <h2>🔍 Audit Log</h2>
    <div class="table-wrapper">
        <table class="data-table">
            <thead>
                <tr><th>Time</th><th>User</th><th>Action</th><th>Target</th></tr>
            </thead>
            <tbody>
                <?php foreach ($auditLogs as $log): ?>
                    <tr>
                        <td><?= $log['created_at'] ?></td>
                        <td><?= htmlspecialchars($log['user_name'] ?? 'System') ?></td>
                        <td><?= htmlspecialchars($log['action']) ?></td>
                        <td><?= htmlspecialchars($log['target']) ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($auditLogs)): ?>
                    <tr><td colspan="4" style="text-align:center;color:#999">No audit entries yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</section>

<?php require __DIR__ . '/../shared/footer.php'; ?>
