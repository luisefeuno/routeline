-- MySQL dump 10.13  Distrib 8.0.28, for Win64 (x86_64)
--
-- Host: 192.168.31.251    Database: toldos_bd
-- ------------------------------------------------------
-- Server version	8.0.40-0ubuntu0.24.10.1

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `adjunto_llamada`
--

DROP TABLE IF EXISTS `adjunto_llamada`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `adjunto_llamada` (
  `id_adjunto` int NOT NULL AUTO_INCREMENT,
  `id_llamada` int NOT NULL,
  `nombre_archivo` varchar(255) NOT NULL,
  `tipo` varchar(20) NOT NULL,
  `fecha_subida` datetime DEFAULT CURRENT_TIMESTAMP,
  `estado` tinyint DEFAULT '1' COMMENT '0=Inactivo, 1=Activo',
  PRIMARY KEY (`id_adjunto`),
  KEY `fk_id_llamada` (`id_llamada`),
  CONSTRAINT `fk_id_llamada` FOREIGN KEY (`id_llamada`) REFERENCES `llamadas` (`id_llamada`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `adjunto_llamada`
--

LOCK TABLES `adjunto_llamada` WRITE;
/*!40000 ALTER TABLE `adjunto_llamada` DISABLE KEYS */;
INSERT INTO `adjunto_llamada` VALUES (1,1,'ejemplo adjunto','archivo','2025-03-04 00:00:00',1),(2,2,'nuevo archivo','rar','2025-04-17 17:54:00',1),(3,3,'archivo_ejemplooo.rar','lollllllllllllllllll','2025-04-16 11:53:28',0),(4,13,'archivo_nuevo.jpg','jpg','2025-04-19 17:50:00',1),(5,4,'pdf (7).pdf','application/pdf','2025-04-17 08:21:20',1),(6,4,'pdf (3).pdf','application/pdf','2025-04-17 10:27:55',1),(7,4,'imagenPrueba.jpg','image/jpeg','2025-04-17 10:55:04',1),(8,16,'IMG-20250204-WA0009.jpg','image/jpeg','2025-04-17 10:55:56',1),(9,16,'GOOGLE_JIMÉNEZ_CABRERA_ALEJANDRO.pdf','application/pdf','2025-04-17 10:56:38',1),(10,4,'Final Practice 2025.pdf','application/pdf','2025-04-17 11:02:28',1),(11,4,'jQueryNotesForProfessionals.pdf','application/pdf','2025-04-17 11:32:02',1),(12,4,'CRUD TEMPLATE.pdf','application/pdf','2025-04-17 13:22:02',1),(13,4,'CRUD TEMPLATE_1.pdf','application/pdf','2025-04-17 13:26:54',1),(14,4,'pdf (12).pdf','application/pdf','2025-04-17 13:26:54',1),(15,4,'pdf (11).pdf','application/pdf','2025-04-17 13:26:54',1),(16,4,'pdf (10).pdf','application/pdf','2025-04-17 13:26:54',1);
/*!40000 ALTER TABLE `adjunto_llamada` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `com_vacaciones`
--

DROP TABLE IF EXISTS `com_vacaciones`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `com_vacaciones` (
  `id_vacacion` int NOT NULL AUTO_INCREMENT,
  `id_comercial` int NOT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_fin` date NOT NULL,
  `descripcion` varchar(50) DEFAULT NULL,
  `activo_vacacion` tinyint DEFAULT '1',
  PRIMARY KEY (`id_vacacion`),
  KEY `fk_vacaciones_comercial` (`id_comercial`),
  CONSTRAINT `fk_vacaciones_comercial` FOREIGN KEY (`id_comercial`) REFERENCES `comerciales` (`id_comercial`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `com_vacaciones`
--

LOCK TABLES `com_vacaciones` WRITE;
/*!40000 ALTER TABLE `com_vacaciones` DISABLE KEYS */;
INSERT INTO `com_vacaciones` VALUES (1,1,'2025-03-01','2025-02-14','Vacaciones de prueba',0),(2,2,'2025-04-10','2025-04-15','Viaje familiar',0),(3,3,'2025-05-05','2025-05-10','Descanso médico',1),(4,1,'2025-02-23','2025-07-27','ejemplo de descripcion',0),(5,1,'2025-02-23','2025-07-27','ejemplo de descripcion',0),(6,1,'2025-02-01','2025-07-31','ejemplo de descripcion',0),(7,2,'2025-03-22','2025-03-29','prueba de ejerci',0),(8,2,'2025-03-13','2025-03-20','sssssssssssssss',0),(9,2,'2025-04-09','2025-04-18','prueba de ejercicio',0),(10,2,'2025-04-02','2025-04-12','prueba de ejercicio',0),(11,2,'2025-04-12','2025-04-19','prueba de ejercicio',0),(12,2,'2025-04-09','2025-04-17','prueba de ejercicooooooooooo',0),(13,11,'2025-04-10','2025-04-18','prueba de ejercicio',1),(14,2,'2025-04-19','2025-04-30','prueba de ejercicio',0),(15,11,'2025-04-09','2025-04-09','prueba de ejercicio',0),(16,24,'2025-04-03','2025-04-17','prueba de ejercicio',0);
/*!40000 ALTER TABLE `com_vacaciones` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `comerciales`
--

DROP TABLE IF EXISTS `comerciales`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `comerciales` (
  `id_comercial` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) NOT NULL,
  `apellidos` varchar(50) NOT NULL,
  `movil` varchar(15) NOT NULL,
  `telefono` varchar(15) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `activo` tinyint DEFAULT '1',
  PRIMARY KEY (`id_comercial`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `comerciales`
--

LOCK TABLES `comerciales` WRITE;
/*!40000 ALTER TABLE `comerciales` DISABLE KEYS */;
INSERT INTO `comerciales` VALUES (1,'sii','nuevaaaaa','965949777','962462146','ale@gmail.com',0),(2,'Carlos','López','555123456','777777555','carlos.lopez@email.com',1),(3,'Marta','Rodríguez','555987654','555123456','marta.rodriguez@email.com',0),(4,'Luissssss','Fernándezzzzzz','555654321','555654987','luis.fernandez@email.com',1),(9,'nuevooooooo','noo','965485462','964865114','otromas@gmail.com',1),(11,'Alejandro','sadfsdfsd','635999999','666666777','sadfsdfs@gmail.com',0),(12,'Pikachu','Zzddsfsdf','645454545','600000000','si@gmail.com',0),(13,'ejemplo','nooooooooooo','695548744','965844412','hola@gmail.com',1),(14,'otroooooooo','suuuuuuuuuu','888888888','966652231','suuuuu@gmail.com',0),(16,'ejemplo','sii','444444444','555555555','ej@gmail.com',0),(17,'eeeee','oooooo','777777777','999999999','ooo@gmail.com',1),(18,'nuevottttttt','nuevoooooooo2','111111111','222222222','ejemploooooo@gmail.com',1),(19,'ooooooooooooooo','kkkk','7777777777','777777777','al@gmail.com',0),(21,'rrrrrrrrrrrrrr','ddddddd','644334567','644334567','aleja@gmail.com',1),(22,'uwuuuuuuuuu','suuuuuuuuu','777777777','444444444','bmw@gmail.com',1),(23,'ongombo','AAAAAAAAAAA','55555555555','666666666','LOL@gmail.com',1),(24,'Prueba','Perez','660300923','34660300923','luiscarlos@gmail.com',1),(27,'aaaaaaaa','aaaaaaaaaaaaaaaaaaaaaaaaa','477777777777','777777774','nuevo@gmail.com',1),(28,'new','nwwwww','544444444','6333333333','alee@gmail.com',1),(30,'nuevoooo','suuuuuuuuu','444555888','555444555','aaaa@gmail.com',1);
/*!40000 ALTER TABLE `comerciales` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contactos`
--

DROP TABLE IF EXISTS `contactos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `contactos` (
  `id_contacto` int NOT NULL AUTO_INCREMENT,
  `id_llamada` int NOT NULL,
  `fecha_hora_contacto` datetime DEFAULT CURRENT_TIMESTAMP,
  `tipo_contacto` varchar(20) DEFAULT 'Llamada',
  `observaciones` text,
  `fecha_visita_cerrada` datetime DEFAULT NULL,
  `estado` tinyint NOT NULL DEFAULT '1' COMMENT '0=Inactivo, 1=Activo',
  PRIMARY KEY (`id_contacto`),
  KEY `id_llamada` (`id_llamada`),
  CONSTRAINT `contactos_ibfk_1` FOREIGN KEY (`id_llamada`) REFERENCES `llamadas` (`id_llamada`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contactos`
--

LOCK TABLES `contactos` WRITE;
/*!40000 ALTER TABLE `contactos` DISABLE KEYS */;
INSERT INTO `contactos` VALUES (1,1,'2025-04-17 00:00:00','ejemplo','suuuu','2025-04-11 00:00:00',1),(2,1,'2025-04-19 12:25:58','ejemplo','suuuu','2025-04-29 12:25:58',1),(3,1,'2025-04-06 00:00:00','ejemplo','sdfsdfsdfsdfsdf','2025-04-27 00:00:00',1),(4,1,'2025-04-27 10:53:01','dsfsdfsdf','sdfdsfsdfsdfsdfsd','2025-04-01 11:18:00',0),(5,1,'2025-04-13 00:00:00','ejemplo',NULL,NULL,1),(6,1,'2025-04-10 07:50:00','ejemplo',NULL,'2025-04-19 19:57:00',0),(7,1,'2025-04-13 12:20:11','dsfdsfsdfdsfdf',NULL,'2025-04-07 19:55:18',0),(8,1,'2025-04-21 06:52:00','dfddfdfd','dfdfdf',NULL,1);
/*!40000 ALTER TABLE `contactos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Temporary view structure for view `contactos_con_nombre_comunicante`
--

DROP TABLE IF EXISTS `contactos_con_nombre_comunicante`;
/*!50001 DROP VIEW IF EXISTS `contactos_con_nombre_comunicante`*/;
SET @saved_cs_client     = @@character_set_client;
/*!50503 SET character_set_client = utf8mb4 */;
/*!50001 CREATE VIEW `contactos_con_nombre_comunicante` AS SELECT 
 1 AS `id_contacto`,
 1 AS `id_llamada`,
 1 AS `fecha_hora_contacto`,
 1 AS `tipo_contacto`,
 1 AS `observaciones`,
 1 AS `fecha_visita_cerrada`,
 1 AS `estado`,
 1 AS `nombre_comunicante`*/;
SET character_set_client = @saved_cs_client;

--
-- Table structure for table `empresa`
--

DROP TABLE IF EXISTS `empresa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `empresa` (
  `id_empresa` int NOT NULL AUTO_INCREMENT,
  `criterio_comercial` int NOT NULL,
  PRIMARY KEY (`id_empresa`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `empresa`
--

LOCK TABLES `empresa` WRITE;
/*!40000 ALTER TABLE `empresa` DISABLE KEYS */;
/*!40000 ALTER TABLE `empresa` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `estados_llamada`
--

DROP TABLE IF EXISTS `estados_llamada`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `estados_llamada` (
  `id_estado` int NOT NULL AUTO_INCREMENT,
  `desc_estado` varchar(100) NOT NULL,
  `defecto_estado` tinyint DEFAULT NULL,
  `activo_estado` varchar(200) NOT NULL,
  `peso_estado` int NOT NULL,
  PRIMARY KEY (`id_estado`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `estados_llamada`
--

LOCK TABLES `estados_llamada` WRITE;
/*!40000 ALTER TABLE `estados_llamada` DISABLE KEYS */;
INSERT INTO `estados_llamada` VALUES (1,'dgdfgdfg',0,'0',1),(2,'dgdfgdfg',0,'0',1),(3,'estado nuevo',0,'1',1),(4,'dsfsdfsd',1,'1',23),(5,'dfsfdsfds',0,'1',34),(6,'dtjfutut',0,'1',40),(7,'dsfsdfsd',0,'1',23),(8,'estado ejemplo',0,'1',30),(9,'Estado de prueba',0,'1',5);
/*!40000 ALTER TABLE `estados_llamada` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `llamadas`
--

DROP TABLE IF EXISTS `llamadas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `llamadas` (
  `id_llamada` int NOT NULL AUTO_INCREMENT,
  `id_metodo` int NOT NULL,
  `nombre_comunicante` varchar(100) NOT NULL,
  `domicilio_instalacion` varchar(200) NOT NULL,
  `telefono_fijo` varchar(15) DEFAULT NULL,
  `telefono_movil` varchar(15) DEFAULT NULL,
  `email_contacto` varchar(50) DEFAULT NULL,
  `fecha_hora_preferida` datetime DEFAULT NULL,
  `observaciones` text,
  `id_comercial_asignado` int NOT NULL,
  `estado` int NOT NULL,
  `fecha_recepcion` datetime DEFAULT CURRENT_TIMESTAMP,
  `activo_llamada` tinyint DEFAULT '1',
  PRIMARY KEY (`id_llamada`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `llamadas`
--

LOCK TABLES `llamadas` WRITE;
/*!40000 ALTER TABLE `llamadas` DISABLE KEYS */;
INSERT INTO `llamadas` VALUES (1,1,'María García','Avenida Secundaria 45, Barcelona','932345678','622345678','maria.garcia@email.com','2023-11-16 16:30:00','Reclamación sobre factura pendiente',12,3,'2025-03-31 12:48:45',1),(2,6,'alejandro','quart de poblet',NULL,NULL,NULL,NULL,NULL,1,1,'2025-04-15 12:08:01',0),(3,1,'Nuevo ejemplo de llamada','Quart de poblet',NULL,NULL,NULL,NULL,NULL,24,8,'2025-04-25 19:15:00',0),(4,1,'alejandro','quart de poblet',NULL,NULL,NULL,NULL,NULL,1,1,'2025-01-01 00:00:00',1),(5,1,'Nuevo ejemplo de llamada','Quart de poblet',NULL,NULL,NULL,NULL,NULL,24,8,'2025-04-25 19:15:00',1),(6,1,'yyuuuyoiuyto','uyoiuyoy',NULL,NULL,NULL,NULL,NULL,4,8,'2025-04-07 11:49:07',1),(7,1,'yyuuuyoiuyto','uyoiuyoy','657576575','5675767','al@gmail.co','2025-04-20 00:00:00','ghlktyiktuk',4,8,'2025-04-07 11:49:07',1),(8,1,'yyuuuyoiuyto','uyoiuyoy','657576575','5675767','al@gmail.co','2025-04-20 00:00:00','ghlktyiktuk',4,8,'2025-04-07 11:49:07',1),(9,2,'ryrtytr','hgjhjhjghj',NULL,NULL,NULL,NULL,NULL,24,3,'2025-04-07 11:51:43',1),(10,1,'alejandro','quart de poblet',NULL,NULL,NULL,NULL,NULL,1,1,'2025-04-07 12:05:07',1),(11,2,'hjghjgj','hhgjghjjhj',NULL,NULL,NULL,NULL,NULL,24,5,'2025-04-07 12:01:26',1),(12,3,'yukykyukuy','yukyukuykukyukyu',NULL,NULL,NULL,NULL,NULL,14,9,'2025-04-07 12:04:47',1),(13,3,'ultimo ejemplo por ahora','sisi, una instalación','66555444787','66555444787','ale@gmail.com','2025-04-07 15:06:28','suuuu',3,8,'2025-04-27 21:05:53',1),(14,1,'Alejandro','Mi casa',NULL,NULL,NULL,NULL,NULL,11,3,'2025-04-15 00:00:00',1),(15,2,'alejandro','quart de poblet',NULL,NULL,NULL,NULL,NULL,2,9,'2025-04-15 10:50:00',1),(16,1,'alejandro','quart de poblet',NULL,NULL,NULL,NULL,NULL,11,3,'2025-04-11 18:56:00',1),(17,1,'alejandro','sisi, una instalación',NULL,NULL,NULL,'2025-04-23 16:00:00',NULL,3,9,'2025-04-23 16:16:00',1),(18,10,'alejandro','quart de poblet',NULL,NULL,NULL,NULL,'suuuu',24,3,'2025-04-20 16:00:18',1);
/*!40000 ALTER TABLE `llamadas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Temporary view structure for view `llamadas_con_comerciales_y_metodos`
--

DROP TABLE IF EXISTS `llamadas_con_comerciales_y_metodos`;
/*!50001 DROP VIEW IF EXISTS `llamadas_con_comerciales_y_metodos`*/;
SET @saved_cs_client     = @@character_set_client;
/*!50503 SET character_set_client = utf8mb4 */;
/*!50001 CREATE VIEW `llamadas_con_comerciales_y_metodos` AS SELECT 
 1 AS `id_llamada`,
 1 AS `id_metodo`,
 1 AS `nombre_comunicante`,
 1 AS `domicilio_instalacion`,
 1 AS `telefono_fijo`,
 1 AS `telefono_movil`,
 1 AS `email_contacto`,
 1 AS `fecha_hora_preferida`,
 1 AS `observaciones`,
 1 AS `id_comercial_asignado`,
 1 AS `estado`,
 1 AS `fecha_recepcion`,
 1 AS `activo_llamada`,
 1 AS `nombre_comercial`,
 1 AS `nombre_metodo`,
 1 AS `imagen_metodo`,
 1 AS `descripcion_estado`,
 1 AS `archivos_adjuntos`*/;
SET character_set_client = @saved_cs_client;

--
-- Table structure for table `metodos_contacto`
--

DROP TABLE IF EXISTS `metodos_contacto`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `metodos_contacto` (
  `id_metodo` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) NOT NULL,
  `permite_adjuntos` tinyint DEFAULT '0',
  `estado` tinyint DEFAULT '1',
  `imagen_metodo` varchar(255) DEFAULT NULL COMMENT 'Ruta o nombre de la imagen del método de contacto',
  PRIMARY KEY (`id_metodo`),
  UNIQUE KEY `nombre_UNIQUE` (`nombre`)
) ENGINE=InnoDB AUTO_INCREMENT=35 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `metodos_contacto`
--

LOCK TABLES `metodos_contacto` WRITE;
/*!40000 ALTER TABLE `metodos_contacto` DISABLE KEYS */;
INSERT INTO `metodos_contacto` VALUES (1,'Correo Electrónicosssssss',1,0,'ejemplo2Noticia_3.png'),(2,'Llamada Telefónicasssrrrrr',1,0,'whatsappContacto_2.png'),(3,'WhatsApp Business',0,1,'ubicacionContacto.png'),(4,'suuuuuuuuuuu',1,1,'twitter (2).png'),(5,'ejemplo nuevo',0,1,'imagenInicioSesion (1).jpg'),(6,'Nuevo metodo',0,1,'roja.webp'),(8,'Ejemplo',0,1,'dc5df_codeigniter.jpg'),(10,'nuevo ejemplo de metodo',0,1,'ordenador.jpg'),(12,'dfjgfjf',0,1,'blanca_1.jpg'),(14,'sdfsdfsd',0,1,NULL),(17,'Alejandro',0,1,'imagenPrueba_1.jpg'),(18,'Correos',0,1,NULL),(19,'otro ejemplo',0,1,NULL),(20,'nombreeeeeeeeeeeeee',0,1,NULL),(21,'nooooooooooooooo',0,1,NULL),(22,'lllllllllllllllllllllll',0,1,NULL),(23,'nuevoooooooooooo',0,1,NULL),(25,'otropoopp',0,1,NULL),(26,'aaaaaaaaaaaaaaaa',0,1,NULL),(29,'metodo new',0,1,NULL),(30,'hola',0,1,NULL),(31,'nuevo reg',0,1,NULL),(32,'nuevo n',0,1,NULL),(33,'nuevooooooooooooooooooooooosuuuuuuuu',0,1,'dc5df_codeigniter_1.jpg'),(34,'Twitter',0,1,'twitter.png');
/*!40000 ALTER TABLE `metodos_contacto` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Temporary view structure for view `vacaciones_con_nombre`
--

DROP TABLE IF EXISTS `vacaciones_con_nombre`;
/*!50001 DROP VIEW IF EXISTS `vacaciones_con_nombre`*/;
SET @saved_cs_client     = @@character_set_client;
/*!50503 SET character_set_client = utf8mb4 */;
/*!50001 CREATE VIEW `vacaciones_con_nombre` AS SELECT 
 1 AS `id_vacacion`,
 1 AS `id_comercial`,
 1 AS `fecha_inicio`,
 1 AS `fecha_fin`,
 1 AS `descripcion`,
 1 AS `activo_vacacion`,
 1 AS `nombre_comercial`*/;
SET character_set_client = @saved_cs_client;

--
-- Temporary view structure for view `vista_adjuntos_con_comunicante`
--

DROP TABLE IF EXISTS `vista_adjuntos_con_comunicante`;
/*!50001 DROP VIEW IF EXISTS `vista_adjuntos_con_comunicante`*/;
SET @saved_cs_client     = @@character_set_client;
/*!50503 SET character_set_client = utf8mb4 */;
/*!50001 CREATE VIEW `vista_adjuntos_con_comunicante` AS SELECT 
 1 AS `id_adjunto`,
 1 AS `id_llamada`,
 1 AS `nombre_archivo`,
 1 AS `tipo`,
 1 AS `fecha_subida`,
 1 AS `estado`,
 1 AS `nombre_comunicante`*/;
SET character_set_client = @saved_cs_client;

--
-- Dumping events for database 'toldos_bd'
--
/*!50106 SET @save_time_zone= @@TIME_ZONE */ ;
/*!50106 DROP EVENT IF EXISTS `desactivar_fecha_vacaciones_12` */;
DELIMITER ;;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;;
/*!50003 SET character_set_client  = utf8mb4 */ ;;
/*!50003 SET character_set_results = utf8mb4 */ ;;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;;
/*!50003 SET @saved_time_zone      = @@time_zone */ ;;
/*!50003 SET time_zone             = 'SYSTEM' */ ;;
/*!50106 CREATE*/ /*!50117 DEFINER=`root`@`%`*/ /*!50106 EVENT `desactivar_fecha_vacaciones_12` ON SCHEDULE EVERY 1 DAY STARTS '2025-04-03 00:01:00' ON COMPLETION NOT PRESERVE ENABLE DO CALL desactivar_vacaciones_pasadas() */ ;;
/*!50003 SET time_zone             = @saved_time_zone */ ;;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;;
/*!50003 SET character_set_client  = @saved_cs_client */ ;;
/*!50003 SET character_set_results = @saved_cs_results */ ;;
/*!50003 SET collation_connection  = @saved_col_connection */ ;;
/*!50106 DROP EVENT IF EXISTS `desactivar_fecha_vacaciones_3` */;;
DELIMITER ;;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;;
/*!50003 SET character_set_client  = utf8mb4 */ ;;
/*!50003 SET character_set_results = utf8mb4 */ ;;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;;
/*!50003 SET @saved_time_zone      = @@time_zone */ ;;
/*!50003 SET time_zone             = 'SYSTEM' */ ;;
/*!50106 CREATE*/ /*!50117 DEFINER=`root`@`%`*/ /*!50106 EVENT `desactivar_fecha_vacaciones_3` ON SCHEDULE EVERY 1 DAY STARTS '2025-04-03 03:00:00' ON COMPLETION NOT PRESERVE ENABLE DO CALL desactivar_vacaciones_pasadas() */ ;;
/*!50003 SET time_zone             = @saved_time_zone */ ;;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;;
/*!50003 SET character_set_client  = @saved_cs_client */ ;;
/*!50003 SET character_set_results = @saved_cs_results */ ;;
/*!50003 SET collation_connection  = @saved_col_connection */ ;;
DELIMITER ;
/*!50106 SET TIME_ZONE= @save_time_zone */ ;

--
-- Dumping routines for database 'toldos_bd'
--
/*!50003 DROP PROCEDURE IF EXISTS `desactivar_vacaciones_pasadas` */;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_0900_ai_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
CREATE DEFINER=`root`@`%` PROCEDURE `desactivar_vacaciones_pasadas`()
BEGIN
    UPDATE com_vacaciones
    SET activo_vacacion = 0
    WHERE fecha_fin < CURDATE()
    AND activo_vacacion = 1
    AND id_vacacion IS NOT NULL; 
END ;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Final view structure for view `contactos_con_nombre_comunicante`
--

/*!50001 DROP VIEW IF EXISTS `contactos_con_nombre_comunicante`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_0900_ai_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`%` SQL SECURITY DEFINER */
/*!50001 VIEW `contactos_con_nombre_comunicante` AS select `contactos`.`id_contacto` AS `id_contacto`,`contactos`.`id_llamada` AS `id_llamada`,`contactos`.`fecha_hora_contacto` AS `fecha_hora_contacto`,`contactos`.`tipo_contacto` AS `tipo_contacto`,`contactos`.`observaciones` AS `observaciones`,`contactos`.`fecha_visita_cerrada` AS `fecha_visita_cerrada`,`contactos`.`estado` AS `estado`,(select `llamadas`.`nombre_comunicante` from `llamadas` where (`llamadas`.`id_llamada` = `contactos`.`id_llamada`)) AS `nombre_comunicante` from `contactos` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `llamadas_con_comerciales_y_metodos`
--

/*!50001 DROP VIEW IF EXISTS `llamadas_con_comerciales_y_metodos`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_0900_ai_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`%` SQL SECURITY DEFINER */
/*!50001 VIEW `llamadas_con_comerciales_y_metodos` AS select `llamadas`.`id_llamada` AS `id_llamada`,`llamadas`.`id_metodo` AS `id_metodo`,`llamadas`.`nombre_comunicante` AS `nombre_comunicante`,`llamadas`.`domicilio_instalacion` AS `domicilio_instalacion`,`llamadas`.`telefono_fijo` AS `telefono_fijo`,`llamadas`.`telefono_movil` AS `telefono_movil`,`llamadas`.`email_contacto` AS `email_contacto`,`llamadas`.`fecha_hora_preferida` AS `fecha_hora_preferida`,`llamadas`.`observaciones` AS `observaciones`,`llamadas`.`id_comercial_asignado` AS `id_comercial_asignado`,`llamadas`.`estado` AS `estado`,`llamadas`.`fecha_recepcion` AS `fecha_recepcion`,`llamadas`.`activo_llamada` AS `activo_llamada`,(select `comerciales`.`nombre` from `comerciales` where (`comerciales`.`id_comercial` = `llamadas`.`id_comercial_asignado`)) AS `nombre_comercial`,(select `metodos_contacto`.`nombre` from `metodos_contacto` where (`metodos_contacto`.`id_metodo` = `llamadas`.`id_metodo`)) AS `nombre_metodo`,(select `metodos_contacto`.`imagen_metodo` from `metodos_contacto` where (`metodos_contacto`.`id_metodo` = `llamadas`.`id_metodo`)) AS `imagen_metodo`,(select `estados_llamada`.`desc_estado` from `estados_llamada` where (`estados_llamada`.`id_estado` = `llamadas`.`estado`)) AS `descripcion_estado`,ifnull((select group_concat(`adjunto_llamada`.`nombre_archivo` separator ',') from `adjunto_llamada` where (`adjunto_llamada`.`id_llamada` = `llamadas`.`id_llamada`)),'Sin archivos') AS `archivos_adjuntos` from `llamadas` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `vacaciones_con_nombre`
--

/*!50001 DROP VIEW IF EXISTS `vacaciones_con_nombre`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_0900_ai_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`%` SQL SECURITY DEFINER */
/*!50001 VIEW `vacaciones_con_nombre` AS select `com_vacaciones`.`id_vacacion` AS `id_vacacion`,`com_vacaciones`.`id_comercial` AS `id_comercial`,`com_vacaciones`.`fecha_inicio` AS `fecha_inicio`,`com_vacaciones`.`fecha_fin` AS `fecha_fin`,`com_vacaciones`.`descripcion` AS `descripcion`,`com_vacaciones`.`activo_vacacion` AS `activo_vacacion`,(select concat(`comerciales`.`nombre`,' ',`comerciales`.`apellidos`) from `comerciales` where (`comerciales`.`id_comercial` = `com_vacaciones`.`id_comercial`)) AS `nombre_comercial` from `com_vacaciones` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;

--
-- Final view structure for view `vista_adjuntos_con_comunicante`
--

/*!50001 DROP VIEW IF EXISTS `vista_adjuntos_con_comunicante`*/;
/*!50001 SET @saved_cs_client          = @@character_set_client */;
/*!50001 SET @saved_cs_results         = @@character_set_results */;
/*!50001 SET @saved_col_connection     = @@collation_connection */;
/*!50001 SET character_set_client      = utf8mb4 */;
/*!50001 SET character_set_results     = utf8mb4 */;
/*!50001 SET collation_connection      = utf8mb4_0900_ai_ci */;
/*!50001 CREATE ALGORITHM=UNDEFINED */
/*!50013 DEFINER=`root`@`%` SQL SECURITY DEFINER */
/*!50001 VIEW `vista_adjuntos_con_comunicante` AS select `adjunto_llamada`.`id_adjunto` AS `id_adjunto`,`adjunto_llamada`.`id_llamada` AS `id_llamada`,`adjunto_llamada`.`nombre_archivo` AS `nombre_archivo`,`adjunto_llamada`.`tipo` AS `tipo`,`adjunto_llamada`.`fecha_subida` AS `fecha_subida`,`adjunto_llamada`.`estado` AS `estado`,(select `llamadas`.`nombre_comunicante` from `llamadas` where (`llamadas`.`id_llamada` = `adjunto_llamada`.`id_llamada`)) AS `nombre_comunicante` from `adjunto_llamada` */;
/*!50001 SET character_set_client      = @saved_cs_client */;
/*!50001 SET character_set_results     = @saved_cs_results */;
/*!50001 SET collation_connection      = @saved_col_connection */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-04-23  8:05:51
