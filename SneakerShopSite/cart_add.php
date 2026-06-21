<?php
session_start();
require_once 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = (int)$_POST['product_id'];
    $size = htmlspecialchars($_POST['size']);

    if ($product_id > 0 && !empty($size)) {
        $stmt = $pdo->prepare("SELECT model_name, price FROM products WHERE id = ?");
        $stmt->execute([$product_id]);
        $product = $stmt->fetch();

        if ($product) {
            $cart_key = $product_id . '_' . $size;

            if (isset($_SESSION['cart'][$cart_key])) {
                $_SESSION['cart'][$cart_key]['quantity']++;
            } else {
                $_SESSION['cart'][$cart_key] = [
                    'id' => $product_id,
                    'name' => $product['model_name'],
                    'price' => $product['price'],
                    'size' => $size,
                    'quantity' => 1
                ];
            }
        }
    }
}

header("Location: " . $_SERVER['HTTP_REFERER']);
exit;