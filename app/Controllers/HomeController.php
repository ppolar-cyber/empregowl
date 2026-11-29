<?php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../Models/Vaga.php';

class HomeController extends Controller
{
    public function index(): void
    {
        // Redireciona usuários logados para sua área
        if (Session::isLoggedIn()) {
            $tipo = Session::getTipo();
            match ($tipo) {
                'candidato' => $this->redirect('/candidato/recomendadas'),
                'empresa'   => $this->redirect('/empresa/dashboard'),
                'admin'     => $this->redirect('/admin'),
                default     => null,
            };
        }

        // Busca algumas vagas ativas para exibir na landing
        $vagaModel = new Vaga();
        $vagasDestaque = $vagaModel->buscarDestaque(6);

        $this->view('home/index', [
            'pageTitle'    => 'Encontre seu próximo emprego',
            'vagasDestaque' => $vagasDestaque,
        ]);
    }

    public function sobre(): void
    {
        $this->view('home/sobre', ['pageTitle' => 'Sobre o Projeto']);
    }
}
