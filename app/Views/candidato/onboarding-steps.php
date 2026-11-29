<?php
/**
 * onboarding-steps.php
 * Renderiza o HTML do step atual.
 * Variável disponível: $step (int), $candidato (array|null)
 */

// Atualiza botão de finalizar via JS se chegou no step 13
if ($step === 13): ?>
<script>
    const nb = document.getElementById('btn-next');
    if (nb) { nb.textContent = '✅ Finalizar perfil'; nb.classList.add('btn-success'); nb.classList.remove('btn-primary'); }
</script>
<?php else: ?>
<script>
    const nb = document.getElementById('btn-next');
    if (nb) { nb.textContent = 'Próximo →'; nb.classList.remove('btn-success'); nb.classList.add('btn-primary'); }
</script>
<?php endif; ?>

<?php switch ($step):

// ── STEP 1 — Nome ─────────────────────────────────────────────
case 1: ?>
<div class="step-header">
    <span class="step-emoji">👋</span>
    <h2 class="step-title">Qual é o seu nome?</h2>
    <p class="step-hint">Informe como você prefere ser chamado.</p>
</div>
<div class="step-body">
    <div class="form-group">
        <label for="nome" class="sr-only">Seu nome</label>
        <input type="text" id="nome" name="nome" class="form-control"
               style="font-size:1.2rem; padding:.8rem 1rem"
               placeholder="Seu nome completo"
               value="<?= htmlspecialchars($candidato['nome'] ?? '') ?>"
               autocomplete="given-name" autofocus required>
    </div>
</div>
<?php break;

// ── STEP 2 — Idade ────────────────────────────────────────────
case 2: ?>
<div class="step-header">
    <span class="step-emoji">🎂</span>
    <h2 class="step-title">Qual é a sua idade?</h2>
    <p class="step-hint">Isso nos ajuda a encontrar vagas compatíveis (Jovem Aprendiz, etc.)</p>
</div>
<div class="step-body">
    <div class="form-group">
        <label for="idade" class="sr-only">Idade</label>
        <input type="number" id="idade" name="idade" class="form-control"
               style="font-size:1.4rem; padding:.8rem 1rem; width:140px; text-align:center"
               placeholder="Ex: 21"
               value="<?= htmlspecialchars($candidato['idade'] ?? '') ?>"
               min="14" max="99" required>
        <span class="form-hint">Entre 14 e 99 anos.</span>
    </div>
</div>
<?php break;

// ── STEP 3 — Cidade ───────────────────────────────────────────
case 3:
$ufs = ['AC','AL','AP','AM','BA','CE','DF','ES','GO','MA','MT','MS','MG','PA','PB','PR','PE','PI','RJ','RN','RS','RO','RR','SC','SP','SE','TO'];
?>
<div class="step-header">
    <span class="step-emoji">📍</span>
    <h2 class="step-title">Onde você mora?</h2>
    <p class="step-hint">Usamos para mostrar vagas próximas a você.</p>
</div>
<div class="step-body">
    <div class="grid grid-2 gap-2">
        <div class="form-group">
            <label for="cidade" class="form-label">Cidade <span class="required">*</span></label>
            <input type="text" id="cidade" name="cidade" class="form-control"
                   placeholder="Sua cidade"
                   value="<?= htmlspecialchars($candidato['cidade'] ?? '') ?>" required>
        </div>
        <div class="form-group">
            <label for="estado" class="form-label">Estado</label>
            <select id="estado" name="estado" class="form-control form-select">
                <option value="">UF</option>
                <?php foreach ($ufs as $uf): ?>
                    <option value="<?= $uf ?>" <?= ($candidato['estado'] ?? '') === $uf ? 'selected' : '' ?>><?= $uf ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>
</div>
<?php break;

// ── STEP 4 — Escolaridade ─────────────────────────────────────
case 4: ?>
<div class="step-header">
    <span class="step-emoji">🎓</span>
    <h2 class="step-title">Qual é sua escolaridade?</h2>
    <p class="step-hint">Marque todos os níveis que você já concluiu.</p>
</div>
<div class="step-body">
    <div class="escolaridade-list">
        <?php
        $niveis = [
            'fund_completo'  => ['🏫', 'Ensino Fundamental completo'],
            'medio_completo' => ['📚', 'Ensino Médio completo'],
            'tecnico'        => ['🔧', 'Curso Técnico'],
            'superior'       => ['🎓', 'Ensino Superior (cursando ou concluído)'],
            'pos_graduacao'  => ['🏅', 'Pós-graduação / MBA'],
        ];
        foreach ($niveis as $campo => [$icon, $label]): ?>
        <div class="option-item">
            <input type="checkbox" id="<?= $campo ?>" name="<?= $campo ?>"
                   value="1" <?= !empty($candidato[$campo]) ? 'checked' : '' ?>>
            <label for="<?= $campo ?>" class="option-label">
                <span class="option-icon"><?= $icon ?></span>
                <?= $label ?>
                <span class="option-check"></span>
            </label>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php break;

// ── STEP 5 — CNH ──────────────────────────────────────────────
case 5: ?>
<div class="step-header">
    <span class="step-emoji">🚗</span>
    <h2 class="step-title">Possui CNH?</h2>
    <p class="step-hint">Selecione as categorias que você tem. Se não tem, selecione "Nenhuma".</p>
</div>
<div class="step-body">
    <?php
    $cnhAtual = explode(',', $candidato['cnh'] ?? '');
    $categorias = [
        'nenhuma' => ['🚫', 'Nenhuma'],
        'A'  => ['🏍️', 'A — Moto'],
        'B'  => ['🚗', 'B — Carro'],
        'AB' => ['🚗', 'AB — Moto e Carro'],
        'C'  => ['🚛', 'C — Caminhão'],
        'D'  => ['🚌', 'D — Ônibus'],
        'E'  => ['🚜', 'E — Carreta'],
    ];
    ?>
    <div class="option-list">
        <?php foreach ($categorias as $val => [$icon, $label]):
            $checked = ($val === 'nenhuma' && empty(array_filter($cnhAtual)))
                    || in_array($val, $cnhAtual);
        ?>
        <div class="option-item">
            <input type="<?= $val === 'nenhuma' ? 'radio' : 'checkbox' ?>"
                   id="cnh_<?= $val ?>" name="cnh<?= $val !== 'nenhuma' ? '[]' : '' ?>"
                   value="<?= $val ?>" <?= $checked ? 'checked' : '' ?>
                   <?= $val === 'nenhuma' ? 'id="cnh_nenhuma"' : '' ?>>
            <label for="cnh_<?= $val ?>" class="option-label">
                <span class="option-icon"><?= $icon ?></span>
                <?= $label ?>
                <span class="option-check"></span>
            </label>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php break;

// ── STEP 6 — Veículo próprio ──────────────────────────────────
case 6: ?>
<div class="step-header">
    <span class="step-emoji">🚙</span>
    <h2 class="step-title">Possui veículo próprio?</h2>
    <p class="step-hint">Algumas vagas exigem veículo para locomoção.</p>
</div>
<div class="step-body">
    <div class="option-list">
        <div class="option-item">
            <input type="radio" id="veiculo_sim" name="veiculo_proprio" value="sim"
                   <?= !empty($candidato['veiculo_proprio']) ? 'checked' : '' ?>>
            <label for="veiculo_sim" class="option-label">
                <span class="option-icon">✅</span> Sim, tenho veículo próprio
                <span class="option-check"></span>
            </label>
        </div>
        <div class="option-item">
            <input type="radio" id="veiculo_nao" name="veiculo_proprio" value="nao"
                   <?= empty($candidato['veiculo_proprio']) ? 'checked' : '' ?>>
            <label for="veiculo_nao" class="option-label">
                <span class="option-icon">❌</span> Não tenho veículo
                <span class="option-check"></span>
            </label>
        </div>
    </div>
</div>
<?php break;

// ── STEP 7 — Experiência profissional ─────────────────────────
case 7:
$exps = (new Candidato())->buscarExperiencias((int)($candidato['id'] ?? 0));
?>
<div class="step-header">
    <span class="step-emoji">💼</span>
    <h2 class="step-title">Experiência profissional</h2>
    <p class="step-hint">Opcional — adicione seus trabalhos anteriores. Se for o primeiro emprego, clique em Próximo.</p>
</div>
<div class="step-body">
    <div class="exp-list" id="exp-list">
        <?php if (empty($exps)): ?>
        <div class="exp-item">
            <button type="button" class="exp-remove" aria-label="Remover">✕</button>
            <div><label class="form-label">Empresa</label>
                <input type="text" name="exp_empresa[]" class="form-control" placeholder="Nome da empresa"></div>
            <div><label class="form-label">Cargo</label>
                <input type="text" name="exp_cargo[]" class="form-control" placeholder="Seu cargo"></div>
            <div><label class="form-label">Período</label>
                <input type="text" name="exp_tempo[]" class="form-control" placeholder="Ex: 1 ano e 3 meses"></div>
            <div class="full-col"><label class="form-label">Descrição (opcional)</label>
                <textarea name="exp_descricao[]" class="form-control" rows="2" placeholder="O que você fazia?"></textarea></div>
        </div>
        <?php else:
            foreach ($exps as $exp): ?>
        <div class="exp-item">
            <button type="button" class="exp-remove" aria-label="Remover">✕</button>
            <div><label class="form-label">Empresa</label>
                <input type="text" name="exp_empresa[]" class="form-control" value="<?= htmlspecialchars($exp['empresa']) ?>"></div>
            <div><label class="form-label">Cargo</label>
                <input type="text" name="exp_cargo[]" class="form-control" value="<?= htmlspecialchars($exp['cargo']) ?>"></div>
            <div><label class="form-label">Período</label>
                <input type="text" name="exp_tempo[]" class="form-control" value="<?= htmlspecialchars($exp['tempo'] ?? '') ?>"></div>
            <div class="full-col"><label class="form-label">Descrição</label>
                <textarea name="exp_descricao[]" class="form-control" rows="2"><?= htmlspecialchars($exp['descricao'] ?? '') ?></textarea></div>
        </div>
        <?php endforeach;
        endif; ?>
    </div>
    <button type="button" class="btn-add-item" id="btn-add-exp">
        + Adicionar outra experiência
    </button>
</div>
<?php break;

// ── STEP 8 — Cursos ───────────────────────────────────────────
case 8:
$cursos = (new Candidato())->buscarCursos((int)($candidato['id'] ?? 0));
?>
<div class="step-header">
    <span class="step-emoji">📖</span>
    <h2 class="step-title">Cursos e certificações</h2>
    <p class="step-hint">Opcional — adicione cursos, certificados ou treinamentos.</p>
</div>
<div class="step-body">
    <div class="exp-list" id="curso-list">
        <?php if (empty($cursos)): ?>
        <div class="exp-item" style="grid-template-columns:1fr 1fr">
            <button type="button" class="exp-remove">✕</button>
            <div><label class="form-label">Nome do curso</label>
                <input type="text" name="curso_nome[]" class="form-control" placeholder="Ex: Excel Avançado"></div>
            <div><label class="form-label">Instituição</label>
                <input type="text" name="curso_inst[]" class="form-control" placeholder="Ex: Senai, ETEC..."></div>
            <div><label class="form-label">Ano (opcional)</label>
                <input type="number" name="curso_ano[]" class="form-control" placeholder="2023" min="2000" max="2099"></div>
        </div>
        <?php else:
            foreach ($cursos as $curso): ?>
        <div class="exp-item" style="grid-template-columns:1fr 1fr">
            <button type="button" class="exp-remove">✕</button>
            <div><label class="form-label">Nome do curso</label>
                <input type="text" name="curso_nome[]" class="form-control" value="<?= htmlspecialchars($curso['nome']) ?>"></div>
            <div><label class="form-label">Instituição</label>
                <input type="text" name="curso_inst[]" class="form-control" value="<?= htmlspecialchars($curso['instituicao'] ?? '') ?>"></div>
            <div><label class="form-label">Ano</label>
                <input type="number" name="curso_ano[]" class="form-control" value="<?= $curso['ano'] ?? '' ?>"></div>
        </div>
        <?php endforeach;
        endif; ?>
    </div>
    <button type="button" class="btn-add-item" id="btn-add-curso">
        + Adicionar outro curso
    </button>
</div>
<?php break;

// ── STEP 9 — Habilidades ──────────────────────────────────────
case 9:
$todasHab   = (new Candidato())->listarHabilidades();
$minhasIds  = array_column((new Candidato())->buscarHabilidades((int)($candidato['id'] ?? 0)), 'id');
$habEmojis  = ['💻','📊','📝','🎯','🤝','💬','👥','⚙️','📱','🎨','🔧','📈','🌐','🗂️','📋','🔍'];
?>
<div class="step-header">
    <span class="step-emoji">⚡</span>
    <h2 class="step-title">Quais são suas habilidades?</h2>
    <p class="step-hint">Selecione tudo que você sabe fazer. Isso melhora muito as recomendações.</p>
</div>
<div class="step-body">
    <div class="option-grid">
        <?php foreach ($todasHab as $i => $hab): ?>
        <div class="option-item">
            <input type="checkbox" id="hab_<?= $hab['id'] ?>" name="habilidades[]"
                   value="<?= $hab['id'] ?>" <?= in_array($hab['id'], $minhasIds) ? 'checked' : '' ?>>
            <label for="hab_<?= $hab['id'] ?>" class="option-label">
                <span class="option-icon"><?= $habEmojis[$i % count($habEmojis)] ?></span>
                <?= htmlspecialchars($hab['nome']) ?>
            </label>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php break;

// ── STEP 10 — Áreas de interesse ──────────────────────────────
case 10:
$todasAreas  = (new Candidato())->listarAreas();
$minhasAreas = array_column((new Candidato())->buscarAreas((int)($candidato['id'] ?? 0)), 'id');
$areaEmojis  = ['🗂️','💻','🏭','🚚','🛒','🏥','📚','🌾','📞','💰','📣','👥','💳','⚖️','🔨','🏗️','🍽️','🚛','🛡️','🧹'];
?>
<div class="step-header">
    <span class="step-emoji">🎯</span>
    <h2 class="step-title">Quais áreas te interessam?</h2>
    <p class="step-hint">Selecione as áreas em que você quer trabalhar.</p>
</div>
<div class="step-body">
    <div class="option-grid">
        <?php foreach ($todasAreas as $i => $area): ?>
        <div class="option-item">
            <input type="checkbox" id="area_<?= $area['id'] ?>" name="areas[]"
                   value="<?= $area['id'] ?>" <?= in_array($area['id'], $minhasAreas) ? 'checked' : '' ?>>
            <label for="area_<?= $area['id'] ?>" class="option-label">
                <span class="option-icon"><?= $areaEmojis[$i % count($areaEmojis)] ?></span>
                <?= htmlspecialchars($area['nome']) ?>
            </label>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php break;

// ── STEP 11 — Disponibilidade ─────────────────────────────────
case 11:
$dispAtual = explode(',', $candidato['disponibilidade'] ?? '');
$opcoes = [
    'integral'      => ['☀️',  'Período Integral'],
    'meio_periodo'  => ['🕑',  'Meio Período'],
    'noturno'       => ['🌙',  'Noturno'],
    'estagio'       => ['📓',  'Estágio'],
    'jovem_aprendiz'=> ['🌱',  'Jovem Aprendiz'],
    'temporario'    => ['⏰',  'Temporário'],
    'home_office'   => ['🏠',  'Home Office'],
    'hibrido'       => ['🔄',  'Híbrido'],
];
?>
<div class="step-header">
    <span class="step-emoji">📅</span>
    <h2 class="step-title">Qual sua disponibilidade?</h2>
    <p class="step-hint">Selecione todos os formatos que você aceita trabalhar.</p>
</div>
<div class="step-body">
    <div class="option-grid">
        <?php foreach ($opcoes as $val => [$icon, $label]): ?>
        <div class="option-item">
            <input type="checkbox" id="disp_<?= $val ?>" name="disponibilidade[]"
                   value="<?= $val ?>" <?= in_array($val, $dispAtual) ? 'checked' : '' ?>>
            <label for="disp_<?= $val ?>" class="option-label">
                <span class="option-icon"><?= $icon ?></span>
                <?= $label ?>
            </label>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php break;

// ── STEP 12 — Pretensão salarial ──────────────────────────────
case 12: ?>
<div class="step-header">
    <span class="step-emoji">💰</span>
    <h2 class="step-title">Qual sua pretensão salarial?</h2>
    <p class="step-hint">Opcional — informe o salário mínimo que você aceita. Deixe em branco se preferir não informar.</p>
</div>
<div class="step-body">
    <div class="form-group">
        <div class="salary-input-wrap">
            <span class="salary-prefix">R$</span>
            <input type="text" id="pretensao_salarial" name="pretensao_salarial"
                   class="form-control salary-input"
                   placeholder="0,00"
                   value="<?= $candidato['pretensao_salarial'] ? number_format($candidato['pretensao_salarial'], 2, ',', '.') : '' ?>">
        </div>
        <div class="salary-suggestions" aria-label="Sugestões rápidas de salário">
            <?php foreach ([1412, 2000, 2500, 3000, 4000, 5000] as $s): ?>
            <button type="button" class="salary-chip"
                    data-value="<?= number_format($s, 2, ',', '.') ?>">
                R$ <?= number_format($s, 0, ',', '.') ?>
            </button>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php break;

// ── STEP 13 — Declaração e finalização ───────────────────────
case 13: ?>
<div class="step-header">
    <span class="step-emoji">✅</span>
    <h2 class="step-title">Quase lá!</h2>
    <p class="step-hint">Antes de finalizar, leia e confirme a declaração abaixo.</p>
</div>
<div class="step-body">
    <div class="declaration-box" role="note">
        <p class="declaration-text">
            "As informações fornecidas devem ser verdadeiras. Informações falsas podem
            prejudicar processos seletivos e fazer com que empresas descartem sua candidatura."
        </p>
    </div>

    <label class="declaration-check-wrap" for="declaracao">
        <input type="checkbox" id="declaracao" name="declaracao" value="1" required
               aria-required="true">
        <span>Declaro que todas as informações fornecidas no meu perfil são verdadeiras e que estou ciente das consequências do fornecimento de informações falsas.</span>
    </label>
</div>
<?php break;

default: ?>
<div class="step-header">
    <span class="step-emoji">🎉</span>
    <h2 class="step-title">Perfil completo!</h2>
</div>
<?php endswitch; ?>
