/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.11.19-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: misry_delights
-- ------------------------------------------------------
-- Server version	10.11.19-MariaDB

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
-- Current Database: `misry_delights`
--

/*!40000 DROP DATABASE IF EXISTS `misry_delights`*/;

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `misry_delights` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;

USE `misry_delights`;

--
-- Table structure for table `messages`
--

DROP TABLE IF EXISTS `messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(120) NOT NULL,
  `subject` varchar(150) DEFAULT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `messages`
--

LOCK TABLES `messages` WRITE;
/*!40000 ALTER TABLE `messages` DISABLE KEYS */;
/*!40000 ALTER TABLE `messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `product_name` varchar(120) NOT NULL,
  `size` varchar(30) DEFAULT NULL,
  `qty` int(11) NOT NULL,
  `unit_price` int(11) NOT NULL,
  `line_total` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id` (`order_id`),
  CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_no` varchar(30) NOT NULL,
  `customer_name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(120) DEFAULT NULL,
  `address` text NOT NULL,
  `area` varchar(100) DEFAULT NULL,
  `delivery_date` date DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `subtotal` int(11) NOT NULL,
  `delivery_fee` int(11) NOT NULL DEFAULT 0,
  `total` int(11) NOT NULL,
  `payment_method` varchar(30) NOT NULL DEFAULT 'COD',
  `status` enum('new','confirmed','baking','out_for_delivery','delivered','cancelled') NOT NULL DEFAULT 'new',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_no` (`order_no`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `category` enum('cakes','pops') NOT NULL DEFAULT 'cakes',
  `description` text DEFAULT NULL,
  `price` int(11) NOT NULL,
  `image` varchar(255) NOT NULL,
  `has_sizes` tinyint(1) NOT NULL DEFAULT 1,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES
(1,'Royal Crunch Cake','cakes','Crunchy chocolate layers with rich cream. A birthday favourite.',2500,'img/product/f1.jpeg',1,1,'2026-12-09 06:47:53'),
(2,'Red Velvet Cake','cakes','Soft red velvet sponge with creamy cheese frosting.',2800,'img/product/f2.jpeg',1,1,'2026-12-09 06:47:53'),
(3,'Dream Cake','cakes','Light, creamy and dreamy. Made fresh on order.',2600,'img/product/f3.jpg',1,1,'2026-12-09 06:47:53'),
(4,'Black Forest Cake','cakes','Chocolate sponge, whipped cream and cherries.',2700,'img/product/f4.jpg',1,1,'2026-12-09 06:47:53'),
(5,'Vanilla Bliss Cake','cakes','Classic vanilla sponge with smooth buttercream.',2400,'img/product/f13.jpeg',1,1,'2026-12-09 06:47:53'),
(6,'Lotus Biscoff Cake','cakes','Caramelised Biscoff spread, crumbs and cream.',3200,'img/product/f12.jpeg',1,1,'2026-12-09 06:47:53'),
(7,'Truffle Cake','cakes','Deep dark chocolate truffle with glossy ganache.',3000,'img/product/f15.jpeg',1,1,'2026-12-09 06:47:53'),
(8,'Crunch Cake','cakes','Chocolate cake with a crunchy praline layer.',2900,'img/product/f11.webp',1,1,'2026-12-09 06:47:53'),
(9,'Oreo Cake Pops','pops','Box of 6. Oreo crumb pops dipped in chocolate.',1200,'img/product/f14.jpeg',0,1,'2026-12-09 06:47:53'),
(10,'Vanilla Cake Pops','pops','Box of 6. Vanilla pops with a sweet glaze.',1100,'img/product/f5.jpeg',0,1,'2026-12-09 06:47:53'),
(11,'Sprinkle Cake Pops','pops','Box of 6. Colourful sprinkles on every pop.',1100,'img/product/f6.jpeg',0,1,'2026-12-09 06:47:53'),
(12,'Rainbow Cake Pops','pops','Box of 6. Rainbow sponge, perfect for parties.',1200,'img/product/f7.jpeg',0,1,'2026-12-09 06:47:53'),
(13,'Red Velvet Cake Pops','pops','Box of 6. Red velvet with white chocolate coating.',1300,'img/product/f8.jpeg',0,1,'2026-12-09 06:47:53'),
(14,'Strawberry Cake Pops','pops','Box of 6. Fresh strawberry flavour.',1200,'img/product/f9.jpeg',0,1,'2026-12-09 06:47:53'),
(15,'Chocolate Cake Pops','pops','Box of 6. Double chocolate for chocolate lovers.',1200,'img/product/f10.jpeg',0,1,'2026-12-09 06:47:53'),
(16,'Royal Crunch Cake Pops','pops','Box of 6. Our bestseller in a bite-size form.',1300,'img/product/f17.jfif',0,1,'2026-12-09 06:47:53');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `subscribers`
--

DROP TABLE IF EXISTS `subscribers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `subscribers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `email` varchar(120) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `subscribers`
--

LOCK TABLES `subscribers` WRITE;
/*!40000 ALTER TABLE `subscribers` DISABLE KEYS */;
/*!40000 ALTER TABLE `subscribers` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-09 12:45:00
