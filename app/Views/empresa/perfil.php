<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<?php
$ufs = ['AC','AL','AP','AM','BA','CE','DF','ES','GO','MA','MT','MS',
        'MG','PA','PB','PR','PE','PI','RJ','RN','RS','RO','RR','SC','SP','SE','TO'];
$fotoUrl = !empty($empresa['foto'])
    ? APP_URL . '/assets/uploads/avatars/' . htmlspecialchars($empresa['foto'])
    : null;
$inicial = mb_strtoupper(mb_substr($empresa['nome'], 0, 1));
?>

<style>
.perfil-hero { background: linear-gradient(135deg,#057642 0%,#02472a 100%); padding:2.5rem 0 5rem; }
.perfil-card-wrap { margin-top:-4rem; padding-bottom:3rem; }
.perfil-avatar-wrap { position:relative; display:inline-block; }
.perfil-avatar { width:120px;height:120px;border-radius:var(--radius);border:4px solid #fff;
    box-shadow:0 4px 20px rgba(0,0,0,.18);object-fit:cover;display:block;background:var(--primary-light); }
.perfil-avatar-placeholder { width:120px;height:120px;border-radius:var(--radius);border:4px solid #fff;
    box-shadow:0 4px 20px rgba(0,0,0,.18);background:linear-gradient(135deg,#057642,#0a66c2);
    display:flex;align-items:center;justify-content:center;font-size:2.8rem;font-weight:800;color:#fff; }
.perfil-avatar-btn { position:absolute;bottom:4px;right:4px;width:32px;height:32px;border-radius:50%;
    background:var(--secondary);color:#fff;border:2px solid #fff;cursor:pointer;
    display:flex;align-items:center;justify-content:center;font-size:.85rem;
    box-shadow:0 2px 8px rgba(0,0,0,.2);transition:background var(--transition); }
.perfil-avatar-btn:hover { background:#045c33; }
#foto-input { display:none; }
.perfil-tabs { display:flex;gap:0;border-bottom:2px solid var(--border);margin-bottom:1.5rem;overflow-x:auto; }
.perfil-tab { padding:.7rem 1.25rem;font-size:.9rem;font-weight:600;color:var(--text-muted);
    cursor:pointer;border:none;background:none;white-space:nowrap;
    border-bottom:2px solid transparent;margin-bottom:-2px;transition:color var(--transition); }
.perfil-tab:hover { color:var(--secondary); }
.perfil-tab.active { color:var(--secondary);border-bottom-color:var(--secondary); }
.perfil-tab-panel { display:none; }
.perfil-tab-panel.active { display:block;animation:fadeIn .25s ease; }
</style>

<div class="perfil-hero"></div>

<main>
<div class="container perfil-card-wrap">
<div class="page-layout" style="grid-template-columns:280px 1fr;gap:1.5rem;align-items:start">

    <!-- ── COLUNA ESQUERDA ───────────────────────────────────── -->
    <aside>
        <div class="card" style="text-align:center;padding:1.75rem 1.25rem">

            <!-- Logo / foto -->
            <form id="form-foto" method="POST"
                  action="<?= APP_URL ?>/empresa/perfil/foto"
                  enctype="multipart/form-data">
                <?= Session::csrfField() ?>
                <input type="file" id="foto-input" name="foto"
                       accept="image/jpeg,image/png,image/webp">
                <div class="perfil-avatar-wrap" style="display:inline-block">
                    <?php if ($fotoUrl): ?>
                        <img src="<?= $fotoUrl ?>" alt="Logo de <?= htmlspecialchars($empresa['nome']) ?>"
                             class="perfil-avatar" id="foto-preview">
                    <?php else: ?>
                        <div class="perfil-avatar-placeholder" id="foto-preview-placeholder">
                            <?= $inicial ?>
                        </div>
                        <img src="" alt="" class="perfil-avatar" id="foto-preview" style="display:none">
                    <?php endif; ?>
                    <button type="button" class="perfil-avatar-btn"
                            onclick="document.getElementById('foto-input').click()"
                            title="Trocar logo" aria-label="Alterar logo da empresa">
                        📷
                    </button>
                </div>
            </form>

            <h1 style="font-size:1.2rem;margin:.85rem 0 .2rem">
                <?= htmlspecialchars($empresa['nome']) ?>
            </h1>

            <?php if ($empresa['aprovada']): ?>
            <span class="badge badge-success" style="margin-bottom:.5rem">✅ Aprovada</span>
            <?php else: ?>
            <span class="badge badge-warning" style="margin-bottom:.5rem">⏳ Aguardando aprovação</span>
            <?php endif; ?>

            <p class="text-muted" style="font-size:.88rem">
                <?= htmlspecialchars($empresa['email']) ?>
            </p>

            <?php if (!empty($empresa['cidade'])): ?>
            <p class="text-muted" style="font-size:.82rem;margin-top:.3rem">
                📍 <?= htmlspecialchars($empresa['cidade']) ?>
                <?= !empty($empresa['estado']) ? ', '.$empresa['estado'] : '' ?>
            </p>
            <?php endif; ?>
            <?php if (!empty($empresa['telefone'])): ?>
            <p class="text-muted" style="font-size:.82rem;margin-top:.2rem">
                📞 <?= htmlspecialchars($empresa['telefone']) ?>
            </p>
            <?php endif; ?>
            <?php if (!empty($empresa['website'])): ?>
            <a href="<?= htmlspecialchars($empresa['website']) ?>" target="_blank" rel="noopener"
               class="btn btn-ghost btn-sm mt-2" style="width:100%">
                🌐 Website
            </a>
            <?php endif; ?>

            <div class="divider mt-3 mb-2"></div>

            <?php if (!empty($empresa['area_atuacao'])): ?>
            <span class="badge badge-primary"><?= htmlspecialchars($empresa['area_atuacao']) ?></span>
            <?php endif; ?>
            <?php if (!empty($empresa['porte'])): ?>
            <?php $porteMap = ['mei'=>'MEI','pequena'=>'Pequena empresa','media'=>'Média empresa','grande'=>'Grande empresa']; ?>
            <span class="badge badge-gray mt-1"><?= $porteMap[$empresa['porte']] ?? '' ?></span>
            <?php endif; ?>
            <?php if (!empty($empresa['fundacao'])): ?>
            <p class="text-muted" style="font-size:.78rem;margin-top:.5rem">
                📅 Fundada em <?= $empresa['fundacao'] ?>
            </p>
            <?php endif; ?>

        </div>
    </aside>

    <!-- ── COLUNA DIREITA ────────────────────────────────────── -->
    <div>
        <div class="perfil-tabs" role="tablist">
            <button class="perfil-tab active" role="tab" data-tab="sobre" aria-selected="true">🏢 Sobre</button>
            <button class="perfil-tab" role="tab" data-tab="dados" aria-selected="false">📋 Dados</button>
        </div>

        <!-- ABA SOBRE -->
        <div class="perfil-tab-panel active" id="tab-sobre">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Sobre a empresa</h2>
                </div>
                <form method="POST" action="<?= APP_URL ?>/empresa/perfil/sobre" data-once>
                    <?= Session::csrfField() ?>
                    <div class="form-group">
                        <label for="descricao" class="form-label">Descrição</label>
                        <textarea id="descricao" name="descricao" class="form-control" rows="6"
                            placeholder="Conte sobre a empresa, sua missão, produtos ou serviços, cultura e diferenciais..."><?= htmlspecialchars($empresa['descricao'] ?? '') ?></textarea>
                        <span class="form-hint">Candidatos verão essa descrição ao visualizar suas vagas.</span>
                    </div>
                    <div class="grid grid-2 gap-2">
                        <div class="form-group">
                            <label for="area_atuacao" class="form-label">Área de atuação</label>
                            <input type="text" id="area_atuacao" name="area_atuacao" class="form-control"
                                   value="<?= htmlspecialchars($empresa['area_atuacao'] ?? '') ?>"
                                   placeholder="Ex: Varejo, Tecnologia, Indústria...">
                        </div>
                        <div class="form-group">
                            <label for="porte" class="form-label">Porte da empresa</label>
                            <select id="porte" name="porte" class="form-control form-select">
                                <option value="">Selecione...</option>
                                <option value="mei"     <?= ($empresa['porte']??'') === 'mei'     ? 'selected':'' ?>>MEI</option>
                                <option value="pequena" <?= ($empresa['porte']??'') === 'pequena' ? 'selected':'' ?>>Pequena empresa</option>
                                <option value="media"   <?= ($empresa['porte']??'') === 'media'   ? 'selected':'' ?>>Média empresa</option>
                                <option value="grande"  <?= ($empresa['porte']??'') === 'grande'  ? 'selected':'' ?>>Grande empresa</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="website" class="form-label">Website</label>
                            <input type="url" id="website" name="website" class="form-control"
                                   value="<?= htmlspecialchars($empresa['website'] ?? '') ?>"
                                   placeholder="https://suaempresa.com.br">
                        </div>
                        <div class="form-group">
                            <label for="fundacao" class="form-label">Ano de fundação</label>
                            <input type="number" id="fundacao" name="fundacao" class="form-control"
                                   min="1900" max="<?= date('Y') ?>"
                                   value="<?= htmlspecialchars($empresa['fundacao'] ?? '') ?>"
                                   placeholder="Ex: 2010">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success">💾 Salvar</button>
                </form>
            </div>
        </div>

        <!-- ABA DADOS -->
        <div class="perfil-tab-panel" id="tab-dados">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Dados cadastrais</h2>
                </div>
                <form method="POST" action="<?= APP_URL ?>/empresa/perfil/dados" data-once>
                    <?= Session::csrfField() ?>
                    <div class="grid grid-2 gap-2">
                        <div class="form-group">
                            <label for="nome" class="form-label">Nome da empresa <span class="required">*</span></label>
                            <input type="text" id="nome" name="nome" class="form-control"
                                   value="<?= htmlspecialchars($empresa['nome']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="cnpj" class="form-label">CNPJ</label>
                            <input type="text" id="cnpj" name="cnpj" class="form-control"
                                   value="<?= htmlspecialchars($empresa['cnpj'] ?? '') ?>"
                                   placeholder="00.000.000/0001-00">
                        </div>
                        <div class="form-group">
                            <label for="telefone" class="form-label">Telefone</label>
                            <input type="tel" id="telefone" name="telefone" class="form-control"
                                   value="<?= htmlspecialchars($empresa['telefone'] ?? '') ?>"
                                   placeholder="(00) 0000-0000">
                        </div>
                        <div class="form-group">
                            <label class="form-label">E-mail de acesso</label>
                            <input type="email" class="form-control"
                                   value="<?= htmlspecialchars($empresa['email']) ?>" disabled>
                            <span class="form-hint">Não pode ser alterado.</span>
                        </div>
                        <div class="form-group">
                            <label for="cidade" class="form-label">Cidade</label>
                            <input type="text" id="cidade" name="cidade" class="form-control"
                                   value="<?= htmlspecialchars($empresa['cidade']) ?>">
                        </div>
                        <div class="form-group">
                            <label for="estado" class="form-label">Estado</label>
                            <select id="estado" name="estado" class="form-control form-select">
                                <option value="">UF</option>
                                <?php foreach ($ufs as $uf): ?>
                                <option value="<?= $uf ?>"
                                    <?= ($empresa['estado']??'') === $uf ? 'selected':'' ?>>
                                    <?= $uf ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success">💾 Salvar dados</button>
                </form>
            </div>
        </div>

    </div>
</div>
</div>
</main>

<script>
document.querySelectorAll('.perfil-tab').forEach(tab => {
    tab.addEventListener('click', function () {
        document.querySelectorAll('.perfil-tab').forEach(t => {
            t.classList.remove('active'); t.setAttribute('aria-selected','false');
        });
        document.querySelectorAll('.perfil-tab-panel').forEach(p => p.classList.remove('active'));
        this.classList.add('active');
        this.setAttribute('aria-selected','true');
        document.getElementById('tab-' + this.dataset.tab).classList.add('active');
    });
});

document.getElementById('foto-input').addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;
    if (file.size > 2 * 1024 * 1024) { alert('Máximo 2MB.'); this.value=''; return; }
    const reader = new FileReader();
    reader.onload = e => {
        const preview = document.getElementById('foto-preview');
        const ph = document.getElementById('foto-preview-placeholder');
        preview.src = e.target.result;
        preview.style.display = 'block';
        if (ph) ph.style.display = 'none';
    };
    reader.readAsDataURL(file);
    document.getElementById('form-foto').submit();
});
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
