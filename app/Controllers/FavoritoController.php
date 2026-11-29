<?php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../Models/Favorito.php';

class FavoritoController extends Controller
{
    private Favorito $model;

    public function __construct()
    {
        Session::requireTipo('candidato', '/login');
        $this->model = new Favorito();
    }

    public function index(): void
    {
        $candidatoId = Session::get('candidato_id');
        $favoritos   = $this->model->listarPorCandidato($candidatoId);

        $this->view('candidato/favoritos', [
            'pageTitle' => 'Vagas salvas',
            'favoritos' => $favoritos,
        ]);
    }

    public function toggle(): void
    {
        Session::verifyCsrf();

        $candidatoId = Session::get('candidato_id');
        $vagaId      = (int) $this->post('vaga_id');

        if (!$vagaId) {
            $this->json(['success' => false, 'message' => 'Vaga inválida.'], 400);
        }

        $favoritado = $this->model->toggle($candidatoId, $vagaId);
        $this->json(['success' => true, 'favoritado' => $favoritado]);
    }
}
