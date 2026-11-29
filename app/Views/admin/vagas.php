<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<main class="page-content">
<div class="container">

    <div class="mb-4">
        <a href="<?= APP_URL ?>/admin" class="btn btn-ghost btn-sm">← Painel</a>
        <h1 style="font-size:1.4rem; margin-top:.5rem">📋 Gerenciar Vagas</h1>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Título</th><th>Empresa</th><th>Cidade</th><th>Área</th><th>Status</th><th>Publicação</th><th>Ações</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($vagas as $v): ?>
                    <tr>
                        <td>
                            <a href="<?= APP_URL ?>/vagas/<?= $v['id'] ?>" target="_blank" style="font-weight:600">
                                <?= htmlspecialchars($v['titulo']) ?>
                            </a>
                        </td>
                        <td><?= htmlspecialchars($v['empresa_nome']) ?></td>
                        <td><?= htmlspecialchars($v['cidade']) ?></td>
                        <td><?= htmlspecialchars($v['area_nome']) ?></td>
                        <td>
                            <?php $stMap = ['ativa'=>'badge-success','encerrada'=>'badge-gray','pausada'=>'badge-warning']; ?>
                            <span class="badge <?= $stMap[$v['status']] ?? 'badge-gray' ?>"><?= ucfirst($v['status']) ?></span>
                        </td>
                        <td style="font-size:.82rem"><?= date('d/m/Y', strtotime($v['criado_em'])) ?></td>
                        <td>
                            <form method="POST" action="<?= APP_URL ?>/admin/vagas/<?= $v['id'] ?>/excluir" style="display:inline">
                                <?= Session::csrfField() ?>
                                <button type="submit" class="btn btn-danger btn-sm"
                                    data-confirm="Excluir a vaga '<?= htmlspecialchars($v['titulo']) ?>'?">
                                    🗑️
                                </button>
                            </form>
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
