<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="auth-page">

    <!-- Header simples sem navbar completa -->
    <header style="background:#fff; border-bottom:1px solid var(--border); padding:.9rem 0;">
        <div class="container flex-between">
            <a href="<?= APP_URL ?>/" class="navbar-brand">💼 Conecta<span style="color:var(--text)">Emprego</span></a>
            <a href="<?= APP_URL ?>/login" class="btn btn-ghost btn-sm">Já tenho conta</a>
        </div>
    </header>

    <div class="auth-wrap">
        <div style="width:100%; max-width:600px; padding: 0 1rem;">

            <div class="text-center mb-4">
                <h1 style="font-size:1.75rem">Criar conta gratuita</h1>
                <p class="text-muted">Escolha como você quer usar o Conecta Emprego</p>
            </div>

            <div class="choice-cards" style="max-width:100%">

                <a href="<?= APP_URL ?>/cadastro/candidato" class="choice-card card-hover">
                    <span class="choice-icon">👤</span>
                    <h2 class="choice-title" style="font-size:1.15rem">Sou candidato</h2>
                    <p class="choice-desc">Quero encontrar emprego, receber vagas compatíveis e me candidatar.</p>
                    <span class="btn btn-primary mt-3 w-full" style="pointer-events:none">Criar perfil de candidato</span>
                </a>

                <a href="<?= APP_URL ?>/cadastro/empresa" class="choice-card card-hover">
                    <span class="choice-icon">🏢</span>
                    <h2 class="choice-title" style="font-size:1.15rem">Sou empresa</h2>
                    <p class="choice-desc">Quero publicar vagas e encontrar candidatos qualificados da minha região.</p>
                    <span class="btn btn-outline mt-3 w-full" style="pointer-events:none">Cadastrar minha empresa</span>
                </a>

            </div>

            <p class="text-center text-muted mt-4" style="font-size:.88rem">
                Já tem conta? <a href="<?= APP_URL ?>/login">Entrar</a>
            </p>

        </div>
    </div>

</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
