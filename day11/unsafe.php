<?php
// ⚠️ 示範用：這是錯誤寫法，有 SQL Injection 漏洞，不要在真實專案這樣寫
header("Content-Type: application/json; charset=utf-8");
$pdo = require __DIR__ . "/db.php";

$category = $_GET["category"] ?? "";

// 錯誤：直接把使用者輸入接進 SQL 字串
$sql = "SELECT d.name, d.price
        FROM dishes d
        JOIN categories c ON d.category_id = c.id
        WHERE c.name = '$category'";

echo json_encode($pdo->query($sql)->fetchAll(), JSON_UNESCAPED_UNICODE);