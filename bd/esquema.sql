-- Três tabelas: reserva_atividades liga cada reserva às atividades escolhidas.

-- Apagar primeiro a tabela que depende das outras.
DROP TABLE IF EXISTS reserva_atividades;
DROP TABLE IF EXISTS reservas;
DROP TABLE IF EXISTS atividades;

-- Atividades da quinta (o admin edita-as e arquiva-as) e pacotes extra (fixos).
CREATE TABLE atividades (
  id        INTEGER PRIMARY KEY AUTOINCREMENT,
  codigo    TEXT    NOT NULL UNIQUE,          -- "apanha-da-uva", "pacote-neve"
  nome      TEXT    NOT NULL,
  meses     TEXT    NOT NULL,                 -- "9 10" (meses separados por espaço)
  epoca     TEXT    NOT NULL CHECK (epoca IN ('inverno', 'primavera', 'verao', 'outono', 'todo-o-ano')),
  tipo      TEXT    NOT NULL CHECK (tipo IN ('quinta', 'pacote')),
  descricao TEXT,                             -- texto curto mostrado no formulário (pacotes)
  resumo    TEXT,                             -- frase do cartão em O ano na quinta
  texto     TEXT,                             -- texto de "Ver como é" (cada linha é um parágrafo)
  levar     TEXT,                             -- "O que levar"
  arquivada_em TEXT                           -- NULL: ativa; data: arquivada (deixa de aparecer no site)
);

-- Pedido de reserva: quem e que noites (a noite da partida não conta).
CREATE TABLE reservas (
  id        INTEGER PRIMARY KEY AUTOINCREMENT,
  nome      TEXT    NOT NULL,
  email     TEXT    NOT NULL,
  telefone  TEXT,
  chegada   TEXT    NOT NULL,                 -- "2026-12-20" (AAAA-MM-DD ordena-se bem como texto)
  partida   TEXT    NOT NULL,
  hospedes  INTEGER NOT NULL CHECK (hospedes BETWEEN 1 AND 4),
  criancas  INTEGER NOT NULL DEFAULT 0 CHECK (criancas BETWEEN 0 AND 3),
  mensagem  TEXT,
  estado    TEXT    NOT NULL DEFAULT 'pendente' CHECK (estado IN ('pendente', 'confirmada', 'recusada')),
  CHECK (partida > chegada),
  CHECK (hospedes + criancas <= 4)            -- lotação da casa
);

-- Que atividades cada pedido escolheu, em que dia e para quantas pessoas.
CREATE TABLE reserva_atividades (
  id           INTEGER PRIMARY KEY AUTOINCREMENT,
  reserva_id   INTEGER NOT NULL REFERENCES reservas(id),
  atividade_id INTEGER NOT NULL REFERENCES atividades(id),   -- as atividades arquivam-se, não se apagam
  dia          TEXT    NOT NULL,
  pessoas      INTEGER CHECK (pessoas >= 1),                 -- só nos pacotes
  UNIQUE (reserva_id, atividade_id)
);
