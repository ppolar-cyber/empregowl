<?php

require_once __DIR__ . '/../../core/Model.php';

class Candidato extends Model
{
    // ── Criação e busca ───────────────────────────────────────

    public function criar(int $usuarioId, string $nome): int
    {
        $this->execute(
            'INSERT INTO candidatos (usuario_id, nome) VALUES (?, ?)',
            [$usuarioId, $nome]
        );
        return (int) $this->lastInsertId();
    }

    public function buscarPorUsuario(int $usuarioId): array|false
    {
        return $this->queryOne(
            'SELECT c.*, u.email
             FROM candidatos c
             INNER JOIN usuarios u ON u.id = c.usuario_id
             WHERE c.usuario_id = ? LIMIT 1',
            [$usuarioId]
        );
    }

    public function buscarPorId(int $id): array|false
    {
        if (!$id) return false;
        return $this->queryOne(
            'SELECT c.*, u.email
             FROM candidatos c
             INNER JOIN usuarios u ON u.id = c.usuario_id
             WHERE c.id = ? LIMIT 1',
            [$id]
        );
    }

    // ── Atualização do perfil ─────────────────────────────────

    public function atualizarStep(int $id, array $campos): void
    {
        if (empty($campos)) return;
        $sets   = implode(', ', array_map(fn($k) => "$k = ?", array_keys($campos)));
        $values = array_values($campos);
        $values[] = $id;
        $this->execute("UPDATE candidatos SET $sets WHERE id = ?", $values);
    }

    public function atualizarFoto(int $id, string $caminhoFoto): void
    {
        $this->execute('UPDATE candidatos SET foto = ? WHERE id = ?', [$caminhoFoto, $id]);
    }

    public function marcarOnboardingCompleto(int $id): void
    {
        $this->execute(
            'UPDATE candidatos SET onboarding_completo = 1, onboarding_step = 13 WHERE id = ?',
            [$id]
        );
    }

    // ── Experiências ──────────────────────────────────────────

    public function adicionarExperiencia(int $candidatoId, array $exp): void
    {
        $this->execute(
            'INSERT INTO candidato_experiencias (candidato_id, empresa, cargo, tempo, descricao)
             VALUES (?, ?, ?, ?, ?)',
            [$candidatoId, $exp['empresa'], $exp['cargo'], $exp['tempo'] ?? null, $exp['descricao'] ?? null]
        );
    }

    public function removerExperiencias(int $candidatoId): void
    {
        $this->execute('DELETE FROM candidato_experiencias WHERE candidato_id = ?', [$candidatoId]);
    }

    public function buscarExperiencias(int $candidatoId): array
    {
        return $this->query(
            'SELECT * FROM candidato_experiencias WHERE candidato_id = ? ORDER BY id DESC',
            [$candidatoId]
        );
    }

    // ── Cursos ────────────────────────────────────────────────

    public function adicionarCurso(int $candidatoId, array $curso): void
    {
        $this->execute(
            'INSERT INTO candidato_cursos (candidato_id, nome, instituicao, ano)
             VALUES (?, ?, ?, ?)',
            [$candidatoId, $curso['nome'], $curso['instituicao'] ?? null, $curso['ano'] ?? null]
        );
    }

    public function removerCursos(int $candidatoId): void
    {
        $this->execute('DELETE FROM candidato_cursos WHERE candidato_id = ?', [$candidatoId]);
    }

    public function buscarCursos(int $candidatoId): array
    {
        return $this->query(
            'SELECT * FROM candidato_cursos WHERE candidato_id = ? ORDER BY id DESC',
            [$candidatoId]
        );
    }

    // ── Habilidades ───────────────────────────────────────────

    public function sincronizarHabilidades(int $candidatoId, array $ids): void
    {
        $this->execute('DELETE FROM candidato_habilidades WHERE candidato_id = ?', [$candidatoId]);
        foreach ($ids as $habId) {
            $this->execute(
                'INSERT IGNORE INTO candidato_habilidades (candidato_id, habilidade_id) VALUES (?, ?)',
                [$candidatoId, (int) $habId]
            );
        }
    }

    public function buscarHabilidades(int $candidatoId): array
    {
        return $this->query(
            'SELECT h.id, h.nome
             FROM candidato_habilidades ch
             INNER JOIN habilidades h ON h.id = ch.habilidade_id
             WHERE ch.candidato_id = ?
             ORDER BY h.nome',
            [$candidatoId]
        );
    }

    // ── Áreas de interesse ────────────────────────────────────

    public function sincronizarAreas(int $candidatoId, array $ids): void
    {
        $this->execute('DELETE FROM candidato_areas WHERE candidato_id = ?', [$candidatoId]);
        foreach ($ids as $areaId) {
            $this->execute(
                'INSERT IGNORE INTO candidato_areas (candidato_id, area_id) VALUES (?, ?)',
                [$candidatoId, (int) $areaId]
            );
        }
    }

    public function buscarAreas(int $candidatoId): array
    {
        return $this->query(
            'SELECT a.id, a.nome
             FROM candidato_areas ca
             INNER JOIN areas a ON a.id = ca.area_id
             WHERE ca.candidato_id = ?
             ORDER BY a.nome',
            [$candidatoId]
        );
    }

    // ── Catálogos ─────────────────────────────────────────────

    public function listarHabilidades(): array
    {
        return $this->query('SELECT * FROM habilidades ORDER BY nome');
    }

    public function listarAreas(): array
    {
        return $this->query('SELECT * FROM areas ORDER BY nome');
    }

    // ── Admin ─────────────────────────────────────────────────

    public function total(): int
    {
        $row = $this->queryOne('SELECT COUNT(*) AS total FROM candidatos WHERE onboarding_completo = 1');
        return (int) ($row['total'] ?? 0);
    }
}
