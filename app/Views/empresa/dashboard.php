<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<main class="page-content">
<div class="container">

    <!-- Header -->
    <div class="flex-between mb-4" style="flex-wrap:wrap;gap:1rem">
        <div>
            <h1 style="font-size:1.6rem;letter-spacing:-.03em">
                <?= htmlspecialchars($empresa['nome']) ?>
            </h1>
            <p class="text-muted" style="font-size:.9rem;margin-top:.2rem">
                Gerencie suas vagas e acompanhe candidatos
            </p>
        </div>
        <?php if ($empresa['aprovada']): ?>
        <a href="<?= APP_URL ?>/empresa/vagas/nova" class="btn btn-primary">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                <line x1="12" y1="5" x2="12" y2="19"/>
                <line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            Publicar nova vaga
        </a>
        <?php else: ?>
        <span class="badge badge-gray" style="font-size:.82rem;padding:.5rem .9rem">
            Aguardando aprovação do administrador
        </span>
        <?php endif; ?>
    </div>

    <!-- Stats com contadores animados -->
    <div class="grid grid-4 gap-3 mb-4">
        <div class="stat-card reveal">
            <div class="stat-number">
                <span data-count="<?= $stats['ativas'] ?? 0 ?>" data-duration="1000">
                    <?= $stats['ativas'] ?? 0 ?>
                </span>
            </div>
            <div class="stat-label">Vagas ativas</div>
        </div>
        <div class="stat-card reveal reveal-delay-1">
            <div class="stat-number">
                <span data-count="<?= $stats['candidatos'] ?? 0 ?>" data-duration="1100">
                    <?= $stats['candidatos'] ?? 0 ?>
                </span>
            </div>
            <div class="stat-label">Candidaturas recebidas</div>
        </div>
        <div class="stat-card reveal reveal-delay-2">
            <div class="stat-number">
                <span data-count="<?= $stats['visualizacoes'] ?? 0 ?>" data-duration="1300">
                    <?= $stats['visualizacoes'] ?? 0 ?>
                </span>
            </div>
            <div class="stat-label">Visualizações</div>
        </div>
        <div class="stat-card reveal reveal-delay-3">
            <div class="stat-number">
                <span data-count="<?= $stats['encerradas'] ?? 0 ?>" data-duration="1000">
                    <?= $stats['encerradas'] ?? 0 ?>
                </span>
            </div>
            <div class="stat-label">Vagas encerradas</div>
        </div>
    </div>

    <!-- Tabela de vagas -->
    <div class="card reveal">
        <div class="card-header flex-between">
            <h2 class="card-title">Minhas vagas</h2>
            <?php if ($empresa['aprovada'] && !empty($vagas)): ?>
            <a href="<?= APP_URL ?>/empresa/vagas/nova" class="btn btn-outline btn-sm">
                + Nova vaga
            </a>
            <?php endif; ?>
        </div>

        <?php if (empty($vagas)): ?>
        <div class="text-center" style="padding:3.5rem 2rem">
            <svg style="margin:0 auto 1.25rem;color:var(--gray-300)"
                 width="48" height="48" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.5">
                <rect x="2" y="7" width="20" height="14" rx="2"/>
                <path d="M16 7V5a2 2 0 0 0-4 0v2"/>
                <line x1="12" y1="12" x2="12" y2="16"/>
                <line x1="10" y1="14" x2="14" y2="14"/>
            </svg>
            <p class="text-muted" style="font-size:.9rem;margin-bottom:1.25rem">
                Você ainda não publicou nenhuma vaga.
            </p>
            <?php if ($empresa['aprovada']): ?>
            <a href="<?= APP_URL ?>/empresa/vagas/nova" class="btn btn-primary">
                Publicar primeira vaga
            </a>
            <?php endif; ?>
        </div>

        <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Título</th>
                        <th>Área</th>
                        <th>Cidade</th>
                        <th>Candidatos</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($vagas as $v): ?>
                    <tr>
                        <td>
                            <strong style="font-weight:700">
                                <?= htmlspecialchars($v['titulo']) ?>
                            </strong>
                            <br>
                            <span style="font-size:.75rem;color:var(--text-muted)">
                                <?= date('d/m/Y', strtotime($v['criado_em'])) ?>
                                · <?= $v['visualizacoes'] ?> views
                            </span>
                        </td>
                        <td style="font-size:.875rem"><?= htmlspecialchars($v['area_nome']) ?></td>
                        <td style="font-size:.875rem"><?= htmlspecialchars($v['cidade']) ?></td>
                        <td>
                            <a href="<?= APP_URL ?>/empresa/vagas/<?= $v['id'] ?>/candidatos"
                               class="badge badge-primary" style="text-decoration:none;font-size:.78rem">
                                <?= $v['total_candidatos'] ?> candidatos
                            </a>
                        </td>
                        <td>
                            <?php if ($v['status'] === 'ativa'): ?>
                                <span class="badge badge-success">Ativa</span>
                            <?php elseif ($v['status'] === 'encerrada'): ?>
                                <span class="badge badge-gray">Encerrada</span>
                            <?php else: ?>
                                <span class="badge badge-warning">Pausada</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div style="display:flex;gap:.35rem;flex-wrap:wrap">
                                <a href="<?= APP_URL ?>/empresa/vagas/<?= $v['id'] ?>/editar"
                                   class="btn btn-ghost btn-sm"
                                   title="Editar vaga"
                                   aria-label="Editar <?= htmlspecialchars($v['titulo']) ?>">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                         stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                    </svg>
                                </a>
                                <?php if ($v['status'] === 'ativa'): ?>
                                <form method="POST"
                                      action="<?= APP_URL ?>/empresa/vagas/<?= $v['id'] ?>/encerrar"
                                      style="display:inline">
                                    <?= Session::csrfField() ?>
                                    <button type="submit" class="btn btn-ghost btn-sm"
                                            data-confirm="Encerrar esta vaga?"
                                            title="Encerrar vaga"
                                            aria-label="Encerrar <?= htmlspecialchars($v['titulo']) ?>">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                             stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <rect x="3" y="3" width="18" height="18" rx="2"/>
                                        </svg>
                                    </button>
                                </form>
                                <?php endif; ?>
                                <form method="POST"
                                      action="<?= APP_URL ?>/empresa/vagas/<?= $v['id'] ?>/excluir"
                                      style="display:inline">
                                    <?= Session::csrfField() ?>
                                    <button type="submit" class="btn btn-danger btn-sm"
                                            data-confirm="Excluir esta vaga permanentemente? Esta ação não pode ser desfeita."
                                            aria-label="Excluir <?= htmlspecialchars($v['titulo']) ?>">
                                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none"
                                             stroke="currentColor" stroke-width="2" aria-hidden="true">
                                            <polyline points="3 6 5 6 21 6"/>
                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>

</div>
</main>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
