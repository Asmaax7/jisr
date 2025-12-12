<?php
require 'db_config.php';
session_start();

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];
    $specialization = $_POST['specialization'];

    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, specialization) VALUES (?, ?, ?, ?, ?)");
    try {
        $stmt->execute([$name, $email, $password, $role, $specialization]);
        $message = 'تم التسجيل بنجاح!';
    } catch (PDOException $e) {
        $message = 'خطأ في التسجيل: ' . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>جسر - إنشاء حساب</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>جسر</h1>
        <nav>
            <ul>
                <li><a href="index.php">الرئيسية</a></li>
                <li><a href="graduates.php">الخريجين ومهامهم</a></li>
                <li><a href="students.php">الطلاب الحاليين</a></li>
                <li><a href="ask-graduate.php">اسأل خريج</a></li>
                <li><a href="evaluate.php">تقييم المنصة</a></li>
                <li><a href="login.php">تسجيل الدخول</a></li>
                <li><a href="register.php">إنشاء حساب</a></li>
            </ul>
        </nav>
    </header>
    <main>
        <section class="hero">
            <img src="images/register.jpg" alt="إنشاء حساب">
            <div class="overlay">
                <h2>إنشاء حساب جديد</h2>
                <p>انضم إلى مجتمع جسر اليوم</p>
            </div>
        </section>
        <section>
            <form method="post" action="register.php">
                <label for="name">الاسم:</label>
                <input type="text" id="name" name="name" required>
                <label for="email">البريد الإلكتروني:</label>
                <input type="email" id="email" name="email" required>
                <label for="password">كلمة المرور:</label>
                <input type="password" id="password" name="password" required>
                <label for="role">الدور:</label>
                <select id="role" name="role" required>
                    <option value="student">طالب</option>
                    <option value="graduate">خريج</option>
                </select>
                <label for="specialization">التخصص:</label>
                <input type="text" id="specialization" name="specialization" required>
                <button type="submit">إنشاء الحساب</button>
            </form>
            <?php if ($message): ?>
                <p style="color: green;"><?php echo $message; ?></p>
            <?php endif; ?>
        </section>
    </main>
    <footer>
        <p>&copy; 2024 جسر. جميع الحقوق محفوظة.</p>
    </footer>
</body>
</html>
