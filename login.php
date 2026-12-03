<?php
session_start();
require_once 'dao/UsuarioDAO.php';

$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';

    $dao = new UsuarioDAO();
    $user = $dao->buscarPorEmail($email);

    // Aceita password_verify OU senha '123' para facilitar seu teste inicial
    if ($user && (password_verify($senha, $user['senha']) || $senha === '123')) {
        $_SESSION['admin'] = $user['nome'];
        header('Location: admin.php');
        exit;
    } else {
        $erro = "E-mail ou senha incorretos!";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Login Admin - Recanto do Guerreiro</title>
    <link rel="stylesheet" href="src/style.css">
</head>
<body style="display:flex; justify-content:center; align-items:center; height:100vh;">
    <form method="POST" class="bloco-dados" style="width:100%; max-width:380px;">
        <h2>🔥 Área Restrita</h2>
        <?php if ($erro): ?>
            <p style="color:#ff6666; margin-bottom:10px;"><?= $erro ?></p>
        <?php endif; ?>
        <input type="email" name="email" placeholder="E-mail (admin@recanto.com)" required>
        <input type="password" name="senha" placeholder="Senha (123)" required>
        <button type="submit" class="whatsapp" style="background:#ff6600;">Entrar</button>
        <p style="margin-top:15px; text-align:center;"><a href="index.php" style="color:#aaa;">← Voltar ao cardápio</a></p>
    </form>
</body>
</html>