<?php
include '../includes/config.php';
include '../includes/functions.php';

if (!usuario_logado()) {
    redirecionar('auth/login.php');
}

$titulo_pagina = 'Meus Endereços';
$usuario = usuario_atual();

// Processar novo endereço
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['novo_endereco'])) {
    $cep = limpar_input($_POST['cep']);
    $rua = limpar_input($_POST['rua']);
    $numero = limpar_input($_POST['numero']);
    $complemento = limpar_input($_POST['complemento'] ?? '');
    $bairro = limpar_input($_POST['bairro']);
    $cidade = limpar_input($_POST['cidade']);
    $estado = limpar_input($_POST['estado']);
    $padrao = isset($_POST['padrao']) ? 1 : 0;
    
    if (!empty($cep) && !empty($rua) && !empty($numero) && !empty($cidade)) {
        $sql = "INSERT INTO enderecos (usuario_id, cep, rua, numero, complemento, bairro, cidade, estado, padrao)
                VALUES ({$usuario['id']}, '$cep', '$rua', '$numero', '$complemento', '$bairro', '$cidade', '$estado', $padrao)";
        
        if ($conn->query($sql)) {
            definir_mensagem('success', 'Endereço adicionado com sucesso!');
            header('Location: enderecos.php');
            exit;
        }
    }
}

// Obter endereços
$enderecos = $conn->query("SELECT * FROM enderecos WHERE usuario_id = {$usuario['id']} ORDER BY padrao DESC");
?>

<?php include '../includes/header.php'; ?>

<?php exibir_mensagem('success'); ?>

<h3 class="mb-4">
    <i class="fas fa-map-marker-alt"></i> Meus Endereços
</h3>

<!-- Botão Novo Endereço -->
<div class="mb-4">
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#novoEnderecoModal">
        <i class="fas fa-plus"></i> Novo Endereço
    </button>
</div>

<!-- Modal Novo Endereço -->
<div class="modal fade" id="novoEnderecoModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Adicionar Novo Endereço</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">CEP *</label>
                            <input type="text" name="cep" class="form-control" required maxlength="9">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Rua *</label>
                            <input type="text" name="rua" class="form-control" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Número *</label>
                            <input type="text" name="numero" class="form-control" required>
                        </div>
                        <div class="col-md-8 mb-3">
                            <label class="form-label">Complemento</label>
                            <input type="text" name="complemento" class="form-control">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Bairro *</label>
                            <input type="text" name="bairro" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Cidade *</label>
                            <input type="text" name="cidade" class="form-control" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Estado *</label>
                        <input type="text" name="estado" class="form-control" required maxlength="2" 
                               placeholder="SP" style="text-transform: uppercase;">
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="padrao" id="padrao">
                        <label class="form-check-label" for="padrao">
                            Definir como endereço padrão
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" name="novo_endereco" class="btn btn-primary">
                        <i class="fas fa-save"></i> Salvar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Lista de Endereços -->
<?php if ($enderecos && $enderecos->num_rows > 0): ?>
    <div class="row">
        <?php while ($endereco = $enderecos->fetch_assoc()): ?>
            <div class="col-md-6 mb-4">
                <div class="card <?php echo $endereco['padrao'] ? 'border-primary' : ''; ?>">
                    <?php if ($endereco['padrao']): ?>
                        <div class="card-header bg-primary text-white">
                            <i class="fas fa-star"></i> Endereço Padrão
                        </div>
                    <?php endif; ?>
                    <div class="card-body">
                        <address>
                            <strong><?php echo htmlspecialchars($endereco['rua']); ?></strong>, 
                            <?php echo htmlspecialchars($endereco['numero']); ?><br>
                            <?php if ($endereco['complemento']): ?>
                                <?php echo htmlspecialchars($endereco['complemento']); ?><br>
                            <?php endif; ?>
                            <?php echo htmlspecialchars($endereco['bairro']); ?><br>
                            <?php echo htmlspecialchars($endereco['cidade']); ?> - 
                            <?php echo htmlspecialchars($endereco['estado']); ?><br>
                            CEP: <?php echo htmlspecialchars($endereco['cep']); ?>
                        </address>
                    </div>
                    <div class="card-footer">
                        <a href="#" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-edit"></i> Editar
                        </a>
                        <a href="#" class="btn btn-sm btn-outline-danger">
                            <i class="fas fa-trash"></i> Remover
                        </a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
<?php else: ?>
    <div class="alert alert-info">
        <i class="fas fa-info-circle"></i> 
        Você ainda não tem endereços cadastrados.
    </div>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
