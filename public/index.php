<?php
// Arquivo: mini_erp/public/index.php

session_start();

// --- CORREÇÃO DO CAMINHO (BASE_PATH) ---
// O código antigo podia misturar barras '\' e '/' no Windows.
// A forma abaixo corrige isso, garantindo que o caminho funcione em qualquer sistema.

// 1. Obtém o caminho do diretório pai (ex: C:\xampp\htdocs\mini_erp)
$basePath = dirname(__DIR__);

// 2. Substitui todas as barras invertidas (\) por barras normais (/)
$normalizedPath = str_replace('\\', '/', $basePath);

// 3. Define a constante BASE_PATH com o caminho já corrigido e padronizado.
define('BASE_PATH', $normalizedPath);


// --- ROTEADOR SIMPLES (continua o mesmo) ---

// Pega o controller da URL, ou usa 'produto' como padrão
$controllerName = $_GET['controller'] ?? 'produto';

// Pega a ação da URL, ou usa 'index' como padrão
$actionName = $_GET['action'] ?? 'index';

// Monta o nome completo da classe do Controller
$controllerClassName = ucfirst($controllerName) . 'Controller';

// Monta o caminho para o arquivo do Controller
// Agora, como BASE_PATH usa barras '/', a concatenação é segura.
$controllerFile = BASE_PATH . '/app/Controllers/' . $controllerClassName . '.php';

// Verifica se o arquivo do Controller existe
if (file_exists($controllerFile)) {
    require_once $controllerFile;

    // Verifica se a classe do Controller existe no arquivo
    if (class_exists($controllerClassName)) {
        $controllerInstance = new $controllerClassName();

        // Verifica se o método (ação) existe na classe do Controller
        if (method_exists($controllerInstance, $actionName)) {
            // Chama a ação no controller
            $controllerInstance->$actionName();
        } else {
            http_response_code(404);
            echo "<h1>Erro 404 - Página Não Encontrada</h1>";
            echo "<p>A ação '{$actionName}' não foi encontrada no controller '{$controllerClassName}'.</p>";
        }
    } else {
        http_response_code(404);
        echo "<h1>Erro 404 - Página Não Encontrada</h1>";
        echo "<p>A classe '{$controllerClassName}' não foi encontrada no arquivo.</p>";
    }
} else {
    http_response_code(404);
    echo "<h1>Erro 404 - Página Não Encontrada</h1>";
    echo "<p>O controller '{$controllerName}' (arquivo '{$controllerFile}') não foi encontrado.</p>";
}
?>