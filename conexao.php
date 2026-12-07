<?php
/**
 * conexao.php
 * ---------------------------------------------------------------------------
 * Este arquivo é o ponto único de conexão do sistema com o PostgreSQL.
 *
 * Ele não executa consultas e não conhece as regras do cardápio: sua única
 * responsabilidade é montar a configuração, criar um objeto PDO e devolvê-lo
 * para quem chamou (normalmente os DAOs).
 *
 * Vantagem: se o banco mudar de endereço, usuário ou senha, alteramos apenas
 * as variáveis de ambiente ou este arquivo, sem mexer nas telas do sistema.
 */

// Declara a função que será chamada pelos DAOs no construtor de cada classe.
function conectar() {
    // Lê o host do banco. Se a variável DB_HOST não existir, usa "localhost".
    $host = getenv('DB_HOST') ?: "localhost";
    
    $port = getenv('DB_PORT') ?: "5432";
    
    $banco = getenv('DB_NAME') ?: "Aula";
    
    $usuario = getenv('DB_USER') ?: "postgres";
    
    $senha = getenv('DB_PASS') ?: "SUA_SENHA_LOCAL_AQUI";

    // O bloco try/catch captura erros de conexão para tratar a falha.
    try {
        // Monta o DSN, que descreve o driver e os dados da conexão.
        // O driver "pgsql" indica que o banco é PostgreSQL.
        // Se o host não for local, acrescenta sslmode=require para exigir conexão SSL.
        $dsn = "pgsql:host=$host;port=$port;dbname=$banco" . ($host !== "localhost" ? ";sslmode=require" : "");

        // Cria o objeto PDO. O PDO oferece uma interface única para acessar diferentes bancos, desde que o driver correspondente esteja instalado
        $pdo = new PDO($dsn, $usuario, $senha);

        // Configura o PDO para lançar exceções em caso de erro de SQL.
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Devolve o PDO pronto para ser usado pelo DAO que chamou a função.
        return $pdo;
    } catch (PDOException $e) {
        // Se a conexão falhar, encerra a execução e mostra a mensagem do erro.
        die("Erro na conexão: " . $e->getMessage());
    }
}