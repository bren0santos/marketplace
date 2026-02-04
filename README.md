# 🛒 MercadoMax - Marketplace em PHP

Um marketplace completo desenvolvido em PHP que simula as funcionalidades de grandes plataformas como Amazon e Mercado Livre.

## 📋 Características Principais

### Para Compradores
- ✅ Cadastro e autenticação de usuários
- ✅ Busca e filtro de produtos por categoria, preço
- ✅ Carrinho de compras
- ✅ Checkout com múltiplos métodos de pagamento
- ✅ Histórico de pedidos
- ✅ Sistema de avaliações e comentários
- ✅ Gerenciamento de endereços de entrega

### Para Vendedores
- ✅ Cadastro de loja
- ✅ Gestão completa de produtos (CRUD)
- ✅ Dashboard com estatísticas de vendas
- ✅ Gestão de pedidos e atualizações de status
- ✅ Controle de estoque
- ✅ Visualização de avaliações

### Para Administradores
- ✅ Dashboard com estatísticas gerais
- ✅ Gerenciamento de usuários
- ✅ Gerenciamento de categorias
- ✅ Visualização de todos os pedidos
- ✅ Monitoramento de vendas

## 🚀 Instalação

### Pré-requisitos
- XAMPP (ou Apache + MySQL + PHP)
- PHP 7.4+
- MySQL 5.7+
- Navegador moderno

### Passos de Instalação

1. **Copiar arquivos para htdocs**
   ```bash
   # Os arquivos devem estar em: C:\xampp\htdocs\curso_php\marketplace
   ```

2. **Criar banco de dados**
   - Abra phpMyAdmin em `http://localhost/phpmyadmin`
   - Crie um novo banco de dados chamado `marketplace`
   - Importe o arquivo `includes/database.sql`

3. **Acessar a aplicação**
   - Homepage: `http://localhost/curso_php/marketplace/`

## 📁 Estrutura de Pastas

```
marketplace/
├── index.php                 # Homepage
├── includes/
│   ├── config.php           # Configurações de banco e constantes
│   ├── functions.php        # Funções auxiliares
│   ├── header.php           # Header do site
│   ├── footer.php           # Footer do site
│   └── database.sql         # Script de criação do banco
├── assets/
│   ├── css/
│   │   └── style.css        # Estilos gerais
│   └── js/
│       └── main.js          # Scripts JavaScript
├── auth/
│   ├── login.php            # Página de login
│   ├── registro.php         # Página de registro
│   └── logout.php           # Logout
├── pages/
│   ├── produtos.php         # Listagem de produtos
│   ├── produto.php          # Detalhe do produto
│   ├── carrinho.php         # Carrinho de compras
│   ├── checkout.php         # Checkout
│   ├── pedidos.php          # Meus pedidos
│   ├── pedido-detalhes.php  # Detalhes do pedido
│   └── vendedor.php         # Página do vendedor
├── seller/
│   ├── vendedor-dashboard.php      # Dashboard do vendedor
│   ├── vendedor-produtos.php       # Produtos do vendedor
│   ├── vendedor-pedidos.php        # Pedidos recebidos
│   └── vendedor-perfil.php         # Configurações
└── admin/
    ├── admin-dashboard.php         # Dashboard admin
    ├── admin-usuarios.php          # Gerenciar usuários
    └── admin-categorias.php        # Gerenciar categorias
```

## 👥 Contas de Teste

### Comprador
- **Email:** cliente@test.com
- **Senha:** senha123

### Vendedor
- **Email:** vendedor@test.com
- **Senha:** senha123

### Admin
- **Email:** admin@test.com
- **Senha:** senha123

## 🔑 Funcionalidades Principais

### 1. Sistema de Autenticação
- Registro com diferentes tipos de conta (Comprador/Vendedor)
- Login seguro com hash de senha
- Sessões de usuário
- Proteção de páginas por role

### 2. Catálogo de Produtos
- 10 categorias pré-configuradas
- Busca por nome e descrição
- Filtros por categoria e preço
- Paginação de resultados
- Produtos relacionados

### 3. Carrinho e Checkout
- Adição/remoção de produtos
- Atualização de quantidades
- Múltiplos métodos de pagamento
- Cálculo de subtotal e total
- Endereço de entrega

### 4. Gestão de Pedidos
- Criação de pedidos por vendedor
- Atualizações de status
- Histórico completo
- Sistema de avaliações

### 5. Painel do Vendedor
- Estatísticas de vendas
- Gestão de produtos
- Gestão de pedidos
- Perfil da loja

### 6. Painel Administrativo
- Dashboard com métricas
- Gestão de usuários
- Gestão de categorias
- Visão geral de pedidos

## 🎨 Tecnologias Utilizadas

- **Backend:** PHP (OOP + Procedural)
- **Database:** MySQL
- **Frontend:** HTML5, CSS3, Bootstrap 5
- **JavaScript:** Vanilla JS
- **Icons:** Font Awesome 6.4.0

## 📝 Scripts SQL Importantes

Os scripts de criação de tabelas estão em `includes/database.sql`:
- `usuarios` - Dados dos usuários
- `vendedores` - Informações de lojas
- `categorias` - Categorias de produtos
- `produtos` - Catálogo
- `carrinho` - Itens do carrinho
- `pedidos` - Pedidos realizados
- `itens_pedido` - Itens de cada pedido
- `avaliacoes` - Reviews de produtos
- `enderecos` - Endereços de entrega

## 🔒 Segurança

- Validação de entrada com `limpar_input()`
- Hash de senha com `password_hash()`
- Proteção contra SQL Injection
- Verificação de roles e permissões
- Sanitização de output com `htmlspecialchars()`

## 📈 Expandir o Marketplace

### Funcionalidades para Implementar

1. **Sistema de Pagamento Real**
   - Integração com Stripe/PayPal
   - Validação de cartão de crédito

2. **Sistema de Mensagens**
   - Chat entre comprador e vendedor
   - Notificações em tempo real

3. **Cupons e Promoções**
   - Código de desconto
   - Flash sales

4. **Avaliação Detalhada**
   - Fotos de reviews
   - Respostas do vendedor

5. **Sistema de Reembolso**
   - Devoluções
   - Rastreamento de reembolsos

6. **API REST**
   - Endpoints para mobile app
   - Integração com sistemas externos

7. **Analytics Avançado**
   - Comportamento do usuário
   - Análise de vendas

## 🆘 Solução de Problemas

### Erro: "Erro na conexão"
- Verifique se MySQL está rodando
- Confirm credenciais em `includes/config.php`
- Verifique se banco `marketplace` foi criado

### Erro: "Sessão expirada"
- Limpe cookies do navegador
- Faça login novamente

### Produtos não aparecem
- Verifique se SQL foi executado corretamente
- Faça insert manual de teste

## 📞 Suporte

Para dúvidas sobre a implementação, consulte:
- Documentação do PHP: https://www.php.net/docs.php
- Bootstrap 5: https://getbootstrap.com
- MySQL: https://dev.mysql.com/doc/

## 📄 Licença

Este projeto é fornecido como material educacional.

---

**Desenvolvido como exemplo de marketplace em PHP** 🚀
