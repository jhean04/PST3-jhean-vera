SET FOREIGN_KEY_CHECKS = 0;

-- EXCLUDED_TABLE_START: cilindros_gas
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
) ENGINE=InnoDB AUTO_INCREMENT=35 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `cilindros_gas` VALUES("27","18","grande","2025-05-08","");
INSERT INTO `cilindros_gas` VALUES("29","18","pequeño","2025-05-08","");
INSERT INTO `cilindros_gas` VALUES("31","18","mediano","2025-05-08","");
INSERT INTO `cilindros_gas` VALUES("34","18","pequeño","2025-05-10","");

-- EXCLUDED_TABLE_END: cilindros_gas

-- EXCLUDED_TABLE_START: contacto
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

-- EXCLUDED_TABLE_END: contacto

-- EXCLUDED_TABLE_START: datos_personales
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
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- EXCLUDED_DATA: No se insertarán datos en datos_personales (tabla excluida)

-- EXCLUDED_TABLE_END: datos_personales

-- EXCLUDED_TABLE_START: domicilio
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

-- EXCLUDED_TABLE_END: domicilio

-- EXCLUDED_TABLE_START: educacion
DROP TABLE IF EXISTS educacion;

CREATE TABLE `educacion` (
  `idper` int(11) NOT NULL,
  `grado_instruccion` varchar(55) NOT NULL,
  PRIMARY KEY (`idper`),
  CONSTRAINT `educacion_ibfk_1` FOREIGN KEY (`idper`) REFERENCES `personas` (`idper`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `educacion` VALUES("17","Primaria");
INSERT INTO `educacion` VALUES("19","TSU");

-- EXCLUDED_TABLE_END: educacion

-- EXCLUDED_TABLE_START: estructura_cc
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

-- EXCLUDED_TABLE_END: estructura_cc

-- EXCLUDED_TABLE_START: estructura_clap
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

-- EXCLUDED_TABLE_END: estructura_clap

-- EXCLUDED_TABLE_START: familias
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

-- EXCLUDED_TABLE_END: familias

-- EXCLUDED_TABLE_START: id_calle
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

-- EXCLUDED_TABLE_END: id_calle

-- EXCLUDED_TABLE_START: id_cargo_cc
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

-- EXCLUDED_TABLE_END: id_cargo_cc

-- EXCLUDED_TABLE_START: id_cargo_clap
DROP TABLE IF EXISTS id_cargo_clap;

CREATE TABLE `id_cargo_clap` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_cargo` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

INSERT INTO `id_cargo_clap` VALUES("1","líder de calle");
INSERT INTO `id_cargo_clap` VALUES("2","jefe de comunidad");

-- EXCLUDED_TABLE_END: id_cargo_clap

-- EXCLUDED_TABLE_START: integrantes_familia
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

-- EXCLUDED_TABLE_END: integrantes_familia

-- EXCLUDED_TABLE_START: personas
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

-- EXCLUDED_TABLE_END: personas

-- EXCLUDED_TABLE_START: preguntas_seguridad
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
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- EXCLUDED_DATA: No se insertarán datos en preguntas_seguridad (tabla excluida)

-- EXCLUDED_TABLE_END: preguntas_seguridad

-- EXCLUDED_TABLE_START: respaldos
DROP TABLE IF EXISTS respaldos;

CREATE TABLE `respaldos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `contenido` text NOT NULL,
  `size` int(11) NOT NULL,
  `nombre` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `fecha` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

-- EXCLUDED_DATA: No se insertarán datos en respaldos (tabla excluida)

-- EXCLUDED_TABLE_END: respaldos

-- EXCLUDED_TABLE_START: roles
DROP TABLE IF EXISTS roles;

CREATE TABLE `roles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- EXCLUDED_DATA: No se insertarán datos en roles (tabla excluida)

-- EXCLUDED_TABLE_END: roles

-- EXCLUDED_TABLE_START: trabajo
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

-- EXCLUDED_TABLE_END: trabajo

-- EXCLUDED_TABLE_START: usuario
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
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- EXCLUDED_DATA: No se insertarán datos en usuario (tabla excluida)

-- EXCLUDED_TABLE_END: usuario

-- EXCLUDED_TABLE_START: votacion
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

-- EXCLUDED_TABLE_END: votacion

SET FOREIGN_KEY_CHECKS = 1;