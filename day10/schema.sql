-- 重建資料庫（練習用，會清掉舊資料）
DROP DATABASE IF EXISTS tainan_shop;
CREATE DATABASE tainan_shop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE tainan_shop;

-- 分類
CREATE TABLE categories (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(20) NOT NULL UNIQUE,
    sort_order INT NOT NULL DEFAULT 0
);

-- 菜
CREATE TABLE dishes (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    category_id  INT NOT NULL,
    name         VARCHAR(50) NOT NULL,
    description  VARCHAR(255),
    price        INT NOT NULL,
    is_available TINYINT(1) NOT NULL DEFAULT 1,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

-- 訂單
CREATE TABLE orders (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    order_type   ENUM('dine-in', 'takeout') NOT NULL,
    table_number INT NULL,
    total        INT NOT NULL,
    status       ENUM('pending', 'cooking', 'done') NOT NULL DEFAULT 'pending',
    created_at   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- 訂單內容
CREATE TABLE order_items (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    order_id   INT NOT NULL,
    dish_id    INT NOT NULL,
    qty        INT NOT NULL,
    unit_price INT NOT NULL,
    note       VARCHAR(100),
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (dish_id)  REFERENCES dishes(id)
);

-- 範例資料
INSERT INTO categories (name, sort_order) VALUES
('熱炒', 1), ('青菜', 2), ('點心', 3);

INSERT INTO dishes (category_id, name, description, price) VALUES
(1, '三杯雞',   '麻油、醬油、米酒，九層塔爆香', 180),
(1, '鹽酥蝦',   '椒鹽蒜末拌炒，連殼都香脆',     220),
(1, '蒼蠅頭',   '韭菜花、絞肉、豆豉',           150),
(2, '炒高麗菜', '蒜片蝦米清炒',                 100),
(2, '燙A菜',    '淋上肉燥與油蔥',               80),
(3, '蘿蔔糕',   '外酥內軟，附蒜蓉醬油膏',       50),
(3, '紅豆湯',   '慢火熬煮，甜度適中',           40);

INSERT INTO orders (order_type, table_number, total) VALUES
('dine-in', 5, 460),
('takeout', NULL, 270);

INSERT INTO order_items (order_id, dish_id, qty, unit_price, note) VALUES
(1, 1, 2, 180, '不要辣'),
(1, 4, 1, 100, NULL),
(2, 3, 1, 150, NULL),
(2, 6, 2, 50, '醬多一點'),
(2, 7, 1, 40, NULL);
