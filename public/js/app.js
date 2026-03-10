// QuizAI — Main JS
// Global utilities

document.addEventListener('DOMContentLoaded', () => {
    // Animate elements in on load
    document.querySelectorAll('.quiz-setup-card, .home-hero, .topic-chip').forEach((el, i) => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(16px)';
        setTimeout(() => {
            el.style.transition = 'opacity 0.4s ease, transform 0.4s ease';
            el.style.opacity = '1';
            el.style.transform = 'translateY(0)';
        }, i * 60);
    });
});
