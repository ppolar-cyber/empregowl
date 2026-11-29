<?php

require_once __DIR__ . '/../../core/Controller.php';
require_once __DIR__ . '/../Models/Usuario.php';
require_once __DIR__ . '/../Models/Candidato.php';
require_once __DIR__ . '/../Models/Empresa.php';

class AuthController extends Controller
{
    private Usuario  $usuarioModel;
    private Candidato $candidatoModel;
    private Empresa  $empresaModel;

    public function __construct()
    {
        $this->usuarioModel  = new Usuario();
        $this->candidatoModel = new Candidato();
        $this->empresaModel  = new Empresa();
    }

    // ── Tela de escolha: candidato ou empresa ─────────────────
    public function escolha(): void
    {
        if (Session::isLoggedIn()) {
            $this->redirect('/');
        }
        $this->view('auth/escolha', ['pageTitle' => 'Criar conta']);
    }

    // ── Login ─────────────────────────────────────────────────
    public function login(): void
    {
        if (Session::isLoggedIn()) {
            $this->redirect('/');
        }

        $erros = [];

        if ($this->isPost()) {
            Session::verifyCsrf();

            $email = trim($this->post('email'));
            $senha = $this->post('senha');

            if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $erros[] = 'Informe um e-mail válido.';
            }
            if (empty($senha)) {
                $erros[] = 'Informe a senha.';
            }

            if (empty($erros)) {
                $usuario = $this->usuarioModel->buscarPorEmail($email);

                if (!$usuario || !$this->usuarioModel->verificarSenha($senha, $usuario['senha'])) {
                    $erros[] = 'E-mail ou senha incorretos.';
                } elseif (!$usuario['ativo']) {
                    $erros[] = 'Esta conta foi desativada. Entre em contato com o suporte.';
                } else {
                    // Login bem-sucedido
                    Session::login($usuario);

                    // Salva nome na sessão para exibir na navbar
                    $this->carregarNomeSessao($usuario);

                    $this->redirectPorTipo($usuario['tipo']);
                }
            }
        }

        $this->view('auth/login', [
            'pageTitle' => 'Entrar',
            'erros'     => $erros,
            'email'     => $this->post('email'),
        ]);
    }

    // ── Logout ────────────────────────────────────────────────
    public function logout(): void
    {
        Session::destroy();
        $this->redirectWith('/', 'success', 'Você saiu da conta com segurança.');
    }

    // ── Cadastro de empresa ───────────────────────────────────
    public function cadastroEmpresa(): void
    {
        if (Session::isLoggedIn()) {
            $this->redirect('/');
        }

        $erros = [];
        $dados = [];

        if ($this->isPost()) {
            Session::verifyCsrf();

            $dados = [
                'nome'         => trim($this->post('nome')),
                'email'        => trim($this->post('email')),
                'senha'        => $this->post('senha'),
                'confirmar'    => $this->post('confirmar'),
                'cidade'       => trim($this->post('cidade')),
                'estado'       => trim($this->post('estado')),
                'telefone'     => trim($this->post('telefone')),
                'cnpj'         => trim($this->post('cnpj')),
                'descricao'    => trim($this->post('descricao')),
                'area_atuacao' => trim($this->post('area_atuacao')),
            ];

            $erros = $this->validarCadastroEmpresa($dados);

            if (empty($erros)) {
                // Cria usuário e vincula empresa
                $usuarioId = $this->usuarioModel->criar($dados['email'], $dados['senha'], 'empresa');
                $this->empresaModel->criar([
                    'usuario_id'  => $usuarioId,
                    'nome'        => $dados['nome'],
                    'cnpj'        => $dados['cnpj'] ?: null,
                    'cidade'      => $dados['cidade'],
                    'estado'      => $dados['estado'],
                    'telefone'    => $dados['telefone'],
                    'descricao'   => $dados['descricao'],
                    'area_atuacao'=> $dados['area_atuacao'],
                ]);

                $this->redirectWith(
                    '/login',
                    'success',
                    'Empresa cadastrada! Aguarde a aprovação do administrador para publicar vagas.'
                );
            }
        }

        $this->view('auth/cadastro-empresa', [
            'pageTitle' => 'Cadastro de empresa',
            'erros'     => $erros,
            'dados'     => $dados,
        ]);
    }

    // ── Cadastro inicial do candidato (só e-mail/senha) ───────
    public function cadastroCandidato(): void
    {
        if (Session::isLoggedIn()) {
            $this->redirect('/');
        }

        $erros = [];
        $dados = [];

        if ($this->isPost()) {
            Session::verifyCsrf();

            $dados = [
                'nome'      => trim($this->post('nome')),
                'email'     => trim($this->post('email')),
                'senha'     => $this->post('senha'),
                'confirmar' => $this->post('confirmar'),
            ];

            $erros = $this->validarCadastroCandidato($dados);

            if (empty($erros)) {
                $usuarioId   = $this->usuarioModel->criar($dados['email'], $dados['senha'], 'candidato');
                $candidatoId = $this->candidatoModel->criar($usuarioId, $dados['nome']);

                // Loga automaticamente e manda para o onboarding
                $usuario = $this->usuarioModel->buscarPorId($usuarioId);
                Session::login($usuario);
                Session::set('usuario_nome', $dados['nome']);
                Session::set('candidato_id', $candidatoId);

                $this->redirect('/onboarding');
            }
        }

        $this->view('auth/cadastro-candidato', [
            'pageTitle' => 'Criar conta — candidato',
            'erros'     => $erros,
            'dados'     => $dados,
        ]);
    }

    // ── Helpers privados ──────────────────────────────────────

    private function validarCadastroEmpresa(array $d): array
    {
        $erros = [];
        if (empty($d['nome']))   $erros[] = 'Informe o nome da empresa.';
        if (empty($d['cidade'])) $erros[] = 'Informe a cidade.';
        if (empty($d['email']) || !filter_var($d['email'], FILTER_VALIDATE_EMAIL)) {
            $erros[] = 'Informe um e-mail válido.';
        } elseif ($this->usuarioModel->emailExiste($d['email'])) {
            $erros[] = 'Este e-mail já está cadastrado.';
        }
        if (strlen($d['senha']) < 8) {
            $erros[] = 'A senha deve ter no mínimo 8 caracteres.';
        }
        if ($d['senha'] !== $d['confirmar']) {
            $erros[] = 'As senhas não conferem.';
        }
        if (!empty($d['cnpj']) && !$this->validarCnpj($d['cnpj'])) {
            $erros[] = 'CNPJ inválido.';
        }
        return $erros;
    }

    private function validarCadastroCandidato(array $d): array
    {
        $erros = [];
        if (empty($d['nome']))   $erros[] = 'Informe seu nome.';
        if (empty($d['email']) || !filter_var($d['email'], FILTER_VALIDATE_EMAIL)) {
            $erros[] = 'Informe um e-mail válido.';
        } elseif ($this->usuarioModel->emailExiste($d['email'])) {
            $erros[] = 'Este e-mail já está cadastrado.';
        }
        if (strlen($d['senha']) < 8) {
            $erros[] = 'A senha deve ter no mínimo 8 caracteres.';
        }
        if ($d['senha'] !== $d['confirmar']) {
            $erros[] = 'As senhas não conferem.';
        }
        return $erros;
    }

    private function carregarNomeSessao(array $usuario): void
    {
        if ($usuario['tipo'] === 'candidato') {
            $c = $this->candidatoModel->buscarPorUsuario($usuario['id']);
            Session::set('usuario_nome', $c['nome'] ?? '');
            Session::set('candidato_id', $c['id'] ?? null);
            Session::set('usuario_foto', $c['foto'] ?? '');
            Session::set('onboarding_completo', (bool) ($c['onboarding_completo'] ?? false));
        } elseif ($usuario['tipo'] === 'empresa') {
            $e = $this->empresaModel->buscarPorUsuario($usuario['id']);
            Session::set('usuario_nome', $e['nome'] ?? '');
            Session::set('empresa_id', $e['id'] ?? null);
            Session::set('usuario_foto', $e['foto'] ?? '');
        }
    }

    private function redirectPorTipo(string $tipo): void
    {
        if ($tipo === 'candidato') {
            $completo = Session::get('onboarding_completo', false);
            $this->redirect($completo ? '/candidato/recomendadas' : '/onboarding');
            return; // <-- garante que não cai no match abaixo
        }
        match ($tipo) {
            'empresa' => $this->redirect('/empresa/dashboard'),
            'admin'   => $this->redirect('/admin'),
            default   => $this->redirect('/'),
        };
    }

    private function validarCnpj(string $cnpj): bool
    {
        $cnpj = preg_replace('/\D/', '', $cnpj);
        if (strlen($cnpj) !== 14 || preg_match('/^(\d)\1+$/', $cnpj)) return false;
        $calc = function(string $cnpj, int $len): int {
            $sum = 0; $pos = $len - 7;
            for ($i = $len; $i >= 1; $i--) {
                $sum += (int)$cnpj[$len - $i] * $pos--;
                if ($pos < 2) $pos = 9;
            }
            $r = $sum % 11;
            return $r < 2 ? 0 : 11 - $r;
        };
        return (int)$cnpj[12] === $calc($cnpj, 12)
            && (int)$cnpj[13] === $calc($cnpj, 13);
    }
}
