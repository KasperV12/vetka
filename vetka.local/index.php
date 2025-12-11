<?php require 'config.php'; 
$products = $conn->query("SELECT * FROM products ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Vetka Shop</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">Vetka Shop</a>
        <div>
            <?php if (is_logged_in()): ?>
                <?php if (is_admin()): ?><a href="admin_panel.php" class="btn btn-warning btn-sm me-2">Админка</a><?php endif; ?>
                <a href="logout.php" class="btn btn-outline-light btn-sm">Выйти</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-outline-light btn-sm me-2">Войти</a>
                <a href="register.php" class="btn btn-outline-light btn-sm">Регистрация</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="container my-5">
    <h1 class="mb-4">Товары в магазине</h1>
    <div class="row row-cols-1 row-cols-md-3 g-4">
        <?php while($p = $products->fetch_assoc()): ?>
        <div class="col">
            <div class="card h-100 shadow-sm">
                <?php if($p['image_url'] && file_exists($p['image_url'])): ?>
                    <img src="<?=htmlspecialchars($p['image_url'])?>" class="card-img-top" style="height:200px; object-fit:cover;">
                <?php else: ?>
                    <div style="height:200px; background:#f0f0f0; display:flex; align-items:center; justify-content:center;">
                        <i class="bi bi-image fs-1 text-muted"></i>
                    </div>
                <?php endif; ?>
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title"><?=htmlspecialchars($p['name'])?></h5>
                    <p class="card-text text-muted flex-grow-1"><?=$p['description'] ?: 'Без описания'?></p>
                    <div class="mt-auto d-flex justify-content-between align-items-center">
                        <strong class="text-primary fs-4"><?=number_format($p['price'], 2)?> ₽</strong>
                        <?php if(is_logged_in()): ?>
                            <button class="btn btn-success pay-btn" data-id="<?=$p['id']?>">Купить</button>
                        <?php else: ?>
                            <a href="login.php" class="btn btn-outline-primary">Войти для покупки</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<?php if(is_logged_in()): ?>
<script>
document.querySelectorAll('.pay-btn').forEach(btn => {
    btn.addEventListener('click', async () => {
        btn.disabled = true;
        const res = await fetch('payment.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'product_id=' + btn.dataset.id
        });
        const data = await res.json();
        if (data.payment_url) {
            window.location.href = data.payment_url;
        } else {
            alert('Ошибка оплаты: ' + (data.error || 'неизвестно'));
            btn.disabled = false;
        }
    });
});
</script>
<?php endif; ?>
</body>
</html>