CREATE DATABASE IF NOT EXISTS oryon_erp CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE oryon_erp;

CREATE TABLE usuarios (
  id_usuario INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  senha_hash VARCHAR(255) NOT NULL,
  perfil VARCHAR(50) DEFAULT 'usuario',
  data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE clientes (
  id_cliente INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(150) NOT NULL,
  email VARCHAR(150), telefone VARCHAR(20),
  endereco VARCHAR(255), cpf_cnpj VARCHAR(20),
  data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE fornecedores (
  id_fornecedor INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(150) NOT NULL,
  email VARCHAR(150), telefone VARCHAR(20),
  endereco VARCHAR(255), cnpj VARCHAR(20),
  data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE produtos (
  id_produto INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(150) NOT NULL, descricao TEXT,
  preco_venda DECIMAL(10,2) NOT NULL DEFAULT 0,
  preco_custo DECIMAL(10,2) NOT NULL DEFAULT 0,
  estoque_atual INT NOT NULL DEFAULT 0,
  estoque_minimo INT NOT NULL DEFAULT 0,
  data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE compras (
  id_compra INT AUTO_INCREMENT PRIMARY KEY,
  id_fornecedor INT NOT NULL, id_usuario INT NOT NULL,
  data_compra DATE NOT NULL, total DECIMAL(10,2) DEFAULT 0,
  status VARCHAR(50) DEFAULT 'concluida',
  FOREIGN KEY (id_fornecedor) REFERENCES fornecedores(id_fornecedor),
  FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario)
);

CREATE TABLE compras_produtos (
  id_compra_produto INT AUTO_INCREMENT PRIMARY KEY,
  id_compra INT NOT NULL, id_produto INT NOT NULL,
  quantidade INT NOT NULL, preco_unitario DECIMAL(10,2) NOT NULL,
  subtotal DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (id_compra) REFERENCES compras(id_compra) ON DELETE CASCADE,
  FOREIGN KEY (id_produto) REFERENCES produtos(id_produto)
);

CREATE TABLE vendas (
  id_venda INT AUTO_INCREMENT PRIMARY KEY,
  id_cliente INT NOT NULL, id_usuario INT NOT NULL,
  data_venda DATE NOT NULL, total DECIMAL(10,2) DEFAULT 0,
  status VARCHAR(50) DEFAULT 'concluida',
  FOREIGN KEY (id_cliente) REFERENCES clientes(id_cliente),
  FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario)
);

CREATE TABLE vendas_produtos (
  id_venda_produto INT AUTO_INCREMENT PRIMARY KEY,
  id_venda INT NOT NULL, id_produto INT NOT NULL,
  quantidade INT NOT NULL, preco_unitario DECIMAL(10,2) NOT NULL,
  subtotal DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (id_venda) REFERENCES vendas(id_venda) ON DELETE CASCADE,
  FOREIGN KEY (id_produto) REFERENCES produtos(id_produto)
);

CREATE TABLE despesas (
  id_despesa INT AUTO_INCREMENT PRIMARY KEY,
  id_usuario INT NOT NULL, descricao VARCHAR(255) NOT NULL,
  categoria VARCHAR(100), valor DECIMAL(10,2) NOT NULL,
  data_despesa DATE NOT NULL, data_vencimento DATE,
  status VARCHAR(50) DEFAULT 'pendente',
  FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario)
);

-- Usuário admin — senha literal: password
INSERT INTO usuarios (nome, email, senha_hash, perfil) VALUES
('Administrador','admin@oryon.com',
'$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','admin');