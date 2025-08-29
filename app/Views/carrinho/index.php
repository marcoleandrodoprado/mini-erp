<?php
// Arquivo: app/Views/carrinho/index.php
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mini ERP - <?php echo htmlspecialchars($pageTitle ?? 'Carrinho'); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        /* --- CORREÇÃO ADICIONADA AQUI --- */
        /* Adiciona um espaçamento no topo do corpo para a barra de navegação fixa */
        body { 
            padding-top: 70px; 
            background-color: #f8f9fa; 
        }
        .container { 
            margin-top: 30px; 
        }
    </style>
</head>
<body>
    <?php include_once BASE_PATH . '/app/Views/layouts/navbar.php'; ?>

    <div class="container">
        <h1 class="mb-4">Meu Carrinho de Compras</h1>

        <div class="row">
            <!-- Coluna de Itens do Carrinho -->
            <div class="col-lg-8">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <?php if (empty($carrinho)): ?>
                            <p class="text-center text-muted">Seu carrinho está vazio.</p>
                            <div class="text-center">
                                <a href="index.php?controller=produto&action=index" class="btn btn-primary">Ver produtos</a>
                            </div>
                        <?php else: ?>
                            <ul class="list-group list-group-flush">
                                <?php foreach ($carrinho as $item): ?>
                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="my-0"><?php echo htmlspecialchars($item['nome']); ?></h6>
                                            <small class="text-muted">Quantidade: <?php echo htmlspecialchars($item['qty']); ?></small>
                                        </div>
                                        <span class="text-muted">R$ <?php echo number_format($item['preco'] * $item['qty'], 2, ',', '.'); ?></span>
                                        <a href="index.php?controller=carrinho&action=remove&id=<?php echo $item['id']; ?>" class="btn btn-sm btn-outline-danger" title="Remover item">
                                            <i class="bi bi-x-lg"></i>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Coluna de Resumo e Frete -->
            <div class="col-lg-4">
                <div class="card shadow-sm mb-3">
                    <div class="card-header">
                        <h5 class="mb-0">Resumo do Pedido</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Subtotal</span>
                                <strong>R$ <?php echo number_format($subtotal, 2, ',', '.'); ?></strong>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Frete</span>
                                <strong>R$ <?php echo number_format($frete, 2, ',', '.'); ?></strong>
                            </li>
                            <li class="list-group-item d-flex justify-content-between bg-light">
                                <span class="fw-bold">Total</span>
                                <strong class="fw-bold">R$ <?php echo number_format($total, 2, ',', '.'); ?></strong>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Calcular Frete e Endereço</h5>
                        <div class="mb-3">
                            <label for="cep" class="form-label">CEP</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="cep" placeholder="00000-000">
                                <button class="btn btn-outline-secondary" type="button" id="btn-buscar-cep">Buscar</button>
                            </div>
                            <div id="cep-loading" class="form-text d-none">Buscando...</div>
                            <div id="cep-error" class="text-danger form-text d-none"></div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Rua</label>
                            <input type="text" class="form-control" id="rua" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Bairro</label>
                            <input type="text" class="form-control" id="bairro" readonly>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Cidade / UF</label>
                            <input type="text" class="form-control" id="cidade-uf" readonly>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const btnBuscarCep = document.getElementById('btn-buscar-cep');
        const cepInput = document.getElementById('cep');
        const cepLoading = document.getElementById('cep-loading');
        const cepError = document.getElementById('cep-error');

        btnBuscarCep.addEventListener('click', function() {
            const cep = cepInput.value;
            cepLoading.classList.remove('d-none');
            cepError.classList.add('d-none');

            fetch(`index.php?controller=carrinho&action=getEndereco&cep=${cep}`)
                .then(response => {
                    if (!response.ok) {
                        return response.json().then(err => { throw new Error(err.error || 'Erro de rede'); });
                    }
                    return response.json();
                })
                .then(data => {
                    cepLoading.classList.add('d-none');
                    document.getElementById('rua').value = data.logradouro || '';
                    document.getElementById('bairro').value = data.bairro || '';
                    document.getElementById('cidade-uf').value = `${data.localidade || ''} / ${data.uf || ''}`;
                })
                .catch(error => {
                    cepLoading.classList.add('d-none');
                    cepError.textContent = error.message;
                    cepError.classList.remove('d-none');
                    document.getElementById('rua').value = '';
                    document.getElementById('bairro').value = '';
                    document.getElementById('cidade-uf').value = '';
                });
        });
    });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
