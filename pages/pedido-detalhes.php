<?php
include '../includes/config.php';
include '../includes/functions.php';

if (!usuario_logado()) {
    redirecionar('auth/login.php');
}

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    redirecionar('pedidos.php');
}

$pedido_id = intval($_GET['id']);
$usuario = usuario_atual();

// Obter pedido
$result = $conn->query("
    SELECT p.*, v.nome_loja, u_vendedor.nome as nome_vendedor, u_vendedor.email as email_vendedor
    FROM pedidos p
    JOIN vendedores v ON p.vendedor_id = v.id
    JOIN usuarios u_vendedor ON v.usuario_id = u_vendedor.id
    WHERE p.id = $pedido_id AND p.comprador_id = {$usuario['id']}
");

if (!$result || $result->num_rows == 0) {
    redirecionar('pedidos.php');
}

$pedido = $result->fetch_assoc();
$titulo_pagina = 'Pedido #' . $pedido['numero_pedido'];

// Obter itens do pedido
$itens = $conn->query("
    SELECT ip.*, p.nome 
    FROM itens_pedido ip
    JOIN produtos p ON ip.produto_id = p.id
    WHERE ip.pedido_id = $pedido_id
");

// Processar avaliação
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['avaliar'])) {
    $avaliacao = intval($_POST['avaliacao']);
    $comentario = limpar_input($_POST['comentario'] ?? '');
    $produto_id = intval($_POST['produto_id']);
    
    if ($avaliacao >= 1 && $avaliacao <= 5) {
        $sql = "INSERT INTO avaliacoes (pedido_id, produto_id, vendedor_id, usuario_id, avaliacao, comentario)
                VALUES ($pedido_id, $produto_id, {$pedido['vendedor_id']}, {$usuario['id']}, $avaliacao, '$comentario')
                ON DUPLICATE KEY UPDATE avaliacao = $avaliacao, comentario = '$comentario'";
        
        if ($conn->query($sql)) {
            definir_mensagem('success', 'Avaliação registrada com sucesso!');
        }
    }
}
?>

<?php include '../includes/header.php'; ?>

<?php exibir_mensagem('success'); ?>

<div class="row">
    <div class="col-md-8">
        <!-- Informações do Pedido -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Pedido <?php echo htmlspecialchars($pedido['numero_pedido']); ?></h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p>
                            <strong>Data do Pedido:</strong><br>
                            <?php echo date('d/m/Y H:i', strtotime($pedido['data_pedido'])); ?>
                        </p>
                        <p>
                            <strong>Status:</strong><br>
                            <?php 
                            $status_badges = [
                                'pendente' => 'warning',
                                'confirmado' => 'info',
                                'enviado' => 'primary',
                                'entregue' => 'success',
                                'cancelado' => 'danger'
                            ];
                            ?>
                            <span class="badge bg-<?php echo $status_badges[$pedido['status']] ?? 'secondary'; ?>">
                                <?php echo ucfirst($pedido['status']); ?>
                            </span>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <p>
                            <strong>Vendedor:</strong><br>
                            <?php echo htmlspecialchars($pedido['nome_loja']); ?>
                        </p>
                        <p>
                            <strong>Método de Pagamento:</strong><br>
                            <?php echo obter_metodo_pagamento_legivel($pedido['metodo_pagamento']); ?>
                        </p>
                    </div>
                </div>

                <hr>

                <p>
                    <strong>Endereço de Entrega:</strong><br>
                    <?php echo nl2br(htmlspecialchars($pedido['endereco_entrega'])); ?>
                </p>
            </div>
        </div>

        <!-- Itens do Pedido -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Produtos</h5>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Produto</th>
                            <th>Quantidade</th>
                            <th>Preço</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($item = $itens->fetch_assoc()): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($item['nome']); ?></td>
                                <td><?php echo $item['quantidade']; ?></td>
                                <td><?php echo formatar_moeda($item['preco_unitario']); ?></td>
                                <td><?php echo formatar_moeda($item['subtotal']); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <div class="card-footer">
                <div class="d-flex justify-content-end">
                    <strong>Total: <?php echo formatar_moeda($pedido['total']); ?></strong>
                </div>
            </div>
        </div>

        <!-- Avaliações -->
        <?php if ($pedido['status'] == 'entregue'): ?>
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Avaliar Produtos</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <?php 
                    $itens = $conn->query("
                        SELECT ip.*, p.id as produto_id, p.nome 
                        FROM itens_pedido ip
                        JOIN produtos p ON ip.produto_id = p.id
                        WHERE ip.pedido_id = $pedido_id
                    ");
                    
                    while ($item = $itens->fetch_assoc()): 
                        // Verificar se já foi avaliado
                        $ja_avaliado = $conn->query("
                            SELECT id FROM avaliacoes 
                            WHERE pedido_id = $pedido_id 
                            AND produto_id = {$item['produto_id']} 
                            AND usuario_id = {$usuario['id']}
                        ");
                    ?>
                        <div class="mb-4 p-3 bg-light rounded">
                            <h6><?php echo htmlspecialchars($item['nome']); ?></h6>
                            
                            <?php if ($ja_avaliado && $ja_avaliado->num_rows > 0): ?>
                                <p class="text-muted small">Você já avaliou este produto</p>
                            <?php else: ?>
                                <div class="mb-3">
                                    <label class="form-label">Avaliação</label>
                                    <div class="rating-stars">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <input type="radio" name="avaliacao" value="<?php echo $i; ?>" 
                                                   id="star_<?php echo $item['produto_id']; ?>_<?php echo $i; ?>" required>
                                            <label for="star_<?php echo $item['produto_id']; ?>_<?php echo $i; ?>" 
                                                   style="cursor: pointer; color: #ffc107; font-size: 1.5rem;">
                                                <i class="fas fa-star"></i>
                                            </label>
                                        <?php endfor; ?>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Comentário</label>
                                    <textarea name="comentario" class="form-control" rows="2" 
                                              placeholder="Compartilhe sua experiência com este produto..."></textarea>
                                </div>

                                <input type="hidden" name="produto_id" value="<?php echo $item['produto_id']; ?>">
                                <button type="submit" name="avaliar" class="btn btn-sm btn-primary">
                                    <i class="fas fa-star"></i> Avaliar
                                </button>
                            <?php endif; ?>
                        </div>
                    <?php endwhile; ?>
                </form>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Resumo</h5>
            </div>
            <div class="card-body">
                <p>
                    <strong>Número:</strong><br>
                    <?php echo htmlspecialchars($pedido['numero_pedido']); ?>
                </p>
                <p>
                    <strong>Total:</strong><br>
                    <span style="font-size: 1.5rem; color: #d32f2f;">
                        <?php echo formatar_moeda($pedido['total']); ?>
                    </span>
                </p>
                <p>
                    <strong>Contato do Vendedor:</strong><br>
                    <small>
                        <?php echo htmlspecialchars($pedido['email_vendedor']); ?>
                    </small>
                </p>
            </div>
        </div>

        <a href="pedidos.php" class="btn btn-outline-secondary w-100 mt-3">
            <i class="fas fa-arrow-left"></i> Voltar
        </a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
