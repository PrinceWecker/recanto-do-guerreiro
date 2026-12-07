<?php
/**
 * DAO	O lugar onde o SQL fica e como os dados são salvos/buscados	A portabilidade total do SQL
 * DAO evita que index.php, admin.php e login.php escrevam SQL diretamente
 * 
 * dao/UsuarioDAO.php
 * ---------------------------------------------------------------------------
 * DAO responsável pelo acesso à tabela de usuários.
 *
 * Neste projeto ele tem apenas a consulta necessária para o login: localizar
 * um usuário pelo e-mail. O hash da senha é conferido depois, no login.php,
 * com a função password_verify().
 */

// Carrega a conexão uma única vez para usar a função conectar().
require_once _DIR_ . '/../conexao.php';

// Declara a classe de acesso aos dados de usuários.
class UsuarioDAO {
    // Guarda o objeto PDO usado para executar a consulta.
    private $pdo;

    // Executado automaticamente ao criar "new UsuarioDAO()".
    public function __construct() {
        // Abre a conexão com o PostgreSQL e guarda o PDO.
        $this->pdo = conectar();
    }

    /**
     * Busca um usuário pelo e-mail.
     * Retorna um array associativo com os dados ou false se não encontrar.
     */
    public function buscarPorEmail($email) {
        // Prepara a consulta usando um placeholder para evitar SQL injection.
        $sql = "SELECT * FROM usuarios WHERE email = :email";

        // Prepara o SQL no PDO.
        $stmt = $this->pdo->prepare($sql);

        // Liga o e-mail recebido ao placeholder :email.
        $stmt->bindValue(':email', $email);

        // Executa a consulta.
        $stmt->execute();

        // Retorna uma única linha (o usuário) ou false caso o e-mail não exista.
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}