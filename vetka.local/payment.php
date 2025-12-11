<?php
require 'config.php';
require 'vendor/autoload.php';
use Robokassa\Client;

if (!is_logged_in()) exit(json_encode(['error' => 'Не авторизован']));
if (empty($_POST['product_id'])) exit(json_encode(['error' => 'Нет товара']));

$product_id = (int)$_POST['product_id'];
$stmt = $conn->prepare("SELECT name, price FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$stmt->bind_result($name, $price);
if (!$stmt->fetch()) exit(json_encode(['error' => 'Товар не найден']));
$stmt->close();

$stmt = $conn->prepare("INSERT INTO orders (user_id, product_id, amount) VALUES (?, ?, ?)");
$stmt->bind_param("iid", $_SESSION['user_id'], $product_id, $price);
$stmt->execute();
$order_id = $stmt->insert_id;
$stmt->close();

$client = new Client([
    'login' => ROBOKASSA_LOGIN,
    'password1' => ROBOKASSA_PASSWORD1,
    'password2' => ROBOKASSA_PASSWORD2,
    'is_test' => ROBOKASSA_TEST,
]);

$payment = $client->createPayment([
    'sum' => $price,
    'invoice_id' => $order_id,
    'description' => "Оплата товара: $name",
    'receipt' => json_encode(['items' => [['name' => $name, 'sum' => $price, 'quantity' => 1, 'tax' => 'none']]),
]);

echo json_encode(['payment_url' => $payment->getPaymentUrl()]);
?>