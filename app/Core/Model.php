<?php
// Arquivo: mini_erp/app/Core/Model.php

/**
 * Classe Model Base
 *
 * Fornece a conexão com o banco de dados para as classes de modelo filhas.
 */

abstract class Model {
    protected $db; // Objeto PDO para interação com o banco

    /**
     * Construtor da classe Model.
     * Obtém a instância da conexão PDO da classe Database.
     */

    public function __construct() {
        // Garante que a classe Database já foi carregada

        if (!class_exists('Database')) {
            require_once BASE_PATH . '/app/Core/Database.php';
        }
        // Verifica novamente se a classe Database foi carregada corretamente
        if (!class_exists('Database')) {
            throw new \Exception("Classe Database não encontrada em " . BASE_PATH . '/app/Core/Database.php');
        }
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Método de exemplo para sanitizar dados 
     *
     * @param mixed $data O dado a ser sanitizado.
     * @return mixed O dado sanitizado.
     */
    protected function sanitize($data) {
        if (is_string($data)) {
            return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
        }
        if (is_array($data)) {
            return array_map([$this, 'sanitize'], $data);
        }
        return $data;
    }
}
?>
