--
-- PostgreSQL database dump
--

\restrict xCHdyGLO9DEJDmxXTtDkfQY5Ltyv6wqYc4HfeOJQvzmBJX8AUO6eedSQxtk3LFc

SET statement_timeout = 0;
SET lock_timeout = 0;
SET idle_in_transaction_session_timeout = 0;
SET client_encoding = 'UTF8';
SET standard_conforming_strings = on;
SELECT pg_catalog.set_config('search_path', '', false);
SET check_function_bodies = false;
SET xmloption = content;
SET client_min_messages = warning;
SET row_security = off;

ALTER SCHEMA public OWNER TO postgres;

SET default_tablespace = '';
SET default_table_access_method = heap;

-- =========================
-- TABELA USUARIO
-- =========================

CREATE TABLE public.usuario (
    id serial NOT NULL,
    nome character varying(100),
    telefone character varying(28),
    email character varying(100),
    arquivo character varying(100)
);

ALTER TABLE public.usuario OWNER TO postgres;

CREATE SEQUENCE public.usuario_id_seq
    AS serial
    START WITH 1
    INCREMENT BY 1;

ALTER SEQUENCE public.usuario_id_seq OWNER TO postgres;

ALTER SEQUENCE public.usuario_id_seq OWNED BY public.usuario.id;

ALTER TABLE ONLY public.usuario 
ALTER COLUMN id SET DEFAULT nextval('public.usuario_id_seq'::regclass);

INSERT INTO public.usuario (id, nome, telefone, email, arquivo) VALUES
(1, 'Fernanda', '9876-5432', 'fernanda@gmail.com', 'PDF'),
(2, 'Lucas', '8765-4321', 'lucas@gmail.com', 'PNG'),
(3, 'Mariana', '7654-3210', 'mariana@gmail.com', 'TXT');

SELECT pg_catalog.setval('public.usuario_id_seq', 3, true);

ALTER TABLE ONLY public.usuario
    ADD CONSTRAINT usuario_pkey PRIMARY KEY (id);

-- =========================
-- TABELA ARQUIVO
-- =========================

CREATE TABLE public.arquivo (
    id serial NOT NULL,
    nome character varying(100),
    tipo character varying(50),
    arquivo character varying(255)
);

ALTER TABLE public.arquivo OWNER TO postgres;

CREATE SEQUENCE public.arquivo_id_seq
    AS serial
    START WITH 1
    INCREMENT BY 1;

ALTER SEQUENCE public.arquivo_id_seq OWNER TO postgres;

ALTER SEQUENCE public.arquivo_id_seq OWNED BY public.arquivo.id;

ALTER TABLE ONLY public.arquivo 
ALTER COLUMN id SET DEFAULT nextval('public.arquivo_id_seq'::regclass);

INSERT INTO public.arquivo (id, nome, tipo, arquivo) VALUES
(1, 'Livro PHP', 'pdf', 'uploads/livro_php.pdf'),
(2, 'Gif engraçado', 'gif', 'uploads/gif1.gif'),
(3, 'Manual JS', 'pdf', 'uploads/manual_js.pdf');

SELECT pg_catalog.setval('public.arquivo_id_seq', 3, true);

ALTER TABLE ONLY public.arquivo
    ADD CONSTRAINT arquivo_pkey PRIMARY KEY (id);

-- =========================
-- TABELA CATEGORIA (NOVA)
-- =========================

CREATE TABLE public.categoria (
    id serial NOT NULL,
    nome character varying(100),
    data character varying(100)
);

ALTER TABLE public.categoria OWNER TO postgres;

CREATE SEQUENCE public.categoria_id_seq
    AS serial
    START WITH 1
    INCREMENT BY 1;

ALTER SEQUENCE public.categoria_id_seq OWNER TO postgres;

ALTER SEQUENCE public.categoria_id_seq OWNED BY public.categoria.id;

ALTER TABLE ONLY public.categoria 
ALTER COLUMN id SET DEFAULT nextval('public.categoria_id_seq'::regclass);

INSERT INTO public.categoria (id, nome, data) VALUES
(1, 'Documentos', '2026-01-01'),
(2, 'Imagens', '2026-01-02'),
(3, 'Manuais', '2026-01-03');

SELECT pg_catalog.setval('public.categoria_id_seq', 3, true);

ALTER TABLE ONLY public.categoria
    ADD CONSTRAINT categoria_pkey PRIMARY KEY (id);

-- =========================
-- RELACIONAMENTO
-- =========================

ALTER TABLE public.arquivo
ADD COLUMN categoria_id integer;

ALTER TABLE public.arquivo
ADD CONSTRAINT fk_arquivo_categoria
FOREIGN KEY (categoria_id)
REFERENCES public.categoria(id);

-- =========================
-- ATUALIZANDO RELAÇÃO
-- =========================

UPDATE public.arquivo SET categoria_id = 1 WHERE id = 1;
UPDATE public.arquivo SET categoria_id = 2 WHERE id = 2;
UPDATE public.arquivo SET categoria_id = 3 WHERE id = 3;

-- =========================
-- FINAL
-- =========================

REVOKE USAGE ON SCHEMA public FROM PUBLIC;
GRANT ALL ON SCHEMA public TO PUBLIC;

\unrestrict xCHdyGLO9DEJDmxXTtDkfQY5Ltyv6wqYc4HfeOJQvzmBJX8AUO6eedSQxtk3LFc