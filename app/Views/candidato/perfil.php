<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<?php
$ufs = ['AC','AL','AP','AM','BA','CE','DF','ES','GO','MA','MT','MS',
        'MG','PA','PB','PR','PE','PI','RJ','RN','RS','RO','RR','SC','SP','SE','TO'];
$escMap = [
    'fund_completo'  => 'Ensino Fundamental',
    'medio_completo' => 'Ensino Médio',
    'tecnico'        => 'Curso Técnico',
    'superior'       => 'Ensino Superior',
    'pos_graduacao'  => 'Pós-graduação',
];
$fotoUrl = !empty($candidato['foto'])
    ? APP_URL . '/assets/uploads/avatars/' . htmlspecialchars($candidato['foto'])
    : null;
$iniciais = mb_strtoupper(mb_substr($candidato['nome'], 0, 1));
?>

<style>
/* ── Perfil layout ──────────────────────────────────────────── */
.perfil-hero {
    background: var(--graphite);
    padding: 2.5rem 0 5rem;
}
.perfil-card-wrap {
    margin-top: -4rem;
    padding-bottom: 3rem;
}
.perfil-avatar-wrap {
    position: relative;
    display: inline-block;
}
.perfil-avatar {
    width: 120px; height: 120px; border-radius: 50%;
    border: 4px solid #fff;
    box-shadow: 0 4px 20px rgba(0,0,0,.18);
    object-fit: cover; display: block;
    background: var(--primary-light);
}
.perfil-avatar-placeholder {
    width: 120px; height: 120px; border-radius: 50%;
    border: 4px solid #fff;
    box-shadow: 0 4px 20px rgba(0,0,0,.18);
    background: linear-gradient(135deg, var(--graphite-2), var(--graphite));
    display: flex; align-items: center; justify-content: center;
    font-size: 2.8rem; font-weight: 800; color: #fff;
    user-select: none;
}
.perfil-avatar-btn {
    position: absolute; bottom: 4px; right: 4px;
    width: 32px; height: 32px; border-radius: 50%;
    background: var(--primary); color: #fff;
    border: 2px solid #fff; cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    font-size: .85rem; transition: background var(--transition);
    box-shadow: 0 2px 8px rgba(0,0,0,.2);
}
.perfil-avatar-btn:hover { background: var(--primary-dark); }
#foto-input { display: none; }

.perfil-tabs {
    display: flex; gap: 0; border-bottom: 2px solid var(--border);
    margin-bottom: 1.5rem; overflow-x: auto;
}
.perfil-tab {
    padding: .7rem 1.25rem; font-size: .9rem; font-weight: 600;
    color: var(--text-muted); cursor: pointer; border: none;
    background: none; white-space: nowrap;
    border-bottom: 2px solid transparent; margin-bottom: -2px;
    transition: color var(--transition);
}
.perfil-tab:hover  { color: var(--primary); }
.perfil-tab.active { color: var(--primary); border-bottom-color: var(--primary); }

.perfil-tab-panel { display: none; }
.perfil-tab-panel.active { display: block; animation: fadeIn .25s ease; }

/* Nível de preenchimento */
.completeness-bar { height: 6px; background: #e5e7eb; border-radius: 99px; overflow: hidden; }
.completeness-fill { height: 100%; border-radius: 99px; background: var(--azure); transition: width .5s ease; }

/* Skills grid editável */
.skills-edit-grid {
    display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: .4rem;
}
.skill-check { display: none; }
.skill-label {
    display: flex; align-items: center; gap: .5rem;
    padding: .45rem .8rem; border-radius: var(--radius-full);
    border: 1.5px solid var(--border); font-size: .82rem; font-weight: 500;
    cursor: pointer; transition: all .15s; user-select: none;
    color: var(--text-muted);
}
.skill-label:hover { border-color: var(--primary); color: var(--primary); }
.skill-check:checked + .skill-label {
    background: var(--primary-light); border-color: var(--primary);
    color: var(--primary);
}
.skill-check:checked + .skill-label::before { content: '✓ '; font-weight: 700; }

/* Exp card */
.exp-card {
    background: #f9fafb; border: 1px solid var(--border);
    border-radius: var(--radius); padding: 1rem 1rem 1rem 1.1rem;
    margin-bottom: .75rem; position: relative;
}
.exp-card-remove {
    position: absolute; top: .75rem; right: .75rem;
    background: none; border: none; cursor: pointer;
    color: var(--danger); font-size: 1rem; padding: .2rem;
    border-radius: 4px; transition: background var(--transition);
}
.exp-card-remove:hover { background: #fee2e2; }
</style>

<div class="perfil-hero"></div>

<main>
<div class="container perfil-card-wrap">
<div class="page-layout" style="grid-template-columns:280px 1fr; gap:1.5rem; align-items:start">

    <!-- ── COLUNA ESQUERDA — card de identidade ──────────────── -->
    <aside>
        <div class="card" style="text-align:center; padding:1.75rem 1.25rem">

            <!-- Avatar + upload -->
            <form id="form-foto" method="POST"
                  action="<?= APP_URL ?>/candidato/perfil/foto"
                  enctype="multipart/form-data">
                <?= Session::csrfField() ?>
                <input type="file" id="foto-input" name="foto"
                       accept="image/jpeg,image/png,image/webp">
                <div class="perfil-avatar-wrap" style="display:inline-block">
                    <?php if ($fotoUrl): ?>
                        <img src="<?= $fotoUrl ?>" alt="Foto de <?= htmlspecialchars($candidato['nome']) ?>"
                             class="perfil-avatar" id="foto-preview">
                    <?php else: ?>
                        <div class="perfil-avatar-placeholder" id="foto-preview-placeholder">
                            <?= $iniciais ?>
                        </div>
                        <img src="" alt="" class="perfil-avatar" id="foto-preview"
                             style="display:none">
                    <?php endif; ?>
                    <button type="button" class="perfil-avatar-btn"
                            onclick="document.getElementById('foto-input').click()"
                            title="Trocar foto" aria-label="Alterar foto de perfil">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                    </button>
                </div>
            </form>

            <h1 style="font-size:1.2rem; margin:.85rem 0 .2rem">
                <?= htmlspecialchars($candidato['nome']) ?>
            </h1>
            <p class="text-muted" style="font-size:.88rem; margin-bottom:.5rem">
                <?= htmlspecialchars($candidato['email']) ?>
            </p>

            <?php if (!empty($candidato['cidade'])): ?>
            <p class="text-muted" style="font-size:.82rem">
                <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="vertical-align:-.15em" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg> <?= htmlspecialchars($candidato['cidade']) ?>
                <?= !empty($candidato['estado']) ? ', ' . $candidato['estado'] : '' ?>
            </p>
            <?php endif; ?>

            <?php if (!empty($candidato['telefone'])): ?>
            <p class="text-muted" style="font-size:.82rem; margin-top:.2rem">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" style="vertical-align:-.15em;margin-right:.2rem" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.75 11a19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 3.66 0h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 7.91a16 16 0 0 0 6.18 6.18l.9-.9a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                <?= htmlspecialchars($candidato['telefone']) ?>
            </p>
            <?php endif; ?>

            <!-- Links sociais -->
            <?php if (!empty($candidato['linkedin'])): ?>
            <a href="<?= htmlspecialchars($candidato['linkedin']) ?>" target="_blank" rel="noopener"
               class="btn btn-outline btn-sm mt-2" style="width:100%">
                LinkedIn
            </a>
            <?php endif; ?>
            <?php if (!empty($candidato['github'])): ?>
            <a href="<?= htmlspecialchars($candidato['github']) ?>" target="_blank" rel="noopener"
               class="btn btn-ghost btn-sm mt-1" style="width:100%">
                GitHub
            </a>
            <?php endif; ?>
            <?php if (!empty($candidato['portfolio'])): ?>
            <a href="<?= htmlspecialchars($candidato['portfolio']) ?>" target="_blank" rel="noopener"
               class="btn btn-ghost btn-sm mt-1" style="width:100%">
                Portfólio
            </a>
            <?php endif; ?>

            <div class="divider mt-3 mb-2"></div>

            <!-- Preenchimento do perfil -->
            <?php
            $campos = ['foto','bio','cidade','telefone','linkedin'];
            $preench = array_filter($campos, fn($c) => !empty($candidato[$c]));
            $pct = (int) round(count($preench) / count($campos) * 100);
            $temHab = !empty($habilidades);
            $temExp = !empty($experiencias);
            $totalItens = count($campos) + 2; // + habilidades + experiências
            $preenchTotal = count($preench) + (int)$temHab + (int)$temExp;
            $pctTotal = (int) round($preenchTotal / $totalItens * 100);
            ?>
            <div style="text-align:left">
                <div class="flex-between mb-1">
                    <span style="font-size:.78rem; font-weight:600; color:var(--text-muted)">Perfil preenchido</span>
                    <span style="font-size:.78rem; font-weight:700; color:var(--primary)"><?= $pctTotal ?>%</span>
                </div>
                <div class="completeness-bar">
                    <div class="completeness-fill" style="width:<?= $pctTotal ?>%"></div>
                </div>
                <?php if ($pctTotal < 100): ?>
                <p style="font-size:.75rem; color:var(--text-muted); margin-top:.4rem">
                    Complete seu perfil para aparecer em mais buscas.
                </p>
                <?php endif; ?>
            </div>

            <!-- Escolaridade rápida -->
            <?php
            $escAtual = '';
            foreach (array_reverse($escMap) as $k => $v) {
                if (!empty($candidato[$k])) { $escAtual = $v; break; }
            }
            ?>
            <?php if ($escAtual): ?>
            <div style="margin-top:1rem; text-align:left">
                <span class="badge badge-primary"><?= $escAtual ?></span>
            </div>
            <?php endif; ?>

            <?php if (!empty($candidato['pretensao_salarial'])): ?>
            <div style="margin-top:.5rem; text-align:left">
                <span class="badge badge-success">
                    R$ <?= number_format($candidato['pretensao_salarial'], 0, ',', '.') ?>
                </span>
            </div>
            <?php endif; ?>

        </div>
    </aside>

    <!-- ── COLUNA DIREITA — abas editáveis ───────────────────── -->
    <div>

        <!-- Abas -->
        <div class="perfil-tabs" role="tablist">
            <button class="perfil-tab active" role="tab" data-tab="sobre"
                    aria-selected="true">Sobre</button>
            <button class="perfil-tab" role="tab" data-tab="dados"
                    aria-selected="false">Dados pessoais</button>
            <button class="perfil-tab" role="tab" data-tab="habilidades"
                    aria-selected="false">Habilidades</button>
            <button class="perfil-tab" role="tab" data-tab="experiencias"
                    aria-selected="false">Experiências</button>
            <button class="perfil-tab" role="tab" data-tab="cursos"
                    aria-selected="false">Cursos</button>
            <button class="perfil-tab" role="tab" data-tab="preferencias"
                    aria-selected="false">Preferências</button>
        </div>

        <!-- ── ABA SOBRE ─────────────────────────────────────── -->
        <div class="perfil-tab-panel active" id="tab-sobre">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Sobre mim</h2>
                </div>
                <form method="POST" action="<?= APP_URL ?>/candidato/perfil/sobre" data-once>
                    <?= Session::csrfField() ?>
                    <div class="form-group">
                        <label for="bio" class="form-label">Bio / Apresentação</label>
                        <textarea id="bio" name="bio" class="form-control" rows="5"
                            placeholder="Fale sobre você, sua trajetória, objetivos profissionais e o que te diferencia como candidato..."><?= htmlspecialchars($candidato['bio'] ?? '') ?></textarea>
                        <span class="form-hint">Máximo 1000 caracteres. Essa descrição aparece para as empresas.</span>
                    </div>

                    <div class="grid grid-2 gap-2">
                        <div class="form-group">
                            <label for="linkedin" class="form-label">LinkedIn</label>
                            <input type="url" id="linkedin" name="linkedin" class="form-control"
                                   placeholder="https://linkedin.com/in/seuperfil"
                                   value="<?= htmlspecialchars($candidato['linkedin'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label for="github" class="form-label">GitHub</label>
                            <input type="url" id="github" name="github" class="form-control"
                                   placeholder="https://github.com/seuusuario"
                                   value="<?= htmlspecialchars($candidato['github'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label for="portfolio" class="form-label">Portfólio / Site</label>
                            <input type="url" id="portfolio" name="portfolio" class="form-control"
                                   placeholder="https://seusite.com.br"
                                   value="<?= htmlspecialchars($candidato['portfolio'] ?? '') ?>">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Salvar</button>
                </form>
            </div>
        </div>

        <!-- ── ABA DADOS PESSOAIS ────────────────────────────── -->
        <div class="perfil-tab-panel" id="tab-dados">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Dados pessoais</h2>
                </div>
                <form method="POST" action="<?= APP_URL ?>/candidato/perfil/dados" data-once>
                    <?= Session::csrfField() ?>

                    <div class="grid grid-2 gap-2">
                        <div class="form-group">
                            <label for="nome" class="form-label">Nome completo <span class="required">*</span></label>
                            <input type="text" id="nome" name="nome" class="form-control"
                                   value="<?= htmlspecialchars($candidato['nome']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">E-mail</label>
                            <input type="email" class="form-control"
                                   value="<?= htmlspecialchars($candidato['email']) ?>" disabled>
                            <span class="form-hint">Não pode ser alterado.</span>
                        </div>
                        <div class="form-group">
                            <label for="telefone" class="form-label">Telefone / WhatsApp</label>
                            <input type="tel" id="telefone" name="telefone" class="form-control"
                                   placeholder="(00) 00000-0000"
                                   value="<?= htmlspecialchars($candidato['telefone'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label for="idade" class="form-label">Idade</label>
                            <input type="number" id="idade" name="idade" class="form-control"
                                   min="14" max="99"
                                   value="<?= htmlspecialchars($candidato['idade'] ?? '') ?>"
                                   placeholder="Ex: 22">
                        </div>
                        <div class="form-group">
                            <label for="cidade" class="form-label">Cidade</label>
                            <input type="text" id="cidade" name="cidade" class="form-control"
                                   value="<?= htmlspecialchars($candidato['cidade'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label for="estado" class="form-label">Estado</label>
                            <select id="estado" name="estado" class="form-control form-select">
                                <option value="">UF</option>
                                <?php foreach ($ufs as $uf): ?>
                                <option value="<?= $uf ?>"
                                    <?= ($candidato['estado'] ?? '') === $uf ? 'selected' : '' ?>>
                                    <?= $uf ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="pretensao_salarial" class="form-label">Pretensão salarial (R$)</label>
                            <input type="number" id="pretensao_salarial" name="pretensao_salarial"
                                   class="form-control" min="0" step="50"
                                   value="<?= htmlspecialchars($candidato['pretensao_salarial'] ?? '') ?>"
                                   placeholder="Ex: 2000">
                        </div>
                        <div class="form-group">
                            <label for="cnh" class="form-label">CNH</label>
                            <select id="cnh" name="cnh" class="form-control form-select">
                                <option value="">Nenhuma</option>
                                <?php foreach (['A','B','AB','C','D','E'] as $cat): ?>
                                <option value="<?= $cat ?>"
                                    <?= ($candidato['cnh'] ?? '') === $cat ? 'selected' : '' ?>>
                                    Categoria <?= $cat ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Veículo próprio</label>
                        <div style="display:flex; gap:1rem">
                            <div class="form-check">
                                <input type="radio" id="veiculo_sim" name="veiculo_proprio" value="1"
                                       <?= !empty($candidato['veiculo_proprio']) ? 'checked' : '' ?>>
                                <label for="veiculo_sim">Sim</label>
                            </div>
                            <div class="form-check">
                                <input type="radio" id="veiculo_nao" name="veiculo_proprio" value="0"
                                       <?= empty($candidato['veiculo_proprio']) ? 'checked' : '' ?>>
                                <label for="veiculo_nao">Não</label>
                            </div>
                        </div>
                    </div>

                    <!-- Escolaridade -->
                    <div class="form-group">
                        <label class="form-label">Escolaridade</label>
                        <div style="display:flex; flex-direction:column; gap:.4rem">
                            <?php foreach ($escMap as $campo => $label): ?>
                            <div class="form-check">
                                <input type="checkbox" id="esc_<?= $campo ?>" name="<?= $campo ?>"
                                       value="1" <?= !empty($candidato[$campo]) ? 'checked' : '' ?>>
                                <label for="esc_<?= $campo ?>"><?= $label ?></label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Salvar dados</button>
                </form>
            </div>
        </div>

        <!-- ── ABA HABILIDADES ───────────────────────────────── -->
        <div class="perfil-tab-panel" id="tab-habilidades">
            <div class="card">
                <div class="card-header flex-between">
                    <h2 class="card-title">Habilidades</h2>
                    <span class="text-muted" style="font-size:.82rem" id="hab-count">
                        <?= count($habilidades) ?> selecionada(s)
                    </span>
                </div>
                <p class="text-muted mb-3" style="font-size:.88rem">
                    Selecione todas as habilidades que você possui. Elas afetam diretamente as recomendações de vagas.
                </p>
                <form method="POST" action="<?= APP_URL ?>/candidato/perfil/habilidades" data-once>
                    <?= Session::csrfField() ?>
                    <?php
                    $todasHab  = $candidatoModel->listarHabilidades();
                    $minhasIds = array_column($habilidades, 'id');
                    ?>
                    <div class="skills-edit-grid mb-3" id="skills-grid">
                        <?php foreach ($todasHab as $hab): ?>
                        <div>
                            <input type="checkbox" class="skill-check"
                                   id="hab_<?= $hab['id'] ?>" name="habilidades[]"
                                   value="<?= $hab['id'] ?>"
                                   <?= in_array($hab['id'], $minhasIds) ? 'checked' : '' ?>>
                            <label for="hab_<?= $hab['id'] ?>" class="skill-label">
                                <?= htmlspecialchars($hab['nome']) ?>
                            </label>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <button type="submit" class="btn btn-primary">Salvar habilidades</button>
                </form>
            </div>
        </div>

        <!-- ── ABA EXPERIÊNCIAS ──────────────────────────────── -->
        <div class="perfil-tab-panel" id="tab-experiencias">
            <div class="card">
                <div class="card-header flex-between">
                    <h2 class="card-title">Experiências profissionais</h2>
                </div>
                <form method="POST" action="<?= APP_URL ?>/candidato/perfil/experiencias" data-once>
                    <?= Session::csrfField() ?>
                    <div id="exp-list-perfil">
                        <?php if (empty($experiencias)): ?>
                        <div class="exp-card" id="exp-0">
                            <button type="button" class="exp-card-remove" onclick="removerExp(this)">✕</button>
                            <div class="grid grid-2 gap-2">
                                <div class="form-group">
                                    <label class="form-label">Empresa <span class="required">*</span></label>
                                    <input type="text" name="exp_empresa[]" class="form-control" placeholder="Nome da empresa">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Cargo <span class="required">*</span></label>
                                    <input type="text" name="exp_cargo[]" class="form-control" placeholder="Seu cargo">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Período</label>
                                    <input type="text" name="exp_tempo[]" class="form-control" placeholder="Ex: Jan/2022 – Dez/2023">
                                </div>
                                <div class="form-group" style="grid-column:1/-1">
                                    <label class="form-label">Descrição das atividades</label>
                                    <textarea name="exp_descricao[]" class="form-control" rows="2"
                                              placeholder="Descreva brevemente suas atividades..."></textarea>
                                </div>
                            </div>
                        </div>
                        <?php else: ?>
                            <?php foreach ($experiencias as $i => $exp): ?>
                            <div class="exp-card" id="exp-<?= $i ?>">
                                <button type="button" class="exp-card-remove" onclick="removerExp(this)">✕</button>
                                <div class="grid grid-2 gap-2">
                                    <div class="form-group">
                                        <label class="form-label">Empresa <span class="required">*</span></label>
                                        <input type="text" name="exp_empresa[]" class="form-control"
                                               value="<?= htmlspecialchars($exp['empresa']) ?>">
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Cargo <span class="required">*</span></label>
                                        <input type="text" name="exp_cargo[]" class="form-control"
                                               value="<?= htmlspecialchars($exp['cargo']) ?>">
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Período</label>
                                        <input type="text" name="exp_tempo[]" class="form-control"
                                               value="<?= htmlspecialchars($exp['tempo'] ?? '') ?>">
                                    </div>
                                    <div class="form-group" style="grid-column:1/-1">
                                        <label class="form-label">Descrição das atividades</label>
                                        <textarea name="exp_descricao[]" class="form-control" rows="2"><?= htmlspecialchars($exp['descricao'] ?? '') ?></textarea>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>

                    <button type="button" class="btn-add-item mb-3" onclick="adicionarExp()">
                        + Adicionar experiência
                    </button>
                    <br>
                    <button type="submit" class="btn btn-primary">Salvar experiências</button>
                </form>
            </div>
        </div>

        <!-- ── ABA CURSOS ────────────────────────────────────── -->
        <div class="perfil-tab-panel" id="tab-cursos">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Cursos e certificações</h2>
                </div>
                <form method="POST" action="<?= APP_URL ?>/candidato/perfil/cursos" data-once>
                    <?= Session::csrfField() ?>
                    <div id="curso-list-perfil">
                        <?php if (empty($cursos)): ?>
                        <div class="exp-card">
                            <button type="button" class="exp-card-remove" onclick="removerExp(this)">✕</button>
                            <div class="grid grid-2 gap-2">
                                <div class="form-group">
                                    <label class="form-label">Nome do curso</label>
                                    <input type="text" name="curso_nome[]" class="form-control" placeholder="Ex: Excel Avançado">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Instituição</label>
                                    <input type="text" name="curso_inst[]" class="form-control" placeholder="Ex: Senai, ETEC...">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Ano</label>
                                    <input type="number" name="curso_ano[]" class="form-control" placeholder="2023" min="2000" max="2099">
                                </div>
                            </div>
                        </div>
                        <?php else: ?>
                            <?php foreach ($cursos as $curso): ?>
                            <div class="exp-card">
                                <button type="button" class="exp-card-remove" onclick="removerExp(this)">✕</button>
                                <div class="grid grid-2 gap-2">
                                    <div class="form-group">
                                        <label class="form-label">Nome do curso</label>
                                        <input type="text" name="curso_nome[]" class="form-control"
                                               value="<?= htmlspecialchars($curso['nome']) ?>">
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Instituição</label>
                                        <input type="text" name="curso_inst[]" class="form-control"
                                               value="<?= htmlspecialchars($curso['instituicao'] ?? '') ?>">
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Ano</label>
                                        <input type="number" name="curso_ano[]" class="form-control"
                                               value="<?= $curso['ano'] ?? '' ?>">
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    <button type="button" class="btn-add-item mb-3" onclick="adicionarCurso()">
                        + Adicionar curso
                    </button>
                    <br>
                    <button type="submit" class="btn btn-primary">Salvar cursos</button>
                </form>
            </div>
        </div>

        <!-- ── ABA PREFERÊNCIAS ──────────────────────────────── -->
        <div class="perfil-tab-panel" id="tab-preferencias">
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">Áreas de interesse e disponibilidade</h2>
                </div>
                <form method="POST" action="<?= APP_URL ?>/candidato/perfil/preferencias" data-once>
                    <?= Session::csrfField() ?>

                    <!-- Áreas -->
                    <div class="form-group">
                        <label class="form-label">Áreas de interesse</label>
                        <p class="form-hint mb-2">Selecione as áreas em que você quer trabalhar.</p>
                        <?php
                        $todasAreas  = $candidatoModel->listarAreas();
                        $minhasAreas = array_column($areas, 'id');
                        ?>
                        <div class="skills-edit-grid">
                            <?php foreach ($todasAreas as $area): ?>
                            <div>
                                <input type="checkbox" class="skill-check"
                                       id="area_<?= $area['id'] ?>" name="areas[]"
                                       value="<?= $area['id'] ?>"
                                       <?= in_array($area['id'], $minhasAreas) ? 'checked' : '' ?>>
                                <label for="area_<?= $area['id'] ?>" class="skill-label">
                                    <?= htmlspecialchars($area['nome']) ?>
                                </label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="divider"></div>

                    <!-- Disponibilidade -->
                    <div class="form-group">
                        <label class="form-label">Disponibilidade</label>
                        <?php
                        $dispAtual = explode(',', $candidato['disponibilidade'] ?? '');
                        $opcoes = [
                            'integral'       => '☀️ Período Integral',
                            'meio_periodo'   => '🕑 Meio Período',
                            'noturno'        => '🌙 Noturno',
                            'estagio'        => '📓 Estágio',
                            'jovem_aprendiz' => '🌱 Jovem Aprendiz',
                            'temporario'     => '⏰ Temporário',
                            'home_office'    => '🏠 Home Office',
                            'hibrido'        => '🔄 Híbrido',
                        ];
                        ?>
                        <div class="skills-edit-grid">
                            <?php foreach ($opcoes as $val => $label): ?>
                            <div>
                                <input type="checkbox" class="skill-check"
                                       id="disp_<?= $val ?>" name="disponibilidade[]"
                                       value="<?= $val ?>"
                                       <?= in_array($val, $dispAtual) ? 'checked' : '' ?>>
                                <label for="disp_<?= $val ?>" class="skill-label">
                                    <?= $label ?>
                                </label>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Salvar preferências</button>
                </form>
            </div>
        </div>

    </div><!-- fim coluna direita -->
</div><!-- fim page-layout -->
</div><!-- fim container -->
</main>

<script>
// ── Abas ─────────────────────────────────────────────────────
document.querySelectorAll('.perfil-tab').forEach(tab => {
    tab.addEventListener('click', function () {
        document.querySelectorAll('.perfil-tab').forEach(t => {
            t.classList.remove('active');
            t.setAttribute('aria-selected', 'false');
        });
        document.querySelectorAll('.perfil-tab-panel').forEach(p => p.classList.remove('active'));
        this.classList.add('active');
        this.setAttribute('aria-selected', 'true');
        document.getElementById('tab-' + this.dataset.tab).classList.add('active');
    });
});

// ── Preview de foto ───────────────────────────────────────────
document.getElementById('foto-input').addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;
    if (file.size > 2 * 1024 * 1024) {
        alert('A imagem deve ter no máximo 2MB.');
        this.value = '';
        return;
    }
    const reader = new FileReader();
    reader.onload = e => {
        const preview = document.getElementById('foto-preview');
        const placeholder = document.getElementById('foto-preview-placeholder');
        preview.src = e.target.result;
        preview.style.display = 'block';
        if (placeholder) placeholder.style.display = 'none';
    };
    reader.readAsDataURL(file);
    // Envia automaticamente
    document.getElementById('form-foto').submit();
});

// ── Contador de habilidades ───────────────────────────────────
document.querySelectorAll('#skills-grid .skill-check').forEach(cb => {
    cb.addEventListener('change', () => {
        const total = document.querySelectorAll('#skills-grid .skill-check:checked').length;
        const el = document.getElementById('hab-count');
        if (el) el.textContent = total + ' selecionada(s)';
    });
});

// ── Adicionar / remover experiências ─────────────────────────
let expIdx = <?= max(count($experiencias), 1) ?>;
function adicionarExp() {
    const list = document.getElementById('exp-list-perfil');
    const div  = document.createElement('div');
    div.className = 'exp-card';
    div.id = 'exp-' + expIdx++;
    div.innerHTML = `
        <button type="button" class="exp-card-remove" onclick="removerExp(this)">✕</button>
        <div class="grid grid-2 gap-2">
            <div class="form-group">
                <label class="form-label">Empresa <span class="required">*</span></label>
                <input type="text" name="exp_empresa[]" class="form-control" placeholder="Nome da empresa">
            </div>
            <div class="form-group">
                <label class="form-label">Cargo <span class="required">*</span></label>
                <input type="text" name="exp_cargo[]" class="form-control" placeholder="Seu cargo">
            </div>
            <div class="form-group">
                <label class="form-label">Período</label>
                <input type="text" name="exp_tempo[]" class="form-control" placeholder="Ex: Jan/2022 – Dez/2023">
            </div>
            <div class="form-group" style="grid-column:1/-1">
                <label class="form-label">Descrição</label>
                <textarea name="exp_descricao[]" class="form-control" rows="2"></textarea>
            </div>
        </div>`;
    list.appendChild(div);
    div.querySelector('input').focus();
}

let cursoIdx = <?= max(count($cursos), 1) ?>;
function adicionarCurso() {
    const list = document.getElementById('curso-list-perfil');
    const div  = document.createElement('div');
    div.className = 'exp-card';
    div.innerHTML = `
        <button type="button" class="exp-card-remove" onclick="removerExp(this)">✕</button>
        <div class="grid grid-2 gap-2">
            <div class="form-group">
                <label class="form-label">Nome do curso</label>
                <input type="text" name="curso_nome[]" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Instituição</label>
                <input type="text" name="curso_inst[]" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Ano</label>
                <input type="number" name="curso_ano[]" class="form-control" min="2000" max="2099">
            </div>
        </div>`;
    list.appendChild(div);
    div.querySelector('input').focus();
}

function removerExp(btn) {
    const card = btn.closest('.exp-card');
    if (card) card.remove();
}
</script>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
