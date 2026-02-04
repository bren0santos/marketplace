<?php
include '../includes/config.php';
include '../includes/functions.php';

if (!usuario_logado() || !verificar_role([ROLE_SELLER, ROLE_ADMIN])) {
    redirecionar('auth/login.php');
}

$usuario = usuario_atual();
$titulo_pagina = 'Meus Produtos';

// Obter vendedor
$result = $conn->query("SELECT id FROM vendedores WHERE usuario_id = {$usuario['id']}");
$vendedor = $result->fetch_assoc();
$vendedor_id = $vendedor['id'];

// Processar ações
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['cadastrar_produto'])) {
        $nome = limpar_input($_POST['nome']);
        $descricao = limpar_input($_POST['descricao']);
        $categoria_id = intval($_POST['categoria_id']);
        $preco = floatval($_POST['preco']);
        $estoque = intval($_POST['estoque']);
        
        if (!empty($nome) && $preco > 0 && $estoque >= 0) {
            $sql = "INSERT INTO produtos (vendedor_id, categoria_id, nome, descricao, preco, estoque)
                    VALUES ($vendedor_id, $categoria_id, '$nome', '$descricao', $preco, $estoque)";
            
            if ($conn->query($sql)) {
                definir_mensagem('success', 'Produto cadastrado com sucesso!');
            }
        }
    }
}

// Obter categorias
$categorias = obter_categorias();

// Obter produtos do vendedor
$produtos = $conn->query("
    SELECT p.*, c.nome as categoria_nome
    FROM produtos p
    LEFT JOIN categorias c ON p.categoria_id = c.id
    WHERE p.vendedor_id = $vendedor_id
    ORDER BY p.data_criacao DESC
");
?>

<?php include '../includes/header.php'; ?>

<?php exibir_mensagem('success'); ?>
<?php exibir_mensagem('danger'); ?>

<h3 class="mb-4">
    <i class="fas fa-box"></i> Meus Produtos
</h3>

<!-- Botão Novo Produto -->
<div class="mb-4">
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#novoModal">
        <i class="fas fa-plus"></i> Novo Produto
    </button>
</div>

<!-- Modal Novo Produto -->
<div class="modal fade" id="novoModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Cadastrar Novo Produto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nome do Produto *</label>
                        <input type="text" name="nome" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Categoria *</label>
                        <select name="categoria_id" class="form-select" required>
                            <option value="">Selecione...</option>
                            <?php foreach ($categorias as $cat): ?>
                                <option value="<?php echo $cat['id']; ?>">
                                    <?php echo htmlspecialchars($cat['nome']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Preço (R$) *</label>
                        <input type="number" name="preco" class="form-control" step="0.01" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Estoque *</label>
                        <input type="number" name="estoque" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Descrição</label>
                        <textarea name="descricao" class="form-control" rows="4"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" name="cadastrar_produto" class="btn btn-primary">
                        <i class="fas fa-save"></i> Cadastrar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Tabela de Produtos -->
<?php if ($produtos && $produtos->num_rows > 0): ?>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Categoria</th>
                    <th>Preço</th>
                    <th>Estoque</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($produto = $produtos->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($produto['nome']); ?></td>
                        <td><?php echo htmlspecialchars($produto['categoria_nome']); ?></td>
                        <td><?php echo formatar_moeda($produto['preco']); ?></td>
                        <td>
                            <span class="badge <?php echo $produto['estoque'] > 0 ? 'bg-success' : 'bg-danger'; ?>">
                                <?php echo $produto['estoque']; ?>
                            </span>
                        </td>
                        <td>
                            <?php 
                            if ($produto['ativo']) {
                                echo '<span class="badge bg-success">Ativo</span>';
                            } else {
                                echo '<span class="badge bg-danger">Inativo</span>';
                            }
                            ?>
                        </td>
                        <td>
                            <a href="vendedor-editar-produto.php?id=<?php echo $produto['id']; ?>" 
                               class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-edit"></i> Editar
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
        Você ainda não cadastrou produtos. Clique no botão "Novo Produto" para começar!
    </div>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
