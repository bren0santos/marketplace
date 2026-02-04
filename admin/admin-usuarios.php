<?php
include '../includes/config.php';
include '../includes/functions.php';

if (!usuario_logado() || !verificar_role([ROLE_ADMIN])) {
    redirecionar('auth/login.php');
}

$titulo_pagina = 'Gerenciar Usuários';

// Obter usuários
$usuarios = $conn->query("
    SELECT u.*, 
           (SELECT COUNT(*) FROM vendedores WHERE usuario_id = u.id) as loja_count
    FROM usuarios u
    ORDER BY u.data_cadastro DESC
");
?>

<?php include '../includes/header.php'; ?>

<h3 class="mb-4">
    <i class="fas fa-users"></i> Gerenciar Usuários
</h3>

<?php if ($usuarios && $usuarios->num_rows > 0): ?>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Tipo</th>
                    <th>Status</th>
                    <th>Data Cadastro</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($usuario = $usuarios->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($usuario['nome']); ?></td>
                        <td><?php echo htmlspecialchars($usuario['email']); ?></td>
                        <td>
                            <span class="badge bg-<?php 
                                echo ($usuario['role'] == 'customer') ? 'success' : (($usuario['role'] == 'seller') ? 'info' : 'dark');
                            ?>">
                                <?php echo ucfirst($usuario['role']); ?>
                            </span>
                        </td>
                        <td>
                            <?php echo $usuario['ativo'] ? '<span class="badge bg-success">Ativo</span>' : '<span class="badge bg-danger">Inativo</span>'; ?>
                        </td>
                        <td><?php echo date('d/m/Y', strtotime($usuario['data_cadastro'])); ?></td>
                        <td>
                            <a href="#" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#userModal<?php echo $usuario['id']; ?>">
                                <i class="fas fa-eye"></i> Ver
                            </a>
                        </td>
                    </tr>

                    <!-- Modal -->
                    <div class="modal fade" id="userModal<?php echo $usuario['id']; ?>" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Detalhes do Usuário</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <p><strong>Nome:</strong> <?php echo htmlspecialchars($usuario['nome']); ?></p>
                                    <p><strong>Email:</strong> <?php echo htmlspecialchars($usuario['email']); ?></p>
                                    <p><strong>Tipo:</strong> <?php echo ucfirst($usuario['role']); ?></p>
                                    <p><strong>Telefone:</strong> <?php echo htmlspecialchars($usuario['telefone'] ?? '-'); ?></p>
                                    <p><strong>Cadastro:</strong> <?php echo date('d/m/Y H:i', strtotime($usuario['data_cadastro'])); ?></p>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
<?php else: ?>
    <div class="alert alert-info">
        <i class="fas fa-info-circle"></i> Nenhum usuário encontrado.
    </div>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
