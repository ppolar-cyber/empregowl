<?php

/**
 * Database
 * Singleton PDO — uma única conexão por requisição.
 */
class Database
{
    private static ?PDO $instance = null;

    // Impede instanciação direta
    private function __construct() {}
    private function __clone() {}

    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            $dsn = sprintf(
                'mysql:host=%s;dbname=%s;charset=%s',
                DB_HOST,
                DB_NAME,
                DB_CHARSET
            );

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                self::$instance = new PDO($dsn, DB_USER, DB_PASS, $options);
            } catch (PDOException $e) {
                // Em produção, nunca expor detalhes do erro
                if (APP_ENV === 'development') {
                    die('Erro de conexão: ' . $e->getMessage());
                }
                die('Serviço temporariamente indisponível. Tente novamente em instantes.');
            }
        }

        return self::$instance;
    }
}
