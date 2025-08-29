<?php
// Arquivo: mini_erp/app/Models/ProdutoModel.php

// --- CORREÇÃO ---
// As linhas abaixo garantem que as classes PAI (Model) e de DEPENDÊNCIA (EstoqueModel)
// sejam carregadas ANTES de a classe ProdutoModel ser definida.
require_once BASE_PATH . '/app/Core/Model.php';
require_once BASE_PATH . '/app/Models/EstoqueModel.php';

class ProdutoModel extends Model {

    private $estoqueModel;

    public function __construct() {
        parent::__construct();
        // Agora o PHP já sabe o que é 'EstoqueModel' por causa do require_once acima
        $this->estoqueModel = new EstoqueModel();
    }

    public function getAll(): array {
        $sql = "SELECT p.id, p.nome, p.preco_base, p.descricao, IFNULL(SUM(e.quantidade), 0) as estoque_total
                FROM produtos p
                LEFT JOIN estoque e ON p.id = e.produto_id
                GROUP BY p.id
                ORDER BY p.nome ASC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById(int $id) {
        $sql = "SELECT p.id, p.nome, p.preco_base, p.descricao, IFNULL(SUM(e.quantidade), 0) as estoque_principal
                FROM produtos p
                LEFT JOIN estoque e ON p.id = e.produto_id
                WHERE p.id = :id
                GROUP BY p.id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create(array $data): array {
        $nome = $this->sanitize($data['nome'] ?? null);
        $preco_base = filter_var($data['preco_base'] ?? -1, FILTER_VALIDATE_FLOAT);
        $descricao = $this->sanitize($data['descricao'] ?? null);
        $estoque_principal = filter_var($data['estoque_principal'] ?? -1, FILTER_VALIDATE_INT);

        if (empty($nome) || $preco_base < 0 || $estoque_principal < 0) {
            return ['success' => false, 'message' => 'Dados de entrada inválidos ou faltando. Verifique o nome, preço e estoque.'];
        }

        $this->db->beginTransaction();
        try {
            $sql = "INSERT INTO produtos (nome, preco_base, descricao) VALUES (:nome, :preco_base, :descricao)";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':nome', $nome);
            $stmt->bindParam(':preco_base', $preco_base);
            $stmt->bindParam(':descricao', $descricao);
            $stmt->execute();

            $produtoId = (int)$this->db->lastInsertId();
            if (!$produtoId) { throw new Exception("Falha ao obter o ID do novo produto."); }

            $estoqueCriado = $this->estoqueModel->createInitialStock($produtoId, $estoque_principal);
            if (!$estoqueCriado) { throw new Exception("O método createInitialStock retornou 'false'."); }

            $this->db->commit();
            return ['success' => true, 'id' => $produtoId, 'message' => 'Sucesso!'];

        } catch (Exception $e) {
            $this->db->rollBack();
            error_log("Exception na criação de produto: " . $e->getMessage());
            return ['success' => false, 'message' => 'Erro geral na transação. Verifique os logs.'];
        }
    }

    public function update(int $id, array $data): array {
        $nome = $this->sanitize($data['nome'] ?? null);
        $preco_base = filter_var($data['preco_base'] ?? -1, FILTER_VALIDATE_FLOAT);
        $descricao = $this->sanitize($data['descricao'] ?? null);
        $estoque_principal = filter_var($data['estoque_principal'] ?? -1, FILTER_VALIDATE_INT);
        
        if (empty($nome) || $preco_base < 0 || $estoque_principal < 0) {
            return ['success' => false, 'message' => 'Dados de entrada inválidos para atualização.'];
        }

        $this->db->beginTransaction();
        try {
            $sql = "UPDATE produtos SET nome = :nome, preco_base = :preco_base, descricao = :descricao WHERE id = :id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindParam(':nome', $nome);
            $stmt->bindParam(':preco_base', $preco_base);
            $stmt->bindParam(':descricao', $descricao);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            $estoqueAtualizado = $this->estoqueModel->updateStockForProduct($id, $estoque_principal);
            if (!$estoqueAtualizado) { throw new Exception("O método updateStockForProduct retornou 'false'."); }

            $this->db->commit();
            return ['success' => true, 'message' => 'Sucesso!'];
        } catch (Exception $e) {
            $this->db->rollBack();
            error_log("Exception na atualização de produto ID {$id}: " . $e->getMessage());
            return ['success' => false, 'message' => 'Erro na transação de atualização. Verifique os logs.'];
        }
    }

    /**
     * Exclui um produto e seu estoque associado de forma transacional.
     * @param int $id O ID do produto a ser excluído.
     * @return array ['success' => bool, 'message' => string]
     */
    public function delete(int $id): array {
        $this->db->beginTransaction();
        try {
            // Passo 1: Excluir registos de estoque associados ao produto.
            $stmtEstoque = $this->db->prepare("DELETE FROM estoque WHERE produto_id = :id");
            $stmtEstoque->bindParam(':id', $id, PDO::PARAM_INT);
            $stmtEstoque->execute();

            // Passo 2: Excluir o produto principal.
            $stmtProduto = $this->db->prepare("DELETE FROM produtos WHERE id = :id");
            $stmtProduto->bindParam(':id', $id, PDO::PARAM_INT);
            $stmtProduto->execute();

            // Verifica se alguma linha foi realmente afetada/excluída.
            if ($stmtProduto->rowCount() === 0) {
                throw new Exception("Produto com ID {$id} não foi encontrado para exclusão.");
            }

            $this->db->commit();
            return ['success' => true, 'message' => 'Produto excluído com sucesso.'];

        } catch (PDOException $e) {
            $this->db->rollBack();
            // Verifica se o erro é uma violação de chave estrangeira (ex: produto em um pedido)
            if ($e->getCode() == '23000') {
                $errorMessage = "Não é possível excluir o produto, pois ele está associado a um ou mais pedidos.";
                error_log("Tentativa de excluir produto ID {$id} associado a pedidos.");
                return ['success' => false, 'message' => $errorMessage];
            }
            error_log("Erro de banco de dados ao excluir o produto ID {$id}: " . $e->getMessage());
            return ['success' => false, 'message' => 'Erro de banco de dados ao excluir o produto.'];
        } catch (Exception $e) {
            $this->db->rollBack();
            error_log("Erro geral ao excluir o produto ID {$id}: " . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
}
