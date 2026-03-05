<?php $pageTitle = htmlspecialchars($stay['title']); require __DIR__ . '/../shared/header.php'; ?>

<div class="detail-layout">

    <!-- LEFT: Stay Info -->
    <div class="detail-main">
        <a href="<?= BASE_URL ?>/index.php?page=stays" class="back-link">← Back to Stays</a>

        <div class="detail-photo" style="background-image: url('<?= $stay['photo_url'] ?: BASE_URL . '/images/placeholder.jpg' ?>')">
            <div class="detail-tag"><?= htmlspecialchars(str_replace('_', ' ', $stay['cultural_tag'])) ?></div>
        </div>

        <div class="detail-info">
            <h1><?= htmlspecialchars($stay['title']) ?></h1>
            <p class="detail-location">📍 <?= htmlspecialchars($stay['location']) ?></p>
            <p class="detail-host">Hosted by <strong><?= htmlspecialchars($stay['host_name']) ?></strong></p>

            <div class="detail-badges">
                <span class="badge">👥 Max <?= $stay['max_guests'] ?> guests</span>
                <span class="badge badge-green">✅ Verified</span>
                <span class="badge badge-culture">🏺 <?= htmlspecialchars(str_replace('_', ' ', $stay['cultural_tag'])) ?></span>
            </div>

            <div class="detail-description">
                <h3>About this Stay</h3>
                <p><?= nl2br(htmlspecialchars($stay['description'])) ?></p>
            </div>
        </div>
    </div>

    <!-- RIGHT: Booking Panel -->
    <div class="booking-panel">
        <div class="booking-card">
            <div class="booking-price">
                <span class="price-amount">$<?= number_format($stay['price_per_night'], 2) ?></span>
                <span class="price-label">/ night</span>
            </div>

            <?php if (isLoggedIn() && currentUser()['role'] === 'guest'): ?>
                <form id="bookingForm" action="<?= BASE_URL ?>/index.php?page=bookings&action=store" method="POST">
                    <input type="hidden" name="stay_id" value="<?= $stay['id'] ?>">

                    <div class="form-group">
                        <label>Check-in Date</label>
                        <input type="date" name="check_in" id="check_in" required min="<?= date('Y-m-d') ?>">
                    </div>
                    <div class="form-group">
                        <label>Check-out Date</label>
                        <input type="date" name="check_out" id="check_out" required min="<?= date('Y-m-d', strtotime('+1 day')) ?>">
                    </div>
                    <div class="form-group">
                        <label>Message to Host (optional)</label>
                        <textarea name="message" rows="3" placeholder="Tell the host about yourself..."></textarea>
                    </div>

                    <!-- JS Cost Estimator -->
                    <div class="cost-estimator" id="costEstimator" style="display:none;">
                        <div class="cost-row">
                            <span id="nightsLabel">0 nights</span>
                            <span>× $<?= number_format($stay['price_per_night'], 2) ?></span>
                        </div>
                        <div class="cost-total">
                            Total: <strong id="totalCost">$0.00</strong>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block">Request Booking</button>
                    <p class="booking-note">⚡ Booking is pending until host confirms.</p>
                </form>

            <?php elseif (!isLoggedIn()): ?>
                <div class="booking-login-prompt">
                    <p>Please sign in to book this stay</p>
                    <a href="<?= BASE_URL ?>/index.php?page=login" class="btn btn-primary btn-block">Sign In to Book</a>
                    <a href="<?= BASE_URL ?>/index.php?page=register" class="btn btn-ghost btn-block">Create Account</a>
                </div>
            <?php else: ?>
                <div class="booking-login-prompt">
                    <p>Only guests can book stays.</p>
                    <?php if (currentUser()['role'] === 'host'): ?>
                        <p><small>You're logged in as a Host.</small></p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
// ---- JS Cost Estimator ----
const pricePerNight = <?= (float)$stay['price_per_night'] ?>;
const checkIn  = document.getElementById('check_in');
const checkOut = document.getElementById('check_out');

function updateEstimate() {
    const d1 = new Date(checkIn.value);
    const d2 = new Date(checkOut.value);
    if (!checkIn.value || !checkOut.value || d2 <= d1) {
        document.getElementById('costEstimator').style.display = 'none';
        return;
    }
    const nights = Math.round((d2 - d1) / (1000 * 60 * 60 * 24));
    const total  = nights * pricePerNight;
    document.getElementById('nightsLabel').textContent = nights + (nights === 1 ? ' night' : ' nights');
    document.getElementById('totalCost').textContent   = '$' + total.toFixed(2);
    document.getElementById('costEstimator').style.display = 'block';
}

if (checkIn) {
    checkIn.addEventListener('change', updateEstimate);
    checkOut.addEventListener('change', updateEstimate);
    // Auto-set checkout min
    checkIn.addEventListener('change', () => {
        if (checkIn.value) {
            const next = new Date(checkIn.value);
            next.setDate(next.getDate() + 1);
            checkOut.min = next.toISOString().split('T')[0];
        }
    });
}
</script>

<?php require __DIR__ . '/../shared/footer.php'; ?>
