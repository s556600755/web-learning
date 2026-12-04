<?php // View（擺盤師傅）：只負責顯示，$dishes 和 $title 由 Controller 準備好 ?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= htmlspecialchars($title) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container my-4">
  <h1 class="h3"><?= htmlspecialchars($title) ?></h1>

  <div class="mb-3">
    <a href="/" class="btn btn-outline-danger btn-sm">全部</a>
    <a href="/?category=熱炒" class="btn btn-outline-danger btn-sm">熱炒</a>
    <a href="/?category=青菜" class="btn btn-outline-danger btn-sm">青菜</a>
    <a href="/?category=點心" class="btn btn-outline-danger btn-sm">點心</a>
  </div>

  <?php if (count($dishes) === 0): ?>
    <p class="text-muted">這個分類沒有餐點</p>
  <?php else: ?>
    <ul class="list-group">
      <?php foreach ($dishes as $dish): ?>
        <li class="list-group-item d-flex justify-content-between">
          <span><?= htmlspecialchars($dish["name"]) ?></span>
          <span>$<?= $dish["price"] ?></span>
        </li>
      <?php endforeach; ?>
    </ul>
  <?php endif; ?>
</body>
</html>
