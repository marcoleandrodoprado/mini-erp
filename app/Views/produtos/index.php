<?php
// Arquivo: app/Views/produtos/index.php
$isEditing = isset($produtoParaEditar) && $produtoParaEditar;
$formAction = $isEditing ? "index.php?controller=produto&action=update" : "index.php?controller=produto&action=store";
$cardTitle = $isEditing ? "Editar Produto #" . htmlspecialchars($produtoParaEditar['id']) : "Cadastrar Novo Produto";
$buttonText = $isEditing ? "Atualizar Produto" : "Salvar Produto";
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini ERP - <?php echo htmlspecialchars($pageTitle ?? 'Produtos'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        /* Adiciona um espaçamento no topo do corpo para a barra de navegação fixa */
        body { padding-top: 70px; background-color: #f8f9fa; } 
        .container { margin-top: 30px; }
        .card-header { background-color: #007bff; color: white; }
        .table th, .table td { vertical-align: middle; }
        .modal-header-info { background-color: #0dcaf0; color: white; }
    </style>
</head>
<body>
    
    <!-- PASSO 1: INCLUIR A BARRA DE NAVEGAÇÃO -->
    <?php include_once BASE_PATH . '/app/Views/layouts/navbar.php'; ?>

    <div class="container">
        <h1 class="mb-4 text-center"><?php echo htmlspecialchars($pageTitle ?? 'Gerenciamento de Produtos'); ?></h1>

        <?php if (isset($flashMessage)): ?>
            <div class="alert alert-<?php echo htmlspecialchars($flashMessage['type']); ?> alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($flashMessage['message']); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <!-- Formulário de Cadastro/Edição -->
        <div class="card shadow-sm mb-4">
            <div class="card-header"><h5 class="mb-0"><?php echo $cardTitle; ?></h5></div>
            <div class="card-body">
                <form id="formProduto" method="POST" action="<?php echo $formAction; ?>">
                    <?php if ($isEditing): ?>
                        <input type="hidden" name="produto_id" value="<?php echo htmlspecialchars($produtoParaEditar['id']); ?>">
                    <?php endif; ?>
                    <div class="row">
                        <div class="col-md-6 mb-3"><label for="nomeProduto" class="form-label">Nome do Produto <span class="text-danger">*</span></label><input type="text" class="form-control" id="nomeProduto" name="nome" value="<?php echo htmlspecialchars($produtoParaEditar['nome'] ?? ''); ?>" required></div>
                        <div class="col-md-3 mb-3"><label for="precoProduto" class="form-label">Preço Base (R$) <span class="text-danger">*</span></label><input type="number" class="form-control" id="precoProduto" name="preco_base" step="0.01" min="0" value="<?php echo htmlspecialchars($produtoParaEditar['preco_base'] ?? ''); ?>" required></div>
                        <div class="col-md-3 mb-3"><label for="estoqueProduto" class="form-label">Estoque <span class="text-danger">*</span></label><input type="number" class="form-control" id="estoqueProduto" name="estoque_principal" min="0" value="<?php echo htmlspecialchars($produtoParaEditar['estoque_principal'] ?? '0'); ?>" required></div>
                    </div>
                    <div class="mb-3"><label for="descricaoProduto" class="form-label">Descrição</label><textarea class="form-control" id="descricaoProduto" name="descricao" rows="2"><?php echo htmlspecialchars($produtoParaEditar['descricao'] ?? ''); ?></textarea></div>
                    <div class="d-flex justify-content-end">
                        <?php if ($isEditing): ?><a href="index.php?controller=produto&action=index" class="btn btn-secondary me-2">Cancelar Edição</a><?php endif; ?>
                        <button type="submit" class="btn <?php echo $isEditing ? 'btn-warning' : 'btn-primary'; ?>"><i class="bi bi-save"></i> <?php echo $buttonText; ?></button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabela de Produtos Cadastrados -->
        <div class="card shadow-sm">
            <div class="card-header"><h5 class="mb-0">Produtos Cadastrados</h5></div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead class="table-light">
                            <tr><th>ID</th><th>Nome</th><th>Preço Base</th><th>Estoque</th><th>Ações</th></tr>
                        </thead>
                        <tbody>
                            <?php if (empty($produtos)): ?>
                                <tr><td colspan="5" class="text-center text-muted">Nenhum produto cadastrado.</td></tr>
                            <?php else: ?>
                                <?php foreach ($produtos as $produto): ?>
                                    <tr>
                                        <th><?php echo htmlspecialchars($produto['id']); ?></th>
                                        <td><?php echo htmlspecialchars($produto['nome']); ?></td>
                                        <td>R$ <?php echo number_format(floatval($produto['preco_base']), 2, ',', '.'); ?></td>
                                        <td><?php echo htmlspecialchars($produto['estoque_total'] ?? 0); ?></td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-info btn-sm view-btn" data-id="<?php echo $produto['id']; ?>" title="Ver Detalhes"><i class="bi bi-eye"></i></button>
                                            <a href="index.php?controller=produto&action=edit&id=<?php echo $produto['id']; ?>" class="btn btn-warning btn-sm" title="Editar"><i class="bi bi-pencil-square"></i></a>
                                            <!-- PASSO 2: BOTÃO COMPRAR ADICIONADO -->
                                            <a href="index.php?controller=carrinho&action=add&id=<?php echo $produto['id']; ?>" class="btn btn-success btn-sm" title="Comprar"><i class="bi bi-cart-plus"></i></a>
                                            <a href="index.php?controller=produto&action=delete&id=<?php echo $produto['id']; ?>" class="btn btn-danger btn-sm" title="Excluir" onclick="return confirm('Tem a certeza que deseja excluir este produto?');"><i class="bi bi-trash"></i></a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para Detalhes do Produto -->
    <div class="modal fade" id="detailsModal" tabindex="-1" aria-labelledby="detailsModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header modal-header-info">
                    <h5 class="modal-title" id="detailsModalLabel">Detalhes do Produto</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="modal-content-loading" class="text-center">
                        <div class="spinner-border" role="status"><span class="visually-hidden">A carregar...</span></div>
                    </div>
                    <div id="modal-content-details" class="d-none">
                        <p><strong>ID:</strong> <span id="detail-id"></span></p>
                        <p><strong>Nome:</strong> <span id="detail-nome"></span></p>
                        <p><strong>Preço Base:</strong> R$ <span id="detail-preco"></span></p>
                        <p><strong>Estoque Atual:</strong> <span id="detail-estoque"></span></p>
                        <p><strong>Descrição:</strong></p>
                        <p id="detail-descricao" style="white-space: pre-wrap;"></p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const detailsModal = new bootstrap.Modal(document.getElementById('detailsModal'));
        const modalLoading = document.getElementById('modal-content-loading');
        const modalDetails = document.getElementById('modal-content-details');
        document.querySelectorAll('.view-btn').forEach(button => {
            button.addEventListener('click', function() {
                const productId = this.dataset.id;
                modalLoading.classList.remove('d-none');
                modalDetails.classList.add('d-none');
                detailsModal.show();
                fetch(`index.php?controller=produto&action=show&id=${productId}`)
                    .then(response => response.json())
                    .then(result => {
                        if (result.success) {
                            const produto = result.data;
                            document.getElementById('detail-id').textContent = produto.id;
                            document.getElementById('detail-nome').textContent = produto.nome;
                            document.getElementById('detail-preco').textContent = parseFloat(produto.preco_base).toFixed(2).replace('.', ',');
                            document.getElementById('detail-estoque').textContent = produto.estoque_principal ?? '0';
                            document.getElementById('detail-descricao').textContent = produto.descricao || 'Nenhuma descrição fornecida.';
                            modalLoading.classList.add('d-none');
                            modalDetails.classList.remove('d-none');
                        } else {
                            document.getElementById('modal-content-details').innerHTML = `<p class="text-danger">${result.message}</p>`;
                            modalLoading.classList.add('d-none');
                            modalDetails.classList.remove('d-none');
                        }
                    })
                    .catch(error => {
                        console.error('Erro na chamada fetch:', error);
                        document.getElementById('modal-content-details').innerHTML = `<p class="text-danger">Ocorreu um erro ao carregar os detalhes.</p>`;
                        modalLoading.classList.add('d-none');
                        modalDetails.classList.remove('d-none');
                    });
            });
        });
    });
    </script>
</body>
</html>
