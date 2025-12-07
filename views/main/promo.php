<?php
// Jika butuh session / login, boleh require di sini:
// require_once __DIR__ . '/../../config/session.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Promo & Voucher - Bioskop Kita</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>

<?php include __DIR__ . '/../../includes/navbar.php'; ?>

<section class="promo-section">
    <div class="promo-container">
        <h2>🎟️ Promo & Voucher Spesial</h2>
        <p class="desc">
            Gunakan promo menarik di bawah ini untuk mendapatkan potongan harga tiket Anda!
        </p>

        <div class="promo-grid">
            <?php
            // === daftar promo ===
            $promos = [
                [
                    'title' => 'Diskon 10% Semua Film',
                    'desc'  => 'Gunakan kode voucher ini untuk mendapatkan potongan 10% dari total pembelian tiket Anda.',
                    'img'   => '../../assets/img/diskon.png',
                    'voucher_code' => 'BIOSKOP10'
                ],
                [
                    'title' => 'Potongan Rp5.000 Tanpa Minimal',
                    'desc'  => 'Dapatkan potongan Rp5.000 untuk semua metode pembayaran tanpa minimal pembelian.',
                    'img'   => '../../assets/img/potongan.png',
                    'voucher_code' => 'FIX5000'
                ],
                [
                    'title' => 'Cashback 50% dengan QRIS',
                    'desc'  => 'Gunakan kode QR50 dan bayar menggunakan QRIS untuk mendapatkan cashback hingga 50%.',
                    'img'   => '../../assets/img/cashback.png',
                    'voucher_code' => 'QR50'
                ],
            ];

            // === tampilkan promo ===
            foreach ($promos as $promo):
            ?>
                <div class="promo-card">
                    <img src="<?= htmlspecialchars($promo['img']) ?>"
                         alt="<?= htmlspecialchars($promo['title']) ?>">
                    <div class="promo-info">
                        <h3><?= htmlspecialchars($promo['title']) ?></h3>
                        <p><?= htmlspecialchars($promo['desc']) ?></p>

                        <div class="promo-voucher">
                            <label>Kode Voucher:</label>
                            <div class="voucher-chip">
                                <?= htmlspecialchars($promo['voucher_code']) ?>
                            </div>
                            <small class="voucher-note">
                                Gunakan kode ini saat pembayaran untuk mendapatkan diskon.
                            </small>
                        </div>

                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
</body>
</html>
