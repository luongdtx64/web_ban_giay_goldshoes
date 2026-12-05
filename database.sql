-- GoldSole - CSDL website bán giày
SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS shoe_shop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shoe_shop;

DROP TABLE IF EXISTS order_items, orders, products, categories, users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  phone VARCHAR(20) DEFAULT '',
  address VARCHAR(255) DEFAULT '',
  role ENUM('customer','admin') NOT NULL DEFAULT 'customer',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(80) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  category_id INT NOT NULL,
  name VARCHAR(150) NOT NULL,
  brand VARCHAR(60) DEFAULT '',
  description TEXT,
  price INT NOT NULL,
  old_price INT DEFAULT NULL,
  sizes VARCHAR(100) NOT NULL DEFAULT '38,39,40,41,42,43',
  stock INT NOT NULL DEFAULT 0,
  image VARCHAR(255) DEFAULT '',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id)
) ENGINE=InnoDB;

CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  customer_name VARCHAR(100) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  address VARCHAR(255) NOT NULL,
  note VARCHAR(255) DEFAULT '',
  total INT NOT NULL,
  status ENUM('pending','confirmed','shipping','completed','cancelled') NOT NULL DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  product_name VARCHAR(150) NOT NULL,
  size VARCHAR(10) NOT NULL,
  price INT NOT NULL,
  quantity INT NOT NULL,
  FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id)
) ENGINE=InnoDB;

-- Tài khoản mẫu: admin@goldsole.vn / admin123  |  khach@goldsole.vn / 123456
INSERT INTO users (name,email,password,phone,address,role) VALUES
('Quản trị viên','admin@goldsole.vn','$2y$10$/GMiush7oQctKQGEfox3buzq5r51CkV6iFH/VdP7akQ8maAnvlrmK','0900000001','Hà Nội','admin'),
('Nguyễn Văn Khách','khach@goldsole.vn','$2y$10$g549vLQR8JBO5iu.14AsUOe88nj1ylQT22OKgS8SvsBC9v5KX584.','0900000002','12 Cầu Giấy, Hà Nội','customer');

INSERT INTO categories (name) VALUES ('Sneaker'),('Giày chạy bộ'),('Giày da'),('Sandal');

INSERT INTO products (category_id,name,brand,description,price,old_price,sizes,stock,image) VALUES
(1,'Street Black Low','GoldSole','Sneaker cổ thấp màu đen, đế cao su êm, phối chỉ vàng nổi bật. Phù hợp đi làm, đi chơi hằng ngày.',890000,1090000,'38,39,40,41,42,43',25,'shoe-1.svg'),
(1,'Cloud White Classic','GoldSole','Sneaker trắng tối giản, da PU dễ lau chùi, đế êm nhẹ. Dễ phối với mọi trang phục.',790000,NULL,'37,38,39,40,41,42',30,'shoe-2.svg'),
(1,'Amber Pulse','Urban Step','Sneaker màu vàng hổ phách, form hơi chunky, tăng chiều cao nhẹ và rất dễ gây chú ý.',990000,1190000,'38,39,40,41,42,43',18,'shoe-3.svg'),
(1,'Night Runner Mid','Urban Step','Sneaker cổ lửng màu đen, lót trong êm, ôm cổ chân chắc chắn.',1090000,NULL,'39,40,41,42,43,44',12,'shoe-4.svg'),
(2,'Swift Run 2.0','Vanguard','Giày chạy bộ lưới thoáng khí, đế đệm êm giảm chấn, trọng lượng nhẹ cho quãng đường dài.',1290000,1490000,'39,40,41,42,43,44',20,'shoe-5.svg'),
(2,'Dash Yellow','Vanguard','Giày chạy bộ màu vàng neon dễ nhận biết khi chạy buổi tối, đế bám đường tốt.',1190000,NULL,'38,39,40,41,42,43',15,'shoe-6.svg'),
(2,'Marathon Lite','GoldSole','Giày chạy nhẹ, thân lưới đàn hồi, đế mềm phù hợp tập luyện hằng ngày.',1390000,NULL,'39,40,41,42,43,44',10,'shoe-7.svg'),
(3,'Oxford Noir','Atelier 88','Giày da bò màu đen, đường may thủ công, đế da bền đẹp. Lựa chọn cho công sở và sự kiện.',1590000,1890000,'39,40,41,42,43',14,'shoe-8.svg'),
(3,'Derby Brown','Atelier 88','Giày derby da nâu đậm, form thanh lịch, đệm lót da mềm.',1490000,NULL,'39,40,41,42,43',9,'shoe-9.svg'),
(3,'Loafer Gold Bit','Atelier 88','Giày lười da đen, điểm nhấn khóa vàng ở mặt giày, dễ xỏ và gọn gàng.',1390000,NULL,'39,40,41,42,43',11,'shoe-10.svg'),
(4,'Sport Sandal Black','Urban Step','Sandal quai ngang đệm êm, quai dán điều chỉnh vừa chân, đi mưa nắng đều tiện.',490000,590000,'38,39,40,41,42,43',40,'shoe-11.svg'),
(4,'Sandal Sand','GoldSole','Sandal màu cát, đế chống trơn, nhẹ và thoáng cho mùa hè.',450000,NULL,'37,38,39,40,41,42',35,'shoe-12.svg');

-- Đơn hàng mẫu (để trang quản trị có dữ liệu khi chạy thử). Tồn kho đã trừ tương ứng.
INSERT INTO orders (id,user_id,customer_name,phone,address,note,total,status,created_at) VALUES
(1,2,'Nguyễn Văn Khách','0900000002','12 Cầu Giấy, Hà Nội','',2180000,'completed','2026-11-20 10:15:00'),
(2,2,'Nguyễn Văn Khách','0900000002','12 Cầu Giấy, Hà Nội','Giao giờ hành chính',1590000,'shipping','2026-12-01 09:30:00'),
(3,2,'Nguyễn Văn Khách','0900000002','12 Cầu Giấy, Hà Nội','',1980000,'confirmed','2026-12-03 14:05:00'),
(4,2,'Nguyễn Văn Khách','0900000002','12 Cầu Giấy, Hà Nội','Gọi trước khi giao',1680000,'pending','2026-12-04 20:40:00'),
(5,2,'Nguyễn Văn Khách','0900000002','12 Cầu Giấy, Hà Nội','',1390000,'cancelled','2026-11-25 16:20:00');

INSERT INTO order_items (order_id,product_id,product_name,size,price,quantity) VALUES
(1,1,'Street Black Low','41',890000,1),
(1,5,'Swift Run 2.0','42',1290000,1),
(2,8,'Oxford Noir','41',1590000,1),
(3,3,'Amber Pulse','40',990000,2),
(4,11,'Sport Sandal Black','40',490000,1),
(4,6,'Dash Yellow','41',1190000,1),
(5,10,'Loafer Gold Bit','42',1390000,1);

UPDATE products SET stock = stock - 1 WHERE id IN (1,5,8,11,6);
UPDATE products SET stock = stock - 2 WHERE id = 3;
