-- 22COFFEE Menu Expansion v3 (6 categories, 24+ items)
USE coffee_db;
SET NAMES utf8mb4;

INSERT INTO `categories` (`CategoryID`, `CategoryName`) VALUES
  (1, 'Cà phê truyền thống'),
  (2, 'Latte & Espresso'),
  (3, 'Matcha & Trà'),
  (4, 'Đá xay & Signature'),
  (5, 'Cold Brew & Trái cây'),
  (6, 'Bánh ngọt & Ăn kèm')
ON DUPLICATE KEY UPDATE `CategoryName` = VALUES(`CategoryName`);

-- Update existing 8 core products cleanly
UPDATE `products` SET `CategoryID`=1, `Image`='coffeeshopdestop-master/assets/img/cfden1.jpg', `IsFeatured`=1, `Tag`='Đặc trưng', `SoldCount`=248 WHERE `ProductID`=1;
UPDATE `products` SET `CategoryID`=1, `Image`='coffeeshopdestop-master/assets/img/cfsua2.jpg', `IsFeatured`=1, `Tag`='Bán chạy', `SoldCount`=315 WHERE `ProductID`=2;
UPDATE `products` SET `CategoryID`=1, `Image`='coffeeshopdestop-master/assets/img/cfbacxiu1.jpg', `IsFeatured`=1, `Tag`='Yêu thích', `SoldCount`=284 WHERE `ProductID`=3;
UPDATE `products` SET `CategoryID`=4, `Image`='coffeeshopdestop-master/assets/img/cfmuoi1.jpg', `IsFeatured`=1, `Tag`='Signature', `SoldCount`=412 WHERE `ProductID`=4;
UPDATE `products` SET `CategoryID`=2, `Image`='coffeeshopdestop-master/assets/img/socola3.jpg', `IsFeatured`=1, `Tag`='Đặc biệt', `SoldCount`=196 WHERE `ProductID`=5;
UPDATE `products` SET `CategoryID`=2, `Image`='coffeeshopdestop-master/assets/img/americano3.jpg', `IsFeatured`=1, `Tag`='Tỉnh táo', `SoldCount`=172 WHERE `ProductID`=6;
UPDATE `products` SET `CategoryID`=3, `Image`='coffeeshopdestop-master/assets/img/matcha3.jpg', `IsFeatured`=1, `Tag`='Mới', `SoldCount`=198 WHERE `ProductID`=7;
UPDATE `products` SET `CategoryID`=1, `Image`='coffeeshopdestop-master/assets/img/moka2.jpg', `IsFeatured`=1, `Tag`='Rang mộc', `SoldCount`=149 WHERE `ProductID`=8;

-- Insert expanded rich menu (IDs 9..24) using verified local & generated studio photos
INSERT INTO `products` (`ProductID`, `ProductName`, `Description`, `Price`, `Image`, `CategoryID`, `Status`, `IsFeatured`, `Tag`, `SoldCount`) VALUES
  (9,  'Cold Brew Cam Vàng', 'Ủ lạnh 18 giờ từ hạt Arabica Cầu Đất, hòa quyện lát cam vàng tươi và hương thảo thơm dịu.', 49000, 'assets/img/gen/coldbrew_orange.jpg', 5, 1, 1, 'Signature', 226),
  (10, 'Trà Vải Hoa Hồng', 'Trà ô long thanh mát kết hợp vải thiều mọng nước và cánh hoa hồng khô thơm dịu nhẹ.', 45000, 'assets/img/gen/tra_vai.jpg', 3, 1, 1, 'Bán chạy', 208),
  (11, 'Croissant Bơ Pháp', 'Bánh sừng bò ngàn lớp nướng vàng rộm mỗi sáng từ bơ Pháp nguyên chất, giòn ngoài mềm trong.', 38000, 'assets/img/gen/croissant.jpg', 6, 1, 1, 'Mới ra lò', 185),
  (12, 'Phin Nâu Truyền Thống', 'Đậm vị Robusta Đắk Lắk rang mộc pha phin chậm cùng sữa đặc béo ngậy đúng chất phố xưa.', 29000, 'coffeeshopdestop-master/assets/img/cfsua2.jpg', 1, 1, 0, 'Truyền thống', 164),
  (13, 'Espresso Đôi Nguyên Bản', 'Chiết xuất áp suất chuẩn 9 bar tạo lớp crema vàng óng, hậu vị socola đen và hạt dẻ nướng.', 35000, 'coffeeshopdestop-master/assets/img/cfden1.jpg', 2, 1, 0, 'Đậm vị', 132),
  (14, 'Cappuccino Bọt Mịn Ý', 'Tỷ lệ 1:1:1 hoàn hảo giữa espresso nóng, sữa tươi hấp và lớp bọt mịn màng êm ái.', 46000, 'coffeeshopdestop-master/assets/img/cfbacxiu1.jpg', 2, 1, 0, 'Yêu thích', 154),
  (15, 'Cà Phê Cốt Dừa Đá Xay', 'Cốt dừa tươi xay mịn mát lạnh rưới espresso nóng đậm đà, phủ vụn dừa nướng giòn.', 48000, 'coffeeshopdestop-master/assets/img/cfmuoi1.jpg', 4, 1, 0, 'Signature', 190),
  (16, 'Latte Caramel Rang Chậm', 'Vị ngọt ấm của sốt caramel tự nấu quyện cùng sữa tươi thanh trùng và espresso rang vừa.', 49000, 'coffeeshopdestop-master/assets/img/socola3.jpg', 2, 1, 0, 'Đặc biệt', 141),
  (17, 'Matcha Kem Cheese Mặn', 'Bột matcha Uji xanh mướt sánh mịn cùng lớp kem phô mai mặn béo nhẹ không gây ngấy.', 58000, 'coffeeshopdestop-master/assets/img/matcha3.jpg', 3, 1, 0, 'Bán chạy', 173),
  (18, 'Trà Đào Cam Sả 22', 'Hồng trà ủ lạnh thơm nồng vị sả tươi, cam vàng và từng miếng đào giòn ngọt thanh.', 44000, 'assets/img/gen/tra_vai.jpg', 3, 1, 0, 'Giải nhiệt', 162),
  (19, 'Cold Brew Mật Ong Rừng', 'Cà phê ủ lạnh êm dịu không gắt đắng, thêm chút mật ong hoa rừng vùng cao Tây Bắc.', 52000, 'assets/img/gen/coldbrew_orange.jpg', 5, 1, 0, 'Đặc sản', 129),
  (20, 'Cold Brew Tonic Chanh Vàng', 'Sự kết hợp sảng khoái giữa espresso ủ lạnh, nước tonic sủi tăm và vỏ chanh vàng tươi.', 50000, 'coffeeshopdestop-master/assets/img/americano3.jpg', 5, 1, 0, 'Mới', 97),
  (21, 'Socola Marou Đá Xay', 'Socola đen Việt Nam 70% ca cao xay mịn cùng đá tuyết, kem tươi và bột cacao nguyên chất.', 56000, 'coffeeshopdestop-master/assets/img/socola3.jpg', 4, 1, 0, 'Đặc biệt', 145),
  (22, 'Combo Sáng Tỉnh Táo', 'Gồm 1 Croissant Bơ Pháp nướng nóng kèm 1 ly Cà phê đen/sữa hoặc Americano tùy chọn.', 59000, 'assets/img/gen/croissant.jpg', 6, 1, 0, 'Tiết kiệm', 118),
  (23, 'Mocha Hạt Dẻ Đá Xay', 'Hòa quyện socola đen, siro hạt dẻ thơm lừng và cà phê espresso tạo độ béo mượt cuốn hút.', 55000, 'coffeeshopdestop-master/assets/img/moka2.jpg', 4, 1, 0, 'Yêu thích', 112),
  (24, 'Trà Ô Long Mật Ong Nhài', 'Hương hoa nhài thoảng nhẹ trên nền trà ô long rang dịu, ít ngọt tốt cho sức khỏe.', 42000, 'assets/img/gen/tra_vai.jpg', 5, 1, 0, 'Healthy', 88)
ON DUPLICATE KEY UPDATE
  `ProductName` = VALUES(`ProductName`),
  `Description` = VALUES(`Description`),
  `Price` = VALUES(`Price`),
  `Image` = VALUES(`Image`),
  `CategoryID` = VALUES(`CategoryID`),
  `Tag` = VALUES(`Tag`),
  `Status` = 1;
