<?php

require_once __DIR__ . '/../../core/Model.php';

class Vaga extends Model
{
    // ── Criação / edição ──────────────────────────────────────

    public function criar(int $empresaId, array $d): int
    {
        $this->execute(
            'INSERT INTO vagas
               (empresa_id, titulo, descricao, cidade, estado, area_id,
                salario_min, salario_max, beneficios,
                escolaridade_exigida, experiencia_exigida, cnh_exigida, veiculo_exigido,
                carga_horaria, quantidade_vagas, tipo, data_limite)
             VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)',
            [
                $empresaId,
                $d['titulo'],
                $d['descricao'],
                $d['cidade'],
                $d['estado']              ?? null,
                $d['area_id'],
                $d['salario_min']         ?: null,
                $d['salario_max']         ?: null,
                $d['beneficios']          ?: null,
                $d['escolaridade_exigida']?: null,
                (int) ($d['experiencia_exigida'] ?? 0),
                $d['cnh_exigida']         ?: null,
                (int) ($d['veiculo_exigido'] ?? 0),
                $d['carga_horaria']       ?: null,
                (int) ($d['quantidade_vagas'] ?? 1),
                $d['tipo']                ?: null,
                $d['data_limite']         ?: null,
            ]
        );
        return (int) $this->lastInsertId();
    }

    public function atualizar(int $id, array $d): void
    {
        $this->execute(
            'UPDATE vagas SET
               titulo=?, descricao=?, cidade=?, estado=?, area_id=?,
               salario_min=?, salario_max=?, beneficios=?,
               escolaridade_exigida=?, experiencia_exigida=?, cnh_exigida=?, veiculo_exigido=?,
               carga_horaria=?, quantidade_vagas=?, tipo=?, data_limite=?
             WHERE id=?',
            [
                $d['titulo'], $d['descricao'], $d['cidade'], $d['estado'] ?? null, $d['area_id'],
                $d['salario_min'] ?: null, $d['salario_max'] ?: null, $d['beneficios'] ?: null,
                $d['escolaridade_exigida'] ?: null,
                (int)($d['experiencia_exigida'] ?? 0),
                $d['cnh_exigida'] ?: null,
                (int)($d['veiculo_exigido'] ?? 0),
                $d['carga_horaria'] ?: null,
                (int)($d['quantidade_vagas'] ?? 1),
                $d['tipo'] ?: null,
                $d['data_limite'] ?: null,
                $id,
            ]
        );
    }

    public function excluir(int $id): void
    {
        $this->execute('DELETE FROM vagas WHERE id = ?', [$id]);
    }

    public function encerrar(int $id): void
    {
        $this->execute("UPDATE vagas SET status='encerrada' WHERE id=?", [$id]);
    }

    public function incrementarVisualizacao(int $id): void
    {
        $this->execute('UPDATE vagas SET visualizacoes = visualizacoes + 1 WHERE id = ?', [$id]);
    }

    // ── Buscas ────────────────────────────────────────────────

    public function buscarPorId(int $id): array|false
    {
        return $this->queryOne(
            'SELECT v.*, e.nome AS empresa_nome, e.cidade AS empresa_cidade,
                    a.nome AS area_nome, u.email AS empresa_email
             FROM vagas v
             INNER JOIN empresas e ON e.id = v.empresa_id
             INNER JOIN areas    a ON a.id = v.area_id
             INNER JOIN usuarios u ON u.id = e.usuario_id
             WHERE v.id = ? LIMIT 1',
            [$id]
        );
    }

    /** Listagem pública com filtros */
    public function buscar(array $filtros = [], int $pagina = 1, int $porPagina = 12): array
    {
        $where  = ["v.status = 'ativa'", "e.aprovada = 1"];
        $params = [];

        if (!empty($filtros['cidade'])) {
            $where[]  = 'v.cidade LIKE ?';
            $params[] = '%' . $filtros['cidade'] . '%';
        }
        if (!empty($filtros['area_id'])) {
            $where[]  = 'v.area_id = ?';
            $params[] = (int) $filtros['area_id'];
        }
        if (!empty($filtros['titulo'])) {
            $where[]  = '(v.titulo LIKE ? OR v.descricao LIKE ?)';
            $params[] = '%' . $filtros['titulo'] . '%';
            $params[] = '%' . $filtros['titulo'] . '%';
        }
        if (!empty($filtros['tipo'])) {
            $where[]  = 'FIND_IN_SET(?, v.tipo)';
            $params[] = $filtros['tipo'];
        }
        if (!empty($filtros['salario_min'])) {
            $where[]  = '(v.salario_min >= ? OR v.salario_max >= ?)';
            $params[] = (float) $filtros['salario_min'];
            $params[] = (float) $filtros['salario_min'];
        }
        if (!empty($filtros['cnh'])) {
            $where[]  = 'FIND_IN_SET(?, v.cnh_exigida)';
            $params[] = $filtros['cnh'];
        }
        if (!empty($filtros['empresa_nome'])) {
            $where[]  = 'e.nome LIKE ?';
            $params[] = '%' . $filtros['empresa_nome'] . '%';
        }

        $sql = 'SELECT v.*, e.nome AS empresa_nome, a.nome AS area_nome
                FROM vagas v
                INNER JOIN empresas e ON e.id = v.empresa_id
                INNER JOIN areas    a ON a.id = v.area_id
                WHERE ' . implode(' AND ', $where) . '
                ORDER BY v.criado_em DESC
                LIMIT ? OFFSET ?';

        $offset   = ($pagina - 1) * $porPagina;
        $params[] = $porPagina;
        $params[] = $offset;

        return $this->query($sql, $params);
    }

    public function contar(array $filtros = []): int
    {
        $where  = ["v.status = 'ativa'", "e.aprovada = 1"];
        $params = [];

        if (!empty($filtros['cidade'])) { $where[] = 'v.cidade LIKE ?'; $params[] = '%' . $filtros['cidade'] . '%'; }
        if (!empty($filtros['area_id'])) { $where[] = 'v.area_id = ?'; $params[] = (int) $filtros['area_id']; }
        if (!empty($filtros['titulo'])) { $where[] = '(v.titulo LIKE ? OR v.descricao LIKE ?)'; $params[] = '%' . $filtros['titulo'] . '%'; $params[] = '%' . $filtros['titulo'] . '%'; }

        $row = $this->queryOne(
            'SELECT COUNT(*) AS total FROM vagas v INNER JOIN empresas e ON e.id = v.empresa_id WHERE ' . implode(' AND ', $where),
            $params
        );
        return (int) ($row['total'] ?? 0);
    }

    /** Vagas em destaque para a home (mais recentes) */
    public function buscarDestaque(int $limite = 6): array
    {
        return $this->query(
            "SELECT v.*, e.nome AS empresa_nome, a.nome AS area_nome
             FROM vagas v
             INNER JOIN empresas e ON e.id = v.empresa_id
             INNER JOIN areas    a ON a.id = v.area_id
             WHERE v.status = 'ativa' AND e.aprovada = 1
             ORDER BY v.criado_em DESC
             LIMIT ?",
            [$limite]
        );
    }

    /** Vagas da empresa */
    public function buscarPorEmpresa(int $empresaId): array
    {
        return $this->query(
            'SELECT v.*, a.nome AS area_nome,
                    (SELECT COUNT(*) FROM candidaturas c WHERE c.vaga_id = v.id) AS total_candidatos
             FROM vagas v
             INNER JOIN areas a ON a.id = v.area_id
             WHERE v.empresa_id = ?
             ORDER BY v.criado_em DESC',
            [$empresaId]
        );
    }

    // ── Algoritmo de compatibilidade ─────────────────────────

    /**
     * Calcula % de compatibilidade entre candidato e vaga.
     * Retorna ['pct' => int, 'detalhes' => [['label'=>'...','ok'=>bool]]]
     */
    public function calcularCompatibilidade(array $vaga, array $candidato): array
    {
        $criterios  = [];
        $atendidos  = 0;
        $total      = 0;

        // 1. Cidade
        if (!empty($vaga['cidade']) && !empty($candidato['cidade'])) {
            $total++;
            $ok = mb_strtolower(trim($vaga['cidade'])) === mb_strtolower(trim($candidato['cidade']));
            if ($ok) $atendidos++;
            $criterios[] = ['label' => 'Mesma cidade', 'ok' => $ok];
        }

        // 2. Escolaridade exigida
        if (!empty($vaga['escolaridade_exigida'])) {
            $total++;
            $nivelVaga = explode(',', $vaga['escolaridade_exigida'])[0];
            $ordem     = ['fund_completo' => 1, 'medio_completo' => 2, 'tecnico' => 3, 'superior' => 4, 'pos_graduacao' => 5];
            $nivelCand = 0;
            foreach ($ordem as $campo => $peso) {
                if (!empty($candidato[$campo])) $nivelCand = $peso;
            }
            $ok = ($nivelCand >= ($ordem[$nivelVaga] ?? 99));
            if ($ok) $atendidos++;
            $criterios[] = ['label' => 'Escolaridade', 'ok' => $ok];
        }

        // 3. Experiência
        if (!empty($vaga['experiencia_exigida'])) {
            $total++;
            $candidatoId = $candidato['id'] ?? 0;
            $ok = false;
            if ($candidatoId) {
                $temExp = $this->queryOne(
                    'SELECT COUNT(*) AS n FROM candidato_experiencias WHERE candidato_id = ?',
                    [$candidatoId]
                );
                $ok = (int)($temExp['n'] ?? 0) > 0;
            }
            if ($ok) $atendidos++;
            $criterios[] = ['label' => 'Experiência', 'ok' => $ok];
        }

        // 4. CNH
        if (!empty($vaga['cnh_exigida'])) {
            $total++;
            $cnhVaga = explode(',', $vaga['cnh_exigida']);
            $cnhCand = explode(',', $candidato['cnh'] ?? '');
            $ok = count(array_intersect($cnhVaga, $cnhCand)) > 0;
            if ($ok) $atendidos++;
            $criterios[] = ['label' => 'CNH ' . $vaga['cnh_exigida'], 'ok' => $ok];
        }

        // 5. Veículo
        if (!empty($vaga['veiculo_exigido'])) {
            $total++;
            $ok = !empty($candidato['veiculo_proprio']);
            if ($ok) $atendidos++;
            $criterios[] = ['label' => 'Veículo próprio', 'ok' => $ok];
        }

        // 6. Área de interesse
        if (!empty($vaga['area_id'])) {
            $total++;
            $candidatoId = $candidato['id'] ?? 0;
            $ok = false;
            if ($candidatoId) {
                $temArea = $this->queryOne(
                    'SELECT 1 FROM candidato_areas WHERE candidato_id = ? AND area_id = ? LIMIT 1',
                    [$candidatoId, $vaga['area_id']]
                );
                $ok = (bool)$temArea;
            }
            if ($ok) $atendidos++;
            $criterios[] = ['label' => 'Área de interesse', 'ok' => $ok];
        }

        // 7. Disponibilidade
        if (!empty($vaga['tipo']) && !empty($candidato['disponibilidade'])) {
            $total++;
            $tipoVaga  = explode(',', $vaga['tipo']);
            $dispCand  = explode(',', $candidato['disponibilidade']);
            $ok = count(array_intersect($tipoVaga, $dispCand)) > 0;
            if ($ok) $atendidos++;
            $criterios[] = ['label' => 'Disponibilidade', 'ok' => $ok];
        }

        $pct = $total > 0 ? (int) round(($atendidos / $total) * 100) : 50;

        return ['pct' => $pct, 'detalhes' => $criterios];
    }

    /** Vagas recomendadas — ordenadas por compatibilidade */
    public function buscarRecomendadas(int $candidatoId, array $candidato, int $limite = 50): array
    {
        // Pega vagas ativas de empresas aprovadas
        $vagas = $this->query(
            "SELECT v.*, e.nome AS empresa_nome, a.nome AS area_nome
             FROM vagas v
             INNER JOIN empresas e ON e.id = v.empresa_id
             INNER JOIN areas    a ON a.id = v.area_id
             WHERE v.status = 'ativa' AND e.aprovada = 1
             ORDER BY v.criado_em DESC
             LIMIT 200"
        );

        $resultado = [];
        foreach ($vagas as $vaga) {
            $compat = $this->calcularCompatibilidade($vaga, $candidato);
            $vaga['compatibilidade']   = $compat['pct'];
            $vaga['detalhes_compat']   = $compat['detalhes'];
            $resultado[] = $vaga;
        }

        // Ordena por compatibilidade decrescente
        usort($resultado, fn($a, $b) => $b['compatibilidade'] <=> $a['compatibilidade']);

        return array_slice($resultado, 0, $limite);
    }

    // ── Stats ─────────────────────────────────────────────────

    public function totalAtivas(): int
    {
        $r = $this->queryOne("SELECT COUNT(*) AS n FROM vagas v INNER JOIN empresas e ON e.id=v.empresa_id WHERE v.status='ativa' AND e.aprovada=1");
        return (int)($r['n'] ?? 0);
    }

    public function statsPorEmpresa(int $empresaId): array
    {
        $r = $this->queryOne(
            "SELECT
               SUM(v.status='ativa')     AS ativas,
               SUM(v.status='encerrada') AS encerradas,
               SUM(v.visualizacoes)      AS visualizacoes,
               (SELECT COUNT(*) FROM candidaturas c INNER JOIN vagas vv ON vv.id=c.vaga_id WHERE vv.empresa_id=?) AS candidatos
             FROM vagas v WHERE v.empresa_id=?",
            [$empresaId, $empresaId]
        );
        return $r ?: ['ativas' => 0, 'encerradas' => 0, 'visualizacoes' => 0, 'candidatos' => 0];
    }
}
