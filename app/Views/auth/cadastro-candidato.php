<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="auth-page">
<div class="auth-split">

    <div class="auth-split-visual" aria-hidden="true">
        <img src="<?= APP_URL ?>/assets/img/suindara.svg" alt="" class="auth-owl-big" loading="eager">
        <div class="auth-split-tagline">
            Crie seu perfil em minutos e comece a receber
            vagas <strong>compatíveis com você</strong> — 100% grátis.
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

            <h1 class="auth-title">Criar conta de candidato</h1>
            <p class="auth-sub">Rápido e gratuito. Depois completamos seu perfil passo a passo.</p>

            <?php if (!empty($erros)): ?>
                <div class="alert alert-error" role="alert">
                    <?php foreach ($erros as $e): ?>
                        <p style="margin:0;line-height:1.5"><?= htmlspecialchars($e) ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?= APP_URL ?>/cadastro/candidato" data-once>
                <?= Session::csrfField() ?>

                <div class="form-group">
                    <label for="nome" class="form-label">Nome completo <span class="required">*</span></label>
                    <input type="text" id="nome" name="nome" class="form-control"
                        value="<?= htmlspecialchars($dados['nome'] ?? '') ?>"
                        placeholder="Como você se chama?" autocomplete="given-name" required>
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">E-mail <span class="required">*</span></label>
                    <input type="email" id="email" name="email" class="form-control"
                        value="<?= htmlspecialchars($dados['email'] ?? '') ?>"
                        placeholder="seu@email.com" autocomplete="email" required>
                </div>

                <div class="form-group">
                    <label for="senha" class="form-label">Senha <span class="required">*</span></label>
                    <div style="position:relative">
                        <input type="password" id="senha" name="senha" class="form-control"
                            placeholder="Mínimo 8 caracteres" autocomplete="new-password" required
                            style="padding-right:3rem">
                        <button type="button" data-toggle-password="senha"
                            style="position:absolute;right:.8rem;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--slate-light);display:flex;align-items:center"
                            aria-label="Mostrar ou ocultar senha">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    <span class="form-hint">Mínimo de 8 caracteres</span>
                </div>

                <div class="form-group">
                    <label for="confirmar" class="form-label">Confirmar senha <span class="required">*</span></label>
                    <input type="password" id="confirmar" name="confirmar" class="form-control"
                        placeholder="Repita a senha" autocomplete="new-password" required>
                </div>

                <div id="senha-strength" style="margin-top:-.6rem;margin-bottom:.85rem;display:none">
                    <div style="height:3px;background:var(--border);border-radius:2px;overflow:hidden;margin-bottom:.25rem">
                        <div id="senha-strength-bar" style="height:100%;width:0;border-radius:2px;transition:width .3s,background .3s"></div>
                    </div>
                    <span id="senha-strength-label" style="font-size:.72rem;font-weight:600"></span>
                </div>

                <button type="submit" class="btn btn-primary btn-block btn-lg mt-1">Criar conta e montar meu perfil</button>
            </form>

            <div class="auth-footer">
                Já tem conta? <a href="<?= APP_URL ?>/login">Entrar</a><br>
                É empresa? <a href="<?= APP_URL ?>/cadastro/empresa">Cadastrar empresa</a>
            </div>

        </div>
    </div>
</div>
</div>

<script>
(function () {
    var input = document.getElementById('senha');
    var bar = document.getElementById('senha-strength-bar');
    var label = document.getElementById('senha-strength-label');
    var wrapper = document.getElementById('senha-strength');
    if (!input || !bar) return;

    input.addEventListener('input', function () {
        var v = this.value;
        if (!v) { wrapper.style.display = 'none'; return; }
        wrapper.style.display = 'block';

        var score = 0;
        if (v.length >= 8)  score++;
        if (v.length >= 12) score++;
        if (/[A-Z]/.test(v)) score++;
        if (/[0-9]/.test(v)) score++;
        if (/[^a-zA-Z0-9]/.test(v)) score++;

        var levels = [
            { w: '20%',  c: 'var(--danger)',  t: 'Muito fraca'  },
            { w: '40%',  c: 'var(--danger)',  t: 'Fraca'        },
            { w: '60%',  c: 'var(--slate)',  t: 'Razoável'     },
            { w: '80%',  c: 'var(--azure)',  t: 'Forte'        },
            { w: '100%', c: 'var(--success)', t: 'Muito forte'  },
        ];
        var lvl = levels[Math.min(score, 4)];
        bar.style.width = lvl.w;
        bar.style.background = lvl.c;
        label.textContent = lvl.t;
        label.style.color = lvl.c;
    });
})();
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
