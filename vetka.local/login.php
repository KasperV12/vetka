<?php require 'config.php';
if (is_logged_in()) header("Location: index.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $stmt = $conn->prepare("SELECT id, password, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->bind_result($id, $hash, $role);
    if ($stmt->fetch() && password_verify($password, $hash)) {
        $_SESSION['user_id'] = $id;
        $_SESSION['role'] = $role;
        header("Location: index.php");
        exit;
    } else {
        $error = "Неверный email или пароль";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head><meta charset="UTF-8"><title>Вход</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-body p-5">
                    <h3 class="text-center mb-4">Вход в аккаунт</h3>
                    <?php if(isset($error)): ?><div class="alert alert-danger"><?=$error?></div><?php endif; ?>
                    <form method="post">
                        <input type="email" name="email" class="form-control mb-3" placeholder="Email" required>
                        <input type="password" name="password" class="form-control mb-3" placeholder="Пароль" required>
                        <button class="btn btn-primary w-100">Войти</button>
                    </form>
                    <hr>
                    <p class="text-center"><a href="register.php">Регистрация</a> | <a href="index.php">На главную</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>