-- 後台查詢「未完成訂單，依下單時間排序」
CREATE INDEX idx_orders_status_created ON orders (status, created_at);

-- 依日期範圍查詢訂單
CREATE INDEX idx_orders_created ON orders (created_at);