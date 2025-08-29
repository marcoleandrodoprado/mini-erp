<?php
// Arquivo: app/Controllers/CarrinhoController.php

require_once BASE_PATH . '/app/Core/Controller.php';
require_once BASE_PATH . '/app/Models/ProdutoModel.php';

class CarrinhoController extends Controller {

    private $produtoModel;

    public function __construct() {
        $this->produtoModel = new ProdutoModel();
        // Garante que o carrinho sempre exista na sessão
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }
    }

    /**
     * Adiciona um produto ao carrinho, verificando o estoque.
     */
    public function add() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $qty = 1; // Adiciona um item de cada vez

        if ($id) {
            $produto = $this->produtoModel->findById($id);

            if ($produto) {
                // --- CONTROLO DE ESTOQUE ---
                $estoqueDisponivel = (int)$produto['estoque_principal'];
                $qtyNoCarrinho = $_SESSION['cart'][$id]['qty'] ?? 0;
                
                // Verifica se a quantidade desejada não ultrapassa o estoque
                if (($qtyNoCarrinho + $qty) <= $estoqueDisponivel) {
                    // --- GESTÃO DO CARRINHO EM SESSÃO ---
                    if (isset($_SESSION['cart'][$id])) {
                        $_SESSION['cart'][$id]['qty'] += $qty;
                    } else {
                        $_SESSION['cart'][$id] = [
                            'id' => $produto['id'],
                            'nome' => $produto['nome'],
                            'preco' => $produto['preco_base'],
                            'qty' => $qty
                        ];
                    }
                    $_SESSION['flash_message'] = ['type' => 'success', 'message' => 'Produto adicionado ao carrinho!'];
                } else {
                    $_SESSION['flash_message'] = ['type' => 'danger', 'message' => 'Estoque insuficiente para a quantidade solicitada.'];
                }
            } else {
                $_SESSION['flash_message'] = ['type' => 'warning', 'message' => 'Produto não encontrado.'];
            }
        }
        // Redireciona de volta para a página de produtos
        $this->redirect('index.php?controller=produto&action=index');
    }

    /**
     * Exibe a página do carrinho e calcula os totais.
     */
    public function index() {
        $carrinho = $_SESSION['cart'] ?? [];
        $subtotal = 0;

        // --- CÁLCULO DOS VALORES DO PEDIDO ---
        foreach ($carrinho as $item) {
            $subtotal += $item['preco'] * $item['qty'];
        }

        // --- LÓGICA DE CÁLCULO DO FRETE CORRIGIDA E MAIS CLARA ---
        if ($subtotal > 200.00 || $subtotal <= 0) {
            $frete = 0.00; // Frete grátis
        } elseif ($subtotal >= 52.00 && $subtotal <= 166.59) {
            $frete = 15.00; // Frete promocional
        } else {
            $frete = 20.00; // Frete padrão para todos os outros casos
        }
        
        $total = $subtotal + $frete;

        // Envia todos os dados calculados para a View do Carrinho
        echo $this->view('carrinho/index', [
            'carrinho' => $carrinho,
            'subtotal' => $subtotal,
            'frete' => $frete,
            'total' => $total,
            'pageTitle' => 'Meu Carrinho'
        ]);
    }

    /**
     * Remove um item do carrinho.
     */
    public function remove() {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        if ($id && isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
        }
        $this->redirect('index.php?controller=carrinho&action=index');
    }

    /**
     * Endpoint para consulta de CEP via API ViaCEP.
     */
    public function getEndereco() {
        header('Content-Type: application/json');
        $cep = preg_replace("/[^0-9]/", "", ($_GET['cep'] ?? ''));

        if (strlen($cep) !== 8) {
            http_response_code(400);
            echo json_encode(['error' => 'CEP inválido.']);
            return;
        }

        $url = "https://viacep.com.br/ws/{$cep}/json/";
        $response = @file_get_contents($url);

        if ($response === FALSE) {
            http_response_code(500);
            echo json_encode(['error' => 'Não foi possível contactar o serviço de CEP.']);
            return;
        }

        $data = json_decode($response, true);
        if (isset($data['erro']) && $data['erro'] === true) {
            http_response_code(404);
            echo json_encode(['error' => 'CEP não encontrado.']);
            return;
        }

        echo $response;
    }
}
