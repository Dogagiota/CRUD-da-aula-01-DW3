create schema atv1;
use atv1;
create table atividades(
	id int auto_increment primary key,
	nome varchar(50),
    descricao varchar(500),
    datta varchar(15),
    coordenador varchar(50),
    participantes varchar(50)
);
create table ocorrencias(
	id int auto_increment primary key,
	nome varchar(50),
    descricao varchar(500),
    datta varchar(15),
    participantes varchar(50),
    coordenador varchar(50)
);
create table responsaveis(
	id int auto_increment primary key,
	nome varchar(50),
    ligacao varchar(15),
    numero varchar(15),
    email varchar(50),
	aluno varchar(50)
);
