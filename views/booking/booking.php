<?php
require_once '../../config/koneksi.php';
require_once '../../config/session.php';

// Wajib login untuk akses halaman booking
requireLogin();

// Ambil film dari URL
$film = isset($_GET['film']) ? htmlspecialchars(trim($_GET['film'])) : '';

// Jika tidak ada film, redirect ke halaman sedang tayang
if (empty($film)) {
    header("Location: /bioskop_kita/views/main/sedang_tayang.php");
    exit();
}

// Jika form POST (submit booking)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = getUserName(); // Ambil dari session
    $kursi = isset($_POST['kursi']) ? trim($_POST['kursi']) : '';
    $jumlah = isset($_POST['jumlah']) ? intval($_POST['jumlah']) : 0;
    $filmPost = isset($_POST['film']) ? trim($_POST['film']) : '';
    
    // Validasi
    if (empty($nama) || empty($kursi) || $jumlah <= 0 || empty($filmPost)) {
        echo "<script>alert('❌ Mohon pilih kursi terlebih dahulu!'); window.history.back();</script>";
        exit();
    }
    
    // ✅ REDIRECT KE pembayaran.php (bukan booking.php)
    // Redirect ke halaman pembayaran (ACTIONS)
    $url = "/bioskop_kita/actions/pembayaran.php?" . http_build_query([
      'nama'   => $nama,
      'film'   => $filmPost,
      'jumlah' => $jumlah,
      'kursi'  => $kursi
    ]);

    error_log('DEBUG REDIRECT: ' . $url);
    header("Location: " . $url);
    exit();

}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Tiket - <?= $film ?> - Bioskop Kita</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        body {
            background: #00152c !important;
            color: #ffffff;
        }
        
        section {
            background: #00152c !important;
            min-height: 100vh;
            padding: 80px 5%;
        }
        
        .booking-container {
            max-width: 700px;
            margin: 0 auto;
            background: #002349;
            padding: 45px;
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.3);
        }
        
        .booking-container h2 {
            color: #ffcb05;
            text-align: center;
            margin-bottom: 35px;
            font-size: 2rem;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group label {
            color: #ffffff !important;
            font-weight: 600;
            margin-bottom: 10px;
            display: block;
            font-size: 1rem;
        }
        
        .form-group input,
        .form-group select {
            background: #001832;
            color: #ffffff;
            border: 1px solid #444;
            padding: 14px;
            border-radius: 8px;
            width: 100%;
            font-size: 1rem;
            transition: all 0.3s;
            box-sizing: border-box;
        }
        
        .form-group input:focus {
            border-color: #ffcb05;
            box-shadow: 0 0 8px rgba(255, 203, 5, 0.3);
            outline: none;
        }
        
        .form-group input:read-only {
            background: #003058;
            cursor: not-allowed;
            opacity: 0.85;
        }
        
        .screen {
            background: linear-gradient(135deg, #ffcb05, #ffd700);
            color: #002349;
            text-align: center;
            padding: 14px;
            margin: 35px auto;
            width: 90%;
            border-radius: 8px;
            font-weight: bold;
            font-size: 1.2rem;
            box-shadow: 0 4px 15px rgba(255, 203, 5, 0.3);
        }
        
        .seat-map-container {
            text-align: center;
            margin: 30px 0;
        }
        
        .seat-map {
            display: inline-block;
            background: #001832;
            padding: 30px;
            border-radius: 12px;
            margin: 20px auto;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4);
        }
        
        .row {
            display: flex;
            justify-content: center;
            margin: 8px 0;
        }
        
        .seat {
            width: 45px;
            height: 45px;
            background: #999;
            margin: 5px;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
            color: #000;
            font-weight: 600;
            border: 2px solid transparent;
        }
        
        .seat:hover:not(.booked) {
            background: #bbb;
            transform: scale(1.15);
            border-color: #ffcb05;
        }
        
        .seat.selected {
            background: #1da726 !important;
            color: white;
            border-color: #1da726;
            transform: scale(1.1);
        }
        
        .seat.booked {
            background: #e74c3c !important;
            color: white;
            cursor: not-allowed;
            opacity: 0.7;
        }
        
        .info-seat {
            text-align: center;
            margin: 25px 0;
            color: #ffffff;
            font-size: 1rem;
        }
        
        .info-seat span {
            display: inline-block;
            margin: 0 15px;
            font-weight: 500;
        }
        
        #confirmBtn {
            width: 100%;
            padding: 16px;
            border-radius: 10px;
            background: #ffcb05;
            color: #002349;
            font-weight: 700;
            font-size: 1.2rem;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 30px;
        }
        
        #confirmBtn:hover:not([disabled]) {
            background: #ffd700;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 203, 5, 0.4);
        }
        
        #confirmBtn[disabled] {
            background: #666 !important;
            color: #999 !important;
            cursor: not-allowed !important;
            opacity: 0.5;
        }
        
        .user-info {
            background: #001832;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            border-left: 4px solid #ffcb05;
        }
        
        .user-info p {
            color: #ffffff;
            margin: 0;
            font-size: 0.95rem;
        }
        
        .user-info strong {
            color: #ffcb05;
        }
    </style>
</head>
<body>
    <?php include '../../includes/navbar.php'; ?>
    
    <section class="booking-section">
        <div class="booking-container">
            <h2>🎬 Pemesanan Tiket</h2>
            
            <div class="user-info">
                <p><strong>Selamat datang, <?= htmlspecialchars(getUserName()) ?>!</strong></p>
                <p>Silakan pilih kursi untuk menonton film <strong><?= $film ?></strong></p>
            </div>
            
            <!-- FORM POST KE DIRI SENDIRI, LALU PHP REDIRECT KE pembayaran.php -->
            <form method="POST" action="../../actions/pembayaran.php?film=<?= urlencode($film); ?>">
                <div class="form-group">
                    <label for="namaInput">Nama Lengkap</label>
                    <input type="text" id="namaInput" name="nama" 
                           value="<?= htmlspecialchars(getUserName()) ?>" 
                           readonly required>
                </div>
                
                <div class="form-group">
                    <label for="filmSelect">Film yang Dipilih</label>
                    <input type="text" id="filmSelect" name="film" value="<?php echo $film; ?>" readonly required>

                </div>
                
                <div class="screen">🎬 LAYAR BIOSKOP 🎬</div>
                
                <div class="seat-map-container">
                    <label style="color: #ffffff; font-weight: 600; font-size: 1rem; margin-bottom: 15px; display: block;">
                        Pilih Kursi (Klik pada kursi yang tersedia)
                    </label>
                    <div id="seatMap" class="seat-map"></div>
                    <div class="info-seat">
                        <span>⬜ Tersedia</span>
                        <span style="color: #1da726;">🟩 Dipilih</span>
                        <span style="color: #e74c3c;">🟥 Sudah Booking</span>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="jumlahTiket">Jumlah Tiket</label>
                    <input type="number" id="jumlahTiket" name="jumlah" 
                           value="0" readonly required>
                </div>
                
                <div class="form-group">
                    <label for="kursiTerpilih">Kursi yang Dipilih</label>
                    <input type="text" id="kursiTerpilih" name="kursi" 
                           placeholder="Silakan pilih kursi di atas" 
                           readonly required>
                </div>
                
                <button type="submit" id="confirmBtn" disabled>
                    🎫 Lanjut ke Pembayaran
                </button>
            </form>
        </div>
    </section>
    
    <?php include '../../includes/footer.php'; ?>
    
    <script src="../../assets/js/script.js"></script>
</body>
</html>
