-- Execute este arquivo no banco petshop já existente (phpMyAdmin > SQL).
-- Amplia o perfil e cria estrutura de pedidos do e-commerce.
ALTER TABLE usuarios
  ADD COLUMN nome_completo VARCHAR(120) NULL,
  ADD COLUMN email VARCHAR(150) NULL,
  ADD COLUMN telefone VARCHAR(30) NULL,
  ADD COLUMN foto VARCHAR(255) NULL;

UPDATE usuarios SET nome_completo=usuario WHERE nome_completo IS NULL OR nome_completo='';

CREATE TABLE pedidos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  cliente_nome VARCHAR(120) NOT NULL,
  telefone VARCHAR(30) NOT NULL,
  endereco VARCHAR(255) NOT NULL,
  total DECIMAL(10,2) NOT NULL DEFAULT 0,
  status ENUM('pendente','confirmado','enviado','concluido','cancelado') NOT NULL DEFAULT 'pendente',
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE pedido_itens (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_pedido INT NOT NULL,
  id_produto INT NULL,
  nome_produto VARCHAR(120) NOT NULL,
  quantidade INT NOT NULL,
  valor_unitario DECIMAL(10,2) NOT NULL,
  subtotal DECIMAL(10,2) NOT NULL,
  CONSTRAINT fk_pedido_itens_pedido FOREIGN KEY (id_pedido) REFERENCES pedidos(id) ON DELETE CASCADE,
  CONSTRAINT fk_pedido_itens_produto FOREIGN KEY (id_produto) REFERENCES produtos(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
