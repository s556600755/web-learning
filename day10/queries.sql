-- 第10天 SQL 查詢練習
-- 資料庫：tainan_shop（結構見 schema.sql）
-- 登入：mysql -u shop -p tainan_shop

-- ============================================
-- 查詢1：全部的菜
-- ============================================
SELECT * FROM dishes;


-- ============================================
-- 查詢2：條件與排序
-- 100 元以下的菜，價格由低到高
-- ============================================
SELECT name, price
FROM dishes
WHERE price <= 100
ORDER BY price;


-- ============================================
-- 查詢3：JOIN 把分類名稱接進來
-- dishes 只存 category_id，查詢時再接上 categories 的名稱
-- ============================================
SELECT d.name, c.name AS category, d.price
FROM dishes d
JOIN categories c ON d.category_id = c.id;


-- ============================================
-- 查詢4：訂單明細（三張表 JOIN）
-- 後台「查看訂單」會用到
-- 注意：價格讀的是 order_items.unit_price（下單當時的價格快照），
--       不是 dishes.price，所以菜單漲價不會影響歷史訂單
-- ============================================
SELECT o.id AS order_id,
       o.table_number,
       d.name,
       oi.qty,
       oi.unit_price,
       oi.qty * oi.unit_price AS subtotal,
       oi.note
FROM order_items oi
JOIN orders o ON oi.order_id = o.id
JOIN dishes d ON oi.dish_id = d.id
WHERE o.id = 1;


-- ============================================
-- 查詢5：每道菜賣了幾份（熱銷排行）
-- 數量相同時再依菜名排序，讓順序固定
-- ============================================
SELECT d.name, SUM(oi.qty) AS sold
FROM order_items oi
JOIN dishes d ON oi.dish_id = d.id
GROUP BY d.id, d.name
ORDER BY sold DESC, d.name;


-- ============================================
-- 實驗：價格快照
-- 三杯雞漲價後，再執行查詢4，訂單1的三杯雞 unit_price 仍是 180
-- ⚠️ UPDATE 一定要加 WHERE，否則所有資料都會被改
-- ============================================
UPDATE dishes SET price = 200 WHERE name = '三杯雞';


-- ============================================
-- 實驗：外鍵保護
-- 分類 99 不存在，會出現錯誤：
-- ERROR 1452: Cannot add or update a child row: a foreign key constraint fails
-- ============================================
-- INSERT INTO dishes (category_id, name, price) VALUES (99, '測試菜', 100);


-- ============================================
-- 實作題：查出所有外帶訂單的編號和總金額
-- ============================================
SELECT id, total
FROM orders
WHERE order_type = 'takeout';
