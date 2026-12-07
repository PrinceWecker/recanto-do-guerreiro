<?php

// Inicia ou retoma a sessão ativa no servidor
session_start();

// Verifica se o administrador está autenticado.
// Se alguém tentar acessar admin.php direto pela URL sem login, é redirecionado.
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

// Importa a classe de modelo  e a classe de acesso ao banco 
require_once 'models/Produto.php';
require_once 'dao/ProdutoDAO.php';

// Instancia o DAO (abre a conexão PDO com o PostgreSQL automaticamente)
$dao = new ProdutoDAO();
$msg = '';
$erro = '';

// Se clicar em "Inativar" ou "Ativar", alterna o campo booleano 'ativo' no banco
if (isset($_GET['status'])) {
    $dao->mudarStatus((int)$_GET['status']); // (int) garante conversão segura para número inteiro
    header('Location: admin.php');           // Redireciona para limpar a URL (padrão PRG)
    exit;
}

// Se clicar em "Excluir", remove o registro permanentemente do PostgreSQL
if (isset($_GET['excluir'])) {
    $dao->excluir((int)$_GET['excluir']);
    header('Location: admin.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Captura e higieniza os dados enviados pelo formulário
    $nome = trim($_POST['nome'] ?? '');
    $cat = (int)($_POST['categoria_id'] ?? 0);
    // Troca vírgula por ponto para o PostgreSQL aceitar casas decimais (ex: 10,50 -> 10.50)
    $preco = str_replace(',', '.', $_POST['preco'] ?? '');
    $desc = trim($_POST['descricao'] ?? '');
    // Mantém o nome da imagem antiga caso seja uma edição e nenhuma foto nova seja enviada
    $imagem = $_POST['imagem_atual'] ?? null;

    // Validação obrigatória no lado do servidor (não confia apenas no 'required' do HTML)
    if ($nome === '' || $cat <= 0 || !is_numeric($preco) || $preco < 0) {
        $erro = "Preencha nome, categoria e um preço válido!";
    } else {
        // Upload de arquivo de imagem (caso o usuário tenha selecionado uma foto)
        if (!empty($_FILES['imagem']['name'])) {
            $ext = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));
            
            // Lista branca (whitelist) de extensões permitidas por segurança
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                // Gera um nome único (uniqid) para evitar sobrescrever fotos com o mesmo nome
                $novoNome = uniqid() . "." . $ext;
                if (move_uploaded_file($_FILES['imagem']['tmp_name'], "uploads/" . $novoNome)) {
                    $imagem = $novoNome;
                }
            } else {
                $erro = "Formato inválido! Use JPG, PNG ou WEBP.";
            }
        }

        // Se não houve nenhum erro de validação ou upload, monta o objeto Produto e salva
        if ($erro === '') {
            $p = new Produto();
            // Se vier um 'id' oculto, o ProdutoDAO fará UPDATE; se vier null, fará INSERT
            $p->id = !empty($_POST['id']) ? (int)$_POST['id'] : null;
            // htmlspecialchars previne ataques XSS ao exibir textos depois na tela
            $p->nome = htmlspecialchars($nome);
            $p->categoria_id = $cat;
            $p->preco = (float)$preco;
            $p->descricao = htmlspecialchars($desc);
            $p->imagem = $imagem;

            $dao->salvar($p);
            $msg = "Produto salvo com sucesso!";
        }
    }
}

// Se clicou em "Editar" na tabela, busca os dados atuais do produto para preencher o formulário
$editar = isset($_GET['editar']) ? $dao->buscarPorId((int)$_GET['editar']) : null;

// Captura os parâmetros da barra de pesquisa e do filtro de categoria (se houver)
$busca = $_GET['busca'] ?? '';
$catFiltro = $_GET['cat'] ?? '';

// Busca todas as categorias para os <select> e todos os produtos (3º parâmetro = false inclui inativos)
$categorias = $dao->listarCategorias();
$produtos = $dao->listar($busca, $catFiltro, false);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Painel Admin - Recanto do Guerreiro</title>
    <link rel="stylesheet" href="src/style.css">
</head>
<body>
    <header class="hero" style="padding:20px;">
        <h1>🔥 Gerenciar Cardápio</h1>
        <p>Olá, <?= $_SESSION['admin'] ?> | <a href="index.php" style="color:#ffcc00;">Ver Site</a> | <a href="logout.php" style="color:#ff9999;">Sair</a></p>
    </header>

    <main class="container" style="margin-top:25px;">
        <?php if ($msg): ?><p style="background:#14532d; padding:12px; border-radius:8px; margin-bottom:15px;"><?= $msg ?></p><?php endif; ?>
        <?php if ($erro): ?><p style="background:#7f1d1d; padding:12px; border-radius:8px; margin-bottom:15px;"><?= $erro ?></p><?php endif; ?>

    
        <div class="bloco-dados" style="margin-bottom:25px;">
            <h2><?= $editar ? 'Editar Produto' : 'Novo Produto' ?></h2>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $editar['id'] ?? '' ?>">
                <input type="hidden" name="imagem_atual" value="<?= $editar['imagem'] ?? '' ?>">

                <input type="text" name="nome" placeholder="Nome do produto *" value="<?= $editar['nome'] ?? '' ?>" required>

                <select name="categoria_id" required>
                    <option value="">Selecione a Categoria *</option>
                    <?php foreach ($categorias as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= ($editar['categoria_id'] ?? '') == $c['id'] ? 'selected' : '' ?>>
                            <?= $c['nome'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <input type="text" name="preco" placeholder="Preço (Ex: 10.00) *" value="<?= $editar['preco'] ?? '' ?>" required>
                <input type="text" name="descricao" placeholder="Descrição curta" value="<?= $editar['descricao'] ?? '' ?>">
                
                <label style="display:block; margin-bottom:6px; font-size:0.9rem; color:#ccc;">Foto do produto (opcional):</label>
                <input type="file" name="imagem" accept="image/*" style="margin-bottom:15px;">

                <button type="submit" class="whatsapp" style="background:#ff6600;">Salvar Produto</button>
                <?php if ($editar): ?>
                    <a href="admin.php" style="display:block; text-align:center; margin-top:10px; color:#aaa;">Cancelar edição</a>
                <?php endif; ?>
            </form>
        </div>

        <form method="GET" style="display:flex; gap:10px; margin-bottom:20px;">
            <input type="text" name="busca" placeholder="Buscar produto..." value="<?= htmlspecialchars($busca) ?>" style="margin:0;">
            <select name="cat" style="margin:0; max-width:220px;">
                <option value="">Todas categorias</option>
                <?php foreach ($categorias as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= $catFiltro == $c['id'] ? 'selected' : '' ?>><?= $c['nome'] ?></option>
                <?php endforeach; ?>
            </select>
            <button type="submit" style="padding:0 20px; background:#ff6600; color:white; border:none; border-radius:8px; cursor:pointer;">Filtrar</button>
        </form>

        <div class="bloco-pedido" style="overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse; text-align:left;">
                <thead>
                    <tr style="border-bottom:1px solid #333; color:#ffaa44;">
                        <th style="padding:10px;">Foto</th>
                        <th style="padding:10px;">Nome</th>
                        <th style="padding:10px;">Categoria</th>
                        <th style="padding:10px;">Preço</th>
                        <th style="padding:10px;">Status</th>
                        <th style="padding:10px;">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Percorre cada produto retornado pelo ProdutoDAO->listar() -->
                    <?php foreach ($produtos as $prod): ?>
                    <tr style="border-bottom:1px solid #262626;">
                        <td style="padding:10px;">
                            <?php if ($prod['imagem']): ?>
                                <img src="uploads/<?= $prod['imagem'] ?>" style="width:45px; height:45px; object-fit:cover; border-radius:6px;">
                            <?php else: ?>
                                <span style="color:#666;">Sem foto</span>
                            <?php endif; ?>
                        </td>
                        <td style="padding:10px;"><?= $prod['nome'] ?></td>
                        <!-- 'categoria_nome' vem do INNER JOIN feito no ProdutoDAO -->
                        <td style="padding:10px;"><?= $prod['categoria_nome'] ?></td>
                        <td style="padding:10px;">R$ <?= number_format($prod['preco'], 2, ',', '.') ?></td>
                        <td style="padding:10px;">
                            <?= $prod['ativo'] ? '<span style="color:#4ade80;">Ativo</span>' : '<span style="color:#f87171;">Inativo</span>' ?>
                        </td>
                        <td style="padding:10px; white-space:nowrap;">
                            <!-- Links de ação passando o ID do produto via URL -->
                            <a href="admin.php?editar=<?= $prod['id'] ?>" style="color:#60a5fa; margin-right:8px;">Editar</a>
                            <a href="admin.php?status=<?= $prod['id'] ?>" style="color:#facc15; margin-right:8px;">
                                <?= $prod['ativo'] ? 'Inativar' : 'Ativar' ?>
                            </a>
                            <a href="admin.php?excluir=<?= $prod['id'] ?>" onclick="return confirm('Excluir este item?')" style="color:#f87171;">Excluir</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>
</body>
</html>