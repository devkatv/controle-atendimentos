/* 
SCRIPT DATABASE PARA O DESAFIO
AUTORA: VANESSA LEITE
*/

-- CRIAÇÃO DA DATABASE:
CREATE DATABASE controle_atd_db;
USE controle_atd_db;

-- CRIAÇÃO DAS TABELAS:
CREATE TABLE Setores (
    setor_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    setor_nome VARCHAR(100) NOT NULL UNIQUE,
    setor_descricao TEXT
);

CREATE TABLE Prioridades (
    priori_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    priori_nome VARCHAR(50) NOT NULL UNIQUE,
    priori_tempo_est INT UNSIGNED NOT NULL UNIQUE -- EVITAR QUE SEJAM CADASTRADAS PRIORIDADES COM MESMO TEMPO ESTIMADO
);

CREATE TABLE Chamados (
    chamado_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    chamado_titulo VARCHAR(100) NOT NULL,
    chamado_descricao TEXT NOT NULL,
    chamado_status VARCHAR(20) NOT NULL,
	chamado_abertura DATETIME NOT NULL,
    chamado_checkin DATETIME,
    chamado_checkout DATETIME,
	chamado_solucao VARCHAR(200), -- não foi usado TEXT devido à anotação 'breve solução' no edital do desafio
    chamado_cancelamento TEXT, -- a restrição será definida no php
    chamado_setor_id INT UNSIGNED NOT NULL, -- a FK precisa ter o mesmo tipo da PK que ela referencia
    chamado_priori_id INT UNSIGNED NOT NULL,
    
    -- DEFINIÇÃO DAS CHAVES ESTRANGEIRAS (FKs):
    FOREIGN KEY (chamado_setor_id) REFERENCES Setores(setor_id),
    FOREIGN KEY (chamado_priori_id) REFERENCES Prioridades(priori_id)
);

-- INSERÇÃO DOS VALORES INICIAIS:
INSERT INTO Prioridades (priori_nome, priori_tempo_est) 
VALUES
	('Teste imediato', 0), -- prioridade criada para facilitar o teste de destaque dos chamados em atraso
    -- no caso acima, o chamado já será considerado atrasado no momento em que for criado
	('Alta', 2),
	('Média', 4),
	('Baixa', 8);

INSERT INTO Setores (setor_nome, setor_descricao) 
VALUES
	('Colegiado', 'Coordenação acadêmica'),
	('Administrativo', 'Rotinas administrativas'),
	('Biblioteca', 'Acervo virtual de livros acadêmicos');