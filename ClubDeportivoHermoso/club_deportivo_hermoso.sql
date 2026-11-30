CREATE DATABASE IF NOT EXISTS club_deportivo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE club_deportivo;
CREATE TABLE socio (Id INT AUTO_INCREMENT PRIMARY KEY, Nombre VARCHAR(100) NOT NULL, Edad INT NOT NULL, usuario VARCHAR(60) NOT NULL UNIQUE, password VARCHAR(255) NOT NULL, `Teléfono` VARCHAR(20) NOT NULL, Foto VARCHAR(255) NOT NULL);
CREATE TABLE servicio (Id INT AUTO_INCREMENT PRIMARY KEY, `Descripción` VARCHAR(150) NOT NULL, `Duración` INT NOT NULL, Precio DECIMAL(8,2) NOT NULL);
CREATE TABLE testimonio (Id INT AUTO_INCREMENT PRIMARY KEY, Autor INT NOT NULL, Contenido TEXT NOT NULL, fecha DATE NOT NULL, FOREIGN KEY (Autor) REFERENCES socio(Id));
CREATE TABLE noticia (Id INT AUTO_INCREMENT PRIMARY KEY, Titulo VARCHAR(150) NOT NULL, Contenido TEXT NOT NULL, Imagen VARCHAR(255) NOT NULL, `Fecha publicación` DATE NOT NULL, INDEX (`Fecha publicación`));
CREATE TABLE citas (socio INT NOT NULL, servicio INT NOT NULL, Fecha DATE NOT NULL, Hora TIME NOT NULL, PRIMARY KEY (socio,Fecha,Hora), FOREIGN KEY (socio) REFERENCES socio(Id), FOREIGN KEY (servicio) REFERENCES servicio(Id), INDEX (Fecha));
INSERT INTO socio (Nombre,Edad,usuario,password,`Teléfono`,Foto) VALUES
('Ana García',25,'ana','$2y$12$QeTkjcNpXcE178SSMDPTKufhphYW1cmaa6z3BM6vVGnyIk2vh2daC','600111222','imagenes/socio.svg'),
('Luis Martín',34,'luis','$2y$12$QeTkjcNpXcE178SSMDPTKufhphYW1cmaa6z3BM6vVGnyIk2vh2daC','600333444','imagenes/socio.svg'),
('Marta López',29,'marta','$2y$12$QeTkjcNpXcE178SSMDPTKufhphYW1cmaa6z3BM6vVGnyIk2vh2daC','600555666','imagenes/socio.svg');
INSERT INTO servicio (`Descripción`,`Duración`,Precio) VALUES ('Yoga',60,12),
('Entrenamiento personal',45,25),
('Pilates',50,15);
INSERT INTO testimonio (Autor,Contenido,fecha) VALUES (1,'Me encantan las clases de yoga.',CURDATE()-INTERVAL 2 DAY),
(2,'Muy buen ambiente y atención.',CURDATE()-INTERVAL 1 DAY),
(3,'Las instalaciones son estupendas.',CURDATE());
INSERT INTO noticia (Titulo,Contenido,Imagen,`Fecha publicación`) VALUES
('Nuevas clases de yoga','Este mes ampliamos las clases de yoga para todos los niveles. Las sesiones incluyen ejercicios de respiración, movilidad y relajación. Consulta los horarios y reserva una cita con nuestro equipo.','imagenes/noticia.svg',CURDATE()-INTERVAL 1 DAY),
('Consejos para entrenar','Recuerda calentar antes de entrenar y descansar entre sesiones. Mantener una rutina constante ayuda a mejorar la condición física.','imagenes/noticia.svg',CURDATE()-INTERVAL 2 DAY),
('Bienvenida al club','Damos la bienvenida a todos los nuevos socios del club deportivo. Nuestro equipo está disponible para resolver dudas.','imagenes/noticia.svg',CURDATE()-INTERVAL 3 DAY),
('Clases de pilates','Descubre las clases de pilates y mejora tu movilidad con ejercicios adaptados a tu nivel.','imagenes/noticia.svg',CURDATE()-INTERVAL 4 DAY),
('Entrenamiento personal','Nuestros entrenadores te ayudan a organizar tus objetivos deportivos.','imagenes/noticia.svg',CURDATE()-INTERVAL 5 DAY),
('Jornada deportiva','Próximamente celebraremos una jornada deportiva para los socios.','imagenes/noticia.svg',CURDATE()+INTERVAL 10 DAY);
INSERT INTO citas VALUES (1,1,CURDATE()-INTERVAL 1 DAY,'10:00'),
(2,2,CURDATE(),'11:00'),
(1,2,CURDATE()+INTERVAL 1 DAY,'10:00'),
(3,3,CURDATE()+INTERVAL 1 DAY,'10:00'),
(2,1,CURDATE()+INTERVAL 3 DAY,'12:00');
