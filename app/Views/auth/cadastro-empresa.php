<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="auth-page" style="background:var(--bg)">

    <header style="background:#fff; border-bottom:1px solid var(--border); padding:.9rem 0;">
        <div class="container flex-between">
            <a href="<?= APP_URL ?>/" class="navbar-brand">💼 Conecta<span style="color:var(--text)">Emprego</span></a>
            <a href="<?= APP_URL ?>/login" class="btn btn-ghost btn-sm">Já tenho conta</a>
        </div>
    </header>

    <div class="auth-wrap" style="padding:2rem 1rem">
        <div class="auth-card animate-fade" style="max-width:560px">

            <div class="text-center mb-1">
                <span style="font-size:2rem" aria-hidden="true">🏢</span>
            </div>
            <h1 class="auth-title">Cadastrar empresa</h1>
            <p class="auth-sub">Preencha os dados da sua empresa para começar a publicar vagas.</p>

            <?php if (!empty($erros)): ?>
                <div class="alert alert-error" role="alert">
                    <?php foreach ($erros as $e): ?>
                        <p style="margin:0">❌ <?= htmlspecialchars($e) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?= APP_URL ?>/cadastro/empresa" data-once>
                <?= Session::csrfField() ?>

                <!-- Nome e área -->
                <div class="grid grid-2 gap-2">
                    <div class="form-group">
                        <label for="nome" class="form-label">Nome da empresa <span class="required">*</span></label>
                        <input type="text" id="nome" name="nome"
                            class="form-control"
                            value="<?= htmlspecialchars($dados['nome'] ?? '') ?>"
                            placeholder="Razão social ou nome fantasia" required>
                    </div>
                    <div class="form-group">
                        <label for="area_atuacao" class="form-label">Área de atuação</label>
                        <input type="text" id="area_atuacao" name="area_atuacao"
                            class="form-control"
                            value="<?= htmlspecialchars($dados['area_atuacao'] ?? '') ?>"
                            placeholder="Ex: Comércio, Indústria, TI">
                    </div>
                </div>

                <!-- Cidade e estado -->
                <div class="grid grid-2 gap-2">
                    <div class="form-group">
                        <label for="cidade" class="form-label">Cidade <span class="required">*</span></label>
                        <input type="text" id="cidade" name="cidade"
                            class="form-control"
                            value="<?= htmlspecialchars($dados['cidade'] ?? '') ?>"
                            placeholder="Cidade" required>
                    </div>
                    <div class="form-group">
                        <label for="estado" class="form-label">Estado</label>
                        <select id="estado" name="estado" class="form-control form-select">
                            <option value="">UF</option>
                            <?php
                            $ufs = ['AC','AL','AP','AM','BA','CE','DF','ES','GO','MA','MT','MS','MG','PA','PB','PR','PE','PI','RJ','RN','RS','RO','RR','SC','SP','SE','TO'];
                            foreach ($ufs as $uf): ?>
                                <option value="<?= $uf ?>" <?= ($dados['estado'] ?? '') === $uf ? 'selected' : '' ?>><?= $uf ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- Telefone e CNPJ -->
                <div class="grid grid-2 gap-2">
                    <div class="form-group">
                        <label for="telefone" class="form-label">Telefone</label>
                        <input type="tel" id="telefone" name="telefone"
                            class="form-control"
                            value="<?= htmlspecialchars($dados['telefone'] ?? '') ?>"
                            placeholder="(00) 00000-0000">
                    </div>
                    <div class="form-group">
                        <label for="cnpj" class="form-label">CNPJ <span class="text-muted" style="font-weight:400">(opcional)</span></label>
                        <input type="text" id="cnpj" name="cnpj"
                            class="form-control"
                            value="<?= htmlspecialchars($dados['cnpj'] ?? '') ?>"
                            placeholder="00.000.000/0001-00"
                            maxlength="18">
                    </div>
                </div>

                <!-- Descrição -->
                <div class="form-group">
                    <label for="descricao" class="form-label">Descrição da empresa</label>
                    <textarea id="descricao" name="descricao" class="form-control" rows="3"
                        placeholder="Conte um pouco sobre sua empresa, produtos ou serviços..."><?= htmlspecialchars($dados['descricao'] ?? '') ?></textarea>
                </div>

                <div class="divider"></div>

                <!-- Acesso -->
                <div class="form-group">
                    <label for="email" class="form-label">E-mail de acesso <span class="required">*</span></label>
                    <input type="email" id="email" name="email"
                        class="form-control"
                        value="<?= htmlspecialchars($dados['email'] ?? '') ?>"
                        placeholder="contato@suaempresa.com.br"
                        autocomplete="email" required>
                </div>

                <div class="grid grid-2 gap-2">
                    <div class="form-group">
                        <label for="senha" class="form-label">Senha <span class="required">*</span></label>
                        <div style="position:relative">
                            <input type="password" id="senha" name="senha"
                                class="form-control"
                                placeholder="Mínimo 8 caracteres"
                                autocomplete="new-password" required
                                style="padding-right:2.8rem">
                            <button type="button" data-toggle-password="senha"
                                style="position:absolute;right:.7rem;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;font-size:1rem"
                                aria-label="Mostrar senha">👁️</button>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="confirmar" class="form-label">Confirmar senha <span class="required">*</span></label>
                        <input type="password" id="confirmar" name="confirmar"
                            class="form-control"
                            placeholder="Repita a senha"
                            autocomplete="new-password" required>
                    </div>
                </div>

                <div class="alert alert-info" style="font-size:.85rem">
                    ℹ️ Após o cadastro, sua conta passará por uma breve análise antes de poder publicar vagas.
                </div>

                <button type="submit" class="btn btn-primary btn-block btn-lg">
                    Cadastrar empresa
                </button>
            </form>

            <div class="auth-footer">
                Já tem conta? <a href="<?= APP_URL ?>/login">Entrar</a>
                &nbsp;·&nbsp;
                É candidato? <a href="<?= APP_URL ?>/cadastro/candidato">Criar perfil</a>
            </div>

        </div>
    </div>

</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
