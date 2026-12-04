# 第13天：自建簡易 MVC

## 今天做了什麼

- 把 PHP 程式整理成 MVC 結構
  - `public/index.php`：門口接待（Router），唯一對外的入口
  - `app/Database.php`：資料庫連線，只連一次、重複使用
  - `app/Models/Dish.php`：倉庫（Model），跟菜有關的 SQL 集中在這裡
  - `app/Controllers/MenuController.php`：經理（Controller），接需求、叫 Model 拿資料、交給 View
  - `app/Views/menu.php`：擺盤（View），只負責顯示
  - `config/config.php`：資料庫帳密，放在 `public` 外面，不上傳
- 用 `php -S localhost:8000 -t public public/index.php` 執行，網站根目錄只到 `public`
- 實作題：新增單一菜色頁面 `/dish?id=1`

## MVC 用餐廳來理解

| 角色 | 餐廳裡 | 負責 |
|---|---|---|
| Router | 門口接待 | 看網址，帶去找對的經理；找不到就回 404 |
| Controller | 外場經理 | 接需求，叫倉庫拿東西、叫擺盤上菜，自己不寫 SQL、不寫 HTML |
| Model | 倉庫管理員 | 跟資料庫拿資料、存資料 |
| View | 擺盤師傅 | 把資料排成畫面 |

請求流程：打開 `/?category=熱炒` → 接待（`index.php`）→ 經理（`MenuController`）→ 倉庫（`Dish::all()`）→ 經理 → 擺盤（`menu.php`）

## 驗收題（看解答後整理）

**菜單要多顯示每道菜的介紹，要改哪些？**
倉庫（Model）和擺盤（View）。`Dish.php` 的 SQL 多拿 `description`，`menu.php` 多顯示一行。經理不用改，因為它只是把資料原封不動交給擺盤。

**為什麼經理不自己寫 SQL？**
網頁版 `index()` 和 API 版 `api()` 都要拿菜單。SQL 集中在 `Dish::all()`，只要寫一次、改一次；如果各自寫，改的時候容易漏掉一邊。

**打開 `/abc`，誰回應「找不到頁面」？**
門口接待（`public/index.php`）。路由表裡查不到 `GET /abc`，直接回 404，根本不會去找經理。

**為什麼 `config.php` 不能放在 `public` 裡？**
`public` 是對外開放的資料夾，裡面的檔案可能被人用網址直接讀到。密碼要放在外面，`-t public` 讓瀏覽器碰不到 `app` 和 `config`。Laravel 也是一樣的設計。

**API 版只顯示 100 元以下，網頁版維持全部，要改誰？**
我原本答「倉庫跟擺盤」，答錯了。
- API 版根本沒有 View（直接輸出 JSON），網頁版又不能變，所以擺盤不用改
- 如果直接改 `Dish::all()` 的 SQL，網頁版也會跟著變
- 正確做法：倉庫加一個「可選的」價格上限參數，經理的 `api()` 傳入 100，`index()` 不傳

判斷原則：
- 「怎麼拿資料」的能力 → 放 Model
- 「這次要拿什麼」的決定 → 由 Controller 做
- 「怎麼顯示」→ 放 View

## 實作題：單一菜色頁面 `/dish?id=1`

AI 改了這些地方：
- Model：`Dish.php` 加 `find()` 方法，只取一筆
- Controller：`MenuController.php` 加 `show()` 方法，負責單一道菜的頁面
- 路由表：`index.php` 加 `"GET /dish" => [MenuController::class, "show"]`，網址是 `/dish` 就交給 `show()`
- View：新增了dish.php檔案

測試結果：

| 網址 | 結果 |
|---|---|
| `/dish?id=1` | 顯示三杯雞 |
| `/dish?id=99` | 顯示「找不到這道菜」 |
| `/dish?id=abc` | 顯示錯誤提示，程式沒有壞掉 |

「報錯」和「錯誤提示」不一樣：
- 報錯：程式壞掉，出現 PHP 錯誤訊息（`TypeError`、`Fatal error`）
- 錯誤提示：程式正常運作，刻意顯示給使用者看的訊息
- 回報測試結果時，直接寫出畫面上看到的文字最準確

## 今天遇到的問題

- **解壓縮多一層資料夾**：Windows 解壓縮會自動建一個同名資料夾，變成 `day13\day13\public`，執行時出現 `Directory public does not exist.`。用 `ls` 確認後，把裡面的資料夾搬上來就解決了
- **除錯第一步**：遇到「找不到檔案或資料夾」，先用 `ls` 看自己所在的位置有什麼
- **關掉所有 Ubuntu**：在 PowerShell 輸入 `wsl --shutdown`，之後要記得重新 `sudo service mysql start`

## 我學到的事（自己寫）
MVC用餐廳比喻就是把角色分開來 router是接待生 Controller是經理 負責發號施令 Model負責跟資料庫拿資料 View負責資料排版成畫面