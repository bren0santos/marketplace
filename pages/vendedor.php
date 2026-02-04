<?php
include '../includes/config.php';
include '../includes/functions.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    redirecionar('index.php');
}

$vendedor_id = intval($_GET['id']);
$titulo_pagina = 'Perfil do Vendedor';

// Obter informações do vendedor
$result = $conn->query("
    SELECT v.*, u.nome
    FROM vendedores v
    JOIN usuarios u ON v.usuario_id = u.id
    WHERE v.id = $vendedor_id AND v.ativo = TRUE
");

if (!$result || $result->num_rows == 0) {
    redirecionar('index.php');
}

$vendedor = $result->fetch_assoc();

// Obter estatísticas
$stats = obter_stats_loja($vendedor_id);

// Obter produtos do vendedor
$produtos = $conn->query("
    SELECT p.*, (SELECT AVG(avaliacao) FROM avaliacoes WHERE produto_id = p.id) as media_avaliacao
    FROM produtos p
    WHERE p.vendedor_id = $vendedor_id AND p.ativo = TRUE
    ORDER BY p.data_criacao DESC
    LIMIT 12
");

// Obter avaliações do vendedor
$avaliacoes = $conn->query("
    SELECT DISTINCT a.avaliacao, COUNT(*) as total
    FROM avaliacoes a
    WHERE a.vendedor_id = $vendedor_id
    GROUP BY a.avaliacao
    ORDER BY a.avaliacao DESC
");
?>

<?php include '../includes/header.php'; ?>

<!-- Perfil do Vendedor -->
<div class="seller-header">
    <div class="row align-items-center">
        <div class="col-md-8">
            <h2><?php echo htmlspecialchars($vendedor['nome_loja']); ?></h2>
            <p class="text-muted mb-3">
                <?php echo htmlspecialchars($vendedor['descricao'] ?? 'Loja online'); ?>
            </p>

            <div class="seller-rating mb-3">
                <div>
                    <?php echo exibir_estrelas(round($stats['avaliacao'])); ?>
                    <span class="ms-2">
                        <strong><?php echo number_format($stats['avaliacao'], 1); ?}</strong> 
                        de 5 estrelas
                    </span>
                </div>
                <small class="text-muted d-block mt-1">
                    <i class="fas fa-check-circle text-success"></i> 
                    <?php echo $stats['vendas']; ?> vendas realizadas
                </small>
            </div>
        </div>
        <div class="col-md-4 text-center">
            <i class="fas fa-store" style="font-size: 4rem; color: #ff9500;"></i>
        </div>
    </div>
</div>

<!-- Estatísticas -->
<div class="row mb-5">
    <div class="col-md-3 mb-3">
        <div class="stat-card text-center">
            <div class="stat-number"><?php echo $stats['vendas']; ?></div>
            <div class="stat-label">Vendas</div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card text-center">
            <div class="stat-number"><?php echo $stats['produtos']; ?></div>
            <div class="stat-label">Produtos</div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card text-center">
            <div class="stat-number"><?php echo number_format($stats['avaliacao'], 1); ?></div>
            <div class="stat-label">Avaliação</div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card text-center">
            <div class="stat-number"><?php echo formatar_moeda($stats['receita']); ?></div>
            <div class="stat-label">Receita Total</div>
        </div>
    </div>
</div>

<!-- Produtos -->
<h4 class="mb-4">
    <i class="fas fa-box"></i> Produtos em Destaque
</h4>

<?php if ($produtos && $produtos->num_rows > 0): ?>
    <div class="row mb-5">
        <?php while ($produto = $produtos->fetch_assoc()): ?>
            <div class="col-md-3 col-sm-6 mb-4">
                <div class="card product-card h-100">
                    <img src="https://via.placeholder.com/300x200?text=<?php echo urlencode($produto['nome']); ?>" 
                         class="card-img-top" alt="<?php echo htmlspecialchars($produto['nome']); ?>">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">
                            <?php echo htmlspecialchars(substr($produto['nome'], 0, 40)); ?>
                        </h5>
                        <div class="product-rating mb-2">
                            <?php 
                            $avaliacao = round($produto['media_avaliacao'] ?? 0);
                            echo exibir_estrelas($avaliacao);
                            ?>
                        </div>
                        <div class="product-price mb-3">
                            <?php echo formatar_moeda($produto['preco']); ?>
                        </div>
                        <a href="produto.php?id=<?php echo $produto['id']; ?>" 
                           class="btn btn-sm btn-primary mt-auto">
                            <i class="fas fa-eye"></i> Ver Detalhes
                        </a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>

    <div class="text-center mb-5">
        <a href="produtos.php?vendedor=<?php echo $vendedor_id; ?>" class="btn btn-outline-primary">
            <i class="fas fa-list"></i> Ver Todos os Produtos
        </a>
    </div>
<?php endif; ?>

<!-- Avaliações -->
<h4 class="mb-4">
    <i class="fas fa-star"></i> Avaliações do Vendedor
</h4>

<?php if ($avaliacoes && $avaliacoes->num_rows > 0): ?>
    <div class="row mb-5">
        <div class="col-md-6">
            <?php 
            $avaliacao_count = [];
            $avaliacoes_result = $conn->query("
                SELECT DISTINCT a.avaliacao, COUNT(*) as total
                FROM avaliacoes a
                WHERE a.vendedor_id = $vendedor_id
                GROUP BY a.avaliacao
                ORDER BY a.avaliacao DESC
            ");
            
            while ($row = $avaliacoes_result->fetch_assoc()) {
                $avaliacao_count[$row['avaliacao']] = $row['total'];
            }
            
            $total_avaliacoes = array_sum($avaliacao_count);
            ?>
            
            <?php for ($i = 5; $i >= 1; $i--): ?>
                <div class="rating-bar">
                    <span class="rating-label">
                        <?php echo $i; ?> <i class="fas fa-star" style="color: #ffc107;"></i>
                    </span>
                    <div class="progress">
                        <div class="progress-bar bg-warning" 
                             style="width: <?php echo ($total_avaliacoes > 0) ? (($avaliacao_count[$i] ?? 0) / $total_avaliacoes * 100) : 0; ?>%"></div>
                    </div>
                    <span class="rating-count"><?php echo $avaliacao_count[$i] ?? 0; ?></span>
                </div>
            <?php endfor; ?>
        </div>
    </div>
<?php else: ?>
    <div class="alert alert-info">
        <i class="fas fa-info-circle"></i> 
        Este vendedor ainda não possui avaliações.
    </div>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
