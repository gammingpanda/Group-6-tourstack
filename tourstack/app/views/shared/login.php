<?php $pageTitle = 'Login'; require __DIR__ . '/header.php'; ?>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-header">
            <span class="auth-icon">🏡</span>
            <h1>Welcome Back</h1>
            <p>Sign in to your TourStack account</p>
        </div>

        <form action="<?= BASE_URL ?>/index.php?page=login&action=post" method="POST" class="auth-form">
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" placeholder="you@example.com" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Sign In</button>
        </form>

        <div class="auth-footer">
            <p>Don't have an account? <a href="<?= BASE_URL ?>/index.php?page=register">Register here</a></p>
        </div>

        <!-- Demo credentials -->
        <div class="demo-creds">
            <p><strong>🔑 Demo Credentials:</strong></p>
            <div class="cred-row"><span>Admin:</span> <code>admin@tourstack.rw</code> / <code>password</code></div>
            <div class="cred-row"><span>Host:</span>  <code>host@tourstack.rw</code>  / <code>password</code></div>
            <div class="cred-row"><span>Guest:</span> <code>guest@tourstack.rw</code> / <code>password</code></div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/footer.php'; ?>
