<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<main class="page-content">
<div class="container">

    <div class="mb-4">
        <a href="<?= APP_URL ?>/admin" class="btn btn-ghost btn-sm">← Painel</a>
        <h1 style="font-size:1.4rem; margin-top:.5rem">👥 Gerenciar Usuários</h1>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>Nome</th><th>E-mail</th><th>Tipo</th><th>Status</th><th>Cadastro</th><th>Ações</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($usuarios as $u): ?>
                    <tr>
                        <td><?= htmlspecialchars($u['nome'] ?? '—') ?></td>
                        <td style="font-size:.85rem"><?= htmlspecialchars($u['email']) ?></td>
                        <td>
                            <?php $tipoCls = ['candidato'=>'badge-primary','empresa'=>'badge-dark','admin'=>'badge-danger'];?>
                            <span class="badge <?= $tipoCls[$u['tipo']] ?? 'badge-gray' ?>">
                                <?= ucfirst($u['tipo']) ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($u['ativo']): ?>
                                <span class="badge badge-success">Ativo</span>
                            <?php else: ?>
                                <span class="badge badge-gray">Inativo</span>
                            <?php endif; ?>
                        </td>
                        <td style="font-size:.82rem"><?= date('d/m/Y', strtotime($u['criado_em'])) ?></td>
                        <td>
                            <?php if ($u['id'] !== Session::getId() && $u['tipo'] !== 'admin'): ?>
                            <form method="POST" action="<?= APP_URL ?>/admin/usuarios/<?= $u['id'] ?>/remover" style="display:inline">
                                <?= Session::csrfField() ?>
                                <button type="submit" class="btn btn-danger btn-sm"
                                    data-confirm="Remover o usuário '<?= htmlspecialchars($u['email']) ?>'?">
                                    🗑️
                                </button>
                            </form>
                            <?php else: ?>
                            <span class="text-muted" style="font-size:.8rem">—</span>
                            <?php endif; ?>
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
