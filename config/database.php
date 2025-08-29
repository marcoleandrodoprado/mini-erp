<?php
// Arquivo: mini_erp/config/database.php

/**
 * Configurações de conexão com o banco de dados.
 *
 * Altere os valores abaixo para corresponder às suas credenciais do MySQL.
 */
return [
    'host'     => 'localhost',         // Geralmente 'localhost' ou '127.0.0.1'
    'dbname'   => 'mini_erp_db',       // O nome do banco de dados que você criou
    'user'     => 'root',              // Seu usuário do MySQL
    'password' => '',                  // Sua senha do MySQL (deixe em branco se não tiver)
    'charset'  => 'utf8mb4',           // Charset recomendado
    'options'  => [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Lança exceções em erros
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Retorna arrays associativos por padrão
        PDO::ATTR_EMULATE_PREPARES   => false,                  // Desabilita emulação de prepared statements para segurança
    ],
];
