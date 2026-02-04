<?php

// Função para limpar entrada de dados
function limpar_input($data) {
    global $conn;
    return $conn->real_escape_string(htmlspecialchars(trim($data)));
}

// Função para validar email
function validar_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Função para fazer hash de senha
function hash_senha($senha) {
    return password_hash($senha, PASSWORD_DEFAULT);
}

// Função para verificar senha
function verificar_senha($senha, $hash) {
    return password_verify($senha, $hash);
}

// Função para formatar moeda
function formatar_moeda($valor) {
    return 'R$ ' . number_format($valor, 2, ',', '.');
}

// Função para redireccionar
function redirecionar($url) {
    header('Location: ' . SITE_URL . $url);
    exit;
}

// Função para verificar se usuário está logado
function usuario_logado() {
    return isset($_SESSION['usuario_id']);
}

// Função para obter dados do usuário logado
function usuario_atual() {
    if (!usuario_logado()) {
        return null;
    }
    global $conn;
    $id = $_SESSION['usuario_id'];
    $result = $conn->query("SELECT * FROM usuarios WHERE id = $id");
    return $result->fetch_assoc();
}

// Função para verificar role do usuário
function verificar_role($roles) {
    if (!usuario_logado()) {
        return false;
    }
    $usuario = usuario_atual();
    if (is_array($roles)) {
        return in_array($usuario['role'], $roles);
    }
    return $usuario['role'] === $roles;
}

// Função para exibir mensagens flash
function exibir_mensagem($tipo) {
    if (isset($_SESSION['mensagem_' . $tipo])) {
        echo '<div class="alert alert-' . $tipo . ' alert-dismissible fade show" role="alert">';
        echo $_SESSION['mensagem_' . $tipo];
        echo '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>';
        echo '</div>';
        unset($_SESSION['mensagem_' . $tipo]);
    }
}

// Função para definir mensagem flash
function definir_mensagem($tipo, $mensagem) {
    $_SESSION['mensagem_' . $tipo] = $mensagem;
}

// Função para calcular estrelas de avaliação
function exibir_estrelas($avaliacao) {
    $estrelas = '';
    for ($i = 1; $i <= 5; $i++) {
        if ($i <= $avaliacao) {
            $estrelas .= '<i class="fas fa-star" style="color: #ffc107;"></i>';
        } else {
            $estrelas .= '<i class="far fa-star" style="color: #ffc107;"></i>';
        }
    }
    return $estrelas;
}

// Função para obter categorias
function obter_categorias() {
    global $conn;
    $result = $conn->query("SELECT * FROM categorias ORDER BY nome ASC");
    return $result->fetch_all(MYSQLI_ASSOC);
}

// Função para obter estatísticas da loja
function obter_stats_loja($vendedor_id) {
    global $conn;
    
    $stats = [];
    
    // Total de vendas
    $resultado = $conn->query("SELECT COUNT(*) as total FROM pedidos WHERE vendedor_id = $vendedor_id AND status = 'entregue'");
    $stats['vendas'] = $resultado->fetch_assoc()['total'];
    
    // Receita total
    $resultado = $conn->query("SELECT SUM(total) as receita FROM pedidos WHERE vendedor_id = $vendedor_id AND status = 'entregue'");
    $resultado = $resultado->fetch_assoc();
    $stats['receita'] = $resultado['receita'] ?? 0;
    
    // Avaliação média
    $resultado = $conn->query("SELECT AVG(avaliacao) as media FROM avaliacoes WHERE vendedor_id = $vendedor_id");
    $resultado = $resultado->fetch_assoc();
    $stats['avaliacao'] = round($resultado['media'] ?? 0, 1);
    
    // Total de produtos
    $resultado = $conn->query("SELECT COUNT(*) as total FROM produtos WHERE vendedor_id = $vendedor_id");
    $stats['produtos'] = $resultado->fetch_assoc()['total'];
    
    return $stats;
}

// Função para validar carrinho
function validar_carrinho() {
    if (!isset($_SESSION['carrinho']) || empty($_SESSION['carrinho'])) {
        return false;
    }
    return true;
}

// Função para calcular total do carrinho
function calcular_total_carrinho() {
    global $conn;
    
    if (!validar_carrinho()) {
        return 0;
    }
    
    $total = 0;
    foreach ($_SESSION['carrinho'] as $produto_id => $quantidade) {
        $resultado = $conn->query("SELECT preco FROM produtos WHERE id = $produto_id");
        if ($resultado && $row = $resultado->fetch_assoc()) {
            $total += $row['preco'] * $quantidade;
        }
    }
    
    return $total;
}

// Função para gerar número de pedido
function gerar_numero_pedido() {
    return 'PED-' . date('YmdHis') . '-' . mt_rand(1000, 9999);
}

// Função para obter método de pagamento legível
function obter_metodo_pagamento_legivel($metodo) {
    $metodos = [
        'cartao' => 'Cartão de Crédito',
        'boleto' => 'Boleto Bancário',
        'pix' => 'PIX',
        'transferencia' => 'Transferência Bancária'
    ];
    return $metodos[$metodo] ?? $metodo;
}

?>
