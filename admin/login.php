<?php
session_start();
require_once '../config.php';

// التحقق إذا كان المستخدم مسجل دخوله بالفعل
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: index.php");
    exit;
}

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!empty($username) && !empty($password)) {
        try {
            $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
            $stmt->execute([$username]);
            $admin = $stmt->fetch();

            if ($admin && password_verify($password, $admin['password'])) {
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['username'] = $admin['username'];
                header("Location: index.php");
                exit;
            } else {
                $error = "بيانات الدخول غير صحيحة!";
            }
        } catch (Exception $e) {
            $error = "حدث خطأ في الاتصال بقاعدة البيانات.";
        }
    } else {
        $error = "يرجى ملء جميع الحقول.";
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول - لوحة التحكم</title>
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
            overflow: hidden;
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
            width: 500px;
            height: 500px;
            border-radius: 50%;
            filter: blur(100px);
            opacity: 0.15;
            z-index: -1;
            animation: move 25s infinite alternate;
        }

        @keyframes move {
            from { transform: translate(-10%, -10%) scale(1); }
            to { transform: translate(20%, 20%) scale(1.2); }
        }

        /* Glassmorphism */
        .glass-card {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 32px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .input-glass {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }

        .input-glass:focus {
            background: rgba(255, 255, 255, 0.08);
            border-color: var(--accent-purple);
            box-shadow: 0 0 15px rgba(168, 85, 247, 0.2);
        }

        .gradient-text {
            background: linear-gradient(135deg, #fff 0%, #a855f7 50%, #3b82f6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .btn-gradient {
            background: linear-gradient(to right, #a855f7, #3b82f6);
            transition: all 0.3s ease;
        }

        .btn-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(168, 85, 247, 0.3);
            filter: brightness(1.1);
        }

        /* Animations */
        .fade-in {
            animation: fadeIn 0.8s ease-out forwards;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .floating {
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen p-6">

    <div class="bg-animate">
        <div class="orb bg-purple-600 top-[-150px] right-[-150px]"></div>
        <div class="orb bg-blue-600 bottom-[-150px] left-[-150px]" style="animation-delay: -5s;"></div>
    </div>

    <div class="max-w-md w-full glass-card p-10 fade-in relative overflow-hidden">
        <!-- Decoration light -->
        <div class="absolute -top-24 -left-24 w-48 h-48 bg-purple-500/20 rounded-full blur-3xl"></div>
        
        <div class="relative z-10">
            <!-- Logo / Icon -->
            <div class="flex justify-center mb-8">
                <div class="w-20 h-20 glass-card flex items-center justify-center floating shadow-lg border-white/10">
                    <svg viewBox="0 0 24 24" class="w-10 h-10" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2L2 7L12 12L22 7L12 2Z" fill="url(#logoGrad)" />
                        <path d="M2 17L12 22L22 17" stroke="url(#logoGrad)" stroke-width="2" fill="none" />
                        <path d="M2 12L12 17L22 12" stroke="url(#logoGrad)" stroke-width="2" fill="none" />
                        <defs>
                            <linearGradient id="logoGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                                <stop offset="0%" style="stop-color:#a855f7;" />
                                <stop offset="100%" style="stop-color:#3b82f6;" />
                            </linearGradient>
                        </defs>
                    </svg>
                </div>
            </div>

            <h1 class="text-3xl font-black text-center mb-2 gradient-text">لوحة التحكم</h1>
            <p class="text-gray-400 text-center mb-8 text-sm">مرحباً بك مجدداً، يرجى تسجيل الدخول</p>

            <?php if ($error): ?>
                <div class="bg-red-500/10 border border-red-500/20 text-red-400 px-4 py-3 rounded-xl mb-6 text-sm text-center animate-pulse">
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-6">
                <div>
                    <label class="block text-gray-400 text-sm mb-2 mr-1">اسم المستخدم</label>
                    <input type="text" name="username" required
                        class="w-full input-glass px-6 py-4 rounded-2xl text-white focus:outline-none placeholder-gray-600" 
                        placeholder="أدخل اسم المستخدم">
                </div>

                <div>
                    <label class="block text-gray-400 text-sm mb-2 mr-1">كلمة المرور</label>
                    <input type="password" name="password" required
                        class="w-full input-glass px-6 py-4 rounded-2xl text-white focus:outline-none placeholder-gray-600" 
                        placeholder="••••••••">
                </div>

                <div class="pt-2">
                    <button type="submit" 
                        class="w-full btn-gradient py-4 rounded-2xl font-bold text-white shadow-lg shadow-purple-500/20">
                        تسجيل الدخول
                    </button>
                </div>
            </form>

            <div class="mt-8 text-center">
                <a href="../index.php" class="text-gray-500 hover:text-white transition-colors text-sm">
                    &larr; العودة للموقع
                </a>
            </div>
        </div>
    </div>

</body>
</html>
