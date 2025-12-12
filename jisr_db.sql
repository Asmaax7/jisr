-- إنشاء قاعدة البيانات
CREATE DATABASE jisr_db;
USE jisr_db;

-- جدول المستخدمين مع البيانات داخله
CREATE TABLE users AS
SELECT 1 AS id, 'أحمد محمد' AS name, 'ahmed@example.com' AS email, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' AS password, 
       'graduate' AS role, 'هندسة الحاسوب' AS specialization, CURRENT_TIMESTAMP AS created_at, CURRENT_TIMESTAMP AS updated_at
UNION ALL
SELECT 2, 'فاطمة علي', 'fatima@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'graduate', 'الطب', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP
UNION ALL
SELECT 3, 'محمد حسن', 'mohamed@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'الهندسة', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP
UNION ALL
SELECT 4, 'سارة أحمد', 'sara@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'الأدب العربي', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP
UNION ALL
SELECT 5, 'علي حسن', 'ali@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'graduate', 'القانون', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP
UNION ALL
SELECT 6, 'مريم سالم', 'mariam@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'graduate', 'الصيدلة', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP
UNION ALL
SELECT 7, 'خالد يوسف', 'khaled@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'العلوم', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP
UNION ALL
SELECT 8, 'نور عبدالله', 'nour@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'التاريخ', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP
UNION ALL
SELECT 9, 'عمر زيد', 'omar@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'graduate', 'الهندسة الكهربائية', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP;

-- جدول الأسئلة مع البيانات داخله
CREATE TABLE questions AS
SELECT 1 AS id, 3 AS student_id, 'academic' AS category, 'كيف أحسن من درجاتي في الرياضيات؟' AS question, 'pending' AS status, CURRENT_TIMESTAMP AS created_at
UNION ALL
SELECT 2, 4, 'career', 'ما هي المهارات المطلوبة للعمل في مجال التكنولوجيا؟', 'pending', CURRENT_TIMESTAMP
UNION ALL
SELECT 3, 8, 'personal', 'كيف أتعامل مع الضغط النفسي أثناء الدراسة؟', 'pending', CURRENT_TIMESTAMP
UNION ALL
SELECT 4, 7, 'academic', 'ما هي أفضل الطرق لفهم الفيزياء؟', 'pending', CURRENT_TIMESTAMP
UNION ALL
SELECT 5, 3, 'career', 'هل يمكنني العمل بدوام جزئي أثناء الدراسة؟', 'answered', CURRENT_TIMESTAMP;

-- جدول الإجابات مع البيانات داخله
CREATE TABLE answers AS
SELECT 1 AS id, 5 AS question_id, 1 AS graduate_id, 'نعم، يمكنك العمل بدوام جزئي، لكن تأكد من أن يتناسب مع جدول دراستك.' AS answer, CURRENT_TIMESTAMP AS created_at
UNION ALL
SELECT 2, 1, 2, 'ركز على حل المسائل بانتظام واطلب المساعدة من المدرسين.', CURRENT_TIMESTAMP
UNION ALL
SELECT 3, 2, 1, 'تعلم البرمجة، قواعد البيانات، والتواصل الفعال.', CURRENT_TIMESTAMP
UNION ALL
SELECT 4, 3, 6, 'مارس الرياضة، خذ فترات راحة، وتحدث مع أصدقاء أو متخصصين.', CURRENT_TIMESTAMP
UNION ALL
SELECT 5, 4, 9, 'استخدم الفيديوهات التعليمية وشارك في تجارب عملية.', CURRENT_TIMESTAMP;

-- جدول الملاحظات (التقييمات) مع البيانات داخله
CREATE TABLE feedback AS
SELECT 1 AS id, 3 AS user_id, 5 AS rating, 'usability' AS category, 'الموقع سهل الاستخدام جداً' AS comment, CURRENT_TIMESTAMP AS created_at
UNION ALL
SELECT 2, 4, 4, 'content', 'المحتوى مفيد ومتنوع', CURRENT_TIMESTAMP
UNION ALL
SELECT 3, 8, 5, 'support', 'الدعم السريع والفعال', CURRENT_TIMESTAMP
UNION ALL
SELECT 4, 7, 3, 'usability', 'يمكن تحسين التصميم قليلاً', CURRENT_TIMESTAMP
UNION ALL
SELECT 5, 1, 4, 'content', 'أحب التنوع في الأسئلة والإجابات', CURRENT_TIMESTAMP;

-- جدول الجلسات مع البيانات داخله
CREATE TABLE sessions AS
SELECT 1 AS id, 1 AS user_id, 'token1' AS session_token, '2024-12-31 23:59:59' AS expires_at, CURRENT_TIMESTAMP AS created_at
UNION ALL
SELECT 2, 2, 'token2', '2024-12-31 23:59:59', CURRENT_TIMESTAMP
UNION ALL
SELECT 3, 3, 'token3', '2024-12-31 23:59:59', CURRENT_TIMESTAMP
UNION ALL
SELECT 4, 4, 'token4', '2024-12-31 23:59:59', CURRENT_TIMESTAMP
UNION ALL
SELECT 5, 5, 'token5', '2024-12-31 23:59:59', CURRENT_TIMESTAMP;
