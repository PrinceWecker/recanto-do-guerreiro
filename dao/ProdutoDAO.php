<?php
/**
 * dao/ProdutoDAO.php
 * ---------------------------------------------------------------------------
 * DAO = Data Access Object (Objeto de Acesso a Dados).
 *
 * Esta classe concentra todo o SQL relacionado a produtos e categorias.
 * As páginas do sistema não escrevem SQL: elas chamam métodos como listar(),
 * buscarPorId() e salvar(). Isso mantém a regra de persistência em um só lugar.
 */

// Carrega o arquivo de conexão uma única vez para ter acesso à função conectar().
require_once __DIR__ . '/../conexao.php';

// Declara a classe que fará o acesso aos dados dos produtos.
class ProdutoDAO {
    // Guarda o objeto PDO que será usado em todas as consultas desta classe.
    private $pdo;

    // O construtor é executado automaticamente quando alguém faz "new ProdutoDAO()".
    public function __construct() {
        // Abre a conexão com o PostgreSQL e guarda o PDO na propriedade $pdo.
        $this->pdo = conectar();
    }

    /**
     * Busca todas as categorias cadastradas.
     * Usado para montar os filtros do site e o select do formulário do admin.
     */
    public function listarCategorias() {
        // Executa uma consulta simples, sem parâmetros vindos do usuário.
        $stmt = $this->pdo->query("SELECT * FROM categorias ORDER BY id");

        // Devolve todas as linhas como um array associativo.
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Lista produtos com filtros opcionais.
     *
     * @param string $busca     Texto para procurar no nome do produto.
     * @param string $categoria ID da categoria para filtrar.
     * @param bool   $soAtivos  Se true, mostra apenas produtos ativos.
     */
    public function listar($busca = '', $categoria = '', $soAtivos = false) {
        // Monta a parte fixa da consulta:
        // - p.* traz todos os campos do produto;
        // - c.nome e c.slug trazem dados da categoria com apelidos (aliases);
        // - o JOIN liga cada produto à sua categoria pelo categoria_id;
        // - WHERE 1=1 é uma condição neutra que facilita acrescentar "AND" depois.
        $sql = "SELECT p.*, c.nome AS categoria_nome, c.slug AS categoria_slug 
                FROM produtos p 
                JOIN categorias c ON p.categoria_id = c.id 
                WHERE 1=1";

        // Se a chamada pediu somente ativos, acrescenta a condição booleana.
        if ($soAtivos) {
            $sql .= " AND p.ativo = TRUE";
        }

        // Se veio um texto de busca, acrescenta a condição com um placeholder.
        // ILIKE é o LIKE do PostgreSQL que ignora maiúsculas/minúsculas.
        if ($busca != '') {
            $sql .= " AND p.nome ILIKE :busca";
        }

        // Se veio uma categoria, acrescenta a condição pelo ID da categoria.
        if ($categoria != '') {
            $sql .= " AND p.categoria_id = :categoria";
        }

        // Ordena primeiro pelo ID da categoria e depois pelo nome do produto.
        $sql .= " ORDER BY c.id, p.nome";

        // Prepara a consulta. Os valores reais serão ligados depois, com segurança.
        $stmt = $this->pdo->prepare($sql);

        // Liga o texto de busca ao placeholder, colocando os curingas % ao redor.
        if ($busca != '') {
            $stmt->bindValue(':busca', "%$busca%");
        }

        // Liga o ID da categoria ao placeholder correspondente.
        if ($categoria != '') {
            $stmt->bindValue(':categoria', $categoria);
        }

        // Executa a consulta já com os valores ligados.
        $stmt->execute();

        // Devolve todos os produtos encontrados como array associativo.
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Busca um único produto pelo seu ID.
     * Usado quando o administrador clica em "Editar".
     */
    public function buscarPorId($id) {
        // Prepara a consulta com um placeholder para evitar SQL injection.
        $stmt = $this->pdo->prepare("SELECT * FROM produtos WHERE id = :id");

        // Liga o ID recebido ao placeholder.
        $stmt->bindValue(':id', $id);

        // Executa a consulta.
        $stmt->execute();

        // Retorna uma única linha (array associativo) ou false se não encontrar.
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Salva um produto: faz INSERT se for novo ou UPDATE se já tiver ID.
     *
     * @param Produto $p Objeto com os dados já validados pelo controller.
     */
    public function salvar(Produto $p) {
        // Se o objeto já tem ID, significa que o produto já existe: atualiza.
        if ($p->id) {
            // Atualiza todos os campos editáveis do produto.
            $sql = "UPDATE produtos SET categoria_id=:cat, nome=:nome, descricao=:desc, preco=:preco, imagem=:img WHERE id=:id";

            // Prepara o UPDATE.
            $stmt = $this->pdo->prepare($sql);

            // Liga o ID do produto que será atualizado.
            $stmt->bindValue(':id', $p->id);
        } else {
            // Se não tem ID, é um produto novo: faz INSERT.
            // O campo ativo não é enviado e assume o valor padrão do banco (TRUE).
            $sql = "INSERT INTO produtos (categoria_id, nome, descricao, preco, imagem) VALUES (:cat, :nome, :desc, :preco, :img)";

            // Prepara o INSERT.
            $stmt = $this->pdo->prepare($sql);
        }

        // Liga a categoria do produto ao placeholder :cat.
        $stmt->bindValue(':cat', $p->categoria_id);

        // Liga o nome do produto ao placeholder :nome.
        $stmt->bindValue(':nome', $p->nome);

        // Liga a descrição do produto ao placeholder :desc.
        $stmt->bindValue(':desc', $p->descricao);

        // Liga o preço do produto ao placeholder :preco.
        $stmt->bindValue(':preco', $p->preco);

        // Liga o nome do arquivo de imagem ao placeholder :img.
        $stmt->bindValue(':img', $p->imagem);

        // Executa a consulta e devolve true em caso de sucesso ou false em caso de erro.
        return $stmt->execute();
    }

    /**
     * Inverte o status do produto: ativo vira inativo e inativo vira ativo.
     * O próprio banco faz a inversão, sem precisar ler o valor antes.
     */
    public function mudarStatus($id) {
        // NOT ativo transforma TRUE em FALSE e FALSE em TRUE.
        $stmt = $this->pdo->prepare("UPDATE produtos SET ativo = NOT ativo WHERE id = :id");

        // Liga o ID do produto que terá o status alterado.
        $stmt->bindValue(':id', $id);

        // Executa o UPDATE e devolve o resultado da operação.
        return $stmt->execute();
    }

    /**
     * Exclui fisicamente um produto do banco.
     */
    public function excluir($id) {
        // Prepara o DELETE com placeholder para evitar SQL injection.
        $stmt = $this->pdo->prepare("DELETE FROM produtos WHERE id = :id");

        // Liga o ID do produto que será excluído.
        $stmt->bindValue(':id', $id);

        // Executa o DELETE e devolve o resultado da operação.
        return $stmt->execute();
    }
}
