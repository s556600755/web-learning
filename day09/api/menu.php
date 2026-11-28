<?php
// 告訴瀏覽器：我回傳的是 JSON，編碼是 UTF-8
header("Content-Type: application/json; charset=utf-8");

$menu = require __DIR__ . "/data.php";

// 有帶分類就篩選
$category = $_GET["category"] ?? null;
if ($category !== null) {
    $menu = array_values(array_filter($menu, fn($m) => $m["category"] === $category));
}

echo json_encode($menu, JSON_UNESCAPED_UNICODE);