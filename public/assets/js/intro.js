/**
 * EmpregOWL — Splash Screen
 * - Aparece apenas uma vez por sessão (sessionStorage)
 * - Duração total ~2s, depois faz fade-out suave
 * - Respeita prefers-reduced-motion
 * - Acessível: aria-hidden no conteúdo da página enquanto ativo,
 *   foco devolvido ao body ao terminar
 */
(function () {
  'use strict';

  const STORAGE_KEY = 'owl_intro_seen';
  const intro = document.getElementById('owl-intro');

  if (!intro) return;

  // Já viu nesta sessão → remove imediatamente sem animar
  if (sessionStorage.getItem(STORAGE_KEY)) {
    intro.classList.add('intro-done');
    return;
  }

  // Marca como visto
  sessionStorage.setItem(STORAGE_KEY, '1');

  // Impede scroll enquanto o intro está ativo
  document.body.style.overflow = 'hidden';

  // Oculta o conteúdo principal da página para leitores de tela
  const main = document.getElementById('page-main');
  if (main) main.setAttribute('aria-hidden', 'true');

  /**
   * Calcula o delay total baseado em prefers-reduced-motion.
   * Sem animação → sai em 400ms; com animação → sai em 2050ms.
   */
  const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const totalMs = reduced ? 400 : 2050;

  // Agenda o fade-out
  const timer = setTimeout(dismiss, totalMs);

  // Permite fechar clicando ou pressionando qualquer tecla
  intro.addEventListener('click', dismiss, { once: true });
  document.addEventListener('keydown', onKey, { once: true });

  function onKey(e) {
    // Não deixa a tecla vazar para o conteúdo abaixo
    e.preventDefault();
    dismiss();
  }

  function dismiss() {
    clearTimeout(timer);
    document.removeEventListener('keydown', onKey);

    intro.classList.add('intro-hide');

    // Aguarda o fade-out terminar (550ms no CSS)
    intro.addEventListener('transitionend', function handler() {
      intro.removeEventListener('transitionend', handler);
      intro.classList.add('intro-done');

      // Restaura scroll e acessibilidade
      document.body.style.overflow = '';
      if (main) main.removeAttribute('aria-hidden');

      // Devolve foco ao body
      document.body.focus();
    });
  }
})();
