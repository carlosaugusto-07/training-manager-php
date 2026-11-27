CREATE DATABASE IF NOT EXISTS sistema_login;
USE sistema_login;

CREATE TABLE IF NOT EXISTS users (
  username VARCHAR(30) PRIMARY KEY,
  password TEXT
);

CREATE TABLE IF NOT EXISTS adm (
  username VARCHAR(30) PRIMARY KEY,
  password TEXT
);

CREATE TABLE IF NOT EXISTS atleta (
  username VARCHAR(30) PRIMARY KEY,
  password TEXT
);

CREATE TABLE IF NOT EXISTS modalidades (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(30)
);

CREATE TABLE IF NOT EXISTS treinos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titulo TEXT,
  modalidade TEXT,
  local TEXT,
  horario TEXT
);
