# 第11天：PHP 連接 MySQL + 資安三大項

## 今天做了什麼

- `config.php` / `config.example.php`：資料庫帳密與範本，`config.php` 加進 `.gitignore` 不上傳
- `db.php`：用 PDO 建立連線
- `menu.php`：從 MySQL 讀菜單的 API，用預處理陳述式篩選分類
- `unsafe.php`：SQL Injection 錯誤示範（直接把輸入接進 SQL 字串）
- 用 `password_hash` / `password_verify` 做密碼雜湊實驗
- 讀 CSRF 觀念

## 驗收題與實驗結果

**Part B：從資料庫讀菜單**
- `menu.php?category=熱炒` 回傳 JSON，3 道熱炒
- 三杯雞價格是 200，代表第10天的漲價實驗有執行，資料是從資料庫即時查出來的

**為什麼 catch 回傳「系統錯誤」，不回傳 `$e->getMessage()`？**
那個是給開發者看的，如果讓使用者看到，可能會洩漏資料庫名稱、表名或 SQL 結構，攻擊者可以拿來規劃攻擊。詳細錯誤應該寫進伺服器 log。

**Part C：SQL Injection 實驗**

| 網址 | 結果 |
|---|---|
| `unsafe.php?category=熱炒` | 3 道 |
| `unsafe.php?category=' OR '1'='1` | 7 道（全部） |
| `menu.php?category=' OR '1'='1` | 空陣列 |

- `unsafe.php` 直接把輸入接進字串，SQL 變成 `WHERE c.name = '' OR '1'='1'`，條件永遠成立
- `menu.php` 用佔位符，輸入只被當成一個值，資料庫去找名稱叫 `' OR '1'='1` 的分類，找不到所以是空陣列
- 一句話：佔位符讓使用者的輸入永遠只是「資料」，不可能變成「指令」

**Part D：密碼雜湊**
- 兩次 `password_hash("1234")` 結果不一樣，因為每次會自動加入隨機的 salt
- `password_verify("1234", $h)` → `true`，`password_verify("5678", $h)` → `false`
- salt 存在雜湊值裡面，`password_verify` 會取出 salt 重新計算比對，所以只要存那一整串
- 原則：密碼永遠不以原文存進資料庫

**Part E：CSRF**
CSRF 是攻擊者借用使用者的登入狀態偽造請求，讓使用者在不知情下執行操作，例如刪除資料。防法是在表單裡放伺服器產生的隨機 CSRF token，送出時驗證，攻擊者拿不到這個 token 所以偽造會失敗。另外修改資料的動作要用 POST，不要用 GET。

## 三大漏洞整理

| 漏洞 | 攻擊方式 | 防法 |
|---|---|---|
| SQL Injection | 在輸入裡塞 SQL 指令 | 預處理陳述式（佔位符） |
| XSS | 在輸入裡塞 `<script>` | 顯示前用 `htmlspecialchars` |
| CSRF | 借用登入狀態偽造請求 | CSRF token、修改資料用 POST |

## 今天遇到的問題

- 伺服器還開在 day09，打開 `menu.php` 卻看到第9天的 `index.html`：PHP 內建伺服器找不到檔案時會改給 `index.html`，不會報錯
- `Address already in use`：8000 埠被舊伺服器佔用，要先 `Ctrl + C` 關掉舊的，或換埠號

## 我學到的事（自己寫）

密碼用 password_hash 存，每次結果不同是因為有 salt
錯誤訊息不要直接給使用者看，會洩漏資訊