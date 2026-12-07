<?php
/**
 * logout.php
 * ---------------------------------------------------------------------------
 * Encerra a sessão do administrador.
 *
 * Retoma a sessão atual, destrói os dados dela no servidor
 * e redireciona o navegador de volta para a tela de login.
 */

// Retoma a sessão atual para que ela possa ser destruída.
session_start();

// Apaga os dados da sessão no servidor 
session_destroy();

// Envia o navegador para a tela de login.
header('Location: login.php');
exit;