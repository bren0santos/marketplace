# 🚀 Guia Rápido de Uso - MercadoMax

## ⚡ Começar em 5 Minutos

### 1. Instalação do Banco de Dados

1. Abra seu navegador e acesse:
   ```
   http://localhost/curso_php/marketplace/instalar.php
   ```

2. Clique no botão para criar o banco de dados automaticamente
3. Pronto! Seu marketplace está instalado

### 2. Acessar o Marketplace

- **URL:** `http://localhost/curso_php/marketplace/`
- Você verá a homepage com categorias e produtos em destaque

## 👤 Testando as Contas

### Como Cliente (Comprador)
```
Email: cliente@test.com
Senha: senha123
```

**O que pode fazer:**
- Procurar produtos por categoria ou busca
- Adicionar produtos ao carrinho
- Fazer checkout e criar pedidos
- Avaliar produtos após entrega
- Gerenciar endereços de entrega

### Como Vendedor
```
Email: vendedor@test.com
Senha: senha123
```

**O que pode fazer:**
- Acessar `Minha Loja` na navbar
- Cadastrar novos produtos
- Gerenciar pedidos recebidos
- Atualizar status dos pedidos
- Ver estatísticas de vendas

### Como Admin
```
Email: admin@test.com
Senha: senha123
```

**O que pode fazer:**
- Acessar o painel em `Admin` na navbar
- Ver todas as estatísticas
- Gerenciar usuários
- Visualizar todos os pedidos

## 🛒 Fluxo Completo de Compra

1. **Buscar Produtos**
   - Clique em "Produtos" ou busque por nome
   - Use os filtros para refinar sua busca
   - Clique em "Ver Detalhes" para abrir um produto

2. **Adicionar ao Carrinho**
   - Na página do produto, escolha a quantidade
   - Clique em "Adicionar ao Carrinho"
   - Uma notificação confirmará

3. **Ir ao Checkout**
   - Clique no ícone de carrinho na navbar
   - Revise os itens
   - Clique em "Ir para Checkout"

4. **Completar Pedido**
   - Preencha dados de entrega
   - Escolha método de pagamento
   - Clique em "Confirmar Pedido"

5. **Acompanhar Pedido**
   - Vá para "Meus Pedidos"
   - Veja o status do seu pedido
   - Deixe avaliações após entrega

## 📦 Gerenciar Produtos (como Vendedor)

1. Faça login como vendedor
2. Clique em "Minha Loja" no menu
3. Clique em "Meus Produtos"
4. Clique em "Novo Produto"
5. Preencha os dados:
   - Nome do produto
   - Categoria
   - Preço
   - Estoque
   - Descrição

## 📊 Acompanhar Vendas (como Vendedor)

1. Acesse "Minha Loja" → "Pedidos"
2. Veja todos os pedidos recebidos
3. Clique em um pedido para ver detalhes
4. Atualize o status:
   - Pendente → Confirmado
   - Confirmado → Enviado
   - Enviado → Entregue

## 🔧 Estrutura do Projeto

```
marketplace/
├── index.php ........................ Homepage com produtos em destaque
├── auth/
│   ├── login.php ................... Login de usuários
│   ├── registro.php ................ Cadastro de novas contas
│   └── logout.php .................. Sair da conta
├── pages/
│   ├── produtos.php ................ Listagem com filtros
│   ├── produto.php ................. Detalhes do produto
│   ├── carrinho.php ................ Carrinho de compras
│   ├── checkout.php ................ Processo de compra
│   ├── pedidos.php ................. Histórico de pedidos
│   ├── pedido-detalhes.php ......... Detalhes + avaliação
│   ├── perfil.php .................. Dados do usuário
│   ├── enderecos.php ............... Gerenciar endereços
│   └── vendedor.php ................ Perfil do vendedor
├── seller/
│   ├── vendedor-dashboard.php ...... Dashboard de vendedor
│   ├── vendedor-produtos.php ....... Gerenciar produtos
│   └── vendedor-pedidos.php ........ Gerenciar pedidos
├── admin/
│   ├── admin-dashboard.php ......... Dashboard admin
│   ├── admin-usuarios.php .......... Gerenciar usuários
│   └── admin-categorias.php ........ Gerenciar categorias
└── includes/
    ├── config.php .................. Configuração BD
    ├── functions.php ............... Funções auxiliares
    ├── header.php .................. Navbar do site
    └── footer.php .................. Rodapé

```

## 💡 Dicas Úteis

### Como Testar Completo?

1. **Abra dois navegadores:**
   - Um como cliente
   - Outro como vendedor

2. **Simule uma compra:**
   - Cliente: Faça um pedido
   - Vendedor: Veja o pedido chegando
   - Vendedor: Atualize status para "Enviado"
   - Cliente: Veja o status mudar
   - Cliente: Deixe uma avaliação

3. **Teste filtros:**
   - Busque por categoria
   - Busque por faixa de preço
   - Ordenação de resultados

### Melhorias Futuras

Você pode adicionar:
- Sistema de pagamento real (Stripe, PayPal)
- Chat entre comprador e vendedor
- Upload de fotos reais
- Cupons de desconto
- Notificações por email
- Relatórios em PDF
- Integração com tabela de frete

## 🆘 Problemas Comuns

### "Nenhum produto aparece"
- Verifique se instalar.php foi executado
- Vá ao painel admin e confirme se a BD foi criada

### "Erro de conexão ao banco"
- Certifique-se que MySQL está rodando
- Verifique credenciais em `includes/config.php`

### "Não consegue logar"
- Use as credenciais de teste exatas
- Limpe cookies do navegador
- Tente em navegador diferente

## 📚 Documentação

Leia o `README.md` para:
- Instruções completas de instalação
- Estrutura de pastas detalhada
- Explicação de todas as tabelas
- Próximas funcionalidades

## 📞 Próximos Passos

1. **Customize as cores:**
   - Edite `assets/css/style.css`

2. **Mude o nome:**
   - Altere "MercadoMax" em `includes/header.php`

3. **Adicione logo:**
   - Substitua imagem em `assets/` (criar pasta images/)

4. **Configure email:**
   - Implemente notificações em `includes/functions.php`

---

**Parabéns! Seu marketplace está pronto para usar! 🎉**

Para dúvidas, consulte a documentação ou adicione mais funcionalidades conforme necessário.
