<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<?php
$statusConfig = [
    'pendente'    => ['label' => 'Pendente',        'badge' => 'badge-gray',    'dot' => '#8A929C'],
    'visualizado' => ['label' => 'Visualizado',      'badge' => 'badge-azure',   'dot' => '#1A5FE6'],
    'aprovado'    => ['label' => 'Aprovado',          'badge' => 'badge-success', 'dot' => '#1B8754'],
    'reprovado'   => ['label' => 'Não selecionado',   'badge' => 'badge-danger',  'dot' => '#C0392B'],
];

// Contadores por status
$porStatus = ['pendente' => 0, 'visualizado' => 0, 'aprovado' => 0, 'reprovado' => 0];
foreach ($candidatos as $c) {
    $porStatus[$c['status']] = ($porStatus[$c['status']] ?? 0) + 1;
}
?>

<style>
/* ── Modal ──────────────────────────────────────────────────── */
.modal-overlay {
    position: fixed; inset: 0; z-index: 1000;
    background: rgba(0,0,0,.55);
    backdrop-filter: blur(6px);
    display: flex; align-items: center; justify-content: center;
    padding: 1rem;
    opacity: 0; pointer-events: none;
    transition: opacity .25s var(--ease-out);
}
.modal-overlay.open { opacity: 1; pointer-events: all; }

.modal-box {
    background: var(--white);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-xl);
    width: 100%; max-width: 680px;
    max-height: 88dvh; overflow-y: auto;
    transform: translateY(18px) scale(.97);
    transition: transform .28s var(--ease-spring);
    scroll-behavior: smooth;
}
.modal-overlay.open .modal-box {
    transform: none;
}

.modal-header {
    display: flex; align-items: flex-start; justify-content: space-between;
    padding: 1.75rem 1.75rem 1.25rem;
    border-bottom: 1px solid var(--border);
    position: sticky; top: 0; background: var(--white); z-index: 1;
    border-radius: var(--radius-lg) var(--radius-lg) 0 0;
}
.modal-close {
    width: 34px; height: 34px; border-radius: 50%;
    background: var(--gray-100); border: none; color: var(--gray-500);
    display: flex; align-items: center; justify-content: center; flex-shrink: 0;
    transition: background var(--t-fast), color var(--t-fast);
    font-size: 1.1rem; line-height: 1;
}
.modal-close:hover { background: var(--gray-200); color: var(--ink); }

.modal-body { padding: 1.5rem 1.75rem 2rem; }

.modal-section { margin-bottom: 1.75rem; }
.modal-section:last-child { margin-bottom: 0; }
.modal-section-title {
    font-size: .72rem; font-weight: 800; text-transform: uppercase;
    letter-spacing: .1em; color: var(--text-muted); margin-bottom: .85rem;
    display: flex; align-items: center; gap: .5rem;
}
.modal-section-title::after {
    content: ''; flex: 1; height: 1px; background: var(--border);
}

/* ── Candidato card ────────────────────────────────────────── */
.cand-card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 1.35rem 1.5rem;
    display: flex; gap: 1.1rem; align-items: flex-start;
    transition: box-shadow var(--t-base), transform var(--t-base), border-color var(--t-base);
    position: relative; overflow: hidden;
}
.cand-card::before {
    content: ''; position: absolute; left: 0; top: 0; bottom: 0; width: 3px;
    border-radius: 0 2px 2px 0;
    transition: transform var(--t-slow) var(--ease-out);
    transform: scaleY(0); transform-origin: bottom;
}
.cand-card[data-status="aprovado"]::before   { background: var(--success); }
.cand-card[data-status="reprovado"]::before  { background: var(--danger); }
.cand-card[data-status="visualizado"]::before{ background: var(--accent); }
.cand-card[data-status="pendente"]::before   { background: var(--gray-300); }
.cand-card:hover { box-shadow: var(--shadow-md); transform: translateY(-2px); border-color: var(--gray-300); }
.cand-card:hover::before { transform: scaleY(1); }

.cand-avatar {
    width: 48px; height: 48px; border-radius: 50%;
    background: var(--ink); color: var(--accent);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.1rem; font-weight: 900; flex-shrink: 0;
    border: 2px solid var(--border);
}
.cand-avatar img { width: 100%; height: 100%; border-radius: 50%; object-fit: cover; }

.cand-info { flex: 1; min-width: 0; }
.cand-name { font-size: 1rem; font-weight: 700; margin-bottom: .15rem; color: var(--ink); }
.cand-email { font-size: .8rem; color: var(--text-muted); margin-bottom: .5rem; }
.cand-meta { display: flex; flex-wrap: wrap; gap: .3rem .6rem; font-size: .78rem; color: var(--text-muted); }
.cand-meta-item { display: flex; align-items: center; gap: .22rem; }

.cand-actions { display: flex; flex-direction: column; gap: .4rem; align-items: flex-end; flex-shrink: 0; }

/* Filtro de status */
.status-filter { display: flex; gap: .4rem; flex-wrap: wrap; margin-bottom: 1.5rem; }
.status-filter-btn {
    display: flex; align-items: center; gap: .4rem;
    padding: .38rem .85rem; border-radius: var(--radius-full);
    font-size: .8rem; font-weight: 700; border: 1.5px solid var(--border);
    background: var(--white); color: var(--text-muted);
    transition: all var(--t-fast); cursor: none;
}
.status-filter-btn.active, .status-filter-btn:hover {
    border-color: var(--ink); background: var(--ink); color: var(--white);
}
.status-filter-dot {
    width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0;
}

/* Toast de loading no modal */
.modal-loading {
    display: flex; flex-direction: column; align-items: center;
    justify-content: center; padding: 3rem; gap: 1rem; color: var(--text-muted);
}

/* Habilidades no modal */
.skill-pill {
    display: inline-flex; padding: .22rem .7rem;
    border-radius: var(--radius-full); font-size: .78rem; font-weight: 600;
    background: var(--gray-100); color: var(--ink-3); border: 1px solid var(--gray-200);
}

/* Timeline de experiências */
.exp-timeline { display: flex; flex-direction: column; gap: 1rem; }
.exp-item {
    display: flex; gap: .85rem; align-items: flex-start;
}
.exp-dot {
    width: 10px; height: 10px; border-radius: 50%;
    background: var(--ink); flex-shrink: 0; margin-top: .4rem;
    box-shadow: 0 0 0 3px var(--gray-100);
}
.exp-content { flex: 1; min-width: 0; }
.exp-title { font-weight: 700; font-size: .9rem; color: var(--ink); }
.exp-sub { font-size: .8rem; color: var(--text-muted); margin-top: .1rem; }
</style>

<main class="page-content">
<div class="container">

    <!-- Header -->
    <div class="mb-4 animate-fade">
        <a href="<?= APP_URL ?>/empresa/dashboard"
           class="btn btn-ghost btn-sm" style="margin-bottom:.85rem">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                <polyline points="15 18 9 12 15 6"/>
            </svg>
            Voltar ao dashboard
        </a>

        <div class="flex-between" style="flex-wrap:wrap;gap:1rem">
            <div>
                <h1 style="font-size:1.55rem;letter-spacing:-.03em">
                    <?= htmlspecialchars($vaga['titulo']) ?>
                </h1>
                <p class="text-muted" style="font-size:.875rem;margin-top:.25rem">
                    <?= count($candidatos) ?> candidato<?= count($candidatos) !== 1 ? 's' : '' ?>
                    · <?= htmlspecialchars($vaga['cidade']) ?>
                    <?php if ($vaga['estado']): ?>, <?= $vaga['estado'] ?><?php endif; ?>
                </p>
            </div>
            <a href="<?= APP_URL ?>/vagas/<?= $vaga['id'] ?>"
               class="btn btn-outline btn-sm" target="_blank" rel="noopener">
                Ver vaga pública
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                    <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
                    <polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/>
                </svg>
            </a>
        </div>
    </div>

    <?php if (empty($candidatos)): ?>
    <!-- Estado vazio -->
    <div class="card text-center animate-fade" style="padding:4.5rem 2rem">
        <svg style="margin:0 auto 1.25rem;color:var(--gray-300)"
             width="52" height="52" viewBox="0 0 24 24" fill="none"
             stroke="currentColor" stroke-width="1.4">
            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
            <circle cx="9" cy="7" r="4"/>
            <path d="M23 21v-2a4 4 0 0 0-3-3.87"/>
            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
        </svg>
        <h2 style="font-size:1.15rem;margin-bottom:.5rem">Nenhum candidato ainda</h2>
        <p class="text-muted" style="font-size:.9rem;max-width:380px;margin:0 auto">
            Quando candidatos se inscreverem, aparecerão aqui
            ordenados por compatibilidade.
        </p>
    </div>

    <?php else: ?>

    <!-- Resumo por status -->
    <div class="grid grid-4 gap-2 mb-4">
        <?php foreach ($porStatus as $st => $qtd): ?>
        <div class="stat-card" style="padding:1.1rem 1.25rem;text-align:left">
            <div style="display:flex;align-items:center;gap:.5rem;margin-bottom:.3rem">
                <span style="width:8px;height:8px;border-radius:50%;
                             background:<?= $statusConfig[$st]['dot'] ?>;flex-shrink:0"></span>
                <span style="font-size:.72rem;font-weight:700;text-transform:uppercase;
                             letter-spacing:.07em;color:var(--text-muted)">
                    <?= $statusConfig[$st]['label'] ?>
                </span>
            </div>
            <div style="font-size:1.9rem;font-weight:900;color:var(--ink);
                        line-height:1;letter-spacing:-.04em">
                <?= $qtd ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- Filtro de status -->
    <div class="status-filter" role="group" aria-label="Filtrar por status">
        <button class="status-filter-btn active" data-filter="todos">
            Todos
            <span style="background:var(--gray-200);color:var(--ink-3);
                         padding:.05rem .45rem;border-radius:var(--radius-full);
                         font-size:.72rem">
                <?= count($candidatos) ?>
            </span>
        </button>
        <?php foreach ($porStatus as $st => $qtd): if (!$qtd) continue; ?>
        <button class="status-filter-btn" data-filter="<?= $st ?>">
            <span class="status-filter-dot"
                  style="background:<?= $statusConfig[$st]['dot'] ?>"></span>
            <?= $statusConfig[$st]['label'] ?>
            <span style="background:rgba(0,0,0,.12);padding:.05rem .45rem;
                         border-radius:var(--radius-full);font-size:.72rem">
                <?= $qtd ?>
            </span>
        </button>
        <?php endforeach; ?>
    </div>

    <!-- Grid de candidatos -->
    <div id="candidatos-grid" style="display:flex;flex-direction:column;gap:.85rem">
        <?php foreach ($candidatos as $i => $c):
            $pct    = (int) ($c['compatibilidade'] ?? 0);
            $compCls= $pct >= 70 ? 'compat-high' : ($pct >= 40 ? 'compat-mid' : 'compat-low');
            $compClr= $pct >= 70 ? 'var(--azure)' : ($pct >= 40 ? 'var(--azure)' : 'var(--slate)');
            $st     = $c['status'];
            $ini    = mb_strtoupper(mb_substr($c['nome'], 0, 1));
            $fotoUrl = !empty($c['foto'])
                ? APP_URL . '/assets/uploads/avatars/' . htmlspecialchars($c['foto'])
                : null;
        ?>
        <div class="cand-card reveal"
             data-status="<?= $st ?>"
             style="transition-delay:<?= min($i * .05, .3) ?>s"
             data-candidato-id="<?= $c['candidato_id'] ?>"
             data-candidatura-id="<?= $c['id'] ?>">

            <!-- Avatar -->
            <div class="cand-avatar" aria-hidden="true">
                <?php if ($fotoUrl): ?>
                    <img src="<?= $fotoUrl ?>" alt="">
                <?php else: ?>
                    <?= $ini ?>
                <?php endif; ?>
            </div>

            <!-- Info -->
            <div class="cand-info">
                <div class="cand-name"><?= htmlspecialchars($c['nome']) ?></div>
                <div class="cand-email"><?= htmlspecialchars($c['email']) ?></div>

                <div class="cand-meta">
                    <?php if (!empty($c['cidade'])): ?>
                    <span class="cand-meta-item">
                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                            <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/>
                            <circle cx="12" cy="10" r="3"/>
                        </svg>
                        <?= htmlspecialchars($c['cidade']) ?>
                    </span>
                    <?php endif; ?>

                    <?php if (!empty($c['cnh'])): ?>
                    <span class="cand-meta-item">
                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                            <rect x="1" y="4" width="22" height="16" rx="2"/>
                            <line x1="1" y1="10" x2="23" y2="10"/>
                        </svg>
                        CNH <?= htmlspecialchars($c['cnh']) ?>
                    </span>
                    <?php endif; ?>

                    <?php if (!empty($c['disponibilidade'])): ?>
                    <span class="cand-meta-item">
                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                            <circle cx="12" cy="12" r="10"/>
                            <polyline points="12 6 12 12 16 14"/>
                        </svg>
                        <?= htmlspecialchars(ucfirst(str_replace(['_',','], [' ', ' · '], $c['disponibilidade']))) ?>
                    </span>
                    <?php endif; ?>

                    <span class="cand-meta-item">
                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                            <rect x="3" y="4" width="18" height="18" rx="2"/>
                            <line x1="16" y1="2" x2="16" y2="6"/>
                            <line x1="8" y1="2" x2="8" y2="6"/>
                            <line x1="3" y1="10" x2="21" y2="10"/>
                        </svg>
                        <?= date('d/m/Y', strtotime($c['criado_em'])) ?>
                    </span>
                </div>

                <!-- Barra de compatibilidade -->
                <div style="margin-top:.65rem">
                    <div style="display:flex;justify-content:space-between;
                                align-items:center;margin-bottom:.3rem">
                        <span style="font-size:.72rem;font-weight:700;
                                     color:var(--text-muted);text-transform:uppercase;
                                     letter-spacing:.06em">Compatibilidade</span>
                        <span style="font-size:.82rem;font-weight:800;color:<?= $compClr ?>">
                            <?= $pct ?>%
                        </span>
                    </div>
                    <div class="compat-bar" style="height:5px">
                        <div class="compat-fill <?= $compCls ?>"
                             style="width:<?= $pct ?>%"></div>
                    </div>
                </div>
            </div>

            <!-- Ações -->
            <div class="cand-actions">
                <!-- Badge status atual -->
                <span class="badge <?= $statusConfig[$st]['badge'] ?>"
                      id="badge-status-<?= $c['id'] ?>">
                    <?= $statusConfig[$st]['label'] ?>
                </span>

                <!-- Ver perfil completo -->
                <button type="button"
                        class="btn btn-outline btn-sm btn-ver-perfil"
                        data-candidato-id="<?= $c['candidato_id'] ?>"
                        data-nome="<?= htmlspecialchars($c['nome']) ?>"
                        aria-label="Ver perfil de <?= htmlspecialchars($c['nome']) ?>">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/>
                    </svg>
                    Ver perfil
                </button>

                <!-- Contatar por e-mail -->
                <a href="mailto:<?= htmlspecialchars($c['email']) ?>?subject=<?= urlencode('Sobre sua candidatura — ' . $vaga['titulo']) ?>&body=<?= urlencode("Olá, " . $c['nome'] . "!\n\nEntramos em contato a respeito da sua candidatura para a vaga de " . $vaga['titulo'] . ".\n\nAtenciosamente,\n" . $empresa['nome']) ?>"
                   class="btn btn-primary btn-sm"
                   aria-label="Enviar e-mail para <?= htmlspecialchars($c['nome']) ?>">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                        <polyline points="22,6 12,13 2,6"/>
                    </svg>
                    Contatar
                </a>

                <!-- Mudar status -->
                <div style="position:relative" class="status-menu-wrap">
                    <button type="button"
                            class="btn btn-ghost btn-sm btn-status-toggle"
                            aria-haspopup="true" aria-expanded="false"
                            aria-label="Mudar status de <?= htmlspecialchars($c['nome']) ?>">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                            <circle cx="12" cy="5" r="1"/><circle cx="12" cy="12" r="1"/>
                            <circle cx="12" cy="19" r="1"/>
                        </svg>
                    </button>

                    <div class="status-menu" id="menu-<?= $c['id'] ?>"
                         data-candidatura-id="<?= $c['id'] ?>"
                         data-vaga-id="<?= $vaga['id'] ?>"
                         role="menu"
                         style="display:none;position:absolute;right:0;top:calc(100% + .4rem);
                                min-width:185px;background:var(--white);
                                border:1px solid var(--border);border-radius:var(--radius);
                                box-shadow:var(--shadow-lg);z-index:50;overflow:hidden">

                        <div style="padding:.5rem .75rem;font-size:.7rem;font-weight:800;
                                    text-transform:uppercase;letter-spacing:.08em;
                                    color:var(--text-muted);border-bottom:1px solid var(--border)">
                            Mudar status
                        </div>

                        <?php foreach ($statusConfig as $stKey => $stCfg): ?>
                        <?php if ($stKey === $st) continue; // pula o atual ?>
                        <form method="POST"
                              action="<?= APP_URL ?>/empresa/candidaturas/<?= $c['id'] ?>/status">
                            <?= Session::csrfField() ?>
                            <input type="hidden" name="status"   value="<?= $stKey ?>">
                            <input type="hidden" name="vaga_id"  value="<?= $vaga['id'] ?>">
                            <button type="submit"
                                    class="status-menu-item"
                                    role="menuitem"
                                    style="display:flex;align-items:center;gap:.6rem;
                                           width:100%;padding:.65rem .9rem;
                                           font-size:.855rem;font-weight:600;
                                           background:none;border:none;color:var(--text);
                                           text-align:left;transition:background var(--t-fast)">
                                <span style="width:8px;height:8px;border-radius:50%;
                                             background:<?= $stCfg['dot'] ?>;flex-shrink:0"></span>
                                Marcar como <?= $stCfg['label'] ?>
                            </button>
                        </form>
                        <?php endforeach; ?>
                    </div>
                </div>

            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <?php endif; ?>

</div>
</main>

<!-- ═══════════════════════════════════════════════════════════
     MODAL — Perfil completo do candidato
     ═══════════════════════════════════════════════════════════ -->
<div id="perfil-modal" class="modal-overlay" role="dialog"
     aria-modal="true" aria-labelledby="modal-nome" aria-hidden="true">
    <div class="modal-box" id="modal-box">

        <div class="modal-header">
            <div>
                <h2 id="modal-nome" style="font-size:1.2rem;margin-bottom:.2rem;
                                           letter-spacing:-.025em">Perfil do candidato</h2>
                <p id="modal-email" style="font-size:.855rem;color:var(--text-muted)"></p>
            </div>
            <button class="modal-close" id="modal-close-btn" aria-label="Fechar modal">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                    <line x1="18" y1="6" x2="6" y2="18"/>
                    <line x1="6" y1="6" x2="18" y2="18"/>
                </svg>
            </button>
        </div>

        <div class="modal-body" id="modal-body">
            <div class="modal-loading" id="modal-loading">
                <div class="spinner"></div>
                <span style="font-size:.875rem">Carregando perfil…</span>
            </div>
            <!-- Conteúdo preenchido via JS -->
            <div id="modal-content" style="display:none"></div>
        </div>

    </div>
</div>

<script>
(function () {
    'use strict';

    /* ── Filtro de status ────────────────────────────────────── */
    const filterBtns  = document.querySelectorAll('.status-filter-btn');
    const candCards   = document.querySelectorAll('#candidatos-grid .cand-card');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', function () {
            filterBtns.forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            const filter = this.dataset.filter;
            candCards.forEach(card => {
                const show = filter === 'todos' || card.dataset.status === filter;
                card.style.display = show ? 'flex' : 'none';
            });
        });
    });

    /* ── Menu de status ──────────────────────────────────────── */
    const menuWraps = document.querySelectorAll('.status-menu-wrap');
    menuWraps.forEach(wrap => {
        const toggle = wrap.querySelector('.btn-status-toggle');
        const menu   = wrap.querySelector('.status-menu');
        if (!toggle || !menu) return;

        toggle.addEventListener('click', e => {
            e.stopPropagation();
            const isOpen = menu.style.display !== 'none';
            // Fecha todos os outros menus
            document.querySelectorAll('.status-menu').forEach(m => {
                m.style.display = 'none';
                m.closest('.status-menu-wrap')
                 ?.querySelector('.btn-status-toggle')
                 ?.setAttribute('aria-expanded', 'false');
            });
            if (!isOpen) {
                menu.style.display = 'block';
                menu.style.animation = 'dropIn .18s var(--ease-out) both';
                toggle.setAttribute('aria-expanded', 'true');
            }
        });

        // Hover nos itens do menu
        menu.querySelectorAll('.status-menu-item').forEach(item => {
            item.addEventListener('mouseenter', () => item.style.background = 'var(--gray-50)');
            item.addEventListener('mouseleave', () => item.style.background = '');
        });
    });

    document.addEventListener('click', () => {
        document.querySelectorAll('.status-menu').forEach(m => {
            m.style.display = 'none';
        });
    });

    document.addEventListener('keydown', e => {
        if (e.key === 'Escape') {
            document.querySelectorAll('.status-menu').forEach(m => m.style.display = 'none');
            closeModal();
        }
    });

    /* ── Modal de perfil ─────────────────────────────────────── */
    const modal    = document.getElementById('perfil-modal');
    const loading  = document.getElementById('modal-loading');
    const content  = document.getElementById('modal-content');
    const modalNome  = document.getElementById('modal-nome');
    const modalEmail = document.getElementById('modal-email');
    const closeBtn   = document.getElementById('modal-close-btn');
    const appUrl     = '<?= APP_URL ?>';

    function openModal() {
        modal.classList.add('open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        closeBtn.focus();
    }
    function closeModal() {
        modal.classList.remove('open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
        content.style.display = 'none';
        loading.style.display = 'flex';
        content.innerHTML = '';
    }

    closeBtn?.addEventListener('click', closeModal);
    modal.addEventListener('click', e => {
        if (e.target === modal) closeModal();
    });

    // Formata escolaridade
    function escolaridade(c) {
        const map = {
            fund_completo: 'Ensino Fundamental',
            medio_completo: 'Ensino Médio',
            tecnico: 'Curso Técnico',
            superior: 'Ensino Superior',
            pos_graduacao: 'Pós-graduação',
        };
        return Object.entries(map)
            .filter(([k]) => c[k])
            .map(([, v]) => v)
            .join(', ') || '—';
    }

    // Renderiza o conteúdo do modal
    function renderModal(p) {
        const foto = p.foto
            ? `<img src="${appUrl}/assets/uploads/avatars/${p.foto}"
                    alt="" style="width:72px;height:72px;border-radius:50%;
                                 object-fit:cover;border:3px solid var(--border)">`
            : `<div style="width:72px;height:72px;border-radius:50%;
                            background:var(--ink);color:var(--accent);
                            display:flex;align-items:center;justify-content:center;
                            font-size:1.8rem;font-weight:900;border:3px solid var(--border)">
                    ${p.nome.charAt(0).toUpperCase()}
               </div>`;

        const hab = (p.habilidades || []).map(h =>
            `<span class="skill-pill">${h.nome}</span>`
        ).join(' ') || '<span class="text-muted" style="font-size:.875rem">Nenhuma informada</span>';

        const exp = (p.experiencias || []).length
            ? `<div class="exp-timeline">${(p.experiencias).map(e => `
                <div class="exp-item">
                    <div class="exp-dot"></div>
                    <div class="exp-content">
                        <div class="exp-title">${e.cargo} — ${e.empresa}</div>
                        <div class="exp-sub">
                            ${e.tempo ? e.tempo + ' · ' : ''}
                            ${e.descricao || ''}
                        </div>
                    </div>
                </div>`).join('')}
               </div>`
            : '<p class="text-muted" style="font-size:.875rem">Nenhuma informada</p>';

        const cursos = (p.cursos || []).length
            ? `<ul style="display:flex;flex-direction:column;gap:.5rem">${(p.cursos).map(c => `
                <li style="display:flex;align-items:baseline;gap:.5rem;font-size:.875rem">
                    <svg style="flex-shrink:0;margin-top:.2rem" width="13" height="13"
                         viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                        <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                    </svg>
                    <span><strong>${c.nome}</strong>
                        ${c.instituicao ? ' — ' + c.instituicao : ''}
                        ${c.ano ? ' <span style="color:var(--text-muted)">(' + c.ano + ')</span>' : ''}
                    </span>
                </li>`).join('')}
               </ul>`
            : '<p class="text-muted" style="font-size:.875rem">Nenhum informado</p>';

        const links = [
            p.linkedin  ? `<a href="${p.linkedin}"  target="_blank" rel="noopener" class="btn btn-outline btn-sm">LinkedIn</a>` : '',
            p.github    ? `<a href="${p.github}"    target="_blank" rel="noopener" class="btn btn-ghost btn-sm">GitHub</a>`    : '',
            p.portfolio ? `<a href="${p.portfolio}" target="_blank" rel="noopener" class="btn btn-ghost btn-sm">Portfólio</a>` : '',
        ].filter(Boolean).join('');

        content.innerHTML = `
            <!-- Cabeçalho do candidato -->
            <div style="display:flex;gap:1.1rem;align-items:center;margin-bottom:1.5rem">
                ${foto}
                <div>
                    <h3 style="font-size:1.15rem;font-weight:800;margin-bottom:.2rem;letter-spacing:-.02em">
                        ${p.nome}
                    </h3>
                    <p style="font-size:.82rem;color:var(--text-muted)">${p.email}</p>
                    ${p.cidade ? `<p style="font-size:.8rem;color:var(--text-muted);margin-top:.2rem">
                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="vertical-align:-.15em;margin-right:.2rem" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>${p.cidade}${p.estado ? ', ' + p.estado : ''}
                    </p>` : ''}
                    ${links ? `<div style="display:flex;gap:.4rem;margin-top:.65rem">${links}</div>` : ''}
                </div>
            </div>

            <!-- Bio -->
            ${p.bio ? `
            <div class="modal-section">
                <div class="modal-section-title">Apresentação</div>
                <p style="font-size:.9rem;line-height:1.72;color:var(--text)">${p.bio.replace(/\n/g,'<br>')}</p>
            </div>` : ''}

            <!-- Dados pessoais -->
            <div class="modal-section">
                <div class="modal-section-title">Dados pessoais</div>
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:.6rem .75rem">
                    ${p.idade ? `<div><span style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--text-muted)">Idade</span><br><span style="font-size:.9rem">${p.idade} anos</span></div>` : ''}
                    ${p.telefone ? `<div><span style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--text-muted)">Telefone</span><br><a href="tel:${p.telefone}" style="font-size:.9rem">${p.telefone}</a></div>` : ''}
                    ${p.cnh ? `<div><span style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--text-muted)">CNH</span><br><span style="font-size:.9rem">Categoria ${p.cnh}</span></div>` : ''}
                    ${p.veiculo_proprio ? `<div><span style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--text-muted)">Veículo</span><br><span style="font-size:.9rem">Possui veículo próprio</span></div>` : ''}
                    <div><span style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--text-muted)">Escolaridade</span><br><span style="font-size:.9rem">${escolaridade(p)}</span></div>
                    ${p.pretensao_salarial ? `<div><span style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--text-muted)">Pretensão salarial</span><br><span style="font-size:.9rem">R$ ${parseFloat(p.pretensao_salarial).toLocaleString('pt-BR',{minimumFractionDigits:0})}</span></div>` : ''}
                    ${p.disponibilidade ? `<div style="grid-column:1/-1"><span style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--text-muted)">Disponibilidade</span><br><span style="font-size:.9rem">${p.disponibilidade.replace(/_/g,' ').replace(/,/g,' · ')}</span></div>` : ''}
                </div>
            </div>

            <!-- Habilidades -->
            <div class="modal-section">
                <div class="modal-section-title">Habilidades</div>
                <div class="tag-wrap">${hab}</div>
            </div>

            <!-- Experiências -->
            <div class="modal-section">
                <div class="modal-section-title">Experiência profissional</div>
                ${exp}
            </div>

            <!-- Cursos -->
            <div class="modal-section">
                <div class="modal-section-title">Cursos e certificações</div>
                ${cursos}
            </div>

            <!-- Ação de contato -->
            <div style="padding-top:1.25rem;border-top:1px solid var(--border);
                        display:flex;gap:.75rem;flex-wrap:wrap">
                <a href="mailto:${p.email}?subject=${encodeURIComponent('Sobre sua candidatura')}&body=${encodeURIComponent('Olá, ' + p.nome + '!\n\n')}"
                   class="btn btn-primary btn-lg" style="flex:1">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                        <polyline points="22,6 12,13 2,6"/>
                    </svg>
                    Enviar e-mail
                </a>
                ${p.telefone ? `
                <a href="https://wa.me/55${p.telefone.replace(/\D/g,'')}?text=${encodeURIComponent('Olá, ' + p.nome + '! Entramos em contato sobre sua candidatura.')}"
                   target="_blank" rel="noopener"
                   class="btn btn-outline btn-lg" style="flex:1">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                    </svg>
                    WhatsApp
                </a>` : ''}
            </div>
        `;
    }

    // Clique no botão "Ver perfil"
    document.querySelectorAll('.btn-ver-perfil').forEach(btn => {
        btn.addEventListener('click', async function () {
            const candId = this.dataset.candidatoId;
            const nome   = this.dataset.nome;

            modalNome.textContent  = nome;
            modalEmail.textContent = '';
            loading.style.display  = 'flex';
            content.style.display  = 'none';
            openModal();

            try {
                const res  = await fetch(`${appUrl}/empresa/candidatos/${candId}/perfil`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                });

                if (!res.ok) throw new Error('Erro ' + res.status);
                const data = await res.json();

                if (data.error) throw new Error(data.error);

                modalNome.textContent  = data.nome  || nome;
                modalEmail.textContent = data.email || '';

                renderModal(data);
                loading.style.display  = 'none';
                content.style.display  = 'block';
                content.style.animation = 'fadeIn .25s var(--ease-out) both';

            } catch (err) {
                loading.innerHTML = `
                    <svg width="32" height="32" viewBox="0 0 24 24" fill="none"
                         stroke="var(--danger)" stroke-width="1.5" aria-hidden="true">
                        <circle cx="12" cy="12" r="10"/>
                        <line x1="12" y1="8" x2="12" y2="12"/>
                        <line x1="12" y1="16" x2="12.01" y2="16"/>
                    </svg>
                    <span style="color:var(--danger);font-size:.875rem">
                        Erro ao carregar perfil. Tente novamente.
                    </span>`;
            }
        });
    });

})();
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
