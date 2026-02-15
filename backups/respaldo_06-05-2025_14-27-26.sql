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
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS contacto;

CREATE TABLE `contacto` (
  `idper` int(11) NOT NULL,
  `telefono` varchar(50) NOT NULL,
  `correo` varchar(50) NOT NULL,
  PRIMARY KEY (`idper`),
  CONSTRAINT `contacto_ibfk_1` FOREIGN KEY (`idper`) REFERENCES `personas` (`idper`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `contacto` VALUES("14","04249151083","brandlima@gmail.com");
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

INSERT INTO `domicilio` VALUES("14","11","Las Malvinas");
INSERT INTO `domicilio` VALUES("17","29","fray nicolas de odena");
INSERT INTO `domicilio` VALUES("19","49","fray nicolas de odena");

DROP TABLE IF EXISTS educacion;

CREATE TABLE `educacion` (
  `idper` int(11) NOT NULL,
  `grado_instruccion` varchar(55) NOT NULL,
  PRIMARY KEY (`idper`),
  CONSTRAINT `educacion_ibfk_1` FOREIGN KEY (`idper`) REFERENCES `personas` (`idper`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `educacion` VALUES("14","TSU");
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
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `familias` VALUES("18","17","gonzalez seijas","2025-05-04 10:52:41","2025-05-04 10:52:41");
INSERT INTO `familias` VALUES("20","14","lima","2025-05-05 11:49:28","2025-05-05 11:49:28");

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
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `integrantes_familia` VALUES("30","18","17","Jefe","1","2025-05-04 10:52:41");
INSERT INTO `integrantes_familia` VALUES("37","20","14","Jefe","1","2025-05-05 11:49:28");
INSERT INTO `integrantes_familia` VALUES("38","20","19","Hijo","0","2025-05-05 11:49:46");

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
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `personas` VALUES("14","Brandon","Lima","30587359","Masculino","2003-06-10","V","","Jefe");
INSERT INTO `personas` VALUES("17","maria isabel","seijas palcios","8526918","Femenino","1957-05-02","V","","Jefe");
INSERT INTO `personas` VALUES("19","jhean","vera","30249203","Masculino","2010-05-06","V","","Hijo");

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

DROP TABLE IF EXISTS respaldos;

CREATE TABLE `respaldos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `contenido` text NOT NULL,
  `size` int(11) NOT NULL,
  `nombre` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `fecha` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

INSERT INTO `respaldos` VALUES("4","respaldo_consejo_comunal2025-05-06_14-19-23.sql","12452","respaldo_consejo_comunal2025-05-06_14-19","2025-05-06 14:19:23");
INSERT INTO `respaldos` VALUES("5","respaldo_consejo_comunal_06-05-2025_14-23-56.sql","12479","respaldo_consejo_comunal_06-05-2025_14-2","2025-05-06 14:23:56");
INSERT INTO `respaldos` VALUES("6","SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS cilindros_gas;

CREATE TABLE `cilindros_gas` (
  `id_cilindro` int(11) NOT NULL AUTO_INCREMENT,
  `id_familia` int(11) NOT NULL,
  `tipo_cilindro` enum(\'pequeño\',\'mediano\',\'grande\') NOT NULL,
  `fecha_asignacion` date NOT NULL,
  `observaciones` text DEFAULT NULL,
  PRIMARY KEY (`id_cilindro`),
  KEY `fk_familia_cilindro` (`id_familia`),
  CONSTRAINT `fk_familia_cilindro` FOREIGN KEY (`id_familia`) REFERENCES `familias` (`id_familia`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS contacto;

CREATE TABLE `contacto` (
  `idper` int(11) NOT NULL,
  `telefono` varchar(50) NOT NULL,
  `correo` varchar(50) NOT NULL,
  PRIMARY KEY (`idper`),
  CONSTRAINT `contacto_ibfk_1` FOREIGN KEY (`idper`) REFERENCES `personas` (`idper`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `contacto` VALUES(\"14\",\"04249151083\",\"brandlima@gmail.com\");
INSERT INTO `contacto` VALUES(\"17\",\"04167457788\",\"mariass57@gmail.com\");
INSERT INTO `contacto` VALUES(\"19\",\"04128749394\",\"jheanvera911@gmail.com\");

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

INSERT INTO `datos_personales` VALUES(\"7\",\"8\",\"Adrian\",\"Gonzalez\",\"gjoseadrian505@gmail.com\");
INSERT INTO `datos_personales` VALUES(\"8\",\"13\",\"brandon\",\"lima\",\"gjoseadrian505@gmail.com\");
INSERT INTO `datos_personales` VALUES(\"9\",\"15\",\"jhean\",\"vera\",\"jheanvera911@gmail.com\");

DROP TABLE IF EXISTS domicilio;

CREATE TABLE `domicilio` (
  `idper` int(11) NOT NULL,
  `num_casa` varchar(15) NOT NULL,
  `centro_votacion` varchar(50) NOT NULL,
  PRIMARY KEY (`idper`),
  CONSTRAINT `domicilio_ibfk_1` FOREIGN KEY (`idper`) REFERENCES `personas` (`idper`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `domicilio` VALUES(\"14\",\"11\",\"Las Malvinas\");
INSERT INTO `domicilio` VALUES(\"17\",\"29\",\"fray nicolas de odena\");
INSERT INTO `domicilio` VALUES(\"19\",\"49\",\"fray nicolas de odena\");

DROP TABLE IF EXISTS educacion;

CREATE TABLE `educacion` (
  `idper` int(11) NOT NULL,
  `grado_instruccion` varchar(55) NOT NULL,
  PRIMARY KEY (`idper`),
  CONSTRAINT `educacion_ibfk_1` FOREIGN KEY (`idper`) REFERENCES `personas` (`idper`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `educacion` VALUES(\"14\",\"TSU\");
INSERT INTO `educacion` VALUES(\"17\",\"Primaria\");
INSERT INTO `educacion` VALUES(\"19\",\"TSU\");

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

INSERT INTO `estructura_cc` VALUES(\"11\",\"noris\",\"mota\",\"1\",\"30449257\");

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

INSERT INTO `estructura_clap` VALUES(\"2\",\"maria\",\"Seijas\",\"1\",\"1\",\"88888888\");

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
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `familias` VALUES(\"18\",\"17\",\"gonzalez seijas\",\"2025-05-04 10:52:41\",\"2025-05-04 10:52:41\");
INSERT INTO `familias` VALUES(\"20\",\"14\",\"lima\",\"2025-05-05 11:49:28\",\"2025-05-05 11:49:28\");

DROP TABLE IF EXISTS id_calle;

CREATE TABLE `id_calle` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_calle` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

INSERT INTO `id_calle` VALUES(\"1\",\"calle san dieguito \");
INSERT INTO `id_calle` VALUES(\"2\",\"calle cruz verde\");
INSERT INTO `id_calle` VALUES(\"3\",\"calle hueco lindo\");
INSERT INTO `id_calle` VALUES(\"4\",\"calle la cancha\");
INSERT INTO `id_calle` VALUES(\"5\",\"calle nueva\");
INSERT INTO `id_calle` VALUES(\"6\",\"calle el merey\");
INSERT INTO `id_calle` VALUES(\"7\",\"calle los aceites\");
INSERT INTO `id_calle` VALUES(\"8\",\"calle la granja\");
INSERT INTO `id_calle` VALUES(\"9\",\"calle el roble\");
INSERT INTO `id_calle` VALUES(\"10\",\"calle giraldot\");

DROP TABLE IF EXISTS id_cargo_cc;

CREATE TABLE `id_cargo_cc` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_cargo` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

INSERT INTO `id_cargo_cc` VALUES(\"1\",\"comisión electoral \");
INSERT INTO `id_cargo_cc` VALUES(\"2\",\"administrativo\");
INSERT INTO `id_cargo_cc` VALUES(\"3\",\"contralor social\");
INSERT INTO `id_cargo_cc` VALUES(\"4\",\"unidad financiera\");

DROP TABLE IF EXISTS id_cargo_clap;

CREATE TABLE `id_cargo_clap` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_cargo` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

INSERT INTO `id_cargo_clap` VALUES(\"1\",\"líder de calle\");
INSERT INTO `id_cargo_clap` VALUES(\"2\",\"jefe de comunidad\");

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
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `integrantes_familia` VALUES(\"30\",\"18\",\"17\",\"Jefe\",\"1\",\"2025-05-04 10:52:41\");
INSERT INTO `integrantes_familia` VALUES(\"37\",\"20\",\"14\",\"Jefe\",\"1\",\"2025-05-05 11:49:28\");
INSERT INTO `integrantes_familia` VALUES(\"38\",\"20\",\"19\",\"Hijo\",\"0\",\"2025-05-05 11:49:46\");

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
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `personas` VALUES(\"14\",\"Brandon\",\"Lima\",\"30587359\",\"Masculino\",\"2003-06-10\",\"V\",\"\",\"Jefe\");
INSERT INTO `personas` VALUES(\"17\",\"maria isabel\",\"seijas palcios\",\"8526918\",\"Femenino\",\"1957-05-02\",\"V\",\"\",\"Jefe\");
INSERT INTO `personas` VALUES(\"19\",\"jhean\",\"vera\",\"30249203\",\"Masculino\",\"2010-05-06\",\"V\",\"\",\"Hijo\");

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

INSERT INTO `preguntas_seguridad` VALUES(\"1\",\"8\",\"nombre de mi perro\",\"ares\",\"color fav\",\"morado\");
INSERT INTO `preguntas_seguridad` VALUES(\"2\",\"13\",\"nombre de mi perro\",\"ares\",\"color fav\",\"morado\");
INSERT INTO `preguntas_seguridad` VALUES(\"6\",\"15\",\"color\",\"verde\",\"deporte\",\"beisbol\");

DROP TABLE IF EXISTS respaldos;

CREATE TABLE `respaldos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `contenido` text NOT NULL,
  `size` int(11) NOT NULL,
  `nombre` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `fecha` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

INSERT INTO `respaldos` VALUES(\"4\",\"respaldo_consejo_comunal2025-05-06_14-19-23.sql\",\"12452\",\"respaldo_consejo_comunal2025-05-06_14-19\",\"2025-05-06 14:19:23\");
INSERT INTO `respaldos` VALUES(\"5\",\"respaldo_consejo_comunal_06-05-2025_14-23-56.sql\",\"12479\",\"respaldo_consejo_comunal_06-05-2025_14-2\",\"2025-05-06 14:23:56\");

DROP TABLE IF EXISTS roles;

CREATE TABLE `roles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `roles` VALUES(\"1\",\"Administrador\");
INSERT INTO `roles` VALUES(\"2\",\"Usuario\");

DROP TABLE IF EXISTS trabajo;

CREATE TABLE `trabajo` (
  `idper` int(11) NOT NULL,
  `ocupacion` varchar(55) NOT NULL,
  `lugar_trabajo` varchar(55) NOT NULL,
  PRIMARY KEY (`idper`),
  CONSTRAINT `trabajo_ibfk_1` FOREIGN KEY (`idper`) REFERENCES `personas` (`idper`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `trabajo` VALUES(\"14\",\"Desocupado\",\"\");
INSERT INTO `trabajo` VALUES(\"17\",\"aseadora\",\"ambulatorio juan de dios holsquins\");
INSERT INTO `trabajo` VALUES(\"19\",\"estudiante\",\"\");

DROP TABLE IF EXISTS usuario;

CREATE TABLE `usuario` (
  `id_usuario` int(11) NOT NULL AUTO_INCREMENT,
  `usuario` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `id_rol` int(11) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0 COMMENT \'0=inactivo, 1=activo, 2=pendiente datos\',
  PRIMARY KEY (`id_usuario`),
  KEY `fk_rol` (`id_rol`),
  CONSTRAINT `fk_rol` FOREIGN KEY (`id_rol`) REFERENCES `roles` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `usuario` VALUES(\"8\",\"jose20\",\"$2y$10$p562EKi50ogMaMxIBatryeGy9CsPQ.u2vW8EKbc7FmIKnenjjy.NW\",\"1\",\"1\");
INSERT INTO `usuario` VALUES(\"13\",\"brand20k\",\"$2y$10$kFLpXSY0THPkIYeh/ss/JuvnjQP7.YqKPtkfnhkmAZlF0mq9POed6\",\"1\",\"1\");
INSERT INTO `usuario` VALUES(\"15\",\"jhean04\",\"$2y$10$EN4vPbLxsLXxG4BniuXocOy00yNWYyjnACPcd.N.rIGbbfhalZ42O\",\"2\",\"1\");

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

INSERT INTO `votacion` VALUES(\"14\",\"SI\",\"\",\"\",\"Ninguno\");
INSERT INTO `votacion` VALUES(\"17\",\"SI\",\"0006747644\",\"0006747644\",\"bono jose gregorio hernandez\");
INSERT INTO `votacion` VALUES(\"19\",\"SI\",\"0006747644\",\"0006747644\",\"\");

SET FOREIGN_KEY_CHECKS = 1;","0","respaldo_consejo_comunal_06-05-2025_14-2","2025-05-06 14:25:26");
INSERT INTO `respaldos` VALUES("7","SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS cilindros_gas;

CREATE TABLE `cilindros_gas` (
  `id_cilindro` int(11) NOT NULL AUTO_INCREMENT,
  `id_familia` int(11) NOT NULL,
  `tipo_cilindro` enum(\'pequeño\',\'mediano\',\'grande\') NOT NULL,
  `fecha_asignacion` date NOT NULL,
  `observaciones` text DEFAULT NULL,
  PRIMARY KEY (`id_cilindro`),
  KEY `fk_familia_cilindro` (`id_familia`),
  CONSTRAINT `fk_familia_cilindro` FOREIGN KEY (`id_familia`) REFERENCES `familias` (`id_familia`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS contacto;

CREATE TABLE `contacto` (
  `idper` int(11) NOT NULL,
  `telefono` varchar(50) NOT NULL,
  `correo` varchar(50) NOT NULL,
  PRIMARY KEY (`idper`),
  CONSTRAINT `contacto_ibfk_1` FOREIGN KEY (`idper`) REFERENCES `personas` (`idper`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `contacto` VALUES(\"14\",\"04249151083\",\"brandlima@gmail.com\");
INSERT INTO `contacto` VALUES(\"17\",\"04167457788\",\"mariass57@gmail.com\");
INSERT INTO `contacto` VALUES(\"19\",\"04128749394\",\"jheanvera911@gmail.com\");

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

INSERT INTO `datos_personales` VALUES(\"7\",\"8\",\"Adrian\",\"Gonzalez\",\"gjoseadrian505@gmail.com\");
INSERT INTO `datos_personales` VALUES(\"8\",\"13\",\"brandon\",\"lima\",\"gjoseadrian505@gmail.com\");
INSERT INTO `datos_personales` VALUES(\"9\",\"15\",\"jhean\",\"vera\",\"jheanvera911@gmail.com\");

DROP TABLE IF EXISTS domicilio;

CREATE TABLE `domicilio` (
  `idper` int(11) NOT NULL,
  `num_casa` varchar(15) NOT NULL,
  `centro_votacion` varchar(50) NOT NULL,
  PRIMARY KEY (`idper`),
  CONSTRAINT `domicilio_ibfk_1` FOREIGN KEY (`idper`) REFERENCES `personas` (`idper`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `domicilio` VALUES(\"14\",\"11\",\"Las Malvinas\");
INSERT INTO `domicilio` VALUES(\"17\",\"29\",\"fray nicolas de odena\");
INSERT INTO `domicilio` VALUES(\"19\",\"49\",\"fray nicolas de odena\");

DROP TABLE IF EXISTS educacion;

CREATE TABLE `educacion` (
  `idper` int(11) NOT NULL,
  `grado_instruccion` varchar(55) NOT NULL,
  PRIMARY KEY (`idper`),
  CONSTRAINT `educacion_ibfk_1` FOREIGN KEY (`idper`) REFERENCES `personas` (`idper`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `educacion` VALUES(\"14\",\"TSU\");
INSERT INTO `educacion` VALUES(\"17\",\"Primaria\");
INSERT INTO `educacion` VALUES(\"19\",\"TSU\");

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

INSERT INTO `estructura_cc` VALUES(\"11\",\"noris\",\"mota\",\"1\",\"30449257\");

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

INSERT INTO `estructura_clap` VALUES(\"2\",\"maria\",\"Seijas\",\"1\",\"1\",\"88888888\");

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
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `familias` VALUES(\"18\",\"17\",\"gonzalez seijas\",\"2025-05-04 10:52:41\",\"2025-05-04 10:52:41\");
INSERT INTO `familias` VALUES(\"20\",\"14\",\"lima\",\"2025-05-05 11:49:28\",\"2025-05-05 11:49:28\");

DROP TABLE IF EXISTS id_calle;

CREATE TABLE `id_calle` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_calle` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

INSERT INTO `id_calle` VALUES(\"1\",\"calle san dieguito \");
INSERT INTO `id_calle` VALUES(\"2\",\"calle cruz verde\");
INSERT INTO `id_calle` VALUES(\"3\",\"calle hueco lindo\");
INSERT INTO `id_calle` VALUES(\"4\",\"calle la cancha\");
INSERT INTO `id_calle` VALUES(\"5\",\"calle nueva\");
INSERT INTO `id_calle` VALUES(\"6\",\"calle el merey\");
INSERT INTO `id_calle` VALUES(\"7\",\"calle los aceites\");
INSERT INTO `id_calle` VALUES(\"8\",\"calle la granja\");
INSERT INTO `id_calle` VALUES(\"9\",\"calle el roble\");
INSERT INTO `id_calle` VALUES(\"10\",\"calle giraldot\");

DROP TABLE IF EXISTS id_cargo_cc;

CREATE TABLE `id_cargo_cc` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_cargo` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

INSERT INTO `id_cargo_cc` VALUES(\"1\",\"comisión electoral \");
INSERT INTO `id_cargo_cc` VALUES(\"2\",\"administrativo\");
INSERT INTO `id_cargo_cc` VALUES(\"3\",\"contralor social\");
INSERT INTO `id_cargo_cc` VALUES(\"4\",\"unidad financiera\");

DROP TABLE IF EXISTS id_cargo_clap;

CREATE TABLE `id_cargo_clap` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre_cargo` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

INSERT INTO `id_cargo_clap` VALUES(\"1\",\"líder de calle\");
INSERT INTO `id_cargo_clap` VALUES(\"2\",\"jefe de comunidad\");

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
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `integrantes_familia` VALUES(\"30\",\"18\",\"17\",\"Jefe\",\"1\",\"2025-05-04 10:52:41\");
INSERT INTO `integrantes_familia` VALUES(\"37\",\"20\",\"14\",\"Jefe\",\"1\",\"2025-05-05 11:49:28\");
INSERT INTO `integrantes_familia` VALUES(\"38\",\"20\",\"19\",\"Hijo\",\"0\",\"2025-05-05 11:49:46\");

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
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `personas` VALUES(\"14\",\"Brandon\",\"Lima\",\"30587359\",\"Masculino\",\"2003-06-10\",\"V\",\"\",\"Jefe\");
INSERT INTO `personas` VALUES(\"17\",\"maria isabel\",\"seijas palcios\",\"8526918\",\"Femenino\",\"1957-05-02\",\"V\",\"\",\"Jefe\");
INSERT INTO `personas` VALUES(\"19\",\"jhean\",\"vera\",\"30249203\",\"Masculino\",\"2010-05-06\",\"V\",\"\",\"Hijo\");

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

INSERT INTO `preguntas_seguridad` VALUES(\"1\",\"8\",\"nombre de mi perro\",\"ares\",\"color fav\",\"morado\");
INSERT INTO `preguntas_seguridad` VALUES(\"2\",\"13\",\"nombre de mi perro\",\"ares\",\"color fav\",\"morado\");
INSERT INTO `preguntas_seguridad` VALUES(\"6\",\"15\",\"color\",\"verde\",\"deporte\",\"beisbol\");

DROP TABLE IF EXISTS respaldos;

CREATE TABLE `respaldos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `contenido` text NOT NULL,
  `size` int(11) NOT NULL,
  `nombre` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `fecha` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;

INSERT INTO `respaldos` VALUES(\"4\",\"respaldo_consejo_comunal2025-05-06_14-19-23.sql\",\"12452\",\"respaldo_consejo_comunal2025-05-06_14-19\",\"2025-05-06 14:19:23\");
INSERT INTO `respaldos` VALUES(\"5\",\"respaldo_consejo_comunal_06-05-2025_14-23-56.sql\",\"12479\",\"respaldo_consejo_comunal_06-05-2025_14-2\",\"2025-05-06 14:23:56\");
INSERT INTO `respaldos` VALUES(\"6\",\"SET FOREIGN_KEY_CHECKS = 0;\\n\\nDROP TABLE IF EXISTS cilindros_gas;\\n\\nCREATE TABLE `cilindros_gas` (\\n  `id_cilindro` int(11) NOT NULL AUTO_INCREMENT,\\n  `id_familia` int(11) NOT NULL,\\n  `tipo_cilindro` enum(\\\'pequeño\\\',\\\'mediano\\\',\\\'grande\\\') NOT NULL,\\n  `fecha_asignacion` date NOT NULL,\\n  `observaciones` text DEFAULT NULL,\\n  PRIMARY KEY (`id_cilindro`),\\n  KEY `fk_familia_cilindro` (`id_familia`),\\n  CONSTRAINT `fk_familia_cilindro` FOREIGN KEY (`id_familia`) REFERENCES `familias` (`id_familia`) ON DELETE CASCADE\\n) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;\\n\\n\\nDROP TABLE IF EXISTS contacto;\\n\\nCREATE TABLE `contacto` (\\n  `idper` int(11) NOT NULL,\\n  `telefono` varchar(50) NOT NULL,\\n  `correo` varchar(50) NOT NULL,\\n  PRIMARY KEY (`idper`),\\n  CONSTRAINT `contacto_ibfk_1` FOREIGN KEY (`idper`) REFERENCES `personas` (`idper`)\\n) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;\\n\\nINSERT INTO `contacto` VALUES(\\\"14\\\",\\\"04249151083\\\",\\\"brandlima@gmail.com\\\");\\nINSERT INTO `contacto` VALUES(\\\"17\\\",\\\"04167457788\\\",\\\"mariass57@gmail.com\\\");\\nINSERT INTO `contacto` VALUES(\\\"19\\\",\\\"04128749394\\\",\\\"jheanvera911@gmail.com\\\");\\n\\nDROP TABLE IF EXISTS datos_personales;\\n\\nCREATE TABLE `datos_personales` (\\n  `id_datos` int(11) NOT NULL AUTO_INCREMENT,\\n  `id_usuario` int(11) NOT NULL,\\n  `nombre` varchar(100) NOT NULL,\\n  `apellido` varchar(100) NOT NULL,\\n  `correo` varchar(255) NOT NULL,\\n  PRIMARY KEY (`id_datos`),\\n  KEY `fk_usuario_datos` (`id_usuario`),\\n  CONSTRAINT `fk_usuario_datos` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`) ON DELETE CASCADE\\n) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;\\n\\nINSERT INTO `datos_personales` VALUES(\\\"7\\\",\\\"8\\\",\\\"Adrian\\\",\\\"Gonzalez\\\",\\\"gjoseadrian505@gmail.com\\\");\\nINSERT INTO `datos_personales` VALUES(\\\"8\\\",\\\"13\\\",\\\"brandon\\\",\\\"lima\\\",\\\"gjoseadrian505@gmail.com\\\");\\nINSERT INTO `datos_personales` VALUES(\\\"9\\\",\\\"15\\\",\\\"jhean\\\",\\\"vera\\\",\\\"jheanvera911@gmail.com\\\");\\n\\nDROP TABLE IF EXISTS domicilio;\\n\\nCREATE TABLE `domicilio` (\\n  `idper` int(11) NOT NULL,\\n  `num_casa` varchar(15) NOT NULL,\\n  `centro_votacion` varchar(50) NOT NULL,\\n  PRIMARY KEY (`idper`),\\n  CONSTRAINT `domicilio_ibfk_1` FOREIGN KEY (`idper`) REFERENCES `personas` (`idper`)\\n) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;\\n\\nINSERT INTO `domicilio` VALUES(\\\"14\\\",\\\"11\\\",\\\"Las Malvinas\\\");\\nINSERT INTO `domicilio` VALUES(\\\"17\\\",\\\"29\\\",\\\"fray nicolas de odena\\\");\\nINSERT INTO `domicilio` VALUES(\\\"19\\\",\\\"49\\\",\\\"fray nicolas de odena\\\");\\n\\nDROP TABLE IF EXISTS educacion;\\n\\nCREATE TABLE `educacion` (\\n  `idper` int(11) NOT NULL,\\n  `grado_instruccion` varchar(55) NOT NULL,\\n  PRIMARY KEY (`idper`),\\n  CONSTRAINT `educacion_ibfk_1` FOREIGN KEY (`idper`) REFERENCES `personas` (`idper`)\\n) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;\\n\\nINSERT INTO `educacion` VALUES(\\\"14\\\",\\\"TSU\\\");\\nINSERT INTO `educacion` VALUES(\\\"17\\\",\\\"Primaria\\\");\\nINSERT INTO `educacion` VALUES(\\\"19\\\",\\\"TSU\\\");\\n\\nDROP TABLE IF EXISTS estructura_cc;\\n\\nCREATE TABLE `estructura_cc` (\\n  `id` int(11) NOT NULL AUTO_INCREMENT,\\n  `nombres` varchar(50) NOT NULL,\\n  `apellidos` varchar(50) NOT NULL,\\n  `cargo_cc` int(11) NOT NULL,\\n  `cedula` varchar(50) NOT NULL,\\n  PRIMARY KEY (`id`),\\n  KEY `cargo_cc` (`cargo_cc`),\\n  CONSTRAINT `estructura_cc_ibfk_1` FOREIGN KEY (`cargo_cc`) REFERENCES `id_cargo_cc` (`id`) ON DELETE CASCADE ON UPDATE CASCADE\\n) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;\\n\\nINSERT INTO `estructura_cc` VALUES(\\\"11\\\",\\\"noris\\\",\\\"mota\\\",\\\"1\\\",\\\"30449257\\\");\\n\\nDROP TABLE IF EXISTS estructura_clap;\\n\\nCREATE TABLE `estructura_clap` (\\n  `id` int(11) NOT NULL AUTO_INCREMENT,\\n  `nombres` varchar(50) NOT NULL,\\n  `apellidos` varchar(50) NOT NULL,\\n  `cargo_clap` int(11) NOT NULL,\\n  `calle` int(11) NOT NULL,\\n  `cedula` varchar(50) NOT NULL,\\n  PRIMARY KEY (`id`),\\n  KEY `cargo_clap` (`cargo_clap`),\\n  KEY `calle` (`calle`),\\n  CONSTRAINT `estructura_clap_ibfk_1` FOREIGN KEY (`cargo_clap`) REFERENCES `id_cargo_clap` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,\\n  CONSTRAINT `estructura_clap_ibfk_2` FOREIGN KEY (`calle`) REFERENCES `id_calle` (`id`) ON DELETE CASCADE ON UPDATE CASCADE\\n) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;\\n\\nINSERT INTO `estructura_clap` VALUES(\\\"2\\\",\\\"maria\\\",\\\"Seijas\\\",\\\"1\\\",\\\"1\\\",\\\"88888888\\\");\\n\\nDROP TABLE IF EXISTS familias;\\n\\nCREATE TABLE `familias` (\\n  `id_familia` int(11) NOT NULL AUTO_INCREMENT,\\n  `id_jefe_familia` int(11) NOT NULL,\\n  `nombre_familia` varchar(100) DEFAULT NULL,\\n  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),\\n  `fecha_actualizacion` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),\\n  PRIMARY KEY (`id_familia`),\\n  KEY `fk_jefe_familia_persona` (`id_jefe_familia`),\\n  CONSTRAINT `fk_jefe_familia_persona` FOREIGN KEY (`id_jefe_familia`) REFERENCES `personas` (`idper`) ON DELETE CASCADE\\n) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;\\n\\nINSERT INTO `familias` VALUES(\\\"18\\\",\\\"17\\\",\\\"gonzalez seijas\\\",\\\"2025-05-04 10:52:41\\\",\\\"2025-05-04 10:52:41\\\");\\nINSERT INTO `familias` VALUES(\\\"20\\\",\\\"14\\\",\\\"lima\\\",\\\"2025-05-05 11:49:28\\\",\\\"2025-05-05 11:49:28\\\");\\n\\nDROP TABLE IF EXISTS id_calle;\\n\\nCREATE TABLE `id_calle` (\\n  `id` int(11) NOT NULL AUTO_INCREMENT,\\n  `nombre_calle` varchar(50) NOT NULL,\\n  PRIMARY KEY (`id`)\\n) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;\\n\\nINSERT INTO `id_calle` VALUES(\\\"1\\\",\\\"calle san dieguito \\\");\\nINSERT INTO `id_calle` VALUES(\\\"2\\\",\\\"calle cruz verde\\\");\\nINSERT INTO `id_calle` VALUES(\\\"3\\\",\\\"calle hueco lindo\\\");\\nINSERT INTO `id_calle` VALUES(\\\"4\\\",\\\"calle la cancha\\\");\\nINSERT INTO `id_calle` VALUES(\\\"5\\\",\\\"calle nueva\\\");\\nINSERT INTO `id_calle` VALUES(\\\"6\\\",\\\"calle el merey\\\");\\nINSERT INTO `id_calle` VALUES(\\\"7\\\",\\\"calle los aceites\\\");\\nINSERT INTO `id_calle` VALUES(\\\"8\\\",\\\"calle la granja\\\");\\nINSERT INTO `id_calle` VALUES(\\\"9\\\",\\\"calle el roble\\\");\\nINSERT INTO `id_calle` VALUES(\\\"10\\\",\\\"calle giraldot\\\");\\n\\nDROP TABLE IF EXISTS id_cargo_cc;\\n\\nCREATE TABLE `id_cargo_cc` (\\n  `id` int(11) NOT NULL AUTO_INCREMENT,\\n  `nombre_cargo` varchar(50) NOT NULL,\\n  PRIMARY KEY (`id`)\\n) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;\\n\\nINSERT INTO `id_cargo_cc` VALUES(\\\"1\\\",\\\"comisión electoral \\\");\\nINSERT INTO `id_cargo_cc` VALUES(\\\"2\\\",\\\"administrativo\\\");\\nINSERT INTO `id_cargo_cc` VALUES(\\\"3\\\",\\\"contralor social\\\");\\nINSERT INTO `id_cargo_cc` VALUES(\\\"4\\\",\\\"unidad financiera\\\");\\n\\nDROP TABLE IF EXISTS id_cargo_clap;\\n\\nCREATE TABLE `id_cargo_clap` (\\n  `id` int(11) NOT NULL AUTO_INCREMENT,\\n  `nombre_cargo` varchar(50) NOT NULL,\\n  PRIMARY KEY (`id`)\\n) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;\\n\\nINSERT INTO `id_cargo_clap` VALUES(\\\"1\\\",\\\"líder de calle\\\");\\nINSERT INTO `id_cargo_clap` VALUES(\\\"2\\\",\\\"jefe de comunidad\\\");\\n\\nDROP TABLE IF EXISTS integrantes_familia;\\n\\nCREATE TABLE `integrantes_familia` (\\n  `id_integrante` int(11) NOT NULL AUTO_INCREMENT,\\n  `id_familia` int(11) NOT NULL,\\n  `id_persona` int(11) NOT NULL,\\n  `parentesco` varchar(50) NOT NULL,\\n  `es_jefe` tinyint(1) NOT NULL DEFAULT 0,\\n  `fecha_alta` timestamp NOT NULL DEFAULT current_timestamp(),\\n  PRIMARY KEY (`id_integrante`),\\n  UNIQUE KEY `unique_persona_familia` (`id_persona`,`id_familia`),\\n  KEY `fk_familia_integrante` (`id_familia`),\\n  CONSTRAINT `fk_familia_integrante` FOREIGN KEY (`id_familia`) REFERENCES `familias` (`id_familia`) ON DELETE CASCADE,\\n  CONSTRAINT `fk_persona_integrante` FOREIGN KEY (`id_persona`) REFERENCES `personas` (`idper`) ON DELETE CASCADE\\n) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;\\n\\nINSERT INTO `integrantes_familia` VALUES(\\\"30\\\",\\\"18\\\",\\\"17\\\",\\\"Jefe\\\",\\\"1\\\",\\\"2025-05-04 10:52:41\\\");\\nINSERT INTO `integrantes_familia` VALUES(\\\"37\\\",\\\"20\\\",\\\"14\\\",\\\"Jefe\\\",\\\"1\\\",\\\"2025-05-05 11:49:28\\\");\\nINSERT INTO `integrantes_familia` VALUES(\\\"38\\\",\\\"20\\\",\\\"19\\\",\\\"Hijo\\\",\\\"0\\\",\\\"2025-05-05 11:49:46\\\");\\n\\nDROP TABLE IF EXISTS personas;\\n\\nCREATE TABLE `personas` (\\n  `idper` int(11) NOT NULL AUTO_INCREMENT,\\n  `nombre` varchar(50) NOT NULL,\\n  `apellido` varchar(50) NOT NULL,\\n  `cedula` varchar(50) NOT NULL,\\n  `genero` varchar(50) NOT NULL,\\n  `fechaN` date NOT NULL,\\n  `nacionalidad` varchar(150) NOT NULL,\\n  `discapacidad` varchar(55) NOT NULL,\\n  `parentesco` varchar(50) DEFAULT NULL,\\n  PRIMARY KEY (`idper`)\\n) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;\\n\\nINSERT INTO `personas` VALUES(\\\"14\\\",\\\"Brandon\\\",\\\"Lima\\\",\\\"30587359\\\",\\\"Masculino\\\",\\\"2003-06-10\\\",\\\"V\\\",\\\"\\\",\\\"Jefe\\\");\\nINSERT INTO `personas` VALUES(\\\"17\\\",\\\"maria isabel\\\",\\\"seijas palcios\\\",\\\"8526918\\\",\\\"Femenino\\\",\\\"1957-05-02\\\",\\\"V\\\",\\\"\\\",\\\"Jefe\\\");\\nINSERT INTO `personas` VALUES(\\\"19\\\",\\\"jhean\\\",\\\"vera\\\",\\\"30249203\\\",\\\"Masculino\\\",\\\"2010-05-06\\\",\\\"V\\\",\\\"\\\",\\\"Hijo\\\");\\n\\nDROP TABLE IF EXISTS preguntas_seguridad;\\n\\nCREATE TABLE `preguntas_seguridad` (\\n  `id_pregunta` int(11) NOT NULL AUTO_INCREMENT,\\n  `id_usuario` int(11) NOT NULL,\\n  `pregunta1` varchar(255) NOT NULL,\\n  `respuesta1` varchar(255) NOT NULL,\\n  `pregunta2` varchar(255) NOT NULL,\\n  `respuesta2` varchar(255) NOT NULL,\\n  PRIMARY KEY (`id_pregunta`),\\n  UNIQUE KEY `unique_usuario` (`id_usuario`),\\n  CONSTRAINT `fk_usuario_preguntas` FOREIGN KEY (`id_usuario`) REFERENCES `usuario` (`id_usuario`) ON DELETE CASCADE\\n) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;\\n\\nINSERT INTO `preguntas_seguridad` VALUES(\\\"1\\\",\\\"8\\\",\\\"nombre de mi perro\\\",\\\"ares\\\",\\\"color fav\\\",\\\"morado\\\");\\nINSERT INTO `preguntas_seguridad` VALUES(\\\"2\\\",\\\"13\\\",\\\"nombre de mi perro\\\",\\\"ares\\\",\\\"color fav\\\",\\\"morado\\\");\\nINSERT INTO `preguntas_seguridad` VALUES(\\\"6\\\",\\\"15\\\",\\\"color\\\",\\\"verde\\\",\\\"deporte\\\",\\\"beisbol\\\");\\n\\nDROP TABLE IF EXISTS respaldos;\\n\\nCREATE TABLE `respaldos` (\\n  `id` int(11) NOT NULL AUTO_INCREMENT,\\n  `contenido` text NOT NULL,\\n  `size` int(11) NOT NULL,\\n  `nombre` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,\\n  `fecha` datetime NOT NULL DEFAULT current_timestamp(),\\n  PRIMARY KEY (`id`)\\n) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8 COLLATE=utf8_spanish2_ci;\\n\\nINSERT INTO `respaldos` VALUES(\\\"4\\\",\\\"respaldo_consejo_comunal2025-05-06_14-19-23.sql\\\",\\\"12452\\\",\\\"respaldo_consejo_comunal2025-05-06_14-19\\\",\\\"2025-05-06 14:19:23\\\");\\nINSERT INTO `respaldos` VALUES(\\\"5\\\",\\\"respaldo_consejo_comunal_06-05-2025_14-23-56.sql\\\",\\\"12479\\\",\\\"respaldo_consejo_comunal_06-05-2025_14-2\\\",\\\"2025-05-06 14:23:56\\\");\\n\\nDROP TABLE IF EXISTS roles;\\n\\nCREATE TABLE `roles` (\\n  `id` int(11) NOT NULL AUTO_INCREMENT,\\n  `nombre` varchar(50) NOT NULL,\\n  PRIMARY KEY (`id`)\\n) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;\\n\\nINSERT INTO `roles` VALUES(\\\"1\\\",\\\"Administrador\\\");\\nINSERT INTO `roles` VALUES(\\\"2\\\",\\\"Usuario\\\");\\n\\nDROP TABLE IF EXISTS trabajo;\\n\\nCREATE TABLE `trabajo` (\\n  `idper` int(11) NOT NULL,\\n  `ocupacion` varchar(55) NOT NULL,\\n  `lugar_trabajo` varchar(55) NOT NULL,\\n  PRIMARY KEY (`idper`),\\n  CONSTRAINT `trabajo_ibfk_1` FOREIGN KEY (`idper`) REFERENCES `personas` (`idper`)\\n) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;\\n\\nINSERT INTO `trabajo` VALUES(\\\"14\\\",\\\"Desocupado\\\",\\\"\\\");\\nINSERT INTO `trabajo` VALUES(\\\"17\\\",\\\"aseadora\\\",\\\"ambulatorio juan de dios holsquins\\\");\\nINSERT INTO `trabajo` VALUES(\\\"19\\\",\\\"estudiante\\\",\\\"\\\");\\n\\nDROP TABLE IF EXISTS usuario;\\n\\nCREATE TABLE `usuario` (\\n  `id_usuario` int(11) NOT NULL AUTO_INCREMENT,\\n  `usuario` varchar(100) NOT NULL,\\n  `password` varchar(255) NOT NULL,\\n  `id_rol` int(11) DEFAULT NULL,\\n  `status` tinyint(1) NOT NULL DEFAULT 0 COMMENT \\\'0=inactivo, 1=activo, 2=pendiente datos\\\',\\n  PRIMARY KEY (`id_usuario`),\\n  KEY `fk_rol` (`id_rol`),\\n  CONSTRAINT `fk_rol` FOREIGN KEY (`id_rol`) REFERENCES `roles` (`id`)\\n) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;\\n\\nINSERT INTO `usuario` VALUES(\\\"8\\\",\\\"jose20\\\",\\\"$2y$10$p562EKi50ogMaMxIBatryeGy9CsPQ.u2vW8EKbc7FmIKnenjjy.NW\\\",\\\"1\\\",\\\"1\\\");\\nINSERT INTO `usuario` VALUES(\\\"13\\\",\\\"brand20k\\\",\\\"$2y$10$kFLpXSY0THPkIYeh/ss/JuvnjQP7.YqKPtkfnhkmAZlF0mq9POed6\\\",\\\"1\\\",\\\"1\\\");\\nINSERT INTO `usuario` VALUES(\\\"15\\\",\\\"jhean04\\\",\\\"$2y$10$EN4vPbLxsLXxG4BniuXocOy00yNWYyjnACPcd.N.rIGbbfhalZ42O\\\",\\\"2\\\",\\\"1\\\");\\n\\nDROP TABLE IF EXISTS votacion;\\n\\nCREATE TABLE `votacion` (\\n  `idper` int(11) NOT NULL,\\n  `carnet` varchar(5) NOT NULL,\\n  `serial` varchar(55) NOT NULL,\\n  `codigo` varchar(55) NOT NULL,\\n  `beneficios` varchar(55) NOT NULL,\\n  PRIMARY KEY (`idper`),\\n  CONSTRAINT `votacion_ibfk_1` FOREIGN KEY (`idper`) REFERENCES `personas` (`idper`)\\n) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;\\n\\nINSERT INTO `votacion` VALUES(\\\"14\\\",\\\"SI\\\",\\\"\\\",\\\"\\\",\\\"Ninguno\\\");\\nINSERT INTO `votacion` VALUES(\\\"17\\\",\\\"SI\\\",\\\"0006747644\\\",\\\"0006747644\\\",\\\"bono jose gregorio hernandez\\\");\\nINSERT INTO `votacion` VALUES(\\\"19\\\",\\\"SI\\\",\\\"0006747644\\\",\\\"0006747644\\\",\\\"\\\");\\n\\nSET FOREIGN_KEY_CHECKS = 1;\",\"0\",\"respaldo_consejo_comunal_06-05-2025_14-2\",\"2025-05-06 14:25:26\");

DROP TABLE IF EXISTS roles;

CREATE TABLE `roles` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `roles` VALUES(\"1\",\"Administrador\");
INSERT INTO `roles` VALUES(\"2\",\"Usuario\");

DROP TABLE IF EXISTS trabajo;

CREATE TABLE `trabajo` (
  `idper` int(11) NOT NULL,
  `ocupacion` varchar(55) NOT NULL,
  `lugar_trabajo` varchar(55) NOT NULL,
  PRIMARY KEY (`idper`),
  CONSTRAINT `trabajo_ibfk_1` FOREIGN KEY (`idper`) REFERENCES `personas` (`idper`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

INSERT INTO `trabajo` VALUES(\"14\",\"Desocupado\",\"\");
INSERT INTO `trabajo` VALUES(\"17\",\"aseadora\",\"ambulatorio juan de dios holsquins\");
INSERT INTO `trabajo` VALUES(\"19\",\"estudiante\",\"\");

DROP TABLE IF EXISTS usuario;

CREATE TABLE `usuario` (
  `id_usuario` int(11) NOT NULL AUTO_INCREMENT,
  `usuario` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `id_rol` int(11) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0 COMMENT \'0=inactivo, 1=activo, 2=pendiente datos\',
  PRIMARY KEY (`id_usuario`),
  KEY `fk_rol` (`id_rol`),
  CONSTRAINT `fk_rol` FOREIGN KEY (`id_rol`) REFERENCES `roles` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `usuario` VALUES(\"8\",\"jose20\",\"$2y$10$p562EKi50ogMaMxIBatryeGy9CsPQ.u2vW8EKbc7FmIKnenjjy.NW\",\"1\",\"1\");
INSERT INTO `usuario` VALUES(\"13\",\"brand20k\",\"$2y$10$kFLpXSY0THPkIYeh/ss/JuvnjQP7.YqKPtkfnhkmAZlF0mq9POed6\",\"1\",\"1\");
INSERT INTO `usuario` VALUES(\"15\",\"jhean04\",\"$2y$10$EN4vPbLxsLXxG4BniuXocOy00yNWYyjnACPcd.N.rIGbbfhalZ42O\",\"2\",\"1\");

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

INSERT INTO `votacion` VALUES(\"14\",\"SI\",\"\",\"\",\"Ninguno\");
INSERT INTO `votacion` VALUES(\"17\",\"SI\",\"0006747644\",\"0006747644\",\"bono jose gregorio hernandez\");
INSERT INTO `votacion` VALUES(\"19\",\"SI\",\"0006747644\",\"0006747644\",\"\");

SET FOREIGN_KEY_CHECKS = 1;","0","respaldo_consejo_comunal_06-05-2025.sql","2025-05-06 14:26:02");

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

INSERT INTO `trabajo` VALUES("14","Desocupado","");
INSERT INTO `trabajo` VALUES("17","aseadora","ambulatorio juan de dios holsquins");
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

INSERT INTO `votacion` VALUES("14","SI","","","Ninguno");
INSERT INTO `votacion` VALUES("17","SI","0006747644","0006747644","bono jose gregorio hernandez");
INSERT INTO `votacion` VALUES("19","SI","0006747644","0006747644","");

SET FOREIGN_KEY_CHECKS = 1;