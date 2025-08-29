<?php
// Arquivo: mini_erp/app/Core/Database.php

/**
 * Classe Database
 *
 * Responsável por gerenciar a conexão com o banco de dados utilizando PDO.
 */

class Database {
    private static $instance = null; // Instância Singleton
    private $pdo;                    // Objeto PDO
    private $host;
    private $dbname;
    private $user;
    private $password;
    private $charset;
    private $options;

    /**
     * Construtor privado para prevenir criação direta.
     * Carrega as configurações do banco de dados.
     */

    private function __construct() {
        $config = require __DIR__ . '/../../config/database.php';

        $this->host     = $config['host'];
        $this->dbname   = $config['dbname'];
        $this->user     = $config['user'];
        $this->password = $config['password'];
        $this->charset  = $config['charset'];
        $this->options  = $config['options'];

        $this->connect();
    }

    /**
     * Estabelece a conexão PDO.
     */

    private function connect() {
        $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset={$this->charset}";
        try {
            $this->pdo = new PDO($dsn, $this->user, $this->password, $this->options);
        } catch (PDOException $e) {
            error_log("Erro de conexão com o banco de dados: " . $e->getMessage());
            die("Erro de conexão com o banco de dados. Verifique o log para mais detalhes. Detalhe técnico: " . $e->getMessage());
        }
    }

    /**
     * Padrão Singleton para obter a instância da conexão.
     *
     * @return Database A instância da classe Database.
     */

    public static function getInstance(): Database {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Retorna o objeto PDO para executar queries.
     *
     * @return PDO O objeto PDO.
     */
    public function getConnection(): PDO {
        return $this->pdo;
    }

    /**
     * Previne a clonagem da instância (Singleton).
     */

    private function __clone() {}

    /**
     * Previne a desserialização da instância (Singleton).
     */

    public function __wakeup() {}
}

?>
