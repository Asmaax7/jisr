<?php
require 'db_config.php';

// Fetch stats
$stmt = $pdo->query("SELECT COUNT(*) as total_students FROM users WHERE role = 'student'");
$total_students = $stmt->fetch()['total_students'];

$stmt = $pdo->query("SELECT COUNT(*) as total_graduates FROM users WHERE role = 'graduate'");
$total_graduates = $stmt->fetch()['total_graduates'];

$stmt = $pdo->query("SELECT COUNT(*) as total_questions FROM questions");
$total_questions = $stmt->fetch()['total_questions'];

$stmt = $pdo->query("SELECT AVG(rating) as avg_rating FROM feedback");
$avg_rating = $stmt->fetch()['avg_rating'];
$satisfaction = round(($avg_rating / 5) * 100) . '%';

// Fetch testimonials (latest 3)
$stmt = $pdo->query("SELECT f.comment, u.name, u.specialization FROM feedback f JOIN users u ON f.user_id = u.id ORDER BY f.created_at DESC LIMIT 3");
$testimonials = $stmt->fetchAll();

// Fetch news/updates (simulate with static data or from DB if available)
$news = [
    ['title' => 'إطلاق برنامج التوجيه المهني الجديد', 'content' => 'نحن متحمسون لإطلاق برنامج جديد يربط الطلاب بالخريجين في مجالاتهم المفضلة.', 'date' => 'منذ 3 أيام'],
    ['title' => 'ورشة عمل حول بناء السيرة الذاتية', 'content' => 'انضم إلينا في ورشة عمل مجانية عبر الإنترنت حول كيفية كتابة سيرة ذاتية جذابة.', 'date' => 'منذ أسبوع'],
    ['title' => 'قصة نجاح: من طالب إلى مهندس ناجح', 'content' => 'اقرأ قصة أحمد الذي بدأ رحلته مع جسر وأصبح الآن مهندساً في شركة تقنية كبرى.', 'date' => 'منذ أسبوعين']
];
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>جسر - الصفحة الرئيسية</title>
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
            <img src="images/bridge.jpg" alt="جسر التواصل">
            <div class="overlay">
                <h2>مرحباً بك في جسر</h2>
                <p>منصة تربط الخريجين بالطلاب الحاليين لتبادل الخبرات والمعرفة</p>
            </div>
        </section>
        <section class="stats">
            <div class="stat">
                <h3><?php echo $total_students; ?>+</h3>
                <p>طالب مسجل</p>
            </div>
            <div class="stat">
                <h3><?php echo $total_graduates; ?>+</h3>
                <p>خريج نشط</p>
            </div>
            <div class="stat">
                <h3><?php echo $total_questions; ?>+</h3>
                <p>سؤال تم الإجابة عليه</p>
            </div>
            <div class="stat">
                <h3><?php echo $satisfaction; ?></h3>
                <p>رضا المستخدمين</p>
            </div>
        </section>
        <section>
            <h3>خدماتنا الرئيسية</h3>
            <div class="grid">
                <div class="card">
                    <img src="images/students.jpg" alt="استشارات شخصية" style="width: 100%; height: 200px; margin-bottom: 1rem;">
                    <i class="fas fa-user-graduate fa-3x" style="color: var(--primary-color);"></i>
                    <h3>استشارات شخصية</h3>
                    <p>احصل على نصائح مخصصة من الخريجين الذين يفهمون رحلتك التعليمية والمهنية.</p>
                </div>
                <div class="card">
                    <img src="images/questions.jpg" alt="أسئلة وأجوبة" style="width: 100%; height: 200px; margin-bottom: 1rem;">
                    <i class="fas fa-question-circle fa-3x" style="color: var(--secondary-color);"></i>
                    <h3>أسئلة وأجوبة</h3>
                    <p>اطرح أسئلتك وستحصل على إجابات سريعة ودقيقة من خبراء في مجالات مختلفة.</p>
                </div>
                <div class="card">
                    <img src="images/evaluate.jpg" alt="تقييمات" style="width: 100%; height: 200px; margin-bottom: 1rem;">
                    <i class="fas fa-star fa-3x" style="color: var(--accent-color);"></i>
                    <h3>تقييمات</h3>
                    <p>شارك رأيك لتحسين المنصة ومساعدة الآخرين في اتخاذ قراراتهم.</p>
                </div>
                <div class="card">
                    <img src="images/graduates.jpg" alt="مجتمع تفاعلي" style="width: 100%; height: 200px; margin-bottom: 1rem;">
                    <i class="fas fa-users fa-3x" style="color: #764ba2;"></i>
                    <h3>مجتمع تفاعلي</h3>
                    <p>انضم إلى شبكة واسعة من الطلاب والخريجين لبناء علاقات مهنية قوية.</p>
                </div>
            </div>
        </section>
        <section class="cta">
            <h3>ابدأ رحلتك التعليمية اليوم</h3>
            <p>انضم إلى آلاف الطلاب الذين يستفيدون من خبرات الخريجين</p>
            <button onclick="window.location.href='register.php'">سجل الآن مجاناً</button>
        </section>
        <section>
            <h3>عن جسر</h3>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; align-items: center;">
                <div>
                    <p style="font-size: 1.1rem; line-height: 1.9; margin-bottom: 1.5rem;">جسر هو جسر بين الماضي والمستقبل، حيث يلتقي الخريجون بالطلاب لتبادل الخبرات. تأسست المنصة في 2020 لتعزيز التعليم والتوجيه المهني، وتوفير بيئة آمنة وداعمة للجميع. نحن نؤمن بأن المعرفة هي أقوى أداة للتغيير.</p>
                    <p style="font-size: 1.1rem; line-height: 1.9;">نهدف إلى بناء مجتمع تعليمي قوي يربط بين الأجيال المختلفة، حيث يمكن للطلاب الاستفادة من خبرات الخريجين، والخريجون بدورهم يساهمون في بناء جيل جديد من المهنيين المؤهلين.</p>
                </div>
                <img src="images/about.jpg" alt="عن جسر" style="border-radius: var(--border-radius); box-shadow: var(--shadow-lg);">
            </div>
        </section>
        <section>
            <h3>آخر الأخبار والتحديثات</h3>
            <div class="grid">
                <?php foreach ($news as $item): ?>
                <div class="card">
                    <img src="images/graduates.jpg" alt="<?php echo $item['title']; ?>" style="width: 100%; height: 180px; margin-bottom: 1rem; object-fit: cover;">
                    <h4><?php echo $item['title']; ?></h4>
                    <p><?php echo $item['content']; ?></p>
                    <small style="color: var(--text-muted);"><?php echo $item['date']; ?></small>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
        <section>
            <h3>آراء المستخدمين</h3>
            <div class="grid">
                <?php foreach ($testimonials as $testimonial): ?>
                <div class="card testimonial">
                    <img src="images/avatar1.jpg" alt="<?php echo $testimonial['name']; ?>">
                    <blockquote>"<?php echo $testimonial['comment']; ?>"</blockquote>
                    <cite>- <?php echo $testimonial['name']; ?>, <?php echo $testimonial['specialization']; ?></cite>
                    <div class="rating">★★★★★</div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
    </main>
    <footer>
        <p>&copy; 2024 جسر. جميع الحقوق محفوظة.</p>
        <p style="margin-top: 1rem; font-size: 0.9rem; color: var(--text-muted);">
            منصة جسر - ربط الخريجين بالطلاب لبناء مستقبل أفضل
        </p>
    </footer>
</body>
</html>
