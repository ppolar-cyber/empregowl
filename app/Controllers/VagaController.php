<?php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../Models/Vaga.php';
require_once __DIR__ . '/../Models/Candidato.php';
require_once __DIR__ . '/../Models/Candidatura.php';
require_once __DIR__ . '/../Models/Favorito.php';

class VagaController extends Controller
{
    private Vaga       $vagaModel;
    private Candidato  $candidatoModel;

    public function __construct()
    {
        $this->vagaModel      = new Vaga();
        $this->candidatoModel = new Candidato();
    }

    // ── Listagem com filtros ──────────────────────────────────
    public function index(): void
    {
        $filtros = [
            'titulo'       => trim($this->get('titulo')),
            'cidade'       => trim($this->get('cidade')),
            'area_id'      => (int) $this->get('area_id') ?: null,
            'tipo'         => trim($this->get('tipo')),
            'salario_min'  => $this->get('salario_min') !== '' ? (float) $this->get('salario_min') : null,
            'cnh'          => trim($this->get('cnh')),
            'empresa_nome' => trim($this->get('empresa')),
        ];
        // Remove valores vazios/null
        $filtros = array_filter($filtros, fn($v) => $v !== null && $v !== '' && $v !== 0);

        $pagina    = max(1, (int) $this->get('pagina', 1));
        $total     = $this->vagaModel->contar($filtros);
        $porPagina = 12;
        $vagas     = $this->vagaModel->buscar($filtros, $pagina, $porPagina);
        $areas     = $this->candidatoModel->listarAreas();

        // Se logado como candidato, pré-calcula compatibilidade
        $candidato = null;
        if (Session::isLoggedIn() && Session::getTipo() === 'candidato') {
            $candidato = $this->candidatoModel->buscarPorId(Session::get('candidato_id'));
        }

        if ($candidato) {
            foreach ($vagas as &$vaga) {
                $c = $this->vagaModel->calcularCompatibilidade($vaga, $candidato);
                $vaga['compatibilidade']  = $c['pct'];
                $vaga['detalhes_compat']  = $c['detalhes'];
            }
            unset($vaga);
        }

        $this->view('vagas/index', [
            'pageTitle'  => 'Buscar vagas',
            'vagas'      => $vagas,
            'filtros'    => $filtros,
            'areas'      => $areas,
            'pagina'     => $pagina,
            'total'      => $total,
            'porPagina'  => $porPagina,
            'candidato'  => $candidato,
        ]);
    }

    // ── Detalhe da vaga ───────────────────────────────────────
    public function detalhe(): void
    {
        $id   = (int) $this->get('id');
        $vaga = $this->vagaModel->buscarPorId($id);

        if (!$vaga || $vaga['status'] !== 'ativa') {
            $this->redirectWith('/vagas', 'error', 'Vaga não encontrada ou encerrada.');
        }

        $this->vagaModel->incrementarVisualizacao($id);

        $candidato     = null;
        $compat        = null;
        $jaCandidatou  = false;
        $ehFavorito    = false;

        if (Session::isLoggedIn() && Session::getTipo() === 'candidato') {
            $candidatoId  = Session::get('candidato_id');
            $candidato    = $this->candidatoModel->buscarPorId($candidatoId);
            $compat       = $this->vagaModel->calcularCompatibilidade($vaga, $candidato);
            $candModel    = new Candidatura();
            $jaCandidatou = $candModel->jaCandidatou($candidatoId, $id);
            $favModel     = new Favorito();
            $ehFavorito   = $favModel->ehFavorito($candidatoId, $id);
        }

        $this->view('vagas/detalhe', [
            'pageTitle'    => $vaga['titulo'],
            'vaga'         => $vaga,
            'candidato'    => $candidato,
            'compat'       => $compat,
            'jaCandidatou' => $jaCandidatou,
            'ehFavorito'   => $ehFavorito,
        ]);
    }

    // ── Candidatura ───────────────────────────────────────────
    public function candidatar(): void
    {
        Session::requireTipo('candidato', '/login');
        Session::verifyCsrf();

        $vagaId      = (int) $this->get('id');
        $candidatoId = Session::get('candidato_id');
        $vaga        = $this->vagaModel->buscarPorId($vagaId);

        if (!$vaga || $vaga['status'] !== 'ativa') {
            $this->redirectWith('/vagas', 'error', 'Esta vaga não está mais disponível.');
        }

        $candidato  = $this->candidatoModel->buscarPorId($candidatoId);
        $compat     = $this->vagaModel->calcularCompatibilidade($vaga, $candidato);
        $candModel  = new Candidatura();
        $ok         = $candModel->candidatar($candidatoId, $vagaId, $compat['pct']);

        if ($ok) {
            $this->redirectWith("/vagas/{$vagaId}", 'success', 'Candidatura enviada com sucesso! A empresa entrará em contato.');
        } else {
            $this->redirectWith("/vagas/{$vagaId}", 'info', 'Você já se candidatou a esta vaga.');
        }
    }
}
