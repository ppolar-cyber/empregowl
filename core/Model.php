<?php

/**
 * Model base
 * Fornece acesso ao PDO e métodos utilitários para todos os Models.
 */
abstract class Model
{
    protected PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /**
     * Executa uma query com prepared statement e retorna todos os resultados.
     */
    protected function query(string $sql, array $params = []): array
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Executa e retorna apenas a primeira linha.
     */
    protected function queryOne(string $sql, array $params = []): array|false
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch();
    }

    /**
     * Executa INSERT/UPDATE/DELETE e retorna linhas afetadas.
     */
    protected function execute(string $sql, array $params = []): int
    {
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount();
    }

    /**
     * Retorna o último ID inserido.
     */
    protected function lastInsertId(): string
    {
        return $this->db->lastInsertId();
    }
}
