<?php
$logado     = Session::isLoggedIn();
$tipo       = Session::getTipo();
$nome       = Session::get('usuario_nome', '');
$fotoSess   = Session::get('usuario_foto', '');
$fotoNavUrl = $fotoSess
    ? APP_URL . '/assets/uploads/avatars/' . htmlspecialchars($fotoSess)
    : null;
$inicialNav = $nome ? mb_strtoupper(mb_substr($nome, 0, 1)) : '?';
$uri        = $_SERVER['REQUEST_URI'];
?>

<nav class="navbar" aria-label="Navegação principal">
    <div class="navbar-inner">

        <a href="<?= APP_URL ?>/" class="navbar-brand" aria-label="EmpregOWL — página inicial">
            <svg class="brand-owl-svg" viewBox="0 0 100 112" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="M50 104 C38 93 14 74 14 46 C14 31 24 21 35 23 C42 24 47 29 50 33 C53 29 58 24 65 23 C76 21 86 31 86 46 C86 74 62 93 50 104 Z"
                      fill="#F2F5FA" stroke="#1B1F23" stroke-width="2.5" stroke-linejoin="round"/>
                <path d="M50 33 L50 54" stroke="#1B1F23" stroke-width="1" opacity="0.12" stroke-linecap="round"/>
                <circle cx="36" cy="45" r="4.5" fill="#1B1F23"/>
                <circle cx="64" cy="45" r="4.5" fill="#1B1F23"/>
                <path d="M47 53 L50 61 L53 53" fill="none" stroke="#1B1F23" stroke-width="1.5" stroke-linejoin="round" opacity="0.45"/>
            </svg>
            <span class="brand-name">Emprego</span><span class="brand-owl">OWL</span>
        </a>

        <?php if ($logado && $tipo === 'candidato'): ?>
        <ul class="navbar-nav" id="navbar-nav" role="list">
            <li><a href="<?= APP_URL ?>/candidato/recomendadas" class="nav-link <?= str_contains($uri, 'recomendadas') ? 'active' : '' ?>">Recomendadas</a></li>
            <li><a href="<?= APP_URL ?>/vagas" class="nav-link <?= str_contains($uri, '/vagas') && !str_contains($uri, 'recomendadas') ? 'active' : '' ?>">Buscar vagas</a></li>
            <li><a href="<?= APP_URL ?>/candidato/favoritos" class="nav-link <?= str_contains($uri, 'favoritos') ? 'active' : '' ?>">Salvos</a></li>
        </ul>
        <?php elseif ($logado && $tipo === 'empresa'): ?>
        <ul class="navbar-nav" id="navbar-nav" role="list">
            <li><a href="<?= APP_URL ?>/empresa/dashboard" class="nav-link <?= str_contains($uri, 'dashboard') ? 'active' : '' ?>">Dashboard</a></li>
            <li><a href="<?= APP_URL ?>/empresa/vagas/nova" class="nav-link">Publicar vaga</a></li>
        </ul>
        <?php elseif ($logado && $tipo === 'admin'): ?>
        <ul class="navbar-nav" id="navbar-nav" role="list">
            <li><a href="<?= APP_URL ?>/admin" class="nav-link">Painel</a></li>
            <li><a href="<?= APP_URL ?>/admin/empresas" class="nav-link">Empresas</a></li>
            <li><a href="<?= APP_URL ?>/admin/usuarios" class="nav-link">Usuários</a></li>
        </ul>
        <?php else: ?>
        <ul class="navbar-nav" id="navbar-nav" role="list">
            <li><a href="<?= APP_URL ?>/vagas" class="nav-link">Ver vagas</a></li>
        </ul>
        <?php endif; ?>

        <div class="navbar-actions">
            <?php if ($logado): ?>
                <div class="nav-user-wrap">
                    <button class="nav-user-btn" id="nav-user-btn" aria-haspopup="true" aria-expanded="false" aria-label="Menu do usuário">
                        <?php if ($fotoNavUrl): ?>
                            <img src="<?= $fotoNavUrl ?>" alt="" class="nav-avatar">
                        <?php else: ?>
                            <span class="nav-avatar-placeholder" aria-hidden="true"><?= $inicialNav ?></span>
                        <?php endif; ?>
                        <?php if (!empty($nome)): ?>
                            <span class="truncate" style="max-width:90px"><?= htmlspecialchars(explode(' ', $nome)[0]) ?></span>
                        <?php endif; ?>
                        <svg width="11" height="11" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><polyline points="2 4 6 8 10 4"/></svg>
                    </button>
                    <div class="nav-dropdown" id="nav-dropdown" role="menu">
                        <?php if ($tipo === 'candidato'): ?>
                            <a href="<?= APP_URL ?>/candidato/perfil" class="nav-dropdown-item" role="menuitem">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
                                Meu perfil
                            </a>
                            <a href="<?= APP_URL ?>/candidato/recomendadas" class="nav-dropdown-item" role="menuitem">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 2L15 9l7 1-5 5 1 7-6-3-6 3 1-7-5-5 7-1z"/></svg>
                                Vagas para mim
                            </a>
                            <a href="<?= APP_URL ?>/candidato/favoritos" class="nav-dropdown-item" role="menuitem">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M19 21l-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z"/></svg>
                                Vagas salvas
                            </a>
                        <?php elseif ($tipo === 'empresa'): ?>
                            <a href="<?= APP_URL ?>/empresa/perfil" class="nav-dropdown-item" role="menuitem">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-4 0v2"/></svg>
                                Perfil da empresa
                            </a>
                            <a href="<?= APP_URL ?>/empresa/dashboard" class="nav-dropdown-item" role="menuitem">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                                Dashboard
                            </a>
                        <?php elseif ($tipo === 'admin'): ?>
                            <a href="<?= APP_URL ?>/admin" class="nav-dropdown-item" role="menuitem">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                                Painel admin
                            </a>
                        <?php endif; ?>
                        <div class="nav-dropdown-divider"></div>
                        <a href="<?= APP_URL ?>/logout" class="nav-dropdown-item" role="menuitem" style="color:var(--danger)">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                            Sair
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <a href="<?= APP_URL ?>/login" class="btn btn-ghost btn-sm">Entrar</a>
                <a href="<?= APP_URL ?>/cadastro" class="btn btn-primary btn-sm">Cadastrar</a>
            <?php endif; ?>
            <button class="navbar-toggle" id="navbar-toggle" aria-label="Abrir menu" aria-expanded="false" aria-controls="navbar-nav">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
            </button>
        </div>
    </div>
</nav>

<?php
$flashSuccess = Session::getFlash('success');
$flashError   = Session::getFlash('error');
$flashInfo    = Session::getFlash('info');
?>
<?php if ($flashSuccess || $flashError || $flashInfo): ?>
<div class="container" style="padding-top:1rem">
    <?php if ($flashSuccess): ?><div class="alert alert-success" role="alert"><?= htmlspecialchars($flashSuccess) ?></div><?php endif; ?>
    <?php if ($flashError): ?><div class="alert alert-error" role="alert"><?= htmlspecialchars($flashError) ?></div><?php endif; ?>
    <?php if ($flashInfo): ?><div class="alert alert-info" role="alert"><?= htmlspecialchars($flashInfo) ?></div><?php endif; ?>
</div>
<?php endif; ?>

<script>
(function () {
    'use strict';
    var toggle = document.getElementById('navbar-toggle');
    var nav = document.getElementById('navbar-nav');
    if (toggle && nav) {
        toggle.addEventListener('click', function () {
            var open = nav.classList.toggle('open');
            this.setAttribute('aria-expanded', open);
        });
    }
    var userBtn = document.getElementById('nav-user-btn');
    var dropdown = document.getElementById('nav-dropdown');
    if (userBtn && dropdown) {
        userBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            var open = dropdown.classList.toggle('open');
            this.setAttribute('aria-expanded', open);
        });
        document.addEventListener('click', function () {
            dropdown.classList.remove('open');
            userBtn.setAttribute('aria-expanded', 'false');
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                dropdown.classList.remove('open');
                userBtn.setAttribute('aria-expanded', 'false');
                userBtn.focus();
            }
        });
    }
})();
</script>
