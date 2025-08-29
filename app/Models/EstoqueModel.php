<?php
// Arquivo: mini_erp/app/Models/EstoqueModel.php
require_once BASE_PATH . '/app/Core/Model.php';

class EstoqueModel extends Model {
    public function createInitialStock(int $produtoId, int $quantidade): bool {
        try {
            $sql = "INSERT INTO estoque (produto_id, quantidade) VALUES (:produto_id, :quantidade)";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':produto_id', $produtoId, PDO::PARAM_INT);
            $stmt->bindValue(':quantidade', max(0, $quantidade), PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Erro ao criar estoque inicial para o produto ID {$produtoId}: " . $e->getMessage());
            return false;
        }
    }

    public function updateStockForProduct(int $produtoId, int $quantidade): bool {
        try {
            // Esta query assume uma única entrada de estoque por produto (sem variações ainda)
            $sql = "UPDATE estoque SET quantidade = :quantidade WHERE produto_id = :produto_id";
            $stmt = $this->db->prepare($sql);
            $stmt->bindValue(':quantidade', max(0, $quantidade), PDO::PARAM_INT);
            $stmt->bindValue(':produto_id', $produtoId, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Erro ao atualizar estoque para o produto ID {$produtoId}: " . $e->getMessage());
            return false;
        }
    }
}

?>