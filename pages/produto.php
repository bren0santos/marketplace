<?php
include '../includes/config.php';
include '../includes/functions.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    redirecionar('produtos.php');
}

$produto_id = intval($_GET['id']);

// Obter produto
$result = $conn->query("
    SELECT p.*, v.id as vendedor_id, v.nome_loja, c.nome as categoria_nome,
           (SELECT AVG(avaliacao) FROM avaliacoes WHERE produto_id = p.id) as media_avaliacao,
           (SELECT COUNT(*) FROM avaliacoes WHERE produto_id = p.id) as total_avaliacoes
    FROM produtos p
    JOIN vendedores v ON p.vendedor_id = v.id
    LEFT JOIN categorias c ON p.categoria_id = c.id
    WHERE p.id = $produto_id AND p.ativo = TRUE
");

if (!$result || $result->num_rows == 0) {
    definir_mensagem('danger', 'Produto não encontrado!');
    redirecionar('produtos.php');
}

$produto = $result->fetch_assoc();
$titulo_pagina = htmlspecialchars($produto['nome']);

// Obter avaliações do produto
$avaliacoes_result = $conn->query("
    SELECT a.*, u.nome 
    FROM avaliacoes a
    JOIN usuarios u ON a.usuario_id = u.id
    WHERE a.produto_id = $produto_id
    ORDER BY a.data_avaliacao DESC
    LIMIT 10
");

// Produtos relacionados
$relacionados = $conn->query("
    SELECT p.*, v.nome_loja,
           (SELECT AVG(avaliacao) FROM avaliacoes WHERE produto_id = p.id) as media_avaliacao
    FROM produtos p
    JOIN vendedores v ON p.vendedor_id = v.id
    WHERE p.categoria_id = {$produto['categoria_id']} 
    AND p.id != $produto_id
    AND p.ativo = TRUE
    ORDER BY RAND() LIMIT 4
");

// Processar adição ao carrinho
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['adicionar_carrinho'])) {
    if (!usuario_logado()) {
        definir_mensagem('danger', 'Você precisa estar logado para adicionar itens ao carrinho!');
    } else {
        $quantidade = intval($_POST['quantidade'] ?? 1);
        
        if ($quantidade > 0 && $quantidade <= $produto['estoque']) {
            if (!isset($_SESSION['carrinho'])) {
                $_SESSION['carrinho'] = [];
            }
            
            if (isset($_SESSION['carrinho'][$produto_id])) {
                $_SESSION['carrinho'][$produto_id] += $quantidade;
            } else {
                $_SESSION['carrinho'][$produto_id] = $quantidade;
            }
            
            definir_mensagem('success', 'Produto adicionado ao carrinho com sucesso!');
        } else {
            definir_mensagem('danger', 'Quantidade inválida ou fora de estoque!');
        }
    }
}
?>

<?php include '../includes/header.php'; ?>

<?php exibir_mensagem('success'); ?>
<?php exibir_mensagem('danger'); ?>

<!-- Produto -->
<div class="row mb-5">
    <div class="col-md-6">
        <img src="https://via.placeholder.com/500x400?text=<?php echo urlencode($produto['nome']); ?>" 
             class="img-fluid rounded" alt="<?php echo htmlspecialchars($produto['nome']); ?>"
             style="width: 100%; height: auto;">
        
        <div class="mt-3">
            <p class="text-muted">
                <a href="produtos.php?categoria=<?php echo $produto['categoria_id']; ?>" class="text-decoration-none">
                    <?php echo htmlspecialchars($produto['categoria_nome']); ?>
                </a>
            </p>
        </div>
    </div>

    <div class="col-md-6">
        <h2><?php echo htmlspecialchars($produto['nome']); ?></h2>
        
        <!-- Avaliação -->
        <div class="mb-3">
            <div class="product-rating">
                <?php 
                $avaliacao = round($produto['media_avaliacao'] ?? 0);
                echo exibir_estrelas($avaliacao);
                ?>
                <span class="ms-2">
                    <?php echo number_format($produto['media_avaliacao'] ?? 0, 1); ?> 
                    (<?php echo $produto['total_avaliacoes']; ?> avaliações)
                </span>
            </div>
        </div>

        <!-- Preço -->
        <div class="product-price mb-3" style="font-size: 2.5rem;">
            <?php echo formatar_moeda($produto['preco']); ?>
        </div>

        <!-- Estoque -->
        <div class="alert <?php echo $produto['estoque'] > 0 ? 'alert-success' : 'alert-danger'; ?> mb-3">
            <?php if ($produto['estoque'] > 0): ?>
                <i class="fas fa-check-circle"></i> 
                <?php echo $produto['estoque']; ?> em estoque
            <?php else: ?>
                <i class="fas fa-times-circle"></i> Fora de estoque
            <?php endif; ?>
        </div>

        <!-- Descrição -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-info-circle"></i> Descrição</h5>
            </div>
            <div class="card-body">
                <p><?php echo nl2br(htmlspecialchars($produto['descricao'])); ?></p>
            </div>
        </div>

        <!-- Vendedor -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-store"></i> Informações do Vendedor</h5>
            </div>
            <div class="card-body">
                <p>
                    <strong><?php echo htmlspecialchars($produto['nome_loja']); ?></strong>
                </p>
                <a href="vendedor.php?id=<?php echo $produto['vendedor_id']; ?>" class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-eye"></i> Visitar Loja
                </a>
            </div>
        </div>

        <!-- Adicionar ao Carrinho -->
        <?php if ($produto['estoque'] > 0): ?>
            <form method="POST">
                <div class="input-group mb-3">
                    <label class="input-group-text">Quantidade:</label>
                    <input type="number" name="quantidade" class="form-control" 
                           value="1" min="1" max="<?php echo $produto['estoque']; ?>" required>
                </div>
                
                <button type="submit" name="adicionar_carrinho" class="btn btn-primary btn-lg w-100">
                    <i class="fas fa-shopping-cart"></i> Adicionar ao Carrinho
                </button>
            </form>
        <?php else: ?>
            <button class="btn btn-secondary btn-lg w-100" disabled>
                <i class="fas fa-times-circle"></i> Fora de Estoque
            </button>
        <?php endif; ?>
    </div>
</div>

<!-- Avaliações -->
<div class="row mb-5">
    <div class="col-12">
        <h4 class="mb-4">
            <i class="fas fa-comments"></i> Avaliações do Produto
        </h4>

        <?php if ($avaliacoes_result && $avaliacoes_result->num_rows > 0): ?>
            <?php while ($avaliacao = $avaliacoes_result->fetch_assoc()): ?>
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="card-title"><?php echo htmlspecialchars($avaliacao['nome']); ?></h6>
                                <div class="product-rating">
                                    <?php echo exibir_estrelas($avaliacao['avaliacao']); ?>
                                </div>
                            </div>
                            <small class="text-muted">
                                <?php echo date('d/m/Y', strtotime($avaliacao['data_avaliacao'])); ?>
                            </small>
                        </div>
                        <p class="card-text mt-2">
                            <?php echo htmlspecialchars($avaliacao['comentario']); ?>
                        </p>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="text-muted">Nenhuma avaliação ainda. Seja o primeiro a avaliar!</p>
        <?php endif; ?>
    </div>
</div>

<!-- Produtos Relacionados -->
<?php if ($relacionados && $relacionados->num_rows > 0): ?>
<div class="row">
    <div class="col-12 mb-4">
        <h4>
            <i class="fas fa-th"></i> Produtos Relacionados
        </h4>
    </div>
    
    <?php while ($rel = $relacionados->fetch_assoc()): ?>
        <div class="col-md-3 col-sm-6 mb-4">
            <div class="card product-card h-100">
                <img src="https://via.placeholder.com/300x200?text=<?php echo urlencode($rel['nome']); ?>" 
                     class="card-img-top" alt="<?php echo htmlspecialchars($rel['nome']); ?>">
                <div class="card-body">
                    <h5 class="card-title">
                        <?php echo htmlspecialchars(substr($rel['nome'], 0, 50)); ?>
                    </h5>
                    <p class="card-text text-muted small">
                        <?php echo htmlspecialchars($rel['nome_loja']); ?>
                    </p>
                    <div class="product-price mb-3">
                        <?php echo formatar_moeda($rel['preco']); ?>
                    </div>
                    <a href="produto.php?id=<?php echo $rel['id']; ?>" class="btn btn-sm btn-outline-primary w-100">
                        <i class="fas fa-eye"></i> Ver
                    </a>
                </div>
            </div>
        </div>
    <?php endwhile; ?>
</div>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
