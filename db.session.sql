-- SPRING BOOT - PROFESORES
DROP DATABASE IF EXISTS cerezo_valero_ion_dwes06_profesores;
CREATE DATABASE cerezo_valero_ion_dwes06_profesores CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cerezo_valero_ion_dwes06_profesores;

CREATE TABLE profesores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    especialidad VARCHAR(50) DEFAULT 'General',
    email VARCHAR(100) UNIQUE NOT NULL
) ENGINE=InnoDB;

INSERT INTO profesores (id, nombre, especialidad, email) VALUES
(1, 'Ane Etxeberria', 'Relajación', 'ane.etxeberria@polideportivo.com'),
(2, 'Iker Aguirre', 'Cardio', 'iker.aguirre@polideportivo.com'),
(3, 'Gorka Goikoetxea', 'Agua', 'gorka.goikoetxea@polideportivo.com'),
(4, 'Maitane Larrañaga', 'Mente-Cuerpo', 'maitane.larranaga@polideportivo.com');


-- LARAVEL - ACTIVIDADES
DROP DATABASE IF EXISTS cerezo_valero_ion_dwes06_actividades;
CREATE DATABASE cerezo_valero_ion_dwes06_actividades CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cerezo_valero_ion_dwes06_actividades;

CREATE TABLE actividades (
    id INT AUTO_INCREMENT PRIMARY KEY,    
    nombre VARCHAR(100) NOT NULL,
    tipoDeActividad VARCHAR(50) NOT NULL,
    complejo VARCHAR(100) NOT NULL,
    profesorId INT NOT NULL,
    diasDeLaSemana VARCHAR(255) NOT NULL,
    horaInicio TIME NOT NULL,
    plazas INT NOT NULL DEFAULT 0,
    minutosDuracion INT NOT NULL DEFAULT 0
) ENGINE=InnoDB;

INSERT INTO actividades (id, nombre, tipoDeActividad, complejo, profesorId, diasDeLaSemana, horaInicio, plazas, minutosDuracion) VALUES
(1, 'Yoga Matinal', 'Relajación', 'Sala Multiusos', 1, 'Lunes, Miércoles, Viernes', '08:00:00', 60, 20),
(2, 'Spinning', 'Cardio', 'Gimnasio', 2, 'Martes, Jueves', '18:00:00', 45, 25),
(3, 'Pilates Suelo', 'Mente-Cuerpo', 'Sala Multiusos', 1, 'Lunes, Martes', '16:00:00', 60, 15),
(4, 'Aquagym', 'Agua', 'Piscina', 3, 'Martes, Jueves, Sábado', '11:00:00', 45, 30),
(5, 'Zumba Fitness', 'Cardio', 'Cancha Exterior', 2, 'Viernes, Sábado', '19:00:00', 60, 25),
(6, 'CrossFit', 'Fuerza', 'Gimnasio', 1, 'Lunes, Miércoles, Viernes', '17:00:00', 60, 15),
(7, 'Meditación', 'Relajación', 'Sala Multiusos', 1, 'Domingo', '09:00:00', 90, 20);