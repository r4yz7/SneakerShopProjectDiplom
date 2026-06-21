<?php
require_once 'config/db.php';
require_once 'includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$sql = "SELECT p.*, c.name as category_name 
        FROM products p 
        JOIN categories c ON p.category_id = c.id 
        WHERE p.id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    echo "<div class='container'><h1>Товар не знайдено</h1><a href='index.php'>Повернутися на головну</a></div>";
    require_once 'includes/footer.php';
    exit;
}

$img_sql = "SELECT image_url FROM product_images WHERE product_id = ? ORDER BY is_main DESC";
$img_stmt = $pdo->prepare($img_sql);
$img_stmt->execute([$id]);
$images = $img_stmt->fetchAll();
$main_image = !empty($images) ? $images[0]['image_url'] : 'assets/img/no-image.jpg';

$size_sql = "SELECT s.size_value, pi.stock_quantity 
             FROM product_inventory pi 
             JOIN sizes s ON pi.size_id = s.id 
             WHERE pi.product_id = ? AND pi.stock_quantity > 0 
             ORDER BY s.size_value ASC";
$size_stmt = $pdo->prepare($size_sql);
$size_stmt->execute([$id]);
$sizes = $size_stmt->fetchAll();
?>

<div class="product-page" style="display: flex; gap: 50px; padding: 40px 0; align-items: flex-start;">

    <div class="product-images" style="flex: 1.2;">
        <div class="main-img-container" style="background: white; padding: 20px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); margin-bottom: 20px;">
            <img id="mainImage" src="<?php echo htmlspecialchars($main_image); ?>" alt="Sneaker" style="width: 100%; height: auto; border-radius: 10px; transition: opacity 0.3s;">
        </div>

        <?php if (count($images) > 1): ?>
            <div class="thumbnails-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(80px, 1fr)); gap: 10px;">
                <?php foreach ($images as $img): ?>
                    <div class="thumb-item" style="cursor: pointer; border: 2px solid #eee; border-radius: 10px; overflow: hidden; transition: 0.2s;"
                        onclick="changeImage('<?php echo htmlspecialchars($img['image_url']); ?>', this)">
                        <img src="<?php echo htmlspecialchars($img['image_url']); ?>" style="width: 100%; height: 80px; object-fit: cover; display: block;">
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="product-info" style="flex: 1;">
        <nav style="font-size: 0.9rem; color: #888; margin-bottom: 10px;">
            <a href="index.php" style="color: #888;">Головна</a> /
            <span><?php echo ($product['gender'] == 'male' ? 'Чоловічі' : ($product['gender'] == 'female' ? 'Жіночі' : 'Унісекс')); ?></span> /
            <span><?php echo htmlspecialchars($product['category_name']); ?></span>
        </nav>

        <h1 style="font-size: 2.8rem; color: #141948; margin-bottom: 10px; line-height: 1.1;">
            <?php echo htmlspecialchars($product['model_name']); ?>
        </h1>

        <p style="color: #888; margin-bottom: 20px;">Артикул: <b><?php echo htmlspecialchars($product['sku']); ?></b></p>

        <div style="font-size: 2.2rem; font-weight: bold; color: #20b2aa; margin-bottom: 30px;">
            <?php echo number_format($product['price'], 0, ',', ' '); ?> ₴
        </div>

        <div class="description-box" style="margin-bottom: 35px; padding: 20px; background: #f9f9ff; border-radius: 15px; border-left: 5px solid #141948;">
            <h3 style="margin-top: 0; color: #141948;">Про модель</h3>
            <p style="line-height: 1.6; color: #444;">
                <?php echo nl2br(htmlspecialchars($product['description'])); ?>
            </p>
        </div>

        <div style="margin-bottom: 30px;">
            <h3 style="color: #141948; margin-bottom: 15px;">Доступні розміри:</h3>
            <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                <?php foreach ($sizes as $size): ?>
                    <button class="size-selector" style="padding: 12px 18px; border: 2px solid #ddd; background: white; border-radius: 10px; cursor: pointer; font-weight: bold; transition: 0.2s;">
                        <?php echo $size['size_value']; ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>

        <?php if (isset($_SESSION['user_id'])): ?>
            <form action="cart_add.php" method="POST">
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                <input type="hidden" name="size" id="selectedSize" required>

                <button type="submit" class="add-to-cart-btn" id="addToCartBtn" disabled style="width: 100%; background: #141948; color: white; border: none; padding: 18px; font-size: 1.3rem; border-radius: 12px; cursor: not-allowed; opacity: 0.6; font-weight: bold; transition: 0.3s;">
                    Додати у кошик
                </button>
            </form>
        <?php else: ?>
            <a href="login.php" style="display: block; text-align: center; text-decoration: none; width: 100%; background: #141948; color: white; padding: 18px; font-size: 1.3rem; border-radius: 12px; font-weight: bold; transition: 0.3s; box-sizing: border-box;">
                Додати у кошик
            </a>
        <?php endif; ?>



        <p style="text-align: center; color: #888; font-size: 0.9rem; margin-top: 15px;">
            Безкоштовна доставка при замовленні від 5000 ₴
        </p>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>