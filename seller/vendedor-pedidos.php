<?php
include '../includes/config.php';
include '../includes/functions.php';

if (!usuario_logado() || !verificar_role([ROLE_SELLER, ROLE_ADMIN])) {
    redirecionar('auth/login.php');
}

$usuario = usuario_atual();
$titulo_pagina = 'Pedidos do Vendedor';

// Obter vendedor
$result = $conn->query("SELECT id FROM vendedores WHERE usuario_id = {$usuario['id']}");
$vendedor = $result->fetch_assoc();
$vendedor_id = $vendedor['id'];

// Processar atualização de status
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['atualizar_status'])) {
    $pedido_id = intval($_POST['pedido_id']);
    $novo_status = limpar_input($_POST['novo_status']);
    
    $status_validos = ['pendente', 'confirmado', 'enviado', 'entregue', 'cancelado'];
    
    if (in_array($novo_status, $status_validos)) {
        $conn->query("UPDATE pedidos SET status = '$novo_status' WHERE id = $pedido_id AND vendedor_id = $vendedor_id");
        definir_mensagem('success', 'Status do pedido atualizado!');
    }
}

// Obter pedidos
$pedidos = $conn->query("
    SELECT p.*, u.nome
    FROM pedidos p
    JOIN usuarios u ON p.comprador_id = u.id
    WHERE p.vendedor_id = $vendedor_id
    ORDER BY p.data_pedido DESC
");
?>

<?php include '../includes/header.php'; ?>

<?php exibir_mensagem('success'); ?>

<h3 class="mb-4">
    <i class="fas fa-receipt"></i> Pedidos
</h3>

<?php if ($pedidos && $pedidos->num_rows > 0): ?>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Número</th>
                    <th>Comprador</th>
                    <th>Data</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($pedido = $pedidos->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($pedido['numero_pedido']); ?></td>
                        <td><?php echo htmlspecialchars($pedido['nome']); ?></td>
                        <td><?php echo date('d/m/Y', strtotime($pedido['data_pedido'])); ?></td>
                        <td><?php echo formatar_moeda($pedido['total']); ?></td>
                        <td>
                            <form method="POST" style="display: inline;">
                                <select name="novo_status" class="form-select form-select-sm" 
                                        onchange="this.form.submit()" style="width: auto; display: inline-block;">
                                    <option value="<?php echo $pedido['status']; ?>" selected>
                                        <?php echo ucfirst($pedido['status']); ?>
                                    </option>
                                    <option value="confirmado">Confirmado</option>
                                    <option value="enviado">Enviado</option>
                                    <option value="entregue">Entregue</option>
                                    <option value="cancelado">Cancelado</option>
                                </select>
                                <input type="hidden" name="pedido_id" value="<?php echo $pedido['id']; ?>">
                                <input type="hidden" name="atualizar_status" value="1">
                            </form>
                        </td>
                        <td>
                            <a href="vendedor-pedido-detalhes.php?id=<?php echo $pedido['id']; ?>" 
                               class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-eye"></i> Ver
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <div class="alert alert-info">
        <i class="fas fa-info-circle"></i> 
        Você não tem pedidos ainda.
    </div>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
