CREATE DATABASE IF NOT EXISTS inventario_lab CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE inventario_lab;

CREATE TABLE IF NOT EXISTS laboratorios (
  id_lab      INT AUTO_INCREMENT PRIMARY KEY,
  nombre      VARCHAR(100) NOT NULL,
  edificio    VARCHAR(60)  NOT NULL,
  responsable VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS equipos (
  id_equipo         INT AUTO_INCREMENT PRIMARY KEY,
  id_lab            INT NOT NULL,
  codigo_inventario VARCHAR(30)  NOT NULL UNIQUE,
  descripcion       VARCHAR(150) NOT NULL,
  marca_modelo      VARCHAR(100) NOT NULL,
  costo_unitario    DECIMAL(10,2) NOT NULL DEFAULT 0,
  estatus           ENUM('Operativo','Mantenimiento','Baja','Prestado') NOT NULL DEFAULT 'Operativo',
  FOREIGN KEY (id_lab) REFERENCES laboratorios(id_lab)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS prestamos (
  id_prestamo        INT AUTO_INCREMENT PRIMARY KEY,
  id_equipo          INT NOT NULL,
  solicitante        VARCHAR(100) NOT NULL,
  matricula_o_nomina VARCHAR(30)  NOT NULL,
  fecha_prestamo     DATE NOT NULL,
  fecha_limite       DATE NOT NULL,
  fecha_devolucion   DATE NULL,
  estado_prestamo    ENUM('Activo','Devuelto') NOT NULL DEFAULT 'Activo',
  FOREIGN KEY (id_equipo) REFERENCES equipos(id_equipo)
) ENGINE=InnoDB;

INSERT INTO laboratorios (id_lab, nombre, edificio, responsable) VALUES
(1,'Laboratorio de Cómputo','Edificio A','Ing. Laura Méndez'),
(2,'Laboratorio de Electrónica','Edificio B','Ing. Carlos Ruiz'),
(3,'Laboratorio de Redes','Edificio C','Mtra. Ana Torres');

INSERT INTO equipos (id_equipo, id_lab, codigo_inventario, descripcion, marca_modelo, costo_unitario, estatus) VALUES
(1,1,'COM-001','Laptop','Dell Latitude 5440',18500.00,'Operativo'),
(2,1,'COM-002','Proyector','Epson PowerLite E20',11200.00,'Prestado'),
(3,2,'ELE-001','Osciloscopio digital','Tektronix TBS1052C',9800.00,'Operativo'),
(4,2,'ELE-002','Multímetro','Fluke 117',4350.50,'Mantenimiento'),
(5,3,'RED-001','Router','Cisco ISR 1100',15750.00,'Operativo'),
(6,3,'RED-002','Switch 24 puertos','TP-Link TL-SG1024',2300.00,'Baja');

INSERT INTO prestamos (id_equipo, solicitante, matricula_o_nomina, fecha_prestamo, fecha_limite, estado_prestamo) VALUES
(2,'María López','A2023015', DATE_SUB(CURDATE(), INTERVAL 6 DAY), DATE_SUB(CURDATE(), INTERVAL 2 DAY),'Activo');
