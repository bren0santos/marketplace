<?php
include '../includes/config.php';
include '../includes/functions.php';

if (!usuario_logado() || !verificar_role([ROLE_SELLER, ROLE_ADMIN])) {
    redirecionar('auth/login.php');
}

$usuario = usuario_atual();
$titulo_pagina = 'Painel do Vendedor';

// Obter perfil do vendedor
$result = $conn->query("SELECT * FROM vendedores WHERE usuario_id = {$usuario['id']}");
$vendedor = $result->fetch_assoc();
$vendedor_id = $vendedor['id'];

// Obter estatísticas
$stats = obter_stats_loja($vendedor_id);
?>

<?php include '../includes/header.php'; ?>

<div class="row mb-4">
    <div class="col-12">
        <h3>
            <i class="fas fa-store"></i> Painel do Vendedor
        </h3>
    </div>
</div>

<!-- Estatísticas -->
<div class="row mb-5">
    <div class="col-md-3 mb-3">
        <div class="stat-card text-center">
            <div class="stat-number"><?php echo $stats['vendas']; ?></div>
            <div class="stat-label">Vendas Realizadas</div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card text-center">
            <div class="stat-number"><?php echo formatar_moeda($stats['receita']); ?></div>
            <div class="stat-label">Receita Total</div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card text-center">
            <div class="stat-number"><?php echo $stats['avaliacao']; ?>/5</div>
            <div class="stat-label">Avaliação Média</div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card text-center">
            <div class="stat-number"><?php echo $stats['produtos']; ?></div>
            <div class="stat-label">Produtos Cadastrados</div>
        </div>
    </div>
</div>

<!-- Menu de Navegação -->
<div class="row mb-4">
    <div class="col-12">
        <div class="btn-group" role="group">
            <a href="vendedor-dashboard.php" class="btn btn-primary">
                <i class="fas fa-chart-line"></i> Dashboard
            </a>
            <a href="vendedor-produtos.php" class="btn btn-outline-primary">
                <i class="fas fa-box"></i> Meus Produtos
            </a>
            <a href="vendedor-pedidos.php" class="btn btn-outline-primary">
                <i class="fas fa-receipt"></i> Pedidos
            </a>
            <a href="vendedor-perfil.php" class="btn btn-outline-primary">
                <i class="fas fa-cog"></i> Configurações
            </a>
        </div>
    </div>
</div>

<!-- Últimas Vendas -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Últimas Vendas</h5>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Pedido</th>
                            <th>Comprador</th>
                            <th>Data</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Ação</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $pedidos = $conn->query("
                            SELECT p.*, u.nome 
                            FROM pedidos p
                            JOIN usuarios u ON p.comprador_id = u.id
                            WHERE p.vendedor_id = $vendedor_id
                            ORDER BY p.data_pedido DESC
                            LIMIT 10
                        ");
                        
                        if ($pedidos && $pedidos->num_rows > 0) {
                            while ($pedido = $pedidos->fetch_assoc()):
                        ?>
                            <tr>
                                <td><?php echo htmlspecialchars($pedido['numero_pedido']); ?></td>
                                <td><?php echo htmlspecialchars($pedido['nome']); ?></td>
                                <td><?php echo date('d/m/Y', strtotime($pedido['data_pedido'])); ?></td>
                                <td><?php echo formatar_moeda($pedido['total']); ?></td>
                                <td>
                                    <span class="badge bg-<?php 
                                        $cores = ['pendente' => 'warning', 'confirmado' => 'info', 'enviado' => 'primary', 'entregue' => 'success', 'cancelado' => 'danger'];
                                        echo $cores[$pedido['status']] ?? 'secondary';
                                    ?>">
                                        <?php echo ucfirst($pedido['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="vendedor-pedido-detalhes.php?id=<?php echo $pedido['id']; ?>" 
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php 
                            endwhile;
                        } else {
                        ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Nenhuma venda ainda
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
