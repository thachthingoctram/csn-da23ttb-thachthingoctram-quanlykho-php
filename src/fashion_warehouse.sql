CREATE DATABASE  IF NOT EXISTS `fashion_warehouse` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `fashion_warehouse`;
-- MySQL dump 10.13  Distrib 8.0.41, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: fashion_warehouse
-- ------------------------------------------------------
-- Server version	9.2.0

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
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=45 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (24,'Áo thun'),(25,'Áo sơ mi'),(26,'Áo polo'),(27,'Áo khoác'),(28,'Áo hoodie / sweater'),(29,'Áo vest / blazer'),(30,'Quần jeans'),(31,'Quần tây'),(32,'Quần kaki'),(33,'Quần kaki'),(34,'Quần short'),(35,'Váy / đầm'),(36,'Chân váy'),(37,'Đồ bộ / đồ mặc nhà'),(38,'Đồ thể thao'),(39,'Giày thể thao'),(40,'Giày da / giày công sở'),(41,'Dép / sandal'),(42,'Túi xách / balo'),(43,'Phụ kiện (thắt lưng, nón, vớ, kính…)');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `export_details`
--

DROP TABLE IF EXISTS `export_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `export_details` (
  `id` int NOT NULL AUTO_INCREMENT,
  `receipt_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int NOT NULL,
  `price` decimal(12,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `receipt_id` (`receipt_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `export_details_ibfk_1` FOREIGN KEY (`receipt_id`) REFERENCES `export_receipts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `export_details_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `export_details`
--

LOCK TABLES `export_details` WRITE;
/*!40000 ALTER TABLE `export_details` DISABLE KEYS */;
INSERT INTO `export_details` VALUES (3,3,8,50,160000.00),(5,5,7,25,15000.00),(6,6,7,10,15000.00),(7,7,7,10,15000.00),(8,8,7,30,15500.00),(9,9,7,5,20000.00),(10,10,7,1,15000.00),(11,11,7,1,15000.00),(12,12,8,1,160000.00),(13,13,8,1,160000.00),(14,14,7,35,160000.00),(15,15,8,25,1660000.00);
/*!40000 ALTER TABLE `export_details` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `export_receipts`
--

DROP TABLE IF EXISTS `export_receipts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `export_receipts` (
  `id` int NOT NULL AUTO_INCREMENT,
  `code` varchar(50) NOT NULL,
  `type` enum('sale','transfer') NOT NULL,
  `warehouse_from` int NOT NULL,
  `warehouse_to` int DEFAULT NULL,
  `created_by` int NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`),
  KEY `warehouse_from` (`warehouse_from`),
  KEY `warehouse_to` (`warehouse_to`),
  KEY `created_by` (`created_by`),
  CONSTRAINT `export_receipts_ibfk_1` FOREIGN KEY (`warehouse_from`) REFERENCES `warehouses` (`id`),
  CONSTRAINT `export_receipts_ibfk_2` FOREIGN KEY (`warehouse_to`) REFERENCES `warehouses` (`id`),
  CONSTRAINT `export_receipts_ibfk_3` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `export_receipts`
--

LOCK TABLES `export_receipts` WRITE;
/*!40000 ALTER TABLE `export_receipts` DISABLE KEYS */;
INSERT INTO `export_receipts` VALUES (3,'XK251214001','sale',1,NULL,1,'2025-12-15 04:08:35'),(5,'XK251214002','transfer',2,1,1,'2025-12-15 04:20:21'),(6,'XK251214003','sale',2,NULL,1,'2025-12-15 04:20:47'),(7,'XK251215001','transfer',2,1,1,'2025-12-15 10:26:03'),(8,'XK251219001','transfer',1,2,1,'2025-12-19 20:16:32'),(9,'XK251219002','sale',1,NULL,1,'2025-12-19 20:18:15'),(10,'XK251225001','transfer',2,1,1,'2025-12-25 23:30:06'),(11,'XK251225002','transfer',1,2,1,'2025-12-25 23:30:27'),(12,'XK251225003','transfer',1,2,1,'2025-12-25 23:30:51'),(13,'XK251225004','transfer',1,2,1,'2025-12-25 23:31:40'),(14,'XK251226001','sale',2,NULL,1,'2025-12-26 09:45:03'),(15,'XK251226002','transfer',1,2,1,'2025-12-26 09:45:40');
/*!40000 ALTER TABLE `export_receipts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `import_details`
--

DROP TABLE IF EXISTS `import_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `import_details` (
  `id` int NOT NULL AUTO_INCREMENT,
  `receipt_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int NOT NULL,
  `price` decimal(12,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `receipt_id` (`receipt_id`),
  KEY `product_id` (`product_id`),
  CONSTRAINT `import_details_ibfk_1` FOREIGN KEY (`receipt_id`) REFERENCES `import_receipts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `import_details_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `import_details`
--

LOCK TABLES `import_details` WRITE;
/*!40000 ALTER TABLE `import_details` DISABLE KEYS */;
INSERT INTO `import_details` VALUES (4,3,8,100,150000.00),(6,5,7,50,130000.00),(7,6,8,5,200000.00),(8,7,15,100,900000.00);
/*!40000 ALTER TABLE `import_details` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `import_receipts`
--

DROP TABLE IF EXISTS `import_receipts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `import_receipts` (
  `id` int NOT NULL AUTO_INCREMENT,
  `code` varchar(50) NOT NULL,
  `supplier_id` int NOT NULL,
  `warehouse_id` int NOT NULL,
  `created_by` int NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`),
  KEY `supplier_id` (`supplier_id`),
  KEY `warehouse_id` (`warehouse_id`),
  KEY `created_by` (`created_by`),
  CONSTRAINT `import_receipts_ibfk_1` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`),
  CONSTRAINT `import_receipts_ibfk_2` FOREIGN KEY (`warehouse_id`) REFERENCES `warehouses` (`id`),
  CONSTRAINT `import_receipts_ibfk_3` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `import_receipts`
--

LOCK TABLES `import_receipts` WRITE;
/*!40000 ALTER TABLE `import_receipts` DISABLE KEYS */;
INSERT INTO `import_receipts` VALUES (3,'NK251214001',1,1,1,'2025-12-15 02:44:38'),(5,'NK251214002',1,2,1,'2025-12-15 02:46:29'),(6,'NK251219001',2,1,1,'2025-12-19 20:06:14'),(7,'NK251226001',1,1,1,'2025-12-26 10:02:52');
/*!40000 ALTER TABLE `import_receipts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inventory_log`
--

DROP TABLE IF EXISTS `inventory_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `inventory_log` (
  `id` int NOT NULL AUTO_INCREMENT,
  `product_id` int NOT NULL,
  `warehouse_id` int NOT NULL,
  `change_type` enum('import','export','adjust') NOT NULL,
  `quantity` int NOT NULL,
  `receipt_code` varchar(50) DEFAULT NULL,
  `created_by` int NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `product_id` (`product_id`),
  KEY `warehouse_id` (`warehouse_id`),
  KEY `created_by` (`created_by`),
  CONSTRAINT `inventory_log_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  CONSTRAINT `inventory_log_ibfk_2` FOREIGN KEY (`warehouse_id`) REFERENCES `warehouses` (`id`),
  CONSTRAINT `inventory_log_ibfk_3` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inventory_log`
--

LOCK TABLES `inventory_log` WRITE;
/*!40000 ALTER TABLE `inventory_log` DISABLE KEYS */;
INSERT INTO `inventory_log` VALUES (1,7,1,'import',100,'NK251214001',1,'2025-12-15 02:17:52'),(2,7,1,'import',100,'NK251214001',1,'2025-12-15 02:32:56'),(3,7,1,'import',50,'NK251214001',1,'2025-12-15 02:32:56'),(4,8,1,'import',100,'NK251214001',1,'2025-12-15 02:44:38'),(5,7,2,'import',50,'NK251214002',1,'2025-12-15 02:45:10'),(6,7,2,'import',50,'NK251214002',1,'2025-12-15 02:46:29'),(9,8,1,'export',-50,'XK251214001',1,'2025-12-15 04:08:35'),(11,7,2,'export',-25,'XK251214002',1,'2025-12-15 04:20:21'),(12,7,1,'import',25,'XK251214002',1,'2025-12-15 04:20:21'),(13,7,2,'export',-10,'XK251214003',1,'2025-12-15 04:20:47'),(14,7,2,'export',-10,'XK251215001',1,'2025-12-15 10:26:03'),(15,7,1,'import',10,'XK251215001',1,'2025-12-15 10:26:03'),(16,8,1,'import',5,'NK251219001',1,'2025-12-19 20:06:14'),(17,7,1,'export',-30,'XK251219001',1,'2025-12-19 20:16:32'),(18,7,2,'import',30,'XK251219001',1,'2025-12-19 20:16:32'),(19,7,1,'export',-5,'XK251219002',1,'2025-12-19 20:18:15'),(20,7,2,'export',-1,'XK251225001',1,'2025-12-25 23:30:06'),(21,7,1,'import',1,'XK251225001',1,'2025-12-25 23:30:06'),(22,7,1,'export',-1,'XK251225002',1,'2025-12-25 23:30:27'),(23,7,2,'import',1,'XK251225002',1,'2025-12-25 23:30:27'),(24,8,1,'export',-1,'XK251225003',1,'2025-12-25 23:30:51'),(25,8,2,'import',1,'XK251225003',1,'2025-12-25 23:30:51'),(26,8,1,'export',-1,'XK251225004',1,'2025-12-25 23:31:40'),(27,8,2,'import',1,'XK251225004',1,'2025-12-25 23:31:40'),(28,7,2,'export',-35,'XK251226001',1,'2025-12-26 09:45:03'),(29,8,1,'export',-25,'XK251226002',1,'2025-12-26 09:45:40'),(30,8,2,'import',25,'XK251226002',1,'2025-12-26 09:45:40'),(31,15,1,'import',100,'NK251226001',1,'2025-12-26 10:02:52');
/*!40000 ALTER TABLE `inventory_log` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id` int NOT NULL AUTO_INCREMENT,
  `code` varchar(50) NOT NULL,
  `name` varchar(100) NOT NULL,
  `category_id` int NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `size` varchar(10) DEFAULT NULL,
  `color` varchar(50) DEFAULT NULL,
  `description` text,
  `image` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`),
  KEY `category_id` (`category_id`),
  CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (7,'ATHD-001','Áo thun',24,155000.00,'M','TRẮNG','','assets/upload/product_1765725970_693ed712c919b.jpg','2025-12-14 22:21:53'),(8,'LIGHT-001','Áo polo',26,160000.00,'M','ĐEN','','assets/upload/product_1765740693_693f109500586.jpg','2025-12-15 02:31:33'),(15,'m','m',35,900000.00,'M','ĐEN','','assets/upload/product_1766677083_694d5a5b92978.jpg','2025-12-25 22:37:22'),(16,'n','n',42,800000.00,'L','TRẮNG','','assets/upload/product_1766677077_694d5a5563fdd.jpg','2025-12-25 22:37:22'),(17,'b','b',31,700000.00,'L','ĐEN','','assets/upload/product_1766677068_694d5a4cb6f78.jpg','2025-12-25 22:37:22'),(18,'v','v',34,600000.00,'S','XÁM','','assets/upload/product_1766677052_694d5a3ce319d.jpg','2025-12-25 22:37:22');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `stock`
--

DROP TABLE IF EXISTS `stock`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `stock` (
  `id` int NOT NULL AUTO_INCREMENT,
  `product_id` int NOT NULL,
  `warehouse_id` int NOT NULL,
  `quantity` int DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `product_id` (`product_id`,`warehouse_id`),
  KEY `warehouse_id` (`warehouse_id`),
  CONSTRAINT `stock_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  CONSTRAINT `stock_ibfk_2` FOREIGN KEY (`warehouse_id`) REFERENCES `warehouses` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stock`
--

LOCK TABLES `stock` WRITE;
/*!40000 ALTER TABLE `stock` DISABLE KEYS */;
INSERT INTO `stock` VALUES (1,7,1,0),(4,8,1,28),(5,7,2,0),(16,8,2,27),(19,15,1,100);
/*!40000 ALTER TABLE `stock` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `suppliers`
--

DROP TABLE IF EXISTS `suppliers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `suppliers` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `note` text,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `suppliers`
--

LOCK TABLES `suppliers` WRITE;
/*!40000 ALTER TABLE `suppliers` DISABLE KEYS */;
INSERT INTO `suppliers` VALUES (1,'Trung Nghĩa','0999999999','admin@gmail.com','Trà Vinh',NULL,'2025-12-14 21:20:27'),(2,'Tú Như','0987654321','nhu@gmail.com','Tiểu Cần, Trà Vinh',NULL,'2025-12-19 20:03:03');
/*!40000 ALTER TABLE `suppliers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `system_logs`
--

DROP TABLE IF EXISTS `system_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `system_logs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `action_type` enum('create','update','delete','import','export','adjust','login','logout') COLLATE utf8mb4_unicode_ci NOT NULL,
  `module` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'products, categories, suppliers, warehouses, users, import_receipts, export_receipts, stock',
  `record_id` int DEFAULT NULL COMMENT 'ID của bản ghi bị tác động (nếu có)',
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Mô tả chi tiết hành động',
  `old_values` json DEFAULT NULL COMMENT 'Giá trị cũ trước khi sửa (cho update/delete)',
  `new_values` json DEFAULT NULL COMMENT 'Giá trị mới sau khi sửa (cho create/update)',
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user_id` (`user_id`),
  KEY `idx_action_type` (`action_type`),
  KEY `idx_module` (`module`),
  KEY `idx_created_at` (`created_at`),
  KEY `idx_module_action` (`module`,`action_type`),
  KEY `idx_user_created` (`user_id`,`created_at` DESC),
  CONSTRAINT `system_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Bảng ghi log tất cả hoạt động trong hệ thống';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `system_logs`
--

LOCK TABLES `system_logs` WRITE;
/*!40000 ALTER TABLE `system_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `system_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','staff') NOT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'admin','$2y$10$EI4DR2MZHzLBhkc9O7qdCu7LZPo508rtwc9jxfhfaNhWtN3HriC7a','admin','2025-12-09 13:47:28'),(2,'nv-ngoctram','$2y$10$aRpQM/hfgVhgA8bJWm65Wux/gX09n80RbZ9eTBcNusCqftp51hwM2','staff','2025-12-13 10:15:03');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `warehouses`
--

DROP TABLE IF EXISTS `warehouses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `warehouses` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `note` text,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `warehouses`
--

LOCK TABLES `warehouses` WRITE;
/*!40000 ALTER TABLE `warehouses` DISABLE KEYS */;
INSERT INTO `warehouses` VALUES (1,'Kho A','Trà Vinh',NULL,'2025-12-14 22:21:30'),(2,'Kho B','Vĩnh Long',NULL,'2025-12-14 22:25:08');
/*!40000 ALTER TABLE `warehouses` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-12-26 13:17:40
