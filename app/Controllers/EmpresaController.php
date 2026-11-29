<?php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../Models/Empresa.php';
require_once __DIR__ . '/../Models/Vaga.php';
require_once __DIR__ . '/../Models/Candidato.php';
require_once __DIR__ . '/../Models/Candidatura.php';

class EmpresaController extends Controller
{
    private Empresa $empresaModel;
    private Vaga    $vagaModel;
    private array   $empresa;

    public function __construct()
    {
        Session::requireTipo('empresa', '/login');
        $this->empresaModel = new Empresa();
        $this->vagaModel    = new Vaga();

        $emp = $this->empresaModel->buscarPorUsuario(Session::getId());
        if (!$emp) { $this->redirect('/login'); }
        $this->empresa = $emp;
    }

    // ── Dashboard ─────────────────────────────────────────────
    public function dashboard(): void
    {
        $vagas = $this->vagaModel->buscarPorEmpresa($this->empresa['id']);
        $stats = $this->vagaModel->statsPorEmpresa($this->empresa['id']);

        $this->view('empresa/dashboard', [
            'pageTitle' => 'Dashboard — ' . $this->empresa['nome'],
            'empresa'   => $this->empresa,
            'vagas'     => $vagas,
            'stats'     => $stats,
        ]);
    }

    // ── Publicar vaga ─────────────────────────────────────────
    public function novaVaga(): void
    {
        if (!$this->empresa['aprovada']) {
            $this->redirectWith('/empresa/dashboard', 'error',
                'Sua empresa ainda não foi aprovada pelo administrador. Aguarde a liberação para publicar vagas.');
        }

        $erros = [];
        $dados = [];
        $areas = (new Candidato())->listarAreas();

        if ($this->isPost()) {
            Session::verifyCsrf();
            $dados = $this->coletarDadosVaga();
            $erros = $this->validarVaga($dados);

            if (empty($erros)) {
                $this->vagaModel->criar($this->empresa['id'], $dados);
                $this->redirectWith('/empresa/dashboard', 'success', 'Vaga publicada com sucesso!');
            }
        }

        $this->view('empresa/vaga-form', [
            'pageTitle' => 'Publicar vaga',
            'empresa'   => $this->empresa,
            'erros'     => $erros,
            'dados'     => $dados,
            'areas'     => $areas,
            'acao'      => 'nova',
        ]);
    }

    // ── Editar vaga ───────────────────────────────────────────
    public function editarVaga(): void
    {
        $id   = (int) $this->get('id');
        $vaga = $this->vagaModel->buscarPorId($id);

        if (!$vaga || $vaga['empresa_id'] != $this->empresa['id']) {
            $this->redirectWith('/empresa/dashboard', 'error', 'Vaga não encontrada.');
        }

        $erros = [];
        $areas = (new Candidato())->listarAreas();
        $dados = $vaga; // pré-preenche com dados existentes

        if ($this->isPost()) {
            Session::verifyCsrf();
            $dados = $this->coletarDadosVaga();
            $erros = $this->validarVaga($dados);

            if (empty($erros)) {
                $this->vagaModel->atualizar($id, $dados);
                $this->redirectWith('/empresa/dashboard', 'success', 'Vaga atualizada com sucesso!');
            }
        }

        $this->view('empresa/vaga-form', [
            'pageTitle' => 'Editar vaga',
            'empresa'   => $this->empresa,
            'erros'     => $erros,
            'dados'     => $dados,
            'areas'     => $areas,
            'acao'      => 'editar',
            'vagaId'    => $id,
        ]);
    }

    // ── Excluir vaga ──────────────────────────────────────────
    public function excluirVaga(): void
    {
        Session::verifyCsrf();
        $id   = (int) $this->get('id');
        $vaga = $this->vagaModel->buscarPorId($id);

        if ($vaga && $vaga['empresa_id'] == $this->empresa['id']) {
            $this->vagaModel->excluir($id);
            $this->redirectWith('/empresa/dashboard', 'success', 'Vaga excluída.');
        } else {
            $this->redirectWith('/empresa/dashboard', 'error', 'Vaga não encontrada.');
        }
    }

    // ── Encerrar vaga ─────────────────────────────────────────
    public function encerrarVaga(): void
    {
        Session::verifyCsrf();
        $id   = (int) $this->get('id');
        $vaga = $this->vagaModel->buscarPorId($id);

        if ($vaga && $vaga['empresa_id'] == $this->empresa['id']) {
            $this->vagaModel->encerrar($id);
            $this->redirectWith('/empresa/dashboard', 'success', 'Vaga encerrada.');
        } else {
            $this->redirectWith('/empresa/dashboard', 'error', 'Vaga não encontrada.');
        }
    }

    // ── Candidatos da vaga ────────────────────────────────────
    public function candidatos(): void
    {
        $id   = (int) $this->get('id');
        $vaga = $this->vagaModel->buscarPorId($id);

        if (!$vaga || $vaga['empresa_id'] != $this->empresa['id']) {
            $this->redirectWith('/empresa/dashboard', 'error', 'Vaga não encontrada.');
        }

        $candModel  = new Candidatura();
        $candidatos = $candModel->buscarPorVaga($id);

        // Marca como "visualizado" todos que ainda estão "pendente"
        foreach ($candidatos as $c) {
            if ($c['status'] === 'pendente') {
                $candModel->atualizarStatus($c['id'], 'visualizado');
            }
        }
        // Recarrega com status atualizado
        $candidatos = $candModel->buscarPorVaga($id);

        $this->view('empresa/candidatos', [
            'pageTitle'  => 'Candidatos — ' . $vaga['titulo'],
            'empresa'    => $this->empresa,
            'vaga'       => $vaga,
            'candidatos' => $candidatos,
        ]);
    }

    // ── Atualizar status de candidatura ───────────────────────
    public function atualizarCandidatura(): void
    {
        Session::verifyCsrf();

        $candId = (int) $this->get('id');
        $status = trim($this->post('status'));
        $vagaId = (int) $this->post('vaga_id');

        $statusPermitidos = ['aprovado', 'reprovado', 'visualizado', 'pendente'];
        if (!in_array($status, $statusPermitidos)) {
            $this->redirectWith(
                '/empresa/vagas/' . $vagaId . '/candidatos',
                'error', 'Status inválido.'
            );
        }

        $candModel   = new Candidatura();
        $candidatura = $candModel->buscarPorId($candId);

        // Garante que a candidatura pertence a uma vaga desta empresa
        if (!$candidatura || $candidatura['empresa_id'] != $this->empresa['id']) {
            $this->redirectWith(
                '/empresa/vagas/' . $vagaId . '/candidatos',
                'error', 'Candidatura não encontrada.'
            );
        }

        $candModel->atualizarStatus($candId, $status);

        $labels = [
            'aprovado'   => 'Candidato aprovado com sucesso!',
            'reprovado'  => 'Candidato marcado como não selecionado.',
            'visualizado'=> 'Status atualizado.',
            'pendente'   => 'Status atualizado.',
        ];

        $this->redirectWith(
            '/empresa/vagas/' . $vagaId . '/candidatos',
            'success',
            $labels[$status]
        );
    }

    // ── Perfil completo do candidato (JSON para modal AJAX) ───
    public function perfilCandidato(): void
    {
        $candId    = (int) $this->get('id');
        $candModel = new Candidatura();

        // Verifica se existe candidatura deste candidato em alguma vaga desta empresa
        $tem = $candModel->candidatoNaEmpresa($candId, $this->empresa['id']);

        if (!$tem) {
            http_response_code(403);
            header('Content-Type: application/json');
            echo json_encode(['error' => 'Não autorizado']);
            exit;
        }

        $perfil = $candModel->perfilCompleto($candId);

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($perfil ?: ['error' => 'Perfil não encontrado']);
        exit;
    }

    // ── Perfil da empresa ─────────────────────────────────────
    public function perfil(): void
    {
        $this->view('empresa/perfil', [
            'pageTitle' => 'Perfil da empresa',
            'empresa'   => $this->empresa,
        ]);
    }

    // ── Upload de foto/logo ───────────────────────────────────
    public function uploadFoto(): void
    {
        Session::verifyCsrf();
        $empresaId = $this->empresa['id'];

        if (empty($_FILES['foto']['tmp_name'])) {
            $this->redirectWith('/empresa/perfil', 'error', 'Nenhuma foto enviada.');
        }

        $arquivo = $this->processarUpload($_FILES['foto'], 'emp_' . $empresaId);

        if (!$arquivo) {
            $this->redirectWith('/empresa/perfil', 'error', 'Formato inválido. Use JPG, PNG ou WebP (máx. 2MB).');
        }

        // Remove logo anterior
        if (!empty($this->empresa['foto'])) {
            $anterior = __DIR__ . '/../../public/assets/uploads/avatars/' . $this->empresa['foto'];
            if (file_exists($anterior)) @unlink($anterior);
        }

        $this->empresaModel->atualizarFoto($empresaId, $arquivo);
        Session::set('usuario_foto', $arquivo); // atualiza navbar imediatamente
        $this->redirectWith('/empresa/perfil', 'success', 'Logo atualizada com sucesso!');
    }

    // ── Salvar "Sobre" ────────────────────────────────────────
    public function salvarSobre(): void
    {
        Session::verifyCsrf();
        $website  = $this->sanitizarUrl($this->post('website'));
        $fundacao = (int) $this->post('fundacao');

        $this->empresaModel->atualizar($this->empresa['id'], array_merge($this->empresa, [
            'descricao'    => mb_substr(trim($this->post('descricao')), 0, 2000) ?: null,
            'area_atuacao' => trim($this->post('area_atuacao')) ?: null,
            'porte'        => trim($this->post('porte'))        ?: null,
            'website'      => $website                          ?: null,
            'fundacao'     => ($fundacao >= 1900 && $fundacao <= (int)date('Y')) ? $fundacao : null,
        ]));

        $this->redirectWith('/empresa/perfil', 'success', 'Informações atualizadas!');
    }

    // ── Salvar dados cadastrais ───────────────────────────────
    public function salvarDados(): void
    {
        Session::verifyCsrf();

        $nome = trim($this->post('nome'));
        if (strlen($nome) < 2) {
            $this->redirectWith('/empresa/perfil', 'error', 'Informe o nome da empresa.');
        }

        $this->empresaModel->atualizar($this->empresa['id'], array_merge($this->empresa, [
            'nome'     => $nome,
            'cnpj'     => trim($this->post('cnpj'))     ?: null,
            'cidade'   => trim($this->post('cidade'))   ?: null,
            'estado'   => trim($this->post('estado'))   ?: null,
            'telefone' => trim($this->post('telefone')) ?: null,
        ]));

        Session::set('usuario_nome', $nome);
        $this->redirectWith('/empresa/perfil', 'success', 'Dados atualizados!');
    }

    // ── atualizarPerfil (rota legada) ─────────────────────────
    public function atualizarPerfil(): void
    {
        Session::verifyCsrf();
        $this->empresaModel->atualizar($this->empresa['id'], array_merge($this->empresa, [
            'nome'         => trim($this->post('nome')),
            'cnpj'         => trim($this->post('cnpj'))         ?: null,
            'cidade'       => trim($this->post('cidade'))       ?: null,
            'estado'       => trim($this->post('estado'))       ?: null,
            'telefone'     => trim($this->post('telefone'))     ?: null,
            'descricao'    => trim($this->post('descricao'))    ?: null,
            'area_atuacao' => trim($this->post('area_atuacao')) ?: null,
        ]));
        $this->redirectWith('/empresa/perfil', 'success', 'Perfil atualizado.');
    }

    // ── Upload helper ─────────────────────────────────────────
    private function processarUpload(array $file, string $prefixo): string|false
    {
        $maxBytes = 2 * 1024 * 1024;
        $tiposOk  = ['image/jpeg','image/png','image/webp'];
        $extsOk   = ['jpg','jpeg','png','webp'];

        if ($file['error'] !== UPLOAD_ERR_OK) return false;
        if ($file['size']  >  $maxBytes)       return false;

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);
        if (!in_array($mime, $tiposOk)) return false;

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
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
        if (!preg_match('/^https?:\/\//i', $url)) return '';
        return filter_var($url, FILTER_VALIDATE_URL) ? $url : '';
    }

    // ── Helpers ───────────────────────────────────────────────

    private function coletarDadosVaga(): array
    {
        return [
            'titulo'               => trim($this->post('titulo')),
            'descricao'            => trim($this->post('descricao')),
            'cidade'               => trim($this->post('cidade')),
            'estado'               => trim($this->post('estado')),
            'area_id'              => (int)  $this->post('area_id'),
            'salario_min'          => $this->post('salario_min'),
            'salario_max'          => $this->post('salario_max'),
            'beneficios'           => trim($this->post('beneficios')),
            'escolaridade_exigida' => $this->post('escolaridade_exigida'),
            'experiencia_exigida'  => $this->post('experiencia_exigida') ? 1 : 0,
            'cnh_exigida'          => $this->post('cnh_exigida'),
            'veiculo_exigido'      => $this->post('veiculo_exigido') ? 1 : 0,
            'carga_horaria'        => trim($this->post('carga_horaria')),
            'quantidade_vagas'     => (int) $this->post('quantidade_vagas') ?: 1,
            'tipo'                 => is_array($_POST['tipo'] ?? null)
                                        ? implode(',', array_filter($_POST['tipo']))
                                        : $this->post('tipo'),
            'data_limite'          => $this->post('data_limite') ?: null,
        ];
    }

    private function validarVaga(array $d): array
    {
        $erros = [];
        if (empty($d['titulo']))   $erros[] = 'Informe o título da vaga.';
        if (empty($d['descricao'])) $erros[] = 'Informe a descrição da vaga.';
        if (empty($d['cidade']))   $erros[] = 'Informe a cidade da vaga.';
        if (empty($d['area_id']))  $erros[] = 'Selecione a área da vaga.';
        return $erros;
    }
}
