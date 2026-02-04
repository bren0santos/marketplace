<?php
include '../includes/config.php';
include '../includes/functions.php';

if (!usuario_logado() || !verificar_role([ROLE_ADMIN])) {
    redirecionar('auth/login.php');
}

$titulo_pagina = 'Painel Administrativo';
?>

<?php include '../includes/header.php'; ?>

<h3 class="mb-4">
    <i class="fas fa-cog"></i> Painel Administrativo
</h3>

<div class="row mb-5">
    <?php 
    // Total de usuários
    $total_usuarios = $conn->query("SELECT COUNT(*) as total FROM usuarios")->fetch_assoc()['total'];
    
    // Total de produtos
    $total_produtos = $conn->query("SELECT COUNT(*) as total FROM produtos")->fetch_assoc()['total'];
    
    // Total de pedidos
    $total_pedidos = $conn->query("SELECT COUNT(*) as total FROM pedidos")->fetch_assoc()['total'];
    
    // Receita total
    $receita_total = $conn->query("SELECT SUM(total) as receita FROM pedidos WHERE status = 'entregue'")->fetch_assoc()['receita'] ?? 0;
    ?>
    
    <div class="col-md-3 mb-3">
        <div class="stat-card text-center">
            <div class="stat-number"><?php echo $total_usuarios; ?></div>
            <div class="stat-label">Usuários Cadastrados</div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card text-center">
            <div class="stat-number"><?php echo $total_produtos; ?></div>
            <div class="stat-label">Produtos no Catálogo</div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card text-center">
            <div class="stat-number"><?php echo $total_pedidos; ?></div>
            <div class="stat-label">Pedidos Realizados</div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="stat-card text-center">
            <div class="stat-number"><?php echo formatar_moeda($receita_total); ?></div>
            <div class="stat-label">Receita Total</div>
        </div>
    </div>
</div>

<!-- Menu Admin -->
<div class="row mb-4">
    <div class="col-12">
        <div class="btn-group">
            <a href="admin-dashboard.php" class="btn btn-primary">
                <i class="fas fa-chart-line"></i> Dashboard
            </a>
            <a href="admin-usuarios.php" class="btn btn-outline-primary">
                <i class="fas fa-users"></i> Usuários
            </a>
            <a href="admin-categorias.php" class="btn btn-outline-primary">
                <i class="fas fa-list"></i> Categorias
            </a>
            <a href="admin-pedidos.php" class="btn btn-outline-primary">
                <i class="fas fa-receipt"></i> Pedidos
            </a>
        </div>
    </div>
</div>

<!-- Últimos Pedidos -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Últimos Pedidos</h5>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Pedido</th>
                            <th>Comprador</th>
                            <th>Vendedor</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Data</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $pedidos = $conn->query("
                            SELECT p.*, 
                                   u_comprador.nome as nome_comprador,
                                   v.nome_loja
                            FROM pedidos p
                            JOIN usuarios u_comprador ON p.comprador_id = u_comprador.id
                            JOIN vendedores v ON p.vendedor_id = v.id
                            ORDER BY p.data_pedido DESC
                            LIMIT 10
                        ");
                        
                        while ($pedido = $pedidos->fetch_assoc()):
                        ?>
                            <tr>
                                <td><?php echo htmlspecialchars($pedido['numero_pedido']); ?></td>
                                <td><?php echo htmlspecialchars($pedido['nome_comprador']); ?></td>
                                <td><?php echo htmlspecialchars($pedido['nome_loja']); ?></td>
                                <td><?php echo formatar_moeda($pedido['total']); ?></td>
                                <td>
                                    <span class="badge bg-<?php 
                                        $cores = ['pendente' => 'warning', 'confirmado' => 'info', 'enviado' => 'primary', 'entregue' => 'success'];
                                        echo $cores[$pedido['status']] ?? 'secondary';
                                    ?>">
                                        <?php echo ucfirst($pedido['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('d/m/Y', strtotime($pedido['data_pedido'])); ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
