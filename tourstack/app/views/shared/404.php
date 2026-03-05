<?php $pageTitle = '404'; require __DIR__ . '/header.php'; ?>
<div class="empty-state" style="padding:80px 20px; text-align:center;">
    <div style="font-size:5rem;">🗺️</div>
    <h2>Page Not Found</h2>
    <p>The page you're looking for doesn't exist.</p>
    <a href="<?= BASE_URL ?>/index.php" class="btn btn-primary" style="margin-top:20px;">Back to Home</a>
</div>
<?php require __DIR__ . '/footer.php'; ?>
