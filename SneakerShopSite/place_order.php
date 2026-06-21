<?php
session_start();
require_once 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_SESSION['cart'])) {
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
    $address = htmlspecialchars($_POST['address']);
    $phone = htmlspecialchars($_POST['phone']);
    
    $total_price = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total_price += $item['price'] * $item['quantity'];
    }

    try {
        $pdo->beginTransaction();

        $sql = "INSERT INTO orders (user_id, total_amount, status, shipping_address, contact_phone) 
                VALUES (?, ?, 'pending', ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$user_id, $total_price, $address, $phone]);
        $order_id = $pdo->lastInsertId();

        $item_sql = "INSERT INTO order_items (order_id, product_id, size_id, quantity, price_at_purchase) 
                     VALUES (?, ?, ?, ?, ?)";
        $item_stmt = $pdo->prepare($item_sql);

        $size_lookup = $pdo->prepare("SELECT id FROM sizes WHERE size_value = ?");

        $update_stock_sql = "UPDATE product_inventory 
                             SET stock_quantity = stock_quantity - ? 
                             WHERE product_id = ? AND size_id = ?";
        $update_stock_stmt = $pdo->prepare($update_stock_sql);

        foreach ($_SESSION['cart'] as $item) {
            $size_lookup->execute([$item['size']]);
            $size_data = $size_lookup->fetch();
            $size_id = $size_data ? $size_data['id'] : null;

            $item_stmt->execute([
                $order_id, 
                $item['id'], 
                $size_id, 
                $item['quantity'], 
                $item['price']
            ]);

            if ($size_id) {
                $update_stock_stmt->execute([
                    $item['quantity'], 
                    $item['id'], 
                    $size_id
                ]);
            }
        }

        $pdo->commit();
        unset($_SESSION['cart']);
        
        echo "<script>alert('Замовлення #$order_id оформлено!'); window.location.href = 'index.php';</script>";

    } catch (Exception $e) {
        $pdo->rollBack();
        die("Помилка: " . $e->getMessage());
    }
}