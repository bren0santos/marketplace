<?php
include '../includes/config.php';
include '../includes/functions.php';

if (!usuario_logado()) {
    definir_mensagem('danger', 'Você precisa estar logado!');
    redirecionar('auth/login.php');
}

if (!validar_carrinho()) {
    definir_mensagem('danger', 'Seu carrinho está vazio!');
    redirecionar('carrinho.php');
}

$titulo_pagina = 'Checkout';
$usuario = usuario_atual();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $metodo_pagamento = limpar_input($_POST['metodo_pagamento'] ?? '');
    $cep = limpar_input($_POST['cep'] ?? '');
    $rua = limpar_input($_POST['rua'] ?? '');
    $numero = limpar_input($_POST['numero'] ?? '');
    $bairro = limpar_input($_POST['bairro'] ?? '');
    $cidade = limpar_input($_POST['cidade'] ?? '');
    $estado = limpar_input($_POST['estado'] ?? '');
    
    // Validar dados
    $erros = [];
    if (empty($metodo_pagamento)) $erros[] = 'Selecione um método de pagamento!';
    if (empty($cep)) $erros[] = 'CEP obrigatório!';
    if (empty($rua)) $erros[] = 'Rua obrigatória!';
    if (empty($numero)) $erros[] = 'Número obrigatório!';
    if (empty($cidade)) $erros[] = 'Cidade obrigatória!';
    if (empty($estado)) $erros[] = 'Estado obrigatório!';
    
    if (empty($erros)) {
        $endereco = "$rua, $numero - $bairro, $cidade - $estado. CEP: $cep";
        $total = calcular_total_carrinho();
        $usuario_id = $usuario['id'];
        
        // Criar pedidos para cada vendedor
        foreach ($_SESSION['carrinho'] as $produto_id => $quantidade) {
            $result = $conn->query("SELECT vendedor_id, preco FROM produtos WHERE id = $produto_id");
            $produto = $result->fetch_assoc();
            $vendedor_id = $produto['vendedor_id'];
            $preco_unitario = $produto['preco'];
            $subtotal = $preco_unitario * $quantidade;
            
            $numero_pedido = gerar_numero_pedido();
            
            $sql_pedido = "INSERT INTO pedidos (numero_pedido, comprador_id, vendedor_id, total, metodo_pagamento, endereco_entrega, status)
                          VALUES ('$numero_pedido', $usuario_id, $vendedor_id, $subtotal, '$metodo_pagamento', '$endereco', 'pendente')";
            
            if ($conn->query($sql_pedido)) {
                $pedido_id = $conn->insert_id;
                
                // Adicionar itens do pedido
                $sql_item = "INSERT INTO itens_pedido (pedido_id, produto_id, quantidade, preco_unitario, subtotal)
                            VALUES ($pedido_id, $produto_id, $quantidade, $preco_unitario, $subtotal)";
                $conn->query($sql_item);
                
                // Atualizar estoque
                $conn->query("UPDATE produtos SET estoque = estoque - $quantidade WHERE id = $produto_id");
            }
        }
        
        $_SESSION['carrinho'] = [];
        definir_mensagem('success', 'Pedido realizado com sucesso! Você receberá um email de confirmação.');
        redirecionar('pedidos.php');
    } else {
        foreach ($erros as $erro) {
            definir_mensagem('danger', $erro);
        }
    }
}

$total = calcular_total_carrinho();
?>

<?php include '../includes/header.php'; ?>

<?php exibir_mensagem('danger'); ?>

<h3 class="mb-4">
    <i class="fas fa-credit-card"></i> Checkout
</h3>

<div class="row">
    <div class="col-md-8">
        <!-- Dados Pessoais -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">1. Seus Dados</h5>
            </div>
            <div class="card-body">
                <p class="mb-0">
                    <strong><?php echo htmlspecialchars($usuario['nome']); ?></strong><br>
                    <small class="text-muted"><?php echo htmlspecialchars($usuario['email']); ?></small>
                </p>
            </div>
        </div>

        <!-- Endereço de Entrega -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">2. Endereço de Entrega</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">CEP *</label>
                            <input type="text" name="cep" class="form-control" required 
                                   placeholder="00000-000" maxlength="9">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-7 mb-3">
                            <label class="form-label">Rua *</label>
                            <input type="text" name="rua" class="form-control" required 
                                   placeholder="Nome da rua">
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label">Número *</label>
                            <input type="text" name="numero" class="form-control" required 
                                   placeholder="000">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <label class="form-label">Complemento</label>
                            <input type="text" name="complemento" class="form-control" 
                                   placeholder="Apto, sala, etc">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Bairro *</label>
                            <input type="text" name="bairro" class="form-control" required 
                                   placeholder="Bairro">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Cidade *</label>
                            <input type="text" name="cidade" class="form-control" required 
                                   placeholder="Cidade">
                        </div>
                        <div class="col-md-2 mb-3">
                            <label class="form-label">Estado *</label>
                            <input type="text" name="estado" class="form-control" required 
                                   placeholder="SP" maxlength="2" style="text-transform: uppercase;">
                        </div>
                    </div>

                    <!-- Método de Pagamento -->
                    <h5 class="mt-4 mb-3">3. Método de Pagamento</h5>

                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="metodo_pagamento" 
                                   id="cartao" value="cartao" required>
                            <label class="form-check-label" for="cartao">
                                <i class="fas fa-credit-card"></i> Cartão de Crédito
                            </label>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="metodo_pagamento" 
                                   id="pix" value="pix">
                            <label class="form-check-label" for="pix">
                                <i class="fas fa-qrcode"></i> PIX
                            </label>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="metodo_pagamento" 
                                   id="boleto" value="boleto">
                            <label class="form-check-label" for="boleto">
                                <i class="fas fa-barcode"></i> Boleto Bancário
                            </label>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="metodo_pagamento" 
                                   id="transferencia" value="transferencia">
                            <label class="form-check-label" for="transferencia">
                                <i class="fas fa-university"></i> Transferência Bancária
                            </label>
                        </div>
                    </div>

                    <hr>

                    <div class="d-flex gap-2">
                        <a href="carrinho.php" class="btn btn-outline-secondary">
                            <i class="fas fa-arrow-left"></i> Voltar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-check"></i> Confirmar Pedido
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Resumo -->
    <div class="col-md-4">
        <div class="card sticky-top" style="top: 100px;">
            <div class="card-header bg-light">
                <h5 class="mb-0">Resumo do Pedido</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <h6 class="mb-2">Produtos:</h6>
                    <?php foreach ($_SESSION['carrinho'] as $produto_id => $quantidade): 
                        $result = $conn->query("SELECT nome, preco FROM produtos WHERE id = $produto_id");
                        $produto = $result->fetch_assoc();
                    ?>
                        <div class="d-flex justify-content-between small mb-2">
                            <span><?php echo htmlspecialchars(substr($produto['nome'], 0, 25)); ?>...</span>
                            <span>
                                <?php echo $quantidade; ?>x 
                                <?php echo formatar_moeda($produto['preco']); ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>

                <hr>

                <div class="d-flex justify-content-between mb-2">
                    <span>Subtotal:</span>
                    <span><?php echo formatar_moeda($total); ?></span>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span>Frete:</span>
                    <span class="text-success">Grátis</span>
                </div>

                <hr>

                <div class="d-flex justify-content-between">
                    <strong>Total:</strong>
                    <strong style="font-size: 1.3rem; color: #d32f2f;">
                        <?php echo formatar_moeda($total); ?>
                    </strong>
                </div>

                <small class="text-muted d-block mt-3 text-center">
                    <i class="fas fa-lock"></i> Transação segura
                </small>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
