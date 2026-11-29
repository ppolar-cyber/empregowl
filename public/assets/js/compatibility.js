/**
 * compatibility.js — Conecta Emprego
 * Anima as barras de compatibilidade quando entram na viewport.
 */
document.addEventListener('DOMContentLoaded', () => {

    // Anima barras de compatibilidade com IntersectionObserver
    const bars = document.querySelectorAll('.compat-fill');
    if (!bars.length) return;

    if ('IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const bar = entry.target;
                    const target = bar.style.width;
                    bar.style.width = '0';
                    requestAnimationFrame(() => {
                        setTimeout(() => { bar.style.width = target; }, 80);
                    });
                    observer.unobserve(bar);
                }
            });
        }, { threshold: 0.2 });

        bars.forEach(bar => observer.observe(bar));
    }

    // Tooltip de compatibilidade ao hover
    document.querySelectorAll('[data-compat-tip]').forEach(el => {
        el.style.cursor = 'help';
        el.addEventListener('mouseenter', function() {
            const tip = document.createElement('div');
            tip.className = 'compat-tooltip';
            tip.textContent = this.dataset.compatTip;
            tip.style.cssText = `
                position:absolute; background:#1f2937; color:#fff;
                padding:.4rem .75rem; border-radius:6px; font-size:.78rem;
                white-space:nowrap; z-index:999; pointer-events:none;
                transform:translateY(-110%); top:0; left:50%; translate:-50% 0;
            `;
            this.style.position = 'relative';
            this.appendChild(tip);
        });
        el.addEventListener('mouseleave', function() {
            this.querySelector('.compat-tooltip')?.remove();
        });
    });
});
