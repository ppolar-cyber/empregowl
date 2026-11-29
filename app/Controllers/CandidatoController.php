<?php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../Models/Candidato.php';
require_once __DIR__ . '/../Models/Vaga.php';

class CandidatoController extends Controller
{
    private Candidato $model;

    public function __construct()
    {
        Session::requireTipo('candidato', '/login');
        $this->model = new Candidato();
    }

    // ── Onboarding (view principal) ───────────────────────────
    public function onboarding(): void
    {
        $candidatoId = Session::get('candidato_id');
        $candidato   = $this->model->buscarPorId($candidatoId);

        // Candidato_id não está na sessão ainda? Cria o registro
        if (!$candidato && $candidatoId) {
            // Sessão corrompida — volta para login
            Session::destroy();
            $this->redirect('/login');
        }

        // Se já concluiu, manda para as recomendações
        if ($candidato && $candidato['onboarding_completo']) {
            $this->redirect('/candidato/recomendadas');
        }

        $step = (int) ($candidato['onboarding_step'] ?? 1);
        if ($step < 1) $step = 1;
        if ($step > 13) $step = 13;

        $this->view('candidato/onboarding', [
            'pageTitle' => 'Complete seu perfil',
            'extraCss'  => 'onboarding.css',
            'extraJs'   => 'onboarding.js',
            'step'      => $step,
            'total'     => 13,
            'candidato' => $candidato,
            'stepHtml'  => $this->renderStepHtml($step, $candidato),
        ]);
    }

    // ── Salvar step (AJAX POST) ───────────────────────────────
    public function salvarStep(): void
    {
        Session::verifyCsrf();

        $candidatoId = Session::get('candidato_id');
        $candidato   = $this->model->buscarPorId($candidatoId);
        $step        = (int) $this->post('step', 1);
        $direction   = $this->post('direction', 'next');

        if ($direction === 'back') {
            $nextStep = max(1, $step - 1);
            $this->model->atualizarStep($candidatoId, ['onboarding_step' => $nextStep]);
            $candidato = $this->model->buscarPorId($candidatoId);
            $this->json([
                'success'  => true,
                'nextStep' => $nextStep,
                'html'     => $this->renderStepHtml($nextStep, $candidato),
            ]);
            return; // <-- BUG CORRIGIDO: sem return o código continuava executando
        }

        // Processa dados do step atual
        $erros = $this->processarStep($step, $candidatoId);

        if (!empty($erros)) {
            $this->json(['success' => false, 'message' => implode(' ', $erros)]);
            return;
        }

        // Step 13 = finalizar
        if ($step === 13) {
            $this->model->marcarOnboardingCompleto($candidatoId);
            $this->json([
                'success'  => true,
                'finished' => true,
                'redirect' => APP_URL . '/candidato/recomendadas',
            ]);
            return;
        }

        $nextStep  = $step + 1;
        $this->model->atualizarStep($candidatoId, ['onboarding_step' => $nextStep]);
        $candidato = $this->model->buscarPorId($candidatoId);

        $this->json([
            'success'  => true,
            'nextStep' => $nextStep,
            'html'     => $this->renderStepHtml($nextStep, $candidato),
        ]);
    }

    // ── Processar dados de cada step ──────────────────────────
    private function processarStep(int $step, int $candidatoId): array
    {
        $erros = [];

        switch ($step) {
            case 1:
                $nome = trim($this->post('nome'));
                if (strlen($nome) < 2) { $erros[] = 'Informe seu nome.'; break; }
                $this->model->atualizarStep($candidatoId, ['nome' => $nome]);
                Session::set('usuario_nome', $nome);
                break;

            case 2:
                $idade = (int) $this->post('idade');
                if ($idade < 14 || $idade > 99) { $erros[] = 'Idade inválida.'; break; }
                $this->model->atualizarStep($candidatoId, ['idade' => $idade]);
                break;

            case 3:
                $cidade = trim($this->post('cidade'));
                $estado = trim($this->post('estado'));
                if (strlen($cidade) < 2) { $erros[] = 'Informe a cidade.'; break; }
                $this->model->atualizarStep($candidatoId, ['cidade' => $cidade, 'estado' => $estado]);
                break;

            case 4: // Escolaridade
                $this->model->atualizarStep($candidatoId, [
                    'fund_completo' => (int) (bool) $this->post('fund_completo'),
                    'medio_completo'=> (int) (bool) $this->post('medio_completo'),
                    'tecnico'       => (int) (bool) $this->post('tecnico'),
                    'superior'      => (int) (bool) $this->post('superior'),
                    'pos_graduacao' => (int) (bool) $this->post('pos_graduacao'),
                ]);
                break;

            case 5: // CNH
                $cnh = $_POST['cnh'] ?? null;
                $cnhVal = null;
                if (!empty($cnh) && is_array($cnh)) {
                    $cnhVal = implode(',', array_filter($cnh));
                } elseif (!empty($cnh) && $cnh !== 'nenhuma') {
                    $cnhVal = $cnh;
                }
                $this->model->atualizarStep($candidatoId, ['cnh' => $cnhVal]);
                break;

            case 6: // Veículo
                $this->model->atualizarStep($candidatoId, [
                    'veiculo_proprio' => (int) ($this->post('veiculo_proprio') === 'sim'),
                ]);
                break;

            case 7: // Experiências
                $this->model->removerExperiencias($candidatoId);
                $empresas    = $_POST['exp_empresa']    ?? [];
                $cargos      = $_POST['exp_cargo']      ?? [];
                $tempos      = $_POST['exp_tempo']      ?? [];
                $descricoes  = $_POST['exp_descricao']  ?? [];
                foreach ($empresas as $i => $emp) {
                    if (empty(trim($emp))) continue;
                    $this->model->adicionarExperiencia($candidatoId, [
                        'empresa'   => trim($emp),
                        'cargo'     => trim($cargos[$i] ?? ''),
                        'tempo'     => trim($tempos[$i] ?? ''),
                        'descricao' => trim($descricoes[$i] ?? ''),
                    ]);
                }
                break;

            case 8: // Cursos
                $this->model->removerCursos($candidatoId);
                $nomes  = $_POST['curso_nome'] ?? [];
                $insts  = $_POST['curso_inst'] ?? [];
                $anos   = $_POST['curso_ano']  ?? [];
                foreach ($nomes as $i => $nome) {
                    if (empty(trim($nome))) continue;
                    $this->model->adicionarCurso($candidatoId, [
                        'nome'        => trim($nome),
                        'instituicao' => trim($insts[$i] ?? ''),
                        'ano'         => !empty($anos[$i]) ? (int) $anos[$i] : null,
                    ]);
                }
                break;

            case 9: // Habilidades
                $ids = array_map('intval', $_POST['habilidades'] ?? []);
                $this->model->sincronizarHabilidades($candidatoId, $ids);
                break;

            case 10: // Áreas de interesse
                $ids = array_map('intval', $_POST['areas'] ?? []);
                $this->model->sincronizarAreas($candidatoId, $ids);
                break;

            case 11: // Disponibilidade
                $disp = $_POST['disponibilidade'] ?? [];
                $dispVal = is_array($disp) ? implode(',', array_filter($disp)) : '';
                $this->model->atualizarStep($candidatoId, ['disponibilidade' => $dispVal ?: null]);
                break;

            case 12: // Pretensão salarial
                $salario = $this->post('pretensao_salarial');
                $salario = $salario !== '' ? (float) preg_replace('/[^\d.,]/', '', str_replace(',', '.', $salario)) : null;
                $this->model->atualizarStep($candidatoId, ['pretensao_salarial' => $salario]);
                break;

            case 13: // Declaração de veracidade
                if (empty($_POST['declaracao'])) {
                    $erros[] = 'Você precisa declarar que as informações são verdadeiras.';
                    break;
                }
                $this->model->atualizarStep($candidatoId, [
                    'declarou_veracidade' => 1,
                    'declarou_em'         => date('Y-m-d H:i:s'),
                ]);
                break;
        }

        return $erros;
    }

    // ── Gera HTML de cada step (retornado via AJAX) ───────────
    private function renderStepHtml(int $step, ?array $c): string
    {
        ob_start();
        $candidato = $c; // expõe $candidato para o include
        // $step já está disponível no escopo — mas garantimos explicitamente
        include __DIR__ . '/../Views/candidato/onboarding-steps.php';
        return ob_get_clean();
    }

    // ── Dashboard do candidato ────────────────────────────────
    public function dashboard(): void
    {
        $candidatoId = Session::get('candidato_id');
        $candidato   = $this->model->buscarPorId($candidatoId);

        if (!$candidato || !$candidato['onboarding_completo']) {
            $this->redirect('/onboarding');
        }

        $vagaModel    = new Vaga();
        $recomendadas = $vagaModel->buscarRecomendadas($candidatoId, $candidato, 3);

        $this->view('candidato/dashboard', [
            'pageTitle'   => 'Meu painel',
            'candidato'   => $candidato,
            'recomendadas'=> $recomendadas,
        ]);
    }

    // ── Vagas recomendadas ────────────────────────────────────
    public function recomendadas(): void
    {
        $candidatoId = Session::get('candidato_id');
        $candidato   = $this->model->buscarPorId($candidatoId);

        // Onboarding não concluído — mostra página de boas-vindas simples
        // (não redireciona de volta para /onboarding pois causaria loop se
        //  recomendadas for o destino padrão pós-login)
        if (!$candidato) {
            Session::destroy();
            $this->redirect('/login');
        }

        if (!$candidato['onboarding_completo']) {
            $this->redirect('/onboarding');
        }

        $vagaModel = new Vaga();
        $vagas     = $vagaModel->buscarRecomendadas($candidatoId, $candidato, 50);

        $this->view('candidato/recomendadas', [
            'pageTitle' => 'Vagas para você',
            'candidato' => $candidato,
            'vagas'     => $vagas,
        ]);
    }

    // ── Perfil ────────────────────────────────────────────────
    public function perfil(): void
    {
        $candidatoId  = Session::get('candidato_id');
        $candidato    = $this->model->buscarPorId($candidatoId);
        $habilidades  = $this->model->buscarHabilidades($candidatoId);
        $areas        = $this->model->buscarAreas($candidatoId);
        $experiencias = $this->model->buscarExperiencias($candidatoId);
        $cursos       = $this->model->buscarCursos($candidatoId);

        $this->view('candidato/perfil', [
            'pageTitle'      => 'Meu perfil',
            'candidato'      => $candidato,
            'habilidades'    => $habilidades,
            'areas'          => $areas,
            'experiencias'   => $experiencias,
            'cursos'         => $cursos,
            'candidatoModel' => $this->model,
        ]);
    }

    // ── Upload de foto ────────────────────────────────────────
    public function uploadFoto(): void
    {
        Session::verifyCsrf();
        $candidatoId = Session::get('candidato_id');

        if (empty($_FILES['foto']['tmp_name'])) {
            $this->redirectWith('/candidato/perfil', 'error', 'Nenhuma foto enviada.');
        }

        $arquivo = $this->processarUpload($_FILES['foto'], 'cand_' . $candidatoId);

        if (!$arquivo) {
            $this->redirectWith('/candidato/perfil', 'error', 'Formato inválido. Use JPG, PNG ou WebP (máx. 2MB).');
        }

        // Remove foto anterior se existir
        $candidato = $this->model->buscarPorId($candidatoId);
        if (!empty($candidato['foto'])) {
            $anterior = __DIR__ . '/../../public/assets/uploads/avatars/' . $candidato['foto'];
            if (file_exists($anterior)) @unlink($anterior);
        }

        $this->model->atualizarFoto($candidatoId, $arquivo);
        Session::set('usuario_foto', $arquivo); // atualiza navbar imediatamente
        $this->redirectWith('/candidato/perfil', 'success', 'Foto atualizada com sucesso!');
    }

    // ── Salvar "Sobre mim" ────────────────────────────────────
    public function salvarSobre(): void
    {
        Session::verifyCsrf();
        $candidatoId = Session::get('candidato_id');

        $bio       = mb_substr(trim($this->post('bio')), 0, 1000);
        $linkedin  = $this->sanitizarUrl($this->post('linkedin'));
        $github    = $this->sanitizarUrl($this->post('github'));
        $portfolio = $this->sanitizarUrl($this->post('portfolio'));

        $this->model->atualizarStep($candidatoId, [
            'bio'       => $bio       ?: null,
            'linkedin'  => $linkedin  ?: null,
            'github'    => $github    ?: null,
            'portfolio' => $portfolio ?: null,
        ]);

        $this->redirectWith('/candidato/perfil', 'success', 'Apresentação atualizada!');
    }

    // ── Salvar dados pessoais ─────────────────────────────────
    public function salvarDados(): void
    {
        Session::verifyCsrf();
        $candidatoId = Session::get('candidato_id');

        $nome = trim($this->post('nome'));
        if (strlen($nome) < 2) {
            $this->redirectWith('/candidato/perfil', 'error', 'Informe um nome válido.');
        }

        $idade   = (int) $this->post('idade');
        $salario = $this->post('pretensao_salarial');
        $salario = $salario !== '' ? (float) $salario : null;

        $cnh = trim($this->post('cnh'));

        $this->model->atualizarStep($candidatoId, [
            'nome'               => $nome,
            'telefone'           => trim($this->post('telefone')) ?: null,
            'idade'              => ($idade >= 14 && $idade <= 99) ? $idade : null,
            'cidade'             => trim($this->post('cidade'))   ?: null,
            'estado'             => trim($this->post('estado'))   ?: null,
            'pretensao_salarial' => $salario,
            'cnh'                => $cnh ?: null,
            'veiculo_proprio'    => (int) $this->post('veiculo_proprio'),
            'fund_completo'      => (int) (bool) $this->post('fund_completo'),
            'medio_completo'     => (int) (bool) $this->post('medio_completo'),
            'tecnico'            => (int) (bool) $this->post('tecnico'),
            'superior'           => (int) (bool) $this->post('superior'),
            'pos_graduacao'      => (int) (bool) $this->post('pos_graduacao'),
        ]);

        Session::set('usuario_nome', $nome);
        $this->redirectWith('/candidato/perfil', 'success', 'Dados pessoais atualizados!');
    }

    // ── Salvar habilidades ────────────────────────────────────
    public function salvarHabilidades(): void
    {
        Session::verifyCsrf();
        $candidatoId = Session::get('candidato_id');
        $ids = array_map('intval', $_POST['habilidades'] ?? []);
        $this->model->sincronizarHabilidades($candidatoId, $ids);
        $this->redirectWith('/candidato/perfil#tab-habilidades', 'success', 'Habilidades atualizadas!');
    }

    // ── Salvar experiências ───────────────────────────────────
    public function salvarExperiencias(): void
    {
        Session::verifyCsrf();
        $candidatoId = Session::get('candidato_id');

        $this->model->removerExperiencias($candidatoId);

        $empresas   = $_POST['exp_empresa']   ?? [];
        $cargos     = $_POST['exp_cargo']     ?? [];
        $tempos     = $_POST['exp_tempo']     ?? [];
        $descricoes = $_POST['exp_descricao'] ?? [];

        foreach ($empresas as $i => $emp) {
            if (empty(trim($emp))) continue;
            $this->model->adicionarExperiencia($candidatoId, [
                'empresa'   => trim($emp),
                'cargo'     => trim($cargos[$i]     ?? ''),
                'tempo'     => trim($tempos[$i]     ?? '') ?: null,
                'descricao' => trim($descricoes[$i] ?? '') ?: null,
            ]);
        }

        $this->redirectWith('/candidato/perfil', 'success', 'Experiências atualizadas!');
    }

    // ── Salvar cursos ─────────────────────────────────────────
    public function salvarCursos(): void
    {
        Session::verifyCsrf();
        $candidatoId = Session::get('candidato_id');

        $this->model->removerCursos($candidatoId);

        $nomes = $_POST['curso_nome'] ?? [];
        $insts = $_POST['curso_inst'] ?? [];
        $anos  = $_POST['curso_ano']  ?? [];

        foreach ($nomes as $i => $nome) {
            if (empty(trim($nome))) continue;
            $this->model->adicionarCurso($candidatoId, [
                'nome'        => trim($nome),
                'instituicao' => trim($insts[$i] ?? '') ?: null,
                'ano'         => !empty($anos[$i]) ? (int) $anos[$i] : null,
            ]);
        }

        $this->redirectWith('/candidato/perfil', 'success', 'Cursos atualizados!');
    }

    // ── Salvar preferências (áreas + disponibilidade) ─────────
    public function salvarPreferencias(): void
    {
        Session::verifyCsrf();
        $candidatoId = Session::get('candidato_id');

        $ids  = array_map('intval', $_POST['areas'] ?? []);
        $this->model->sincronizarAreas($candidatoId, $ids);

        $disp    = $_POST['disponibilidade'] ?? [];
        $dispVal = is_array($disp) ? implode(',', array_filter($disp)) : '';
        $this->model->atualizarStep($candidatoId, ['disponibilidade' => $dispVal ?: null]);

        $this->redirectWith('/candidato/perfil', 'success', 'Preferências atualizadas!');
    }

    // ── Helpers de upload ─────────────────────────────────────
    private function processarUpload(array $file, string $prefixo): string|false
    {
        $maxBytes  = 2 * 1024 * 1024; // 2 MB
        $tiposOk   = ['image/jpeg', 'image/png', 'image/webp'];
        $extsOk    = ['jpg', 'jpeg', 'png', 'webp'];

        if ($file['error'] !== UPLOAD_ERR_OK)   return false;
        if ($file['size']  >  $maxBytes)         return false;

        // Verifica MIME real (não confia no $_FILES['type'])
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        if (!in_array($mime, $tiposOk)) return false;

        $ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $extsOk)) return false;

        $nomeArquivo = $prefixo . '_' . time() . '.' . $ext;
        $destino     = __DIR__ . '/../../public/assets/uploads/avatars/' . $nomeArquivo;

        if (!move_uploaded_file($file['tmp_name'], $destino)) return false;

        return $nomeArquivo;
    }

    private function sanitizarUrl(string $url): string
    {
        $url = trim($url);
        if (empty($url)) return '';
        // Aceita apenas http e https
        if (!preg_match('/^https?:\/\//i', $url)) return '';
        return filter_var($url, FILTER_VALIDATE_URL) ? $url : '';
    }

    // ── atualizarPerfil (rota legada — redireciona para /dados) ──
    public function atualizarPerfil(): void
    {
        Session::verifyCsrf();
        $candidatoId = Session::get('candidato_id');
        $this->model->atualizarStep($candidatoId, [
            'nome'     => trim($this->post('nome')),
            'cidade'   => trim($this->post('cidade'))   ?: null,
            'estado'   => trim($this->post('estado'))   ?: null,
            'telefone' => trim($this->post('telefone')) ?: null,
        ]);
        $this->redirectWith('/candidato/perfil', 'success', 'Perfil atualizado com sucesso.');
    }
}
