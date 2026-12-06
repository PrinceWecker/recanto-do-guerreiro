<?php
function conectar() {
    $host = getenv('DB_HOST') ?: "localhost";
    $port = getenv('DB_PORT') ?: "5432";
    $banco = getenv('DB_NAME') ?: "Aula";
    $usuario = getenv('DB_USER') ?: "postgres";
    $senha = getenv('DB_PASS') ?: "SUA_SENHA_LOCAL_AQUI";

    try {
        $dsn = "pgsql:host=$host;port=$port;dbname=$banco" . ($host !== "localhost" ? ";sslmode=require" : "");
        $pdo = new PDO($dsn, $usuario, $senha);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch (PDOException $e) {
        die("Erro na conexão: " . $e->getMessage());
    }
}