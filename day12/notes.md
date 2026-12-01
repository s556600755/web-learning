# 第12天：索引與查詢優化

## 今天做了什麼

- `seed-orders.sql`：產生 20 萬筆測試訂單（pending 約 1%、cooking 約 4%、done 約 95%）
- 用 `EXPLAIN` 比較加索引前後的差別
- 親手做了三個讓索引失效或效果變差的實驗
- `indexes.sql`：今天加的兩個索引

## 驗收題與實驗結果

### 加索引前後（查詢未完成訂單，依時間排序）

```sql
SELECT id, table_number, total FROM orders
WHERE status = 'pending' ORDER BY created_at;
```

| | 加索引前 | 加索引後 |
|---|---|---|
| type | `ALL` | `ref` |
| rows | 191293 | 2002 |
| Extra | `Using where; Using filesort` | `NULL` |
| 時間 | 0.02 sec | 0.00 sec |

- 要看的資料從 19 萬筆降到 2 千筆
- `Using filesort` 消失，因為索引本身已經照 `created_at` 排好，不用另外排序

### 實驗1：跳過第一層

索引 `(status, created_at)`，只用 `created_at` 找 → `type` 是 `ALL`

原因：兩層的索引像電話簿，先照狀態分區、每區再照時間排。沒說狀態，6月1日的訂單分散在每一區，只能整本翻。兩層的索引要從第一層開始用。

### 實驗2：幫時間單獨加索引

加了 `idx_orders_created` 後，同一條查詢變成 `range`，只看 548 筆。

### 實驗3：對欄位加工

`WHERE DATE(created_at) = '2026-06-01'` → `type` 是 `ALL`，看 19 萬筆

原因：索引裡記的是原本的時間，沒有「轉換後的日期」。MySQL 只能每一筆都轉換一次再比對。要改成時間範圍：`created_at >= '2026-06-01' AND created_at < '2026-06-02'`

### 實驗4：大部分都符合

- 找 `pending`：rows 2002
- 找 `done`：rows 95646（EXPLAIN 的 rows 是估計值，實際約 19 萬筆）

原因：索引適合找少數的資料。pending 只佔 1%，可以跳過 99%；done 佔 95%，能跳過的很少，索引效果很小。

### 確認題

索引 `(status, created_at)`，哪條查詢用得到？

- A. `WHERE created_at > '2026-11-01'` → 跳過第一層，用不上
- B. `WHERE status = 'pending' AND DATE(created_at) = '2026-11-30'` → 第一層用得到，第二層被加工用不到，只用到一半
- C. `WHERE status = 'pending' AND created_at >= '2026-11-30'` → 兩層都完整用到 ✓

## 重點整理

| 情況 | 能不能用索引 | 原因 |
|---|---|---|
| 跳過第一層 | ✗ | 電話簿沒照你要找的東西排 |
| 欄位加工過 | ✗ | 索引裡沒有加工後的值 |
| 大部分都符合 | 效果很小 | 能跳過的資料太少 |

- 常拿來找（WHERE、ORDER BY）的欄位才加索引
- 索引不是越多越好：會讓寫入變慢、佔空間
- `EXPLAIN` 看 `type`：`ALL` 是全表掃描，`ref`、`range`、`const` 是有用到索引

## 今天遇到的問題

- 在 `mysql>` 裡打了 Ubuntu 的指令（`cd`、`sudo`），MySQL 看不懂，出現 `->` 在等分號。要先 `Ctrl + C`、`exit` 離開 MySQL

| 開頭 | 在哪裡 | 能打什麼 |
|---|---|---|
| `PS C:\...>` | PowerShell | git |
| `s556600755@JAYnocom:...$` | Ubuntu | php、mysql、cd |
| `mysql>` | MySQL 裡面 | SQL |

## 我學到的事（自己寫）

索引的作用是直接跳到符合的資料，可以用電話簿比喻，先找姓再找名，索引有步驟性 如果直接找名子 那得等於跳過第一層"姓"索引 直接找第二層 那就失去兩層的意義 用加工過的欄位也是一樣 索引無法處理加工過的欄位 也一樣沒有太大意義 大部分都符合時 比如姓陳的佔95% 那用索引就等於把資料全部load過一次 也沒有太大意義。