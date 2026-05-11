-- Cria banco de dados
CREATE DATABASE IF NOT EXISTS estoque_marmita;
USE estoque_marmita;

-- Tabela de usuários para login
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL
);

-- Tabela de marmitas (estoque)
CREATE TABLE IF NOT EXISTS marmitas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sabor VARCHAR(100) NOT NULL,
    quantidade INT NOT NULL DEFAULT 0
);