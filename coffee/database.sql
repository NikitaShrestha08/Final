-- Coffee Shop eCommerce Database Schema
-- Run this script to create the tables


-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(15) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Categories table
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    image VARCHAR(255) DEFAULT 'https://i.pinimg.com/736x/7c/15/76/7c1576fa777fc5eca4d8a59e0cd770d6.jpg',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Products table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255) DEFAULT 'https://i.pinimg.com/1200x/a8/9d/08/a89d089bf72d5b01503c8b194f41a386.jpg',
    sizes JSON,
    roast_type VARCHAR(50),
    featured TINYINT(1) DEFAULT 0,
    available TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE,
    INDEX idx_category (category_id),
    INDEX idx_featured (featured),
    FULLTEXT idx_search (name, description, roast_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Orders table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'preparing', 'ready', 'completed', 'cancelled') DEFAULT 'pending',
    delivery_type ENUM('pickup', 'delivery') DEFAULT 'pickup',
    delivery_address TEXT,
    delivery_phone VARCHAR(15),
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Order Items table
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    size VARCHAR(50),
    price_snapshot DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    INDEX idx_order (order_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Cart table (session-based for logged in users)
CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    size VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_cart_item (user_id, product_id, size),
    INDEX idx_user_cart (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Contact Messages table
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(200),
    message TEXT NOT NULL,
    read_status TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default admin user (password: admin123)
INSERT INTO users (name, email, phone, password_hash, role) VALUES
('Admin', 'admin@coffeeshop.com', '1234567890', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Insert sample categories
INSERT INTO categories (id, name, description, image, created_at) VALUES
('1', 'Hot Coffee', 'Our signature hot coffee drinks brewed to perfection', 'https://i.pinimg.com/736x/48/48/ea/4848ea93998981c6a28d504cfa25b9c0.jpg', '2026-01-31 14:39:53'),
('2', 'Cold Coffee', 'Refreshing cold brew and iced coffee selections', 'https://i.pinimg.com/736x/c1/dd/67/c1dd6765ad521794a50e475f2e672f03.jpg', '2026-01-31 14:39:53'),
('3', 'Coffee Beans', 'Premium roasted beans for home brewing', 'https://i.pinimg.com/1200x/aa/20/eb/aa20eb239ac04a764be497958cb9ce62.jpg', '2026-01-31 14:39:53'),
('4', 'Accessories', 'Coffee making accessories and merchandise', 'https://i.pinimg.com/736x/67/68/90/676890d2b332af34128ab9cfcc870674.jpg', '2026-01-31 14:39:53');

-- Insert sample products
INSERT INTO products (id, category_id, name, description, price, image, sizes, roast_type, featured, available, created_at) VALUES
('1', '1', 'Espresso', 'Rich and bold single or double shot espresso', '3.50', 'https://i.pinimg.com/736x/d6/43/44/d64344960b5db85821d823fc06244328.jpg', '[\"Single\",\"Double\"]', 'Dark Roast', 1, 1, '2026-01-31 14:39:53'),
('2', '1', 'Caramel Latte', 'Smooth espresso with steamed milk and caramel', '5.25', 'https://i.pinimg.com/1200x/39/b2/38/39b2380ea71b1f305fe4c519cfdf5a15.jpg', '[\"Small\",\"Medium\",\"Large\"]', 'Medium Roast', 1, 1, '2026-01-31 14:39:53'),
('3', '1', 'Vanilla Cappuccino', 'Espresso with foamed milk and vanilla essence', '4.75', 'https://i.pinimg.com/1200x/48/56/40/485640ea2b641233a1642284623fdd13.jpg', '[\"Small\",\"Medium\",\"Large\"]', 'Medium Roast', 1, 1, '2026-01-31 14:39:53'),
('4', '1', 'Mocha Delight', 'Chocolate and espresso harmony with whipped cream', '5.50', 'https://i.pinimg.com/1200x/c8/49/04/c84904fd87401af514e28b91aed06ffb.jpg', '[\"Small\",\"Medium\",\"Large\"]', 'Dark Roast', 0, 1, '2026-01-31 14:39:53'),
('5', '1', 'Americano', 'Espresso diluted with hot water for smooth taste', '3.75', 'https://i.pinimg.com/1200x/10/db/97/10db97eba6ac9b34782ba47967737972.jpg', '[\"Small\",\"Medium\",\"Large\"]', 'Medium Roast', 0, 1, '2026-01-31 14:39:53'),
('6', '2', 'Iced Caramel Macchiato', 'Layered iced espresso with vanilla and caramel', '5.75', 'https://i.pinimg.com/736x/b5/8b/aa/b58baa546298ec0071473b8f40e1a395.jpg', '[\"Medium\",\"Large\"]', 'Medium Roast', 1, 1, '2026-01-31 14:39:53'),
('7', '2', 'Cold Brew Classic', '20-hour steeped smooth cold brew coffee', '4.50', 'https://i.pinimg.com/1200x/fa/84/be/fa84be4772a82452bf2ce3bfbce3963f.jpg', '[\"Medium\",\"Large\"]', 'Light Roast', 1, 1, '2026-01-31 14:39:53'),
('8', '2', 'Iced Mocha', 'Chilled chocolate espresso with cold milk', '5.25', 'https://i.pinimg.com/1200x/8e/8b/7f/8e8b7f9fae6121930193d4a3bdb7aa38.jpg', '[\"Medium\",\"Large\"]', 'Dark Roast', 0, 1, '2026-01-31 14:39:53'),
('9', '2', 'Frappe Vanilla', 'Blended iced coffee with vanilla cream', '5.50', 'https://i.pinimg.com/736x/b7/0e/70/b70e70893847cac2261bdc21526b82da.jpg', '[\"Medium\",\"Large\"]', 'Medium Roast', 1, 1, '2026-01-31 14:39:53'),
('10', '3', 'Ethiopian Yirgacheffe', 'Single origin light roast with fruity notes', '18.00', 'https://i.pinimg.com/1200x/c1/7c/46/c17c46b73e06ddde5f42073693c0e71e.jpg', '[\"250g\",\"500g\",\"1kg\"]', 'Light Roast', 1, 1, '2026-01-31 14:39:53'),
('11', '3', 'Colombian Supremo', 'Medium roast with balanced flavor profile', '16.00', 'https://i.pinimg.com/736x/ee/c5/3b/eec53bd00877c10f27c31168109a4d43.jpg', '[\"250g\",\"500g\",\"1kg\"]', 'Medium Roast', 0, 1, '2026-01-31 14:39:53'),
('12', '3', 'Italian Dark Roast', 'Bold and intense dark roasted blend', '15.00', 'https://i.pinimg.com/1200x/1a/54/75/1a5475c7a3560087c087958c430e563e.jpg', '[\"250g\",\"500g\",\"1kg\"]', 'Dark Roast', 0, 1, '2026-01-31 14:39:53'),
('13', '4', 'Takeaway Cup', 'Handcrafted ceramic dripper for perfect extraction', '35.00', 'https://i.pinimg.com/736x/fb/9a/41/fb9a413991bedecba8ba212ba62f6739.jpg', NULL, NULL, 1, 1, '2026-01-31 14:39:53'),
('16', '1', 'Hot Chocolate', 'Steaming cocoa and toasted marshmallows: the ultimate winter duo', '4.00', 'https://i.pinimg.com/736x/e5/24/0c/e5240c97d768465aa4d56925d9bf1532.jpg', '[\"Medium\"]', NULL, 1, 1, '2026-02-02 09:41:25');
