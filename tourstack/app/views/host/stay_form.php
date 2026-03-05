<?php
$isEdit    = isset($stay);
$pageTitle = $isEdit ? 'Edit Stay' : 'List a Stay';
require __DIR__ . '/../shared/header.php';
?>

<div class="form-page">
    <div class="form-card">
        <div class="form-card-header">
            <h1><?= $isEdit ? '✏️ Edit Stay' : '🏡 List Your Stay' ?></h1>
            <p><?= $isEdit ? 'Update your listing details' : 'Share your home with travelers from around the world' ?></p>
        </div>

        <form method="POST" action="<?= BASE_URL ?>/index.php?page=stays&action=<?= $isEdit ? 'update' : 'store' ?>">
            <?php if ($isEdit): ?>
                <input type="hidden" name="id" value="<?= $stay['id'] ?>">
            <?php endif; ?>

            <div class="form-row">
                <div class="form-group">
                    <label>Stay Title *</label>
                    <input type="text" name="title" value="<?= htmlspecialchars($stay['title'] ?? '') ?>" placeholder="e.g. Volcano View Cottage" required>
                </div>
                <div class="form-group">
                    <label>Location *</label>
                    <input type="text" name="location" value="<?= htmlspecialchars($stay['location'] ?? '') ?>" placeholder="e.g. Musanze, Kinigi Sector" required>
                </div>
            </div>

            <div class="form-group">
                <label>Description *</label>
                <textarea name="description" rows="4" placeholder="Describe your stay, what makes it unique, nearby attractions..." required><?= htmlspecialchars($stay['description'] ?? '') ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Price per Night (USD) *</label>
                    <input type="number" name="price_per_night" value="<?= $stay['price_per_night'] ?? '' ?>" min="1" step="0.50" placeholder="25.00" required>
                </div>
                <div class="form-group">
                    <label>Max Guests *</label>
                    <input type="number" name="max_guests" value="<?= $stay['max_guests'] ?? 2 ?>" min="1" max="20" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Cultural Tag</label>
                    <select name="cultural_tag">
                        <?php foreach (['none','Imigongo','volcanic_stone','traditional'] as $tag): ?>
                            <option value="<?= $tag ?>" <?= (($stay['cultural_tag'] ?? 'none') === $tag) ? 'selected' : '' ?>>
                                <?= ucfirst(str_replace('_', ' ', $tag)) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Photo URL <small>(optional)</small></label>
                    <input type="url" name="photo_url" value="<?= htmlspecialchars($stay['photo_url'] ?? '') ?>" placeholder="https://...">
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Update Stay' : 'Submit for Review' ?></button>
                <a href="<?= BASE_URL ?>/index.php?page=host&action=dashboard" class="btn btn-ghost">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../shared/footer.php'; ?>
