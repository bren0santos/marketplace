<?php
include '../includes/config.php';
include '../includes/functions.php';

$titulo_pagina = 'Registro';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = limpar_input($_POST['nome']);
    $email = limpar_input($_POST['email']);
    $senha = limpar_input($_POST['senha']);
    $confirmar_senha = limpar_input($_POST['confirmar_senha']);
    $tipo_conta = limpar_input($_POST['tipo_conta']);
    $telefone = limpar_input($_POST['telefone'] ?? '');
    
    // Validações
    $erros = [];
    
    if (empty($nome)) {
        $erros[] = 'Nome é obrigatório!';
    }
    
    if (!validar_email($email)) {
        $erros[] = 'Email inválido!';
    }
    
    if (strlen($senha) < 6) {
        $erros[] = 'Senha deve ter no mínimo 6 caracteres!';
    }
    
    if ($senha !== $confirmar_senha) {
        $erros[] = 'As senhas não coincidem!';
    }
    
    if (!in_array($tipo_conta, [ROLE_CUSTOMER, ROLE_SELLER])) {
        $erros[] = 'Tipo de conta inválido!';
    }
    
    // Verificar se email já existe
    $result = $conn->query("SELECT id FROM usuarios WHERE email = '$email'");
    if ($result && $result->num_rows > 0) {
        $erros[] = 'Este email já está registrado!';
    }
    
    if (empty($erros)) {
        // Criar usuário
        $senha_hash = hash_senha($senha);
        $sql = "INSERT INTO usuarios (nome, email, senha, role, telefone) 
                VALUES ('$nome', '$email', '$senha_hash', '$tipo_conta', '$telefone')";
        
        if ($conn->query($sql)) {
            $usuario_id = $conn->insert_id;
            
            // Se for vendedor, criar perfil
            if ($tipo_conta == ROLE_SELLER) {
                $nome_loja = 'Loja de ' . $nome;
                $sql_loja = "INSERT INTO vendedores (usuario_id, nome_loja) VALUES ($usuario_id, '$nome_loja')";
                $conn->query($sql_loja);
            }
            
            definir_mensagem('success', 'Conta criada com sucesso! Faça login para continuar.');
            redirecionar('login.php');
        } else {
            definir_mensagem('danger', 'Erro ao criar conta. Tente novamente!');
        }
    } else {
        foreach ($erros as $erro) {
            definir_mensagem('danger', $erro);
        }
    }
}
?>

<?php include '../includes/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-body p-5">
                <h2 class="card-title text-center mb-4">
                    <i class="fas fa-user-plus"></i> Criar Conta
                </h2>

                <?php exibir_mensagem('danger'); ?>
                <?php exibir_mensagem('success'); ?>

                <form method="POST">
                    <div class="mb-3">
                        <label for="tipo_conta" class="form-label">Tipo de Conta</label>
                        <select class="form-select" id="tipo_conta" name="tipo_conta" required onchange="mudarTipoConta()">
                            <option value="">Selecione...</option>
                            <option value="<?php echo ROLE_CUSTOMER; ?>">Comprador</option>
                            <option value="<?php echo ROLE_SELLER; ?>">Vendedor</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="nome" class="form-label">Nome Completo</label>
                        <input type="text" class="form-control" id="nome" name="nome" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>

                    <div class="mb-3">
                        <label for="telefone" class="form-label">Telefone</label>
                        <input type="tel" class="form-control" id="telefone" name="telefone">
                    </div>

                    <div class="mb-3">
                        <label for="senha" class="form-label">Senha</label>
                        <input type="password" class="form-control" id="senha" name="senha" required>
                        <small class="text-muted">Mínimo 6 caracteres</small>
                    </div>

                    <div class="mb-3">
                        <label for="confirmar_senha" class="form-label">Confirmar Senha</label>
                        <input type="password" class="form-control" id="confirmar_senha" name="confirmar_senha" required>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 mb-3">
                        <i class="fas fa-user-plus"></i> Criar Conta
                    </button>
                </form>

                <hr>

                <p class="text-center mb-0">
                    Já tem uma conta? 
                    <a href="login.php" class="text-decoration-none fw-bold">Faça login aqui</a>
                </p>
            </div>
        </div>
    </div>
</div>

<script>
function mudarTipoConta() {
    const tipoConta = document.getElementById('tipo_conta').value;
    // Lógica futura para campos diferentes por tipo de conta
}
</script>

<?php include '../includes/footer.php'; ?>
