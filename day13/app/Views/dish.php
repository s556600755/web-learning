<?php // View（擺盤師傅）：單一道菜的畫面，$dish 和 $title 由 Controller 準備好；$dish 是 null 代表找不到 ?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($title) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container my-4">
  <a href="/" class="btn btn-outline-secondary btn-sm mb-3">← 回菜單</a>

  <?php if ($dish === null): ?>
    <!-- 找不到：id 不存在、已下架、或 id 格式不對 -->
    <p class="text-muted">找不到這道菜</p>
  <?php else: ?>
    <!-- 找到了：顯示名稱、介紹、價格 -->
    <div class="card">
      <div class="card-body">
        <span class="badge text-bg-danger mb-2"><?= htmlspecialchars($dish["category"]) ?></span>
        <h1 class="h3 card-title"><?= htmlspecialchars($dish["name"]) ?></h1>
        <p class="card-text"><?= htmlspecialchars($dish["description"] ?? "") ?></p>
        <p class="h5 text-danger">$<?= $dish["price"] ?></p>
      </div>
    </div>
  <?php endif; ?>
</body>
</html>
