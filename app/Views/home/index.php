<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<!-- ══ HERO ══════════════════════════════════════════════════ -->
<section class="hero">
    <div class="container">
        <div class="hero-grid">

            <!-- Esquerda: título + texto + CTAs -->
            <div class="hero-left">
                <div class="hero-eyebrow">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    Oportunidades da sua região
                </div>

                <h1>Vagas que combinam com você</h1>

                <p class="hero-sub">
                    O EmpregOWL conecta seu perfil a oportunidades na sua região.
                    Veja a compatibilidade com cada vaga antes de se candidatar.
                </p>

                <div class="hero-cta">
                    <a href="<?= APP_URL ?>/cadastro/candidato" class="btn btn-primary btn-lg">
                        Quero encontrar emprego
                    </a>
                    <a href="<?= APP_URL ?>/cadastro/empresa" class="btn btn-outline btn-lg">
                        Sou empresa
                    </a>
                </div>
            </div>

            <!-- Direita: composição visual ilustrativa -->
            <div class="hero-visual" aria-hidden="true">
                <span class="hero-visual-badge">Ilustrativo</span>

                <!-- Mock: perfil ↔ vaga -->
                <div class="mock-row">
                    <div class="mock-card">
                        <div class="mock-card-header">
                            <div class="mock-avatar">JS</div>
                            <div>
                                <div class="mock-name">João Silva</div>
                                <div class="mock-role">Vendedor</div>
                            </div>
                        </div>
                        <div class="mock-skills">
                            <span class="mock-skill">Atendimento</span>
                            <span class="mock-skill">Vendas</span>
                            <span class="mock-skill">CNH B</span>
                        </div>
                    </div>

                    <div class="mock-connector">
                        <div class="mock-connector-line"></div>
                        <div class="mock-connector-dot"></div>
                        <div class="mock-connector-line"></div>
                    </div>

                    <div class="mock-card">
                        <div class="mock-vaga-title">Vendedor</div>
                        <div class="mock-vaga-company">Loja Centro</div>
                        <div class="mock-vaga-meta">
                            <span>Centro</span>
                            <span>R$ 1.800</span>
                        </div>
                    </div>
                </div>

                <!-- Mock: resultado de compatibilidade -->
                <div class="mock-compat">
                    <div class="mock-compat-top">
                        <div class="mock-compat-pct">82%</div>
                        <div class="mock-compat-label">compatível</div>
                    </div>
                    <div class="mock-compat-bar">
                        <div class="mock-compat-bar-fill" style="width:82%"></div>
                    </div>
                    <div class="mock-compat-list">
                        <div class="mock-compat-item mock-compat-item-met">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="var(--azure)" stroke-width="2.5" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                            Escolaridade compatível
                        </div>
                        <div class="mock-compat-item mock-compat-item-met">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="var(--azure)" stroke-width="2.5" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>
                            CNH compatível
                        </div>
                        <div class="mock-compat-item mock-compat-item-unmet">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="9"/></svg>
                            Experiência necessária
                        </div>
                    </div>
                </div>

                <!-- Coruja suindara como marca d'água sutil -->
                <svg class="hero-owl-mark" viewBox="0 0 100 112" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M50 104 C38 93 14 74 14 46 C14 31 24 21 35 23 C42 24 47 29 50 33 C53 29 58 24 65 23 C76 21 86 31 86 46 C86 74 62 93 50 104 Z" fill="#1B1F23"/>
                    <circle cx="36" cy="45" r="4.5" fill="#FBFAF7"/>
                    <circle cx="64" cy="45" r="4.5" fill="#FBFAF7"/>
                </svg>
            </div>

        </div>
    </div>
</section>

<!-- ══ ESCOLHA ═══════════════════════════════════════════════ -->
<section class="choice-section">
    <div class="container">
        <h2 class="text-center mb-3">Feito para quem busca e para quem contrata</h2>

        <div class="choice-cards">
            <a href="<?= APP_URL ?>/cadastro/candidato" class="choice-card" aria-label="Sou candidato">
                <div class="choice-icon-wrap" aria-hidden="true">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/></svg>
                </div>
                <h3 class="choice-title">Sou candidato</h3>
                <p class="choice-desc">Crie seu perfil, receba vagas compatíveis com suas habilidades e candidate-se com um clique.</p>
                <span class="btn btn-primary mt-3" style="pointer-events:none">Criar perfil gratuito</span>
            </a>

            <a href="<?= APP_URL ?>/cadastro/empresa" class="choice-card" aria-label="Sou empresa">
                <div class="choice-icon-wrap" aria-hidden="true">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-4 0v2"/><line x1="12" y1="12" x2="12" y2="16"/><line x1="10" y1="14" x2="14" y2="14"/></svg>
                </div>
                <h3 class="choice-title">Sou empresa</h3>
                <p class="choice-desc">Publique vagas, filtre candidatos por perfil e encontre o talento certo para o seu time.</p>
                <span class="btn btn-outline mt-3" style="pointer-events:none">Anunciar vagas</span>
            </a>
        </div>

        <p class="text-center text-muted mt-2" style="font-size:.86rem">
            Já tem conta? <a href="<?= APP_URL ?>/login" style="font-weight:700;text-decoration:underline;text-underline-offset:2px">Entrar</a>
        </p>
    </div>
</section>

<!-- ══ COMO FUNCIONA ═════════════════════════════════════════ -->
<section class="how-section">
    <div class="container">
        <h2 class="text-center mb-2">Como funciona</h2>
        <p class="text-center text-muted mb-4" style="max-width:440px;margin-left:auto;margin-right:auto;font-size:.95rem">
            Em menos de 5 minutos você já está recebendo vagas compatíveis com o seu perfil.
        </p>
        <div class="steps-grid">
            <div class="step-item">
                <div class="step-num">1</div>
                <h4 class="step-title">Crie seu perfil</h4>
                <p class="step-desc">Responda um onboarding rápido com suas habilidades, escolaridade e disponibilidade.</p>
            </div>
            <div class="step-item">
                <div class="step-num">2</div>
                <h4 class="step-title">Receba recomendações</h4>
                <p class="step-desc">O sistema calcula quais vagas combinam mais com o seu perfil e ordena por compatibilidade.</p>
            </div>
            <div class="step-item">
                <div class="step-num">3</div>
                <h4 class="step-title">Candidate-se</h4>
                <p class="step-desc">Com um clique, seu perfil chega direto para a empresa interessada.</p>
            </div>
        </div>
    </div>
</section>

<!-- ══ VAGAS EM DESTAQUE ═════════════════════════════════════ -->
<?php if (!empty($vagasDestaque)): ?>
<section class="featured-section">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Vagas em destaque</h2>
            <a href="<?= APP_URL ?>/vagas" class="btn btn-outline btn-sm">Ver todas</a>
        </div>
        <div class="grid grid-auto">
            <?php foreach ($vagasDestaque as $vaga): ?>
            <article class="vaga-card" aria-label="Vaga: <?= htmlspecialchars($vaga['titulo']) ?>">
                <div class="vaga-card-top">
                    <div class="vaga-logo"><?= mb_strtoupper(mb_substr($vaga['empresa_nome'], 0, 1)) ?></div>
                    <div class="vaga-info">
                        <h3 class="vaga-titulo"><?= htmlspecialchars($vaga['titulo']) ?></h3>
                        <p class="vaga-empresa"><?= htmlspecialchars($vaga['empresa_nome']) ?></p>
                    </div>
                </div>
                <div class="vaga-meta">
                    <span class="vaga-meta-item">
                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        <?= htmlspecialchars($vaga['cidade']) ?>
                    </span>
                    <span class="vaga-meta-item">
                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-4 0v2"/></svg>
                        <?= htmlspecialchars($vaga['area_nome']) ?>
                    </span>
                    <?php if (!empty($vaga['salario_min'])): ?>
                    <span class="vaga-meta-item">
                        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                        R$ <?= number_format($vaga['salario_min'], 0, ',', '.') ?>+
                    </span>
                    <?php endif; ?>
                </div>
                <div style="margin-top:auto;padding-top:.4rem">
                    <a href="<?= APP_URL ?>/vagas/<?= $vaga['id'] ?>" class="btn btn-outline btn-sm w-full">Ver vaga</a>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- ══ CTA ═══════════════════════════════════════════════════ -->
<section class="cta-section">
    <div class="container">
        <h2>Pronto para o próximo passo?</h2>
        <p>Cadastre-se agora e comece a receber vagas compatíveis com o seu perfil — de graça.</p>
        <a href="<?= APP_URL ?>/cadastro/candidato" class="btn btn-primary btn-lg">Começar agora</a>
    </div>
</section>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
