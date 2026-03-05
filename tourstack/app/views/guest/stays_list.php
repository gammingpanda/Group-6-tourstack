<?php $pageTitle = 'Browse Stays'; require __DIR__ . '/../shared/header.php'; ?>

<div class="page-header">
    <h1>🏡 Browse Home-Stays</h1>
    <p>Discover authentic stays in Musanze, Rwanda</p>
</div>

<!-- SEARCH & FILTER BAR -->
<form class="filter-bar" method="GET" action="<?= BASE_URL ?>/index.php">
    <input type="hidden" name="page" value="stays">
    <div class="filter-group">
        <label>Min Price ($)</label>
        <input type="number" name="min_price" value="<?= htmlspecialchars($_GET['min_price'] ?? '') ?>" min="0" placeholder="0">
    </div>
    <div class="filter-group">
        <label>Max Price ($)</label>
        <input type="number" name="max_price" value="<?= htmlspecialchars($_GET['max_price'] ?? '') ?>" min="0" placeholder="999">
    </div>
    <div class="filter-group">
        <label>Cultural Tag</label>
        <select name="cultural_tag">
            <option value="all" <?= (($_GET['cultural_tag'] ?? 'all') === 'all') ? 'selected' : '' ?>>All Tags</option>
            <option value="Imigongo"       <?= (($_GET['cultural_tag'] ?? '') === 'Imigongo')       ? 'selected' : '' ?>>🎨 Imigongo</option>
            <option value="volcanic_stone" <?= (($_GET['cultural_tag'] ?? '') === 'volcanic_stone') ? 'selected' : '' ?>>🌋 Volcanic Stone</option>
            <option value="traditional"    <?= (($_GET['cultural_tag'] ?? '') === 'traditional')    ? 'selected' : '' ?>>🏡 Traditional</option>
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Search</button>
    <a href="<?= BASE_URL ?>/index.php?page=stays" class="btn btn-ghost">Clear</a>
</form>

<!-- RESULTS -->
<div class="stays-grid">
    <?php if (empty($stays)): ?>
        <div class="empty-state">
            <span>🔍</span>
            <p>No stays found with these filters. <a href="<?= BASE_URL ?>/index.php?page=stays">Clear filters</a></p>
        </div>
    <?php else: ?>
        <?php foreach ($stays as $stay): ?>
            <div class="stay-card">
                <div class="stay-photo" style="background-image: url('<?= $stay['photo_url'] ?: BASE_URL . '/images/placeholder.jpg' ?>')">
                    <div class="stay-tag"><?= htmlspecialchars(str_replace('_', ' ', $stay['cultural_tag'])) ?></div>
                </div>
                <div class="stay-body">
                    <h3><?= htmlspecialchars($stay['title']) ?></h3>
                    <p class="stay-location">📍 <?= htmlspecialchars($stay['location']) ?></p>
                    <p class="stay-desc"><?= htmlspecialchars(substr($stay['description'], 0, 90)) ?>...</p>
                    <div class="stay-meta">
                        <span class="stay-price"><strong>$<?= number_format($stay['price_per_night'], 2) ?></strong>/night</span>
                        <span class="stay-guests">👥 Max <?= $stay['max_guests'] ?></span>
                    </div>
                    <div class="stay-host">By <?= htmlspecialchars($stay['host_name']) ?></div>
                    <a href="<?= BASE_URL ?>/index.php?page=stays&action=show&id=<?= $stay['id'] ?>" class="btn btn-primary btn-sm">View & Book</a>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/../shared/footer.php'; ?>
