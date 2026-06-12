CREATE DATABASE IF NOT EXISTS actividadextra;
USE actividadextra;

CREATE TABLE IF NOT EXISTS alumnos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50),
    edad INT
);

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100),
    email VARCHAR(100),
    estado VARCHAR(20) DEFAULT 'activo'
);

CREATE TABLE IF NOT EXISTS productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100),
    precio DECIMAL(10,2),
    existencia INT
);

CREATE TABLE IF NOT EXISTS materias (
    clave VARCHAR(20) PRIMARY KEY,
    nombre_materia VARCHAR(100)
);

INSERT INTO materias(clave, nombre_materia) VALUES
('MAT01', 'Matematicas'),
('PROG01', 'Programacion'),
('BD01', 'Base de datos');
