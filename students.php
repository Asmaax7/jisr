<?php
require 'db_config.php';

// Fetch students
$stmt = $pdo->query("SELECT name, email, specialization FROM users WHERE role = 'student'");
$students = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>جسر - الطلاب الحاليين</title>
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
            <img src="images/students.jpg" alt="الطلاب">
            <div class="overlay">
                <h2>الطلاب الحاليين</h2>
                <p>تعرف على الطلاب الذين يبنون مستقبلهم مع جسر</p>
            </div>
        </section>
        <section>
            <h3>قائمة الطلاب</h3>
            <div class="grid">
                <?php foreach ($students as $student): ?>
                <div class="card">
                    <img src="images/avatar2.jpg" alt="<?php echo $student['name']; ?>" style="width: 100px; height: 100px; border-radius: 50%; margin-bottom: 1rem;">
                    <h4><?php echo $student['name']; ?></h4>
                    <p><?php echo $student['specialization']; ?></p>
                    <p><?php echo $student['email']; ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
    </main>
    <footer>
        <p>&copy; 2024 جسر. جميع الحقوق محفوظة.</p>
    </footer>
</body>
</html>
