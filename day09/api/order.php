<?php
header("Content-Type: application/json; charset=utf-8");

// 回應的共用函式：設定狀態碼、輸出 JSON、結束程式
function respond(int $code, array $data): void {
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

// 1. 只接受 POST
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    respond(405, ["error" => "只接受 POST"]);
}

// 2. 讀取前端送來的 JSON
$data  = json_decode(file_get_contents("php://input"), true);
$items = $data["items"] ?? [];

if (!is_array($items) || count($items) === 0) {
    respond(400, ["error" => "購物車是空的"]);
}

// 3. 用後端自己的菜單算價格，不相信前端送來的價格
$menu   = require __DIR__ . "/data.php";
$prices = array_column($menu, "price", "id");   // 變成 [1 => 180, 2 => 220, ...]

$total = 0;
foreach ($items as $item) {
    $id  = $item["id"] ?? null;
    $qty = $item["qty"] ?? null;

    if (!is_int($id) || !isset($prices[$id]) || !is_int($qty) || $qty < 1) {
        respond(400, ["error" => "品項資料錯誤"]);
    }
    $total += $prices[$id] * $qty;
}

// 4. 成功：回傳 201 和訂單資訊
respond(201, ["orderId" => random_int(1000, 9999), "total" => $total]);