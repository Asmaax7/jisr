<?php
require 'db_config.php';
session_start();

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $rating = $_POST['rating'];
    $category = $_POST['category'];
    $comment = $_POST['comment'];

    $stmt = $pdo->prepare("INSERT INTO feedback (user_id, rating, category, comment) VALUES (?, ?, ?, ?)");
    try {
        $stmt->execute([$user_id, $rating, $category, $comment]);
        $message = 'تم إرسال تقييمك بنجاح!';
    } catch (PDOException $e) {
        $message = 'خطأ في الإرسال: ' . $e->getMessage();
    }
} elseif (!isset($_SESSION['user_id'])) {
    $message = 'يجب تسجيل الدخول أولاً لتقييم المنصة.';
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>جسر - تقييم المنصة</title>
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
            <img src="images/evaluate.jpg" alt="تقييم المنصة">
            <div class="overlay">
                <h2>تقييم المنصة</h2>
                <p>شارك رأيك لتحسين جسر</p>
            </div>
        </section>
        <section>
            <form method="post" action="evaluate.php">
                <label for="rating">التقييم (1-5):</label>
                <input type="number" id="rating" name="rating" min="1" max="5" required>
                <label for="category">الفئة:</label>
                <select id="category" name="category" required>
                    <option value="usability">سهولة الاستخدام</option>
                    <option value="content">المحتوى</option>
                    <option value="support">الدعم</option>
                </select>
                <label for="comment">التعليق:</label>
                <textarea id="comment" name="comment" required></textarea>
                <button type="submit">إرسال التقييم</button>
            </form>
            <?php if ($message): ?>
                <p style="color: <?php echo strpos($message, 'نجاح') !== false ? 'green' : 'red'; ?>;"><?php echo $message; ?></p>
            <?php endif; ?>
        </section>
    </main>
    <footer>
        <p>&copy; 2024 جسر. جميع الحقوق محفوظة.</p>
    </footer>
</body>
</html>
