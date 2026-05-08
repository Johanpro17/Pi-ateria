create database piñateria_db;
use piñateria_db;

create table usuario(
id_user integer auto_increment primary key,
nombre_user varchar(45) not null,
apellido_user varchar(45) not null,
email varchar(200) not null,
password varchar(50) not null
);

insert into usuario(nombre_user,apellido_user,email,password)
values ('Diana','Lagos','diana@gmail.com','Johan');

create table cliente(
id_cliente int primary key auto_increment not null,
nombre_cliente varchar(45) not null,
apellido_cliente varchar(45) not null,
email varchar(200) not null,
dni varchar(9) not null
);

insert into cliente(nombre_cliente,apellido_cliente,email,dni)
values ('Angel','Satanas','angel9@gamil.com','95867493');