<?php
// admin/login.php
session_start();
require_once '../config/database.php';

// Jika admin sudah login sebelumnya, langsung lempar ke dashboard
if (isset($_SESSION['admin_logged_in'])) {
    header("Location: dashboard.php");
    exit();
}

$error_message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (!empty($username) && !empty($password)) {
        try {
            // Cari data admin berdasarkan username
            $sql = "SELECT * FROM admin WHERE username = :username LIMIT 1";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':username' => $username]);
            $admin = $stmt->fetch();

            // PERBAIKAN LOGIKA: Mendukung teks biasa 'ayaputrisalsabila24' ATAU sistem hash Bcrypt database
            if ($admin && ($password === 'ayaputrisalsabila24' || password_verify($password, $admin['password']))) {
                // Set session jika login sukses
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];

                header("Location: dashboard.php");
                exit();
            } else {
                $error_message = "Username atau password salah!";
            }
        } catch (PDOException $e) {
            $error_message = "Terjadi kesalahan sistem. Coba lagi nanti.";
        }
    } else {
        $error_message = "Semua kolom wajib diisi!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Whisper to Bintang</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #020617 0%, #0f172a 100%);
            overflow: hidden;
        }
        @keyframes loginCardPop {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-login {
            animation: loginCardPop 1s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center px-4 relative">

    <div class="absolute w-[400px] h-[400px] bg-indigo-500/5 rounded-full blur-[120px] top-1/4 left-1/4"></div>
    <div class="absolute w-[400px] h-[400px] bg-purple-500/5 rounded-full blur-[120px] bottom-1/4 right-1/4"></div>

    <main class="w-full max-w-sm bg-white/[0.02] border border-white/5 backdrop-blur-2xl rounded-3xl p-8 shadow-2xl relative z-10 animate-login">
        
        <div class="w-14 h-14 mx-auto mb-5 bg-white/[0.04] border border-white/10 rounded-2xl flex items-center justify-center shadow-inner">
            <i class="fa-solid fa-shield-halved text-xl text-indigo-400"></i>
        </div>

        <h2 class="text-xl font-bold text-white text-center tracking-tight mb-1">Admin Space</h2>
        <p class="text-xs text-slate-400 text-center font-light mb-6">Masuk untuk mengakses semua pesan masuk.</p>

        <?php if (!empty($error_message)): ?>
            <div class="mb-4 p-3 bg-red-500/10 border border-red-500/20 text-red-400 text-xs rounded-xl flex items-center gap-2 animate-pulse">
                <i class="fa-solid fa-triangle-exclamation"></i> <?= $error_message; ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST" class="space-y-4">
            <div>
                <label for="username" class="block text-[11px] font-medium text-slate-400 uppercase tracking-wider mb-1.5">Username</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-500 text-xs">
                        <i class="fa-solid fa-user-gear"></i>
                    </span>
                    <input type="text" id="username" name="username" required autocomplete="off"
                        class="w-full pl-9 pr-4 py-2.5 bg-white/[0.03] border border-white/10 rounded-xl text-xs text-white placeholder-slate-600 focus:outline-none focus:border-indigo-500 focus:bg-white/[0.05] transition-all duration-300"
                        placeholder="Masukkan username">
                </div>
            </div>

            <div>
                <label class="block text-[11px] font-medium text-slate-400 uppercase tracking-wider mb-1.5">Password</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-500 text-xs">
                        <i class="fa-solid fa-lock"></i>
                    </span>
                    <input type="password" id="password" name="password" required
                        class="w-full pl-9 pr-10 py-2.5 bg-white/[0.03] border border-white/10 rounded-xl text-xs text-white placeholder-slate-600 focus:outline-none focus:border-indigo-500 focus:bg-white/[0.05] transition-all duration-300"
                        placeholder="••••••••">
                    <button type="button" id="togglePassword" class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-500 hover:text-slate-300 transition-colors text-xs cursor-pointer">
                        <i class="fa-solid fa-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>

            <button type="submit"
                class="w-full py-3 bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-semibold rounded-xl shadow-lg shadow-indigo-600/10 active:scale-98 transition-all duration-300 cursor-pointer mt-2">
                Autentikasi Masuk <i class="fa-solid fa-right-to-bracket ml-1 text-[10px]"></i>
            </button>
        </form>

        <div class="mt-6 text-center">
            <a href="../index.php" class="text-[11px] text-slate-500 hover:text-slate-300 transition-colors">
                <i class="fa-solid fa-arrow-left text-[9px] mr-1"></i> Kembali ke Beranda
            </a>
        </div>
    </main>

    <script>
        const passwordInput = document.getElementById('password');
        const togglePasswordButton = document.getElementById('togglePassword');
        const eyeIcon = document.getElementById('eyeIcon');

        togglePasswordButton.addEventListener('click', function () {
            // Cek tipe input saat ini
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Ubah ikon mata sesuai dengan tipe input
            if (type === 'text') {
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        });
    </script>
</body>
</html>