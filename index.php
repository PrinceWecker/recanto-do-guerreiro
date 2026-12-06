<?php
require_once 'dao/ProdutoDAO.php';
$dao = new ProdutoDAO();
$categorias = $dao->listarCategorias();
$produtos = $dao->listar('', '', true); // Só traz os ativos
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recanto do Guerreiro | Cardápio Digital</title>
    <link rel="stylesheet" href="./src/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="./src/logo.png">
</head>
<body>

    <header class="hero">
        <div class="container">
            <div class="logo-wrapper">
                <img src="./src/logo.png" alt="Recanto do Guerreiro" class="logo">
            </div>
            <h1>🔥 RECANTO DO GUERREIRO</h1>
            <p class="subtitulo">Espetos na Brasa • Jantinha • Bebidas</p>
            <span class="horario">🕒 Segunda a Sexta • 18h às 23h</span>
        </div>
    </header>

    <main class="container">
        <nav class="filtros" id="filtros">
            <button class="ativo" onclick="filtrar('todos', this)">Todos</button>
            <?php foreach ($categorias as $cat): ?>
                <button onclick="filtrar('<?= $cat['slug'] ?>', this)"><?= $cat['nome'] ?></button>
            <?php endforeach; ?>
        </nav>

        <section id="cardapio"></section>

        <section class="checkout" id="secao-pedido">
            <div class="bloco-pedido">
                <h2>🛒 Seu Pedido</h2>
                <div id="itensCarrinho"><p class="vazio">Seu carrinho está vazio. Escolha itens acima!</p></div>
                <div class="resumo-total">
                    <span>Total</span>
                    <strong id="total">R$ 0,00</strong>
                </div>
            </div>

            <div class="bloco-dados">
                <h2>📋 Dados para Entrega</h2>
                <div class="grupo-radio">
                    <label><input type="radio" name="tipoEntrega" value="Entrega" checked onchange="alternarEntrega()"><span>Entrega</span></label>
                    <label><input type="radio" name="tipoEntrega" value="Retirada" onchange="alternarEntrega()"><span>Retirar no Local</span></label>
                </div>
                <input type="text" id="nome" placeholder="Seu nome *">
                <input type="tel" id="telefone" placeholder="WhatsApp (00) 00000-0000 *" maxlength="15">
                <input type="text" id="endereco" placeholder="Endereço completo *">
                <select id="pagamento" onchange="alternarTroco()">
                    <option value="Pix">Pagamento: Pix</option>
                    <option value="Cartão">Pagamento: Cartão</option>
                    <option value="Dinheiro">Pagamento: Dinheiro</option>
                </select>
                <input type="text" id="troco" placeholder="Troco para quanto?" style="display: none;">
                <textarea id="obs" rows="2" placeholder="Observações..."></textarea>
                <button class="whatsapp" onclick="enviarWhatsApp()">Enviar Pedido no WhatsApp</button>
            </div>
        </section>

        <footer style="text-align:center; margin-top:40px; font-size:0.85rem; color:#666;">
            <a href="login.php" style="color:#888; text-decoration:none;">🔒 Área Administrativa</a>
        </footer>
    </main>

    <!-- Modal Jantinha -->
    <div class="modal-overlay" id="modalJantinha" style="display: none;">
        <div class="modal-box">
            <div class="modal-header">
                <h3>🔥 Escolha o Espeto da Jantinha</h3>
                <button class="btn-fechar" onclick="fecharModalJantinha()">&times;</button>
            </div>
            <p class="modal-desc">Acompanha <strong>1 espeto de R$ 10,00 incluso</strong> (acima disso soma a diferença).</p>
            <div id="opcoesEspetosJantinha" class="lista-espetos-modal"></div>
            <div class="modal-footer">
                <div class="modal-preco">
                    <span>Valor da Jantinha:</span>
                    <strong id="precoFinalJantinha">R$ 22,00</strong>
                </div>
                <button class="btn-confirmar-jantinha" onclick="confirmarJantinha()">Adicionar ao Pedido</button>
            </div>
        </div>
    </div>

    <a href="#secao-pedido" class="barra-flutuante" id="barraFlutuante" style="display: none;">
        <span id="qtdFlutuante">0 itens</span>
        <strong>Ver Pedido • <span id="totalFlutuante">R$ 0,00</span></strong>
    </a>

    <!-- Passa os produtos vindos do PostgreSQL direto para o JS -->
    <script>
        const produtos = <?= json_encode(array_map(function($p) {
            return [
                'id' => (int)$p['id'],
                'nome' => $p['nome'],
                'preco' => (float)$p['preco'],
                'categoria' => $p['categoria_slug'],
                'descricao' => $p['descricao'],
                'imagem' => $p['imagem']
            ];
        }, $produtos), JSON_UNESCAPED_UNICODE | JSON_HEX_APOS) ?: '[]'; ?>;
    </script>
    <script src="./src/script.js"></script>
</body>
</html>