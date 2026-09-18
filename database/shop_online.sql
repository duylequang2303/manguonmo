CREATE DATABASE IF NOT EXISTS shop_online CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shop_online;

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    address VARCHAR(255) DEFAULT NULL,
    role ENUM('admin', 'customer') NOT NULL DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(120) NOT NULL,
    status TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE products (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id INT UNSIGNED NOT NULL,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(12,2) NOT NULL DEFAULT 0,
    quantity INT NOT NULL DEFAULT 0,
    image VARCHAR(255) DEFAULT NULL,
    status TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_products_category FOREIGN KEY (category_id) REFERENCES categories(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
);

CREATE TABLE orders (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    customer_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address VARCHAR(255) NOT NULL,
    note VARCHAR(500) DEFAULT NULL,
    total DECIMAL(12,2) NOT NULL DEFAULT 0,
    status ENUM('pending', 'confirmed', 'shipping', 'completed', 'cancelled') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_orders_user FOREIGN KEY (user_id) REFERENCES users(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
);

CREATE TABLE order_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id INT UNSIGNED NOT NULL,
    product_id INT UNSIGNED NOT NULL,
    product_name VARCHAR(200) NOT NULL,
    price DECIMAL(12,2) NOT NULL,
    qty INT NOT NULL,
    subtotal DECIMAL(12,2) NOT NULL,
    CONSTRAINT fk_items_order FOREIGN KEY (order_id) REFERENCES orders(id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_items_product FOREIGN KEY (product_id) REFERENCES products(id)
        ON UPDATE CASCADE ON DELETE RESTRICT
);

INSERT INTO users (name, email, password, phone, address, role) VALUES
('Quản trị viên', 'admin@shop.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0900000000', 'Hà Nội', 'admin'),
('Khách Hàng', 'customer@shop.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0911111111', 'TP. Hồ Chí Minh', 'customer');

INSERT INTO categories (name, slug, status) VALUES
('Điện thoại', 'dien-thoai', 1),
('Laptop', 'laptop', 1),
('Phụ kiện', 'phu-kien', 1);

INSERT INTO products (category_id, name, description, price, quantity, image, status) VALUES
(1, 'Điện thoại Smartphone A1', 'Điện thoại thông minh màn hình 6.5 inch, pin 5000mAh, camera kép.', 4990000, 20, '', 1),
(1, 'Điện thoại Smartphone B2', 'Camera 64MP, sạc nhanh 33W, thiết kế mỏng nhẹ.', 6290000, 15, '', 1),
(2, 'Laptop Văn Phòng 14 inch', 'Laptop văn phòng RAM 8GB, SSD 256GB, phù hợp làm việc.', 12990000, 10, '', 1),
(2, 'Laptop Pro 15 inch', 'Màn hình 15.6 inch, phù hợp học tập và làm việc chuyên nghiệp.', 18990000, 8, '', 1),
(3, 'Tai nghe Bluetooth', 'Tai nghe không dây, pin 20 giờ, âm bass mạnh mẽ.', 390000, 50, '', 1),
(3, 'Sạc dự phòng 10000mAh', 'Sạc dự phòng nhỏ gọn, 2 cổng USB, hỗ trợ sạc nhanh.', 250000, 40, '', 1);

INSERT INTO orders (user_id, customer_name, phone, address, note, total, status) VALUES
(2, 'Khách Hàng', '0911111111', 'TP. Hồ Chí Minh', 'Giao giờ hành chính', 6610000, 'completed'),
(2, 'Khách Hàng', '0911111111', 'TP. Hồ Chí Minh', NULL, 390000, 'pending');

INSERT INTO order_items (order_id, product_id, product_name, price, qty, subtotal) VALUES
(1, 2, 'Điện thoại Smartphone B2', 6290000, 1, 6290000),
(1, 5, 'Tai nghe Bluetooth', 390000, 1, 390000),
(2, 5, 'Tai nghe Bluetooth', 390000, 1, 390000);

