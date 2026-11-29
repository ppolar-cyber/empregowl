<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<main class="page-content">
<div class="container">
<div class="page-layout">

    <div>
        <nav aria-label="Localização" style="font-size:.82rem;margin-bottom:1.25rem;color:var(--text-muted);display:flex;align-items:center;gap:.35rem">
            <a href="<?= APP_URL ?>/vagas" style="color:var(--text-muted)">Vagas</a>
            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><polyline points="9 18 15 12 9 6"/></svg>
            <span style="color:var(--text)"><?= htmlspecialchars($vaga['titulo']) ?></span>
        </nav>

        <div class="card mb-3">
            <div style="display:flex;gap:1.2rem;align-items:flex-start">
                <div class="vaga-logo" style="width:64px;height:64px;font-size:1.6rem;border-radius:var(--r-md)"><?= mb_strtoupper(mb_substr($vaga['empresa_nome'], 0, 1)) ?></div>
                <div style="flex:1;min-width:0">
                    <h1 style="font-size:1.5rem;margin-bottom:.25rem;letter-spacing:-.025em"><?= htmlspecialchars($vaga['titulo']) ?></h1>
                    <p style="font-size:.95rem;color:var(--text-muted);margin-bottom:.85rem;font-weight:500"><?= htmlspecialchars($vaga['empresa_nome']) ?></p>
                    <div class="vaga-meta">
                        <span class="vaga-meta-item"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg><?= htmlspecialchars($vaga['cidade']) ?><?= $vaga['estado'] ? ', ' . $vaga['estado'] : '' ?></span>
                        <span class="vaga-meta-item"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-4 0v2"/></svg><?= htmlspecialchars($vaga['area_nome']) ?></span>
                        <?php if ($vaga['salario_min']): ?>
                        <span class="vaga-meta-item"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>R$ <?= number_format($vaga['salario_min'], 0, ',', '.') ?><?= $vaga['salario_max'] ? '– R$ ' . number_format($vaga['salario_max'], 0, ',', '.') : '+' ?></span>
                        <?php endif; ?>
                        <?php if ($vaga['carga_horaria']): ?>
                        <span class="vaga-meta-item"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg><?= htmlspecialchars($vaga['carga_horaria']) ?></span>
                        <?php endif; ?>
                        <?php if ($vaga['quantidade_vagas'] > 1): ?>
                        <span class="vaga-meta-item"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/></svg><?= $vaga['quantidade_vagas'] ?> vagas</span>
                        <?php endif; ?>
                        <?php if ($vaga['data_limite']): ?>
                        <span class="vaga-meta-item"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>Até <?= date('d/m/Y', strtotime($vaga['data_limite'])) ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php if ($vaga['tipo']): ?>
            <div class="tag-wrap mt-3">
                <?php foreach (explode(',', $vaga['tipo']) as $t): ?>
                <span class="tag"><?= htmlspecialchars(ucfirst(str_replace('_', ' ', trim($t)))) ?></span>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

        <div class="card mb-3">
            <div class="card-header"><h2 class="card-title">Sobre a vaga</h2></div>
            <div style="line-height:1.75;color:var(--text)"><?= nl2br(htmlspecialchars($vaga['descricao'])) ?></div>
        </div>

        <?php if ($vaga['beneficios']): ?>
        <div class="card mb-3">
            <div class="card-header"><h2 class="card-title">Benefícios</h2></div>
            <p style="line-height:1.75"><?= nl2br(htmlspecialchars($vaga['beneficios'])) ?></p>
        </div>
        <?php endif; ?>

        <div class="card mb-3">
            <div class="card-header"><h2 class="card-title">Requisitos</h2></div>
            <?php
            $escMap = ['fund_completo'=>'Ensino Fundamental','medio_completo'=>'Ensino Médio','tecnico'=>'Curso Técnico','superior'=>'Ensino Superior','pos_graduacao'=>'Pós-graduação'];
            $requisitos = [];
            if ($vaga['escolaridade_exigida']) { $requisitos[] = 'Escolaridade: ' . ($escMap[explode(',', $vaga['escolaridade_exigida'])[0]] ?? $vaga['escolaridade_exigida']); }
            if ($vaga['experiencia_exigida']) $requisitos[] = 'Experiência profissional exigida';
            if ($vaga['cnh_exigida']) $requisitos[] = 'CNH categoria ' . htmlspecialchars($vaga['cnh_exigida']);
            if ($vaga['veiculo_exigido']) $requisitos[] = 'Veículo próprio exigido';
            if (empty($requisitos)): ?>
            <p class="text-muted" style="font-size:.9rem">Nenhum requisito específico listado.</p>
            <?php else: ?>
            <ul style="display:flex;flex-direction:column;gap:.5rem">
                <?php foreach ($requisitos as $r): ?>
                <li style="display:flex;gap:.55rem;align-items:center;font-size:.9rem">
                    <span style="width:26px;height:26px;border-radius:50%;background:var(--azure-light);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="var(--azure)" stroke-width="2.5" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                    </span>
                    <?= htmlspecialchars($r) ?>
                </li>
                <?php endforeach; ?>
            </ul>
            <?php endif; ?>
        </div>
    </div>

    <aside class="sidebar">
        <?php if ($compat): ?>
        <div class="card mb-3">
            <h2 class="card-title mb-3" style="font-size:.92rem">Sua compatibilidade</h2>
            <?php
            $pct = $compat['pct'];
            $cls = $pct >= 70 ? 'compat-high' : ($pct >= 40 ? 'compat-mid' : 'compat-low');
            $clr = $pct >= 70 ? 'var(--azure)' : ($pct >= 40 ? 'var(--azure)' : 'var(--slate)');
            ?>
            <div style="text-align:center;margin:.25rem 0 .85rem">
                <span style="font-size:2.8rem;font-weight:800;color:<?= $clr ?>;letter-spacing:-.04em;line-height:1" data-count="<?= $pct ?>" data-suffix="%" data-duration="1100">0%</span>
            </div>
            <div class="compat-bar" style="height:7px;margin-bottom:1rem">
                <div class="compat-fill <?= $cls ?>" style="width:<?= $pct ?>%"></div>
            </div>
            <ul style="display:flex;flex-direction:column;gap:.4rem">
                <?php foreach ($compat['detalhes'] as $req): ?>
                <li style="display:flex;gap:.4rem;align-items:center;font-size:.82rem;color:<?= $req['ok'] ? 'var(--text)' : 'var(--text-light)' ?>;font-weight:500">
                    <?php if ($req['ok']): ?>
                    <span style="width:18px;height:18px;border-radius:50%;background:var(--azure-light);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="var(--azure)" stroke-width="2.5" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                    </span>
                    <?php else: ?>
                    <span style="width:18px;height:18px;border-radius:50%;background:var(--hairline-soft);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="var(--slate-light)" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/></svg>
                    </span>
                    <?php endif; ?>
                    <?= htmlspecialchars($req['label']) ?>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <div class="card mb-3">
            <?php if (!Session::isLoggedIn()): ?>
                <p class="text-muted mb-2" style="font-size:.875rem">Entre na sua conta para se candidatar a esta vaga.</p>
                <a href="<?= APP_URL ?>/login" class="btn btn-primary btn-block btn-lg">Entrar e candidatar</a>
            <?php elseif (Session::getTipo() !== 'candidato'): ?>
                <p class="text-muted" style="font-size:.875rem">Apenas candidatos podem se candidatar a vagas.</p>
            <?php elseif ($jaCandidatou): ?>
                <div style="text-align:center;padding:.35rem 0">
                    <div style="width:44px;height:44px;border-radius:50%;background:var(--success-bg);display:flex;align-items:center;justify-content:center;margin:0 auto .6rem">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--success)" stroke-width="2.5" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                    </div>
                    <p style="font-weight:700;color:var(--success);margin:0">Candidatura enviada</p>
                    <p class="text-muted" style="font-size:.8rem;margin-top:.25rem">Seu perfil foi enviado para a empresa.</p>
                </div>
            <?php else: ?>
                <form method="POST" action="<?= APP_URL ?>/vagas/<?= $vaga['id'] ?>/candidatar" data-once>
                    <?= Session::csrfField() ?>
                    <button type="submit" class="btn btn-primary btn-block btn-lg">Candidatar-me</button>
                </form>
                <p style="font-size:.75rem;color:var(--text-muted);margin-top:.5rem;text-align:center">Seu perfil será enviado diretamente para a empresa.</p>
            <?php endif; ?>
            <?php if (Session::isLoggedIn() && Session::getTipo() === 'candidato'): ?>
            <button type="button" class="btn btn-outline btn-block mt-2 btn-favorito <?= $ehFavorito ? 'btn-favorito--ativo' : '' ?>"
                data-vaga-id="<?= $vaga['id'] ?>" data-url="<?= APP_URL ?>/candidato/favorito/toggle"
                aria-label="<?= $ehFavorito ? 'Remover dos salvos' : 'Salvar vaga' ?>">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="<?= $ehFavorito ? 'currentColor' : 'none' ?>" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/></svg>
                <?= $ehFavorito ? 'Vaga salva' : 'Salvar vaga' ?>
            </button>
            <?php endif; ?>
        </div>

        <div class="card">
            <h2 class="card-title mb-2" style="font-size:.88rem">Sobre a empresa</h2>
            <strong style="font-size:.92rem"><?= htmlspecialchars($vaga['empresa_nome']) ?></strong>
            <p class="text-muted" style="font-size:.8rem;margin-top:.25rem;display:flex;align-items:center;gap:.25rem">
                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                <?= htmlspecialchars($vaga['empresa_cidade']) ?>
            </p>
            <div class="divider" style="margin:.65rem 0"></div>
            <p style="font-size:.78rem;color:var(--text-muted);display:flex;align-items:center;gap:.3rem">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                <span data-count="<?= $vaga['visualizacoes'] ?>" data-suffix=" visualizações" data-duration="800"><?= $vaga['visualizacoes'] ?> visualizações</span>
            </p>
        </div>
    </aside>
</div>
</div>
</main>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
