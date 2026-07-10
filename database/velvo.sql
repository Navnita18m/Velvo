
-- VELVO E-COMMERCE DATABASE

DROP DATABASE IF EXISTS velvo_db;
CREATE DATABASE velvo_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE velvo_db;

-- TABLE: admins

CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- TABLE: users

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(15),
    address TEXT,
    city VARCHAR(100),
    state VARCHAR(100),
    pincode VARCHAR(10),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- TABLE: categories

CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    slug VARCHAR(100) NOT NULL UNIQUE,
    icon VARCHAR(10),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- TABLE: products

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    category_id INT NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    discount INT DEFAULT 0,
    stock INT DEFAULT 0,
    image VARCHAR(255),
    rating DECIMAL(2,1) DEFAULT 4.0,
    reviews_count INT DEFAULT 0,
    is_featured TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- TABLE: cart

CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_cart_item (user_id, product_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- TABLE: wishlist

CREATE TABLE IF NOT EXISTS wishlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_wishlist_item (user_id, product_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- TABLE: orders

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    address TEXT NOT NULL,
    city VARCHAR(100) NOT NULL,
    state VARCHAR(100) NOT NULL,
    pincode VARCHAR(10) NOT NULL,
    payment_method ENUM('cod','upi','card') DEFAULT 'cod',
    total DECIMAL(10,2) NOT NULL,
    status ENUM('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- TABLE: order_items

CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NULL,
    product_name VARCHAR(255) NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- TABLE: reviews

CREATE TABLE IF NOT EXISTS reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    user_id INT NOT NULL,
    rating INT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- SEED DATA: Admin

INSERT INTO admins (name, email, password) VALUES
('Velvo Admin', 'admin@velvo.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
-- Default password: password

-- SEED DATA: Categories

INSERT INTO categories (name, slug, icon) VALUES
('Men', 'men', '👔'),
('Women', 'women', '👗'),
('Beauty', 'beauty', '💄'),
('Electronics', 'electronics', '📱'),
('Shoes', 'shoes', '👟'),
('Accessories', 'accessories', '👜');

-- SEED DATA: Demo User

INSERT INTO users (name, email, password, phone, address, city, state, pincode) VALUES
('Demo User', 'user@velvo.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '9876543210', '123 Demo Street', 'Mumbai', 'Maharashtra', '400001');
-- Default password: password

-- SEED DATA: Products

INSERT INTO products (name, category_id, description, price, discount, stock, image, rating, reviews_count, is_featured) VALUES
-- Men (category_id=1)
('Classic Oxford Shirt', 1, 'Premium cotton Oxford shirt with a relaxed fit. Perfect for both casual and semi-formal occasions. Available in multiple colors and sizes.', 1299.00, 30, 50, 'shirt-dress.jpg', 4.5, 128, 1),
('Slim Fit Chinos', 1, 'Modern slim-fit chinos crafted from stretch cotton blend. Offers comfort and style for everyday wear.', 1799.00, 20, 40, 'https://images.unsplash.com/photo-1624378439575-d8705ad7ae80?w=600', 4.3, 89, 1),
('Casual Linen Blazer', 1, 'Lightweight linen blazer perfect for warm weather. Unlined construction for a relaxed, modern look.', 3499.00, 15, 25, 'https://images.unsplash.com/photo-1507679799987-c73779587ccf?w=600', 4.6, 67, 1),
('Graphic Print T-Shirt', 1, 'Soft cotton graphic tee with bold artistic print. A wardrobe essential for casual days.', 599.00, 10, 100, 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=600', 4.2, 203, 0),
('Jacket', 1, 'Warm and windproof winter jacket. Features multiple utility pockets, insulated lining, and adjustable hood.', 2999.00, 10, 100, 'jacket.jpeg', 4.2, 203, 0),

-- Women (category_id=2)
('Floral Wrap Dress', 2, 'Beautiful floral wrap dress in breathable fabric. Flattering silhouette suitable for all body types.', 1599.00, 25, 35, 'dress.jpg', 4.7, 156, 1),
('High Waist Palazzo', 2, 'Elegant high-waist palazzo pants in georgette fabric. Perfect for both casual and festive occasions.', 899.00, 35, 60, 'https://images.unsplash.com/photo-1485462537746-965f33f7f6a7?w=600', 4.4, 94, 1),
('Embroidered Kurta Set', 2, 'Gorgeous embroidered kurta with matching dupatta. Intricate threadwork with contemporary design.', 2199.00, 20, 30, 'kurti.jpg', 4.8, 211, 1),
('Crop Top & Skirt Set', 2, 'Trendy co-ord set with a cropped top and flared mini skirt. Perfect for outings and events.', 1099.00, 15, 45, 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=600', 4.1, 78, 0),

-- Beauty (category_id=3)
('Hydrating Face Moisturizer', 3, 'Advanced hyaluronic acid serum for deep hydration. Reduces fine lines and gives a plump, dewy finish.', 298.00, 20, 80, 'cream.jpg', 4.6, 342, 1),
('Matte Lipstick Collection', 3, 'Long-lasting matte lipstick set with 6 bold shades. Moisturizing formula that stays for 8+ hours.', 499.00, 30, 120, 'matte lipstick.jpg', 4.5, 289, 1),
('Facewash', 3, 'Complete skincare kit with vitamin C serum, toner, and moisturizer for radiant, even-toned skin.', 350.00, 25, 55, 'facewash.webp', 4.7, 178, 0),
('Sunscream', 3, 'Exclusive collection of 3 premium eau de parfum. Long-lasting oriental fragrance with floral notes.', 299.00, 10, 30, 'sunscreen.jpg', 4.8, 124, 1),

-- Electronics (category_id=4)
('Wireless Noise Cancelling Headphones', 4, 'Premium ANC headphones with 30-hour battery life. Crystal clear audio with deep bass and comfort fit.', 5999.00, 40, 25, 'headphone.webp', 4.7, 512, 1),
('Smart Watch Pro', 4, 'Feature-packed smartwatch with health monitoring, GPS, AMOLED display, and 7-day battery.', 8999.00, 20, 15, 'watch.png', 4.6, 387, 1),
('Wireless Earbuds', 4, 'True wireless earbuds with active noise cancellation, 24-hour total battery life, and IPX4 water resistance.', 3499.00, 35, 40, 'https://images.unsplash.com/photo-1590658268037-6bf12165a8df?w=600', 4.5, 643, 1),
('Portable Bluetooth Speaker', 4, '360° surround sound speaker with 12-hour battery, IPX7 waterproof, and built-in mic for calls.', 2499.00, 25, 30, 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?w=600', 4.4, 298, 0),

-- Shoes (category_id=5)
('Premium Running Shoes', 5, 'Engineered mesh upper with responsive cushioning. Lightweight and breathable for performance running.', 9230.00, 30, 20, 'one8.jpg', 4.6, 445, 1),
('Leather Oxford Shoes', 5, 'Handcrafted genuine leather Oxford shoes. Classic brogue detailing with cushioned insole for all-day comfort.', 4499.00, 15, 15, 'https://images.unsplash.com/photo-1449505278894-297fdb3edbc1?w=600', 4.7, 189, 1),
('Women Heeled Sandals', 5, 'Elegant block heeled sandals in premium faux leather. Ankle strap closure with padded footbed.', 1799.00, 20, 35, 'https://images.unsplash.com/photo-1543163521-1bf539c55dd2?w=600', 4.3, 234, 0),
('Casual Canvas Sneakers', 5, 'Minimalist canvas sneakers with rubber sole. Versatile everyday shoes available in 8 color options.', 1299.00, 10, 60, 'https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?w=600', 4.4, 567, 1),

-- Accessories (category_id=6)
('Leather Crossbody Bag', 6, 'Premium faux leather crossbody bag with adjustable strap. Multiple compartments for organized storage.', 1999.00, 25, 40, 'handbag.jpg', 4.5, 312, 1),
('Aviator Sunglasses', 6, 'Classic aviator sunglasses with UV400 protection. Gold metal frame with polarized green lenses.', 899.00, 30, 55, 'https://images.unsplash.com/photo-1572635196237-14b3f281503f?w=600', 4.4, 198, 1),
('Minimalist Leather Wallet', 6, 'Slim bifold wallet in genuine leather. Holds 8 cards with RFID blocking technology.', 699.00, 20, 70, 'https://images.unsplash.com/photo-1627123424574-724758594e93?w=600', 4.6, 421, 0),
('Statement Necklace', 6, 'Bold layered necklace set in antique gold finish. Perfect for festive and casual styling.', 549.00, 15, 80, 'https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?w=600', 4.3, 167, 1);
