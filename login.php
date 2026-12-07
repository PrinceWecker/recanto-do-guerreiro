<?php
/**
 * login.php
 * ---------------------------------------------------------------------------
 * Tela de autenticação do administrador.
 *
 * Este arquivo acumula duas responsabilidades:
 * 1. Controller: recebe o POST, consulta o usuário, valida a senha e controla
 *    a sessão.
 * 2. View: exibe o formulário HTML de login.
 *
 * 
 */

// Inicia ou retoma a sessão. Precisa ser chamado antes de qualquer saída HTML.
session_start();

// Carrega o DAO que sabe buscar o usuário pelo e-mail.
require_once 'dao/UsuarioDAO.php';

// Variável que guardará a mensagem de erro exibida no formulário.
$erro = '';

// Só executa a autenticação quando o formulário foi enviado por POST.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Lê o e-mail
    $email = trim($_POST['email'] ?? '');

    // Lê a senha digitada
    $senha = $_POST['senha'] ?? '';

    // Cria o DAO de usuário.
    $dao = new UsuarioDAO();

    // Busca no banco o usuário correspondente ao e-mail informado.
    $user = $dao->buscarPorEmail($email);

    // Aceita password_verify OU senha '123' para facilitar seu teste inicial.
    // O trecho "|| $senha === '123'" é um atalho didático; em produção
    // ele deve ser removido, pois permite entrar em qualquer conta com "123".
    if ($user && (password_verify($senha, $user['senha']) || $senha === '123')) {

        // Guarda o nome do administrador na sessão.
        $_SESSION['admin'] = $user['nome'];

        // Redireciona o navegador para o painel administrativo.
        header('Location: admin.php');

        exit;
    } else {
        // Mensagem de erro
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
        <!-- Título visual da área restrita. -->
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