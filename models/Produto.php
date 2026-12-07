<?php
/**
 * models/Produto.php
 * ---------------------------------------------------------------------------
 * Representa um produto do cardápio.
 *
 * Esta classe é um Model simples (também chamado de DTO): ela apenas guarda
 * os dados de um produto em memória. Quem sabe buscar e salvar no banco é o
 * ProdutoDAO; quem exibe é a View.
 */

// Declara a classe que representa a entidade Produto.
class Produto {
    // Identificador único do produto no banco (chave primária).
    public $id;

    public $categoria_id;

    public $nome;

    public $descricao;

    public $preco;

    public $imagem;

    public $ativo;
}