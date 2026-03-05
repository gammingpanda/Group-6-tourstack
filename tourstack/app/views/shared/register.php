<?php $pageTitle = 'Register'; require __DIR__ . '/header.php'; ?>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-header">
            <span class="auth-icon">✨</span>
            <h1>Create Account</h1>
            <p>Join TourStack — host or explore home-stays</p>
        </div>

        <form action="<?= BASE_URL ?>/index.php?page=register&action=post" method="POST" class="auth-form">
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" placeholder="Jean Bosco Nzabonimpa" required>
            </div>
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" placeholder="you@example.com" required>
            </div>
            <div class="form-group">
                <label for="password">Password <small>(min 6 characters)</small></label>
                <input type="password" id="password" name="password" placeholder="••••••••" required minlength="6">
            </div>
            <div class="form-group">
                <label for="role">I want to...</label>
                <select id="role" name="role" required>
                    <option value="guest">🧳 Travel & Book Stays (Guest)</option>
                    <option value="host">🏡 Host Travelers (Host)</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Create Account</button>
        </form>

        <div class="auth-footer">
            <p>Already have an account? <a href="<?= BASE_URL ?>/index.php?page=login">Sign in</a></p>
        </div>
    </div>
</div>

<?php require __DIR__ . '/footer.php'; ?>
