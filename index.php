<?php
require_once 'dao/ProdutoDAO.php';

$dao = new ProdutoDAO();
$categorias = $dao->listarCategorias();
$listaBanco = $dao->listar('', '', true);

// Converte os registros do PostgreSQL para o formato exato esperado pelo script.js
$produtosJS = array_map(function($item) {
    return [
        'id' => (int)$item['id'],
        'categoria' => $item['categoria_slug'],
        'nome' => $item['nome'],
        'descricao' => $item['descricao'],
        'preco' => (float)$item['preco'],
        'imagem' => $item['imagem']
    ];
}, $listaBanco);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recanto do Guerreiro - Espetos e Jantinha</title>
    <link rel="stylesheet" href="src/style.css">
</head>
<body>

    <header class="topo">
        <div class="logo-container">
            <img src="src/logo.png" alt="Recanto do Guerreiro" class="logo" onerror="this.style.display='none'">
        </div>
        <h1>🔥 RECANTO DO GUERREIRO</h1>
        <p class="subtitulo">Espetos na Brasa • Jantinha • Bebidas</p>
        <div class="horario-badge">🕒 Segunda a Sexta • 18h às 23h</div>
    </header>

    <main class="container">
        <!-- Filtros de Categoria vindos do PostgreSQL -->
        <nav class="filtros">
            <button class="ativo" onclick="filtrar('todos', this)">Todos</button>
            <?php foreach ($categorias as $cat): ?>
                <button onclick="filtrar('<?= htmlspecialchars($cat['slug']) ?>', this)">
                    <?= htmlspecialchars($cat['nome']) ?>
                </button>
            <?php endforeach; ?>
        </nav>

        <!-- Área onde o script.js renderiza os cartões dos produtos -->
        <section id="cardapio" class="grid-cardapio"></section>

        <!-- Seção de Pedido e Entrega -->
        <section class="checkout-section">
            <div class="card-checkout">
                <h2>🛒 Seu Pedido</h2>
                <div id="itensCarrinho">
                    <p class="vazio">Seu carrinho está vazio. Escolha itens acima!</p>
                </div>
                <div class="total-container">
                    <span>Total</span>
                    <strong id="total">R$ 0,00</strong>
                </div>
            </div>

            <div class="card-checkout">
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
    </main>

    <!-- Barra Flutuante Mobile -->
    <div id="barraFlutuante" class="barra-flutuante" style="display: none;">
        <span id="qtdFlutuante">0 itens</span>
        <strong id="totalFlutuante">R$ 0,00</strong>
    </div>

    <footer style="text-align:center; margin-top:40px; font-size:0.85rem; color:#666;">
        <a href="login.php" style="color:#888; text-decoration:none;">🔒 Área Administrativa</a>
    </footer>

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
                <button class="btn-confirmar" onclick="confirmarJantinha()">Adicionar ao Pedido</button>
            </div>
        </div>
    </div>

    <!-- Passa os produtos do banco PostgreSQL para o JavaScript -->
    <script>
        const produtos = <?= json_encode($produtosJS, JSON_UNESCAPED_UNICODE); ?>;
    </script>
    <script src="src/script.js"></script>
</body>
</html>