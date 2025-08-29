<?php
// Arquivo: mini_erp/app/Controllers/ProdutoController.php

// --- CORREÇÃO ---
// A linha abaixo carrega a classe 'Controller' PAI antes que a classe FILHA a utilize.
require_once BASE_PATH . '/app/Core/Controller.php';
require_once BASE_PATH . '/app/Models/ProdutoModel.php';

// Verifica se a classe Controller foi carregada corretamente
if (!class_exists('Controller')) {
    throw new Exception("A classe 'Controller' não foi encontrada em " . BASE_PATH . '/app/Core/Controller.php');
}

// Agora, ao ler 'extends Controller', o PHP já sabe o que a classe 'Controller' é.
class ProdutoController extends Controller {

    private $produtoModel;

    /**
     * Render a view file with optional data.
     *
     * @param string $view
     * @param array $data
     * @return string
     */
    protected function view($view, $data = [])
    {
        extract($data);
        ob_start();
        require BASE_PATH . '/app/Views/' . $view . '.php';
        return ob_get_clean();
    }

    public function __construct() {
        $this->produtoModel = new ProdutoModel();
    }

    // Base Controller class

    /**
     * Redirects to a given URL and exits.
     *
     * @param string $url
     */
    protected function redirect($url)
    {
        header('Location: ' . $url);
        exit;
    }

    public function index() {
        $produtos = $this->produtoModel->getAll();
        $flashMessage = $_SESSION['flash_message'] ?? null;
        unset($_SESSION['flash_message']);
        
        echo $this->view('produtos/index', [
            'produtos' => $produtos,
            'pageTitle' => 'Gerenciamento de Produtos',
            'flashMessage' => $flashMessage
        ]);
    }

    /**
     * AÇÃO PARA CRIAR UM NOVO REGISTO
     */
    public function store() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nome' => $_POST['nome'] ?? null,
                'preco_base' => $_POST['preco_base'] ?? null,
                'descricao' => $_POST['descricao'] ?? null,
                'estoque_principal' => $_POST['estoque_principal'] ?? null
            ];

            $result = $this->produtoModel->create($data);

            if ($result['success']) {
                $_SESSION['flash_message'] = ['type' => 'success', 'message' => 'Produto cadastrado com sucesso! ID: ' . $result['id']];
            } else {
                $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Erro ao cadastrar: ' . $result['message']];
            }
            
            $this->redirect('index.php?controller=produto&action=index');
        } else {
            $this->redirect('index.php?controller=produto&action=index');
        }
    }

    /**
     * AÇÃO PARA ATUALIZAR UM REGISTO EXISTENTE
     */
    public function update() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = filter_input(INPUT_POST, 'produto_id', FILTER_VALIDATE_INT);
            
            if (!$id) {
                $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Erro ao atualizar: ID do produto não fornecido.'];
                $this->redirect('index.php?controller=produto&action=index');
            }

            $data = [
                'nome' => $_POST['nome'] ?? null,
                'preco_base' => $_POST['preco_base'] ?? null,
                'descricao' => $_POST['descricao'] ?? null,
                'estoque_principal' => $_POST['estoque_principal'] ?? null
            ];

            $result = $this->produtoModel->update($id, $data);

            if ($result['success']) {
                $_SESSION['flash_message'] = ['type' => 'success', 'message' => 'Produto atualizado com sucesso!'];
            } else {
                $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Erro ao atualizar: ' . $result['message']];
            }
            
            $this->redirect('index.php?controller=produto&action=index');
        } else {
            $this->redirect('index.php?controller=produto&action=index');
        }
    }

    /**
     * AÇÃO PARA PREPARAR A EDIÇÃO DE UM PRODUTO
     */
    public function edit() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if (!$id) {
            $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'ID de produto inválido.'];
            $this->redirect('index.php?controller=produto&action=index');
        }

        $produtoParaEditar = $this->produtoModel->findById($id);

        if (!$produtoParaEditar) {
            $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Produto não encontrado.'];
            $this->redirect('index.php?controller=produto&action=index');
        }

        $produtos = $this->produtoModel->getAll();
        echo $this->view('produtos/index', [
            'produtos' => $produtos,
            'pageTitle' => 'Editar Produto',
            'produtoParaEditar' => $produtoParaEditar
        ]);
    }

    /**
     * AÇÃO PARA EXIBIR OS DETALHES DE UM PRODUTO (JSON para o Modal)
     */
    public function show() {
        // Define o cabeçalho para indicar que a resposta é em formato JSON
        header('Content-Type: application/json');
        
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id) {
            http_response_code(400); // Bad Request
            echo json_encode(['success' => false, 'message' => 'ID do produto inválido.']);
            return;
        }

        $produto = $this->produtoModel->findById($id);

        if ($produto) {
            echo json_encode(['success' => true, 'data' => $produto]);
        } else {
            http_response_code(404); // Not Found
            echo json_encode(['success' => false, 'message' => 'Produto não encontrado.']);
        }
    }

    /**
     * AÇÃO PARA EXCLUIR UM PRODUTO
     */
    public function delete() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if (!$id) {
            $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'ID de produto inválido para exclusão.'];
        } else {
            $result = $this->produtoModel->delete($id);
            $_SESSION['flash_message'] = ['type' => $result['success'] ? 'success' : 'danger', 'message' => $result['message']];
        }

        $this->redirect('index.php?controller=produto&action=index');
    }

}
