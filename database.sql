-- =====================================================
-- E-Commerce Database Schema (MySQL)
-- =====================================================
CREATE DATABASE IF NOT EXISTS ecommerce_lao CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ecommerce_lao;

-- Roles
CREATE TABLE roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) UNIQUE NOT NULL,
    display_name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Permissions (each menu / feature)
CREATE TABLE permissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) UNIQUE NOT NULL,
    display_name VARCHAR(150) NOT NULL,
    module VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Role - Permission mapping (admin can configure which role sees which menu)
CREATE TABLE role_permissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    role_id INT NOT NULL,
    permission_id INT NOT NULL,
    FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE,
    FOREIGN KEY (permission_id) REFERENCES permissions(id) ON DELETE CASCADE,
    UNIQUE KEY unique_rp (role_id, permission_id)
);

-- Users
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    role_id INT NOT NULL DEFAULT 3,
    name VARCHAR(150) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    phone VARCHAR(30),
    password VARCHAR(255),
    avatar VARCHAR(255),
    provider VARCHAR(30) DEFAULT 'local',
    provider_id VARCHAR(255),
    address TEXT,
    status ENUM('active','inactive','banned') DEFAULT 'active',
    remember_token VARCHAR(100),
    email_verified_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id) REFERENCES roles(id)
);

-- Vendors (extra profile for role=vendor)
CREATE TABLE vendors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNIQUE NOT NULL,
    shop_name VARCHAR(200) NOT NULL,
    shop_slug VARCHAR(200) UNIQUE NOT NULL,
    logo VARCHAR(255),
    description TEXT,
    bank_account VARCHAR(100),
    approved TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Categories
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    parent_id INT NULL,
    name VARCHAR(150) NOT NULL,
    slug VARCHAR(150) UNIQUE NOT NULL,
    icon VARCHAR(100),
    image VARCHAR(255),
    status TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    vendor_id INT NULL,
    category_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    sku VARCHAR(100) UNIQUE,
    description TEXT,
    short_description VARCHAR(500),
    price DECIMAL(12,2) NOT NULL,
    sale_price DECIMAL(12,2),
    stock INT DEFAULT 0,
    image VARCHAR(255),
    gallery TEXT,
    featured TINYINT(1) DEFAULT 0,
    status ENUM('draft','published','out_of_stock') DEFAULT 'published',
    views INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (vendor_id) REFERENCES vendors(id) ON DELETE SET NULL,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

-- Cart
CREATE TABLE carts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    session_id VARCHAR(100),
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Orders
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_number VARCHAR(50) UNIQUE NOT NULL,
    user_id INT NOT NULL,
    subtotal DECIMAL(12,2) NOT NULL,
    shipping_fee DECIMAL(12,2) DEFAULT 0,
    tax DECIMAL(12,2) DEFAULT 0,
    total DECIMAL(12,2) NOT NULL,
    payment_method ENUM('cod','bank_transfer','bcel_one','credit_card') DEFAULT 'cod',
    payment_status ENUM('pending','paid','failed','refunded') DEFAULT 'pending',
    shipping_method VARCHAR(50) DEFAULT 'standard',
    shipping_address TEXT NOT NULL,
    shipping_phone VARCHAR(30) NOT NULL,
    shipping_name VARCHAR(150) NOT NULL,
    tracking_number VARCHAR(100),
    status ENUM('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Order items
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    vendor_id INT NULL,
    product_name VARCHAR(255) NOT NULL,
    price DECIMAL(12,2) NOT NULL,
    quantity INT NOT NULL,
    subtotal DECIMAL(12,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Order tracking history
CREATE TABLE order_tracking (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    status VARCHAR(50) NOT NULL,
    note TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

-- Reviews
CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    user_id INT NOT NULL,
    rating TINYINT NOT NULL,
    comment TEXT,
    status ENUM('pending','approved','rejected') DEFAULT 'approved',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Settings
CREATE TABLE settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    `key` VARCHAR(100) UNIQUE NOT NULL,
    value TEXT
);

-- =====================================================
-- SEED DATA
-- =====================================================

INSERT INTO roles (id, name, display_name, description) VALUES
(1, 'admin', 'ຜູ້ດູແລລະບົບ', 'ຈັດການລະບົບທັງໝົດ'),
(2, 'vendor', 'ຜູ້ຂາຍ', 'ຈັດການສິນຄ້າ ແລະ ອໍເດີຂອງຕົນເອງ'),
(3, 'customer', 'ລູກຄ້າ', 'ຊື້ສິນຄ້າ');

INSERT INTO permissions (name, display_name, module) VALUES
('dashboard.view', 'ເບິ່ງໜ້າຫຼັກ Dashboard', 'dashboard'),
('products.manage', 'ຈັດການສິນຄ້າ', 'products'),
('products.own', 'ຈັດການສິນຄ້າຂອງຕົນເອງ', 'products'),
('categories.manage', 'ຈັດການໝວດໝູ່', 'categories'),
('orders.manage', 'ຈັດການອໍເດີທັງໝົດ', 'orders'),
('orders.own', 'ເບິ່ງອໍເດີຂອງຕົນເອງ', 'orders'),
('users.manage', 'ຈັດການຜູ້ໃຊ້', 'users'),
('vendors.manage', 'ຈັດການຜູ້ຂາຍ', 'vendors'),
('roles.manage', 'ຈັດການສິດ ແລະ ບົດບາດ', 'roles'),
('reports.view', 'ເບິ່ງລາຍງານ / Analytics', 'reports'),
('reviews.manage', 'ຈັດການ Review', 'reviews'),
('settings.manage', 'ຕັ້ງຄ່າລະບົບ', 'settings');

-- Admin has all
INSERT INTO role_permissions (role_id, permission_id) SELECT 1, id FROM permissions;
-- Vendor
INSERT INTO role_permissions (role_id, permission_id)
SELECT 2, id FROM permissions WHERE name IN ('dashboard.view','products.own','orders.own','reports.view');
-- Customer
INSERT INTO role_permissions (role_id, permission_id)
SELECT 3, id FROM permissions WHERE name IN ('dashboard.view','orders.own');

-- Default admin: password = admin123
INSERT INTO users (role_id, name, email, password, status, email_verified_at) VALUES
(1, 'Administrator', 'admin@shop.la', '$2y$10$P6TbuyJVyYMY.Lj4YIwEX.ThT4fBr7cNl32Rf0phfZWqiy9tQgxJK', 'active', NOW()),
(2, 'ຮ້ານຕົວຢ່າງ', 'vendor@shop.la', '$2y$10$P6TbuyJVyYMY.Lj4YIwEX.ThT4fBr7cNl32Rf0phfZWqiy9tQgxJK', 'active', NOW()),
(3, 'ລູກຄ້າຕົວຢ່າງ', 'customer@shop.la', '$2y$10$P6TbuyJVyYMY.Lj4YIwEX.ThT4fBr7cNl32Rf0phfZWqiy9tQgxJK', 'active', NOW());

INSERT INTO vendors (user_id, shop_name, shop_slug, description, approved) VALUES
(2, 'ຮ້ານຕົວຢ່າງ Lao Shop', 'lao-shop', 'ຮ້ານຂາຍສິນຄ້າຫຼາກຫຼາຍ', 1);

INSERT INTO categories (name, slug, icon) VALUES
('ເອເລັກໂຕຣນິກ', 'electronics', 'fa-mobile-screen'),
('ເສື້ອຜ້າ ແລະ ແຟຊັ່ນ', 'fashion', 'fa-shirt'),
('ອາຫານ ແລະ ເຄື່ອງດື່ມ', 'food-drinks', 'fa-utensils'),
('ຄວາມງາມ ແລະ ສຸຂະພາບ', 'beauty-health', 'fa-heart-pulse'),
('ເຄື່ອງໃຊ້ໃນເຮືອນ', 'home-living', 'fa-house'),
('ກິລາ ແລະ ກາງແຈ້ງ', 'sports', 'fa-futbol');

INSERT INTO products (vendor_id, category_id, name, slug, sku, description, short_description, price, sale_price, stock, image, featured, status) VALUES
(1, 1, 'ໂທລະສັບມືຖື Smartphone Pro Max', 'smartphone-pro-max', 'SP001', 'ໂທລະສັບລຸ້ນໃໝ່ຫຼ້າສຸດ ພ້ອມກ້ອງຊັດເຈນ ແລະ ແບັດເຕີຣີ້ອຶດ', 'ໂທລະສັບປະສິດທິພາບສູງ', 8500000, 7900000, 15, 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=600', 1, 'published'),
(1, 1, 'ຫູຟັງໄຮ້ສາຍ Wireless Earbuds', 'wireless-earbuds', 'SP002', 'ຫູຟັງບລູທູດ ຄຸນນະພາບສຽງດີເລີດ', 'ຫູຟັງໄຮ້ສາຍລຸ້ນໃໝ່', 750000, 650000, 40, 'https://images.unsplash.com/photo-1590658268037-6bf12165a8df?w=600', 1, 'published'),
(1, 2, 'ເສື້ອຢືດຄໍກົມ Cotton 100%', 'cotton-tshirt', 'SP003', 'ເສື້ອຢືດຄຸນນະພາບດີ ໃສ່ສະບາຍ', 'ເສື້ອຢືດ Cotton', 120000, NULL, 100, 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=600', 0, 'published'),
(1, 3, 'ກາເຟລາວແທ້ Bolaven', 'lao-coffee-bolaven', 'SP004', 'ກາເຟຄົ່ວອົບຈາກທົ່ງພຽງບໍລິເວນ', 'ກາເຟລາວ 250g', 85000, 75000, 200, 'https://images.unsplash.com/photo-1447933601403-0c6688de566e?w=600', 1, 'published'),
(1, 4, 'ຄຣີມບຳລຸງຜິວໜ້າ', 'face-cream', 'SP005', 'ຄຣີມບຳລຸງຜິວ ອ່ອນໂຍນ', 'ຄຣີມທາໜ້າ', 250000, NULL, 60, 'https://images.unsplash.com/photo-1556228720-195a672e8a03?w=600', 0, 'published'),
(1, 5, 'ໂຄມໄຟ LED ຕັ້ງໂຕະ', 'led-desk-lamp', 'SP006', 'ໂຄມໄຟຕັ້ງໂຕະ ປັບແສງໄດ້', 'ໂຄມ LED', 320000, 280000, 30, 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?w=600', 0, 'published'),
(1, 6, 'ບານເຕະຟຸດບານ', 'football', 'SP007', 'ບານເຕະມາດຕະຖານ', 'ບານຟຸດບານ', 180000, NULL, 50, 'https://images.unsplash.com/photo-1614632537190-23e4b2e69c88?w=600', 0, 'published'),
(1, 1, 'ໂນດບຸກ Laptop Ultra', 'laptop-ultra', 'SP008', 'ໂນດບຸກສະເປັກສູງ ສຳລັບເຮັດວຽກ ແລະ ຫຼິ້ນເກມ', 'Laptop ປະສິດທິພາບສູງ', 15500000, 14500000, 8, 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?w=600', 1, 'published');

INSERT INTO settings (`key`, value) VALUES
('site_name', 'Lao Shop - ຮ້ານຄ້າອອນລາຍ'),
('site_logo', ''),
('currency', 'LAK'),
('currency_symbol', '₭'),
('contact_email', 'admin@shop.la'),
('contact_phone', '+856 20 1234 5678');
