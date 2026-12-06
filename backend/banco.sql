
-- =====================================================
-- ORYON ERP - BANCO DE DADOS MULTIEMPRESA
-- MYSQL - INFINITYFREE
-- Executar em um banco vazio
-- =====================================================


-- =====================================================
-- 1. EMPRESAS
-- =====================================================

CREATE TABLE EMPRESAS (
    id_empresa INT AUTO_INCREMENT PRIMARY KEY,
    razao_social VARCHAR(150) NOT NULL,
    nome_empresa VARCHAR(150) NOT NULL,
    cnpj VARCHAR(18) NOT NULL UNIQUE,
    email VARCHAR(150) NOT NULL,
    telefone VARCHAR(20) NOT NULL,
    cep VARCHAR(9),
    cidade VARCHAR(100),
    data_criacao TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    regime_tributario VARCHAR(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- =====================================================
-- 2. USUARIOS
-- =====================================================

CREATE TABLE USUARIOS (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    id_empresa INT NOT NULL,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha_hash VARCHAR(255) NOT NULL,
    perfil VARCHAR(30) NOT NULL DEFAULT 'operador',
    data_criacao TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT chk_usuario_perfil
        CHECK (perfil IN ('administrador', 'operador')),

    CONSTRAINT fk_usuario_empresa
        FOREIGN KEY (id_empresa)
        REFERENCES EMPRESAS (id_empresa),

    CONSTRAINT uq_usuario_empresa
        UNIQUE (id_usuario, id_empresa)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- =====================================================
-- 3. CLIENTES
-- =====================================================

CREATE TABLE CLIENTES (
    id_cliente INT AUTO_INCREMENT PRIMARY KEY,
    id_empresa INT NOT NULL,
    nome VARCHAR(100) NOT NULL,
    telefone VARCHAR(20) NOT NULL,
    email VARCHAR(150) NOT NULL,
    endereco VARCHAR(255),
    cpf VARCHAR(14),

    CONSTRAINT fk_cliente_empresa
        FOREIGN KEY (id_empresa)
        REFERENCES EMPRESAS (id_empresa),

    CONSTRAINT uq_cliente_empresa
        UNIQUE (id_cliente, id_empresa),

    CONSTRAINT uq_cliente_cpf_empresa
        UNIQUE (id_empresa, cpf)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- =====================================================
-- 4. FORNECEDORES
-- =====================================================

CREATE TABLE FORNECEDORES (
    id_fornecedor INT AUTO_INCREMENT PRIMARY KEY,
    id_empresa INT NOT NULL,
    nome VARCHAR(100) NOT NULL,
    telefone VARCHAR(20) NOT NULL,
    email VARCHAR(150) NOT NULL,
    endereco VARCHAR(255),
    cnpj VARCHAR(18),

    CONSTRAINT fk_fornecedor_empresa
        FOREIGN KEY (id_empresa)
        REFERENCES EMPRESAS (id_empresa),

    CONSTRAINT uq_fornecedor_empresa
        UNIQUE (id_fornecedor, id_empresa),

    CONSTRAINT uq_fornecedor_cnpj_empresa
        UNIQUE (id_empresa, cnpj)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- =====================================================
-- 5. PRODUTOS
-- =====================================================

CREATE TABLE PRODUTOS (
    id_produto INT AUTO_INCREMENT PRIMARY KEY,
    id_empresa INT NOT NULL,
    nome VARCHAR(100) NOT NULL,
    descricao TEXT,
    preco_venda DECIMAL(10,2) NOT NULL,
    preco_custo DECIMAL(10,2) NOT NULL,
    estoque_atual INT NOT NULL DEFAULT 0,
    estoque_minimo INT NOT NULL DEFAULT 0,
    ativo TINYINT(1) NOT NULL DEFAULT 1,

    CONSTRAINT chk_produto_preco_venda
        CHECK (preco_venda >= 0),

    CONSTRAINT chk_produto_preco_custo
        CHECK (preco_custo >= 0),

    CONSTRAINT chk_produto_estoque
        CHECK (estoque_atual >= 0),

    CONSTRAINT chk_produto_estoque_minimo
        CHECK (estoque_minimo >= 0),

    CONSTRAINT fk_produto_empresa
        FOREIGN KEY (id_empresa)
        REFERENCES EMPRESAS (id_empresa),

    CONSTRAINT uq_produto_empresa
        UNIQUE (id_produto, id_empresa)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- =====================================================
-- 6. VENDAS
-- =====================================================

CREATE TABLE VENDAS (
    id_venda INT AUTO_INCREMENT PRIMARY KEY,
    id_empresa INT NOT NULL,
    id_cliente INT,
    id_usuario INT NOT NULL,
    data_venda TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    total DECIMAL(12,2) NOT NULL DEFAULT 0,
    status VARCHAR(20) NOT NULL DEFAULT 'concluida',

    CONSTRAINT chk_venda_total
        CHECK (total >= 0),

    CONSTRAINT fk_venda_empresa
        FOREIGN KEY (id_empresa)
        REFERENCES EMPRESAS (id_empresa),

    CONSTRAINT fk_venda_cliente
        FOREIGN KEY (id_cliente, id_empresa)
        REFERENCES CLIENTES (id_cliente, id_empresa),

    CONSTRAINT fk_venda_usuario
        FOREIGN KEY (id_usuario, id_empresa)
        REFERENCES USUARIOS (id_usuario, id_empresa),

    CONSTRAINT uq_venda_empresa
        UNIQUE (id_venda, id_empresa)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- =====================================================
-- 7. PRODUTOS DAS VENDAS
-- =====================================================

CREATE TABLE VENDAS_PRODUTOS (
    id_venda_produto INT AUTO_INCREMENT PRIMARY KEY,
    id_empresa INT NOT NULL,
    id_venda INT NOT NULL,
    id_produto INT NOT NULL,
    quantidade INT NOT NULL,
    preco_unitario DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(12,2) NOT NULL,

    CONSTRAINT chk_venda_produto_quantidade
        CHECK (quantidade > 0),

    CONSTRAINT chk_venda_produto_preco
        CHECK (preco_unitario >= 0),

    CONSTRAINT chk_venda_produto_subtotal
        CHECK (subtotal >= 0),

    CONSTRAINT fk_venda_produto_venda
        FOREIGN KEY (id_venda, id_empresa)
        REFERENCES VENDAS (id_venda, id_empresa),

    CONSTRAINT fk_venda_produto_produto
        FOREIGN KEY (id_produto, id_empresa)
        REFERENCES PRODUTOS (id_produto, id_empresa)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- =====================================================
-- 8. COMPRAS
-- =====================================================

CREATE TABLE COMPRAS (
    id_compra INT AUTO_INCREMENT PRIMARY KEY,
    id_empresa INT NOT NULL,
    id_fornecedor INT NOT NULL,
    id_usuario INT NOT NULL,
    data_compra TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    total DECIMAL(12,2) NOT NULL DEFAULT 0,
    status VARCHAR(20) NOT NULL DEFAULT 'concluida',

    CONSTRAINT chk_compra_total
        CHECK (total >= 0),

    CONSTRAINT fk_compra_empresa
        FOREIGN KEY (id_empresa)
        REFERENCES EMPRESAS (id_empresa),

    CONSTRAINT fk_compra_fornecedor
        FOREIGN KEY (id_fornecedor, id_empresa)
        REFERENCES FORNECEDORES (id_fornecedor, id_empresa),

    CONSTRAINT fk_compra_usuario
        FOREIGN KEY (id_usuario, id_empresa)
        REFERENCES USUARIOS (id_usuario, id_empresa),

    CONSTRAINT uq_compra_empresa
        UNIQUE (id_compra, id_empresa)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- =====================================================
-- 9. PRODUTOS DAS COMPRAS
-- =====================================================

CREATE TABLE COMPRAS_PRODUTOS (
    id_compra_produto INT AUTO_INCREMENT PRIMARY KEY,
    id_empresa INT NOT NULL,
    id_compra INT NOT NULL,
    id_produto INT NOT NULL,
    quantidade INT NOT NULL,
    preco_unitario DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(12,2) NOT NULL,

    CONSTRAINT chk_compra_produto_quantidade
        CHECK (quantidade > 0),

    CONSTRAINT chk_compra_produto_preco
        CHECK (preco_unitario >= 0),

    CONSTRAINT chk_compra_produto_subtotal
        CHECK (subtotal >= 0),

    CONSTRAINT fk_compra_produto_compra
        FOREIGN KEY (id_compra, id_empresa)
        REFERENCES COMPRAS (id_compra, id_empresa),

    CONSTRAINT fk_compra_produto_produto
        FOREIGN KEY (id_produto, id_empresa)
        REFERENCES PRODUTOS (id_produto, id_empresa)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- =====================================================
-- 10. DESPESAS
-- =====================================================

CREATE TABLE DESPESAS (
    id_despesa INT AUTO_INCREMENT PRIMARY KEY,
    id_empresa INT NOT NULL,
    id_usuario INT NOT NULL,
    descricao VARCHAR(255) NOT NULL,
    categoria VARCHAR(100) NOT NULL,
    valor DECIMAL(12,2) NOT NULL,
    data_despesa DATE NOT NULL,
    data_vencimento DATE,
    data_pagamento DATE,
    status VARCHAR(20) NOT NULL DEFAULT 'pendente',

    CONSTRAINT chk_despesa_valor
        CHECK (valor >= 0),

    CONSTRAINT fk_despesa_empresa
        FOREIGN KEY (id_empresa)
        REFERENCES EMPRESAS (id_empresa),

    CONSTRAINT fk_despesa_usuario
        FOREIGN KEY (id_usuario, id_empresa)
        REFERENCES USUARIOS (id_usuario, id_empresa)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- =====================================================
-- 11. CONFERÊNCIA DA ESTRUTURA
-- =====================================================

SHOW TABLES;

SHOW COLUMNS FROM VENDAS;
