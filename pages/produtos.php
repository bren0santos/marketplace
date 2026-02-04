<?php
include '../includes/config.php';
include '../includes/functions.php';

$titulo_pagina = 'Produtos';

// Filtros
$filtro_categoria = isset($_GET['categoria']) ? intval($_GET['categoria']) : 0;
$filtro_q = isset($_GET['q']) ? limpar_input($_GET['q']) : '';
$filtro_preco_min = isset($_GET['preco_min']) ? floatval($_GET['preco_min']) : 0;
$filtro_preco_max = isset($_GET['preco_max']) ? floatval($_GET['preco_max']) : 999999;
$pagina = isset($_GET['pagina']) ? intval($_GET['pagina']) : 1;
$por_pagina = 12;
$offset = ($pagina - 1) * $por_pagina;

// Construir query
$where = "WHERE p.ativo = TRUE";

if ($filtro_categoria > 0) {
    $where .= " AND p.categoria_id = $filtro_categoria";
}

if (!empty($filtro_q)) {
    $where .= " AND (p.nome LIKE '%$filtro_q%' OR p.descricao LIKE '%$filtro_q%')";
}

if ($filtro_preco_min > 0) {
    $where .= " AND p.preco >= $filtro_preco_min";
}

if ($filtro_preco_max < 999999) {
    $where .= " AND p.preco <= $filtro_preco_max";
}

// Obter total de produtos
$result_total = $conn->query("SELECT COUNT(*) as total FROM produtos p $where");
$total_produtos = $result_total->fetch_assoc()['total'];
$total_paginas = ceil($total_produtos / $por_pagina);

// Obter produtos
$sql = "SELECT p.*, v.nome_loja, c.nome as categoria_nome, 
        (SELECT AVG(avaliacao) FROM avaliacoes WHERE produto_id = p.id) as media_avaliacao,
        (SELECT COUNT(*) FROM avaliacoes WHERE produto_id = p.id) as total_avaliacoes
        FROM produtos p
        JOIN vendedores v ON p.vendedor_id = v.id
        LEFT JOIN categorias c ON p.categoria_id = c.id
        $where
        ORDER BY p.data_criacao DESC
        LIMIT $por_pagina OFFSET $offset";

$produtos = $conn->query($sql);

// Obter categorias para filtro
$categorias = obter_categorias();
?>

<?php include '../includes/header.php'; ?>

<div class="row">
    <!-- Sidebar de Filtros -->
    <div class="col-md-3 mb-4">
        <div class="filter-section">
            <h6>Filtrar Produtos</h6>
            
            <form method="GET">
                <!-- Busca -->
                <div class="mb-3">
                    <label class="form-label">Buscar</label>
                    <input type="text" name="q" class="form-control" 
                           value="<?php echo htmlspecialchars($filtro_q); ?>" 
                           placeholder="Produto...">
                </div>

                <!-- Categoria -->
                <div class="mb-3">
                    <label class="form-label">Categoria</label>
                    <select name="categoria" class="form-select">
                        <option value="0">Todas as Categorias</option>
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?php echo $cat['id']; ?>" 
                                    <?php echo $filtro_categoria == $cat['id'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat['nome']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Preço -->
                <div class="mb-3">
                    <label class="form-label">Preço Mínimo</label>
                    <input type="number" name="preco_min" class="form-control" 
                           value="<?php echo $filtro_preco_min; ?>" 
                           placeholder="R$ 0,00" step="0.01">
                </div>

                <div class="mb-3">
                    <label class="form-label">Preço Máximo</label>
                    <input type="number" name="preco_max" class="form-control" 
                           value="<?php echo $filtro_preco_max == 999999 ? '' : $filtro_preco_max; ?>" 
                           placeholder="R$ 999.999,00" step="0.01">
                </div>

                <button type="submit" class="btn btn-primary w-100 mb-2">
                    <i class="fas fa-filter"></i> Filtrar
                </button>
                <a href="produtos.php" class="btn btn-outline-secondary w-100">
                    <i class="fas fa-times"></i> Limpar
                </a>
            </form>
        </div>

        <!-- Sugestões -->
        <div class="filter-section">
            <h6>Categorias Populares</h6>
            <?php foreach (array_slice($categorias, 0, 5) as $cat): ?>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="categoria" 
                           id="cat_<?php echo $cat['id']; ?>" value="<?php echo $cat['id']; ?>"
                           onchange="this.form.submit()"
                           <?php echo $filtro_categoria == $cat['id'] ? 'checked' : ''; ?>>
                    <label class="form-check-label" for="cat_<?php echo $cat['id']; ?>">
                        <?php echo htmlspecialchars($cat['nome']); ?>
                    </label>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Produtos -->
    <div class="col-md-9">
        <h3 class="mb-4">
            <?php 
            if (!empty($filtro_q)) {
                echo 'Resultados para: "' . htmlspecialchars($filtro_q) . '"';
            } else {
                echo 'Todos os Produtos';
            }
            ?>
            <span class="badge bg-secondary ms-2"><?php echo $total_produtos; ?></span>
        </h3>

        <?php if ($produtos && $produtos->num_rows > 0): ?>
            <div class="row">
                <?php while ($produto = $produtos->fetch_assoc()): ?>
                    <div class="col-md-4 col-sm-6 mb-4">
                        <div class="card product-card h-100">
                            <img src="https://via.placeholder.com/300x200?text=<?php echo urlencode($produto['nome']); ?>" 
                                 class="card-img-top" alt="<?php echo htmlspecialchars($produto['nome']); ?>">
                            
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title" style="height: 50px; overflow: hidden;">
                                    <?php echo htmlspecialchars(substr($produto['nome'], 0, 50)); ?>
                                </h5>
                                
                                <p class="card-text text-muted small mb-2">
                                    <i class="fas fa-folder"></i> 
                                    <?php echo htmlspecialchars($produto['categoria_nome']); ?>
                                </p>
                                
                                <p class="card-text text-muted small">
                                    <i class="fas fa-store"></i> 
                                    <?php echo htmlspecialchars($produto['nome_loja']); ?>
                                </p>
                                
                                <div class="product-rating mb-2">
                                    <?php 
                                    $avaliacao = round($produto['media_avaliacao'] ?? 0);
                                    echo exibir_estrelas($avaliacao);
                                    ?>
                                    <small>
                                        <?php echo number_format($produto['media_avaliacao'] ?? 0, 1); ?> 
                                        (<?php echo $produto['total_avaliacoes']; ?> avaliações)
                                    </small>
                                </div>
                                
                                <div class="product-price mb-3">
                                    <?php echo formatar_moeda($produto['preco']); ?>
                                </div>
                                
                                <?php if ($produto['estoque'] > 0): ?>
                                    <small class="text-success mb-2">
                                        <i class="fas fa-check-circle"></i> 
                                        <?php echo $produto['estoque']; ?> em estoque
                                    </small>
                                <?php else: ?>
                                    <small class="text-danger mb-2">
                                        <i class="fas fa-times-circle"></i> Fora de estoque
                                    </small>
                                <?php endif; ?>
                                
                                <a href="produto.php?id=<?php echo $produto['id']; ?>" 
                                   class="btn btn-sm btn-primary mt-auto">
                                    <i class="fas fa-eye"></i> Ver Detalhes
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>

            <!-- Paginação -->
            <?php if ($total_paginas > 1): ?>
                <nav aria-label="Page navigation" class="mt-4">
                    <ul class="pagination justify-content-center">
                        <?php if ($pagina > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="?pagina=1&q=<?php echo urlencode($filtro_q); ?>&categoria=<?php echo $filtro_categoria; ?>">
                                    Primeira
                                </a>
                            </li>
                            <li class="page-item">
                                <a class="page-link" href="?pagina=<?php echo $pagina - 1; ?>&q=<?php echo urlencode($filtro_q); ?>&categoria=<?php echo $filtro_categoria; ?>">
                                    Anterior
                                </a>
                            </li>
                        <?php endif; ?>

                        <?php 
                        $inicio = max(1, $pagina - 2);
                        $fim = min($total_paginas, $pagina + 2);
                        
                        for ($i = $inicio; $i <= $fim; $i++):
                        ?>
                            <li class="page-item <?php echo $i == $pagina ? 'active' : ''; ?>">
                                <a class="page-link" href="?pagina=<?php echo $i; ?>&q=<?php echo urlencode($filtro_q); ?>&categoria=<?php echo $filtro_categoria; ?>">
                                    <?php echo $i; ?>
                                </a>
                            </li>
                        <?php endfor; ?>

                        <?php if ($pagina < $total_paginas): ?>
                            <li class="page-item">
                                <a class="page-link" href="?pagina=<?php echo $pagina + 1; ?>&q=<?php echo urlencode($filtro_q); ?>&categoria=<?php echo $filtro_categoria; ?>">
                                    Próxima
                                </a>
                            </li>
                            <li class="page-item">
                                <a class="page-link" href="?pagina=<?php echo $total_paginas; ?>&q=<?php echo urlencode($filtro_q); ?>&categoria=<?php echo $filtro_categoria; ?>">
                                    Última
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            <?php endif; ?>

        <?php else: ?>
            <div class="alert alert-info" role="alert">
                <i class="fas fa-info-circle"></i> 
                Nenhum produto encontrado com os filtros selecionados.
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
