<?php require_once __DIR__ . '/../layouts/header.php'; ?>

<div class="onboarding-page">

    <!-- Header mínimo -->
    <header style="background:#fff; border-bottom:1px solid var(--border); padding:.7rem 0;">
        <div class="container flex-between">
            <a href="<?= APP_URL ?>/" class="navbar-brand" style="font-size:1rem">
                💼 Conecta<span style="color:var(--text)">Emprego</span>
            </a>
            <span class="text-muted" style="font-size:.82rem">Montando seu perfil...</span>
        </div>
    </header>

    <div class="onboarding-wrap">
        <div class="onboarding-card">

            <!-- Progresso -->
            <div class="progress-wrap">
                <div class="progress-info">
                    <span class="progress-label">Seu perfil</span>
                    <span class="progress-count" id="progress-count">Passo <?= $step ?> de <?= $total ?></span>
                </div>
                <div class="progress-bar" role="progressbar"
                     aria-valuenow="<?= round((($step-1)/$total)*100) ?>"
                     aria-valuemin="0" aria-valuemax="100">
                    <div class="progress-fill" id="progress-fill"
                         style="width: <?= round((($step-1)/$total)*100) ?>%"></div>
                </div>
            </div>

            <!-- Campos hidden de controle -->
            <input type="hidden" id="current-step" value="<?= $step ?>">
            <input type="hidden" id="total-steps"  value="<?= $total ?>">

            <!-- Formulário (dados do step atual) -->
            <form id="onboarding-form"
                  data-save-url="<?= APP_URL ?>/onboarding/salvar"
                  data-no-enter>

                <!-- Token CSRF dentro do form para o FormData capturar -->
                <?= Session::csrfField() ?>

                <!-- Container do step — substituído via JS -->
                <div id="step-container" class="step-animate-in">
                    <?= $stepHtml ?>
                </div>

                <!-- Navegação -->
                <div class="step-nav">
                    <button type="button" id="btn-back" class="btn btn-ghost"
                            style="visibility: <?= $step <= 1 ? 'hidden' : 'visible' ?>"
                            aria-label="Voltar ao passo anterior">
                        ← Voltar
                    </button>
                    <button type="button" id="btn-next" class="btn btn-primary btn-lg"
                            aria-label="Avançar para próximo passo">
                        <?= $step === 13 ? '✅ Finalizar perfil' : 'Próximo →' ?>
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
