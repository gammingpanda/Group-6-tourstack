<?php $pageTitle = 'Home'; require __DIR__ . '/header.php'; ?>

<!-- HERO -->
<section class="hero">
    <div class="hero-content">
        <div class="hero-badge">🌋 Musanze, Rwanda</div>
        <h1 class="hero-title">Find Your Perfect<br><em>Home-Stay</em></h1>
        <p class="hero-sub">Skip the expensive lodges. Book authentic home-stays with local hosts in the shadow of the Virunga volcanoes. Experience real Rwandan culture.</p>
        <div class="hero-actions">
            <a href="<?= BASE_URL ?>/index.php?page=stays" class="btn btn-primary btn-large">Browse Stays</a>
            <a href="<?= BASE_URL ?>/index.php?page=register" class="btn btn-outline btn-large">Become a Host</a>
        </div>
    </div>
    <div class="hero-visual">
        <div class="hero-card">
            <div class="hero-card-tag">🎨 Imigongo Art</div>
            <div class="hero-card-price">From $15/night</div>
            <div class="hero-card-loc">📍 Musanze, Rwanda</div>
        </div>
        <div class="hero-card hero-card-2">
            <div class="hero-card-tag">🪨 Volcanic Stone</div>
            <div class="hero-card-price">From $25/night</div>
            <div class="hero-card-loc">📍 Kinigi Sector</div>
        </div>
    </div>
</section>

<!-- FEATURES STRIP -->
<section class="features-strip">
    <div class="feature-item">
        <span class="feature-icon">🤝</span>
        <div>
            <strong>Direct with Hosts</strong>
            <p>No middlemen. Book directly.</p>
        </div>
    </div>
    <div class="feature-item">
        <span class="feature-icon">🏺</span>
        <div>
            <strong>Cultural Experiences</strong>
            <p>Imigongo art, volcanic stone homes.</p>
        </div>
    </div>
    <div class="feature-item">
        <span class="feature-icon">✅</span>
        <div>
            <strong>Admin Verified</strong>
            <p>Every stay is reviewed.</p>
        </div>
    </div>
    <div class="feature-item">
        <span class="feature-icon">💰</span>
        <div>
            <strong>Affordable Prices</strong>
            <p>Starting from $15 per night.</p>
        </div>
    </div>
</section>

<!-- CULTURAL TAGS -->
<section class="section">
    <div class="section-header">
        <h2>Explore by Culture</h2>
        <p>Rwanda's rich heritage is waiting for you</p>
    </div>
    <div class="tag-grid">
        <a href="<?= BASE_URL ?>/index.php?page=stays&cultural_tag=Imigongo" class="tag-card">
            <span class="tag-emoji">🎨</span>
            <h3>Imigongo</h3>
            <p>Traditional geometric art unique to Rwanda</p>
        </a>
        <a href="<?= BASE_URL ?>/index.php?page=stays&cultural_tag=volcanic_stone" class="tag-card">
            <span class="tag-emoji">🌋</span>
            <h3>Volcanic Stone</h3>
            <p>Homes built from Virunga lava rock</p>
        </a>
        <a href="<?= BASE_URL ?>/index.php?page=stays&cultural_tag=traditional" class="tag-card">
            <span class="tag-emoji">🏡</span>
            <h3>Traditional</h3>
            <p>Authentic Rwandan family experience</p>
        </a>
    </div>
</section>

<!-- CTA -->
<section class="cta-section">
    <h2>Ready to host travelers?</h2>
    <p>List your home-stay and earn income from tourists visiting Musanze.</p>
    <a href="<?= BASE_URL ?>/index.php?page=register" class="btn btn-white">Register as a Host</a>
</section>

<?php require __DIR__ . '/footer.php'; ?>
