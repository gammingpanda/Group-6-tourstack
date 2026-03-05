// ============================================
// TourStack — Main JavaScript
// ============================================

document.addEventListener('DOMContentLoaded', () => {

    // ---- Auto-dismiss flash messages ----
    const flashes = document.querySelectorAll('.flash');
    flashes.forEach(flash => {
        setTimeout(() => {
            flash.style.transition = 'opacity .5s';
            flash.style.opacity = '0';
            setTimeout(() => flash.remove(), 500);
        }, 4000);
    });

    // ---- Smooth scroll for anchor links ----
    document.querySelectorAll('a[href^="#"]').forEach(a => {
        a.addEventListener('click', e => {
            const target = document.querySelector(a.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    // ---- Confirm delete dialogs ----
    document.querySelectorAll('[data-confirm]').forEach(el => {
        el.addEventListener('click', e => {
            if (!confirm(el.dataset.confirm)) e.preventDefault();
        });
    });

    // ---- Animate stat cards on scroll ----
    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.animation = 'fadeUp .5s ease forwards';
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.15 });

    document.querySelectorAll('.stat-card, .stay-card, .tag-card').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        observer.observe(el);
    });

    // ---- Staggered animation on cards ----
    document.querySelectorAll('.stays-grid .stay-card').forEach((card, i) => {
        card.style.animationDelay = (i * 0.08) + 's';
    });

});

// ---- Keyframe injection ----
const style = document.createElement('style');
style.textContent = `
@keyframes fadeUp {
    to { opacity: 1; transform: translateY(0); }
}`;
document.head.appendChild(style);
