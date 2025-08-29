<?php
// Arquivo: app/Views/layouts/navbar.php
$cart_count = count($_SESSION['cart'] ?? []);
?>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="index.php?controller=produto&action=index">
            <i class="bi bi-box-seam"></i> Mini ERP
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php?controller=produto&action=index">Produtos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="index.php?controller=carrinho&action=index">
                        <i class="bi bi-cart"></i> Carrinho
                        <?php if ($cart_count > 0): ?>
                            <span class="badge rounded-pill bg-primary"><?php echo $cart_count; ?></span>
                        <?php endif; ?>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
