<?php

/**
 * Ponto de entrada da aplicação
 * Toda requisição passa aqui (via .htaccess rewrite).
 */

// ── Autoload manual dos arquivos core e config ───────────────
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';

require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../core/Model.php';
require_once __DIR__ . '/../core/Session.php';
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Router.php';

// ── Iniciar sessão ───────────────────────────────────────────
Session::start();

// ── Instanciar roteador e definir rotas ──────────────────────
$router = new Router();

// --- Páginas públicas ---
$router->get('/',                  'HomeController',      'index');
$router->get('/sobre',             'HomeController',      'sobre');

// --- Autenticação ---
$router->any('/login',             'AuthController',      'login');
$router->get('/logout',            'AuthController',      'logout');
$router->any('/cadastro',          'AuthController',      'escolha');
$router->any('/cadastro/empresa',  'AuthController',      'cadastroEmpresa');
$router->any('/cadastro/candidato','AuthController',      'cadastroCandidato');

// --- Onboarding do candidato ---
$router->any('/onboarding',        'CandidatoController', 'onboarding');
$router->post('/onboarding/salvar','CandidatoController', 'salvarStep');

// --- Área do candidato ---
$router->get('/candidato/dashboard',           'CandidatoController', 'dashboard');
$router->get('/candidato/perfil',              'CandidatoController', 'perfil');
$router->post('/candidato/perfil',             'CandidatoController', 'atualizarPerfil');
$router->post('/candidato/perfil/foto',        'CandidatoController', 'uploadFoto');
$router->post('/candidato/perfil/sobre',       'CandidatoController', 'salvarSobre');
$router->post('/candidato/perfil/dados',       'CandidatoController', 'salvarDados');
$router->post('/candidato/perfil/habilidades', 'CandidatoController', 'salvarHabilidades');
$router->post('/candidato/perfil/experiencias','CandidatoController', 'salvarExperiencias');
$router->post('/candidato/perfil/cursos',      'CandidatoController', 'salvarCursos');
$router->post('/candidato/perfil/preferencias','CandidatoController', 'salvarPreferencias');
$router->get('/candidato/recomendadas',        'CandidatoController', 'recomendadas');
$router->get('/candidato/favoritos',           'FavoritoController',  'index');
$router->post('/candidato/favorito/toggle',    'FavoritoController',  'toggle');

// --- Vagas ---
$router->get('/vagas',             'VagaController',      'index');
$router->get('/vagas/:id',         'VagaController',      'detalhe');
$router->post('/vagas/:id/candidatar', 'VagaController',  'candidatar');

// --- Área da empresa ---
$router->get('/empresa/dashboard',               'EmpresaController', 'dashboard');
$router->get('/empresa/perfil',                  'EmpresaController', 'perfil');
$router->post('/empresa/perfil',                 'EmpresaController', 'atualizarPerfil');
$router->post('/empresa/perfil/foto',            'EmpresaController', 'uploadFoto');
$router->post('/empresa/perfil/sobre',           'EmpresaController', 'salvarSobre');
$router->post('/empresa/perfil/dados',           'EmpresaController', 'salvarDados');
$router->any('/empresa/vagas/nova',              'EmpresaController', 'novaVaga');
$router->any('/empresa/vagas/:id/editar',        'EmpresaController', 'editarVaga');
$router->post('/empresa/vagas/:id/excluir',      'EmpresaController', 'excluirVaga');
$router->post('/empresa/vagas/:id/encerrar',     'EmpresaController', 'encerrarVaga');
$router->get('/empresa/vagas/:id/candidatos',    'EmpresaController', 'candidatos');
$router->post('/empresa/candidaturas/:id/status', 'EmpresaController', 'atualizarCandidatura');
$router->get('/empresa/candidatos/:id/perfil',    'EmpresaController', 'perfilCandidato');

// --- Painel admin ---
$router->get('/admin',                  'AdminController', 'index');
$router->get('/admin/empresas',         'AdminController', 'empresas');
$router->post('/admin/empresas/:id/aprovar', 'AdminController', 'aprovarEmpresa');
$router->post('/admin/empresas/:id/remover', 'AdminController', 'removerEmpresa');
$router->get('/admin/usuarios',         'AdminController', 'usuarios');
$router->post('/admin/usuarios/:id/remover','AdminController','removerUsuario');
$router->get('/admin/vagas',            'AdminController', 'vagas');
$router->post('/admin/vagas/:id/excluir','AdminController','excluirVaga');

// ── Disparar ─────────────────────────────────────────────────
$router->dispatch();
