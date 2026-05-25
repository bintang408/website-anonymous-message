<?php
// admin/dashboard.php
session_start();
require_once '../config/database.php';

// Proteksi Halaman: Jika belum login, tendang kembali ke halaman login
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}

try {
    // Ambil semua pesan, urutkan dari yang paling baru masuk (DESC)
    $sql = "SELECT * FROM pesan ORDER BY id DESC";
    $stmt = $pdo->query($sql);
    $semua_pesan = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Gagal mengambil data pesan: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Whisper to Bintang</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #020617 0%, #0f172a 100%);
        }
        @keyframes containerFadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-dashboard {
            animation: containerFadeUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        /* Transisi halus untuk animasi modal pop-up */
        .modal-overlay { transition: opacity 0.3s ease; }
        .modal-content { transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1), opacity 0.3s ease; }
    </style>
</head>
<body class="min-h-screen text-slate-200 pb-12">

    <nav class="w-full bg-white/[0.02] border-b border-white/5 backdrop-blur-md sticky top-0 z-30">
        <div class="max-w-6xl mx-auto px-4 h-16 flex items-center justify-between">
            <div class="flex items-center gap-2.5">
                <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center shadow-md shadow-indigo-600/20">
                    <i class="fa-solid fa-user-gear text-xs text-white"></i>
                </div>
                <span class="text-sm font-bold tracking-tight text-white">Bintang Dashboard</span>
            </div>
            
            <a href="logout.php" class="px-3.5 py-1.5 rounded-xl bg-red-500/10 border border-red-500/20 text-xs text-red-400 font-medium hover:bg-red-500/20 transition-all duration-300 flex items-center gap-1.5">
                <i class="fa-solid fa-power-off text-[10px]"></i> Keluar
            </a>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto px-4 mt-8 animate-dashboard">
        <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-white tracking-tight">Kotak Pesan Rahasia</h1>
                <p class="text-xs text-slate-400">Total pesan masuk saat ini: <span class="font-semibold text-indigo-400"><?= count($semua_pesan); ?></span> pesan.</p>
                <p class="text-[10px] text-amber-400/70 mt-1"><i class="fa-solid fa-circle-info"></i> Klik pada kartu pesan mana saja untuk memperbesar tampilan.</p>
            </div>
        </div>

        <?php if (count($semua_pesan) === 0): ?>
            <div class="w-full py-16 bg-white/[0.01] border border-white/5 rounded-3xl text-center">
                <div class="w-12 h-12 bg-white/[0.03] border border-white/5 rounded-2xl flex items-center justify-center mx-auto mb-4 text-slate-500">
                    <i class="fa-regular fa-envelope-open text-lg"></i>
                </div>
                <h3 class="text-sm font-semibold text-slate-300">Belum ada pesan masuk</h3>
                <p class="text-xs text-slate-500 mt-1 max-w-xs mx-auto">Bagikan link website anonymous kamu ke media sosial agar orang-orang mulai mengirim pesan.</p>
            </div>
        <?php else: ?>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <?php foreach ($semua_pesan as $pesan): ?>
                    <div onclick="showDetailMessage(<?= htmlspecialchars(json_encode($pesan)); ?>)" 
                         class="bg-white/[0.02] border border-white/5 hover:border-indigo-500/30 rounded-2xl p-5 shadow-lg transition-all duration-300 flex flex-col justify-between group hover:-translate-y-1 cursor-pointer hover:bg-white/[0.04]">
                        <div>
                            <div class="flex items-start justify-between gap-2 mb-3">
                                <span class="text-xs font-semibold px-2.5 py-1 bg-indigo-500/10 border border-indigo-500/10 text-indigo-300 rounded-md max-w-[180px] truncate">
                                    <i class="fa-solid fa-mask text-[10px] mr-1"></i> <?= htmlspecialchars($pesan['nama_pengirim']); ?>
                                </span>
                                <div class="w-6 h-6 rounded-full bg-white/[0.03] flex items-center justify-center text-[10px] text-slate-600 group-hover:text-indigo-400 transition-colors">
                                    <i class="fa-solid fa-expand text-[9px]"></i>
                                </div>
                            </div>
                            <p class="text-xs text-slate-300 leading-relaxed font-light line-clamp-4 break-words">
                                <?= nl2br(htmlspecialchars($pesan['isi_pesan'])); ?>
                            </p>
                        </div>

                        <div class="mt-5 pt-3 border-t border-white/5 flex items-center justify-between text-[10px] text-slate-500">
                            <span class="flex items-center gap-1">
                                <i class="fa-regular fa-calendar text-[9px]"></i> <?= $pesan['hari'] . ', ' . date('d M Y', strtotime($pesan['tanggal'])); ?>
                            </span>
                            <span class="flex items-center gap-1 font-medium text-slate-400 bg-white/[0.03] px-1.5 py-0.5 rounded">
                                <i class="fa-regular fa-clock text-[9px]"></i> <?= date('H:i', strtotime($pesan['jam'])); ?> WIB
                            </span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

        <?php endif; ?>
    </main>

    <div id="detailModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 opacity-0 pointer-events-none modal-overlay bg-black/80 backdrop-blur-md">
        <div class="w-full max-w-lg bg-slate-900/90 border border-white/10 rounded-3xl shadow-2xl p-6 md:p-8 opacity-0 scale-90 modal-content relative">
            
            <div class="flex items-center justify-between border-b border-white/10 pb-4 mb-5">
                <div class="flex items-center gap-2">
                    <span id="modalSender" class="text-xs font-bold tracking-wide px-3 py-1.5 bg-indigo-500/20 border border-indigo-500/30 text-indigo-300 rounded-lg">
                        </span>
                </div>
                <button onclick="closeDetailModal()" class="w-8 h-8 rounded-full bg-white/5 hover:bg-white/10 text-slate-400 hover:text-white transition-all duration-200 flex items-center justify-center cursor-pointer">
                    <i class="fa-solid fa-xmark text-sm"></i>
                </button>
            </div>
            
            <div class="space-y-4 text-left">
                <div id="modalBody" class="p-5 bg-white/[0.02] border border-white/5 rounded-2xl text-sm text-slate-200 leading-relaxed max-h-96 overflow-y-auto break-words font-light">
                    </div>
            </div>

            <div class="mt-6 pt-4 border-t border-white/10 flex items-center justify-between text-xs text-slate-400">
                <span id="modalDate" class="flex items-center gap-1.5 font-light">
                    </span>
                <span id="modalTime" class="flex items-center gap-1.5 font-semibold text-indigo-400 bg-indigo-500/5 px-2.5 py-1 rounded-md">
                    </span>
            </div>
        </div>
    </div>

    <script>
        const detailModal = document.getElementById('detailModal');
        const modalContent = document.querySelector('.modal-content');
        
        const modalSender = document.getElementById('modalSender');
        const modalBody = document.getElementById('modalBody');
        const modalDate = document.getElementById('modalDate');
        const modalTime = document.getElementById('modalTime');

        // Fungsi Membuka Modal dan Mengisi Data Secara Dinamis
        function showDetailMessage(dataPesan) {
            // Isi komponen teks di dalam modal sesuai data kartu yang diklik
            modalSender.innerHTML = `<i class="fa-solid fa-mask mr-1.5"></i> ${dataPesan.nama_pengirim}`;
            
            // Mengubah baris baru (\n) menjadi tag <br> agar format paragraf rapi
            modalBody.innerHTML = dataPesan.isi_pesan.replace(/\n/g, "<br>");
            
            // Format Tanggal
            const dateObj = new Date(dataPesan.tanggal);
            const opsiTanggal = { day: 'numeric', month: 'short', year: 'numeric' };
            const tanggalFormatted = dateObj.toLocaleDateString('id-ID', opsiTanggal);
            
            modalDate.innerHTML = `<i class="fa-regular fa-calendar-check text-indigo-400"></i> ${dataPesan.hari}, ${tanggalFormatted}`;
            modalTime.innerHTML = `<i class="fa-regular fa-clock text-[11px]"></i> ${dataPesan.jam.substring(0, 5)} WIB`;

            // Eksekusi Animasi Membuka (Fade-in & Scale-up)
            detailModal.classList.remove('pointer-events-none', 'opacity-0');
            detailModal.classList.add('opacity-100');
            
            modalContent.classList.remove('opacity-0', 'scale-90');
            modalContent.classList.add('opacity-100', 'scale-100');
        }

        // Fungsi Menutup Modal
        function closeDetailModal() {
            detailModal.classList.add('pointer-events-none');
            detailModal.classList.remove('opacity-100');
            detailModal.classList.add('opacity-0');
            
            modalContent.classList.remove('opacity-100', 'scale-100');
            modalContent.classList.add('opacity-0', 'scale-90');
        }

        // Menutup modal otomatis jika area hitam di luar card diklik
        detailModal.addEventListener('click', function(e) {
            if (e.target === detailModal) {
                closeDetailModal();
            }
        });

        // Menutup modal dengan menekan tombol Escape (ESC) pada keyboard
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeDetailModal();
            }
        });
    </script>
</body>
</html>