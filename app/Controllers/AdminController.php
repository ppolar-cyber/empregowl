<?php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../Models/Usuario.php';
require_once __DIR__ . '/../Models/Empresa.php';
require_once __DIR__ . '/../Models/Vaga.php';
require_once __DIR__ . '/../Models/Candidato.php';

class AdminController extends Controller
{
    private Usuario   $usuarioModel;
    private Empresa   $empresaModel;
    private Vaga      $vagaModel;
    private Candidato $candidatoModel;

    public function __construct()
    {
        Session::requireTipo('admin', '/login');
        $this->usuarioModel   = new Usuario();
        $this->empresaModel   = new Empresa();
        $this->vagaModel      = new Vaga();
        $this->candidatoModel = new Candidato();
    }

    // ── Painel principal ──────────────────────────────────────
    public function index(): void
    {
        $stats = [
            'candidatos' => $this->candidatoModel->total(),
            'empresas'   => $this->empresaModel->totalAprovadas(),
            'vagas'      => $this->vagaModel->totalAtivas(),
            'usuarios'   => count($this->usuarioModel->listarTodos()),
        ];

        $empresasPendentes = array_filter(
            $this->empresaModel->listarTodas(),
            fn($e) => !$e['aprovada']
        );

        $this->view('admin/index', [
            'pageTitle'         => 'Painel administrativo',
            'stats'             => $stats,
            'empresasPendentes' => array_values($empresasPendentes),
        ]);
    }

    // ── Gerenciar empresas ────────────────────────────────────
    public function empresas(): void
    {
        $this->view('admin/empresas', [
            'pageTitle' => 'Gerenciar empresas',
            'empresas'  => $this->empresaModel->listarTodas(),
        ]);
    }

    public function aprovarEmpresa(): void
    {
        Session::verifyCsrf();
        $id = (int) $this->get('id');
        $this->empresaModel->aprovar($id);
        $this->redirectWith('/admin/empresas', 'success', 'Empresa aprovada com sucesso!');
    }

    public function removerEmpresa(): void
    {
        Session::verifyCsrf();
        $id = (int) $this->get('id');
        $emp = $this->empresaModel->buscarPorId($id);
        if ($emp) {
            // Remove o usuário (CASCADE apaga empresa, vagas, candidaturas)
            $this->usuarioModel->excluir($emp['usuario_id']);
            $this->redirectWith('/admin/empresas', 'success', 'Empresa removida.');
        } else {
            $this->redirectWith('/admin/empresas', 'error', 'Empresa não encontrada.');
        }
    }

    // ── Gerenciar usuários ────────────────────────────────────
    public function usuarios(): void
    {
        $this->view('admin/usuarios', [
            'pageTitle' => 'Gerenciar usuários',
            'usuarios'  => $this->usuarioModel->listarTodos(),
        ]);
    }

    public function removerUsuario(): void
    {
        Session::verifyCsrf();
        $id = (int) $this->get('id');
        // Impede remover a si mesmo
        if ($id === Session::getId()) {
            $this->redirectWith('/admin/usuarios', 'error', 'Você não pode remover sua própria conta.');
        }
        $this->usuarioModel->excluir($id);
        $this->redirectWith('/admin/usuarios', 'success', 'Usuário removido.');
    }

    // ── Gerenciar vagas ───────────────────────────────────────
    public function vagas(): void
    {
        $vagas = $this->vagaModel->buscar([], 1, 100);
        $this->view('admin/vagas', [
            'pageTitle' => 'Gerenciar vagas',
            'vagas'     => $vagas,
        ]);
    }

    public function excluirVaga(): void
    {
        Session::verifyCsrf();
        $id = (int) $this->get('id');
        $this->vagaModel->excluir($id);
        $this->redirectWith('/admin/vagas', 'success', 'Vaga excluída.');
    }
}
