<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<main class="page-content">
<div class="container">

    <h1 class="mb-4">🛡️ Painel Administrativo</h1>

    <!-- Stats -->
    <div class="grid grid-4 gap-3 mb-4">
        <div class="stat-card">
            <div class="stat-number"><?= $stats['candidatos'] ?></div>
            <div class="stat-label">Candidatos</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= $stats['empresas'] ?></div>
            <div class="stat-label">Empresas aprovadas</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= $stats['vagas'] ?></div>
            <div class="stat-label">Vagas ativas</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?= $stats['usuarios'] ?></div>
            <div class="stat-label">Usuários total</div>
        </div>
    </div>

    <!-- Navegação admin -->
    <div class="grid grid-3 gap-3 mb-4">
        <a href="<?= APP_URL ?>/admin/empresas" class="card card-hover text-center" style="text-decoration:none; color:inherit">
            <div style="font-size:2rem; margin-bottom:.5rem">🏢</div>
            <h2 style="font-size:1rem; font-weight:600">Gerenciar Empresas</h2>
            <p class="text-muted" style="font-size:.85rem; margin:0">Aprovar e remover empresas</p>
        </a>
        <a href="<?= APP_URL ?>/admin/usuarios" class="card card-hover text-center" style="text-decoration:none; color:inherit">
            <div style="font-size:2rem; margin-bottom:.5rem">👥</div>
            <h2 style="font-size:1rem; font-weight:600">Gerenciar Usuários</h2>
            <p class="text-muted" style="font-size:.85rem; margin:0">Visualizar e remover usuários</p>
        </a>
        <a href="<?= APP_URL ?>/admin/vagas" class="card card-hover text-center" style="text-decoration:none; color:inherit">
            <div style="font-size:2rem; margin-bottom:.5rem">📋</div>
            <h2 style="font-size:1rem; font-weight:600">Gerenciar Vagas</h2>
            <p class="text-muted" style="font-size:.85rem; margin:0">Moderar vagas publicadas</p>
        </a>
    </div>

    <!-- Empresas pendentes -->
    <?php if (!empty($empresasPendentes)): ?>
    <div class="card">
        <div class="card-header flex-between">
            <h2 class="card-title">⏳ Empresas aguardando aprovação</h2>
            <span class="badge badge-warning"><?= count($empresasPendentes) ?></span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Empresa</th><th>Cidade</th><th>E-mail</th><th>Cadastro</th><th>Ação</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($empresasPendentes as $emp): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($emp['nome']) ?></strong></td>
                        <td><?= htmlspecialchars($emp['cidade']) ?></td>
                        <td><?= htmlspecialchars($emp['email']) ?></td>
                        <td style="font-size:.82rem"><?= date('d/m/Y', strtotime($emp['criado_em'])) ?></td>
                        <td>
                            <form method="POST" action="<?= APP_URL ?>/admin/empresas/<?= $emp['id'] ?>/aprovar" style="display:inline">
                                <?= Session::csrfField() ?>
                                <button type="submit" class="btn btn-success btn-sm">✅ Aprovar</button>
                            </form>
                            <form method="POST" action="<?= APP_URL ?>/admin/empresas/<?= $emp['id'] ?>/remover" style="display:inline">
                                <?= Session::csrfField() ?>
                                <button type="submit" class="btn btn-danger btn-sm"
                                    data-confirm="Remover esta empresa?">🗑️ Recusar</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php else: ?>
    <div class="alert alert-success">✅ Nenhuma empresa aguardando aprovação.</div>
    <?php endif; ?>

</div>
</main>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
