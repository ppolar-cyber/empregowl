/**
 * onboarding.js — Conecta Emprego
 * Controla a navegação entre steps do onboarding do candidato.
 */

const Onboarding = (() => {
    let currentStep = parseInt(document.getElementById('current-step')?.value ?? '1', 10);
    const totalSteps = parseInt(document.getElementById('total-steps')?.value ?? '13', 10);

    // ── Progresso ─────────────────────────────────────────────
    function updateProgress() {
        const pct = Math.round(((currentStep - 1) / totalSteps) * 100);
        const fill  = document.getElementById('progress-fill');
        const count = document.getElementById('progress-count');
        if (fill)  fill.style.width  = pct + '%';
        if (count) count.textContent = `Passo ${currentStep} de ${totalSteps}`;
    }

    // ── Validação por step ────────────────────────────────────
    function validateStep(step) {
        switch (step) {
            case 1: // Nome
                return document.getElementById('nome')?.value.trim().length >= 2;
            case 2: // Idade
                const idade = parseInt(document.getElementById('idade')?.value ?? '0');
                return idade >= 14 && idade <= 99;
            case 3: // Cidade
                return document.getElementById('cidade')?.value.trim().length >= 2;
            case 13: // Declaração
                return document.getElementById('declaracao')?.checked === true;
            default:
                return true; // Steps opcionais passam sempre
        }
    }

    function showValidationError(step) {
        const msgs = {
            1:  'Por favor, informe seu nome.',
            2:  'Informe uma idade válida (14 a 99 anos).',
            3:  'Informe sua cidade.',
            13: 'Você precisa marcar a declaração para finalizar.',
        };
        const msg = msgs[step] ?? 'Preencha o campo obrigatório.';
        showToast(msg, 'error');
    }

    // ── Navegação ─────────────────────────────────────────────
    function goNext() {
        if (!validateStep(currentStep)) {
            showValidationError(currentStep);
            return;
        }
        submitStep(currentStep, 'next');
    }

    function goBack() {
        if (currentStep <= 1) return;
        submitStep(currentStep, 'back');
    }

    // ── Envio assíncrono do step ──────────────────────────────
    async function submitStep(step, direction) {
        const form = document.getElementById('onboarding-form');
        if (!form) return;

        const btn = direction === 'next'
            ? document.getElementById('btn-next')
            : document.getElementById('btn-back');

        if (btn) { btn.disabled = true; btn.textContent = '...'; }

        // Cria FormData a partir do formulário atual
        const fd = new FormData(form);
        fd.set('step', step);
        fd.set('direction', direction);

        try {
            const res  = await fetch(form.dataset.saveUrl, {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                body: fd
            });
            const data = await res.json();

            if (data.success) {
                if (data.finished) {
                    // Onboarding concluído — redireciona
                    window.location.href = data.redirect;
                    return;
                }
                // Atualiza step e re-renderiza
                currentStep = data.nextStep;
                document.getElementById('current-step').value = currentStep;
                renderStep(data.html, direction);
                updateProgress();
                // Atualiza label do botão próximo
                const btnNext = document.getElementById('btn-next');
                if (btnNext) {
                    btnNext.disabled = false;
                    btnNext.textContent = currentStep === totalSteps ? '✅ Finalizar perfil' : 'Próximo →';
                }
            } else {
                showToast(data.message ?? 'Erro ao salvar. Tente novamente.', 'error');
            }
        } catch (err) {
            showToast('Erro de conexão. Verifique sua internet.', 'error');
        } finally {
            if (btn) { btn.disabled = false; }
        }
    }

    // ── Renderização com animação ──────────────────────────────
    function renderStep(html, direction) {
        const container = document.getElementById('step-container');
        if (!container) return;
        // Sai
        container.classList.add('step-animate-out');
        setTimeout(() => {
            container.innerHTML = html;
            container.classList.remove('step-animate-out');
            container.classList.add('step-animate-in');
            // Foca primeiro campo
            const first = container.querySelector('input:not([type="hidden"]), textarea, select');
            first?.focus();
            // Re-bind de eventos do novo step
            bindStepEvents();
            updateNavButtons();
            setTimeout(() => container.classList.remove('step-animate-in'), 300);
        }, 200);
    }

    // ── Atualiza botão Voltar ─────────────────────────────────
    function updateNavButtons() {
        const btnBack = document.getElementById('btn-back');
        if (btnBack) btnBack.style.visibility = currentStep <= 1 ? 'hidden' : 'visible';
    }

    // ── Eventos dinâmicos (re-bind após cada render) ──────────
    function bindStepEvents() {
        // Adicionar experiência
        document.getElementById('btn-add-exp')?.addEventListener('click', addExperience);
        // Adicionar curso
        document.getElementById('btn-add-curso')?.addEventListener('click', addCurso);
        // Remover itens
        document.querySelectorAll('.exp-remove').forEach(btn =>
            btn.addEventListener('click', () => btn.closest('.exp-item')?.remove())
        );
        // Chips de salário
        document.querySelectorAll('.salary-chip').forEach(chip =>
            chip.addEventListener('click', () => {
                const val = chip.dataset.value;
                const input = document.getElementById('pretensao_salarial');
                if (input) input.value = val;
            })
        );
    }

    // ── Adicionar campos de experiência ──────────────────────
    function addExperience() {
        const list = document.getElementById('exp-list');
        if (!list) return;
        const idx  = list.querySelectorAll('.exp-item').length;
        const item = document.createElement('div');
        item.className = 'exp-item step-animate-in';
        item.innerHTML = `
            <button type="button" class="exp-remove" aria-label="Remover experiência">✕</button>
            <div>
                <label class="form-label">Empresa</label>
                <input type="text" name="exp_empresa[]" class="form-control" placeholder="Nome da empresa">
            </div>
            <div>
                <label class="form-label">Cargo</label>
                <input type="text" name="exp_cargo[]" class="form-control" placeholder="Seu cargo">
            </div>
            <div>
                <label class="form-label">Período</label>
                <input type="text" name="exp_tempo[]" class="form-control" placeholder="Ex: 1 ano e 3 meses">
            </div>
            <div class="full-col">
                <label class="form-label">Descrição (opcional)</label>
                <textarea name="exp_descricao[]" class="form-control" rows="2" placeholder="O que você fazia?"></textarea>
            </div>
        `;
        list.appendChild(item);
        item.querySelector('input')?.focus();
        item.querySelector('.exp-remove').addEventListener('click', () => item.remove());
    }

    // ── Adicionar curso ───────────────────────────────────────
    function addCurso() {
        const list = document.getElementById('curso-list');
        if (!list) return;
        const item = document.createElement('div');
        item.className = 'exp-item step-animate-in';
        item.style.gridTemplateColumns = '1fr 1fr';
        item.innerHTML = `
            <button type="button" class="exp-remove" aria-label="Remover curso">✕</button>
            <div>
                <label class="form-label">Nome do curso</label>
                <input type="text" name="curso_nome[]" class="form-control" placeholder="Ex: Excel Avançado">
            </div>
            <div>
                <label class="form-label">Instituição</label>
                <input type="text" name="curso_inst[]" class="form-control" placeholder="Ex: Senai, ETEC...">
            </div>
            <div>
                <label class="form-label">Ano (opcional)</label>
                <input type="number" name="curso_ano[]" class="form-control" placeholder="2023" min="2000" max="2099">
            </div>
        `;
        list.appendChild(item);
        item.querySelector('input')?.focus();
        item.querySelector('.exp-remove').addEventListener('click', () => item.remove());
    }

    // ── Toast notification ────────────────────────────────────
    function showToast(msg, type = 'info') {
        const toast = document.createElement('div');
        toast.className = `alert alert-${type === 'error' ? 'error' : 'info'}`;
        toast.style.cssText = 'position:fixed;bottom:1.5rem;right:1.5rem;z-index:9999;max-width:320px;animation:fadeIn .3s ease';
        toast.textContent = msg;
        document.body.appendChild(toast);
        setTimeout(() => {
            toast.style.opacity = '0'; toast.style.transition = 'opacity .3s';
            setTimeout(() => toast.remove(), 300);
        }, 4000);
    }

    // ── Init ──────────────────────────────────────────────────
    function init() {
        updateProgress();
        updateNavButtons();
        bindStepEvents();

        document.getElementById('btn-next')?.addEventListener('click', goNext);
        document.getElementById('btn-back')?.addEventListener('click', goBack);

        // Enter avança (exceto textarea)
        document.addEventListener('keydown', e => {
            if (e.key === 'Enter' && e.target.tagName !== 'TEXTAREA' && !e.target.closest('form[data-no-enter]')) {
                e.preventDefault();
                goNext();
            }
        });
    }

    return { init };
})();

document.addEventListener('DOMContentLoaded', Onboarding.init);
