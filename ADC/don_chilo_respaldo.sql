-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: don_chilo
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `categorias`
--

DROP TABLE IF EXISTS `categorias`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `categorias` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(40) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nombre` (`nombre`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categorias`
--

LOCK TABLES `categorias` WRITE;
/*!40000 ALTER TABLE `categorias` DISABLE KEYS */;
INSERT INTO `categorias` VALUES (5,'Abarrotes'),(1,'Bebidas'),(2,'Botana'),(12,'Carnes'),(13,'Cigarros'),(9,'Congelados'),(6,'Dulces'),(10,'Frutas'),(7,'Higiene'),(3,'L?cteos'),(8,'Limpieza'),(4,'Pan'),(14,'Snacks'),(11,'Verduras');
/*!40000 ALTER TABLE `categorias` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `detalle_venta`
--

DROP TABLE IF EXISTS `detalle_venta`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `detalle_venta` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `venta_id` int(11) NOT NULL,
  `producto_id` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL CHECK (`cantidad` > 0),
  `precio_unitario` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `venta_id` (`venta_id`),
  KEY `producto_id` (`producto_id`),
  CONSTRAINT `detalle_venta_ibfk_1` FOREIGN KEY (`venta_id`) REFERENCES `ventas` (`id`) ON DELETE CASCADE,
  CONSTRAINT `detalle_venta_ibfk_2` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `detalle_venta`
--

LOCK TABLES `detalle_venta` WRITE;
/*!40000 ALTER TABLE `detalle_venta` DISABLE KEYS */;
/*!40000 ALTER TABLE `detalle_venta` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `empleados`
--

DROP TABLE IF EXISTS `empleados`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `empleados` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(80) NOT NULL,
  `puesto` enum('Administrador','Cajero') NOT NULL DEFAULT 'Cajero',
  `telefono` varchar(20) NOT NULL,
  `password_hash` char(64) NOT NULL,
  `estado` enum('Activo','Inactivo') NOT NULL DEFAULT 'Inactivo',
  PRIMARY KEY (`id`),
  UNIQUE KEY `nombre` (`nombre`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `empleados`
--

LOCK TABLES `empleados` WRITE;
/*!40000 ALTER TABLE `empleados` DISABLE KEYS */;
INSERT INTO `empleados` VALUES (1,'admin','Administrador','+52 44 0000 0000','240be518fabd2724ddb6f04eeb1da5967448d7e831c08c8fa822809f74c720a9','Activo'),(2,'Usuario #1','Cajero','+52 44 1111 1111','03ac674216f3e15c761ee1a5e255f067953623c8b388b4459e13f978d7c846f4','Inactivo'),(3,'Usuario #2','Cajero','+52 44 2222 2222','03ac674216f3e15c761ee1a5e255f067953623c8b388b4459e13f978d7c846f4','Inactivo'),(4,'Usuario #3','Cajero','+52 44 3333 3333','03ac674216f3e15c761ee1a5e255f067953623c8b388b4459e13f978d7c846f4','Inactivo');
/*!40000 ALTER TABLE `empleados` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `productos`
--

DROP TABLE IF EXISTS `productos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `productos` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) NOT NULL,
  `precio` decimal(10,2) NOT NULL CHECK (`precio` >= 0),
  `categoria_id` int(11) NOT NULL,
  `codigo_barras` varchar(30) DEFAULT NULL,
  `imagen` varchar(200) DEFAULT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  UNIQUE KEY `codigo_barras` (`codigo_barras`),
  KEY `categoria_id` (`categoria_id`),
  CONSTRAINT `productos_ibfk_1` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=34 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `productos`
--

LOCK TABLES `productos` WRITE;
/*!40000 ALTER TABLE `productos` DISABLE KEYS */;
INSERT INTO `productos` VALUES (1,'Sabritas Original',20.00,2,'7501011111111','img/sabritas.png',40),(2,'Coca-Cola 600 ml',25.00,1,'7501055300000','img/coca.png',60),(3,'Gansito marinela',18.00,4,'7501000111111','img/gansito.png',30),(4,'Doritos Nacho 58g',20.00,2,'7501011120001','img/doritos.png',35),(5,'Ruffles Queso 55g',19.00,2,'7501011120002','img/ruffles.png',25),(6,'Takis Fuego 62g',22.00,2,'7501011120003','img/takis.png',20),(7,'Fanta Naranja 600ml',22.00,1,'7501055300001','img/fanta.png',30),(8,'Sprite 600ml',22.00,1,'7501055300002','img/sprite.png',25),(9,'Pepsi 600ml',22.00,1,'7501055300003','img/pepsi.png',25),(10,'Agua Ciel 1L',18.00,1,'7501055300004','img/ciel.png',40),(11,'Boing Mango 500ml',16.00,1,'7501055300005','img/boing.png',30),(12,'Leche Lala 1L',28.00,3,'7501020500001','img/leche.png',20),(13,'Yogurt Natural 220g',15.00,3,'7501020500002','img/yogurt.png',20),(14,'Queso Panela 400g',65.00,3,'7501020500003','img/queso.png',10),(15,'Bolillo',5.00,4,'7501000110001','img/bolillo.png',50),(16,'Concha',12.00,4,'7501000110002','img/concha.png',20),(17,'Roles de Canela',18.00,4,'7501000110003','img/roles.png',15),(18,'Arroz 1kg',28.00,5,'7502000000001','img/arroz.png',25),(19,'Frijol 1kg',32.00,5,'7502000000002','img/frijol.png',25),(20,'Az?car 1kg',30.00,5,'7502000000003','img/azucar.png',30),(21,'Aceite Vegetal 1L',42.00,5,'7502000000004','img/aceite.png',15),(22,'Sopa Maruchan',18.00,5,'7502000000005','img/maruchan.png',30),(23,'Chocolate Carlos V',12.00,6,'7503000000001','img/carlosv.png',40),(24,'Paleta Payaso',18.00,6,'7503000000002','img/payaso.png',25),(25,'Mazap?n',8.00,6,'7503000000003','img/mazapan.png',50),(26,'Jab?n Zote',25.00,8,'7504000000001','img/zote.png',20),(27,'Detergente Ariel 500g',35.00,8,'7504000000002','img/ariel.png',15),(28,'Papel Higi?nico 4 rollos',32.00,7,'7504000000003','img/papel.png',20),(29,'Shampoo 400ml',65.00,7,'7504000000004','img/shampoo.png',10),(30,'Galletas Oreo',18.00,6,'7505000000001','img/oreo.png',30),(31,'Galletas Emperador',17.00,6,'7505000000002','img/emperador.png',30),(32,'Cacahuates 50g',15.00,14,'7505000000003','img/cacahuates.png',20),(33,'Palomitas 80g',20.00,14,'7505000000004','img/palomitas.png',20);
/*!40000 ALTER TABLE `productos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `proveedores`
--

DROP TABLE IF EXISTS `proveedores`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `proveedores` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `empresa` varchar(100) NOT NULL,
  `producto` varchar(100) NOT NULL,
  `dias_surtido` varchar(60) NOT NULL,
  `telefono` varchar(20) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `proveedores`
--

LOCK TABLES `proveedores` WRITE;
/*!40000 ALTER TABLE `proveedores` DISABLE KEYS */;
INSERT INTO `proveedores` VALUES (1,'Bimbo S.A de C.V','Caja surtida','Lunes/jueves','+52 44 1000 0001'),(2,'Coca-Cola','Refrescos','Martes/Viernes','+52 44 1000 0002'),(3,'Grupo lacteo Lala','Lacteos','Diario','+52 44 1000 0003'),(4,'Sabritas S.A. de C.V.','Botanas','Lunes/Miercoles/Viernes','4441000004'),(5,'Nestle Mexico','Chocolates y dulces','Martes/Jueves','4441000005'),(6,'Grupo Bimbo','Pan y pastelillos','Diario','4441000006'),(7,'Abarrotes del Centro','Abarrotes generales','Lunes/Sabado','4441000007'),(8,'Distribuidora Potosina','Limpieza','Martes/Viernes','4441000008'),(9,'Danone Mexico','Yogurt y lacteos','Diario','4441000009'),(10,'Bonafont','Agua embotellada','Lunes/Miercoles','4441000010'),(11,'Sigma Alimentos','Carnes y embutidos','Martes/Jueves/Sabado','4441000011');
/*!40000 ALTER TABLE `proveedores` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `ventas`
--

DROP TABLE IF EXISTS `ventas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `ventas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `empleado_id` int(11) DEFAULT NULL,
  `total` decimal(10,2) NOT NULL,
  `metodo_pago` enum('Efectivo','Tarjeta') NOT NULL,
  `paga_con` decimal(10,2) NOT NULL,
  `cambio` decimal(10,2) NOT NULL DEFAULT 0.00,
  `fecha` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `empleado_id` (`empleado_id`),
  CONSTRAINT `ventas_ibfk_1` FOREIGN KEY (`empleado_id`) REFERENCES `empleados` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ventas`
--

LOCK TABLES `ventas` WRITE;
/*!40000 ALTER TABLE `ventas` DISABLE KEYS */;
/*!40000 ALTER TABLE `ventas` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-11-30  8:27:09
