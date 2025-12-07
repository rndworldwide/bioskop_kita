<?php
require_once __DIR__ . '/../../config/koneksi.php';
require_once __DIR__ . '/../../config/session.php';

requireLogin();

$userName  = isset($_SESSION['user']['nama'])  ? $_SESSION['user']['nama']  : '';
$userEmail = isset($_SESSION['user']['email']) ? $_SESSION['user']['email'] : '';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Layanan Pelanggan - Bioskop Kita</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <style>
        body {
            background: #00152c;
            color: #ffffff;
        }

        .service-section {
            min-height: 100vh;
            padding: 90px 5% 60px;
            background: #00152c;
            display: flex;
            justify-content: center;
        }

        .service-wrapper {
            max-width: 1100px;
            width: 100%;
        }

        .service-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .service-header h1 {
            font-size: 2.4rem;
            color: #ffcb05;
            margin-bottom: 10px;
        }

        .service-header p {
            color: #e0e0e0;
            font-size: 0.95rem;
        }

        .service-grid {
            display: grid;
            grid-template-columns: 1.2fr 0.8fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        @media (max-width: 900px) {
            .service-grid {
                grid-template-columns: 1fr;
            }
        }

        .card-service {
            background: #002349;
            border-radius: 12px;
            padding: 20px 22px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.35);
        }

        .card-service h2 {
            font-size: 1.4rem;
            color: #ffcb05;
            margin-bottom: 12px;
        }

        .card-service h3 {
            font-size: 1.15rem;
            color: #ffcb05;
            margin-top: 18px;
            margin-bottom: 10px;
        }

        .service-list {
            list-style: none;
            padding-left: 0;
            margin: 0;
        }

        .service-list li {
            margin: 6px 0;
            font-size: 0.95rem;
            color: #f5f5f5;
        }

        .service-list li span.icon {
            margin-right: 6px;
        }

        .contact-item {
            margin-bottom: 8px;
            font-size: 0.95rem;
        }

        .contact-label {
            color: #ffcb05;
            font-weight: 600;
        }

        .contact-value {
            color: #ffffff;
        }

        .form-card {
            background: #002349;
            border-radius: 12px;
            padding: 22px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.35);
        }

        .form-card h2 {
            font-size: 1.35rem;
            color: #ffcb05;
            margin-bottom: 15px;
        }

        .form-group {
            margin-bottom: 14px;
        }

        .form-group label {
            display: block;
            font-size: 0.9rem;
            margin-bottom: 6px;
            color: #e0e0e0;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 10px 12px;
            border-radius: 8px;
            border: 1px solid #444;
            background: #001832;
            color: #ffffff;
            font-size: 0.95rem;
            box-sizing: border-box;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #ffcb05;
            box-shadow: 0 0 8px rgba(255,203,5,0.3);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 110px;
        }

        .btn-submit {
            display: inline-block;
            padding: 11px 22px;
            background: #ffcb05;
            color: #002349;
            font-weight: 700;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            transition: all 0.25s;
            font-size: 0.98rem;
        }

        .btn-submit:hover {
            background: #ffd700;
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(255,203,5,0.45);
        }

        .service-footer {
            text-align: center;
            margin-top: 18px;
            font-size: 0.9rem;
            color: #cccccc;
        }

        .service-footer strong {
            color: #ffcb05;
        }
    </style>
</head>
<body>
    <?php include '../../includes/navbar.php'; ?>

    <section class="service-section">
        <div class="service-wrapper">
            <div class="service-header">
                <h1>Layanan Pelanggan Bioskop Kita</h1>
                <p>Kami siap membantu semua kebutuhan dan pertanyaan Anda terkait pemesanan tiket, promo, maupun pengalaman menonton di Bioskop Kita.</p>
            </div>

            <div class="service-grid">
                <!-- Kiri: Info layanan + kontak -->
                <div class="card-service">
                    <h2>Jenis Layanan Kami</h2>
                    <ul class="service-list">
                        <li><span class="icon">✅</span>Pemesanan tiket online & offline</li>
                        <li><span class="icon">✅</span>Pembatalan dan refund sesuai kebijakan</li>
                        <li><span class="icon">✅</span>Informasi film terbaru dan promo</li>
                        <li><span class="icon">✅</span>Layanan kursi VIP & Dolby Atmos</li>
                        <li><span class="icon">✅</span>Bantuan teknis untuk sistem booking</li>
                        <li><span class="icon">✅</span>Penanganan komplain dan saran pelanggan</li>
                    </ul>

                    <h3>Hubungi Kami</h3>
                    <p class="contact-item">
                        <span class="contact-label">Email:</span>
                        <span class="contact-value">support@bioskopkita.com</span>
                    </p>
                    <p class="contact-item">
                        <span class="contact-label">Telepon:</span>
                        <span class="contact-value">(021) 567-890</span>
                    </p>
                    <p class="contact-item">
                        <span class="contact-label">WhatsApp:</span>
                        <span class="contact-value">+62 812-3456-7890</span>
                    </p>
                    <p class="contact-item">
                        <span class="contact-label">Alamat:</span>
                        <span class="contact-value">Jl. Pahlawan No. 123, Salatiga, Jawa Tengah</span>
                    </p>
                    <p class="contact-item">
                        <span class="contact-label">Jam Operasional:</span>
                        <span class="contact-value">Setiap hari, 10.00 – 22.00 WIB</span>
                    </p>
                </div>

                <!-- Kanan: Form -->
                <div class="form-card">
                    <h2>Formulir Pengaduan / Saran</h2>
                    <p style="font-size:0.9rem; color:#d0d0d0; margin-bottom:14px;">
                        Silakan isi formulir di bawah ini jika Anda memiliki pertanyaan, keluhan, atau saran.
                    </p>
                    <form method="post" action="">
                        <div class="form-group">
                            <label for="nama">Nama Lengkap</label>
                            <input
                                type="text"
                                id="nama"
                                name="nama"
                                value="<?= htmlspecialchars($userName) ?>"
                                placeholder="Masukkan nama Anda"
                                readonly>
                        </div>

                        <div class="form-group">
                            <label for="email">Alamat Email</label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                value="<?= htmlspecialchars($userEmail) ?>"
                                placeholder="Masukkan email aktif"
                                readonly>
                        </div>

                        <div class="form-group">
                            <label for="pesan">Pesan Anda</label>
                            <textarea id="pesan" name="pesan" rows="4" placeholder="Tulis pertanyaan, keluhan, atau saran Anda di sini..."></textarea>
                        </div>

                        <button type="submit" class="btn">Kirim Pesan</button>
                    </form>
                </div>
            </div>

            <div class="service-footer">
                Terima kasih telah mempercayakan pengalaman menonton Anda kepada
                <strong>Bioskop Kita</strong>!
            </div>
        </div>
    </section>

    <?php include '../../includes/footer.php'; ?>
</body>
</html>
