SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS cilindros_gas;

CREATE TABLE `cilindros_gas` (
  `id_cilindro` int(11) NOT NULL AUTO_INCREMENT,
  `id_familia` int(11) NOT NULL,
  `tipo_cilindro` enum('pequeño','mediano','grande') NOT NULL,
  `fecha_asignacion` date NOT NULL,
  `observaciones` text DEFAULT NULL,
  PRIMARY KEY (`id_cilindro`),
  KEY `fk_familia_cilindro` (`id_familia`),
  CONSTRAINT `fk_familia_cilindro` FOREIGN KEY (`id_familia`) REFERENCES `familias` (`id_familia`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `cilindros_gas` VALUES("25","19","pequeño","2025-05-04","");
INSERT INTO `cilindros_gas` VALUES("26","20","pequeño","2025-05-04","");

DROP TABLE IF EXISTS contacto;

CREATE TABLE `contacto` (
  `idper` int(11) NOT NULL,
  `telefono` varchar(50) NOT NULL,
  `correo` varchar(50) NOT NULL,
  PRIMARY KEY (`idper`),
  CONSTRAINT `contacto_ibfk_1` FOREIGN KEY (`idper`) REFERENCES `personas` (`idper`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `contacto` VALUES("20","04167457788","himbert@gmail.com");
INSERT INTO `contacto` VALUES("21","04128749394","jheanvera911@gmail.com");
INSERT INTO `contacto` VALUES("22","04249151083","yusderlin69@gmail.com");
INSERT INTO `contacto` VALUES("23","04128749394","");
INSERT INTO `contacto` VALUES("24","04128740697","gjoseadrian505@gmail.com");

DROP TABLE IF EXISTS datos_personales;

CREATE TABLE `datos_personales` (
  `id_datos` int(11) NOT NULL AUTO_INCREMENT,
  `id_usuario` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellido` varchar(100) NOT NULL,
  `correo` varchar(255) NOT NULL,
  PRIMARY KEY (`id_datos`),
  KEY `fk_usuario_datos` (`id_usuario`),
  CONSTRAINT `fk_usuario_datos` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `datos_personales` VALUES("7","8","Adrian","Gonzalez","gjoseadrian505@gmail.com");
INSERT INTO `datos_personales` VALUES("8","13","brandon","lima","gjoseadrian505@gmail.com");
INSERT INTO `datos_personales` VALUES("9","15","jhean","vera","jheanvera911@gmail.com");

DROP TABLE IF EXISTS domicilio;

CREATE TABLE `domicilio` (
  `idper` int(11) NOT NULL,
  `num_casa` varchar(15) NOT NULL,
  `centro_votacion` varchar(50) NOT NULL,
  PRIMARY KEY (`idper`),
  CONSTRAINT `domicilio_ibfk_1` FOREIGN KEY (`idper`) REFERENCES `personas` (`idper`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `domicilio` VALUES("20","34","fray nicolas de odena");
INSERT INTO `domicilio` VALUES("21","26","fray nicolas de odena");
INSERT INTO `domicilio` VALUES("22","49","fray nicolas de odena");
INSERT INTO `domicilio` VALUES("23","29","tomas mintilla");
INSERT INTO `domicilio` VALUES("24","21","Tomas montillas");

DROP TABLE IF EXISTS educacion;

CREATE TABLE `educacion` (
  `idper` int(11) NOT NULL,
  `grado_instruccion` varchar(55) NOT NULL,
  PRIMARY KEY (`idper`),
  CONSTRAINT `educacion_ibfk_1` FOREIGN KEY (`idper`) REFERENCES `personas` (`idper`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `educacion` VALUES("20","TSU");
INSERT INTO `educacion` VALUES("21","Ninguno");
INSERT INTO `educacion` VALUES("22","TSU");
INSERT INTO `educacion` VALUES("23","Ninguno");
INSERT INTO `educacion` VALUES("24","TSU");

DROP TABLE IF EXISTS estructura_cc;

CREATE TABLE `estructura_cc` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombres` varchar(50) NOT NULL,
  `apellidos` varchar(50) NOT NULL,
  `cargo_cc` int(11) NOT NULL,
  `cedula` varchar(50) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `cargo_cc` (`cargo_cc`),
  CONSTRAINT `estructura_cc_ibfk_1` FOREIGN KEY (`cargo_cc`) REFERENCES `id_cargo_cc` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

INSERT INTO `estructura_cc` VALUES("11","noris","mota","1","30449257");

DROP TABLE IF EXISTS estructura_clap;

CREATE TABLE `estructura_clap` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombres` varchar(50) NOT NULL,
  `apellidos` varchar(50) NOT NULL,
  `cargo_clap` int(11) NOT NULL,
  `calle` int(11) NOT NULL,
  `cedula` varchar(50) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `cargo_clap` (`cargo_clap`),
  KEY `calle` (`calle`),
  CONSTRAINT `estructura_clap_ibfk_1` FOREIGN KEY (`cargo_clap`) REFERENCES `id_cargo_clap` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `estructura_clap_ibfk_2` FOREIGN KEY (`calle`) REFERENCES `id_calle` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

INSERT INTO `estructura_clap` VALUES("2","maria","Seijas","1","1","88888888");

DROP TABLE IF EXISTS familias;

CREATE TABLE `familias` (
  `id_familia` int(11) NOT NULL AUTO_INCREMENT,
  `id_jefe_familia` int(11) NOT NULL,
  `nombre_familia` varchar(100) DEFAULT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `fecha_actualizacion` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id_familia`),
  KEY `fk_jefe_familia_persona` (`id_jefe_familia`),
  CONSTRAINT `fk_jefe_familia_persona` FOREIGN KEY (`id_jefe_familia`) REFERENCES `personas` (`idper`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `familias` VALUES("19","20","familia carreño","2025-05-04 21:58:57","2025-05-04 21:58:57");
INSERT INTO `familias` VALUES("20","22","perez","2025-05-04 22:21:18","2025-05-04 22:21:18");
INSERT INTO `familias` VALUES("21","24","Gonzalez","2025-05-07 09:38:28","2025-05-07 09:38:28");

DROP TABLE IF EXISTS id_calle;

CREATE TABLE `id_calle` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_calle` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

INSERT INTO `id_calle` VALUES("1","calle san dieguito ");
INSERT INTO `id_calle` VALUES("2","calle cruz verde");
INSERT INTO `id_calle` VALUES("3","calle hueco lindo");
INSERT INTO `id_calle` VALUES("4","calle la cancha");
INSERT INTO `id_calle` VALUES("5","calle nueva");
INSERT INTO `id_calle` VALUES("6","calle el merey");
INSERT INTO `id_calle` VALUES("7","calle los aceites");
INSERT INTO `id_calle` VALUES("8","calle la granja");
INSERT INTO `id_calle` VALUES("9","calle el roble");
INSERT INTO `id_calle` VALUES("10","calle giraldot");

DROP TABLE IF EXISTS id_cargo_cc;

CREATE TABLE `id_cargo_cc` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_cargo` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

INSERT INTO `id_cargo_cc` VALUES("1","comisión electoral ");
INSERT INTO `id_cargo_cc` VALUES("2","administrativo");
INSERT INTO `id_cargo_cc` VALUES("3","contralor social");
INSERT INTO `id_cargo_cc` VALUES("4","unidad financiera");

DROP TABLE IF EXISTS id_cargo_clap;

CREATE TABLE `id_cargo_clap` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_cargo` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

INSERT INTO `id_cargo_clap` VALUES("1","líder de calle");
INSERT INTO `id_cargo_clap` VALUES("2","jefe de comunidad");

DROP TABLE IF EXISTS integrantes_familia;

CREATE TABLE `integrantes_familia` (
  `id_integrante` int(11) NOT NULL AUTO_INCREMENT,
  `id_familia` int(11) NOT NULL,
  `id_persona` int(11) NOT NULL,
  `parentesco` varchar(50) NOT NULL,
  `es_jefe` tinyint(1) NOT NULL DEFAULT 0,
  `fecha_alta` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_integrante`),
  UNIQUE KEY `unique_persona_familia` (`id_persona`,`id_familia`),
  KEY `fk_familia_integrante` (`id_familia`),
  CONSTRAINT `fk_familia_integrante` FOREIGN KEY (`id_familia`) REFERENCES `familias` (`id_familia`) ON DELETE CASCADE,
  CONSTRAINT `fk_persona_integrante` FOREIGN KEY (`id_persona`) REFERENCES `personas` (`idper`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=39 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `integrantes_familia` VALUES("34","19","20","Jefe","1","2025-05-04 21:58:57");
INSERT INTO `integrantes_familia` VALUES("35","19","21","Hijo/Hija","0","2025-05-04 22:13:54");
INSERT INTO `integrantes_familia` VALUES("36","20","22","Jefe","1","2025-05-04 22:21:18");
INSERT INTO `integrantes_familia` VALUES("37","20","23","Esposa/Esposo","0","2025-05-04 22:26:35");
INSERT INTO `integrantes_familia` VALUES("38","21","24","Jefe","1","2025-05-07 09:38:28");

DROP TABLE IF EXISTS personas;

CREATE TABLE `personas` (
  `idper` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) NOT NULL,
  `apellido` varchar(50) NOT NULL,
  `cedula` varchar(50) NOT NULL,
  `genero` varchar(50) NOT NULL,
  `fechaN` date NOT NULL,
  `nacionalidad` varchar(150) NOT NULL,
  `discapacidad` varchar(55) NOT NULL,
  `parentesco` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`idper`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `personas` VALUES("20","himbert adrian","carreño del nogal","31672609","Masculino","2004-11-14","V","","Jefe");
INSERT INTO `personas` VALUES("21","jhean","vera","30249203","Masculino","2004-03-09","V","","Hijo/Hija");
INSERT INTO `personas` VALUES("22","yusderlin","perez","30249203","Femenino","2004-03-09","V","","Jefe");
INSERT INTO `personas` VALUES("23","jhoanderson","mendez","30449258","Masculino","2004-03-09","V","","Esposa/Esposo");
INSERT INTO `personas` VALUES("24","jose adrian","Gonzalez","28699522","Masculino","2002-05-20","V","","Jefe");

DROP TABLE IF EXISTS preguntas_seguridad;

CREATE TABLE `preguntas_seguridad` (
  `id_pregunta` int(11) NOT NULL AUTO_INCREMENT,
  `id_usuario` int(11) NOT NULL,
  `pregunta1` varchar(255) NOT NULL,
  `respuesta1` varchar(255) NOT NULL,
  `pregunta2` varchar(255) NOT NULL,
  `respuesta2` varchar(255) NOT NULL,
  PRIMARY KEY (`id_pregunta`),
  UNIQUE KEY `unique_usuario` (`id_usuario`),
  CONSTRAINT `fk_usuario_preguntas` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `preguntas_seguridad` VALUES("1","8","nombre de mi perro","ares","color fav","morado");
INSERT INTO `preguntas_seguridad` VALUES("2","13","nombre de mi perro","ares","color fav","morado");
INSERT INTO `preguntas_seguridad` VALUES("6","15","color","verde","deporte","beisbol");

DROP TABLE IF EXISTS roles;

CREATE TABLE `roles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `roles` VALUES("1","Administrador");
INSERT INTO `roles` VALUES("2","Usuario");

DROP TABLE IF EXISTS trabajo;

CREATE TABLE `trabajo` (
  `idper` int(11) NOT NULL,
  `ocupacion` varchar(55) NOT NULL,
  `lugar_trabajo` varchar(55) NOT NULL,
  PRIMARY KEY (`idper`),
  CONSTRAINT `trabajo_ibfk_1` FOREIGN KEY (`idper`) REFERENCES `personas` (`idper`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `trabajo` VALUES("20","estudiante ","TALLER");
INSERT INTO `trabajo` VALUES("21","","");
INSERT INTO `trabajo` VALUES("22","","");
INSERT INTO `trabajo` VALUES("23","","");
INSERT INTO `trabajo` VALUES("24","estudiante ","");

DROP TABLE IF EXISTS usuario;

CREATE TABLE `usuario` (
  `id_usuario` int(11) NOT NULL AUTO_INCREMENT,
  `usuario` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `id_rol` int(11) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0=inactivo, 1=activo, 2=pendiente datos',
  PRIMARY KEY (`id_usuario`),
  KEY `fk_rol` (`id_rol`),
  CONSTRAINT `fk_rol` FOREIGN KEY (`id_rol`) REFERENCES `roles` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `usuario` VALUES("8","jose20","$2y$10$p562EKi50ogMaMxIBatryeGy9CsPQ.u2vW8EKbc7FmIKnenjjy.NW","1","1");
INSERT INTO `usuario` VALUES("13","brand20k","$2y$10$kFLpXSY0THPkIYeh/ss/JuvnjQP7.YqKPtkfnhkmAZlF0mq9POed6","1","1");
INSERT INTO `usuario` VALUES("15","jhean04","$2y$10$EN4vPbLxsLXxG4BniuXocOy00yNWYyjnACPcd.N.rIGbbfhalZ42O","2","1");

DROP TABLE IF EXISTS votacion;

CREATE TABLE `votacion` (
  `idper` int(11) NOT NULL,
  `carnet` varchar(5) NOT NULL,
  `serial` varchar(55) NOT NULL,
  `codigo` varchar(55) NOT NULL,
  `beneficios` varchar(55) NOT NULL,
  PRIMARY KEY (`idper`),
  CONSTRAINT `votacion_ibfk_1` FOREIGN KEY (`idper`) REFERENCES `personas` (`idper`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `votacion` VALUES("20","NO","","","");
INSERT INTO `votacion` VALUES("21","NO","","","");
INSERT INTO `votacion` VALUES("22","NO","","","");
INSERT INTO `votacion` VALUES("23","NO","","","");
INSERT INTO `votacion` VALUES("24","NO","","","");

SET FOREIGN_KEY_CHECKS = 1;