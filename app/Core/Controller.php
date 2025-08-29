<?php
// Arquivo: mini_erp/app/Core/Controller.php

abstract class Controller {

    protected function view(string $viewName, array $data = []) {
        extract($data);
        $viewFile = BASE_PATH . "/app/Views/{$viewName}.php";
        if (file_exists($viewFile)) {
            ob_start();
            include $viewFile;
            return ob_get_clean();
        } else {
            die("Erro: A view '{$viewName}' não foi encontrada em '{$viewFile}'.");
        }
    }

    /**
     * Redireciona o usuário para uma URL.
     *
     * @param string $url A URL para a qual redirecionar (ex: 'index.php?controller=produto').
     */
    protected function redirect(string $url) {
        header("Location: {$url}");
        exit();
    }
}
?>
