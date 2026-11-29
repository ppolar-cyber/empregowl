<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="auth-page">
<div class="auth-split">

    <div class="auth-split-visual" aria-hidden="true">
        <img src="<?= APP_URL ?>/assets/img/suindara.svg" alt="" class="auth-owl-big" loading="eager">
        <div class="auth-split-tagline">
            <strong>EmpregOWL</strong> conecta pessoas a oportunidades
            reais na sua região — de forma gratuita.
        </div>
    </div>

    <div class="auth-split-form">
        <div class="auth-card animate-fade">

            <div class="auth-logo">
                <a href="<?= APP_URL ?>/" style="display:inline-flex;align-items:center;gap:.5rem;color:var(--graphite);font-weight:800;font-size:1.15rem;letter-spacing:-.03em;text-decoration:none">
                    <svg style="width:30px;height:auto" viewBox="0 0 100 112" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path d="M50 104 C38 93 14 74 14 46 C14 31 24 21 35 23 C42 24 47 29 50 33 C53 29 58 24 65 23 C76 21 86 31 86 46 C86 74 62 93 50 104 Z" fill="#F2F5FA" stroke="#1B1F23" stroke-width="2.5" stroke-linejoin="round"/>
                        <path d="M50 33 L50 54" stroke="#1B1F23" stroke-width="1" opacity="0.12" stroke-linecap="round"/>
                        <circle cx="36" cy="45" r="4.5" fill="#1B1F23"/>
                        <circle cx="64" cy="45" r="4.5" fill="#1B1F23"/>
                        <path d="M47 53 L50 61 L53 53" fill="none" stroke="#1B1F23" stroke-width="1.5" stroke-linejoin="round" opacity="0.45"/>
                    </svg>
                    Emprego<span style="color:var(--azure)">OWL</span>
                </a>
            </div>

            <h1 class="auth-title">Bem-vindo de volta</h1>
            <p class="auth-sub">Entre na sua conta para continuar</p>

            <?php if (!empty($erros)): ?>
                <div class="alert alert-error" role="alert">
                    <?php foreach ($erros as $e): ?>
                        <p style="margin:0;line-height:1.5"><?= htmlspecialchars($e) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?= APP_URL ?>/login" data-once>
                <?= Session::csrfField() ?>

                <div class="form-group">
                    <label for="email" class="form-label">E-mail <span class="required">*</span></label>
                    <input type="email" id="email" name="email"
                        class="form-control <?= !empty($erros) ? 'is-invalid' : '' ?>"
                        value="<?= htmlspecialchars($email ?? '') ?>"
                        placeholder="seu@email.com" autocomplete="email" required>
                </div>

                <div class="form-group">
                    <label for="senha" class="form-label">Senha <span class="required">*</span></label>
                    <div style="position:relative">
                        <input type="password" id="senha" name="senha" class="form-control"
                            placeholder="Sua senha" autocomplete="current-password" required
                            style="padding-right:3rem">
                        <button type="button" data-toggle-password="senha"
                            style="position:absolute;right:.8rem;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--slate-light);display:flex;align-items:center"
                            aria-label="Mostrar ou ocultar senha">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-block btn-lg mt-2">Entrar</button>
            </form>

            <div class="auth-divider">ou</div>
            <a href="<?= APP_URL ?>/cadastro" class="btn btn-outline btn-block">Criar conta gratuita</a>

            <div class="auth-footer">É empresa? <a href="<?= APP_URL ?>/cadastro/empresa">Cadastrar empresa</a></div>
        </div>
    </div>
</div>
</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
