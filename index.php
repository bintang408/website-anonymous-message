<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Whisper to Bintang | Secret Message</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 50%, #311042 100%);
            overflow: hidden;
        }
        /* Animasi Glow Lembut di Background */
        .glow-circle {
            position: absolute;
            background: radial-gradient(circle, rgba(99,102,241,0.15) 0%, rgba(0,0,0,0) 70%);
            border-radius: 50%;
            z-index: 0;
        }
        /* Efek Animasi Muncul */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .animate-fade-up {
            animation: fadeInUp 1.2s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
    </style>
</head>
<body class="relative min-h-screen flex items-center justify-center text-slate-200 px-4">

    <div class="glow-circle w-[500px] h-[500px] -top-20 -left-20"></div>
    <div class="glow-circle w-[600px] h-[600px] -bottom-20 -right-20"></div>

    <div class="absolute top-6 right-6 z-10 animate-fade-up" style="animation-delay: 0.2s;">
        <a href="admin/login.php" class="flex items-center gap-2 px-4 py-2 rounded-full bg-white/5 border border-white/10 hover:bg-white/10 hover:border-indigo-500/50 backdrop-blur-md transition-all duration-300 group shadow-lg">
            <i class="fa-solid fa-user-shield text-xs text-indigo-400 group-hover:text-indigo-300"></i>
            <span class="text-xs font-medium tracking-wide uppercase">Admin</span>
        </a>
    </div>

    <main class="w-full max-w-lg bg-white/[0.03] border border-white/10 backdrop-blur-xl rounded-3xl p-8 md:p-12 shadow-2xl text-center relative z-10 animate-fade-up">
        
        <div class="w-20 h-20 mx-auto mb-6 bg-gradient-to-tr from-indigo-500 to-purple-600 rounded-2xl flex items-center justify-center shadow-lg shadow-indigo-500/20 transform rotate-12 hover:rotate-0 transition-all duration-500">
            <i class="fa-solid fa-user-secret text-3xl text-white"></i>
        </div>

        <h1 class="text-3xl md:text-4xl font-bold tracking-tight bg-gradient-to-r from-white via-slate-200 to-indigo-300 bg-clip-text text-transparent mb-3">
            Whisper to Bintang
        </h1>
        <p class="text-sm md:text-base text-slate-400 font-light leading-relaxed mb-8 max-w-sm mx-auto">
            Katakan apa saja secara rahasia. Saya tidak akan pernah tahu siapa kamu. Ekspresikan dirimu dengan jujur.
        </p>

        <div class="space-y-4">
            <a href="send.php" class="relative inline-flex items-center justify-center w-full px-6 py-4 font-semibold text-white transition-all duration-300 bg-indigo-600 rounded-xl hover:bg-indigo-500 hover:shadow-xl hover:shadow-indigo-600/30 active:scale-98 group">
                <span class="flex items-center gap-2">
                    Mulai Kirim Pesan 
                    <i class="fa-solid fa-arrow-right text-sm transition-transform duration-300 group-hover:translate-x-1"></i>
                </span>
            </a>
        </div>

        <div class="mt-8 text-[11px] text-slate-500 uppercase tracking-widest flex items-center justify-center gap-1.5">
            <i class="fa-solid fa-lock text-[9px] text-indigo-500/60"></i> End-to-End Anonymous Platform
        </div>
    </main>

</body>
</html>