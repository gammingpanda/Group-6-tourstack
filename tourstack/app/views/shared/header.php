<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'TourStack' ?> — Home-Stay Finder</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/css/style.css">
</head>
<body>

<!-- ===== NAVBAR ===== -->
<nav class="navbar">
    <a href="<?= BASE_URL ?>/index.php" class="nav-brand">
        <span class="brand-icon">🏡</span>
        <span>Tour<strong>Stack</strong></span>
    </a>
    <ul class="nav-links">
        <li><a href="<?= BASE_URL ?>/index.php?page=stays">Browse Stays</a></li>
        <?php if (isLoggedIn()): ?>
            <?php $u = currentUser(); ?>
            <?php if ($u['role'] === 'admin'): ?>
                <li><a href="<?= BASE_URL ?>/index.php?page=admin">Admin Panel</a></li>
            <?php elseif ($u['role'] === 'host'): ?>
                <li><a href="<?= BASE_URL ?>/index.php?page=host&action=dashboard">My Dashboard</a></li>
                <li><a href="<?= BASE_URL ?>/index.php?page=stays&action=create">+ List Stay</a></li>
            <?php elseif ($u['role'] === 'guest'): ?>
                <li><a href="<?= BASE_URL ?>/index.php?page=bookings&action=history">My Bookings</a></li>
            <?php endif; ?>
            <li class="nav-user">
                <span>👤 <?= htmlspecialchars($u['name']) ?></span>
                <a href="<?= BASE_URL ?>/index.php?page=logout" class="btn-logout">Logout</a>
            </li>
        <?php else: ?>
            <li><a href="<?= BASE_URL ?>/index.php?page=login" class="btn-nav-login">Login</a></li>
            <li><a href="<?= BASE_URL ?>/index.php?page=register" class="btn-nav-register">Register</a></li>
        <?php endif; ?>
    </ul>
    <button class="nav-toggle" onclick="document.querySelector('.nav-links').classList.toggle('open')">☰</button>
</nav>

<!-- ===== FLASH MESSAGES ===== -->
<?php if (!empty($_SESSION['success'])): ?>
    <div class="flash flash-success"><?= htmlspecialchars($_SESSION['success']) ?> <span onclick="this.parentElement.remove()">✕</span></div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>
<?php if (!empty($_SESSION['error'])): ?>
    <div class="flash flash-error"><?= htmlspecialchars($_SESSION['error']) ?> <span onclick="this.parentElement.remove()">✕</span></div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<main class="main-content">
