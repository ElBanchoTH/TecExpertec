-- MySQL dump 10.13  Distrib 8.0.36, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: tecexpert_db
-- ------------------------------------------------------
-- Server version	8.0.36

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
-- Table structure for table `solicitudes`
--

DROP TABLE IF EXISTS `solicitudes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `solicitudes` (
  `id_solicitud` int NOT NULL AUTO_INCREMENT,
  `nombre_cliente` varchar(100) NOT NULL,
  `correo_cliente` varchar(100) NOT NULL,
  `telefono_cliente` varchar(15) DEFAULT NULL,
  `tipo_equipo` enum('PC de escritorio','Laptop','Impresora') NOT NULL,
  `descripcion_problema` text NOT NULL,
  `fecha_solicitud` datetime DEFAULT CURRENT_TIMESTAMP,
  `estado` enum('Pendiente','En proceso','Completado') DEFAULT 'Pendiente',
  PRIMARY KEY (`id_solicitud`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `solicitudes`
--

LOCK TABLES `solicitudes` WRITE;
/*!40000 ALTER TABLE `solicitudes` DISABLE KEYS */;
INSERT INTO `solicitudes` VALUES (1,'Aaron silva andres ','juan.perez@gmail.com','4451234567','PC de escritorio','no le jala el proteus','2025-10-28 23:21:17','Pendiente'),(2,'jose avelardo lopez gomez','19311954@uagro.mx','7672345676','Laptop','Se congela cuando abro el word ','2025-10-28 23:27:47','Pendiente'),(3,'pedro pascal chavez','soporte@tecexpert.com','2345677654','Impresora','salen recortadas las impresiones en especial las de manolo loe','2025-10-28 23:30:21','Pendiente'),(4,'pedro pascal chavez','soporte@tecexpert.com','2345677654','Impresora','salen recortadas las impresiones en especial las de manolo loe','2025-10-28 23:33:36','Pendiente'),(5,'pedro pascal chavez','soporte@tecexpert.com','2345677654','Impresora','salen recortadas las impresiones en especial las de manolo loe','2025-10-28 23:33:45','Pendiente'),(6,'pedro pascal chavez','soporte@tecexpert.com','2345677654','Impresora','salen recortadas las impresiones en especial las de manolo loe','2025-10-28 23:35:45','Pendiente'),(7,'pedro pascal chavez','soporte@tecexpert.com','2345677654','Impresora','salen recortadas las impresiones en especial las de manolo loe','2025-10-28 23:36:55','Pendiente'),(8,'pedro pascal chavez','soporte@tecexpert.com','2345677654','Impresora','salen recortadas las impresiones en especial las de manolo loe','2025-10-28 23:38:27','Pendiente'),(9,'Javier gonzales perez','l23070087@huetamo.tecnm.mx','1234567898','Laptop','no le sirve el teclado ','2025-10-28 23:40:07','Pendiente'),(10,'Jose perez rosales ','juan.rosa@gmail.com','2345678987','Laptop','tiene 5 meses sin recibir actualizaciones de windows ','2025-10-29 00:26:31','Pendiente'),(11,'Julio Cesar Escamilla ','l23070087@huetamo.tecnm.mx','4351234567','Laptop','se sobrecalienta mucho la pc cuando esta cargando ','2025-12-03 16:36:25','Pendiente'),(12,'Julio Cesar Escamilla ','l23070087@huetamo.tecnm.mx','4351234567','Laptop','se sobrecalienta mucho la pc cuando esta cargando ','2025-12-03 16:54:06','Pendiente'),(13,'Jesús mora chanocua ','l23070087@huetamo.tecnm.mx','1235436785','Laptop','no le sirve el centro de carga','2025-12-03 18:09:04','Pendiente');
/*!40000 ALTER TABLE `solicitudes` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-12-09 14:32:34
