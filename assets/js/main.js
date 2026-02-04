// Adicionar ao carrinho
function adicionarAoCarrinho(produtoId) {
    const form = document.getElementById('form-produto-' + produtoId);
    const quantidade = form.querySelector('input[name="quantidade"]').value;

    fetch('<?php echo SITE_URL; ?>api/carrinho.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'acao=adicionar&produto_id=' + produtoId + '&quantidade=' + quantidade
    })
    .then(response => response.json())
    .then(data => {
        if (data.sucesso) {
            alert('Produto adicionado ao carrinho!');
            location.reload();
        } else {
            alert('Erro ao adicionar produto: ' + data.mensagem);
        }
    })
    .catch(error => console.error('Erro:', error));
}

// Remover do carrinho
function removerDoCarrinho(produtoId) {
    if (confirm('Tem certeza que deseja remover este produto do carrinho?')) {
        window.location.href = '<?php echo SITE_URL; ?>pages/carrinho.php?remover=' + produtoId;
    }
}

// Atualizar quantidade no carrinho
function atualizarQuantidade(produtoId) {
    const quantidade = document.getElementById('quantidade-' + produtoId).value;
    window.location.href = '<?php echo SITE_URL; ?>pages/carrinho.php?atualizar=' + produtoId + '&qtd=' + quantidade;
}

// Validar formulário
function validarFormulario(formId) {
    const form = document.getElementById(formId);
    if (!form.checkValidity()) {
        event.preventDefault();
        event.stopPropagation();
    }
    form.classList.add('was-validated');
}

// Buscar endereços via CEP (simulado)
function buscarEnderecoPorCEP() {
    const cep = document.getElementById('cep').value;
    if (cep.length === 8) {
        // Simulação de busca de CEP
        alert('CEP encontrado! Preenchimento de dados simulado.');
        document.getElementById('rua').value = 'Rua Exemplo';
        document.getElementById('bairro').value = 'Bairro Exemplo';
        document.getElementById('cidade').value = 'Cidade Exemplo';
        document.getElementById('estado').value = 'SP';
    }
}

// Filtrar produtos
function filtrarProdutos() {
    const categoria = document.getElementById('categoria').value;
    const preco_min = document.getElementById('preco_min').value;
    const preco_max = document.getElementById('preco_max').value;

    const params = new URLSearchParams();
    if (categoria) params.append('categoria', categoria);
    if (preco_min) params.append('preco_min', preco_min);
    if (preco_max) params.append('preco_max', preco_max);

    window.location.href = '<?php echo SITE_URL; ?>pages/produtos.php?' + params.toString();
}

// Inicializar tooltips
document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});
