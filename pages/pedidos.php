<?php
include '../includes/config.php';
include '../includes/functions.php';

if (!usuario_logado()) {
    redirecionar('auth/login.php');
}

$titulo_pagina = 'Meus Pedidos';
$usuario = usuario_atual();
$usuario_id = $usuario['id'];

// Obter pedidos do usuário
$pedidos = $conn->query("
    SELECT p.*, v.nome_loja, u_vendedor.nome as nome_vendedor
    FROM pedidos p
    JOIN vendedores v ON p.vendedor_id = v.id
    JOIN usuarios u_vendedor ON v.usuario_id = u_vendedor.id
    WHERE p.comprador_id = $usuario_id
    ORDER BY p.data_pedido DESC
");
?>

<?php include '../includes/header.php'; ?>

<h3 class="mb-4">
    <i class="fas fa-receipt"></i> Meus Pedidos
</h3>

<?php if ($pedidos && $pedidos->num_rows > 0): ?>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Número do Pedido</th>
                    <th>Vendedor</th>
                    <th>Data</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($pedido = $pedidos->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <strong><?php echo htmlspecialchars($pedido['numero_pedido']); ?></strong>
                        </td>
                        <td><?php echo htmlspecialchars($pedido['nome_loja']); ?></td>
                        <td><?php echo date('d/m/Y H:i', strtotime($pedido['data_pedido'])); ?></td>
                        <td><?php echo formatar_moeda($pedido['total']); ?></td>
                        <td>
                            <?php 
                            $status_badge = [
                                'pendente' => 'warning',
                                'confirmado' => 'info',
                                'enviado' => 'primary',
                                'entregue' => 'success',
                                'cancelado' => 'danger'
                            ];
                            $cor = $status_badge[$pedido['status']] ?? 'secondary';
                            ?>
                            <span class="badge bg-<?php echo $cor; ?>">
                                <?php echo ucfirst($pedido['status']); ?>
                            </span>
                        </td>
                        <td>
                            <a href="pedido-detalhes.php?id=<?php echo $pedido['id']; ?>" 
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
    <a href="produtos.php" class="btn btn-primary">
        <i class="fas fa-shopping-bag"></i> Começar a Comprar
    </a>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
