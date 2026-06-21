<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$cart_count = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'], 'quantity')) : 0;
?>
<!DOCTYPE html>
<html lang="uk">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SneakerStore</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/scripts.js" defer></script>
</head>

<body>
    <header>
        <div class="header-container">

            <div class="header-left">
                <a href="index.php" class="logo">SneakerStore</a>
                <nav class="nav-links">
                    <a href="index.php">Головна</a>
                    <a href="index.php?gender=male">Чоловічі</a>
                    <a href="index.php?gender=female">Жіночі</a>
                </nav>
            </div>

            <div class="header-center">
                <form action="index.php" method="GET" style="display: flex; gap: 5px;">
                    <input type="text" name="search" placeholder="Пошук моделей..." 
                           value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>"
                           style="padding: 8px 15px; border-radius: 20px; border: none; width: 250px; outline: none;">
                    <button type="submit" style="background: #20b2aa; border: none; color: white; border-radius: 50%; width: 35px; height: 35px; cursor: pointer;">🔍</button>
                </form>
            </div>

            <div class="header-right">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <div class="user-controls" style="display: flex; align-items: center; gap: 12px;">
                        <span style="color: white;">Привіт, <b><?php echo htmlspecialchars($_SESSION['user_name']); ?></b>!</span>
                        
                       

                        <a href="logout.php" class="login-btn">Вийти</a>
                    </div>
                <?php else: ?>
                    <a href="login.php" class="login-btn">Увійти</a>
                    <a href="register.php" class="login-btn">Реєстрація</a>
                <?php endif; ?>

                <a href="<?php echo isset($_SESSION['user_id']) ? 'cart.php' : 'login.php'; ?>" class="cart-btn">
                    Кошик
                    <?php if ($cart_count > 0 && isset($_SESSION['user_id'])): ?>
                        <span class="cart-badge"><?php echo $cart_count; ?></span>
                    <?php endif; ?>
                </a>
                 <a href="orders_history.php" class="cart-btn" title="Мої замовлення">
                             Історія
                        </a>
            </div>

        </div>
    </header>

    <div class="container">