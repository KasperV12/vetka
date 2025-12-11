<?php
require 'config.php';
if (!is_admin()) die("Доступ запрещён");

$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT name, description, price, image_url FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($name, $desc, $price, $img);
if (!$stmt->fetch()) die("Товар не найден");
$stmt->close();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $desc = $_POST['description'] ?? '';
    $price = $_POST['price'];
    $new_img = $img;

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $ext = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg','jpeg','png','gif','webp'])) {
            $newfile = 'uploads/' . time() . '_' . rand(1000,9999) . '.' . $ext;
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $newfile)) {
                if ($img && file_exists($img)) unlink($img);
                $new_img = $newfile;
            }
        }
    }

    $stmt = $conn->prepare("UPDATE products SET name=?, description=?, price=?, image_url=? WHERE id=?");
    $stmt->bind_param("ssdsi", $name, $desc, $price, $new_img, $id);
    $stmt->execute();
    $stmt->close();
    header("Location: admin_panel.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Редактировать товар</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container my-5">
    <div class="card shadow">
        <div class="card-body">
            <h3>Редактировать #<?=$id?></h3>
            <form method="post" enctype="multipart/form-data">
                <div class="mb-3"><input type="text" name="name" class="form-control" value="<?=htmlspecialchars($name)?>" required></div>
                <div class="mb-3"><textarea name="description" class="form-control" rows="3"><?=htmlspecialchars($desc)?></textarea></div>
                <div class="mb-3"><input type="number" step="0.01" name="price" class="form-control" value="<?=$price?>" required></div>
                <div class="mb-3">
                    <?php if($img): ?><img src="<?=htmlspecialchars($img)?>" class="img-thumbnail" style="max-height:200px;"><br><?php endif; ?>
                    <input type="file" name="image" class="form-control mt-2" accept="image/*">
                </div>
                <button class="btn btn-success">Сохранить</button>
                <a href="admin_panel.php" class="btn btn-secondary">Отмена</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>