# 💻 Exemplos de Código - Como Estender o MercadoMax

## 1️⃣ Adicionar Nova Função de Validação

```php
// Em: includes/functions.php

// Validar CPF
function validar_cpf($cpf) {
    $cpf = preg_replace('/[^0-9]/', '', $cpf);
    
    if (strlen($cpf) != 11) {
        return false;
    }
    
    // Algoritmo de validação CPF
    $soma = 0;
    for ($i = 0; $i < 9; $i++) {
        $soma += intval($cpf[$i]) * (10 - $i);
    }
    
    $resto = $soma % 11;
    $digito1 = ($resto < 2) ? 0 : 11 - $resto;
    
    if (intval($cpf[9]) != $digito1) {
        return false;
    }
    
    return true;
}

// Usar em registro.php
if (!validar_cpf($_POST['cpf'])) {
    definir_mensagem('danger', 'CPF inválido!');
}
```

## 2️⃣ Sistema de Cupom de Desconto

```php
// Em: includes/database.sql (adicionar tabela)

CREATE TABLE cupons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(20) NOT NULL UNIQUE,
    desconto DECIMAL(10, 2),
    percentual INT,
    validade DATE,
    ativo BOOLEAN DEFAULT TRUE,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

// Em: includes/functions.php

function validar_cupom($codigo, $total) {
    global $conn;
    
    $codigo = limpar_input($codigo);
    $result = $conn->query("
        SELECT * FROM cupons 
        WHERE codigo = '$codigo' 
        AND ativo = TRUE 
        AND validade >= CURDATE()
    ");
    
    if ($result && $result->num_rows > 0) {
        $cupom = $result->fetch_assoc();
        
        if ($cupom['percentual'] > 0) {
            return $total * ($cupom['percentual'] / 100);
        } else {
            return $cupom['desconto'];
        }
    }
    
    return 0;
}

// Em: pages/checkout.php

if (isset($_POST['cupom'])) {
    $desconto = validar_cupom($_POST['cupom'], $total);
    $total -= $desconto;
}
```

## 3️⃣ Enviar Email de Confirmação

```php
// Em: includes/functions.php

function enviar_email_pedido($email, $numero_pedido, $total) {
    $assunto = "Seu pedido #$numero_pedido foi confirmado";
    
    $mensagem = "
    <html>
        <body>
            <h2>Pedido Confirmado!</h2>
            <p>Seu pedido <strong>#$numero_pedido</strong> foi recebido com sucesso.</p>
            <p>Total: " . formatar_moeda($total) . "</p>
            <p>Acompanhe seu pedido em: " . SITE_URL . "pages/pedidos.php</p>
            <br>
            <p>Obrigado por comprar conosco!</p>
        </body>
    </html>
    ";
    
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type: text/html; charset=UTF-8\r\n";
    $headers .= "From: " . ADMIN_EMAIL . "\r\n";
    
    return mail($email, $assunto, $mensagem, $headers);
}

// Em: pages/checkout.php (após criar pedido)

if ($conn->query($sql_pedido)) {
    enviar_email_pedido($usuario['email'], $numero_pedido, $total);
}
```

## 4️⃣ Wishlist (Favoritos)

```php
// Em: includes/database.sql (adicionar tabela)

CREATE TABLE wishlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    produto_id INT NOT NULL,
    data_adicao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
    FOREIGN KEY (produto_id) REFERENCES produtos(id),
    UNIQUE KEY unique_wishlist (usuario_id, produto_id)
);

// Em: pages/produto.php

<?php if (usuario_logado()): ?>
    <button class="btn btn-outline-danger" onclick="adicionarWishlist(<?php echo $produto['id']; ?>)">
        <i class="far fa-heart"></i> Adicionar aos Favoritos
    </button>
<?php endif; ?>

// Em: assets/js/main.js

function adicionarWishlist(produtoId) {
    fetch('<?php echo SITE_URL; ?>api/wishlist.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'acao=adicionar&produto_id=' + produtoId
    })
    .then(response => response.json())
    .then(data => {
        if (data.sucesso) {
            alert('Adicionado aos favoritos!');
        }
    });
}
```

## 5️⃣ Chat entre Vendedor e Comprador

```php
// Em: includes/database.sql

CREATE TABLE mensagens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pedido_id INT NOT NULL,
    remetente_id INT NOT NULL,
    conteudo TEXT NOT NULL,
    data_envio TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (pedido_id) REFERENCES pedidos(id),
    FOREIGN KEY (remetente_id) REFERENCES usuarios(id)
);

// Em: pages/chat.php

<?php
include '../includes/config.php';
include '../includes/functions.php';

$pedido_id = intval($_GET['id']);
$usuario = usuario_atual();

// Salvar mensagem
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $conteudo = limpar_input($_POST['mensagem']);
    $sql = "INSERT INTO mensagens (pedido_id, remetente_id, conteudo)
            VALUES ($pedido_id, {$usuario['id']}, '$conteudo')";
    $conn->query($sql);
}

// Obter mensagens
$mensagens = $conn->query("
    SELECT m.*, u.nome 
    FROM mensagens m
    JOIN usuarios u ON m.remetente_id = u.id
    WHERE pedido_id = $pedido_id
    ORDER BY m.data_envio ASC
");
?>
```

## 6️⃣ Relatório de Vendas em PDF

```php
// Em: seller/relatorio-pdf.php

<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

if (!usuario_logado() || !verificar_role([ROLE_SELLER])) {
    redirecionar('auth/login.php');
}

// Aqui você usaria uma biblioteca como TCPDF ou FPDF
// Para simplicidade, vamos criar um CSV

$usuario = usuario_atual();
$result = $conn->query("SELECT id FROM vendedores WHERE usuario_id = {$usuario['id']}");
$vendedor = $result->fetch_assoc();

$pedidos = $conn->query("
    SELECT p.*, u.nome 
    FROM pedidos p
    JOIN usuarios u ON p.comprador_id = u.id
    WHERE p.vendedor_id = {$vendedor['id']}
");

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="relatorio_vendas.csv"');

echo "Número Pedido;Cliente;Data;Total;Status\n";

while ($pedido = $pedidos->fetch_assoc()) {
    echo "{$pedido['numero_pedido']};{$pedido['nome']};{$pedido['data_pedido']};{$pedido['total']};{$pedido['status']}\n";
}
?>
```

## 7️⃣ Filtro Avançado com AJAX

```php
// Em: pages/produtos-ajax.php

<?php
include '../includes/config.php';
include '../includes/functions.php';

$categoria = intval($_GET['categoria'] ?? 0);
$preco_min = floatval($_GET['preco_min'] ?? 0);
$preco_max = floatval($_GET['preco_max'] ?? 999999);
$q = limpar_input($_GET['q'] ?? '');

$where = "WHERE p.ativo = TRUE";

if ($categoria > 0) $where .= " AND p.categoria_id = $categoria";
if ($preco_min > 0) $where .= " AND p.preco >= $preco_min";
if ($preco_max < 999999) $where .= " AND p.preco <= $preco_max";
if (!empty($q)) $where .= " AND (p.nome LIKE '%$q%' OR p.descricao LIKE '%$q%')";

$produtos = $conn->query("
    SELECT p.*, v.nome_loja 
    FROM produtos p
    JOIN vendedores v ON p.vendedor_id = v.id
    $where
");

header('Content-Type: application/json');
echo json_encode([
    'sucesso' => true,
    'total' => $produtos->num_rows,
    'produtos' => $produtos->fetch_all(MYSQLI_ASSOC)
]);
?>

// Em: assets/js/main.js

function filtrarAjax() {
    const categoria = document.getElementById('categoria').value;
    const preco_min = document.getElementById('preco_min').value;
    const preco_max = document.getElementById('preco_max').value;
    
    fetch(`<?php echo SITE_URL; ?>pages/produtos-ajax.php?categoria=${categoria}&preco_min=${preco_min}&preco_max=${preco_max}`)
        .then(r => r.json())
        .then(data => {
            let html = '';
            data.produtos.forEach(p => {
                html += `<div class="col-md-3"><div class="card"><h5>${p.nome}</h5></div></div>`;
            });
            document.getElementById('produtos-container').innerHTML = html;
        });
}
```

## 8️⃣ Sistema de Notificações

```php
// Em: includes/database.sql

CREATE TABLE notificacoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    tipo VARCHAR(50),
    mensagem TEXT,
    lida BOOLEAN DEFAULT FALSE,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

// Em: includes/functions.php

function criar_notificacao($usuario_id, $tipo, $mensagem) {
    global $conn;
    $mensagem = limpar_input($mensagem);
    $sql = "INSERT INTO notificacoes (usuario_id, tipo, mensagem)
            VALUES ($usuario_id, '$tipo', '$mensagem')";
    return $conn->query($sql);
}

// Usar em pages/checkout.php (após criar pedido)
criar_notificacao(
    $vendedor_id, 
    'novo_pedido', 
    'Você recebeu um novo pedido #' . $numero_pedido
);
```

## 9️⃣ Integração com Stripe

```php
// Em: pages/checkout.php (alterado)

<?php
// Requer: composer require stripe/stripe-php

require_once '../vendor/autoload.php';
\Stripe\Stripe::setApiKey('sk_test_...');

if ($_POST['metodo_pagamento'] == 'cartao_stripe') {
    try {
        $charge = \Stripe\Charge::create([
            'amount' => $total * 100,
            'currency' => 'brl',
            'source' => $_POST['stripeToken'],
            'description' => 'Pedido #' . $numero_pedido
        ]);
        
        if ($charge->status == 'succeeded') {
            // Pedido aprovado
            $status_pedido = 'confirmado';
        }
    } catch(\Stripe\Error\Card $e) {
        definir_mensagem('danger', 'Erro no cartão: ' . $e->getMessage());
    }
}
?>
```

## 🔟 Paginação Customizada

```php
// Em: includes/functions.php

function gerar_paginacao($pagina_atual, $total_paginas, $url_base) {
    $html = '<nav><ul class="pagination">';
    
    // Botão Anterior
    if ($pagina_atual > 1) {
        $html .= '<li class="page-item"><a class="page-link" href="' . $url_base . '?pagina=1">Primeira</a></li>';
        $html .= '<li class="page-item"><a class="page-link" href="' . $url_base . '?pagina=' . ($pagina_atual - 1) . '">Anterior</a></li>';
    }
    
    // Páginas
    for ($i = max(1, $pagina_atual - 2); $i <= min($total_paginas, $pagina_atual + 2); $i++) {
        $ativa = ($i == $pagina_atual) ? 'active' : '';
        $html .= '<li class="page-item ' . $ativa . '"><a class="page-link" href="' . $url_base . '?pagina=' . $i . '">' . $i . '</a></li>';
    }
    
    // Botão Próximo
    if ($pagina_atual < $total_paginas) {
        $html .= '<li class="page-item"><a class="page-link" href="' . $url_base . '?pagina=' . ($pagina_atual + 1) . '">Próxima</a></li>';
        $html .= '<li class="page-item"><a class="page-link" href="' . $url_base . '?pagina=' . $total_paginas . '">Última</a></li>';
    }
    
    $html .= '</ul></nav>';
    return $html;
}

// Usar em produtos.php
echo gerar_paginacao($pagina, $total_paginas, 'produtos.php');
```

---

## 📚 Próximos Passos

1. **Implemente um de cada vez**
2. **Teste completamente**
3. **Documente as mudanças**
4. **Versione seu código (Git)**

Sucesso na expansão! 🚀
