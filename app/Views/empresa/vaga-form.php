<?php require_once __DIR__ . '/../layouts/header.php'; ?>
<?php require_once __DIR__ . '/../layouts/navbar.php'; ?>

<main class="page-content">
<div class="container-sm">

    <div class="mb-4">
        <a href="<?= APP_URL ?>/empresa/dashboard" class="btn btn-ghost btn-sm">← Voltar</a>
        <h1 style="font-size:1.4rem; margin-top:.75rem">
            <?= $acao === 'nova' ? '📢 Publicar nova vaga' : '✏️ Editar vaga' ?>
        </h1>
    </div>

    <?php if (!empty($erros)): ?>
    <div class="alert alert-error mb-3">
        <?php foreach ($erros as $e): ?><p style="margin:0">❌ <?= htmlspecialchars($e) ?></p><?php endforeach; ?>
    </div>
    <?php endif; ?>

    <div class="card">
        <form method="POST"
              action="<?= $acao === 'nova'
                ? APP_URL . '/empresa/vagas/nova'
                : APP_URL . '/empresa/vagas/' . $vagaId . '/editar' ?>"
              data-once>
            <?= Session::csrfField() ?>

            <!-- Título e área -->
            <div class="grid grid-2 gap-2">
                <div class="form-group" style="grid-column:1/-1">
                    <label for="titulo" class="form-label">Título da vaga <span class="required">*</span></label>
                    <input type="text" id="titulo" name="titulo" class="form-control"
                           placeholder="Ex: Assistente Administrativo"
                           value="<?= htmlspecialchars($dados['titulo'] ?? '') ?>" required>
                </div>

                <div class="form-group">
                    <label for="area_id" class="form-label">Área <span class="required">*</span></label>
                    <select id="area_id" name="area_id" class="form-control form-select" required>
                        <option value="">Selecione...</option>
                        <?php foreach ($areas as $a): ?>
                        <option value="<?= $a['id'] ?>" <?= ($dados['area_id'] ?? '') == $a['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($a['nome']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="cidade" class="form-label">Cidade <span class="required">*</span></label>
                    <input type="text" id="cidade" name="cidade" class="form-control"
                           placeholder="Cidade da vaga"
                           value="<?= htmlspecialchars($dados['cidade'] ?? $empresa['cidade'] ?? '') ?>" required>
                </div>
            </div>

            <!-- Descrição -->
            <div class="form-group">
                <label for="descricao" class="form-label">Descrição da vaga <span class="required">*</span></label>
                <textarea id="descricao" name="descricao" class="form-control" rows="5"
                          placeholder="Descreva as atividades, responsabilidades e perfil desejado..." required><?= htmlspecialchars($dados['descricao'] ?? '') ?></textarea>
            </div>

            <!-- Salário e carga -->
            <div class="grid grid-2 gap-2">
                <div class="form-group">
                    <label for="salario_min" class="form-label">Salário mínimo (R$)</label>
                    <input type="number" id="salario_min" name="salario_min" class="form-control"
                           placeholder="Ex: 1500" min="0" step="50"
                           value="<?= htmlspecialchars($dados['salario_min'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="salario_max" class="form-label">Salário máximo (R$)</label>
                    <input type="number" id="salario_max" name="salario_max" class="form-control"
                           placeholder="Ex: 2500" min="0" step="50"
                           value="<?= htmlspecialchars($dados['salario_max'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="carga_horaria" class="form-label">Carga horária</label>
                    <input type="text" id="carga_horaria" name="carga_horaria" class="form-control"
                           placeholder="Ex: 44h semanais / Segunda a Sexta"
                           value="<?= htmlspecialchars($dados['carga_horaria'] ?? '') ?>">
                </div>
                <div class="form-group">
                    <label for="quantidade_vagas" class="form-label">Nº de vagas</label>
                    <input type="number" id="quantidade_vagas" name="quantidade_vagas" class="form-control"
                           min="1" value="<?= $dados['quantidade_vagas'] ?? 1 ?>">
                </div>
            </div>

            <!-- Benefícios -->
            <div class="form-group">
                <label for="beneficios" class="form-label">Benefícios</label>
                <textarea id="beneficios" name="beneficios" class="form-control" rows="2"
                          placeholder="Ex: Vale transporte, vale refeição, plano de saúde..."><?= htmlspecialchars($dados['beneficios'] ?? '') ?></textarea>
            </div>

            <div class="divider"></div>

            <!-- Tipo de vaga -->
            <div class="form-group">
                <label class="form-label">Tipo de vaga</label>
                <div class="checkbox-grid">
                    <?php
                    $tiposVaga = ['integral'=>'Integral','meio_periodo'=>'Meio período','noturno'=>'Noturno','estagio'=>'Estágio','jovem_aprendiz'=>'Jovem Aprendiz','temporario'=>'Temporário','home_office'=>'Home Office','hibrido'=>'Híbrido'];
                    $tiposSel  = explode(',', $dados['tipo'] ?? '');
                    foreach ($tiposVaga as $val => $lbl): ?>
                    <div class="form-check">
                        <input type="checkbox" id="tipo_<?= $val ?>" name="tipo[]"
                               value="<?= $val ?>" <?= in_array($val, $tiposSel) ? 'checked' : '' ?>>
                        <label for="tipo_<?= $val ?>"><?= $lbl ?></label>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="divider"></div>

            <!-- Requisitos -->
            <h3 style="font-size:1rem; font-weight:600; margin-bottom:1rem">Requisitos para compatibilidade</h3>

            <div class="grid grid-2 gap-2">
                <div class="form-group">
                    <label for="escolaridade_exigida" class="form-label">Escolaridade mínima</label>
                    <select id="escolaridade_exigida" name="escolaridade_exigida" class="form-control form-select">
                        <option value="">Não exigida</option>
                        <?php foreach (['fund_completo'=>'Ensino Fundamental','medio_completo'=>'Ensino Médio','tecnico'=>'Curso Técnico','superior'=>'Ensino Superior','pos_graduacao'=>'Pós-graduação'] as $val => $lbl): ?>
                        <option value="<?= $val ?>" <?= ($dados['escolaridade_exigida'] ?? '') === $val ? 'selected' : '' ?>><?= $lbl ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="cnh_exigida" class="form-label">CNH exigida</label>
                    <select id="cnh_exigida" name="cnh_exigida" class="form-control form-select">
                        <option value="">Não exigida</option>
                        <?php foreach (['A','B','AB','C','D','E'] as $cat): ?>
                        <option value="<?= $cat ?>" <?= ($dados['cnh_exigida'] ?? '') === $cat ? 'selected' : '' ?>><?= $cat ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="data_limite" class="form-label">Data limite para candidatura</label>
                    <input type="date" id="data_limite" name="data_limite" class="form-control"
                           value="<?= htmlspecialchars($dados['data_limite'] ?? '') ?>">
                </div>
            </div>

            <div style="display:flex; gap:1rem; flex-wrap:wrap">
                <div class="form-check">
                    <input type="checkbox" id="experiencia_exigida" name="experiencia_exigida" value="1"
                           <?= !empty($dados['experiencia_exigida']) ? 'checked' : '' ?>>
                    <label for="experiencia_exigida">Exige experiência profissional</label>
                </div>
                <div class="form-check">
                    <input type="checkbox" id="veiculo_exigido" name="veiculo_exigido" value="1"
                           <?= !empty($dados['veiculo_exigido']) ? 'checked' : '' ?>>
                    <label for="veiculo_exigido">Exige veículo próprio</label>
                </div>
            </div>

            <div class="divider"></div>

            <div style="display:flex; gap:1rem; justify-content:flex-end">
                <a href="<?= APP_URL ?>/empresa/dashboard" class="btn btn-ghost">Cancelar</a>
                <button type="submit" class="btn btn-primary btn-lg">
                    <?= $acao === 'nova' ? '📢 Publicar vaga' : '💾 Salvar alterações' ?>
                </button>
            </div>

        </form>
    </div>
</div>
</main>

<?php require_once __DIR__ . '/../layouts/footer.php'; ?>
