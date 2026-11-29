<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<main class="page-content">
<div class="container">
<div class="page-layout">

    <aside class="sidebar" aria-label="Filtros de busca">
        <div class="sidebar-card">
            <p class="sidebar-title">Filtrar vagas</p>
            <form method="GET" action="<?= APP_URL ?>/vagas" id="filtros-form">

                <div class="form-group">
                    <label for="titulo" class="form-label">Palavra-chave</label>
                    <div style="position:relative">
                        <input type="text" id="titulo" name="titulo" class="form-control" placeholder="Cargo ou habilidade"
                               value="<?= htmlspecialchars($filtros['titulo'] ?? '') ?>" style="padding-left:2.3rem">
                        <svg style="position:absolute;left:.75rem;top:50%;transform:translateY(-50%);color:var(--slate-light)" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    </div>
                </div>
                <div class="form-group">
                    <label for="cidade" class="form-label">Cidade</label>
                    <div style="position:relative">
                        <input type="text" id="cidade" name="cidade" class="form-control" placeholder="Ex: São Paulo"
                               value="<?= htmlspecialchars($filtros['cidade'] ?? '') ?>" style="padding-left:2.3rem">
                        <svg style="position:absolute;left:.75rem;top:50%;transform:translateY(-50%);color:var(--slate-light)" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    </div>
                </div>
                <div class="form-group">
                    <label for="area_id" class="form-label">Área</label>
                    <select id="area_id" name="area_id" class="form-control form-select">
                        <option value="">Todas as áreas</option>
                        <?php foreach ($areas as $area): ?>
                        <option value="<?= $area['id'] ?>" <?= ($filtros['area_id'] ?? '') == $area['id'] ? 'selected' : '' ?>><?= htmlspecialchars($area['nome']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="tipo" class="form-label">Tipo</label>
                    <select id="tipo" name="tipo" class="form-control form-select">
                        <option value="">Qualquer tipo</option>
                        <?php foreach (['integral'=>'Integral','meio_periodo'=>'Meio período','noturno'=>'Noturno','estagio'=>'Estágio','jovem_aprendiz'=>'Jovem Aprendiz','temporario'=>'Temporário','home_office'=>'Home Office','hibrido'=>'Híbrido'] as $val => $lbl): ?>
                        <option value="<?= $val ?>" <?= ($filtros['tipo'] ?? '') === $val ? 'selected' : '' ?>><?= $lbl ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="salario_min" class="form-label">Salário mínimo (R$)</label>
                    <input type="number" id="salario_min" name="salario_min" class="form-control" placeholder="Ex: 1500" min="0" value="<?= htmlspecialchars($filtros['salario_min'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="empresa" class="form-label">Empresa</label>
                    <input type="text" id="empresa" name="empresa" class="form-control" placeholder="Nome da empresa" value="<?= htmlspecialchars($filtros['empresa_nome'] ?? '') ?>">
                </div>
                <button type="submit" class="btn btn-primary btn-block">Filtrar</button>
                <?php if (!empty($filtros)): ?>
                <a href="<?= APP_URL ?>/vagas" class="btn btn-ghost btn-block mt-1" style="font-size:.8rem">Limpar filtros</a>
                <?php endif; ?>
            </form>
        </div>
    </aside>

    <section aria-label="Vagas disponíveis">
        <div class="flex-between mb-3" style="flex-wrap:wrap;gap:.75rem">
            <div>
                <h1 style="font-size:1.25rem"><?= $total ?> vaga<?= $total !== 1 ? 's' : '' ?> encontrada<?= $total !== 1 ? 's' : '' ?></h1>
                <?php if (!empty($filtros)): ?>
                <div class="tag-wrap mt-1">
                    <?php foreach ($filtros as $k => $v): if (!$v) continue; ?>
                    <span class="tag" style="font-size:.72rem">
                        <?= htmlspecialchars($v) ?>
                        <a href="<?= APP_URL ?>/vagas?<?= http_build_query(array_merge($filtros, [$k => ''])) ?>" style="margin-left:.25rem;color:var(--slate)" aria-label="Remover filtro">×</a>
                    </span>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <?php if (empty($vagas)): ?>
        <div class="card text-center" style="padding:3.5rem 2rem">
            <svg style="margin:0 auto .85rem;color:var(--slate-light)" width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <h2 style="font-size:1.05rem;margin-bottom:.4rem">Nenhuma vaga encontrada</h2>
            <p class="text-muted" style="font-size:.88rem">Tente outros filtros ou palavras-chave.</p>
            <a href="<?= APP_URL ?>/vagas" class="btn btn-outline btn-sm mt-3" style="display:inline-flex">Limpar filtros</a>
        </div>
        <?php else: ?>
        <div class="grid grid-auto">
            <?php foreach ($vagas as $vaga):
                $pct = $vaga['compatibilidade'] ?? null;
                $cls = $pct !== null ? ($pct >= 70 ? 'compat-high' : ($pct >= 40 ? 'compat-mid' : 'compat-low')) : '';
            ?>
            <article class="vaga-card" aria-label="<?= htmlspecialchars($vaga['titulo']) ?>">
                <?php if ($pct !== null): ?>
                <div class="compat-block" style="padding:.4rem .55rem">
                    <div class="compat-header">
                        <span class="compat-pct" style="font-size:.88rem"><?= $pct ?>%</span>
                        <span class="compat-label"><?= $pct >= 70 ? 'Compatível' : ($pct >= 40 ? 'Parcial' : 'Baixa compatibilidade') ?></span>
                    </div>
                    <div class="compat-bar"><div class="compat-fill <?= $cls ?>" style="width:<?= $pct ?>%"></div></div>
                </div>
                <?php endif; ?>

                <div class="vaga-card-top <?= $pct !== null ? '' : '' ?>">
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
                    <?php if (!empty($vaga['salario_min'])): ?>
                    <span class="vaga-meta-item">
                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                        R$ <?= number_format($vaga['salario_min'], 0, ',', '.') ?>+
                    </span>
                    <?php endif; ?>
                    <?php if (!empty($vaga['tipo'])): ?>
                    <span class="vaga-meta-item">
                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        <?= htmlspecialchars(str_replace('_', ' ', explode(',', $vaga['tipo'])[0])) ?>
                    </span>
                    <?php endif; ?>
                </div>

                <div style="margin-top:auto;padding-top:.4rem">
                    <a href="<?= APP_URL ?>/vagas/<?= $vaga['id'] ?>" class="btn btn-outline btn-sm w-full">Ver vaga</a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>

        <?php
        $totalPaginas = (int) ceil($total / $porPagina);
        if ($totalPaginas > 1):
            $queryBase = http_build_query(array_merge($filtros, []));
        ?>
        <div class="pagination mt-4" aria-label="Paginação">
            <?php if ($pagina > 1): ?>
            <a href="<?= APP_URL ?>/vagas?<?= $queryBase ?>&pagina=<?= $pagina - 1 ?>" class="page-btn" aria-label="Página anterior">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="15 18 9 12 15 6"/></svg>
            </a>
            <?php endif; ?>
            <?php for ($p = 1; $p <= $totalPaginas; $p++): ?>
            <a href="<?= APP_URL ?>/vagas?<?= $queryBase ?>&pagina=<?= $p ?>" class="page-btn <?= $p === $pagina ? 'active' : '' ?>" aria-label="Página <?= $p ?>" <?= $p === $pagina ? 'aria-current="page"' : '' ?>><?= $p ?></a>
            <?php endfor; ?>
            <?php if ($pagina < $totalPaginas): ?>
            <a href="<?= APP_URL ?>/vagas?<?= $queryBase ?>&pagina=<?= $pagina + 1 ?>" class="page-btn" aria-label="Próxima página">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
            </a>
            <?php endif; ?>
        </div>
        <?php endif; ?>
        <?php endif; ?>
    </section>
</div>
</div>
</main>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
