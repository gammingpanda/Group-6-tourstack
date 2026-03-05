<?php $pageTitle = 'Host Dashboard'; require __DIR__ . '/../shared/header.php';
$user = currentUser();
?>

<div class="dashboard-header">
    <div>
        <h1>🏡 Host Dashboard</h1>
        <p>Welcome back, <strong><?= htmlspecialchars($user['name']) ?></strong></p>
    </div>
    <a href="<?= BASE_URL ?>/index.php?page=stays&action=create" class="btn btn-primary">+ List New Stay</a>
</div>

<!-- STATS CARDS -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">🏠</div>
        <div class="stat-value"><?= $stats['total_stays'] ?></div>
        <div class="stat-label">Total Stays</div>
    </div>
    <div class="stat-card stat-green">
        <div class="stat-icon">✅</div>
        <div class="stat-value"><?= $stats['verified_stays'] ?></div>
        <div class="stat-label">Verified</div>
    </div>
    <div class="stat-card stat-yellow">
        <div class="stat-icon">⏳</div>
        <div class="stat-value"><?= $stats['pending_bookings'] ?></div>
        <div class="stat-label">Pending Requests</div>
    </div>
    <div class="stat-card stat-blue">
        <div class="stat-icon">💰</div>
        <div class="stat-value">$<?= number_format($stats['estimated_revenue'], 0) ?></div>
        <div class="stat-label">Est. Revenue</div>
    </div>
</div>

<!-- MY STAYS -->
<section class="dashboard-section">
    <h2>My Listings</h2>
    <?php if (empty($stays)): ?>
        <div class="empty-state"><p>No stays listed yet. <a href="<?= BASE_URL ?>/index.php?page=stays&action=create">Create your first listing →</a></p></div>
    <?php else: ?>
        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Title</th><th>Location</th><th>Price/Night</th><th>Cultural Tag</th><th>Status</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($stays as $s): ?>
                        <tr>
                            <td><?= htmlspecialchars($s['title']) ?></td>
                            <td><?= htmlspecialchars($s['location']) ?></td>
                            <td>$<?= number_format($s['price_per_night'], 2) ?></td>
                            <td><span class="tag-pill"><?= htmlspecialchars(str_replace('_', ' ', $s['cultural_tag'])) ?></span></td>
                            <td><span class="status-badge status-<?= strtolower($s['status']) ?>"><?= ucfirst($s['status']) ?></span></td>
                            <td class="action-btns">
                                <a href="<?= BASE_URL ?>/index.php?page=stays&action=edit&id=<?= $s['id'] ?>" class="btn btn-ghost btn-sm">Edit</a>
                                <a href="<?= BASE_URL ?>/index.php?page=stays&action=delete&id=<?= $s['id'] ?>" class="btn btn-danger btn-sm"
                                   onclick="return confirm('Delete this stay?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<!-- INCOMING BOOKINGS -->
<section class="dashboard-section">
    <h2>Incoming Booking Requests</h2>
    <?php if (empty($bookings)): ?>
        <div class="empty-state"><p>No booking requests yet.</p></div>
    <?php else: ?>
        <div class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Stay</th><th>Guest</th><th>Check-in</th><th>Check-out</th><th>Nights</th><th>Total</th><th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($bookings as $b): ?>
                        <tr>
                            <td><?= htmlspecialchars($b['stay_title']) ?></td>
                            <td><?= htmlspecialchars($b['guest_name']) ?></td>
                            <td><?= $b['check_in'] ?></td>
                            <td><?= $b['check_out'] ?></td>
                            <td><?= $b['nights'] ?></td>
                            <td>$<?= number_format($b['total_price'], 2) ?></td>
                            <td><span class="status-badge status-<?= strtolower($b['status']) ?>"><?= $b['status'] ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<?php require __DIR__ . '/../shared/footer.php'; ?>
