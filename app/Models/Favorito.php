<?php

require_once __DIR__ . '/../../core/Model.php';

class Favorito extends Model
{
    public function toggle(int $candidatoId, int $vagaId): bool
    {
        $existe = $this->queryOne(
            'SELECT 1 FROM favoritos WHERE candidato_id=? AND vaga_id=? LIMIT 1',
            [$candidatoId, $vagaId]
        );
        if ($existe) {
            $this->execute('DELETE FROM favoritos WHERE candidato_id=? AND vaga_id=?', [$candidatoId, $vagaId]);
            return false; // removido
        }
        $this->execute('INSERT INTO favoritos (candidato_id, vaga_id) VALUES (?,?)', [$candidatoId, $vagaId]);
        return true; // adicionado
    }

    public function ehFavorito(int $candidatoId, int $vagaId): bool
    {
        return (bool) $this->queryOne(
            'SELECT 1 FROM favoritos WHERE candidato_id=? AND vaga_id=? LIMIT 1',
            [$candidatoId, $vagaId]
        );
    }

    public function listarPorCandidato(int $candidatoId): array
    {
        return $this->query(
            'SELECT v.*, e.nome AS empresa_nome, a.nome AS area_nome, f.criado_em AS salvo_em
             FROM favoritos f
             INNER JOIN vagas    v ON v.id = f.vaga_id
             INNER JOIN empresas e ON e.id = v.empresa_id
             INNER JOIN areas    a ON a.id = v.area_id
             WHERE f.candidato_id = ?
             ORDER BY f.criado_em DESC',
            [$candidatoId]
        );
    }
}
