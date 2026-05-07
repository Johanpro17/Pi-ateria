-- Crear base de datos
CREATE DATABASE agenda_db character set utf8mb4;
USE agenda_db;
-- =========================
-- Tabla Usuario
-- =========================
CREATE TABLE usuario (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(45) NOT NULL,
    apellido varchar(45) not null,
    correo varchar(90) not null unique,
    clave varchar(255) not null,
    fecha_reg datetime not null default current_timestamp
);

-- =========================
-- Tabla Cliente
-- =========================
CREATE TABLE cliente (
    id_cliente INT AUTO_INCREMENT PRIMARY KEY,
    nombre_cliente VARCHAR(45) NOT NULL,
    apellido_cliente VARCHAR(45) NOT NULL,
    telefono VARCHAR(12) NULL,
    correo varchar(90) not null unique,
    dni VARCHAR(8) NOT NULL UNIQUE,
    direccion VARCHAR(200) NULL,
    edad INT NULL,
	fecha_reg_cliente datetime not null default current_timestamp
);	

-- =========================
-- Tabla Cita
-- Relación 1 a 1 con Cliente
-- =========================
CREATE TABLE cita (
    id_cita INT AUTO_INCREMENT PRIMARY KEY,
    asunto varchar(60) not null,
    detalle varchar(200) null,
    tipo varchar(20) null,
    lugar varchar(100) not null,
    referencia varchar(200) null,
    fecha date not null,
    hora TIME NOT NULL,
    estado varchar(50) not null,
    -- Relación 1 a 1
    id_cliente INT,
	FOREIGN KEY (id_cliente)
	REFERENCES cliente(id_cliente)
	ON DELETE CASCADE
	ON UPDATE CASCADE
);

/* Comandos DDL*/
insert into usuario(nombre,apellido,correo,clave)
values('Johan','Sotomayor','1620476@senati.pe','DIANA');

select * from usuario;

-- =========================
-- Relación Usuario -> Cliente
-- (Un usuario puede registrar varios clientes)
-- =========================
ALTER TABLE cliente
ADD COLUMN id_usuario INT,
ADD CONSTRAINT fk_usuario
    FOREIGN KEY (id_usuario)
    REFERENCES usuario(id_usuario)
    ON DELETE CASCADE
    ON UPDATE CASCADE;