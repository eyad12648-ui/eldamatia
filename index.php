<?php
/**
 * صفحة قادم قريباً - تصميم عصري احترافي
 * PHP + MySQL + Tailwind CSS + Framer Motion Style
 */

// استدعاء ملف الإعدادات الموصول بقاعدة البيانات
require_once 'config.php';

try {
    if (isset($pdo) && $pdo !== null) {
        // جلب الإعدادات من قاعدة البيانات
        $stmt = $pdo->query("SELECT setting_key, setting_value FROM site_settings");
        $settings = [];
        while ($row = $stmt->fetch()) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }
    } else {
        throw new Exception("Database connection failed");
    }
} catch (Exception $e) {
    // في حال عدم وجود اتصال، نستخدم قيم افتراضية لضمان عمل الصفحة
    $settings = [
        'main_title' => 'نحن نبتكر شيئاً مذهلاً',
        'short_description' => 'استعد لتجربة فريدة من نوعها. منصتنا الجديدة ستغير الطريقة التي تتعامل بها مع التكنولوجيا.',
        'countdown_target' => '2024-12-31 23:59:59',
        'footer_text' => 'جميع الحقوق محفوظة © ' . date('Y'),
        'site_status' => 'active'
    ];
}

// التحقق من حالة الموقع
if (isset($settings['site_status']) && $settings['site_status'] === 'disabled') {
    die("<!DOCTYPE html><html lang='ar' dir='rtl'><head><meta charset='UTF-8'><title>الموقع مغلق</title><link href='https://fonts.googleapis.com/css2?family=Cairo&display=swap' rel='stylesheet'><style>body{background:#030303;color:white;font-family:Cairo,sans-serif;display:flex;justify-content:center;align-items:center;height:100vh;margin:0;overflow:hidden;}.container{text-align:center;padding:2rem;background:rgba(255,255,255,0.03);backdrop-filter:blur(10px);border:1px solid rgba(255,255,255,0.1);border-radius:24px;max-width:500px;}</style></head><body><div class='container'><h1>الموقع مغلق حالياً</h1><p>نحن نقوم ببعض أعمال الصيانة والتحسينات، سنعود إليكم في أقرب وقت ممكن.</p></div></body></html>");
}

// معالجة اشتراك البريد الإلكتروني
$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email']) && isset($pdo) && $pdo !== null) {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO subscribers (email) VALUES (?)");
            $stmt->execute([$email]);
            $message = "success";
        } catch (Exception $e) {
            $message = "exists"; // البريد مسجل مسبقاً
        }
    } else {
        $message = "invalid";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($settings['main_title']); ?></title>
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
            width: 400px;
            height: 400px;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.15;
            z-index: -1;
            animation: move 20s infinite alternate;
        }

        @keyframes move {
            from { transform: translate(-10%, -10%); }
            to { transform: translate(20%, 20%); }
        }

        /* Glassmorphism */
        .glass-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 24px;
        }

        .gradient-text {
            background: linear-gradient(135deg, #fff 0%, #a855f7 50%, #3b82f6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Timer Styles */
        .timer-unit {
            background: rgba(255, 255, 255, 0.05);
            padding: 1.5rem;
            border-radius: 16px;
            min-width: 100px;
            border: 1px solid rgba(255, 255, 255, 0.08);
            transition: all 0.3s ease;
        }

        .timer-unit:hover {
            transform: translateY(-5px);
            border-color: var(--accent-purple);
            box-shadow: 0 10px 20px rgba(168, 85, 247, 0.1);
        }

        .timer-value {
            font-size: 2.5rem;
            font-weight: 900;
            line-height: 1;
        }

        /* Animations */
        .fade-in-up {
            animation: fadeInUp 1s ease-out forwards;
            opacity: 0;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .floating {
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
    </style>
</head>
<body class="flex flex-col min-h-screen items-center justify-center p-4">

    <div class="bg-animate">
        <div class="orb bg-purple-600 top-[-100px] right-[-100px]"></div>
        <div class="orb bg-blue-600 bottom-[-100px] left-[-100px]"></div>
    </div>

    <main class="max-w-4xl w-full z-10 text-center">
        
        <!-- Logo -->
        <header class="mb-12 fade-in-up" style="animation-delay: 0.2s;">
            <div class="inline-flex items-center justify-center w-20 h-20 glass-card p-4 floating">
                <svg viewBox="0 0 24 24" class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 2L2 7L12 12L22 7L12 2Z" fill="url(#logoGrad)" />
                    <defs>
                        <linearGradient id="logoGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                            <stop offset="0%" style="stop-color:#a855f7;" />
                            <stop offset="100%" style="stop-color:#3b82f6;" />
                        </linearGradient>
                    </defs>
                </svg>
            </div>
        </header>

        <!-- Content -->
        <section class="fade-in-up" style="animation-delay: 0.4s;">
            <h1 class="text-5xl md:text-7xl font-black mb-6 gradient-text tracking-tight">
                <?php echo htmlspecialchars($settings['main_title']); ?>
            </h1>
            <p class="text-gray-400 text-lg md:text-xl max-w-2xl mx-auto leading-relaxed mb-12">
                <?php echo htmlspecialchars($settings['short_description']); ?>
            </p>
        </section>

        <!-- Timer -->
        <div id="timer" class="flex flex-wrap justify-center gap-4 md:gap-8 mb-16 fade-in-up" style="animation-delay: 0.6s;">
            <div class="timer-unit">
                <span class="timer-value block" id="days">00</span>
                <span class="text-xs text-gray-500 uppercase tracking-widest">أيام</span>
            </div>
            <div class="timer-unit">
                <span class="timer-value block" id="hours">00</span>
                <span class="text-xs text-gray-500 uppercase tracking-widest">ساعات</span>
            </div>
            <div class="timer-unit">
                <span class="timer-value block" id="minutes">00</span>
                <span class="text-xs text-gray-500 uppercase tracking-widest">دقائق</span>
            </div>
            <div class="timer-unit">
                <span class="timer-value block" id="seconds">00</span>
                <span class="text-xs text-gray-500 uppercase tracking-widest">ثواني</span>
            </div>
        </div>

        <!-- Form -->
        <div class="max-w-md mx-auto fade-in-up" style="animation-delay: 0.8s;">
            <form method="POST" class="relative">
                <input type="email" name="email" required
                    class="w-full bg-white/5 border border-white/10 px-6 py-4 rounded-full text-white focus:outline-none focus:border-purple-500 transition-all" 
                    placeholder="بريدك الإلكتروني...">
                
                <button type="submit" 
                    class="absolute left-2 top-2 bottom-2 px-8 rounded-full font-bold text-white bg-gradient-to-r from-purple-600 to-blue-600 hover:scale-105 transition-transform">
                    اشترك
                </button>
            </form>

            <?php if($message === "success"): ?>
                <p class="mt-4 text-green-400">تم الاشتراك بنجاح!</p>
            <?php elseif($message === "exists"): ?>
                <p class="mt-4 text-yellow-400">أنت مشترك بالفعل.</p>
            <?php endif; ?>
        </div>
    </main>

    <footer class="mt-auto py-8 text-gray-500 text-sm fade-in-up" style="animation-delay: 1s;">
        <p><?php echo htmlspecialchars($settings['footer_text']); ?></p>
    </footer>

    <script>
        const targetDate = new Date("<?php echo $settings['countdown_target']; ?>").getTime();

        function updateTimer() {
            const now = new Date().getTime();
            const distance = targetDate - now;

            if (distance < 0) {
                document.getElementById("timer").innerHTML = "<div class='text-xl gradient-text'>مرحباً بكم، لقد تم الإطلاق!</div>";
                return;
            }

            document.getElementById("days").innerText = Math.floor(distance / (1000 * 60 * 60 * 24)).toString().padStart(2, '0');
            document.getElementById("hours").innerText = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60)).toString().padStart(2, '0');
            document.getElementById("minutes").innerText = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60)).toString().padStart(2, '0');
            document.getElementById("seconds").innerText = Math.floor((distance % (1000 * 60)) / 1000).toString().padStart(2, '0');
        }

        setInterval(updateTimer, 1000);
        updateTimer();
    </script>
</body>
</html>