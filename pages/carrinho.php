<?php
include '../includes/config.php';
include '../includes/functions.php';

if (!usuario_logado()) {
    definir_mensagem('danger', 'Você precisa estar logado!');
    redirecionar('auth/login.php');
}

$titulo_pagina = 'Carrinho';

// Processar ações
if (isset($_GET['remover'])) {
    $produto_id = intval($_GET['remover']);
    if (isset($_SESSION['carrinho'][$produto_id])) {
        unset($_SESSION['carrinho'][$produto_id]);
        definir_mensagem('success', 'Produto removido do carrinho!');
    }
}

if (isset($_GET['atualizar'])) {
    $produto_id = intval($_GET['atualizar']);
    $quantidade = intval($_GET['qtd'] ?? 1);
    
    if ($quantidade > 0 && isset($_SESSION['carrinho'][$produto_id])) {
        $_SESSION['carrinho'][$produto_id] = $quantidade;
    }
}

if (isset($_POST['limpar_carrinho'])) {
    $_SESSION['carrinho'] = [];
    definir_mensagem('success', 'Carrinho limpo!');
}

// Calcular totais
$total_carrinho = calcular_total_carrinho();
?>

<?php include '../includes/header.php'; ?>

<?php exibir_mensagem('success'); ?>

<h3 class="mb-4">
    <i class="fas fa-shopping-cart"></i> Meu Carrinho
</h3>

<?php if (validar_carrinho()): ?>
    <div class="row">
        <div class="col-md-8">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Produto</th>
                            <th>Preço</th>
                            <th>Quantidade</th>
                            <th>Subtotal</th>
                            <th>Ação</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($_SESSION['carrinho'] as $produto_id => $quantidade): 
                            $result = $conn->query("SELECT * FROM produtos WHERE id = $produto_id");
                            if (!$result || $result->num_rows == 0) continue;
                            
                            $produto = $result->fetch_assoc();
                            $subtotal = $produto['preco'] * $quantidade;
                        ?>
                            <tr>
                                <td>
                                    <a href="produto.php?id=<?php echo $produto['id']; ?>" 
                                       class="text-decoration-none">
                                        <?php echo htmlspecialchars(substr($produto['nome'], 0, 40)); ?>
                                    </a>
                                </td>
                                <td><?php echo formatar_moeda($produto['preco']); ?></td>
                                <td>
                                    <input type="number" id="quantidade-<?php echo $produto_id; ?>" 
                                           value="<?php echo $quantidade; ?>" min="1" 
                                           class="form-control" style="width: 70px;"
                                           onchange="atualizarQuantidade(<?php echo $produto_id; ?>)">
                                </td>
                                <td><strong><?php echo formatar_moeda($subtotal); ?></strong></td>
                                <td>
                                    <a href="?remover=<?php echo $produto_id; ?>" 
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Tem certeza?')">
                                        <i class="fas fa-trash"></i> Remover
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <form method="POST" class="mt-3">
                <button type="submit" name="limpar_carrinho" class="btn btn-outline-danger"
                        onclick="return confirm('Tem certeza que deseja limpar o carrinho?')">
                    <i class="fas fa-trash"></i> Limpar Carrinho
                </button>
                <a href="produtos.php" class="btn btn-outline-secondary">
                    <i class="fas fa-shopping-bag"></i> Continuar Comprando
                </a>
            </form>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Resumo do Pedido</h5>
                    
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <span><?php echo formatar_moeda($total_carrinho); ?></span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Frete:</span>
                            <span>Cálculo na entrega</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <strong>Total:</strong>
                            <strong style="font-size: 1.3rem; color: #d32f2f;">
                                <?php echo formatar_moeda($total_carrinho); ?>
                            </strong>
                        </div>
                    </div>

                    <a href="checkout.php" class="btn btn-primary w-100">
                        <i class="fas fa-check"></i> Ir para Checkout
                    </a>

                    <div class="mt-3 text-center">
                        <small class="text-muted">
                            <i class="fas fa-lock"></i> Compra 100% segura
                        </small>
                    </div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-body">
                    <h5 class="card-title">Informações da Entrega</h5>
                    <p class="card-text small text-muted">
                        Você poderá selecionar o método de envio e endereço de entrega no checkout.
                    </p>
                </div>
            </div>
        </div>
    </div>

<?php else: ?>
    <div class="alert alert-info">
        <i class="fas fa-info-circle"></i> 
        Seu carrinho está vazio!
    </div>
    <a href="produtos.php" class="btn btn-primary">
        <i class="fas fa-shopping-bag"></i> Continuar Comprando
    </a>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
