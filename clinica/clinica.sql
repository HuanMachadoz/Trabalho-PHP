-- =====================================================================
-- Banco de dados: clinica
-- Sistema: Clínica Vida+ (Agendamento Médico)
-- Para importar: phpMyAdmin > Importar > selecione este arquivo
-- =====================================================================

CREATE DATABASE IF NOT EXISTS clinica
  DEFAULT CHARACTER SET utf8mb4
  DEFAULT COLLATE utf8mb4_unicode_ci;

USE clinica;

-- ---------------------------------------------------------------------
-- Tabela: usuarios
-- Guarda admins e pacientes. Senha sempre em password_hash (bcrypt).
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS consultas;
DROP TABLE IF EXISTS medicos;
DROP TABLE IF EXISTS especialidades;
DROP TABLE IF EXISTS usuarios;

CREATE TABLE usuarios (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  nome        VARCHAR(120) NOT NULL,
  email       VARCHAR(150) NOT NULL UNIQUE,
  senha       VARCHAR(255) NOT NULL,
  tipo        ENUM('admin','paciente') NOT NULL DEFAULT 'paciente',
  criado_em   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Tabela: especialidades
-- ---------------------------------------------------------------------
CREATE TABLE especialidades (
  id        INT AUTO_INCREMENT PRIMARY KEY,
  nome      VARCHAR(80) NOT NULL UNIQUE,
  descricao VARCHAR(255) DEFAULT ''
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Tabela: medicos   (FK especialidade_id -> especialidades.id)
-- ---------------------------------------------------------------------
CREATE TABLE medicos (
  id                INT AUTO_INCREMENT PRIMARY KEY,
  nome              VARCHAR(120) NOT NULL,
  crm               VARCHAR(30)  NOT NULL UNIQUE,
  especialidade_id  INT NOT NULL,
  bio               TEXT,
  CONSTRAINT fk_medico_especialidade
    FOREIGN KEY (especialidade_id) REFERENCES especialidades(id)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Tabela: consultas
-- FKs: paciente_id -> usuarios.id, medico_id -> medicos.id
-- ---------------------------------------------------------------------
CREATE TABLE consultas (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  paciente_id   INT NOT NULL,
  medico_id     INT NOT NULL,
  data_hora     DATETIME NOT NULL,
  observacao    TEXT,
  status        ENUM('agendada','realizada','cancelada') NOT NULL DEFAULT 'agendada',
  criado_em     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_consulta_paciente
    FOREIGN KEY (paciente_id) REFERENCES usuarios(id)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_consulta_medico
    FOREIGN KEY (medico_id) REFERENCES medicos(id)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

-- =====================================================================
-- DADOS INICIAIS (seed)
-- Senha de TODOS os usuários abaixo = "123456"
-- O hash foi gerado com password_hash('123456', PASSWORD_DEFAULT).
-- =====================================================================

INSERT INTO usuarios (nome, email, senha, tipo) VALUES
('Administrador',  'admin@clinica.com',    '$2y$10$bXbTpKvSUSQK8nr5EqklYOOw9Xo7NnKYbaVJujEbYmhvMHzncKkOC', 'admin'),
('Maria Paciente', 'maria@email.com',      '$2y$10$bXbTpKvSUSQK8nr5EqklYOOw9Xo7NnKYbaVJujEbYmhvMHzncKkOC', 'paciente'),
('João Paciente',  'joao@email.com',       '$2y$10$bXbTpKvSUSQK8nr5EqklYOOw9Xo7NnKYbaVJujEbYmhvMHzncKkOC', 'paciente');

INSERT INTO especialidades (nome, descricao) VALUES
('Cardiologia',  'Diagnóstico e tratamento de doenças do coração e sistema circulatório.'),
('Pediatria',    'Cuidados médicos para crianças e adolescentes.'),
('Dermatologia', 'Tratamento de doenças da pele, cabelo e unhas.'),
('Ortopedia',    'Cuidados com ossos, músculos e articulações.'),
('Ginecologia',  'Saúde do sistema reprodutor feminino.');

INSERT INTO medicos (nome, crm, especialidade_id, bio) VALUES
('Dr. Carlos Silva',    'CRM-SP 12345', 1, '15 anos de experiência em cardiologia clínica.'),
('Dra. Ana Santos',     'CRM-SP 23456', 2, 'Pediatra com foco em desenvolvimento infantil.'),
('Dr. Pedro Oliveira',  'CRM-SP 34567', 3, 'Especialista em dermatologia estética e clínica.'),
('Dra. Juliana Costa',  'CRM-SP 45678', 4, 'Ortopedista esportiva.'),
('Dra. Patrícia Mello', 'CRM-SP 56789', 5, 'Ginecologia e obstetrícia.');

INSERT INTO consultas (paciente_id, medico_id, data_hora, observacao, status) VALUES
(2, 1, '2026-07-15 09:00:00', 'Avaliação cardiológica de rotina.', 'agendada'),
(3, 2, '2026-07-16 14:30:00', 'Consulta pediátrica.',              'agendada'),
(2, 3, '2026-06-30 10:00:00', 'Mancha na pele.',                   'realizada');

-- =====================================================================
-- Senha de teste de TODOS os usuários acima: 123456
-- (já está como hash bcrypt na coluna `senha`)
-- =====================================================================
