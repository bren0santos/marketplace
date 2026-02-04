<?php
include 'includes/config.php';
include 'includes/functions.php';

$titulo_pagina = 'MercadoMax - Marketplace Online';

// Obter categorias
$categorias = obter_categorias();

// Obter produtos em destaque
$produtos_destaques = $conn->query("
    SELECT p.*, v.nome_loja, (SELECT AVG(avaliacao) FROM avaliacoes WHERE produto_id = p.id) as media_avaliacao
    FROM produtos p
    JOIN vendedores v ON p.vendedor_id = v.id
    WHERE p.ativo = TRUE
    ORDER BY RAND() LIMIT 8
");

// Obter vendedores top
$top_vendedores = $conn->query("
    SELECT v.*, u.nome,
           (SELECT COUNT(*) FROM pedidos WHERE vendedor_id = v.id AND status = 'entregue') as total_vendas,
           (SELECT AVG(avaliacao) FROM avaliacoes WHERE vendedor_id = v.id) as media_avaliacao
    FROM vendedores v
    JOIN usuarios u ON v.usuario_id = u.id
    WHERE v.ativo = TRUE
    ORDER BY total_vendas DESC LIMIT 6
");
?>

<?php include 'includes/header.php'; ?>

<!-- Hero Banner -->
<div class="hero">
    <h1>Bem-vindo ao MercadoMax</h1>
    <p>O maior marketplace de compra e venda do Brasil</p>
    <form action="pages/produtos.php" method="GET" class="mt-4">
        <div class="input-group input-group-lg" style="max-width: 600px; margin: 0 auto;">
            <input type="text" name="q" class="form-control" placeholder="Busque por produtos..." required>
            <button class="btn btn-light" type="submit">
                <i class="fas fa-search"></i> Buscar
            </button>
        </div>
    </form>
</div>

<!-- Categorias -->
<section class="mb-5">
    <h3 class="mb-4">
        <i class="fas fa-list"></i> Explore as Categorias
    </h3>
    <div class="row">
        <?php foreach ($categorias as $categoria): ?>
            <div class="col-md-3 col-sm-6 mb-3">
                <a href="pages/produtos.php?categoria=<?php echo $categoria['id']; ?>" class="text-decoration-none">
                    <div class="card text-center category-card p-3" style="cursor: pointer; transition: all 0.3s;">
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($categoria['nome']); ?></h5>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Produtos em Destaque -->
<section class="mb-5">
    <h3 class="mb-4">
        <i class="fas fa-star"></i> Produtos em Destaque
    </h3>
    <div class="row">
        <?php 
        if ($produtos_destaques && $produtos_destaques->num_rows > 0):
            while ($produto = $produtos_destaques->fetch_assoc()): 
        ?>
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="card product-card">
                    <img src="https://via.placeholder.com/300x200?text=<?php echo urlencode($produto['nome']); ?>" 
                         class="card-img-top" alt="<?php echo htmlspecialchars($produto['nome']); ?>">
                    <div class="card-body">
                        <h5 class="card-title" style="height: 40px; overflow: hidden;">
                            <?php echo htmlspecialchars(substr($produto['nome'], 0, 50)); ?>
                        </h5>
                        <p class="card-text text-muted small">
                            <i class="fas fa-store"></i> <?php echo htmlspecialchars($produto['nome_loja']); ?>
                        </p>
                        
                        <div class="product-rating mb-2">
                            <?php 
                            $avaliacao = round($produto['media_avaliacao'] ?? 0);
                            echo exibir_estrelas($avaliacao);
                            ?>
                            <small><?php echo number_format($produto['media_avaliacao'] ?? 0, 1); ?> (20 avaliações)</small>
                        </div>
                        
                        <div class="product-price mb-3">
                            <?php echo formatar_moeda($produto['preco']); ?>
                        </div>
                        
                        <a href="pages/produto.php?id=<?php echo $produto['id']; ?>" class="btn btn-sm btn-outline-primary w-100 mb-2">
                            <i class="fas fa-eye"></i> Ver Detalhes
                        </a>
                    </div>
                </div>
            </div>
        <?php 
            endwhile;
        else:
        ?>
            <div class="col-12">
                <p class="text-center text-muted">Nenhum produto disponível no momento.</p>
            </div>
        <?php 
        endif; 
        ?>
    </div>
</section>

<!-- Top Vendedores -->
<section class="mb-5">
    <h3 class="mb-4">
        <i class="fas fa-trophy"></i> Top Vendedores
    </h3>
    <div class="row">
        <?php 
        if ($top_vendedores && $top_vendedores->num_rows > 0):
            while ($vendedor = $top_vendedores->fetch_assoc()): 
        ?>
            <div class="col-md-4 col-sm-6 mb-4">
                <div class="card text-center p-4">
                    <div class="mb-3">
                        <i class="fas fa-store" style="font-size: 3rem; color: #ff9500;"></i>
                    </div>
                    <h5 class="card-title"><?php echo htmlspecialchars($vendedor['nome_loja']); ?></h5>
                    <p class="text-muted small mb-2">
                        <?php echo htmlspecialchars($vendedor['nome']); ?>
                    </p>
                    
                    <div class="mb-3">
                        <?php echo exibir_estrelas(round($vendedor['media_avaliacao'] ?? 0)); ?>
                        <br>
                        <small class="text-muted">
                            <?php echo number_format($vendedor['media_avaliacao'] ?? 0, 1); ?> - 
                            <?php echo $vendedor['total_vendas']; ?> vendas
                        </small>
                    </div>
                    
                    <a href="pages/vendedor.php?id=<?php echo $vendedor['id']; ?>" class="btn btn-sm btn-primary">
                        <i class="fas fa-eye"></i> Visitar Loja
                    </a>
                </div>
            </div>
        <?php 
            endwhile;
        endif; 
        ?>
    </div>
</section>

<!-- Depoimentos -->
<section class="mb-5">
    <h3 class="mb-4">
        <i class="fas fa-quote-left"></i> O que dizem sobre a MercadoMax
    </h3>
    <div class="row">
        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body">
                    <div class="mb-3">
                        <i class="fas fa-star" style="color: #ffc107;"></i>
                        <i class="fas fa-star" style="color: #ffc107;"></i>
                        <i class="fas fa-star" style="color: #ffc107;"></i>
                        <i class="fas fa-star" style="color: #ffc107;"></i>
                        <i class="fas fa-star" style="color: #ffc107;"></i>
                    </div>
                    <p class="card-text">"Excelente marketplace! Produtos de qualidade e atendimento rápido."</p>
                    <footer class="blockquote-footer">João Silva</footer>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body">
                    <div class="mb-3">
                        <i class="fas fa-star" style="color: #ffc107;"></i>
                        <i class="fas fa-star" style="color: #ffc107;"></i>
                        <i class="fas fa-star" style="color: #ffc107;"></i>
                        <i class="fas fa-star" style="color: #ffc107;"></i>
                        <i class="fas fa-star" style="color: #ffc107;"></i>
                    </div>
                    <p class="card-text">"Recomendo! Segurança nas compras e variedade de produtos."</p>
                    <footer class="blockquote-footer">Maria Santos</footer>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card">
                <div class="card-body">
                    <div class="mb-3">
                        <i class="fas fa-star" style="color: #ffc107;"></i>
                        <i class="fas fa-star" style="color: #ffc107;"></i>
                        <i class="fas fa-star" style="color: #ffc107;"></i>
                        <i class="fas fa-star" style="color: #ffc107;"></i>
                        <i class="fas fa-star" style="color: #ffc107;"></i>
                    </div>
                    <p class="card-text">"Melhor que outras plataformas! Entrega rápida e segura."</p>
                    <footer class="blockquote-footer">Pedro Costa</footer>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
