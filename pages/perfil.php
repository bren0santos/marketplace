<?php
include '../includes/config.php';
include '../includes/functions.php';

if (!usuario_logado()) {
    redirecionar('auth/login.php');
}

$titulo_pagina = 'Meu Perfil';
$usuario = usuario_atual();

// Processar atualização
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['atualizar_perfil'])) {
    $nome = limpar_input($_POST['nome']);
    $telefone = limpar_input($_POST['telefone'] ?? '');
    
    if (!empty($nome)) {
        $sql = "UPDATE usuarios SET nome = '$nome', telefone = '$telefone' WHERE id = {$usuario['id']}";
        if ($conn->query($sql)) {
            definir_mensagem('success', 'Perfil atualizado com sucesso!');
            redirecionar('perfil.php');
        }
    }
}
?>

<?php include '../includes/header.php'; ?>

<?php exibir_mensagem('success'); ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Meu Perfil</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Nome</label>
                        <input type="text" name="nome" class="form-control" 
                               value="<?php echo htmlspecialchars($usuario['nome']); ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" 
                               value="<?php echo htmlspecialchars($usuario['email']); ?>" disabled>
                        <small class="text-muted">Não pode ser alterado</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tipo de Conta</label>
                        <input type="text" class="form-control" 
                               value="<?php echo ucfirst($usuario['role']); ?>" disabled>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Telefone</label>
                        <input type="tel" name="telefone" class="form-control" 
                               value="<?php echo htmlspecialchars($usuario['telefone'] ?? ''); ?>"
                               placeholder="(11) 99999-9999">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Documento</label>
                        <input type="text" class="form-control" 
                               value="<?php echo htmlspecialchars($usuario['documento'] ?? '-'); ?>" disabled>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Data de Cadastro</label>
                        <input type="text" class="form-control" 
                               value="<?php echo date('d/m/Y H:i', strtotime($usuario['data_cadastro'])); ?>" disabled>
                    </div>

                    <button type="submit" name="atualizar_perfil" class="btn btn-primary w-100">
                        <i class="fas fa-save"></i> Salvar Alterações
                    </button>
                </form>
            </div>
        </div>

        <a href="<?php echo SITE_URL; ?>" class="btn btn-outline-secondary w-100 mt-3">
            <i class="fas fa-arrow-left"></i> Voltar
        </a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
