/**
 * main.js — Conecta Emprego
 * Utilitários globais da aplicação.
 */

/* ── Auto-fechar alerts após 5s ─────────────────────────────── */
document.querySelectorAll('.alert').forEach(alert => {
    setTimeout(() => {
        alert.style.transition = 'opacity .4s ease';
        alert.style.opacity = '0';
        setTimeout(() => alert.remove(), 400);
    }, 5000);
});

/* ── Confirmação em ações destrutivas ──────────────────────── */
document.querySelectorAll('[data-confirm]').forEach(el => {
    el.addEventListener('click', function(e) {
        const msg = this.dataset.confirm || 'Tem certeza?';
        if (!confirm(msg)) e.preventDefault();
    });
});

/* ── Submissão única (evita duplo clique) ──────────────────── */
document.querySelectorAll('form[data-once]').forEach(form => {
    form.addEventListener('submit', function() {
        this.querySelectorAll('button[type="submit"]').forEach(btn => {
            btn.disabled = true;
            btn.textContent = 'Aguarde...';
        });
    });
});

/* ── Toggle de senha visível ───────────────────────────────── */
document.querySelectorAll('[data-toggle-password]').forEach(btn => {
    btn.addEventListener('click', function() {
        const target = document.getElementById(this.dataset.togglePassword);
        if (!target) return;
        const isText = target.type === 'text';
        target.type = isText ? 'password' : 'text';
        this.textContent = isText ? '👁️' : '🙈';
    });
});

/* ── Favorito toggle AJAX ──────────────────────────────────── */
document.querySelectorAll('.btn-favorito').forEach(btn => {
    btn.addEventListener('click', async function(e) {
        e.preventDefault();
        const vagaId  = this.dataset.vagaId;
        const url     = this.dataset.url;
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content ?? '';

        try {
            const res  = await fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: `vaga_id=${vagaId}&csrf_token=${encodeURIComponent(csrfToken)}`
            });
            const data = await res.json();
            if (data.favoritado) {
                this.classList.add('btn-favorito--ativo');
                this.title = 'Remover dos salvos';
                this.textContent = '🔖';
            } else {
                this.classList.remove('btn-favorito--ativo');
                this.title = 'Salvar vaga';
                this.textContent = '🔖';
            }
        } catch {
            alert('Erro ao atualizar favorito. Tente novamente.');
        }
    });
});
