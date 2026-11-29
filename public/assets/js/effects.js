/**
 * EmpregOWL — effects.js
 * Versão simplificada: apenas interações discretas.
 * Sem cursor personalizado, partículas, parallax ou tilt.
 */
(function () {
  'use strict';

  var qs  = function (s) { return document.querySelector(s); };
  var qsa = function (s) { return Array.prototype.slice.call(document.querySelectorAll(s)); };
  var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ── 1. Navbar scroll shadow ──────────────────────────────── */
  (function () {
    var nav = qs('.navbar');
    if (!nav) return;
    window.addEventListener('scroll', function () {
      nav.classList.toggle('scrolled', window.scrollY > 12);
    }, { passive: true });
  })();

  /* ── 2. Compat bar fill on scroll ─────────────────────────── */
  (function () {
    var bars = qsa('.compat-fill');
    if (!bars.length || reduced) return;
    if (!('IntersectionObserver' in window)) return;

    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) {
          var w = e.target.dataset.width || e.target.style.width;
          e.target.style.width = '0';
          void e.target.offsetWidth;
          e.target.style.width = w;
          io.unobserve(e.target);
        }
      });
    }, { threshold: 0.3 });

    bars.forEach(function (bar) {
      bar.dataset.width = bar.style.width;
      bar.style.width = '0';
      io.observe(bar);
    });
  })();

  /* ── 3. Counter animation (hero stats) ────────────────────── */
  (function () {
    var els = qsa('[data-count]');
    if (!els.length || reduced) return;

    function easeOut(t) { return t === 1 ? 1 : 1 - Math.pow(2, -10 * t); }

    function animate(el) {
      var target = parseFloat(el.dataset.count);
      var suffix = el.dataset.suffix || '';
      var dur = parseInt(el.dataset.duration || '1200', 10);
      var start = null;
      function step(ts) {
        if (!start) start = ts;
        var p = Math.min((ts - start) / dur, 1);
        el.textContent = Math.round(easeOut(p) * target) + suffix;
        if (p < 1) requestAnimationFrame(step);
        else el.textContent = target + suffix;
      }
      requestAnimationFrame(step);
    }

    if (!('IntersectionObserver' in window)) {
      els.forEach(animate);
      return;
    }
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (e) {
        if (e.isIntersecting) { animate(e.target); io.unobserve(e.target); }
      });
    }, { threshold: 0.4 });
    els.forEach(function (el) { io.observe(el); });
  })();

  /* ── 4. Auto-close alerts ─────────────────────────────────── */
  qsa('.alert').forEach(function (alert) {
    setTimeout(function () {
      alert.style.transition = 'opacity .35s ease, transform .35s ease, max-height .35s ease';
      alert.style.maxHeight = alert.offsetHeight + 'px';
      void alert.offsetWidth;
      alert.style.opacity = '0';
      alert.style.transform = 'translateY(-6px)';
      alert.style.maxHeight = '0';
      alert.style.overflow = 'hidden';
      alert.style.marginBottom = '0';
      alert.style.padding = '0';
      setTimeout(function () { if (alert.parentNode) alert.remove(); }, 350);
    }, 5000);
  });

  /* ── 5. owlToast (compatibilidade com outros scripts) ────── */
  window.owlToast = function (msg, type, duration) {
    type = type || 'info';
    duration = duration || 4000;
    var container = qs('#owl-toasts');
    if (!container) {
      container = document.createElement('div');
      container.id = 'owl-toasts';
      container.style.cssText = 'position:fixed;bottom:1.25rem;right:1.25rem;z-index:9998;display:flex;flex-direction:column;gap:.55rem;max-width:340px';
      document.body.appendChild(container);
    }
    var colors = { success: 'var(--success)', error: 'var(--danger)', info: 'var(--azure)', warning: '#B45309' };
    var toast = document.createElement('div');
    toast.style.cssText = 'display:flex;align-items:center;gap:.6rem;background:var(--graphite);color:rgba(255,255,255,.92);border-left:3px solid ' + (colors[type] || colors.info) + ';padding:.75rem 1rem;border-radius:var(--r-sm);box-shadow:var(--shadow-lg);font-size:.85rem;font-weight:500;font-family:var(--font);animation:fadeIn .25s var(--ease) both';
    toast.textContent = msg;
    container.appendChild(toast);
    setTimeout(function () {
      toast.style.opacity = '0';
      toast.style.transform = 'translateY(-4px)';
      toast.style.transition = 'opacity .3s, transform .3s';
      setTimeout(function () { if (toast.parentNode) toast.remove(); }, 300);
    }, duration);
  };

})();
