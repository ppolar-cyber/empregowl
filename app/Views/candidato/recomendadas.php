<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>
<?php
$nome = explode(' ', $candidato['nome'])[0];

// Rótulos de compatibilidade (neutros — sem "erro" para baixa)
function compatLabel($pct) {
    if ($pct >= 70) return 'Compatível';
    if ($pct >= 40) return 'Parcialmente compatível';
    return 'Poucos critérios atendidos';
}
?>

<main class="page-content">
<div class="container">

    <div class="mb-4">
        <h1>Olá, <?= htmlspecialchars($nome) ?></h1>
        <p class="text-muted" style="font-size:.92rem">Vagas mais compatíveis com o seu perfil, ordenadas por compatibilidade.</p>
    </div>

    <?php if (empty($vagas)): ?>
    <div class="card text-center" style="padding:3.5rem 2rem">
        <svg style="margin:0 auto 1rem;color:var(--slate-light)" width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
            <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
        </svg>
        <h2 style="font-size:1.1rem;margin-bottom:.4rem">Nenhuma vaga para o seu perfil ainda</h2>
        <p class="text-muted mb-3" style="font-size:.88rem">Pode ser que ainda não haja vagas que combinem. Tente buscar manualmente.</p>
        <a href="<?= APP_URL ?>/vagas" class="btn btn-primary">Buscar vagas</a>
    </div>

    <?php else: ?>

    <div class="grid grid-auto">

        <?php foreach ($vagas as $vaga):
            $pct   = (int)($vaga['compatibilidade'] ?? 0);
            $cls   = $pct >= 70 ? 'compat-high' : ($pct >= 40 ? 'compat-mid' : 'compat-low');
            $label = compatLabel($pct);
        ?>
        <article class="vaga-card" aria-label="Vaga: <?= htmlspecialchars($vaga['titulo']) ?>">

            <!-- Cargo + empresa em destaque -->
            <div class="vaga-card-top">
                <div class="vaga-logo"><?= mb_strtoupper(mb_substr($vaga['empresa_nome'], 0, 1)) ?></div>
                <div class="vaga-info">
                    <h2 class="vaga-titulo"><?= htmlspecialchars($vaga['titulo']) ?></h2>
                    <p class="vaga-empresa"><?= htmlspecialchars($vaga['empresa_nome']) ?></p>
                </div>
            </div>

            <!-- Meta: salário, cidade, área, jornada -->
            <div class="vaga-meta">
                <span class="vaga-meta-item">
                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    <?= htmlspecialchars($vaga['cidade']) ?>
                </span>
                <span class="vaga-meta-item">
                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-4 0v2"/></svg>
                    <?= htmlspecialchars($vaga['area_nome'] ?? '—') ?>
                </span>
                <?php if (!empty($vaga['salario_min'])): ?>
                <span class="vaga-meta-item">
                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                    R$ <?= number_format($vaga['salario_min'], 0, ',', '.') ?>+
                </span>
                <?php endif; ?>
                <?php if (!empty($vaga['tipo'])): ?>
                <span class="vaga-meta-item">
                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    <?= htmlspecialchars(ucfirst(str_replace('_', ' ', explode(',', $vaga['tipo'])[0]))) ?>
                </span>
                <?php endif; ?>
            </div>

            <!-- Bloco de compatibilidade (neutro, preserva valor calculado) -->
            <div class="compat-block">
                <div class="compat-header">
                    <span class="compat-pct"><?= $pct ?>%</span>
                    <span class="compat-label"><?= $label ?></span>
                </div>
                <div class="compat-bar" role="progressbar" aria-valuenow="<?= $pct ?>" aria-valuemin="0" aria-valuemax="100" aria-label="Compatibilidade de <?= $pct ?> por cento">
                    <div class="compat-fill <?= $cls ?>" style="width:<?= $pct ?>%"></div>
                </div>

                <?php if (!empty($vaga['detalhes_compat'])): ?>
                <div class="compat-criteria">
                    <?php foreach ($vaga['detalhes_compat'] as $req): ?>
                    <div class="compat-criterion <?= $req['ok'] ? 'compat-criterion-met' : 'compat-criterion-unmet' ?>">
                        <?php if ($req['ok']): ?>
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="var(--azure)" stroke-width="2.5" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                        <?php else: ?>
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/></svg>
                        <?php endif; ?>
                        <?= htmlspecialchars($req['label']) ?>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>

            <!-- Ações -->
            <div style="display:flex;gap:.5rem;margin-top:auto;padding-top:.35rem">
                <a href="<?= APP_URL ?>/vagas/<?= $vaga['id'] ?>" class="btn btn-primary btn-sm" style="flex:1">
                    Ver vaga
                </a>
                <button type="button"
                    class="btn btn-outline btn-sm btn-icon btn-favorito <?= !empty($vaga['favorito']) ? 'btn-favorito--ativo' : '' ?>"
                    data-vaga-id="<?= $vaga['id'] ?>"
                    data-url="<?= APP_URL ?>/candidato/favorito/toggle"
                    aria-label="Salvar vaga nos favoritos"
                    title="Salvar vaga">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/></svg>
                </button>
            </div>

        </article>
        <?php endforeach; ?>

    </div>

    <div class="text-center mt-4">
        <a href="<?= APP_URL ?>/vagas" class="btn btn-outline">Ver todas as vagas</a>
    </div>

    <?php endif; ?>

</div>
</main>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
