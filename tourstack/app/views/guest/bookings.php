<?php $pageTitle = 'My Bookings'; require __DIR__ . '/../shared/header.php'; ?>

<div class="page-header">
    <h1>🗓️ My Booking History</h1>
    <p>Track all your home-stay reservations</p>
</div>

<?php if (empty($bookings)): ?>
    <div class="empty-state">
        <span>📭</span>
        <h3>No bookings yet</h3>
        <p>Browse available stays and make your first booking!</p>
        <a href="<?= BASE_URL ?>/index.php?page=stays" class="btn btn-primary">Browse Stays</a>
    </div>
<?php else: ?>
    <div class="bookings-list">
        <?php foreach ($bookings as $b): ?>
            <div class="booking-item booking-<?= strtolower($b['status']) ?>">
                <div class="booking-item-header">
                    <h3><?= htmlspecialchars($b['stay_title']) ?></h3>
                    <span class="status-badge status-<?= strtolower($b['status']) ?>"><?= $b['status'] ?></span>
                </div>
                <div class="booking-item-details">
                    <span>📍 <?= htmlspecialchars($b['location']) ?></span>
                    <span>📅 <?= $b['check_in'] ?> → <?= $b['check_out'] ?></span>
                    <span>🌙 <?= $b['nights'] ?> night(s)</span>
                    <span>🏠 Host: <?= htmlspecialchars($b['host_name']) ?></span>
                </div>
                <div class="booking-item-footer">
                    <strong class="booking-total">Total: $<?= number_format($b['total_price'], 2) ?></strong>
                    <?php if ($b['status'] === 'Pending'): ?>
                        <a href="<?= BASE_URL ?>/index.php?page=bookings&action=cancel&id=<?= $b['id'] ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Cancel this booking?')">Cancel</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require __DIR__ . '/../shared/footer.php'; ?>
