<?php $pageTitle = 'Admin — Users'; require __DIR__ . '/../shared/header.php'; ?>

<div class="dashboard-header">
    <div>
        <h1>👥 Platform Users</h1>
        <p>All registered TourStack users</p>
    </div>
    <div class="admin-nav-pills">
        <a href="<?= BASE_URL ?>/index.php?page=admin" class="pill">Stays</a>
        <a href="<?= BASE_URL ?>/index.php?page=admin&action=bookings" class="pill">Bookings</a>
        <a href="<?= BASE_URL ?>/index.php?page=admin&action=users" class="pill pill-active">Users</a>
    </div>
</div>

<div class="table-wrapper">
    <table class="data-table">
        <thead>
            <tr><th>#</th><th>Name</th><th>Email</th><th>Role</th><th>Registered</th></tr>
        </thead>
        <tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= $u['id'] ?></td>
                    <td><?= htmlspecialchars($u['name']) ?></td>
                    <td><?= htmlspecialchars($u['email']) ?></td>
                    <td><span class="role-badge role-<?= $u['role'] ?>"><?= ucfirst($u['role']) ?></span></td>
                    <td><?= $u['created_at'] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/../shared/footer.php'; ?>
