<?php
// send.php
session_start(); // Tambahkan ini di baris paling atas untuk mengaktifkan session
require_once 'config/database.php';

$pesan_error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $isi_pesan = trim($_POST['isi_pesan']);
    $nama_pengirim = trim($_POST['nama_pengirim']);
    if (empty($nama_pengirim)) {
        $nama_pengirim = "Pengirim Misterius";
    }

    if (!empty($isi_pesan)) {
        try {
            date_default_timezone_set('Asia/Jakarta');
            $daftar_hari = [
                'Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa',
                'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'
            ];
            
            $hari_inggris = date('l');
            $hari = $daftar_hari[$hari_inggris];
            $tanggal = date('Y-m-d');
            $jam = date('H:i:s');

            $sql = "INSERT INTO pesan (nama_pengirim, isi_pesan, hari, tanggal, jam) VALUES (:nama, :pesan, :hari, :tanggal, :jam)";
            $stmt = $pdo->prepare($sql);
            
            $stmt->execute([
                ':nama' => $nama_pengirim,
                ':pesan' => $isi_pesan,
                ':hari' => $hari,
                ':tanggal' => $tanggal,
                ':jam' => $jam
            ]);

            // Ambil ID pesan yang baru saja disimpan
            $last_id = $pdo->lastInsertId();
            
            // Simpan data pesan terakhir ke dalam session browser pengirim
            $_SESSION['last_sent_message'] = [
                'id' => $last_id,
                'nama' => $nama_pengirim,
                'pesan' => $isi_pesan,
                'waktu' => "$hari, " . date('d M Y', strtotime($tanggal)) . " | " . date('H:i', strtotime($jam)) . " WIB"
            ];

            header("Location: success.php?name=" . urlencode($nama_pengirim));
            exit();

        } catch (PDOException $e) {
            $pesan_error = "Waduh, gagal mengirim pesan. Coba lagi ya!";
        }
    } else {
        $pesan_error = "Pesan rahasia tidak boleh kosong!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kirim Pesan Rahasia ke Bintang</title>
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
            background: radial-gradient(circle, rgba(147, 51, 234, 0.1) 0%, rgba(0,0,0,0) 70%);
            border-radius: 50%;
            z-index: 0;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.95); }
            to { opacity: 1; transform: scale(1); }
        }
        .animate-card {
            animation: fadeIn 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
    </style>
</head>
<body class="relative min-h-screen flex items-center justify-center text-slate-200 px-4 py-12">

    <div class="glow-circle w-[500px] h-[500px] top-10 right-10"></div>
    <div class="glow-circle w-[500px] h-[500px] bottom-10 left-10"></div>

    <main class="w-full max-w-md bg-white/[0.02] border border-white/10 backdrop-blur-xl rounded-3xl p-6 md:p-8 shadow-2xl relative z-10 animate-card">
        
        <a href="index.php" class="inline-flex items-center gap-2 text-xs text-slate-400 hover:text-white transition-colors duration-200 mb-6 group">
            <i class="fa-solid fa-arrow-left transition-transform duration-200 group-hover:-translate-x-1"></i> Kembali
        </a>

        <div class="mb-6">
            <h2 class="text-xl font-bold text-white flex items-center gap-2">
                <i class="fa-solid fa-paper-plane text-indigo-400 text-sm"></i> Kirim ke Bintang
            </h2>
            <p class="text-xs text-slate-400 mt-1">Identitasmu dijamin 100% aman dan rahasia.</p>
        </div>

        <?php if (!empty($pesan_error)): ?>
            <div class="mb-4 p-3 bg-red-500/10 border border-red-500/20 text-red-400 text-xs rounded-xl flex items-center gap-2">
                <i class="fa-solid fa-circle-exclamation"></i> <?= $pesan_error; ?>
            </div>
        <?php endif; ?>

        <form action="" method="POST" class="space-y-5">
            <div>
                <label for="nama_pengirim" class="block text-xs font-medium text-slate-300 mb-2">Nama Pengirim</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-500 text-xs">
                        <i class="fa-solid fa-user"></i>
                    </span>
                    <input type="text" id="nama_pengirim" name="nama_pengirim" maxlength="50"
                        class="w-full pl-10 pr-4 py-3 bg-white/[0.03] border border-white/10 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:bg-white/[0.06] transition-all duration-300" 
                        placeholder="Nama kamu / Samarkan" required>
                </div>
            </div>

            <div>
                <label for="isi_pesan" class="block text-xs font-medium text-slate-300 mb-2">Pesan Rahasiamu</label>
                <div class="relative">
                    <textarea id="isi_pesan" name="isi_pesan" rows="5" required maxlength="1000"
                        class="w-full p-4 bg-white/[0.03] border border-white/10 rounded-xl text-sm text-white placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:bg-white/[0.06] transition-all duration-300 resize-none" 
                        placeholder="Tulis pesan jujurmu di sini..."></textarea>
                </div>
            </div>

            <div class="p-3 bg-indigo-500/5 border border-indigo-500/10 rounded-xl flex items-center justify-between text-xs text-indigo-300">
                <span class="flex items-center gap-1.5 font-light">
                    <i class="fa-regular fa-calendar"></i> Waktu Sekarang:
                </span>
                <span id="live-clock" class="font-medium tracking-wide">Memuat waktu...</span>
            </div>

            <button type="submit" 
                class="w-full py-3.5 bg-gradient-to-r from-indigo-600 to-purple-600 text-white text-sm font-semibold rounded-xl hover:from-indigo-500 hover:to-purple-500 hover:shadow-lg hover:shadow-indigo-600/20 active:scale-98 transition-all duration-300 cursor-pointer">
                Kirim Bisikan <i class="fa-solid fa-paper-plane ml-1.5 text-xs"></i>
            </button>
        </form>
    </main>

    <script>
        function updateClock() {
            const now = new Date();
            const opsiHari = { weekday: 'long' };
            const opsiTanggal = { day: 'numeric', month: 'long', year: 'numeric' };
            
            const namaHari = now.toLocaleDateString('id-ID', opsiHari);
            const tanggalLengkap = now.toLocaleDateString('id-ID', opsiTanggal);
            
            const jam = String(now.getHours()).padStart(2, '0');
            const menit = String(now.getMinutes()).padStart(2, '0');
            const detik = String(now.getSeconds()).padStart(2, '0');
            
            document.getElementById('live-clock').textContent = `${namaHari}, ${tanggalLengkap} | ${jam}:${menit}:${detik}`;
        }
        
        // Jalankan jam tiap detik
        setInterval(updateClock, 1000);
        updateClock(); // Jalankan langsung saat web dibuka
    </script>
</body>
</html>