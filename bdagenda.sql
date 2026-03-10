-- Crear base de datos
CREATE DATABASE bdagenda;
USE bdagenda;

-- Tabla persona
CREATE TABLE persona (
    idpersona INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    paterno VARCHAR(50) NOT NULL,
    materno VARCHAR(50) NOT NULL,
    fechanacimiento DATE NOT NULL
);

-- Tabla agendacion
CREATE TABLE agendacion (
    idagendacion INT AUTO_INCREMENT PRIMARY KEY,
    fecha DATE NOT NULL,
    hora TIME NOT NULL,
    actividad VARCHAR(150) NOT NULL,
    completado TINYINT(1) DEFAULT 0
);




INSERT INTO persona (nombre, paterno, materno, fechanacimiento) VALUES
('Carlos', 'Gomez', 'Paredes', '1990-05-12'),
('Ana', 'Lopez', 'Mamani', '1985-11-23'),
('Luis', 'Quispe', 'Rojas', '2000-01-17'),
('María', 'Fernandez', 'Calderón', '1998-03-04'),
('Jorge', 'Vargas', 'Torrez', '1992-09-30');



INSERT INTO agendacion (fecha, hora, actividad, completado) VALUES
('2025-01-10', '09:00:00', 'Reunión con cliente', 0),
('2025-01-11', '14:30:00', 'Entrega de documentos', 1),
('2025-01-12', '08:15:00', 'Llamada de seguimiento', 0);

