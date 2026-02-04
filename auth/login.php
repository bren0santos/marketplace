<?php
include '../includes/config.php';
include '../includes/functions.php';

$titulo_pagina = 'Login';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = limpar_input($_POST['email']);
    $senha = limpar_input($_POST['senha']);
    
    // Validar entrada
    if (empty($email) || empty($senha)) {
        definir_mensagem('danger', 'Por favor, preencha todos os campos!');
    } elseif (!validar_email($email)) {
        definir_mensagem('danger', 'Email inválido!');
    } else {
        // Buscar usuário no banco
        $result = $conn->query("SELECT * FROM usuarios WHERE email = '$email' AND ativo = TRUE");
        
        if ($result && $result->num_rows > 0) {
            $usuario = $result->fetch_assoc();
            
            // Verificar senha
            if (verificar_senha($senha, $usuario['senha'])) {
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_role'] = $usuario['role'];
                definir_mensagem('success', 'Login realizado com sucesso!');
                redirecionar('index.php');
            } else {
                definir_mensagem('danger', 'Senha incorreta!');
            }
        } else {
            definir_mensagem('danger', 'Usuário não encontrado!');
        }
    }
}
?>

<?php include '../includes/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow">
            <div class="card-body p-5">
                <h2 class="card-title text-center mb-4">
                    <i class="fas fa-sign-in-alt"></i> Entrar na MercadoMax
                </h2>

                <?php exibir_mensagem('danger'); ?>
                <?php exibir_mensagem('success'); ?>

                <form method="POST">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>

                    <div class="mb-3">
                        <label for="senha" class="form-label">Senha</label>
                        <input type="password" class="form-control" id="senha" name="senha" required>
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="lembrar" name="lembrar">
                        <label class="form-check-label" for="lembrar">
                            Lembrar de mim
                        </label>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 mb-3">
                        <i class="fas fa-sign-in-alt"></i> Entrar
                    </button>
                </form>

                <hr>

                <p class="text-center mb-0">
                    Não tem uma conta? 
                    <a href="registro.php" class="text-decoration-none fw-bold">Registre-se aqui</a>
                </p>

                <p class="text-center mt-2 mb-0">
                    <a href="#" class="text-decoration-none text-muted small">Esqueceu sua senha?</a>
                </p>
            </div>
        </div>

        <div class="alert alert-info mt-4" role="alert">
            <h6 class="alert-heading">Dados de Teste</h6>
            <strong>Comprador:</strong> cliente@test.com / senha123<br>
            <strong>Vendedor:</strong> vendedor@test.com / senha123<br>
            <strong>Admin:</strong> admin@test.com / senha123
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
