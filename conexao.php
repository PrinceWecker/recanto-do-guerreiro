<?php
function conectar() {
    $host = "localhost";
    $banco = "recanto_guerreiro";
    $usuario = "postgres";
    $senha = "postgres"; // Coloque a senha do seu PostgreSQL

    try {
        $pdo = new PDO("pgsql:host=$host;dbname=$banco", $usuario, $senha);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch (PDOException $e) {
        die("Erro na conexão: " . $e->getMessage());
    }
}