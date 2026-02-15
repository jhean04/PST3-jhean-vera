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
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `cilindros_gas` VALUES("27","18","grande","2025-05-08","");
INSERT INTO `cilindros_gas` VALUES("29","18","pequeño","2025-05-08","");
INSERT INTO `cilindros_gas` VALUES("31","18","mediano","2025-05-08","");
INSERT INTO `cilindros_gas` VALUES("34","18","pequeño","2025-05-10","");
INSERT INTO `cilindros_gas` VALUES("35","18","grande","2025-05-31","");

DROP TABLE IF EXISTS contacto;

CREATE TABLE `contacto` (
  `idper` int(11) NOT NULL,
  `telefono` varchar(50) NOT NULL,
  `correo` varchar(50) NOT NULL,
  PRIMARY KEY (`idper`),
  CONSTRAINT `contacto_ibfk_1` FOREIGN KEY (`idper`) REFERENCES `personas` (`idper`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `contacto` VALUES("17","04167457788","mariass57@gmail.com");
INSERT INTO `contacto` VALUES("19","04128749394","jheanvera911@gmail.com");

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
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `datos_personales` VALUES("9","15","jhean","vera","jheanvera911@gmail.com");
INSERT INTO `datos_personales` VALUES("10","16","jhean","vera","jheanvera911@gmail.com");
INSERT INTO `datos_personales` VALUES("11","16","jhean","vera","jheanvera911@gmail.com");

DROP TABLE IF EXISTS domicilio;

CREATE TABLE `domicilio` (
  `idper` int(11) NOT NULL,
  `num_casa` varchar(15) NOT NULL,
  `centro_votacion` varchar(50) NOT NULL,
  PRIMARY KEY (`idper`),
  CONSTRAINT `domicilio_ibfk_1` FOREIGN KEY (`idper`) REFERENCES `personas` (`idper`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `domicilio` VALUES("17","29","fray nicolas de odena");
INSERT INTO `domicilio` VALUES("19","49","fray nicolas de odena");

DROP TABLE IF EXISTS educacion;

CREATE TABLE `educacion` (
  `idper` int(11) NOT NULL,
  `grado_instruccion` varchar(55) NOT NULL,
  PRIMARY KEY (`idper`),
  CONSTRAINT `educacion_ibfk_1` FOREIGN KEY (`idper`) REFERENCES `personas` (`idper`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `educacion` VALUES("17","Primaria");
INSERT INTO `educacion` VALUES("19","TSU");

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
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

INSERT INTO `estructura_cc` VALUES("11","noris","mota","1","30449257");
INSERT INTO `estructura_cc` VALUES("13","JHEAN","VERA","2","30249203");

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
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

INSERT INTO `estructura_clap` VALUES("2","maria","Seijas","1","1","88888888");
INSERT INTO `estructura_clap` VALUES("3","maria","sifontes","1","8","8529918");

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

INSERT INTO `familias` VALUES("18","17","gonzalez seijas","2025-05-04 10:52:41","2025-05-04 10:52:41");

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
) ENGINE=InnoDB AUTO_INCREMENT=47 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `integrantes_familia` VALUES("30","18","17","Jefe","1","2025-05-04 10:52:41");
INSERT INTO `integrantes_familia` VALUES("45","18","19","Hijo","0","2025-05-09 22:13:41");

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
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `personas` VALUES("17","maria isabel","seijas palcios","8526918","Femenino","1957-05-02","V","","Jefe");
INSERT INTO `personas` VALUES("19","jhean","vera","30249203","Masculino","2010-05-06","V","visual","Hijo");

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
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `preguntas_seguridad` VALUES("6","15","color","verde","deporte","beisbol");
INSERT INTO `preguntas_seguridad` VALUES("7","16","color","verde","deporte","beisbol");

DROP TABLE IF EXISTS respaldos;

CREATE TABLE `respaldos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `contenido` text NOT NULL,
  `size` int(11) NOT NULL,
  `nombre` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `fecha` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

INSERT INTO `respaldos` VALUES("8","respaldo_06-05-2025_14-41-12.sql","11928","respaldo_06-05-2025_14-41-12.sql","2025-05-06 14:41:12");
INSERT INTO `respaldos` VALUES("9","respaldo_06-05-2025_14-41-19.sql","11928","respaldopppp_06-05-2025_14-41-19.sql","2025-05-06 14:41:19");
INSERT INTO `respaldos` VALUES("10","respaldo_06-05-2025_14-41-42.sql","11928","respaldo_06-05-2025_14-41-42.sql","2025-05-06 14:41:42");
INSERT INTO `respaldos` VALUES("11","respaldo_06-05-2025_14-41-58.sql","11928","respaldo_06-05-2025_14-41-58.sql","2025-05-06 14:41:58");
INSERT INTO `respaldos` VALUES("12","respaldo_06-05-2025_14-44-17.sql","12002","respaldo_06-05-2025_14-44-17.sql","2025-05-06 14:44:17");
INSERT INTO `respaldos` VALUES("13","respaldo_06-05-2025_14-45-19.sql","11928","respaldo_06-05-2025_14-45-19.sql","2025-05-06 14:45:19");
INSERT INTO `respaldos` VALUES("14","respaldo_06-05-2025_20-53-43.sql","11928","respaldo_06-05-2025_20-53-43.sql","2025-05-06 20:53:43");
INSERT INTO `respaldos` VALUES("15","respaldo_10-05-2025_11-48-58.sql","11375","respaldo_10-05-2025_11-48-58.sql","2025-05-10 11:48:58");
INSERT INTO `respaldos` VALUES("16","respaldo_10-05-2025_12-50-11.sql","11455","respaldo_10-05-2025_12-50-11.sql","2025-05-10 12:50:11");
INSERT INTO `respaldos` VALUES("20","respaldo_31-05-2025_14-12-43.sql","10992","respaldo_31-05-2025_14-12-43.sql","2025-05-31 14:12:43");
INSERT INTO `respaldos` VALUES("21","respaldo_31-05-2025_14-18-02.sql","13319","respaldo_31-05-2025_14-18-02.sql","2025-05-31 14:18:02");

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

INSERT INTO `trabajo` VALUES("17","aseadora","ambulatorio ");
INSERT INTO `trabajo` VALUES("19","estudiante","");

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
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `usuario` VALUES("15","jhean04","$2y$10$8YcpiccUGYUtoJWX1QEZnuwzvAKF6mDycyFyzAapMQ9LVGD8Pgpwm","2","1");
INSERT INTO `usuario` VALUES("16","admin","$2y$10$6KN/roDf.aoNm7bfaZwrPu3IqF7kYhsb3Vs2CbWHi1JWMSyjWHuS6","1","1");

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

INSERT INTO `votacion` VALUES("17","SI","0006747644","0006747644","bono jose gregorio hernandez");
INSERT INTO `votacion` VALUES("19","SI","0006747644","0006747644","");

SET FOREIGN_KEY_CHECKS = 1;