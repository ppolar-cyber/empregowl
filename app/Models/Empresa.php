<?php

require_once __DIR__ . '/../../core/Model.php';

class Empresa extends Model
{
    public function criar(array $dados): int
    {
        $this->execute(
            'INSERT INTO empresas
                (usuario_id, nome, cnpj, cidade, estado, telefone, descricao, area_atuacao)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            [
                $dados['usuario_id'],
                $dados['nome'],
                $dados['cnpj']         ?? null,
                $dados['cidade'],
                $dados['estado']       ?? null,
                $dados['telefone']     ?? null,
                $dados['descricao']    ?? null,
                $dados['area_atuacao'] ?? null,
            ]
        );
        return (int) $this->lastInsertId();
    }

    public function buscarPorUsuario(int $usuarioId): array|false
    {
        return $this->queryOne(
            'SELECT e.*, u.email
             FROM empresas e
             INNER JOIN usuarios u ON u.id = e.usuario_id
             WHERE e.usuario_id = ? LIMIT 1',
            [$usuarioId]
        );
    }

    public function buscarPorId(int $id): array|false
    {
        return $this->queryOne(
            'SELECT e.*, u.email
             FROM empresas e
             INNER JOIN usuarios u ON u.id = e.usuario_id
             WHERE e.id = ? LIMIT 1',
            [$id]
        );
    }

    public function atualizar(int $id, array $dados): void
    {
        $this->execute(
            'UPDATE empresas SET nome=?, cnpj=?, cidade=?, estado=?,
             telefone=?, descricao=?, area_atuacao=?, website=?, fundacao=?, porte=?
             WHERE id=?',
            [
                $dados['nome'],
                $dados['cnpj']         ?? null,
                $dados['cidade'],
                $dados['estado']       ?? null,
                $dados['telefone']     ?? null,
                $dados['descricao']    ?? null,
                $dados['area_atuacao'] ?? null,
                $dados['website']      ?? null,
                $dados['fundacao']     ?: null,
                $dados['porte']        ?: null,
                $id,
            ]
        );
    }

    public function atualizarFoto(int $id, string $caminhoFoto): void
    {
        $this->execute('UPDATE empresas SET foto = ? WHERE id = ?', [$caminhoFoto, $id]);
    }

    public function listarTodas(): array
    {
        return $this->query(
            'SELECT e.*, u.email,
                    (SELECT COUNT(*) FROM vagas v WHERE v.empresa_id = e.id) AS total_vagas
             FROM empresas e
             INNER JOIN usuarios u ON u.id = e.usuario_id
             ORDER BY e.criado_em DESC'
        );
    }

    public function aprovar(int $id): void
    {
        $this->execute('UPDATE empresas SET aprovada = 1 WHERE id = ?', [$id]);
    }

    public function remover(int $id): void
    {
        // Deleta a empresa; CASCADE remove vagas e candidaturas
        $this->execute('DELETE FROM empresas WHERE id = ?', [$id]);
    }

    public function totalAprovadas(): int
    {
        $row = $this->queryOne('SELECT COUNT(*) AS total FROM empresas WHERE aprovada = 1');
        return (int) ($row['total'] ?? 0);
    }
}
