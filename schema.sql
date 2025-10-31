-- Schema do Banco de Dados para Sistema de Gestão de Consultório
-- Execute este script no phpMyAdmin para criar o banco de dados e as tabelas

CREATE DATABASE IF NOT EXISTS gestao_consultorio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE gestao_consultorio;

-- Tabela de pacientes
CREATE TABLE IF NOT EXISTS pacientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    telefone VARCHAR(20),
    data_cadastro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ativo BOOLEAN DEFAULT TRUE,
    INDEX idx_nome (nome)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de salas
CREATE TABLE IF NOT EXISTS salas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(50) NOT NULL UNIQUE,
    descricao TEXT,
    ativo BOOLEAN DEFAULT TRUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabela de eventos (atendimentos, supervisões, reuniões)
CREATE TABLE IF NOT EXISTS eventos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tipo ENUM('atendimento', 'supervisao', 'reuniao') NOT NULL,
    paciente_id INT NOT NULL,
    sala_id INT NOT NULL,
    data_evento DATE NOT NULL,
    horario TIME NOT NULL,
    observacoes TEXT,
    status ENUM('agendado', 'em_andamento', 'concluido', 'cancelado') DEFAULT 'agendado',
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    data_atualizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (paciente_id) REFERENCES pacientes(id) ON DELETE CASCADE,
    FOREIGN KEY (sala_id) REFERENCES salas(id) ON DELETE RESTRICT,
    INDEX idx_data_horario (data_evento, horario),
    INDEX idx_tipo (tipo),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Inserir dados iniciais de exemplo (salas)
INSERT INTO salas (nome, descricao) VALUES
('Sala 01', 'Sala de atendimento principal'),
('Sala 02', 'Sala de atendimento secundária'),
('Sala 03', 'Sala de reuniões');

-- Inserir pacientes de exemplo
INSERT INTO pacientes (nome, email, telefone) VALUES
('Klayton', 'klayton@example.com', '(11) 98765-4321'),
('Cauê', 'caue@example.com', '(11) 98765-4322'),
('William', 'william@example.com', '(11) 98765-4323'),
('Maria', 'maria@example.com', '(11) 98765-4324'),
('João', 'joao@example.com', '(11) 98765-4325'),
('Orlando', 'orlando@example.com', '(11) 98765-4326');

-- Inserir eventos de exemplo
INSERT INTO eventos (tipo, paciente_id, sala_id, data_evento, horario, observacoes) VALUES
('atendimento', 1, 2, CURDATE(), '18:00:00', 'Consulta de rotina'),
('supervisao', 2, 2, CURDATE(), '17:00:00', 'Supervisão clínica'),
('reuniao', 3, 2, CURDATE(), '11:00:00', 'Reunião de equipe'),
('reuniao', 4, 2, CURDATE(), '17:00:00', 'Reunião de planejamento'),
('reuniao', 5, 2, CURDATE(), '11:00:00', 'Reunião de avaliação'),
('atendimento', 6, 2, CURDATE(), '14:00:00', 'Consulta inicial');
