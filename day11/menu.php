<?php
header("Content-Type: application/json; charset=utf-8");

try {
    $pdo = require __DIR__ . "/db.php";

    $category = $_GET["category"] ?? null;

    $sql = "SELECT d.id, d.name, d.price, c.name AS category
            FROM dishes d
            JOIN categories c ON d.category_id = c.id
            WHERE d.is_available = 1";

    $params = [];
    if ($category !== null) {
        $sql .= " AND c.name = :category";
        $params["category"] = $category;
    }
    $sql .= " ORDER BY c.sort_order, d.id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    echo json_encode($stmt->fetchAll(), JSON_UNESCAPED_UNICODE);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["error" => "系統錯誤，請稍後再試"], JSON_UNESCAPED_UNICODE);
}