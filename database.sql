-- Script de criação do banco de dados PostgreSQL

-- Criar o banco (executar como superusuário, fora de uma transação)
-- CREATE DATABASE gestaoimovel
--     WITH ENCODING = 'UTF8'
--          LC_COLLATE = 'pt_BR.UTF-8'
--          LC_CTYPE   = 'pt_BR.UTF-8'
--          TEMPLATE   = template0;

-- Conectar ao banco antes de executar o restante:
-- \c gestaoimovel

-- TABELA: tipo_imoveis
-- Classificação/categoria do imóvel
CREATE TABLE IF NOT EXISTS tipo_imoveis (
    id          SERIAL PRIMARY KEY,
    nome        VARCHAR(100) NOT NULL,
    descricao   TEXT,
    created_at  TIMESTAMP DEFAULT NOW(),
    updated_at  TIMESTAMP DEFAULT NOW()
);

COMMENT ON TABLE  tipo_imoveis        IS 'Categorias/tipos de imóvel (Residencial, Comercial, etc.)';
COMMENT ON COLUMN tipo_imoveis.nome   IS 'Nome do tipo de imóvel';

-- TABELA: imoveis
-- Imóveis cadastrados no sistema
CREATE TABLE IF NOT EXISTS imoveis (
    id              SERIAL PRIMARY KEY,
    nome            VARCHAR(150) NOT NULL,
    endereco        VARCHAR(255) NOT NULL,
    cidade          VARCHAR(100) NOT NULL,
    estado          CHAR(2)      NOT NULL,
    cep             VARCHAR(9),
    area_m2         NUMERIC(10, 2),
    valor           NUMERIC(15, 2),
    descricao       TEXT,
    tipo_imovel_id  INTEGER NOT NULL REFERENCES tipo_imoveis(id) ON DELETE RESTRICT,
    disponivel      BOOLEAN DEFAULT TRUE NOT NULL,
    created_at      TIMESTAMP DEFAULT NOW(),
    updated_at      TIMESTAMP DEFAULT NOW()
);

COMMENT ON TABLE  imoveis              IS 'Imóveis cadastrados no sistema de gestão';
COMMENT ON COLUMN imoveis.disponivel   IS 'TRUE = disponível para locação/venda; FALSE = ocupado';

-- TABELA: clientes
-- Pessoas físicas ou jurídicas que celebram contratos
CREATE TABLE IF NOT EXISTS clientes (
    id          SERIAL PRIMARY KEY,
    nome        VARCHAR(150) NOT NULL,
    cpf_cnpj    VARCHAR(18)  NOT NULL UNIQUE,
    email       VARCHAR(150) NOT NULL,
    telefone    VARCHAR(20)  NOT NULL,
    endereco    VARCHAR(255),
    cidade      VARCHAR(100),
    estado      CHAR(2),
    cep         VARCHAR(9),
    tipo_pessoa VARCHAR(10)  DEFAULT 'fisica' CHECK (tipo_pessoa IN ('fisica', 'juridica')),
    created_at  TIMESTAMP DEFAULT NOW(),
    updated_at  TIMESTAMP DEFAULT NOW()
);

COMMENT ON TABLE  clientes             IS 'Clientes (pessoas físicas ou jurídicas)';
COMMENT ON COLUMN clientes.cpf_cnpj   IS 'CPF (pessoa física) ou CNPJ (pessoa jurídica) — único';
COMMENT ON COLUMN clientes.tipo_pessoa IS 'fisica ou juridica';

-- TABELA: contratos
-- Contratos de locação ou venda entre cliente e imóvel
CREATE TABLE IF NOT EXISTS contratos (
    id              SERIAL PRIMARY KEY,
    cliente_id      INTEGER      NOT NULL REFERENCES clientes(id) ON DELETE RESTRICT,
    imovel_id       INTEGER      NOT NULL REFERENCES imoveis(id)  ON DELETE RESTRICT,
    tipo_contrato   VARCHAR(10)  NOT NULL CHECK (tipo_contrato IN ('locacao', 'venda')),
    data_inicio     DATE         NOT NULL,
    data_fim        DATE,
    valor_mensal    NUMERIC(15, 2),
    valor_total     NUMERIC(15, 2),
    status          VARCHAR(15)  DEFAULT 'ativo' CHECK (status IN ('ativo', 'encerrado', 'cancelado')),
    observacoes     TEXT,
    created_at      TIMESTAMP DEFAULT NOW(),
    updated_at      TIMESTAMP DEFAULT NOW()
);

COMMENT ON TABLE  contratos               IS 'Contratos de locação ou venda';
COMMENT ON COLUMN contratos.tipo_contrato IS 'locacao ou venda';
COMMENT ON COLUMN contratos.status        IS 'ativo, encerrado ou cancelado';

-- ÍNDICES para performance
CREATE INDEX IF NOT EXISTS idx_imoveis_tipo_imovel_id ON imoveis(tipo_imovel_id);
CREATE INDEX IF NOT EXISTS idx_imoveis_disponivel     ON imoveis(disponivel);
CREATE INDEX IF NOT EXISTS idx_contratos_cliente_id   ON contratos(cliente_id);
CREATE INDEX IF NOT EXISTS idx_contratos_imovel_id    ON contratos(imovel_id);
CREATE INDEX IF NOT EXISTS idx_contratos_status       ON contratos(status);

-- DADOS DE EXEMPLO (seed)

-- Tipos de imóvel
INSERT INTO tipo_imoveis (nome, descricao) VALUES
    ('Residencial',  'Imóveis destinados à moradia'),
    ('Comercial',    'Imóveis destinados a atividades comerciais'),
    ('Industrial',   'Imóveis destinados a atividades industriais'),
    ('Rural',        'Imóveis localizados em área rural'),
    ('Misto',        'Imóveis com uso residencial e comercial')
ON CONFLICT DO NOTHING;

-- Imóveis de exemplo
INSERT INTO imoveis (nome, endereco, cidade, estado, cep, area_m2, valor, descricao, tipo_imovel_id, disponivel) VALUES
    ('Apartamento Centro',    'Rua das Flores, 100, Apto 201', 'São Paulo',      'SP', '01310-100', 75.00,  2500.00, 'Apartamento 2 quartos no centro',   1, TRUE),
    ('Casa Jardim América',   'Av. Paulista, 500',             'São Paulo',      'SP', '01311-000', 180.00, 4500.00, 'Casa com 3 quartos e piscina',       1, TRUE),
    ('Sala Comercial Faria Lima', 'Av. Faria Lima, 1000, Sala 5', 'São Paulo',   'SP', '04538-132', 50.00,  3800.00, 'Sala comercial em edifício moderno', 2, FALSE),
    ('Galpão Industrial',     'Rodovia Anhanguera, km 30',     'Campinas',       'SP', '13001-000', 500.00, 8000.00, 'Galpão com pé-direito de 8m',        3, TRUE)
ON CONFLICT DO NOTHING;

-- Clientes de exemplo
INSERT INTO clientes (nome, cpf_cnpj, email, telefone, endereco, cidade, estado, tipo_pessoa) VALUES
    ('João Silva',          '123.456.789-00', 'joao.silva@email.com',    '(11) 99999-0001', 'Rua A, 10', 'São Paulo', 'SP', 'fisica'),
    ('Maria Oliveira',      '987.654.321-00', 'maria.oliveira@email.com','(11) 99999-0002', 'Rua B, 20', 'São Paulo', 'SP', 'fisica'),
    ('Empresa XYZ Ltda',    '12.345.678/0001-99', 'contato@xyz.com.br', '(11) 3000-0001', 'Av. C, 300', 'São Paulo', 'SP', 'juridica')
ON CONFLICT DO NOTHING;

-- Contrato de exemplo
INSERT INTO contratos (cliente_id, imovel_id, tipo_contrato, data_inicio, data_fim, valor_mensal, status, observacoes) VALUES
    (1, 1, 'locacao', '2024-01-01', '2025-01-01', 2500.00, 'encerrado', 'Contrato encerrado normalmente'),
    (2, 2, 'locacao', '2025-03-01', NULL,          4500.00, 'ativo',     'Contrato vigente sem data de término'),
    (3, 3, 'locacao', '2024-06-01', '2025-06-01',  3800.00, 'ativo',     'Contrato de sala comercial')
ON CONFLICT DO NOTHING;
