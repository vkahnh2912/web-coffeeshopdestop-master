-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: coffee_db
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
-- Table structure for table `account_types`
--

DROP TABLE IF EXISTS `account_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `account_types` (
  `AccountTypeID` int(11) NOT NULL AUTO_INCREMENT,
  `TypeName` varchar(64) NOT NULL,
  PRIMARY KEY (`AccountTypeID`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `account_types`
--

LOCK TABLES `account_types` WRITE;
/*!40000 ALTER TABLE `account_types` DISABLE KEYS */;
INSERT INTO `account_types` VALUES (1,'Admin'),(2,'Nhân viên'),(3,'Khách hàng');
/*!40000 ALTER TABLE `account_types` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `categories` (
  `CategoryID` int(11) NOT NULL AUTO_INCREMENT,
  `CategoryName` varchar(64) NOT NULL,
  PRIMARY KEY (`CategoryID`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Cà phê truyền thống'),(2,'Latte & Espresso'),(3,'Matcha & Trà'),(4,'Đá xay & Signature'),(5,'Cold Brew & Trái cây'),(6,'Bánh ngọt & Ăn kèm');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `combo_bookings`
--

DROP TABLE IF EXISTS `combo_bookings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `combo_bookings` (
  `BookingID` int(11) NOT NULL AUTO_INCREMENT,
  `PackageName` varchar(120) NOT NULL,
  `CustomerName` varchar(100) NOT NULL,
  `Phone` varchar(20) NOT NULL,
  `GuestCount` int(11) NOT NULL DEFAULT 6,
  `BookingDate` varchar(40) DEFAULT NULL,
  `Note` text DEFAULT NULL,
  `Status` varchar(30) NOT NULL DEFAULT 'Chờ xác nhận',
  `CreatedAt` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`BookingID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `combo_bookings`
--

LOCK TABLES `combo_bookings` WRITE;
/*!40000 ALTER TABLE `combo_bookings` DISABLE KEYS */;
/*!40000 ALTER TABLE `combo_bookings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contacts`
--

DROP TABLE IF EXISTS `contacts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `contacts` (
  `ContactID` int(11) NOT NULL AUTO_INCREMENT,
  `Name` varchar(100) NOT NULL,
  `Email` varchar(120) NOT NULL,
  `Phone` varchar(25) DEFAULT NULL,
  `Subject` varchar(150) DEFAULT 'Liên hệ chung',
  `Message` text NOT NULL,
  `Status` varchar(30) NOT NULL DEFAULT 'Mới',
  `CreatedAt` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`ContactID`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contacts`
--

LOCK TABLES `contacts` WRITE;
/*!40000 ALTER TABLE `contacts` DISABLE KEYS */;
INSERT INTO `contacts` VALUES (2,'Đức Huy','duchuy@example.com','0933445566','Hợp tác workshop','Bên mình muốn tổ chức workshop vẽ màu nước nhỏ vào sáng Chủ nhật tại 22COFFEE.','Đã đọc','2026-12-19 22:23:32');
/*!40000 ALTER TABLE `contacts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_details`
--

DROP TABLE IF EXISTS `order_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `order_details` (
  `OrderDetailID` int(11) NOT NULL AUTO_INCREMENT,
  `OrderID` int(11) DEFAULT NULL,
  `ProductID` int(11) DEFAULT NULL,
  `Quantity` int(11) DEFAULT NULL,
  `Price` int(11) DEFAULT NULL,
  `Size` varchar(10) NOT NULL DEFAULT 'M',
  `Options` varchar(150) DEFAULT NULL,
  PRIMARY KEY (`OrderDetailID`),
  KEY `OrderID` (`OrderID`),
  KEY `ProductID` (`ProductID`),
  CONSTRAINT `order_details_ibfk_1` FOREIGN KEY (`OrderID`) REFERENCES `orders` (`OrderID`),
  CONSTRAINT `order_details_ibfk_2` FOREIGN KEY (`ProductID`) REFERENCES `products` (`ProductID`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_details`
--

LOCK TABLES `order_details` WRITE;
/*!40000 ALTER TABLE `order_details` DISABLE KEYS */;
INSERT INTO `order_details` VALUES (1,1,4,2,40000,'M','50% đường • Đá vừa'),(2,1,2,1,29000,'M','70% đường • Đá vừa'),(3,2,7,1,55000,'L','50% đường • Không đá'),(4,2,5,2,41000,'M','70% đường • Nóng'),(5,3,5,1,42000,'M','70% đường • Đá vừa'),(6,3,4,1,40000,'M','50% đường • Đá vừa'),(7,4,7,1,55000,'M','50% đường • Nhiều đá'),(8,4,5,1,42000,'M','100% đường • Đá vừa'),(9,5,2,1,29000,'M','70% đường • Đá vừa');
/*!40000 ALTER TABLE `order_details` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `orders` (
  `OrderID` int(11) NOT NULL AUTO_INCREMENT,
  `Username` varchar(64) DEFAULT NULL,
  `OrderDate` datetime DEFAULT current_timestamp(),
  `TotalAmount` int(11) DEFAULT NULL,
  `Status` varchar(32) DEFAULT 'Chờ xác nhận',
  `ShippingName` varchar(100) DEFAULT NULL,
  `ShippingPhone` varchar(20) DEFAULT NULL,
  `ShippingAddress` varchar(255) DEFAULT NULL,
  `Note` text DEFAULT NULL,
  `PaymentMethod` varchar(30) NOT NULL DEFAULT 'COD',
  `PaymentCode` varchar(100) DEFAULT NULL,
  `PaymentImage` varchar(255) DEFAULT NULL,
  `ShippingCity` varchar(80) DEFAULT NULL,
  `ShippingDistrict` varchar(80) DEFAULT NULL,
  `ShippingWard` varchar(80) DEFAULT NULL,
  `VoucherCode` varchar(32) DEFAULT NULL,
  `DiscountAmount` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`OrderID`),
  KEY `Username` (`Username`),
  CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`Username`) REFERENCES `users` (`Username`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (1,'user1','2026-12-16 22:23:32',109000,'Hoàn thành','Nguyễn Văn A','0888888888','128 Nguyễn Tất Thành, Yên Bái','Ít đường, giao giờ hành chính','COD',NULL,NULL,NULL,NULL,NULL,NULL,0),(2,'user1','2026-12-18 22:23:32',137000,'Hoàn thành','Trần Minh Anh','0912345678','45 Điện Biên, Yên Bái','Không đá cho ly Matcha','Chuyển khoản','22CF-8842',NULL,NULL,NULL,NULL,NULL,0),(3,'user1','2026-12-20 22:23:32',82000,'Đang giao','Lê Hoàng Nam','0987654321','12 Lý Tự Trọng, Yên Bái','Giao nhanh giúp mình','Chuyển khoản','22CF-9104',NULL,NULL,NULL,NULL,NULL,0),(4,'user1','2026-12-22 17:23:32',97000,'Chờ xác nhận','Phạm Thu Hà','0904112233','88 Hoàng Hoa Thám, Yên Bái','50% đường, nhiều đá','COD',NULL,NULL,NULL,NULL,NULL,NULL,0),(5,NULL,'2026-12-22 22:28:13',44000,'Đang pha chế','khánh','098655','edvdv','dvdvv','Chuyển khoản','',NULL,NULL,NULL,NULL,NULL,0);
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `products` (
  `ProductID` int(11) NOT NULL AUTO_INCREMENT,
  `ProductName` varchar(128) NOT NULL,
  `Description` text DEFAULT NULL,
  `Price` int(11) NOT NULL,
  `Image` varchar(255) DEFAULT NULL,
  `CategoryID` int(11) DEFAULT NULL,
  `Status` tinyint(4) DEFAULT 1,
  `IsFeatured` tinyint(1) NOT NULL DEFAULT 0,
  `Tag` varchar(40) DEFAULT NULL,
  `SoldCount` int(11) NOT NULL DEFAULT 0,
  `CreatedAt` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`ProductID`),
  KEY `CategoryID` (`CategoryID`),
  CONSTRAINT `products_ibfk_1` FOREIGN KEY (`CategoryID`) REFERENCES `categories` (`CategoryID`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,'Cà phê đen','Đen đá không đường',27000,'coffeeshopdestop-master/assets/img/cfden1.jpg',1,1,1,'Đặc trưng',248,'2026-12-22 22:23:32'),(2,'Cà phê sữa','Một chút ngọt ngào buổi sáng',29000,'coffeeshopdestop-master/assets/img/cfsua2.jpg',1,1,1,'Bán chạy',315,'2026-12-22 22:23:32'),(3,'Bạc xỉu','Ngọt lịm đầu môi',34000,'coffeeshopdestop-master/assets/img/cfbacxiu1.jpg',1,1,1,'Yêu thích',284,'2026-12-22 22:23:32'),(4,'Cà phê muối','Mặn, phải thử mới hiểu',40000,'coffeeshopdestop-master/assets/img/cfmuoi1.jpg',4,1,1,'Signature',412,'2026-12-22 22:23:32'),(5,'Latte socola Marou','Ngọt ngào và thơm lừng',42000,'coffeeshopdestop-master/assets/img/socola3.jpg',2,1,1,'Đặc biệt',196,'2026-12-22 22:23:32'),(6,'Americano','Không đường, mặn mà',32000,'coffeeshopdestop-master/assets/img/americano3.jpg',2,1,1,'Tỉnh táo',172,'2026-12-22 22:23:32'),(7,'Latte Matcha','Xanh dịu dàng, thơm mịn',55000,'coffeeshopdestop-master/assets/img/matcha3.jpg',3,1,1,'Mới',198,'2026-12-22 22:23:32'),(8,'Moka Pha Phin','Hương thơm thanh tao quyện vị chua nhẹ tinh tế của hạt Moka Cầu Đất rang mộc.',45000,'coffeeshopdestop-master/assets/img/moka2.jpg',1,1,1,'Rang mộc',149,'2026-12-22 22:23:32'),(9,'Cold Brew Cam Vàng','Ủ lạnh 18 giờ từ hạt Arabica Cầu Đất, hòa quyện lát cam vàng tươi và hương thảo thơm dịu.',49000,'assets/img/gen/coldbrew_orange.jpg',5,1,1,'Signature',226,'2026-12-22 22:40:14'),(10,'Trà Vải Hoa Hồng','Trà ô long thanh mát kết hợp vải thiều mọng nước và cánh hoa hồng khô thơm dịu nhẹ.',45000,'assets/img/gen/tra_vai.jpg',3,1,1,'Bán chạy',208,'2026-12-22 22:40:14'),(11,'Croissant Bơ Pháp','Bánh sừng bò ngàn lớp nướng vàng rộm mỗi sáng từ bơ Pháp nguyên chất, giòn ngoài mềm trong.',38000,'assets/img/gen/croissant.jpg',6,1,1,'Mới ra lò',185,'2026-12-22 22:40:14'),(12,'Phin Nâu Truyền Thống','Đậm vị Robusta Đắk Lắk rang mộc pha phin chậm cùng sữa đặc béo ngậy đúng chất phố xưa.',29000,'coffeeshopdestop-master/assets/img/cfsua2.jpg',1,1,0,'Truyền thống',164,'2026-12-22 22:40:14'),(13,'Espresso Đôi Nguyên Bản','Chiết xuất áp suất chuẩn 9 bar tạo lớp crema vàng óng, hậu vị socola đen và hạt dẻ nướng.',35000,'coffeeshopdestop-master/assets/img/cfden1.jpg',2,1,0,'Đậm vị',132,'2026-12-22 22:40:14'),(14,'Cappuccino Bọt Mịn Ý','Tỷ lệ 1:1:1 hoàn hảo giữa espresso nóng, sữa tươi hấp và lớp bọt mịn màng êm ái.',46000,'coffeeshopdestop-master/assets/img/cfbacxiu1.jpg',2,1,0,'Yêu thích',154,'2026-12-22 22:40:14'),(15,'Cà Phê Cốt Dừa Đá Xay','Cốt dừa tươi xay mịn mát lạnh rưới espresso nóng đậm đà, phủ vụn dừa nướng giòn.',48000,'coffeeshopdestop-master/assets/img/cfmuoi1.jpg',4,1,0,'Signature',190,'2026-12-22 22:40:14'),(16,'Latte Caramel Rang Chậm','Vị ngọt ấm của sốt caramel tự nấu quyện cùng sữa tươi thanh trùng và espresso rang vừa.',49000,'coffeeshopdestop-master/assets/img/socola3.jpg',2,1,0,'Đặc biệt',141,'2026-12-22 22:40:14'),(17,'Matcha Kem Cheese Mặn','Bột matcha Uji xanh mướt sánh mịn cùng lớp kem phô mai mặn béo nhẹ không gây ngấy.',58000,'coffeeshopdestop-master/assets/img/matcha3.jpg',3,1,0,'Bán chạy',173,'2026-12-22 22:40:14'),(18,'Trà Đào Cam Sả 22','Hồng trà ủ lạnh thơm nồng vị sả tươi, cam vàng và từng miếng đào giòn ngọt thanh.',44000,'assets/img/gen/tra_vai.jpg',3,1,0,'Giải nhiệt',162,'2026-12-22 22:40:14'),(19,'Cold Brew Mật Ong Rừng','Cà phê ủ lạnh êm dịu không gắt đắng, thêm chút mật ong hoa rừng vùng cao Tây Bắc.',52000,'assets/img/gen/coldbrew_orange.jpg',5,1,0,'Đặc sản',129,'2026-12-22 22:40:14'),(20,'Cold Brew Tonic Chanh Vàng','Sự kết hợp sảng khoái giữa espresso ủ lạnh, nước tonic sủi tăm và vỏ chanh vàng tươi.',50000,'coffeeshopdestop-master/assets/img/americano3.jpg',5,1,0,'Mới',97,'2026-12-22 22:40:14'),(21,'Socola Marou Đá Xay','Socola đen Việt Nam 70% ca cao xay mịn cùng đá tuyết, kem tươi và bột cacao nguyên chất.',56000,'coffeeshopdestop-master/assets/img/socola3.jpg',4,1,0,'Đặc biệt',145,'2026-12-22 22:40:14'),(22,'Combo Sáng Tỉnh Táo','Gồm 1 Croissant Bơ Pháp nướng nóng kèm 1 ly Cà phê đen/sữa hoặc Americano tùy chọn.',59000,'assets/img/gen/croissant.jpg',6,1,0,'Tiết kiệm',118,'2026-12-22 22:40:14'),(23,'Mocha Hạt Dẻ Đá Xay','Hòa quyện socola đen, siro hạt dẻ thơm lừng và cà phê espresso tạo độ béo mượt cuốn hút.',55000,'coffeeshopdestop-master/assets/img/moka2.jpg',4,1,0,'Yêu thích',112,'2026-12-22 22:40:14'),(24,'Trà Ô Long Mật Ong Nhài','Hương hoa nhài thoảng nhẹ trên nền trà ô long rang dịu, ít ngọt tốt cho sức khỏe.',42000,'assets/img/gen/tra_vai.jpg',5,1,0,'Healthy',88,'2026-12-22 22:40:14');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reviews`
--

DROP TABLE IF EXISTS `reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `reviews` (
  `ReviewID` int(11) NOT NULL AUTO_INCREMENT,
  `ProductID` int(11) DEFAULT NULL,
  `Username` varchar(64) DEFAULT NULL,
  `AuthorName` varchar(100) NOT NULL,
  `Rating` tinyint(4) NOT NULL DEFAULT 5,
  `Comment` text NOT NULL,
  `IsApproved` tinyint(1) NOT NULL DEFAULT 1,
  `CreatedAt` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`ReviewID`),
  KEY `idx_reviews_product` (`ProductID`),
  CONSTRAINT `fk_reviews_product` FOREIGN KEY (`ProductID`) REFERENCES `products` (`ProductID`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reviews`
--

LOCK TABLES `reviews` WRITE;
/*!40000 ALTER TABLE `reviews` DISABLE KEYS */;
INSERT INTO `reviews` VALUES (1,4,'user1','Nguyễn Minh Anh',5,'Cà phê muối lớp kem mặn béo vừa phải, không bị ngấy. Mỗi sáng trước giờ làm đều phải ghé gọi một ly.',1,'2026-12-22 22:23:32'),(2,3,'user1','Trần Hoàng Phúc',5,'Không gian yên tĩnh, nhạc rất chill, bạc xỉu thơm đúng kiểu rang mộc truyền thống.',1,'2026-12-22 22:23:32'),(3,5,'user1','Lê Phương Thảo',5,'Latte socola Marou thơm nồng, vị đắng nhẹ hòa cùng sữa nóng cực kỳ hợp những ngày trời se lạnh.',1,'2026-12-22 22:23:32'),(4,9,'user1','Phạm Gia Bảo',5,'Cold Brew Cam Vàng uống cực kỳ sảng khoái, hương cam tươi hòa với vị cà phê ủ lạnh êm dịu không bị chua gắt.',1,'2026-12-22 22:54:57'),(5,10,'user1','Đỗ Khánh Linh',5,'Trà Vải Hoa Hồng thơm nhẹ tự nhiên, ngọt vừa phải. Ngồi tầng 3 ngắm hoàng hôn rất thư giãn.',1,'2026-12-22 22:54:57'),(6,11,'user1','Vũ Đức Anh',5,'Croissant Bơ Pháp giòn rụm đúng kiểu bơ thật, ăn kèm espresso sáng sớm cực kỳ tỉnh táo và ngon miệng.',1,'2026-12-22 22:54:57');
/*!40000 ALTER TABLE `reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `Username` varchar(64) NOT NULL,
  `Password` varchar(64) NOT NULL,
  `Fullname` varchar(64) DEFAULT NULL,
  `Phone` varchar(11) DEFAULT NULL,
  `Email` varchar(64) DEFAULT NULL,
  `Avatar` varchar(255) DEFAULT '/assets/img/default-avatar.png',
  `Money` int(11) DEFAULT 0,
  `Status` tinyint(4) DEFAULT 1,
  `CreatedAt` datetime(3) DEFAULT current_timestamp(3),
  `AccountTypeID` int(11) DEFAULT NULL,
  PRIMARY KEY (`Username`),
  UNIQUE KEY `Email` (`Email`),
  KEY `AccountTypeID` (`AccountTypeID`),
  CONSTRAINT `users_ibfk_1` FOREIGN KEY (`AccountTypeID`) REFERENCES `account_types` (`AccountTypeID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES ('admin','$2y$10$Pi//Mf9zKbABjBQYrMZFTOscT6HmnEpAuydvJoxPxv5omRbvMWP4G','Vũ Trọng Khánh','0395367117','VuKhanh@gmail.com','coffeeshopdestop-master/assets/img/user.png',0,1,'2025-07-26 22:40:59.066',1),('nv1','40bd001563085fc35165329ea1ff5c5ecbdbbeef','Nhân viên A','0999999999','nv1@gmail.com','coffeeshopdestop-master/assets/img/user.png',0,1,'2025-07-26 22:40:59.066',2),('user1','40bd001563085fc35165329ea1ff5c5ecbdbbeef','Nguyễn Văn A','0888888888','user1@gmail.com','coffeeshopdestop-master/assets/img/user.png',0,1,'2025-07-26 22:40:59.066',3);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vouchers`
--

DROP TABLE IF EXISTS `vouchers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `vouchers` (
  `VoucherID` int(11) NOT NULL AUTO_INCREMENT,
  `Code` varchar(32) NOT NULL,
  `Title` varchar(120) NOT NULL,
  `DiscountType` varchar(20) NOT NULL DEFAULT 'fixed',
  `DiscountValue` int(11) NOT NULL DEFAULT 0,
  `MaxDiscount` int(11) DEFAULT NULL,
  `MinOrder` int(11) NOT NULL DEFAULT 0,
  `UsageLimit` int(11) NOT NULL DEFAULT 100,
  `UsedCount` int(11) NOT NULL DEFAULT 0,
  `Status` tinyint(1) NOT NULL DEFAULT 1,
  `CreatedAt` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`VoucherID`),
  UNIQUE KEY `Code` (`Code`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vouchers`
--

LOCK TABLES `vouchers` WRITE;
/*!40000 ALTER TABLE `vouchers` DISABLE KEYS */;
INSERT INTO `vouchers` VALUES (1,'22NEW10','Giảm 10% đơn bất kỳ (tối đa 30.000đ)','percent',10,30000,0,500,0,1,'2026-12-22 23:11:05'),(2,'COMBO20','Giảm 20.000đ cho đơn từ 100.000đ','fixed',20000,NULL,100000,300,0,1,'2026-12-22 23:11:05'),(3,'FREESHIP','Miễn phí giao hàng toàn bộ đơn','freeship',0,NULL,0,500,0,1,'2026-12-22 23:11:05');
/*!40000 ALTER TABLE `vouchers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'coffee_db'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-22 23:19:08
