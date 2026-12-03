<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

require_once 'models/Produto.php';
require_once 'dao/ProdutoDAO.php';

$dao = new ProdutoDAO();
$msg = '';
$erro = '';

// Ações GET (Ativar/Inativar ou Excluir)
if (isset($_GET['status'])) {
    $dao->mudarStatus((int)$_GET['status']);
    header('Location: admin.php');
    exit;
}
if (isset($_GET['excluir'])) {
    $dao->excluir((int)$_GET['excluir']);
    header('Location: admin.php');
    exit;
}

// Ação POST (Cadastrar ou Editar)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $cat = (int)($_POST['categoria_id'] ?? 0);
    $preco = str_replace(',', '.', $_POST['preco'] ?? '');
    $desc = trim($_POST['descricao'] ?? '');
    $imagem = $_POST['imagem_atual'] ?? null;

    // Validação no servidor
    if ($nome === '' || $cat <= 0 || !is_numeric($preco) || $preco < 0) {
        $erro = "Preencha nome, categoria e um preço válido!";
    } else {
        // Upload de imagem (se enviada)
        if (!empty($_FILES['imagem']['name'])) {
            $ext = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));
            if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                $novoNome = uniqid() . "." . $ext;
                if (move_uploaded_file($_FILES['imagem']['tmp_name'], "uploads/" . $novoNome)) {
                    $imagem = $novoNome;
                }
            } else {
                $erro = "Formato inválido! Use JPG, PNG ou WEBP.";
            }
        }

        if ($erro === '') {
            $p = new Produto();
            $p->id = !empty($_POST['id']) ? (int)$_POST['id'] : null;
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

$editar = isset($_GET['editar']) ? $dao->buscarPorId((int)$_GET['editar']) : null;
$busca = $_GET['busca'] ?? '';
$catFiltro = $_GET['cat'] ?? '';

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

        <!-- Formulário Cadastro / Edição -->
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

        <!-- Busca e Filtro -->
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

        <!-- Tabela de Produtos -->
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
                        <td style="padding:10px;"><?= $prod['categoria_nome'] ?></td>
                        <td style="padding:10px;">R$ <?= number_format($prod['preco'], 2, ',', '.') ?></td>
                        <td style="padding:10px;">
                            <?= $prod['ativo'] ? '<span style="color:#4ade80;">Ativo</span>' : '<span style="color:#f87171;">Inativo</span>' ?>
                        </td>
                        <td style="padding:10px; white-space:nowrap;">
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