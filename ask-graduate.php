<?php
require 'db_config.php';
session_start();

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_id']) && $_SESSION['user_role'] == 'student') {
    $student_id = $_SESSION['user_id'];
    $category = $_POST['category'];
    $question = $_POST['question'];

    $stmt = $pdo->prepare("INSERT INTO questions (student_id, category, question) VALUES (?, ?, ?)");
    try {
        $stmt->execute([$student_id, $category, $question]);
        $message = 'تم إرسال السؤال بنجاح!';
    } catch (PDOException $e) {
        $message = 'خطأ في الإرسال: ' . $e->getMessage();
    }
} elseif (!isset($_SESSION['user_id'])) {
    $message = 'يجب تسجيل الدخول كطالب أولاً لطرح سؤال.';
} elseif ($_SESSION['user_role'] != 'student') {
    $message = 'هذه الصفحة مخصصة للطلاب فقط.';
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>جسر - اسأل خريج</title>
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
            <img src="images/questions.jpg" alt="اسأل خريج">
            <div class="overlay">
                <h2>اسأل خريج</h2>
                <p>اطرح أسئلتك واحصل على إجابات من الخبراء</p>
            </div>
        </section>
        <section>
            <form method="post" action="ask-graduate.php">
                <label for="category">الفئة:</label>
                <select id="category" name="category" required>
                    <option value="academic">أكاديمي</option>
                    <option value="career">مهني</option>
                    <option value="personal">شخصي</option>
                </select>
                <label for="question">السؤال:</label>
                <textarea id="question" name="question" required></textarea>
                <button type="submit">إرسال السؤال</button>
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
