<?php
// Model（倉庫管理員）：跟「菜」有關的 SQL 全部集中在這裡
class Dish
{
    // 取得菜單，可以依分類篩選
    public static function all(?string $category = null): array
    {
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

        $stmt = Database::connect()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    // 【新增】用 id 找單一道菜（只找上架中的），找不到回傳 null
    public static function find(int $id): ?array
    {
        $sql = "SELECT d.id, d.name, d.description, d.price, c.name AS category
                FROM dishes d
                JOIN categories c ON d.category_id = c.id
                WHERE d.id = :id AND d.is_available = 1";

        $stmt = Database::connect()->prepare($sql);
        $stmt->execute(["id" => $id]);

        // fetch() 只取一筆；沒有資料時回傳 false，這裡統一改成 null
        $dish = $stmt->fetch();
        return $dish === false ? null : $dish;
    }
}
