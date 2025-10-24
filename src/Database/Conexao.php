<?php
// Adicione o namespace para que o autoload funcione
namespace Luizeduardo\ListaTarefas\Database;

use PDO; // Importe a classe PDO para uso interno

class Database {
    private static $instance;

    // Use o método construtor privado para forçar o uso do Singleton
    private function __construct() {}

    public static function getConnection() {
        if (!self::$instance) {
            $host = 'localhost';
            $db   = 'listaDeTarefas'; // 🚨 Verifique a caixa! Use o nome EXATO
            $user = 'root';
            $pass = ''; // Senha padrão vazia
            $charset = 'utf8mb4';

            $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                // Instancia a conexão PDO
                self::$instance = new PDO($dsn, $user, $pass, $options);
            } catch (\PDOException $e) {
                // Lança uma exceção em caso de falha na conexão
                throw new \PDOException($e->getMessage(), (int)$e->getCode());
            }
        }
        return self::$instance;
    }
}