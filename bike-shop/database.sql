-- ============================================
-- BIKE PARTS SHOP - DATABASE SCHEMA
-- ============================================

CREATE DATABASE IF NOT EXISTS bike_shop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bike_shop;

-- ============================================
-- USERS TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- ============================================
-- CATEGORIES TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    icon VARCHAR(50),
    image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================
-- PRODUCTS TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    category VARCHAR(100),
    category_id INT,
    brand VARCHAR(100),
    price DECIMAL(10,2) NOT NULL,
    original_price DECIMAL(10,2),
    stock INT DEFAULT 0,
    image VARCHAR(255),
    images TEXT,
    rating DECIMAL(3,2) DEFAULT 0,
    review_count INT DEFAULT 0,
    is_featured TINYINT(1) DEFAULT 0,
    is_flash_sale TINYINT(1) DEFAULT 0,
    flash_sale_price DECIMAL(10,2),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- ============================================
-- CART TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_cart_item (user_id, product_id)
);

-- ============================================
-- ORDERS TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    shipping_fee DECIMAL(10,2) DEFAULT 0,
    payment_method ENUM('cod', 'gcash', 'credit_card') DEFAULT 'cod',
    status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    shipping_name VARCHAR(100),
    shipping_phone VARCHAR(20),
    shipping_address TEXT,
    shipping_city VARCHAR(100),
    shipping_zip VARCHAR(20),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ============================================
-- ORDER ITEMS TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    product_name VARCHAR(200),
    product_image VARCHAR(255),
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
);

-- ============================================
-- WISHLIST TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS wishlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_wishlist_item (user_id, product_id)
);

-- ============================================
-- REVIEWS TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    user_id INT NOT NULL,
    rating INT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ============================================
-- SEED DATA - CATEGORIES
-- ============================================
INSERT INTO categories (name, slug, icon) VALUES
('Brakes', 'brakes', '🛑'),
('Tires', 'tires', '⭕'),
('Chains', 'chains', '⛓️'),
('Helmets', 'helmets', '⛑️'),
('Suspension', 'suspension', '🔧'),
('Handlebars', 'handlebars', '🚲'),
('Pedals', 'pedals', '🦶'),
('Lights', 'lights', '💡');

-- ============================================
-- SEED DATA - PRODUCTS
-- ============================================
INSERT INTO products (name, description, category, category_id, brand, price, original_price, stock, rating, review_count, is_featured, is_flash_sale, flash_sale_price) VALUES
('Shimano BR-MT200 Hydraulic Disc Brake', 'Professional hydraulic disc brake system for mountain bikes. Provides consistent stopping power in all weather conditions.', 'Brakes', 1, 'Shimano', 2499.00, 3200.00, 50, 4.8, 124, 1, 1, 1999.00),
('Maxxis Minion DHF 27.5" Tire', 'Aggressive tread pattern for maximum traction on loose terrain. Dual compound rubber for durability and grip.', 'Tires', 2, 'Maxxis', 1850.00, 2200.00, 35, 4.7, 89, 1, 0, NULL),
('KMC X11 11-Speed Chain', 'High-performance 11-speed chain with anti-rust treatment. Compatible with all major drivetrain brands.', 'Chains', 3, 'KMC', 650.00, 850.00, 100, 4.6, 203, 1, 1, 499.00),
('Bell Super 3R MIPS Helmet', 'Full-face convertible helmet with MIPS brain protection system. Lightweight and ventilated design.', 'Helmets', 4, 'Bell', 8500.00, 10000.00, 20, 4.9, 67, 1, 0, NULL),
('RockShox Recon RL 29" Fork', 'Air-sprung suspension fork with Motion Control damper. 120mm travel for trail riding.', 'Suspension', 5, 'RockShox', 12500.00, 15000.00, 15, 4.7, 45, 1, 0, NULL),
('Renthal Fatbar Carbon Handlebar', 'Ultra-light carbon fiber handlebar. 35mm clamp diameter, 800mm width, 20mm rise.', 'Handlebars', 6, 'Renthal', 4200.00, 5500.00, 30, 4.8, 56, 0, 1, 3500.00),
('Shimano PD-M520 SPD Pedals', 'Clipless pedals with dual-sided entry. Lightweight aluminum body with sealed bearings.', 'Pedals', 7, 'Shimano', 1200.00, 1500.00, 60, 4.5, 178, 0, 0, NULL),
('Lezyne Mega Drive 1800i Light', 'Powerful 1800 lumen front light with GPS integration. USB rechargeable with 4 modes.', 'Lights', 8, 'Lezyne', 3800.00, 4500.00, 25, 4.6, 92, 0, 1, 2999.00),
('SRAM Level TL Disc Brake', 'Tool-less reach adjust hydraulic disc brake. Lightweight and powerful for trail riding.', 'Brakes', 1, 'SRAM', 3200.00, 4000.00, 40, 4.7, 88, 0, 0, NULL),
('Continental Trail King 29" Tire', 'Versatile trail tire with ProTection casing. Excellent rolling resistance and cornering grip.', 'Tires', 2, 'Continental', 1650.00, 2000.00, 45, 4.5, 134, 0, 0, NULL),
('Shimano CN-HG601 11-Speed Chain', 'Shimano Ultegra level chain for road and MTB. Smooth shifting and long-lasting durability.', 'Chains', 3, 'Shimano', 750.00, 950.00, 80, 4.7, 156, 0, 0, NULL),
('Fox Speedframe MIPS Helmet', 'Trail helmet with MIPS protection. 18 vents for maximum airflow. Adjustable visor.', 'Helmets', 4, 'Fox', 6500.00, 8000.00, 18, 4.8, 73, 0, 1, 5500.00),
('Fox 36 Factory 29" Fork', 'Premium suspension fork with GRIP2 damper. 150mm travel for aggressive trail riding.', 'Suspension', 5, 'Fox', 28000.00, 32000.00, 8, 4.9, 34, 1, 0, NULL),
('Deity Copperhead 35 Handlebar', 'Aluminum handlebar with 35mm clamp. 800mm width, 30mm rise, 9° backsweep.', 'Handlebars', 6, 'Deity', 2800.00, 3500.00, 35, 4.6, 67, 0, 0, NULL),
('Crankbrothers Stamp 7 Pedals', 'Flat pedals with adjustable pins. Concave platform for maximum grip and control.', 'Pedals', 7, 'Crankbrothers', 2500.00, 3200.00, 42, 4.7, 112, 0, 0, NULL),
('Exposure Strada MK10 Light', 'Road cycling light with 1200 lumens. Compact design with 3-hour runtime at full power.', 'Lights', 8, 'Exposure', 5200.00, 6000.00, 20, 4.8, 48, 0, 0, NULL);

-- ============================================
-- SEED DATA - ADMIN USER
-- ============================================
-- Password: password (hashed with bcrypt - change after first login!)
INSERT INTO users (fullname, email, password, role) VALUES
('Admin User', 'admin@bikeshop.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
