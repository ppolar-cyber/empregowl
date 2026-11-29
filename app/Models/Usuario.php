<?php

require_once __DIR__ . '/../../core/Model.php';

class Usuario extends Model
{
    public function buscarPorEmail(string $email): array|false
    {
        return $this->queryOne(
            'SELECT * FROM usuarios WHERE email = ? LIMIT 1',
            [$email]
        );
    }

    public function buscarPorId(int $id): array|false
    {
        return $this->queryOne(
            'SELECT * FROM usuarios WHERE id = ? LIMIT 1',
            [$id]
        );
    }

    public function criar(string $email, string $senha, string $tipo): int
    {
        $hash = password_hash($senha, PASSWORD_BCRYPT, ['cost' => 12]);
        $this->execute(
            'INSERT INTO usuarios (email, senha, tipo) VALUES (?, ?, ?)',
            [$email, $hash, $tipo]
        );
        return (int) $this->lastInsertId();
    }

    public function emailExiste(string $email): bool
    {
        $row = $this->queryOne(
            'SELECT id FROM usuarios WHERE email = ? LIMIT 1',
            [$email]
        );
        return (bool) $row;
    }

    public function verificarSenha(string $senha, string $hash): bool
    {
        return password_verify($senha, $hash);
    }

    public function desativar(int $id): void
    {
        $this->execute('UPDATE usuarios SET ativo = 0 WHERE id = ?', [$id]);
    }

    public function excluir(int $id): void
    {
        $this->execute('DELETE FROM usuarios WHERE id = ?', [$id]);
    }

    public function listarTodos(): array
    {
        return $this->query(
            'SELECT u.id, u.email, u.tipo, u.ativo, u.criado_em,
                    COALESCE(c.nome, e.nome) AS nome
             FROM usuarios u
             LEFT JOIN candidatos c ON c.usuario_id = u.id
             LEFT JOIN empresas   e ON e.usuario_id = u.id
             ORDER BY u.criado_em DESC'
        );
    }
}
