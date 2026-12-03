<?php
require_once __DIR__ . '/../conexao.php';

class ProdutoDAO {
    private $pdo;

    public function __construct() {
        $this->pdo = conectar();
    }

    public function listarCategorias() {
        $stmt = $this->pdo->query("SELECT * FROM categorias ORDER BY id");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listar($busca = '', $categoria = '', $soAtivos = false) {
        $sql = "SELECT p.*, c.nome AS categoria_nome, c.slug AS categoria_slug 
                FROM produtos p 
                JOIN categorias c ON p.categoria_id = c.id 
                WHERE 1=1";

        if ($soAtivos) {
            $sql .= " AND p.ativo = TRUE";
        }
        if ($busca != '') {
            $sql .= " AND p.nome ILIKE :busca";
        }
        if ($categoria != '') {
            $sql .= " AND p.categoria_id = :categoria";
        }

        $sql .= " ORDER BY c.id, p.nome";
        $stmt = $this->pdo->prepare($sql);

        if ($busca != '') {
            $stmt->bindValue(':busca', "%$busca%");
        }
        if ($categoria != '') {
            $stmt->bindValue(':categoria', $categoria);
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarPorId($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM produtos WHERE id = :id");
        $stmt->bindValue(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function salvar(Produto $p) {
        if ($p->id) {
            $sql = "UPDATE produtos SET categoria_id=:cat, nome=:nome, descricao=:desc, preco=:preco, imagem=:img WHERE id=:id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':id', $p->id);
        } else {
            $sql = "INSERT INTO produtos (categoria_id, nome, descricao, preco, imagem) VALUES (:cat, :nome, :desc, :preco, :img)";
            $stmt = $this->pdo->prepare($sql);
        }

        $stmt->bindValue(':cat', $p->categoria_id);
        $stmt->bindValue(':nome', $p->nome);
        $stmt->bindValue(':desc', $p->descricao);
        $stmt->bindValue(':preco', $p->preco);
        $stmt->bindValue(':img', $p->imagem);
        return $stmt->execute();
    }

    public function mudarStatus($id) {
        $stmt = $this->pdo->prepare("UPDATE produtos SET ativo = NOT ativo WHERE id = :id");
        $stmt->bindValue(':id', $id);
        return $stmt->execute();
    }

    public function excluir($id) {
        $stmt = $this->pdo->prepare("DELETE FROM produtos WHERE id = :id");
        $stmt->bindValue(':id', $id);
        return $stmt->execute();
    }
}