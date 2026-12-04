<?php
// 門口接待（Router）：所有請求都從這裡進來
require __DIR__ . "/../app/Database.php";
require __DIR__ . "/../app/Models/Dish.php";
require __DIR__ . "/../app/Controllers/MenuController.php";

// 路由表：什麼網址，交給哪個 Controller 的哪個方法
$routes = [
    "GET /"         => [MenuController::class, "index"],
    "GET /api/menu" => [MenuController::class, "api"],
    "GET /dish"     => [MenuController::class, "show"],   // 【新增】單一道菜
];

// 看客人要什麼：請求方法 + 路徑（去掉 ? 後面的參數）
$method = $_SERVER["REQUEST_METHOD"];
$path   = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
$key    = "$method $path";

// 路由表裡找不到就回 404
if (!isset($routes[$key])) {
    http_response_code(404);
    echo "找不到頁面";
    exit;
}

// 找到了，建立對應的 Controller，呼叫對應的方法
[$class, $action] = $routes[$key];
$controller = new $class();
$controller->$action();
