-- ڈیٹا بیس بنائیں
CREATE DATABASE IF NOT EXISTS printing_press;
USE printing_press;

-- 1. صارفین (users)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','staff') DEFAULT 'staff'
);
INSERT INTO users (username, password, role) VALUES ('admin', MD5('admin'), 'admin');

-- 2. گاہک / کمپنیاں (اب ہم ایک ہی ٹیبل میں رکھیں گے لیکن type کے ساتھ)
CREATE TABLE customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    customer_type ENUM('individual','company','school','other') DEFAULT 'individual',
    company_name VARCHAR(100) NULL, -- اگر کمپنی کا نام الگ ہو
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. کاغذ کے سائز (paper_sizes)
CREATE TABLE paper_sizes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    size_name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 4. خام مال کے سپلائر (shops)
CREATE TABLE shops (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    address TEXT,
    contact_person VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 5. خام مال کی تفصیل (raw_materials) - اب shop_id اور size بھی شامل
CREATE TABLE raw_materials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    shop_id INT NOT NULL,
    material_type ENUM('paper','colour','panaflex','ink','plate','other') NOT NULL,
    description VARCHAR(255),
    size VARCHAR(50), -- جیسے A4, 3x4 etc
    unit VARCHAR(20), -- جیسے کلوگرام، میٹر، گڈی
    price_per_unit DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE CASCADE
);

-- 6. شادی کارڈ (wedding_cards)
CREATE TABLE wedding_cards (
    id INT AUTO_INCREMENT PRIMARY KEY,
    card_number VARCHAR(50) NOT NULL,
    rate DECIMAL(10,2) NOT NULL,
    image_path VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 7. ملازمین (employees)
CREATE TABLE employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    position VARCHAR(100),
    salary DECIMAL(10,2) DEFAULT 0,
    address TEXT,
    joining_date DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 8. آرڈرز (orders) - اب company_id بھی (اگر کمپنی ہو) اور order_type
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    company_id INT NULL, -- اگر کمپنی کا آرڈر ہو تو (مثلاً میڈیسن کمپنی)
    order_date DATE NOT NULL,
    order_type ENUM('printing','stamp','bilty','other') DEFAULT 'printing',
    total_amount DECIMAL(10,2) NOT NULL,
    advance DECIMAL(10,2) DEFAULT 0,
    due_amount DECIMAL(10,2) GENERATED ALWAYS AS (total_amount - advance) STORED,
    status ENUM('pending','completed','cancelled') DEFAULT 'pending',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
    FOREIGN KEY (company_id) REFERENCES customers(id) ON DELETE SET NULL
);

-- 9. آرڈر آئٹمز (order_items)
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_type ENUM('letter_pad','brochure','visiting_card','panaflex','wedding_card','stamp','bilty','other') NOT NULL,
    paper_size_id INT NULL,
    quantity INT NOT NULL,
    price_per_unit DECIMAL(10,2) NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (paper_size_id) REFERENCES paper_sizes(id) ON DELETE SET NULL
);

-- 10. روزانہ اخراجات (expenses) - اب expense category بھی
CREATE TABLE expenses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    expense_date DATE NOT NULL,
    category ENUM('food','tea','travel','office','salary','advance','other') DEFAULT 'other',
    description VARCHAR(255) NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 11. گاہکوں سے وصول شدہ ادائیگیاں (payments)
CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    order_id INT NULL,
    payment_date DATE NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    notes TEXT,
    FOREIGN KEY (customer_id) REFERENCES customers(id) ON DELETE CASCADE,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE SET NULL
);

-- 12. شاپس کو کی گئی ادائیگیاں (shop_payments)
CREATE TABLE shop_payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    shop_id INT NOT NULL,
    payment_date DATE NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    notes TEXT,
    FOREIGN KEY (shop_id) REFERENCES shops(id) ON DELETE CASCADE
);

-- 13. ملازمین کو کی گئی ادائیگیاں (employee_payments)
CREATE TABLE employee_payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id INT NOT NULL,
    payment_date DATE NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_type ENUM('salary','advance','bonus','other') DEFAULT 'salary',
    notes TEXT,
    FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE
);
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    phone VARCHAR(20),
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);