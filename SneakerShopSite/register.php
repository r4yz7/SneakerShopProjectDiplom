<?php
require_once 'config/db.php';
require_once 'includes/header.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];

    if (empty($fullName) || empty($email) || empty($password) || empty($confirmPassword)) {
        $error = 'Будь ласка, заповніть всі поля.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Невірний формат email.';
    } elseif ($password !== $confirmPassword) {
        $error = 'Паролі не співпадають.';
    } elseif (strlen($password) < 6) {
        $error = 'Пароль повинен бути не менше 6 символів.';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $error = 'Користувач з таким email вже існує.';
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $role = 'customer';

            $insert_stmt = $pdo->prepare("INSERT INTO users (full_name, email, password_hash, role) VALUES (?, ?, ?, ?)");
            if ($insert_stmt->execute([$fullName, $email, $hashedPassword, $role])) {
                $_SESSION['user_id'] = $pdo->lastInsertId();
                $_SESSION['user_name'] = $fullName;
                $_SESSION['user_role'] = $role;

                echo "<script>window.location.href = 'index.php';</script>";
                exit;
            } else {
                $error = "Помилка при реєстрації. Спробуйте пізніше.";
            }
        }
    }
}
?> <div class="container" style="max-width: 500px; margin-top: 50px;">
    <h2 style="text-align: center; color: #141948;">Створення акаунту</h2>

    <?php if ($error): ?>
        <div style="background: #ffeaa7; color: #d63031; padding: 10px; border-radius: 5px; margin-bottom: 20px; text-align: center;">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="register.php" style="background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
        <div style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #333;">Ім'я та Прізвище</label>
            <input type="text" name="full_name" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #333;">Email</label>
            <input type="email" name="email" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #333;">Пароль</label>
            <input type="password" name="password" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box;">
        </div>

        <div style="margin-bottom: 25px;">
            <label style="display: block; margin-bottom: 5px; font-weight: bold; color: #333;">Повторіть пароль</label>
            <input type="password" name="confirm_password" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box;">
        </div>

        <button type="submit" style="width: 100%; background: #141948; color: white; border: none; padding: 12px; font-size: 1.1rem; border-radius: 5px; cursor: pointer; font-weight: bold;">
            Зареєструватися
        </button>

        <p style="text-align: center; margin-top: 20px; font-size: 0.9rem;">
            Вже є акаунт? <a href="login.php" style="color: #20b2aa; font-weight: bold;">Увійти</a>
        </p>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>