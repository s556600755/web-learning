# 第9天筆記：PHP API + fetch 串接

## 今天做了什麼

- `api/data.php`：菜單資料，兩支 API 共用
- `api/menu.php`：拿菜單的 API（GET），可用 `category` 篩選
- `api/order.php`：送訂單的 API（POST），價格由後端計算
- `index.html`：前端用 fetch 拿菜單、送訂單

## Part E 實驗結果（用 curl 直接打 API）

### 實驗1：偷塞假價格

```bash
curl -X POST http://localhost:8000/api/order.php \
  -H "Content-Type: application/json" \
  -d '{"items":[{"id":1,"qty":2,"price":1}]}'
```

- 結果：回傳 `orderId` 1285、`total` 360
- 說明：360 = 三杯雞 180 × 2，我偷塞的 `"price":1` 被忽略，後端用自己的菜單算價格

### 實驗2：用 GET 打訂單 API

```bash
curl http://localhost:8000/api/order.php
```

- 結果：回傳 `{"error":"只接受 POST"}`，狀態碼 405
- 說明：訂單 API 只接受 POST，不接受其他方法

### 實驗3：送出不存在的菜

```bash
curl -X POST http://localhost:8000/api/order.php \
  -H "Content-Type: application/json" \
  -d '{"items":[{"id":99,"qty":1}]}'
```

- 結果：回傳 `{"error":"品項資料錯誤"}`，狀態碼 400
- 說明：id 99 不存在，後端回傳錯誤

## 重點觀念

**為什麼前端不送價格？**
因為前端送的價格可能造假，但 id 跟 qty 造假的意義不大。就算前端送了價格，後端也會自己算一次，並不會信任前端給的價格。後端不信任任何來自前端的資料，價格、權限這類重要的東西都要在後端決定或重新驗證。

**`array_values` 的作用**
`array_filter` 篩完會保留原本的編號，編號不從 0 開始時，`json_encode` 會輸出成物件 `{...}` 而不是陣列 `[...]`，前端的 `.map()` 就會壞掉。`array_values` 把編號重排成從 0 開始。

**`respond()` 裡的 `exit` 為什麼重要**
少了 `exit`，回傳錯誤後程式會繼續往下跑，最後輸出兩段黏在一起的 JSON，前端解析失敗。如果後面是存資料庫，還會存進錯誤的資料。

**狀態碼**

| 狀態碼 | 意思 |
|---|---|
| 201 | 建立成功 |
| 400 | 送來的資料有問題 |
| 405 | 請求方法不對 |

## 我學到的事
1.今天學到前端送的資料不一定為真 主要還是得看後端的資料價格怎麼訂 再去計算後丟還給前端 
2.學到用get方法打訂單 後端只接受post的話 會回報錯誤 並告知使用者
-
