<?php
require 'config.php';
if (!is_admin()) die("Доступ запрещён");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $description = $_POST['description'] ?? '';
    $price = $_POST['price'];
    $image_url = null;

    if (!file_exists('uploads')) mkdir('uploads', 0777, true);

    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $ext = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg','jpeg','png','gif','webp'])) {
            $filename = 'uploads/' . time() . '_' . rand(1000,9999) . '.' . $ext;
            if (move_uploaded_file($_FILES["image"]["tmp_name"], $filename)) {
                $image_url = $filename;
            }
        }
    }

    $stmt = $conn->prepare("INSERT INTO products (name, description, price, image_url) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssds", $name, $description, $price, $image_url);
    $stmt->execute();
    $stmt->close();
    header("Location: admin_panel.php");
    exit;
}
?>