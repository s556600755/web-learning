-- 產生 20 萬筆測試訂單（練習用）
SET SESSION cte_max_recursion_depth = 200000;

INSERT INTO orders (order_type, table_number, total, status, created_at)
WITH RECURSIVE seq (n) AS (
    SELECT 1
    UNION ALL
    SELECT n + 1 FROM seq WHERE n < 200000
)
SELECT
    IF(n % 2 = 0, 'dine-in', 'takeout'),
    IF(n % 2 = 0, (n % 20) + 1, NULL),
    (n % 10 + 1) * 50,
    CASE
        WHEN n % 100 = 0 THEN 'pending'
        WHEN n % 100 < 5 THEN 'cooking'
        ELSE 'done'
    END,
    TIMESTAMP('2026-12-01') - INTERVAL (n % 365) DAY - INTERVAL (n % 86400) SECOND
FROM seq;