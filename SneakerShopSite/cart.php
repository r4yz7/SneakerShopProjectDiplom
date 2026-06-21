<?php
require_once 'config/db.php';
require_once 'includes/header.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$total_price = 0;
?>

<div class="container" style="margin-top: 40px;">
    <h1>🛒 Ваш кошик</h1>

    <?php if (empty($_SESSION['cart'])): ?>
        <p>Кошик порожній. <a href="index.php">Перейти до покупок</a></p>
    <?php else: ?>
        <table style="width: 100%; border-collapse: collapse; margin-top: 20px; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
            <thead>
                <tr style="background: #141948; color: white; text-align: left;">
                    <th style="padding: 15px;">Товар</th>
                    <th style="padding: 15px;">Розмір</th>
                    <th style="padding: 15px;">Ціна</th>
                    <th style="padding: 15px;">К-сть</th>
                    <th style="padding: 15px;">Сума</th>
                    <th style="padding: 15px;"></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($_SESSION['cart'] as $key => $item): 
                    $sum = $item['price'] * $item['quantity'];
                    $total_price += $sum;
                ?>
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 15px;"><?php echo htmlspecialchars($item['name']); ?></td>
                        <td style="padding: 15px;"><?php echo $item['size']; ?></td>
                        <td style="padding: 15px;"><?php echo number_format($item['price'], 0, ',', ' '); ?> ₴</td>
                        <td style="padding: 15px;"><?php echo $item['quantity']; ?></td>
                        <td style="padding: 15px; font-weight: bold;"><?php echo number_format($sum, 0, ',', ' '); ?> ₴</td>
                        <td style="padding: 15px;">
                            <a href="cart_remove.php?key=<?php echo $key; ?>" style="color: #ff4757; text-decoration: none;">Видалити</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div style="text-align: right; margin-top: 30px;">
            <h2 style="color: #141948;">Разом до сплати: <span style="color: #20b2aa;"><?php echo number_format($total_price, 0, ',', ' '); ?> ₴</span></h2>
            <br>
            <a href="checkout.php" class="add-to-cart-btn" style="width: 100%; background: #141948; color: white; border: none; padding: 18px; font-size: 1.3rem; border-radius: 12px; cursor: pointer; font-weight: bold; transition: 0.3s; box-shadow: 0 4px 15px rgba(20, 25, 72, 0.3);">Оформити замовлення</a>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>