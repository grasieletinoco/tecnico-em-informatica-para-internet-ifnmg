CREATE DATABASE crud_pessoas;
USE crud_pessoas;

CREATE TABLE pessoas (
    cod_pessoa INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(200) NOT NULL,
    endereco VARCHAR(255) NOT NULL,
    telefone VARCHAR(20) NOT NULL,
    email VARCHAR(255) NOT NULL,
    data_nascimento DATE NOT NULL
);
