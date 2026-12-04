<?php
// Controller（外場經理）：接需求、叫 Model 拿資料、交給 View 顯示
// 自己不寫 SQL、不寫 HTML
class MenuController
{
    // 網頁版菜單
    public function index(): void
    {
        $category = $_GET["category"] ?? null;
        $dishes   = Dish::all($category);
        $title    = "府城小吃菜單";

        require __DIR__ . "/../Views/menu.php";
    }

    // API 版菜單（回傳 JSON），跟網頁版共用同一個 Dish::all()
    public function api(): void
    {
        header("Content-Type: application/json; charset=utf-8");
        $category = $_GET["category"] ?? null;

        echo json_encode(Dish::all($category), JSON_UNESCAPED_UNICODE);
    }

    // 【新增】單一道菜的頁面：/dish?id=1
    public function show(): void
    {
        // 檢查 id 是不是 1 以上的整數；沒帶、亂填（abc、-1、1.5）都得到 false
        $id = filter_var($_GET["id"] ?? null, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1]]);

        // id 不合法就不用查資料庫，直接當成找不到
        $dish = ($id === false) ? null : Dish::find($id);

        // 找不到時回 404 狀態碼，畫面由 View 顯示「找不到這道菜」
        if ($dish === null) {
            http_response_code(404);
        }

        $title = ($dish === null) ? "找不到這道菜" : $dish["name"];

        require __DIR__ . "/../Views/dish.php";
    }
}
