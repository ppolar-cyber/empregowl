<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<main class="page-content">
<div class="container">

    <div class="flex-between mb-4">
        <div>
            <a href="<?= APP_URL ?>/admin" class="btn btn-ghost btn-sm">← Painel</a>
            <h1 style="font-size:1.4rem; margin-top:.5rem">🏢 Gerenciar Empresas</h1>
        </div>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Empresa</th><th>Cidade</th><th>E-mail</th><th>Vagas</th><th>Status</th><th>Cadastro</th><th>Ações</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($empresas as $emp): ?>
                    <tr>
                        <td>
                            <strong><?= htmlspecialchars($emp['nome']) ?></strong>
                            <?php if ($emp['cnpj']): ?>
                            <br><span style="font-size:.75rem; color:var(--text-muted)">CNPJ: <?= htmlspecialchars($emp['cnpj']) ?></span>
                            <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($emp['cidade']) ?></td>
                        <td style="font-size:.85rem"><?= htmlspecialchars($emp['email']) ?></td>
                        <td><?= $emp['total_vagas'] ?></td>
                        <td>
                            <?php if ($emp['aprovada']): ?>
                                <span class="badge badge-success">● Aprovada</span>
                            <?php else: ?>
                                <span class="badge badge-warning">⏳ Pendente</span>
                            <?php endif; ?>
                        </td>
                        <td style="font-size:.82rem"><?= date('d/m/Y', strtotime($emp['criado_em'])) ?></td>
                        <td>
                            <div style="display:flex; gap:.4rem; flex-wrap:wrap">
                                <?php if (!$emp['aprovada']): ?>
                                <form method="POST" action="<?= APP_URL ?>/admin/empresas/<?= $emp['id'] ?>/aprovar" style="display:inline">
                                    <?= Session::csrfField() ?>
                                    <button type="submit" class="btn btn-success btn-sm">✅ Aprovar</button>
                                </form>
                                <?php endif; ?>
                                <form method="POST" action="<?= APP_URL ?>/admin/empresas/<?= $emp['id'] ?>/remover" style="display:inline">
                                    <?= Session::csrfField() ?>
                                    <button type="submit" class="btn btn-danger btn-sm"
                                        data-confirm="Remover empresa '<?= htmlspecialchars($emp['nome']) ?>' e todos os seus dados?">
                                        🗑️
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</div>
</main>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
