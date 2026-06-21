<?php
require_once 'config/db.php';
require_once 'includes/header.php';

$gender = isset($_GET['gender']) ? $_GET['gender'] : '';
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$min_price = isset($_GET['min_price']) ? (int)$_GET['min_price'] : 0;
$max_price = isset($_GET['max_price']) ? (int)$_GET['max_price'] : 100000;



$sql = "SELECT p.*, c.name AS category_name, i.image_url 
        FROM products p
        LEFT JOIN categories c ON p.category_id = c.id
        LEFT JOIN product_images i ON p.id = i.product_id AND i.is_main = 1
        WHERE p.is_active = 1";

$params = [];

$cat_stmt = $pdo->query("SELECT * FROM categories ORDER BY name ASC");
$all_categories = $cat_stmt->fetchAll();

$category_filter = isset($_GET['category']) ? (int)$_GET['category'] : 0;

if ($category_filter > 0) {
    $sql .= " AND p.category_id = ?";
    $params[] = $category_filter;
}

// Фільтр по статі
if ($gender) {
    $sql .= " AND (p.gender = ? OR p.gender = 'unisex')";
    $params[] = $gender;
}

// Пошук за назвою або артикулом
if ($search) {
    $sql .= " AND (p.model_name LIKE ? OR p.sku LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

// Фільтр за ціною
if ($min_price > 0) {
    $sql .= " AND p.price >= ?";
    $params[] = $min_price;
}
if ($max_price < 100000) {
    $sql .= " AND p.price <= ?";
    $params[] = $max_price;
}

$sql .= " ORDER BY p.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();
?>

<h1 style="text-align: center; color: #141948; margin: 30px 0;">
    <?php 
    if ($search) {
        echo "Результати пошуку: " . htmlspecialchars($search);
    } elseif ($gender == 'male') {
        echo "Чоловічі кросівки";
    } elseif ($gender == 'female') {
        echo "Жіночі кросівки";
    } else {
        echo "Наші новинки";
    }
    ?>
</h1>

<div class="filters-bar" style="background: white; padding: 20px; border-radius: 15px; margin-bottom: 30px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
    <form method="GET" action="index.php" style="display: flex; gap: 15px; align-items: center; flex-wrap: wrap;">
        <?php if($gender): ?> <input type="hidden" name="gender" value="<?php echo htmlspecialchars($gender); ?>"> <?php endif; ?>
        <?php if($search): ?> <input type="hidden" name="search" value="<?php echo htmlspecialchars($search); ?>"> <?php endif; ?>
        
        <div>
            <label style="font-size: 0.9rem; color: #888; display: block; margin-bottom: 5px;">Бренд:</label>
            <select name="category" style="padding: 8px; border-radius: 8px; border: 1px solid #ddd; background: white; min-width: 150px;">
                <option value="0">Всі бренди</option>
                <?php foreach ($all_categories as $cat): ?>
                    <option value="<?php echo $cat['id']; ?>" <?php echo $category_filter == $cat['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($cat['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label style="font-size: 0.9rem; color: #888; display: block; margin-bottom: 5px;">Ціна від/до:</label>
            <input type="number" name="min_price" value="<?php echo $min_price; ?>" placeholder="0" style="width: 80px; padding: 8px; border-radius: 8px; border: 1px solid #ddd;">
            <input type="number" name="max_price" value="<?php echo $max_price; ?>" placeholder="100000" style="width: 90px; padding: 8px; border-radius: 8px; border: 1px solid #ddd;">
        </div>

        <button type="submit" style="background: #141948; color: white; border: none; padding: 10px 25px; border-radius: 8px; cursor: pointer; font-weight: bold; margin-top: 20px;">
            Застосувати
        </button>
        
        <?php if($category_filter > 0 || $search || $min_price > 0): ?>
            <a href="index.php<?php echo $gender ? "?gender=$gender" : ""; ?>" style="margin-top: 20px; color: #ff4757; text-decoration: none; font-size: 0.9rem;">❌ Скинути</a>
        <?php endif; ?>
    </form>
</div>

<div class="grid">
    <?php foreach ($products as $product): ?>
        <div class="card">
            <?php
            $img = $product['image_url'] ? $product['image_url'] : 'assets/img/no-image.jpg';            ?>
            <img src="<?php echo htmlspecialchars($img); ?>" alt="Кросівки">

            <h3><?php echo htmlspecialchars($product['model_name']); ?></h3>
            <p><?php echo htmlspecialchars($product['category_name'] ?? 'Без категорії'); ?></p>
            <div class="price"><?php echo number_format($product['price'], 0, ',', ' '); ?> ₴</div>

            <a href="product.php?id=<?php echo $product['id']; ?>" class="btn">Детальніше</a>
        </div>
    <?php endforeach; ?>
</div>

<?php require_once 'includes/footer.php';  ?>