<?php
/**
 * Script de Instalação do Marketplace
 * Execute este arquivo uma única vez para criar todas as tabelas
 */

include 'includes/config.php';
include 'includes/functions.php';

$sucesso = false;
$mensagens = [];

// Conectar ao MySQL sem banco específico
$conn_temp = new mysqli(DB_HOST, DB_USER, DB_PASS);
if ($conn_temp->connect_error) {
    $mensagens[] = "✗ Erro de conexão: " . $conn_temp->connect_error;
} else {
    // Criar banco se não existir
    if ($conn_temp->query("CREATE DATABASE IF NOT EXISTS " . DB_NAME . " CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci")) {
        $mensagens[] = "✓ Banco de dados verificado/criado!";
    } else {
        $mensagens[] = "⚠ Banco já existe ou erro ao criar";
    }
    
    // Selecionar banco
    $conn_temp->select_db(DB_NAME);
    
    // Ler e executar SQL
    $sql_file = file_get_contents('includes/database.sql');
    
    // Remove linhas de criação de banco (já fizemos)
    $sql_file = str_replace('CREATE DATABASE IF NOT EXISTS marketplace CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;', '', $sql_file);
    $sql_file = str_replace('USE marketplace;', '', $sql_file);
    
    // Dividir em comandos individuais
    $commands = array_filter(array_map('trim', explode(';', $sql_file)));
    
    $sucesso = true;
    foreach ($commands as $command) {
        if (!empty($command)) {
            if (!$conn_temp->query($command)) {
                // Se for erro de "table already exists", ignora
                if (strpos($conn_temp->error, 'already exists') === false) {
                    $sucesso = false;
                    $mensagens[] = "✗ Erro: " . $conn_temp->error;
                } else {
                    $mensagens[] = "✓ Tabelas já existem, continuando...";
                }
            }
        }
    }
    
    if ($sucesso) {
        $mensagens[] = "✓ Banco de dados estruturado com sucesso!";
        
        // Inserir dados de teste
        $dados_teste = [
            "INSERT IGNORE INTO usuarios (nome, email, senha, role, telefone) VALUES 
            ('Cliente Teste', 'cliente@test.com', '" . hash_senha('senha123') . "', 'customer', '11999999999')",
            
            "INSERT IGNORE INTO usuarios (nome, email, senha, role, telefone, documento) VALUES 
            ('Vendedor Teste', 'vendedor@test.com', '" . hash_senha('senha123') . "', 'seller', '11988888888', '12345678000100')",
            
            "INSERT IGNORE INTO usuarios (nome, email, senha, role) VALUES 
            ('Admin', 'admin@test.com', '" . hash_senha('senha123') . "', 'admin')",
            
            "INSERT IGNORE INTO vendedores (usuario_id, nome_loja, descricao, cnpj) VALUES 
            (2, 'Loja Tech Brasil', 'Produtos eletrônicos de qualidade', '12345678000100')"
        ];
        
        foreach ($dados_teste as $sql) {
            if ($conn_temp->query($sql)) {
                $mensagens[] = "✓ Dados de teste inseridos";
            } else {
                $mensagens[] = "⚠ Alguns dados já existem";
            }
        }
        
        $mensagens[] = "✅ Instalação concluída com sucesso!";
    }
    
    $conn_temp->close();
}

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Instalação - MercadoMax</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-body p-5">
                        <h2 class="card-title text-center mb-4">
                            <i class="fas fa-cog"></i> Instalação do MercadoMax
                        </h2>

                        <?php if ($sucesso): ?>
                            <div class="alert alert-success" role="alert">
                                <h4 class="alert-heading">
                                    <i class="fas fa-check-circle"></i> Instalação Concluída!
                                </h4>
                                <p>O banco de dados foi criado com sucesso e as tabelas foram instaladas.</p>
                                <hr>
                                <p class="mb-0">
                                    <a href="index.php" class="btn btn-primary">
                                        <i class="fas fa-arrow-right"></i> Ir para Homepage
                                    </a>
                                </p>
                            </div>

                            <div class="card mt-4">
                                <div class="card-header">
                                    <h5 class="mb-0">Contas de Teste Criadas</h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-sm">
                                            <tr>
                                                <td><strong>Tipo</strong></td>
                                                <td><strong>Email</strong></td>
                                                <td><strong>Senha</strong></td>
                                            </tr>
                                            <tr>
                                                <td>Comprador</td>
                                                <td>cliente@test.com</td>
                                                <td>senha123</td>
                                            </tr>
                                            <tr>
                                                <td>Vendedor</td>
                                                <td>vendedor@test.com</td>
                                                <td>senha123</td>
                                            </tr>
                                            <tr>
                                                <td>Admin</td>
                                                <td>admin@test.com</td>
                                                <td>senha123</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-danger" role="alert">
                                <h4 class="alert-heading">
                                    <i class="fas fa-exclamation-circle"></i> Erro na Instalação
                                </h4>
                                <p>Ocorreu um erro ao criar o banco de dados:</p>
                                <ul>
                                    <?php foreach ($mensagens as $msg): ?>
                                        <li><?php echo htmlspecialchars($msg); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                        <div class="alert alert-info mt-4">
                            <h5>
                                <i class="fas fa-info-circle"></i> Próximos Passos
                            </h5>
                            <ol class="mb-0">
                                <li>Explore o marketplace como cliente</li>
                                <li>Teste a funcionalidade de vendedor</li>
                                <li>Acesse o painel administrativo</li>
                                <li>Customize conforme suas necessidades</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
