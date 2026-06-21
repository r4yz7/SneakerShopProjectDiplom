<?php
require_once 'config/db.php';
require_once 'includes/header.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll();

$statusMap = [
    'pending'    => 'Нове',
    'paid' => 'Оплачено',
    'shipped'    => 'Відправлено',
    'delivered'  => 'Доставлено',
    'cancelled'  => 'Скасовано'
];

$statusStyles = [
    'pending'    => ['bg' => '#fff4e5', 'color' => '#ffa500'], 
    'paid' => ['bg' => '#e6f7ff', 'color' => '#1890ff'],
    'shipped'    => ['bg' => '#f9f0ff', 'color' => '#722ed1'], 
    'delivered'  => ['bg' => '#e1fbed', 'color' => '#1db954'], 
    'cancelled'  => ['bg' => '#fff1f0', 'color' => '#f5222d']  
];
?>

<div class="container" style="margin: 40px auto; max-width: 900px;">
    <h1 style="color: #141948; margin-bottom: 30px;">Мої замовлення</h1>

    <?php if (empty($orders)): ?>
        <div style="text-align: center; padding: 40px; background: #f9f9ff; border-radius: 15px;">
            <p style="color: #888;">Ви ще не зробили жодного замовлення.</p>
            <a href="index.php" class="btn" style="display: inline-block; margin-top: 10px;">До покупок</a>
        </div>
    <?php else: ?>
        <?php foreach ($orders as $order): ?>
            <?php 
                // Отримуємо поточний статус з БД
                $currentStatus = $order['status'];
                
                // Визначаємо текст перекладу (якщо статусу немає в словнику — виведеться сам статус)
                $translatedStatus = $statusMap[$currentStatus] ?? $currentStatus;
                
                // Визначаємо кольорову гамму для поточного статусу
                $currentStyle = $statusStyles[$currentStatus] ?? ['bg' => '#f5f5f5', 'color' => '#555555'];
            ?>
            <div style="background: white; border: 1px solid #eee; border-radius: 12px; padding: 20px; margin-bottom: 20px; box-shadow: 0 4px 10px rgba(0,0,0,0.03);">
                <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #f1f1f1; padding-bottom: 10px; margin-bottom: 15px;">
                    <div>
                        <span style="font-weight: bold; color: #141948;">Замовлення #<?php echo $order['id']; ?></span>
                        <span style="color: #888; font-size: 0.9rem; margin-left: 10px;"><?php echo date('d.m.Y H:i', strtotime($order['created_at'])); ?></span>
                    </div>
                    <span style="padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: bold; 
                        background: <?php echo $currentStyle['bg']; ?>; 
                        color: <?php echo $currentStyle['color']; ?>;">
                        <?php echo htmlspecialchars($translatedStatus); ?>
                    </span>
                </div>
                
                <div style="display: flex; justify-content: space-between;">
                    <div style="color: #666; font-size: 0.95rem;">
                        Адреса доставки: <?php echo htmlspecialchars($order['shipping_address']); ?><br>
                        Телефон: <?php echo htmlspecialchars($order['contact_phone']); ?>
                    </div>
                    <div style="text-align: right;">
                        <span style="color: #888;">Сума:</span><br>
                        <span style="font-size: 1.2rem; font-weight: bold; color: #20b2aa;">
                            <?php echo number_format($order['total_amount'], 0, ',', ' '); ?> ₴
                        </span>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>