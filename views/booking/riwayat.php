<?php
require_once '../../config/koneksi.php';
require_once '../../config/session.php';

// Wajib login untuk akses riwayat
requireLogin();

// Ambil nama user dari session
$user_name = getUserName();

// Query riwayat booking berdasarkan nama user
$stmt = mysqli_prepare($conn, "SELECT * FROM riwayatbooking WHERE nama = ? ORDER BY tanggal DESC");

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "s", $user_name);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    die("Error preparing statement: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pemesanan - Bioskop Kita</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        body {
            background: #00152c;
            color: #ffffff;
        }
        
        section {
            min-height: 100vh;
            padding: 80px 5%;
            background: #00152c;
        }
        
        .riwayat-container {
            max-width: 1000px;
            margin: 0 auto;
        }
        
        .riwayat-container h2 {
            color: #ffcb05;
            text-align: center;
            margin-bottom: 40px;
            font-size: 2.5rem;
        }
        
        .user-welcome {
            background: #002349;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 30px;
            border-left: 5px solid #ffcb05;
        }
        
        .user-welcome p {
            margin: 0;
            font-size: 1.1rem;
        }
        
        .user-welcome strong {
            color: #ffcb05;
        }
        
        .booking-card {
            background: #002349;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            transition: all 0.3s ease;
            border-left: 5px solid #ffcb05;
        }
        
        .booking-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(255, 203, 5, 0.2);
        }
        
        .booking-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #003058;
        }
        
        .booking-header h3 {
            color: #ffcb05;
            margin: 0;
            font-size: 1.5rem;
        }
        
        .booking-date {
            color: #999;
            font-size: 0.9rem;
        }
        
        .booking-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
            margin-bottom: 15px;
        }
        
        .detail-item {
            background: #001832;
            padding: 12px 16px;
            border-radius: 8px;
        }
        
        .detail-item label {
            display: block;
            color: #999;
            font-size: 0.85rem;
            margin-bottom: 5px;
        }
        
        .detail-item .value {
            color: #ffffff;
            font-weight: 600;
            font-size: 1.05rem;
        }
        
        .nomor-pesanan {
            background: linear-gradient(135deg, #ffcb05, #ffd700);
            color: #002349;
            padding: 12px 20px;
            border-radius: 8px;
            font-weight: 700;
            font-size: 1.1rem;
            text-align: center;
            margin-top: 15px;
        }
        
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: #002349;
            border-radius: 12px;
        }
        
        .empty-state h3 {
            color: #ffcb05;
            font-size: 1.8rem;
            margin-bottom: 15px;
        }
        
        .empty-state p {
            color: #999;
            margin-bottom: 30px;
        }
        
        .btn-primary {
            display: inline-block;
            background: #ffcb05;
            color: #002349;
            padding: 14px 32px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 700;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            background: #ffd700;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 203, 5, 0.4);
        }
    </style>
</head>
<body>
    <?php include '../../includes/navbar.php'; ?>
    
    <section class="riwayat-section">
        <div class="riwayat-container">
            <h2>📋 Riwayat Pemesanan</h2>
            
            <div class="user-welcome">
                <p>Halo, <strong><?= htmlspecialchars($user_name) ?></strong>! Berikut adalah riwayat pemesanan tiket Anda.</p>
            </div>
            
            <?php if (mysqli_num_rows($result) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <div class="booking-card">
                        <div class="booking-header">
                            <h3>🎬 <?= htmlspecialchars($row['film']) ?></h3>
                            <span class="booking-date">
                                📅 <?= date('d M Y, H:i', strtotime($row['tanggal'])) ?> WIB
                            </span>
                        </div>
                        
                        <div class="booking-details">
                            <div class="detail-item">
                                <label>Nama Pemesan</label>
                                <div class="value"><?= htmlspecialchars($row['nama']) ?></div>
                            </div>
                            
                            <div class="detail-item">
                                <label>Jumlah Tiket</label>
                                <div class="value">🎫 <?= intval($row['jumlah']) ?> Tiket</div>
                            </div>
                            
                            <div class="detail-item">
                                <label>Kursi</label>
                                <div class="value"><?= htmlspecialchars($row['kursi']) ?></div>
                            </div>
                            
                            <div class="detail-item">
                                <label>Total Harga</label>
                                <div class="value">Rp <?= number_format($row['jumlah'] * 50000, 0, ',', '.') ?></div>
                            </div>
                        </div>
                        
                        <?php if (!empty($row['nomor_pesanan'])): ?>
                            <div class="nomor-pesanan">
                                📌 Nomor Pesanan: <?= htmlspecialchars($row['nomor_pesanan']) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-state">
                    <h3>🎭 Belum Ada Riwayat Pemesanan</h3>
                    <p>Anda belum pernah memesan tiket. Yuk, mulai nonton film favorit Anda!</p>
                    <a href="/bioskop_kita/views/main/sedang_tayang.php" class="btn-primary">
                        🎬 Lihat Film Sedang Tayang
                    </a>
                </div>
            <?php endif; ?>
            
            <?php
            if ($stmt) {
                mysqli_stmt_close($stmt);
            }
            ?>
        </div>
    </section>
    
    <?php include '../../includes/footer.php'; ?>
</body>
</html>
