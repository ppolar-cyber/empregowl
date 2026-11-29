<?php

require_once __DIR__ . '/../../core/Model.php';

class Candidatura extends Model
{
    public function candidatar(int $candidatoId, int $vagaId, int $compatibilidade): bool
    {
        // Evita duplicata
        if ($this->jaCandidatou($candidatoId, $vagaId)) return false;

        $this->execute(
            'INSERT INTO candidaturas (candidato_id, vaga_id, compatibilidade) VALUES (?,?,?)',
            [$candidatoId, $vagaId, $compatibilidade]
        );
        return true;
    }

    public function jaCandidatou(int $candidatoId, int $vagaId): bool
    {
        $r = $this->queryOne(
            'SELECT 1 FROM candidaturas WHERE candidato_id=? AND vaga_id=? LIMIT 1',
            [$candidatoId, $vagaId]
        );
        return (bool) $r;
    }

    public function buscarPorVaga(int $vagaId): array
    {
        return $this->query(
            'SELECT c.*, cand.nome, cand.cidade, cand.cnh, cand.disponibilidade,
                    u.email, c.compatibilidade, c.status
             FROM candidaturas c
             INNER JOIN candidatos cand ON cand.id = c.candidato_id
             INNER JOIN usuarios   u    ON u.id    = cand.usuario_id
             WHERE c.vaga_id = ?
             ORDER BY c.compatibilidade DESC, c.criado_em ASC',
            [$vagaId]
        );
    }

    /**
     * Verifica se um candidato tem candidatura em alguma vaga desta empresa.
     * Usado para autorizar visualização do perfil.
     */
    public function candidatoNaEmpresa(int $candidatoId, int $empresaId): bool
    {
        $row = $this->queryOne(
            'SELECT 1 FROM candidaturas c
             INNER JOIN vagas v ON v.id = c.vaga_id
             WHERE c.candidato_id = ? AND v.empresa_id = ? LIMIT 1',
            [$candidatoId, $empresaId]
        );
        return (bool) $row;
    }

    public function atualizarStatus(int $id, string $status): void
    {
        $this->execute('UPDATE candidaturas SET status=? WHERE id=?', [$status, $id]);
    }

    /**
     * Busca uma candidatura por ID com verificação de propriedade da vaga.
     */
    public function buscarPorId(int $id): array|false
    {
        return $this->queryOne(
            'SELECT c.*, v.empresa_id
             FROM candidaturas c
             INNER JOIN vagas v ON v.id = c.vaga_id
             WHERE c.id = ? LIMIT 1',
            [$id]
        );
    }

    /**
     * Retorna o perfil completo de um candidato para exibição à empresa,
     * incluindo habilidades, experiências e cursos.
     */
    public function perfilCompleto(int $candidatoId): array|false
    {
        $candidato = $this->queryOne(
            'SELECT c.*, u.email
             FROM candidatos c
             INNER JOIN usuarios u ON u.id = c.usuario_id
             WHERE c.id = ? LIMIT 1',
            [$candidatoId]
        );
        if (!$candidato) return false;

        $candidato['habilidades'] = $this->query(
            'SELECT h.nome
             FROM candidato_habilidades ch
             INNER JOIN habilidades h ON h.id = ch.habilidade_id
             WHERE ch.candidato_id = ?
             ORDER BY h.nome',
            [$candidatoId]
        );

        $candidato['experiencias'] = $this->query(
            'SELECT * FROM candidato_experiencias
             WHERE candidato_id = ? ORDER BY id DESC',
            [$candidatoId]
        );

        $candidato['cursos'] = $this->query(
            'SELECT * FROM candidato_cursos
             WHERE candidato_id = ? ORDER BY ano DESC',
            [$candidatoId]
        );

        $candidato['areas'] = $this->query(
            'SELECT a.nome
             FROM candidato_areas ca
             INNER JOIN areas a ON a.id = ca.area_id
             WHERE ca.candidato_id = ?
             ORDER BY a.nome',
            [$candidatoId]
        );

        return $candidato;
    }

    public function buscarPorCandidato(int $candidatoId): array
    {
        return $this->query(
            'SELECT c.*, v.titulo, e.nome AS empresa_nome, v.cidade,
                    c.status, c.compatibilidade
             FROM candidaturas c
             INNER JOIN vagas     v ON v.id = c.vaga_id
             INNER JOIN empresas  e ON e.id = v.empresa_id
             WHERE c.candidato_id = ?
             ORDER BY c.criado_em DESC',
            [$candidatoId]
        );
    }
}
