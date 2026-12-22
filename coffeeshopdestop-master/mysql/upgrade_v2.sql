-- 22COFFEE Schema Upgrade (safe / idempotent)
USE coffee_db;
SET NAMES utf8mb4;

-- Ensure extra columns on products
ALTER TABLE `products`
  ADD COLUMN IF NOT EXISTS `IsFeatured` TINYINT(1) NOT NULL DEFAULT 0,
  ADD COLUMN IF NOT EXISTS `Tag` VARCHAR(40) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `SoldCount` INT(11) NOT NULL DEFAULT 0,
  ADD COLUMN IF NOT EXISTS `CreatedAt` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP;

-- Ensure extra columns on orders
ALTER TABLE `orders`
  ADD COLUMN IF NOT EXISTS `ShippingName` VARCHAR(100) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `ShippingPhone` VARCHAR(20) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `ShippingAddress` VARCHAR(255) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `Note` TEXT DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `PaymentMethod` VARCHAR(30) NOT NULL DEFAULT 'COD',
  ADD COLUMN IF NOT EXISTS `PaymentCode` VARCHAR(100) DEFAULT NULL,
  ADD COLUMN IF NOT EXISTS `PaymentImage` VARCHAR(255) DEFAULT NULL;

-- Ensure extra columns on order_details
ALTER TABLE `order_details`
  ADD COLUMN IF NOT EXISTS `Size` VARCHAR(10) NOT NULL DEFAULT 'M',
  ADD COLUMN IF NOT EXISTS `Options` VARCHAR(150) DEFAULT NULL;

-- Create contacts table
CREATE TABLE IF NOT EXISTS `contacts` (
  `ContactID` INT(11) NOT NULL AUTO_INCREMENT,
  `Name` VARCHAR(100) NOT NULL,
  `Email` VARCHAR(120) NOT NULL,
  `Phone` VARCHAR(25) DEFAULT NULL,
  `Subject` VARCHAR(150) DEFAULT 'Liên hệ chung',
  `Message` TEXT NOT NULL,
  `Status` VARCHAR(30) NOT NULL DEFAULT 'Mới',
  `CreatedAt` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`ContactID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Create reviews table
CREATE TABLE IF NOT EXISTS `reviews` (
  `ReviewID` INT(11) NOT NULL AUTO_INCREMENT,
  `ProductID` INT(11) DEFAULT NULL,
  `Username` VARCHAR(64) DEFAULT NULL,
  `AuthorName` VARCHAR(100) NOT NULL,
  `Rating` TINYINT(4) NOT NULL DEFAULT 5,
  `Comment` TEXT NOT NULL,
  `IsApproved` TINYINT(1) NOT NULL DEFAULT 1,
  `CreatedAt` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`ReviewID`),
  KEY `idx_reviews_product` (`ProductID`),
  CONSTRAINT `fk_reviews_product` FOREIGN KEY (`ProductID`) REFERENCES `products` (`ProductID`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Normalize existing image paths to match repo layout
UPDATE `products` SET `Image` = 'coffeeshopdestop-master/assets/img/cfden1.jpg', `IsFeatured` = 1, `Tag` = 'Đặc trưng', `SoldCount` = 148 WHERE `ProductID` = 1;
UPDATE `products` SET `Image` = 'coffeeshopdestop-master/assets/img/cfsua2.jpg', `IsFeatured` = 1, `Tag` = 'Bán chạy', `SoldCount` = 215 WHERE `ProductID` = 2;
UPDATE `products` SET `Image` = 'coffeeshopdestop-master/assets/img/cfbacxiu1.jpg', `IsFeatured` = 1, `Tag` = 'Yêu thích', `SoldCount` = 184 WHERE `ProductID` = 3;
UPDATE `products` SET `Image` = 'coffeeshopdestop-master/assets/img/cfmuoi1.jpg', `IsFeatured` = 1, `Tag` = 'Bán chạy', `SoldCount` = 232 WHERE `ProductID` = 4;
UPDATE `products` SET `Image` = 'coffeeshopdestop-master/assets/img/socola3.jpg', `IsFeatured` = 1, `Tag` = 'Đặc biệt', `SoldCount` = 126 WHERE `ProductID` = 5;
UPDATE `products` SET `Image` = 'coffeeshopdestop-master/assets/img/americano3.jpg', `IsFeatured` = 1, `Tag` = 'Tỉnh táo', `SoldCount` = 112 WHERE `ProductID` = 6;
UPDATE `products` SET `Image` = 'coffeeshopdestop-master/assets/img/matcha3.jpg', `IsFeatured` = 1, `Tag` = 'Mới', `SoldCount` = 98 WHERE `ProductID` = 7;

-- Add 2 more signature products using existing local images if not already present
INSERT INTO `products` (`ProductID`, `ProductName`, `Description`, `Price`, `Image`, `CategoryID`, `Status`, `IsFeatured`, `Tag`, `SoldCount`)
VALUES
  (8, 'Moka Pha Phin', 'Hương thơm thanh tao quyện vị chua nhẹ tinh tế của hạt Moka Cầu Đất rang mộc.', 45000, 'coffeeshopdestop-master/assets/img/moka2.jpg', 1, 1, 1, 'Rang mộc', 89),
  (9, 'Latte Caramel Hạt Dẻ', 'Lớp espresso đậm đà hòa cùng sữa tươi đánh mịn và siro caramel ấm dịu.', 48000, 'coffeeshopdestop-master/assets/img/socola3.jpg', 4, 1, 0, 'Đặc biệt', 76)
ON DUPLICATE KEY UPDATE `ProductName` = VALUES(`ProductName`);

-- Normalize avatars
UPDATE `users` SET `Avatar` = 'coffeeshopdestop-master/assets/img/user.png'
WHERE `Avatar` IS NULL OR `Avatar` = '' OR `Avatar` = '/assets/img/default-avatar.png';

-- Ensure a 4th category for Cold Brew & Signature
INSERT INTO `categories` (`CategoryID`, `CategoryName`)
VALUES (4, 'Đá xay & Signature')
ON DUPLICATE KEY UPDATE `CategoryName` = VALUES(`CategoryName`);

-- Seed realistic sample orders if empty
INSERT INTO `orders` (`OrderID`, `Username`, `OrderDate`, `TotalAmount`, `Status`, `ShippingName`, `ShippingPhone`, `ShippingAddress`, `Note`, `PaymentMethod`, `PaymentCode`)
SELECT 1, 'user1', DATE_SUB(NOW(), INTERVAL 6 DAY), 109000, 'Hoàn thành', 'Nguyễn Văn A', '0888888888', '128 Nguyễn Tất Thành, Yên Bái', 'Ít đường, giao giờ hành chính', 'COD', NULL
WHERE NOT EXISTS (SELECT 1 FROM `orders` WHERE `OrderID` = 1);

INSERT INTO `orders` (`OrderID`, `Username`, `OrderDate`, `TotalAmount`, `Status`, `ShippingName`, `ShippingPhone`, `ShippingAddress`, `Note`, `PaymentMethod`, `PaymentCode`)
SELECT 2, 'user1', DATE_SUB(NOW(), INTERVAL 4 DAY), 137000, 'Hoàn thành', 'Trần Minh Anh', '0912345678', '45 Điện Biên, Yên Bái', 'Không đá cho ly Matcha', 'Chuyển khoản', '22CF-8842'
WHERE NOT EXISTS (SELECT 1 FROM `orders` WHERE `OrderID` = 2);

INSERT INTO `orders` (`OrderID`, `Username`, `OrderDate`, `TotalAmount`, `Status`, `ShippingName`, `ShippingPhone`, `ShippingAddress`, `Note`, `PaymentMethod`, `PaymentCode`)
SELECT 3, 'user1', DATE_SUB(NOW(), INTERVAL 2 DAY), 82000, 'Đang giao', 'Lê Hoàng Nam', '0987654321', '12 Lý Tự Trọng, Yên Bái', 'Giao nhanh giúp mình', 'Chuyển khoản', '22CF-9104'
WHERE NOT EXISTS (SELECT 1 FROM `orders` WHERE `OrderID` = 3);

INSERT INTO `orders` (`OrderID`, `Username`, `OrderDate`, `TotalAmount`, `Status`, `ShippingName`, `ShippingPhone`, `ShippingAddress`, `Note`, `PaymentMethod`, `PaymentCode`)
SELECT 4, 'user1', DATE_SUB(NOW(), INTERVAL 5 HOUR), 97000, 'Chờ xác nhận', 'Phạm Thu Hà', '0904112233', '88 Hoàng Hoa Thám, Yên Bái', '50% đường, nhiều đá', 'COD', NULL
WHERE NOT EXISTS (SELECT 1 FROM `orders` WHERE `OrderID` = 4);

INSERT INTO `order_details` (`OrderDetailID`, `OrderID`, `ProductID`, `Quantity`, `Price`, `Size`, `Options`)
SELECT 1, 1, 4, 2, 40000, 'M', '50% đường • Đá vừa' WHERE NOT EXISTS (SELECT 1 FROM `order_details` WHERE `OrderDetailID` = 1);
INSERT INTO `order_details` (`OrderDetailID`, `OrderID`, `ProductID`, `Quantity`, `Price`, `Size`, `Options`)
SELECT 2, 1, 2, 1, 29000, 'M', '70% đường • Đá vừa' WHERE NOT EXISTS (SELECT 1 FROM `order_details` WHERE `OrderDetailID` = 2);
INSERT INTO `order_details` (`OrderDetailID`, `OrderID`, `ProductID`, `Quantity`, `Price`, `Size`, `Options`)
SELECT 3, 2, 7, 1, 55000, 'L', '50% đường • Không đá' WHERE NOT EXISTS (SELECT 1 FROM `order_details` WHERE `OrderDetailID` = 3);
INSERT INTO `order_details` (`OrderDetailID`, `OrderID`, `ProductID`, `Quantity`, `Price`, `Size`, `Options`)
SELECT 4, 2, 5, 2, 41000, 'M', '70% đường • Nóng' WHERE NOT EXISTS (SELECT 1 FROM `order_details` WHERE `OrderDetailID` = 4);
INSERT INTO `order_details` (`OrderDetailID`, `OrderID`, `ProductID`, `Quantity`, `Price`, `Size`, `Options`)
SELECT 5, 3, 5, 1, 42000, 'M', '70% đường • Đá vừa' WHERE NOT EXISTS (SELECT 1 FROM `order_details` WHERE `OrderDetailID` = 5);
INSERT INTO `order_details` (`OrderDetailID`, `OrderID`, `ProductID`, `Quantity`, `Price`, `Size`, `Options`)
SELECT 6, 3, 4, 1, 40000, 'M', '50% đường • Đá vừa' WHERE NOT EXISTS (SELECT 1 FROM `order_details` WHERE `OrderDetailID` = 6);
INSERT INTO `order_details` (`OrderDetailID`, `OrderID`, `ProductID`, `Quantity`, `Price`, `Size`, `Options`)
SELECT 7, 4, 7, 1, 55000, 'M', '50% đường • Nhiều đá' WHERE NOT EXISTS (SELECT 1 FROM `order_details` WHERE `OrderDetailID` = 7);
INSERT INTO `order_details` (`OrderDetailID`, `OrderID`, `ProductID`, `Quantity`, `Price`, `Size`, `Options`)
SELECT 8, 4, 5, 1, 42000, 'M', '100% đường • Đá vừa' WHERE NOT EXISTS (SELECT 1 FROM `order_details` WHERE `OrderDetailID` = 8);

-- Seed sample contacts if empty
INSERT INTO `contacts` (`ContactID`, `Name`, `Email`, `Phone`, `Subject`, `Message`, `Status`, `CreatedAt`)
SELECT 1, 'Minh Châu', 'minhchau@example.com', '0911223344', 'Đặt bàn nhóm', 'Mình muốn đặt bàn cho nhóm 8 người tối thứ 6 tuần này lúc 19h30.', 'Mới', DATE_SUB(NOW(), INTERVAL 1 DAY)
WHERE NOT EXISTS (SELECT 1 FROM `contacts` WHERE `ContactID` = 1);

INSERT INTO `contacts` (`ContactID`, `Name`, `Email`, `Phone`, `Subject`, `Message`, `Status`, `CreatedAt`)
SELECT 2, 'Đức Huy', 'duchuy@example.com', '0933445566', 'Hợp tác workshop', 'Bên mình muốn tổ chức workshop vẽ màu nước nhỏ vào sáng Chủ nhật tại 22COFFEE.', 'Đã đọc', DATE_SUB(NOW(), INTERVAL 3 DAY)
WHERE NOT EXISTS (SELECT 1 FROM `contacts` WHERE `ContactID` = 2);

-- Seed sample reviews if empty
INSERT INTO `reviews` (`ReviewID`, `ProductID`, `Username`, `AuthorName`, `Rating`, `Comment`, `IsApproved`)
SELECT 1, 4, 'user1', 'Nguyễn Minh Anh', 5, 'Cà phê muối lớp kem mặn béo vừa phải, không bị ngấy. Mỗi sáng trước giờ làm đều phải ghé gọi một ly.', 1
WHERE NOT EXISTS (SELECT 1 FROM `reviews` WHERE `ReviewID` = 1);

INSERT INTO `reviews` (`ReviewID`, `ProductID`, `Username`, `AuthorName`, `Rating`, `Comment`, `IsApproved`)
SELECT 2, 3, 'user1', 'Trần Hoàng Phúc', 5, 'Không gian yên tĩnh, nhạc rất chill, bạc xỉu thơm đúng kiểu rang mộc truyền thống.', 1
WHERE NOT EXISTS (SELECT 1 FROM `reviews` WHERE `ReviewID` = 2);

INSERT INTO `reviews` (`ReviewID`, `ProductID`, `Username`, `AuthorName`, `Rating`, `Comment`, `IsApproved`)
SELECT 3, 5, 'user1', 'Lê Phương Thảo', 5, 'Latte socola Marou thơm nồng, vị đắng nhẹ hòa cùng sữa nóng cực kỳ hợp những ngày trời se lạnh.', 1
WHERE NOT EXISTS (SELECT 1 FROM `reviews` WHERE `ReviewID` = 3);
