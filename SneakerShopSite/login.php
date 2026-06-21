<?php
require_once 'config/db.php';
require_once 'includes/header.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = 'Будь ласка, заповніть всі поля.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Невірний формат email.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_role'] = $user['role'];

            echo "<script>window.location.href = 'index.php';</script>";
            exit;
        } else {
            $error = 'Невірний email або пароль.';
        }
    }
}?>

<div class="container" style="max-width: 450px; margin-top: 80px;">
    <h2 style="text-align: center; color: #141948;">Вхід до кабінету</h2>

    <?php if ($error): ?>
        <div style="background: #ffeaa7; color: #d63031; padding: 10px; border-radius: 5px; margin-bottom: 20px; text-align: center;">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="login.php" style="background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
        <div style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #333;">Email</label>
            <input type="email" name="email" required style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box;">
        </div>

        <div style="margin-bottom: 25px;">
            <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #333;">Пароль</label>
            <input type="password" name="password" required style="width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box;">
        </div>

        <button type="submit" style="width: 100%; background: #141948; color: white; border: none; padding: 12px; font-size: 1.1rem; border-radius: 5px; cursor: pointer; font-weight: bold; transition: 0.3s;">
            Увійти
        </button>

        <p style="text-align: center; margin-top: 20px; font-size: 0.9rem;">
            Ще не маєте акаунту? <a href="register.php" style="color: #20b2aa; font-weight: bold;">Зареєструватися</a>
        </p>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>