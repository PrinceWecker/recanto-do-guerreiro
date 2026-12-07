## Recanto do Guerreiro — Cardápio Digital e Gestão de Pedidos

Sistema web Full Stack desenvolvido para a espetaria e jantinha **Recanto do Guerreiro**, permitindo que clientes visualizem o cardápio em tempo real, personalizem pedidos (como a escolha de espetos na Jantinha com cálculo automático de acréscimos) e enviem o pedido estruturado diretamente via WhatsApp, além de oferecer um painel administrativo protegido para gerenciamento do catálogo.


## Público-Alvo e Problema Resolvido

* **Quem utiliza:** Proprietários/atendentes do estabelecimento *Recanto do Guerreiro* (área administrativa) e clientes finais via smartphone ou computador (cardápio público).
* **Problema resolvido:** Elimina o atendimento manual demorado e erros de anotação de pedidos pelo WhatsApp, automatizando o cálculo de valores, taxas/acréscimos de espetos especiais e permitindo pausar itens esgotados instantaneamente sem precisar editar códigos ou enviar novas imagens de cardápio.
* **O que falta para colocar em produção definitiva:** Configurar o número oficial de WhatsApp do estabelecimento no `src/script.js`, vincular um domínio personalizado e migrar o banco de dados PostgreSQL para um plano persistente dedicado.



##  Tecnologias e Arquitetura

* **Back-end:** PHP 8.2 (Apache) com **PDO** (`pdo_pgsql`) e **Prepared Statements**.
* **Arquitetura:** Organização em camadas seguindo **MVC / DAO** (`models/`, `dao/`, `src/`).
* **Banco de Dados:** PostgreSQL (modelado na **3ª Forma Normal**, com 3 tabelas relacionadas: `usuarios`, `categorias` e `produtos`).
* **Front-end:** HTML5, CSS3 responsivo e JavaScript puro (ES6+).
* **Infraestrutura / Deploy:** Containerização com **Docker** e hospedagem em nuvem no **Render**.


##  Estrutura do Projeto


recanto-do-guerreiro/
├── dao/
│   ├── ProdutoDAO.php      # CRUD completo de produtos, filtros dinâmicos e status
│   └── UsuarioDAO.php      # Consulta e validação de autenticação administrativa
├── models/
│   ├── Produto.php         # Entidade Produto
│   └── Usuario.php         # Entidade Usuário
├── src/
│   ├── logo.png            # Identidade visual
│   ├── script.js           # Carrinho, filtros, modal da Jantinha e integração WhatsApp
│   └── style.css           # Estilização responsiva
├── admin.php               # Painel administrativo protegido por sessão
├── banco.sql               # Script SQL de criação das tabelas e dados iniciais
├── conexao.php             # Conexão centralizada PDO + PostgreSQL (com suporte a SSL)
├── Dockerfile              # Configuração do ambiente Apache + PHP 8.2 + pdo_pgsql
├── index.php               # Cardápio público e checkout
├── login.php               # Autenticação da área administrativa
└── logout.php              # Encerramento seguro da sessão