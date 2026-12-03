DROP TABLE IF EXISTS produtos;
DROP TABLE IF EXISTS categorias;
DROP TABLE IF EXISTS usuarios;

-- 1. Tabela de Usuários (Login)
CREATE TABLE usuarios (
    id SERIAL PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL
);

-- 2. Tabela de Categorias
CREATE TABLE categorias (
    id SERIAL PRIMARY KEY,
    nome VARCHAR(50) NOT NULL,
    slug VARCHAR(50) NOT NULL
);

-- 3. Tabela de Produtos (Relacionada com categorias)
CREATE TABLE produtos (
    id SERIAL PRIMARY KEY,
    categoria_id INT NOT NULL REFERENCES categorias(id),
    nome VARCHAR(100) NOT NULL,
    descricao TEXT,
    preco NUMERIC(10, 2) NOT NULL,s
    imagem VARCHAR(255),
    ativo BOOLEAN DEFAULT TRUE
);

-- Admin padrão: admin@recanto.com | Senha: 123
INSERT INTO usuarios (nome, email, senha) VALUES (
    'Dono Recanto',
    'admin@recanto.com',
    '$2y$10$8K1p/a0dL1LXMIgoEDFrwOfMQs7b4hM3H7tK2l1X3yG9Z6a5b4c3d'
);
-- (Nota: no login.php abaixo deixei um fallback simples ou você gera com password_hash)

-- Categorias
INSERT INTO categorias (id, nome, slug) VALUES
(1, 'Espetinhos', 'espetos'),
(2, 'Jantinha', 'jantinha'),
(3, 'Porções e Adicionais', 'acompanhamentos'),
(4, 'Refrigerantes e Sucos', 'bebidas'),
(5, 'Cervejas', 'cervejas');

SELECT setval('categorias_id_seq', 5);

-- Produtos principais do cardápio
INSERT INTO produtos (categoria_id, nome, descricao, preco, ativo) VALUES
(1, 'Contra Filé', 'Espetinho na brasa.', 10.00, TRUE),
(1, 'Kafta', 'Espetinho temperado na brasa.', 10.00, TRUE),
(1, 'Frango e Bacon', 'Cubos de frango com bacon.', 10.00, TRUE),
(1, 'Linguiça com Pimenta', 'Linguiça apimentada.', 10.00, TRUE),
(1, 'Linguiça sem Pimenta', 'Linguiça tradicional.', 10.00, TRUE),
(1, 'Coração', 'Coração de frango temperado.', 10.00, TRUE),
(1, 'Queijo Provolone', 'Provolone derretido.', 10.00, TRUE),
(1, 'Queijo Coalho', 'Coalho dourado na brasa.', 10.00, TRUE),
(1, 'Cupim', 'Cupim macio na brasa.', 10.00, TRUE),
(1, 'Picanha', 'Espetinho nobre de picanha.', 15.00, TRUE),
(1, 'Peixe', 'Filé de peixe assado.', 12.00, TRUE),
(1, 'Picanha Montada', 'Picanha montada.', 10.00, TRUE),
(1, 'Pelota com Bacon', 'Almôndega com bacon.', 12.00, TRUE),
(2, 'Jantinha Completa', 'Arroz, tropeiro, mandioca, vinagrete + 1 espeto de R$ 10 incluso.', 22.00, TRUE),
(3, 'Adicional de Arroz', 'Porção extra.', 7.00, TRUE),
(3, 'Adicional de Feijão Tropeiro', 'Porção extra.', 9.00, TRUE),
(3, 'Adicional de Vinagrete', 'Porção extra.', 7.00, TRUE),
(3, 'Batata Frita', 'Porção crocante.', 20.00, FALSE),
(4, 'Coca-Cola 2 Litros', 'Garrafa 2L.', 14.00, TRUE),
(4, 'Coca-Cola 1 Litro e Meio', 'Garrafa 1,5L.', 12.00, TRUE),
(4, 'Coca-Cola 600ml', 'Garrafa 600ml.', 8.00, TRUE),
(4, 'Refrigerante Lata', 'Lata 350ml.', 5.00, TRUE),
(4, 'Guaraná 600ml', 'Garrafa 600ml.', 8.00, TRUE),
(4, 'Suco de 1 Litro', 'Caixa 1L.', 10.00, TRUE),
(4, 'Água sem Gás', 'Garrafa 500ml.', 3.00, TRUE),
(5, 'Skol 600ml', 'Garrafa 600ml.', 12.00, TRUE),
(5, 'Brahma 600ml', 'Garrafa 600ml.', 12.00, TRUE),
(5, 'Heineken 600ml', 'Garrafa 600ml.', 16.00, TRUE),
(5, 'Heineken Long Neck', '330ml.', 9.00, TRUE),
(5, 'Corona Long Neck', '330ml.', 9.00, TRUE);