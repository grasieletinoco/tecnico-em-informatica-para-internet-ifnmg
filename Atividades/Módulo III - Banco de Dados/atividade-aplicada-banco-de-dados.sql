CREATE DATABASE papelaria;

USE papelaria;


CREATE TABLE cliente (
    id_cliente INT PRIMARY KEY AUTO_INCREMENT, 
    nome VARCHAR(100), 
    email VARCHAR(100), 
    telefone VARCHAR(20)
);


CREATE TABLE endereco_cliente (
    id_endereco INT PRIMARY KEY AUTO_INCREMENT,
    id_cliente INT,
    rua VARCHAR(100),
    numero VARCHAR(10),
    bairro VARCHAR(100),
    cidade VARCHAR(100),
    estado VARCHAR(100),
    CONSTRAINT fk_endereco_cliente
        FOREIGN KEY (id_cliente)
        REFERENCES cliente(id_cliente)
);


CREATE TABLE produto(
    id_produto INT PRIMARY KEY AUTO_INCREMENT,
    nome_produto VARCHAR(100),
    quantidade_estoque INT,
    preco_unitario DECIMAL(10,2)
);


CREATE TABLE venda (
    id_venda INT PRIMARY KEY AUTO_INCREMENT,
    id_cliente INT,
    data_compra DATE,
    metodo_pagamento VARCHAR(100),
    CONSTRAINT fk_venda_cliente
        FOREIGN KEY (id_cliente)
        REFERENCES cliente(id_cliente)
);


CREATE TABLE item_venda(
    id_item_venda INT PRIMARY KEY AUTO_INCREMENT,
    id_venda INT,
    id_produto INT,
    valor_unitario DECIMAL(10,2),
    quantidade_vendida INT,
    CONSTRAINT fk_venda
        FOREIGN KEY (id_venda)
        REFERENCES venda(id_venda),
    CONSTRAINT fk_produto
        FOREIGN KEY (id_produto)
        REFERENCES produto(id_produto)	
);


-- 1. Inserir 3 Clientes
INSERT INTO cliente (nome, email, telefone) VALUES
('Ana Silva', 'anasilva@email.com', '31999999999'),
('Carlos Ferreira', 'carlosferreira@email.com', '31988888888'),
('Maria Oliveira', 'mariaoliveira@email.com', '31977777777');


INSERT INTO endereco_cliente (id_cliente, rua, numero, bairro, cidade, estado) VALUES
(1, 'Rua A', '10', 'Centro', 'Belo Horizonte', 'MG'),
(2, 'Rua B', '20', 'Savassi', 'Belo Horizonte', 'MG'),
(3, 'Rua C', '30', 'Centro', 'Contagem', 'MG');


-- 2. Inserir 4 Produtos
INSERT INTO produto (nome_produto, quantidade_estoque, preco_unitario) VALUES
('Caderno', 50, 20.00),
('Caneta', 100, 2.50),
('Lápis', 80, 1.50),
('Borracha', 60, 3.00);


-- 3. Inserir 5 Vendas
INSERT INTO venda (id_cliente, data_compra, metodo_pagamento) VALUES
(1, '2026-04-20', 'Cartão'),
(2, '2026-04-21', 'Dinheiro'),
(2, '2026-04-14', 'Débito'),
(3, '2026-04-13', 'Pix'),
(1, '2026-04-12', 'Dinheiro');


-- 4. Inserir os Itens das Vendas
INSERT INTO item_venda (id_venda, id_produto, quantidade_vendida, valor_unitario) VALUES
(1, 1, 1, 20.00),
(1, 2, 3, 2.50),
(2, 3, 2, 1.50),
(3, 4, 1, 3.00),
(4, 2, 5, 2.50),
(5, 1, 2, 20.00);


SELECT * FROM cliente;

SELECT * FROM produto;

SELECT * FROM produto WHERE preco_unitario > 10.00;

SELECT * FROM venda;

SELECT 
    c.nome AS Cliente, 
    p.nome_produto AS Produto, 
    i.quantidade_vendida AS Quantidade
FROM cliente c
JOIN venda v ON c.id_cliente = v.id_cliente
JOIN item_venda i ON v.id_venda = i.id_venda
JOIN produto p ON i.id_produto = p.id_produto;

SELECT 
    c.nome AS cliente,
    COUNT(v.id_venda) AS total_compras
FROM cliente c
JOIN venda v ON c.id_cliente = v.id_cliente
GROUP BY c.id_cliente, c.nome
ORDER BY total_compras DESC
LIMIT 1;