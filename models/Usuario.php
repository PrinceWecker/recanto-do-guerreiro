<?php
/**
 * models/Usuario.php
 * ---------------------------------------------------------------------------
 * Representa um usuário do sistema (o administrador do cardápio).
 *
 * Assim como Produto, é um Model/DTO: só carrega os dados. A consulta ao
 * banco é feita pelo UsuarioDAO e a autenticação é controlada pelo login.php.
 */

// Declara a classe que representa a entidade Usuario.
class Usuario {
    // Identificador único do usuário no banco (chave primária).
    public $id;

    // Nome exibido na área administrativa.
    public $nome;

    // E-mail usado para identificar o usuário no login.
    public $email;

    // Hash da senha. Nunca deve ser armazenada a senha em texto puro.
    public $senha;
}