-- ==========================================
-- BANCO DE DADOS
-- ==========================================
CREATE DATABASE IF NOT EXISTS ecoconecta
DEFAULT CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE ecoconecta;

-- ==========================================
-- TABELA: USUÁRIOS
-- ==========================================
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome_usuario VARCHAR(100) NOT NULL,
    data_nascimento DATE NOT NULL,
    genero ENUM('Masculino','Feminino','Outro') NOT NULL,
    nome_materno VARCHAR(100) NOT NULL,

    cpf VARCHAR(14) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,

    telefone VARCHAR(20),
    telefone_fixo VARCHAR(20),

    cep VARCHAR(9) NOT NULL,
    cidade VARCHAR(100) NOT NULL,
    bairro VARCHAR(100) NOT NULL,
    rua VARCHAR(100) NOT NULL,
    numero VARCHAR(10),
    complemento VARCHAR(50),
    uf CHAR(2) NOT NULL,
    estado VARCHAR(50) NOT NULL,

    login VARCHAR(50) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL,

    reset_senha VARCHAR(255),

    perfil ENUM('admin','cliente') NOT NULL DEFAULT 'cliente',

    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ultimo_login DATETIME,

    two_fa_code CHAR(6),
    two_fa_expiry DATETIME
) ENGINE=InnoDB
CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- TABELA: ORÇAMENTOS
-- ==========================================
CREATE TABLE IF NOT EXISTS orcamento (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NULL,

    tipo ENUM('coleta','servico') NOT NULL DEFAULT 'coleta',

    nome VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL,
    telefone VARCHAR(50),

    servico VARCHAR(100),
    material VARCHAR(100),
    quantidade VARCHAR(50),
    local VARCHAR(255),
    descricao TEXT,

    orcamento DECIMAL(10,2),

    status_orcamento ENUM(
        'Pendente','Em análise','Aprovado','Concluído','Rejeitado'
    ) DEFAULT 'Pendente',

    data_solicitacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_conclusao DATETIME,

    CONSTRAINT fk_usuario_orcamento
        FOREIGN KEY (usuario_id)
        REFERENCES usuarios(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB
CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

-- Índices idempotentes
DROP INDEX IF EXISTS idx_orcamento_usuario ON orcamento;
DROP INDEX IF EXISTS idx_orcamento_tipo ON orcamento;
DROP INDEX IF EXISTS idx_orcamento_status ON orcamento;

CREATE INDEX idx_orcamento_usuario ON orcamento(usuario_id);
CREATE INDEX idx_orcamento_tipo ON orcamento(tipo);
CREATE INDEX idx_orcamento_status ON orcamento(status_orcamento);

-- ==========================================
-- TABELA: CANDIDATURAS
-- ==========================================
CREATE TABLE IF NOT EXISTS candidaturas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NULL,

    nome VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL,
    telefone VARCHAR(50),

    vaga VARCHAR(150) NOT NULL,
    mensagem TEXT,
    curriculo VARCHAR(255),

    enviado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_usuario_candidatura
        FOREIGN KEY (usuario_id)
        REFERENCES usuarios(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
) ENGINE=InnoDB
CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

-- Índices idempotentes
DROP INDEX IF EXISTS idx_candidatura_vaga ON candidaturas;
DROP INDEX IF EXISTS idx_candidatura_email ON candidaturas;
DROP INDEX IF EXISTS idx_candidatura_usuario ON candidaturas;

CREATE INDEX idx_candidatura_vaga ON candidaturas(vaga);
CREATE INDEX idx_candidatura_email ON candidaturas(email);
CREATE INDEX idx_candidatura_usuario ON candidaturas(usuario_id);

-- ==========================================
-- TABELA: PEDIDOS
-- ==========================================
CREATE TABLE IF NOT EXISTS pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    produto VARCHAR(100) NOT NULL,
    quantidade INT NOT NULL,
    preco_unitario DECIMAL(10,2) NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    codigo VARCHAR(20) NOT NULL,
    tipo_entrega ENUM('predio','casa') NOT NULL,
    endereco_cliente VARCHAR(255),
    data_pedido DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB
CHARSET=utf8mb4
COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- 👑 GARANTE ADMIN
-- ==========================================
UPDATE usuarios
SET perfil = 'admin'
WHERE email = 'joaomiguelrbraga@gmail.com';
