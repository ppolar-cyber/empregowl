<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<main class="page-content">
<div class="container">

    <div class="mb-4">
        <h1>Vagas salvas</h1>
        <p class="text-muted" style="font-size:.92rem">Vagas que você guardou para acessar depois.</p>
    </div>

    <?php if (empty($favoritos)): ?>
    <div class="card text-center" style="padding:3.5rem 2rem">
        <svg style="margin:0 auto 1rem;color:var(--slate-light)" width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
            <path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/>
        </svg>
        <h2 style="font-size:1.1rem;margin-bottom:.4rem">Nenhuma vaga salva</h2>
        <p class="text-muted mb-3" style="font-size:.88rem">Salve vagas que te interessam para acessar depois.</p>
        <a href="<?= APP_URL ?>/vagas" class="btn btn-primary">Buscar vagas</a>
    </div>
    <?php else: ?>

    <div class="grid grid-auto">
        <?php foreach ($favoritos as $vaga): ?>
        <article class="vaga-card">
            <div class="vaga-card-top">
                <div class="vaga-logo"><?= mb_strtoupper(mb_substr($vaga['empresa_nome'], 0, 1)) ?></div>
                <div class="vaga-info">
                    <h2 class="vaga-titulo"><?= htmlspecialchars($vaga['titulo']) ?></h2>
                    <p class="vaga-empresa"><?= htmlspecialchars($vaga['empresa_nome']) ?></p>
                </div>
            </div>
            <div class="vaga-meta">
                <span class="vaga-meta-item">
                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    <?= htmlspecialchars($vaga['cidade']) ?>
                </span>
                <span class="vaga-meta-item">
                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-4 0v2"/></svg>
                    <?= htmlspecialchars($vaga['area_nome']) ?>
                </span>
                <?php if ($vaga['salario_min']): ?>
                <span class="vaga-meta-item">
                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                    R$ <?= number_format($vaga['salario_min'], 0, ',', '.') ?>+
                </span>
                <?php endif; ?>
            </div>
            <p style="font-size:.76rem;color:var(--text-light)">Salvo em <?= date('d/m/Y', strtotime($vaga['salvo_em'])) ?></p>
            <div style="display:flex;gap:.5rem;margin-top:auto;padding-top:.35rem">
                <a href="<?= APP_URL ?>/vagas/<?= $vaga['id'] ?>" class="btn btn-outline btn-sm" style="flex:1">Ver vaga</a>
                <button type="button"
                    class="btn btn-outline btn-sm btn-icon btn-favorito btn-favorito--ativo"
                    data-vaga-id="<?= $vaga['id'] ?>"
                    data-url="<?= APP_URL ?>/candidato/favorito/toggle"
                    aria-label="Remover dos salvos"
                    title="Remover dos salvos">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/></svg>
                </button>
            </div>
        </article>
        <?php endforeach; ?>
    </div>

    <?php endif; ?>
</div>
</main>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
