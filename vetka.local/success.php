<?php
require 'config.php';
require 'vendor/autoload.php';
use Robokassa\Client;

$OutSum = $_REQUEST['OutSum'] ?? 0;
$InvId  = $_REQUEST['InvId'] ?? 0;
$CRC    = $_REQUEST['SignatureValue'] ?? '';

if (!$OutSum || !$InvId) die("Ошибка параметров");

$client = new Client([
    'login' => ROBOKASSA_LOGIN,
    'password1' => ROBOKASSA_PASSWORD1,
    'password2' => ROBOKASSA_PASSWORD2,
    'is_test' => ROBOKASSA_TEST,
]);

if (!$client->checkResultHash($OutSum, $InvId, $CRC, ROBOKASSA_PASSWORD2)) {
    die("BAD SIGN");
}

$stmt = $conn->prepare("UPDATE orders SET status = 'paid' WHERE id = ? AND user_id = ?");
$stmt->bind_param("ii", $InvId, $_SESSION['user_id'] ?? 0);
$stmt->execute();

echo "OK$InvId";
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Оплата успешна</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-success text-white text-center" style="padding-top:15vh">
    <div class="container">
        <h1 class="display-1">Спасибо!</h1>
        <p class="lead">Заказ №<?=$InvId?> успешно оплачен на сумму <?=number_format($OutSum,2)?> ₽</p>
        <a href="index.php" class="btn btn-light btn-lg mt-4">Вернуться в магазин</a>
    </div>
</body>
</html>