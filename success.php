<?php
// success.php
session_start(); // Aktifkan session untuk membaca pesan terakhir

$nama_pengirim = isset($_GET['name']) ? htmlspecialchars($_GET['name']) : 'Pengirim Misterius';

// Ambil data pesan dari session jika ada
$pesan_terakhir = isset($_SESSION['last_sent_message']) ? $_SESSION['last_sent_message'] : null;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Terkirim! | Whisper to Bintang</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 50%, #311042 100%);
        }
        .glow-circle {
            position: absolute;
            background: radial-gradient(circle, rgba(34, 197, 94, 0.1) 0%, rgba(0,0,0,0) 70%);
            border-radius: 50%;
            z-index: 0;
        }
        @keyframes successPop {
            0% { transform: scale(0) rotate(-45deg); opacity: 0; }
            70% { transform: scale(1.1) rotate(10deg); opacity: 0.9; }
            100% { transform: scale(1) rotate(0deg); opacity: 1; }
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-pop { animation: successPop 0.8s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards; }
        .animate-text { opacity: 0; animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.4s forwards; }
        .animate-button { opacity: 0; animation: fadeInUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) 0.6s forwards; }
        
        /* Utility unik untuk menyembunyikan/memunculkan modal dengan animasi */
        .modal-overlay { transition: opacity 0.3s ease; }
        .modal-content { transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1), opacity 0.3s ease; }
    </style>
</head>
<body class="relative min-h-screen flex items-center justify-center text-slate-200 px-4">

    <div class="glow-circle w-[500px] h-[500px] top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2"></div>

    <main class="w-full max-w-md bg-white/[0.02] border border-white/10 backdrop-blur-xl rounded-3xl p-8 md:p-10 shadow-2xl text-center relative z-10">
        
        <div class="w-20 h-20 mx-auto mb-6 bg-gradient-to-tr from-emerald-500 to-teal-600 rounded-full flex items-center justify-center shadow-lg shadow-emerald-500/20 animate-pop">
            <i class="fa-solid fa-check text-3xl text-white"></i>
        </div>

        <div class="animate-text">
            <h2 class="text-2xl font-bold text-white mb-3">Pesan Berhasil Dikirim!</h2>
            <p class="text-sm text-slate-300 font-light leading-relaxed mb-2">
                Terima kasih, <span class="font-semibold text-emerald-400"><?= $nama_pengirim; ?></span>! 
            </p>
            <p class="text-xs text-slate-400 max-w-xs mx-auto leading-relaxed mb-8">
                Bisikan rahasiamu sudah mendarat dengan aman tanpa meninggalkan jejak identitas aslimu.
            </p>
        </div>

        <div class="animate-button space-y-3">
            <?php if ($pesan_terakhir): ?>
                <button onclick="openModal()" class="w-full px-5 py-3.5 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-sm font-semibold text-white rounded-xl shadow-lg shadow-indigo-600/10 active:scale-98 transition-all duration-300 flex items-center justify-center gap-2 cursor-pointer">
                    <i class="fa-solid fa-eye text-xs"></i> Lihat Pesan yang Kamu Kirim
                </button>
            <?php endif; ?>

            <a href="index.php" class="inline-flex items-center justify-center w-full px-5 py-3.5 bg-white/5 border border-white/10 text-sm font-medium rounded-xl hover:bg-white/10 hover:text-white transition-all duration-300 group">
                <i class="fa-solid fa-house mr-2 text-xs text-slate-400 group-hover:text-white transition-colors"></i> 
                Kembali ke Beranda
            </a>
        </div>
    </main>

    <?php if ($pesan_terakhir): ?>
    <div id="messageModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 opacity-0 pointer-events-none modal-overlay bg-black/60 backdrop-blur-sm">
        <div class="w-full max-w-sm bg-slate-900 border border-white/10 rounded-2xl shadow-2xl p-6 opacity-0 scale-90 modal-content">
            <div class="flex items-center justify-between border-b border-white/5 pb-3 mb-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-indigo-400 flex items-center gap-1.5">
                    <i class="fa-solid fa-envelope"></i> Review Pesanmu
                </h3>
                <button onclick="closeModal()" class="text-slate-500 hover:text-white transition-colors cursor-pointer text-sm">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>
            
            <div class="space-y-3 text-left">
                <div class="text-[11px] text-slate-400 font-medium">
                    <span class="text-slate-500">Pesanmu:</span> <?= htmlspecialchars($pesan_terakhir['nama']); ?>
                </div>
                <div class="p-3.5 bg-white/[0.03] border border-white/5 rounded-xl text-xs text-slate-200 leading-relaxed max-h-40 overflow-y-auto break-words">
                    <?= nl2br(htmlspecialchars($pesan_terakhir['pesan'])); ?>
                </div>
                <div class="text-[10px] text-slate-500 text-right font-light">
                    Sent: <?= $pesan_terakhir['waktu']; ?>
                </div>
            </div>

            <div class="mt-5 pt-3 border-t border-white/5 flex flex-col gap-3">
                <p class="text-[10px] text-amber-400/80 font-light leading-normal text-left">
                    <i class="fa-solid fa-circle-info text-[9px]"></i> Kamu tidak dapat mengedit pesan ini. Riwayat ini akan hilang otomatis jika kamu menutup tab browser ini.
                </p>
                <button onclick="closeModal()" class="w-full py-2 bg-white/5 hover:bg-white/10 text-xs font-medium rounded-lg text-white transition-colors cursor-pointer">
                    Tutup Pratinjau
                </button>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <script>
        const modal = document.getElementById('messageModal');
        const modalContent = document.querySelector('.modal-content');

        function openModal() {
            if(!modal) return;
            modal.classList.remove('pointer-events-none', 'opacity-0');
            modal.classList.add('opacity-100');
            modalContent.classList.remove('opacity-0', 'scale-90');
            modalContent.classList.add('opacity-100', 'scale-100');
        }

        function closeModal() {
            if(!modal) return;
            modal.classList.add('pointer-events-none', 'opacity-100');
            modal.classList.remove('opacity-100');
            modal.classList.add('opacity-0');
            modalContent.classList.remove('opacity-100', 'scale-100');
            modalContent.classList.add('opacity-0', 'scale-90');
        }

        // Menutup modal jika user klik area luar kotak hitam
        if(modal) {
            modal.addEventListener('click', function(e) {
                if(e.target === modal) closeModal();
            });
        }
    </script>
</body>
</html>