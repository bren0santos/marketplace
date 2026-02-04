# 🗺️ Mapa de Navegação - MercadoMax

## 🏠 Homepage (`index.php`)
```
┌─────────────────────────────────────────┐
│        Bem-vindo ao MercadoMax          │
├─────────────────────────────────────────┤
│  [Buscar Produtos]                      │
├─────────────────────────────────────────┤
│  Explore as Categorias (10 cards)       │
├─────────────────────────────────────────┤
│  Produtos em Destaque (8 cards)         │
├─────────────────────────────────────────┤
│  Top Vendedores (6 cards)               │
├─────────────────────────────────────────┤
│  Depoimentos (3 cards)                  │
└─────────────────────────────────────────┘
```

## 🔐 Fluxo de Autenticação

```
START
  │
  ├─→ Login (`auth/login.php`)
  │    ├─ Email + Senha
  │    ├─ Validação
  │    └─ Criar Sessão
  │
  ├─→ Registro (`auth/registro.php`)
  │    ├─ Tipo de Conta
  │    ├─ Dados Pessoais
  │    ├─ Criar Usuário
  │    └─ Criar Vendedor (se seller)
  │
  └─→ Logout (`auth/logout.php`)
       └─ Destruir Sessão
```

## 🛍️ Fluxo de Compra (Cliente)

```
Homepage
   │
   ├─→ Produtos (`pages/produtos.php`)
   │    ├─ Listar com paginação
   │    ├─ Filtrar por categoria
   │    ├─ Filtrar por preço
   │    └─ Pesquisar por nome
   │
   ├─→ Detalhe Produto (`pages/produto.php`)
   │    ├─ Imagem e descrição
   │    ├─ Preço e estoque
   │    ├─ Avaliações
   │    ├─ Produtos relacionados
   │    └─ [Adicionar ao Carrinho]
   │
   ├─→ Carrinho (`pages/carrinho.php`)
   │    ├─ Listar itens
   │    ├─ Atualizar quantidades
   │    ├─ Remover produtos
   │    ├─ Ver total
   │    └─ [Ir para Checkout]
   │
   ├─→ Checkout (`pages/checkout.php`)
   │    ├─ Endereço de entrega
   │    ├─ Método de pagamento
   │    └─ [Confirmar Pedido]
   │
   ├─→ Pedidos (`pages/pedidos.php`)
   │    ├─ Listar meus pedidos
   │    └─ Ver status
   │
   └─→ Detalhes Pedido (`pages/pedido-detalhes.php`)
        ├─ Itens do pedido
        ├─ Endereço entrega
        └─ [Avaliar Produtos]
```

## 🏪 Fluxo Vendedor

```
Painel Vendedor
   │
   ├─→ Dashboard (`seller/vendedor-dashboard.php`)
   │    ├─ Estatísticas:
   │    │   ├─ Total vendas
   │    │   ├─ Receita
   │    │   ├─ Avaliação média
   │    │   └─ Produtos cadastrados
   │    └─ Últimas vendas (tabela)
   │
   ├─→ Meus Produtos (`seller/vendedor-produtos.php`)
   │    ├─ [Novo Produto] → Modal
   │    │   ├─ Nome
   │    │   ├─ Categoria
   │    │   ├─ Preço
   │    │   ├─ Estoque
   │    │   └─ Descrição
   │    └─ Tabela de produtos
   │        ├─ Editar
   │        └─ Deletar
   │
   ├─→ Pedidos (`seller/vendedor-pedidos.php`)
   │    ├─ Listar todos os pedidos
   │    ├─ Dropdown para atualizar status
   │    │   ├─ Pendente
   │    │   ├─ Confirmado
   │    │   ├─ Enviado
   │    │   └─ Entregue
   │    └─ Ver detalhes
   │
   └─→ Perfil (`seller/vendedor-perfil.php`)
        ├─ Nome da loja
        ├─ Descrição
        ├─ CNPJ
        └─ Contato
```

## 👮 Fluxo Admin

```
Painel Admin
   │
   ├─→ Dashboard (`admin/admin-dashboard.php`)
   │    ├─ Total usuários
   │    ├─ Total produtos
   │    ├─ Total pedidos
   │    ├─ Receita total
   │    └─ Últimos pedidos (tabela)
   │
   ├─→ Usuários (`admin/admin-usuarios.php`)
   │    ├─ Listar todos
   │    ├─ Tipo (Customer/Seller/Admin)
   │    ├─ Status (Ativo/Inativo)
   │    └─ Modal com detalhes
   │
   ├─→ Categorias (`admin/admin-categorias.php`)
   │    ├─ [Nova Categoria]
   │    ├─ Editar
   │    └─ Ativar/Desativar
   │
   └─→ Pedidos (Admin View)
        ├─ Todos os pedidos
        ├─ Por status
        └─ Com detalhes completos
```

## 👤 Gerenciamento de Conta (Cliente)

```
Menu do Usuário (Navbar)
   │
   ├─→ Perfil (`pages/perfil.php`)
   │    ├─ Nome
   │    ├─ Email (read-only)
   │    ├─ Telefone
   │    └─ [Salvar]
   │
   ├─→ Meus Pedidos (`pages/pedidos.php`)
   │    ├─ Tabela de pedidos
   │    └─ Status de cada um
   │
   ├─→ Meus Endereços (`pages/enderecos.php`)
   │    ├─ [Novo Endereço] → Modal
   │    │   ├─ CEP
   │    │   ├─ Rua
   │    │   ├─ Número
   │    │   ├─ Complemento
   │    │   ├─ Bairro
   │    │   ├─ Cidade
   │    │   ├─ Estado
   │    │   └─ Padrão?
   │    └─ Listar endereços
   │
   └─→ Sair (`auth/logout.php`)
        └─ Logout
```

## 👥 Visitar Vendedor

```
Página Vendedor (`pages/vendedor.php?id=X`)
├─ Header do vendedor
│  ├─ Nome da loja
│  ├─ Descrição
│  ├─ Avaliação média
│  ├─ Total de vendas
│  ├─ Total de produtos
│  └─ Receita total
│
├─ Produtos em Destaque (12)
│  └─ [Ver Todos os Produtos]
│
└─ Avaliações do Vendedor
   └─ Gráfico de estrelas
      ├─ 5★: XX avaliações
      ├─ 4★: XX avaliações
      ├─ 3★: XX avaliações
      ├─ 2★: XX avaliações
      └─ 1★: XX avaliações
```

## 📱 Responsive Design

### Desktop (md+)
```
┌─────────────────────────────────────────┐
│ Logo    [Busca____________] Carrinho    │
├─────────────────────────────────────────┤
│ [Filtros]  │  [Produtos - 4 colunas]   │
│ Categoria  │  [Produtos - 4 colunas]   │
│ Preço      │  [Paginação]              │
└─────────────────────────────────────────┘
```

### Tablet (sm)
```
┌──────────────────────────┐
│ Logo  [Busca] Carrinho   │
├──────────────────────────┤
│ [Filtros] [Prods - 2]   │
│           [Prods - 2]   │
└──────────────────────────┘
```

### Mobile (xs)
```
┌─────────────────────┐
│ ☰ Logo Carrinho    │
├─────────────────────┤
│ [Busca]            │
│ [Filtros]          │
│ [Prods - 1 coluna] │
└─────────────────────┘
```

## 🔄 Fluxo de Dados

```
┌──────────────────────────────────────┐
│     REQUEST DO USUÁRIO               │
└──────────────────────┬────────────────┘
                       │
                       ▼
        ┌──────────────────────────┐
        │  VALIDAÇÃO/AUTENTICAÇÃO  │
        │  ├─ Usuario logado?      │
        │  ├─ Tem permissão?       │
        │  └─ Dados válidos?       │
        └──────────────┬───────────┘
                       │
        ┌──────────────▼───────────┐
        │   BANCO DE DADOS         │
        │   ├─ SELECT              │
        │   ├─ INSERT              │
        │   ├─ UPDATE              │
        │   └─ DELETE              │
        └──────────────┬───────────┘
                       │
        ┌──────────────▼───────────┐
        │   RENDERIZAR HTML        │
        │   ├─ Template            │
        │   ├─ Dados               │
        │   └─ Mensagens           │
        └──────────────┬───────────┘
                       │
                       ▼
        ┌──────────────────────────┐
        │    ENVIAR RESPOSTA       │
        │    HTML + CSS + JS       │
        └──────────────────────────┘
```

## 📊 Estrutura de Banco de Dados

```
┌─────────────────┐
│    USUARIOS     │
├─────────────────┤
│ id (PK)         │
│ nome            │
│ email (UNIQUE)  │
│ senha           │
│ role            │
│ telefone        │
│ documento       │
│ data_cadastro   │
│ ativo           │
└────────┬────────┘
         │
    ┌────┴─────┬────────────┐
    │           │            │
    ▼           ▼            ▼
┌─────────┐ ┌──────────┐ ┌─────────────┐
│CARRINHO │ │VENDEDORES│ │ ENDERECOS   │
└─────────┘ └─────┬────┘ └─────────────┘
                  │
                  ▼
            ┌──────────────┐
            │  PRODUTOS    │
            ├──────────────┤
            │ id (PK)      │
            │ vendedor_id  │
            │ categoria_id │
            │ nome         │
            │ preco        │
            │ estoque      │
            └────┬─────────┘
                 │
            ┌────┴─────────────┐
            │                  │
            ▼                  ▼
        ┌────────┐      ┌─────────────┐
        │PEDIDOS │      │CATEGORIAS   │
        └───┬────┘      └─────────────┘
            │
            ▼
    ┌──────────────────┐
    │  ITENS_PEDIDO    │
    └──────────────────┘
            │
            ▼
    ┌──────────────────┐
    │  AVALIACOES      │
    └──────────────────┘
```

---

**Este mapa oferece uma visão completa da arquitetura do MercadoMax!** 🗺️
