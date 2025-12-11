<?php
require 'config.php';
if (!is_admin()) { header("Location: login.php"); exit; }

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("SELECT image_url FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->bind_result($img);
    $stmt->fetch();
    $stmt->close();
    if ($img && file_exists($img)) unlink($img);
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: admin_panel.php");
    exit;
}

$products = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Админ-панель</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>.product-img{width:80px;height:80px;object-fit:cover;border-radius:8px;}</style>
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <span class="navbar-brand">Админ-панель</span>
        <a href="logout.php" class="btn btn-outline-light">Выйти</a>
    </div>
</nav>
<div class="container my-5">
    <div class="card shadow mb-4">
        <div class="card-header bg-primary text-white"><h4>Добавить товар</h4></div>
        <div class="card-body">
            <form action="add_product.php" method="post" enctype="multipart/form-data" class="row g-3">
                <div class="col-md-3"><input type="text" name="name" class="form-control" placeholder="Название" required></div>
                <div class="col-md-2"><input type="number" step="0.01" name="price" class="form-control" placeholder="Цена" required></div>
                <div class="col-md-3"><input type="file" name="image" class="form-control" accept="image/*"></div>
                <div class="col-md-2"><textarea name="description" class="form-control" placeholder="Описание"></textarea></div>
                <div class="col-md-2"><button class="btn btn-success w-100">Добавить</button></div>
            </form>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-header bg-dark text-white"><h4>Товары (<?=$products->num_rows?>)</h4></div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-dark">
                    <tr><th>Фото</th><th>ID</th><th>Название</th><th>Цена</th><th>Действия</th></tr>
                </thead>
                <tbody>
                    <?php while($p = $products->fetch_assoc()): ?>
                    <tr>
                        <td><?php if($p['image_url']): ?><img src="<?=htmlspecialchars($p['image_url'])?>" class="product-img"><?php endif; ?></td>
                        <td>#<?=$p['id']?></td>
                        <td><?=htmlspecialchars($p['name'])?></td>
                        <td><strong><?=number_format($p['price'],2)?> ₽</strong></td>
                        <td>
                            <a href="edit_product.php?id=<?=$p['id']?>" class="btn btn-warning btn-sm">Ред.</a>
                            <a href="?delete=<?=$p['id']?>" class="btn btn-danger btn-sm" onclick="return confirm('Удалить?')">Удал.</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="text-center mt-4"><a href="index.php" class="btn btn-outline-primary">На главную</a></div>
</div>
</body>
</html>