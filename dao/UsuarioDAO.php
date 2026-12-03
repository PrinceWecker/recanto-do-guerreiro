<?php
require_once __DIR__ . '/../conexao.php';

class UsuarioDAO {
    private $pdo;

    public function __construct() {
        $this->pdo = conectar();
    }

    public function buscarPorEmail($email) {
        $sql = "SELECT * FROM usuarios WHERE email = :email";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':email', $email);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}