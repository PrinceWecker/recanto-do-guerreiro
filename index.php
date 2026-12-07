<?php

// Importa a classe ProdutoDAO, que isola todas as consultas SQL do banco
require_once __DIR__ . '/dao/ProdutoDAO.php';

// Instancia o DAO (automaticamente abre a conexão PDO com o PostgreSQL via conexao.php)
$dao = new ProdutoDAO();

// Busca todas as categorias cadastradas no banco para montar os botões de filtro
$categorias = $dao->listarCategorias();

// Busca os produtos no banco passando o 3º parâmetro como TRUE ($soAtivos = true),
// garantindo que itens pausados/esgotados no admin não apareçam para o cliente
$produtos = $dao->listar('', '', true);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <!-- Garante que o layout se adapte perfeitamente a celulares e computadores -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recanto do Guerreiro — Cardápio Digital</title>
    
    <!-- Ícone da aba do navegador e folha de estilos principal -->
    <link rel="icon" type="image/png" href="src/logo.png">
    <link rel="stylesheet" href="src/style.css">
</head>
<body>

    <header class="topo">
        <div class="container">
            <img src="src/logo.png" alt="Logo Recanto do Guerreiro" class="logo">
            <h1>Recanto do Guerreiro</h1>
            <p>Espetinhos na brasa, Jantinha completa e bebidas geladas</p>
            Link discreto para acesso ao painel administrativo (login.php) 
            <a href="login.php" class="link-admin">Área Restrita</a>
        </div>
    </header>

    <main class="container">
     
        <nav class="filtros-categorias">
            <!-- Botão padrão que exibe todos os itens ativos -->
            <button class="btn-filtro ativo" onclick="filtrarCategoria('todos', this)">
                Todos
            </button>

            <!-- Loop PHP que cria um botão para cada categoria vinda do PostgreSQL -->
            <?php foreach ($categorias as $cat): ?>
                <button class="btn-filtro" onclick="filtrarCategoria('<?= htmlspecialchars($cat['slug']) ?>', this)">
                    <?= htmlspecialchars($cat['nome']) ?>
                </button>
            <?php endforeach; ?>
        </nav>

        <!-- O script.js lê o JSON enviado pelo PHP e injeta os cards aqui dentro -->
        <section id="lista-produtos" class="grid-produtos"></section>


        <section class="carrinho-box">
            <h2>🛒 Seu Pedido</h2>
            
            <!-- Lista onde os itens adicionados pelo cliente são exibidos -->
            <div id="itens-carrinho"></div>
            
            <!-- Exibe o valor total somado em tempo real -->
            <div class="total-carrinho">
                Total: <strong id="valor-total">R$ 0,00</strong>
            </div>

            <!-- Dados do cliente para montar a mensagem formatada do WhatsApp -->
            <div class="dados-entrega">
                <input type="text" id="nomeCliente" placeholder="Seu nome" required>
                
                <select id="tipoEntrega" onchange="alternarEndereco()">
                    <option value="Entrega">Entrega (Delivery)</option>
                    <option value="Retirada">Retirar no Local</option>
                </select>

                <input type="text" id="enderecoCliente" placeholder="Endereço completo (Rua, número, bairro)">
                
                <select id="formaPagamento">
                    <option value="Pix">Pix</option>
                    <option value="Cartão">Cartão (Crédito/Débito)</option>
                    <option value="Dinheiro">Dinheiro</option>
                </select>
            </div>

            <!-- Dispara a função no script.js que valida os campos e abre o WhatsApp -->
            <button class="btn-whatsapp" onclick="enviarPedidoWhatsApp()">
                Enviar Pedido no WhatsApp
            </button>
        </section>
    </main>

    <div id="modalJantinha" class="modal" style="display: none;">
        <div class="modal-conteudo">
            <span class="fechar-modal" onclick="fecharModalJantinha()">&times;</span>
            <h3>🔥 Escolha o Espeto da Jantinha</h3>
            <p>Acompanha 1 espeto de até R$ 10,00 incluso (acima disso soma a diferença).</p>
            
            // O script.js filtra os produtos da categoria 'espetos' e lista aqui 
            <div id="opcoesEspetosJantinha" class="lista-espetos-modal"></div>
            
            <div class="rodape-modal">
                <span>Valor da Jantinha: <strong id="precoModalJantinha">R$ 22,00</strong></span>
                <button onclick="confirmarJantinha()">Adicionar ao Pedido</button>
            </div>
        </div>
    </div>


    <script>
        // Converte o array PHP $produtos em um array de objetos JSON na memória do navegador
        // JSON_UNESCAPED_UNICODE preserva acentos (ex: "Picanha", "Açaí", "Coração")
        const produtos = <?= json_encode($produtos, JSON_UNESCAPED_UNICODE); ?>;
    </script>

    // Carrega o arquivo JavaScript que manipula a variável 'produtos' acima 
    <script src="src/script.js"></script>
</body>
</html>