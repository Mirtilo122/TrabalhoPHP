CREATE DATABASE testdb;

USE testdb;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(50),
    senha VARCHAR(50),
    email VARCHAR(50)
);

INSERT INTO usuarios (nome, senha, email) VALUES
('Ghusthavo','1234','ghusthavo@email.com'),
('Bilbo','1234','bilbo@email.com'),
('Cleitin','1234','cleitin@email.com'),
('Cleber','1234','cleber@email.com'),
('Carlão','1234','carlao@email.com'),
('Ricardão','1234','ricardao@email.com'),
('Ana','1234','ana@email.com'),
('João','1234','joao@email.com');
