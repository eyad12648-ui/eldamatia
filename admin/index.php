<?php
session_start();

// التحقق من تسجيل الدخول
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

require_once '../config.php';

// معالجة تغيير حالة الموقع
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_status'])) {
    $current_status = $_POST['current_status'];
    $new_status = ($current_status === 'active') ? 'disabled' : 'active';
    $stmt = $pdo->prepare("UPDATE site_settings SET setting_value = ? WHERE setting_key = 'site_status'");
    $stmt->execute([$new_status]);
    header("Location: index.php");
    exit;
}

// جلب حالة الموقع الحالية
$stmt = $pdo->prepare("SELECT setting_value FROM site_settings WHERE setting_key = 'site_status'");
$stmt->execute();
$site_status = $stmt->fetchColumn() ?: 'active';

// جلب بعض الإحصائيات السريعة (عدد المشتركين كمثال)
$subscribers_count = 0;
try {
    $stmt = $pdo->query("SELECT COUNT(*) FROM subscribers");
    $subscribers_count = $stmt->fetchColumn();
} catch (Exception $e) {
    // تجاهل الخطأ في حال عدم وجود الجدول بعد
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم - الرئيسية</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;700;900&display=swap" rel="stylesheet">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --accent-purple: #a855f7;
            --accent-blue: #3b82f6;
        }

        body {
            font-family: 'Cairo', sans-serif;
            background-color: #030303;
            color: #ffffff;
            min-height: 100 screen;
            overflow-x: hidden;
        }

        /* Animated Background */
        .bg-animate {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background: radial-gradient(circle at center, #111 0%, #000 100%);
        }

        .orb {
            position: absolute;
            width: 600px;
            height: 600px;
            border-radius: 50%;
            filter: blur(120px);
            opacity: 0.12;
            z-index: -1;
            animation: move 30s infinite alternate;
        }

        @keyframes move {
            from { transform: translate(-10%, -10%); }
            to { transform: translate(30%, 20%); }
        }

        /* Glassmorphism Components */
        .glass-nav {
            background: rgba(255, 255, 255, 0.02);
            backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 24px;
            transition: all 0.3s ease;
        }

        .glass-card:hover {
            border-color: rgba(168, 85, 247, 0.3);
            background: rgba(255, 255, 255, 0.05);
            transform: translateY(-5px);
        }

        .gradient-text {
            background: linear-gradient(135deg, #fff 0%, #a855f7 50%, #3b82f6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .btn-logout {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: #ef4444;
            transition: all 0.3s ease;
        }

        .btn-logout:hover {
            background: rgba(239, 68, 68, 0.2);
            transform: scale(1.05);
        }

        .stat-icon {
            background: linear-gradient(135deg, rgba(168, 85, 247, 0.1), rgba(59, 130, 246, 0.1));
            border: 1px solid rgba(168, 85, 247, 0.2);
        }

        /* Animations */
        .fade-in {
            animation: fadeIn 0.8s ease-out forwards;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="pb-12">

    <!-- Background Animation -->
    <div class="bg-animate">
        <div class="orb bg-purple-600 top-[-200px] left-[-100px]"></div>
        <div class="orb bg-blue-600 bottom-[-200px] right-[-100px]" style="animation-delay: -10s;"></div>
    </div>

    <!-- Navigation -->
    <nav class="glass-nav sticky top-0 z-50 mb-12">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 glass-card flex items-center justify-center border-white/10">
                    <svg viewBox="0 0 24 24" class="w-6 h-6" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2L2 7L12 12L22 7L12 2Z" fill="url(#navGrad)" />
                        <defs>
                            <linearGradient id="navGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" style="stop-color:#a855f7;" />
                                <stop offset="100%" style="stop-color:#3b82f6;" />
                            </linearGradient>
                        </defs>
                    </svg>
                </div>
                <h1 class="text-xl font-black gradient-text">لوحة التحكم</h1>
            </div>

            <div class="flex items-center gap-6">
                <span class="text-gray-400 text-sm hidden md:block">مرحباً، <span class="text-white font-bold"><?php echo htmlspecialchars($_SESSION['username']); ?></span></span>
                <a href="logout.php" class="btn-logout px-5 py-2 rounded-xl text-sm font-bold">تسجيل الخروج</a>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-6 fade-in">
        
        <!-- Header Section -->
        <div class="mb-12">
            <h2 class="text-3xl font-black mb-2">إحصائيات المنصة</h2>
            <p class="text-gray-400">نظرة عامة على أداء موقع "قادم قريباً"</p>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            
            <!-- Stat Card 1 -->
            <div class="glass-card p-8 relative overflow-hidden">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <p class="text-gray-400 text-sm mb-1">إجمالي المشتركين</p>
                        <h3 class="text-4xl font-black"><?php echo $subscribers_count; ?></h3>
                    </div>
                    <div class="w-12 h-12 stat-icon rounded-2xl flex items-center justify-center">
                        <svg class="w-6 h-6 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </div>
                </div>
                <div class="flex items-center text-xs text-green-400 gap-1">
                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M12 7a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0V8.414l-4.293 4.293a1 1 0 01-1.414 0L8 11.414l-4.293 4.293a1 1 0 01-1.414-1.414l5-5a1 1 0 011.414 0L11 10.586 14.586 7H12z" clip-rule="evenodd"></path>
                    </svg>
                    <span>+12% زيادة هذا الأسبوع</span>
                </div>
            </div>

            <!-- Stat Card 2 -->
            <div class="glass-card p-8">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <p class="text-gray-400 text-sm mb-1">حالة الموقع</p>
                        <h3 class="text-4xl font-black <?php echo ($site_status === 'active') ? 'text-green-400' : 'text-red-400'; ?>">
                            <?php echo ($site_status === 'active') ? 'نشط' : 'معطل'; ?>
                        </h3>
                    </div>
                    <div class="w-12 h-12 stat-icon rounded-2xl flex items-center justify-center">
                        <?php if ($site_status === 'active'): ?>
                            <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        <?php else: ?>
                            <svg class="w-6 h-6 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        <?php endif; ?>
                    </div>
                </div>
                <form method="POST">
                    <input type="hidden" name="current_status" value="<?php echo $site_status; ?>">
                    <button type="submit" name="toggle_status" 
                        class="w-full py-2 rounded-xl text-sm font-bold transition-all border <?php echo ($site_status === 'active') ? 'bg-red-500/10 border-red-500/20 text-red-400 hover:bg-red-500/20' : 'bg-green-500/10 border-green-500/20 text-green-400 hover:bg-green-500/20'; ?>">
                        <?php echo ($site_status === 'active') ? 'تعطيل الموقع' : 'تفعيل الموقع'; ?>
                    </button>
                </form>
            </div>

        </div>

        <!-- Recent Activity Section -->
        <div class="mt-12">
            <div class="glass-card p-8">
                <h4 class="text-xl font-bold mb-6 flex items-center gap-2">
                    <span class="w-2 h-2 bg-purple-500 rounded-full"></span>
                    أحدث المشتركين
                </h4>
                <div class="space-y-4">
                    <p class="text-gray-500 text-sm italic">سيتم عرض قائمة المشتركين هنا قريباً...</p>
                </div>
            </div>
        </div>

    </main>

    <script>
        // يمكن إضافة أكواد JavaScript إضافية هنا لاحقاً
    </script>
</body>
</html>
