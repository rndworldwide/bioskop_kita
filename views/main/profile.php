<?php
require_once '../../config/session.php';
requireLogin();

$userName  = getUserName();
$userData  = $_SESSION['user'] ?? [];
$userEmail = $userData['email'] ?? '-';
$userPhone = $userData['phone'] ?? '-';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Profil Saya - Bioskop Kita</title>
    <link rel="stylesheet" href="/bioskop_kita/assets/css/style.css">
    <style>
        body {
            background: #00152c;
            color: #ffffff;
        }
        .profile-section {
            min-height: 100vh;
            padding: 90px 5% 60px;
            background: #00152c;
            display: flex;
            justify-content: center;
        }
        .profile-wrapper {
            max-width: 900px;
            width: 100%;
        }
        .profile-card {
            background: #002349;
            border-radius: 14px;
            padding: 26px 32px 28px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.35);
        }
        .profile-header {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 20px;
        }
        .profile-avatar {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: #ffcb05;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.9rem;
            font-weight: 800;
            color: #002349;
        }
        .profile-header-text h1 {
            font-size: 1.7rem;
            margin: 0 0 4px;
            color: #ffcb05;
        }
        .profile-header-text p {
            margin: 0;
            font-size: 0.9rem;
            color: #d0d0d0;
        }
        .profile-grid {
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            gap: 22px;
            margin-top: 10px;
        }
        @media (max-width: 900px) {
            .profile-grid {
                grid-template-columns: 1fr;
            }
        }
        .card-sub {
            background: #001832;
            border-radius: 12px;
            padding: 18px 20px 20px;
        }
        .card-sub h2 {
            font-size: 1.1rem;
            margin: 0 0 10px;
            color: #ffcb05;
        }
        .profile-row {
            margin-bottom: 10px;
        }
        .profile-label {
            font-size: 0.85rem;
            color: #bbbbbb;
        }
        .profile-value {
            font-size: 1rem;
            color: #ffffff;
            font-weight: 500;
        }
        .form-group {
            margin-bottom: 10px;
        }
        .form-group label {
            display: block;
            font-size: 0.85rem;
            margin-bottom: 5px;
            color: #d0d0d0;
        }
        .form-group input {
            width: 100%;
            padding: 9px 11px;
            border-radius: 8px;
            border: 1px solid #444;
            background: #00152c;
            color: #ffffff;
            font-size: 0.95rem;
            box-sizing: border-box;
        }
        .form-group input:focus {
            outline: none;
            border-color: #ffcb05;
            box-shadow: 0 0 8px rgba(255,203,5,0.3);
        }
        .btn-secondary {
            display: inline-block;
            padding: 9px 16px;
            border-radius: 8px;
            border: 1px solid #ffcb05;
            background: #ffcb05;
            color: #002349;
            font-weight: 600;
            cursor: pointer;
            font-size: 0.9rem;
        }
        .btn-row {
            margin-top: 16px;
            display: flex;
            justify-content: center;
        }
        .btn-row .btn-primary {
            min-width: 220px;
            text-align: center;
        }
    </style>
</head>
<body>
    <?php include '../../includes/navbar.php'; ?>

    <section class="profile-section">
        <div class="profile-wrapper">
            <div class="profile-card">
                <div class="profile-header">
                    <div class="profile-avatar">
                        <?= strtoupper(substr($userName, 0, 1)) ?>
                    </div>
                    <div class="profile-header-text">
                        <h1>Profil Saya</h1>
                        <p>Kelola informasi akun dan keamanan login Anda.</p>
                    </div>
                </div>

                <div class="profile-grid">
                    <!-- Informasi akun -->
                    <div class="card-sub">
                        <h2>Informasi Akun</h2>
                        <div class="profile-row">
                            <div class="profile-label">Nama Lengkap</div>
                            <div class="profile-value"><?= htmlspecialchars($userName) ?></div>
                        </div>
                        <div class="profile-row">
                            <div class="profile-label">Email (login)</div>
                            <div class="profile-value"><?= htmlspecialchars($userEmail) ?: '-' ?></div>
                        </div>
                        <div class="profile-row">
                            <div class="profile-label">Nomor Telepon</div>
                            <div class="profile-value"><?= htmlspecialchars($userPhone ?: '-') ?></div>
                        </div>
                        <div class="profile-row">
                            <div class="profile-label">Status</div>
                            <div class="profile-value">Member Bioskop Kita</div>
                        </div>
                        <div class="btn-row">
                            <a href="/bioskop_kita/views/booking/riwayat.php" class="btn-primary">
                                Lihat Riwayat Pemesanan
                            </a>
                        </div>
                    </div>

                    <!-- Form update -->
                    <div class="card-sub">
                        <h2>Update Data & Keamanan</h2>
                        <!-- SESUAIKAN nama file di folder actions:
                             jika file kamu bernama update_profile.php pakai path di bawah -->
                        <form method="post" action="/bioskop_kita/actions/update_profile.php">
                            <div class="form-group">
                                <label for="namalengkap">Nama Lengkap</label>
                                <input type="text" id="namalengkap" name="namalengkap"
                                       value="<?= htmlspecialchars($userName) ?>" required>
                            </div>

                            <div class="form-group">
                                <label for="email">Email (dipakai untuk login)</label>
                                <input type="email" id="email" name="email"
                                       value="<?= htmlspecialchars($userEmail) ?>" required>
                            </div>

                            <div class="form-group">
                                <label for="phone">Nomor Telepon</label>
                                <input type="text" id="phone" name="phone"
                                       value="<?= htmlspecialchars($userPhone) ?>">
                            </div>

                            <div class="form-group">
                                <label for="passwordbaru">Password Baru</label>
                                <input type="password" id="passwordbaru" name="passwordbaru"
                                       placeholder="Kosongkan jika tidak ingin ganti password">
                            </div>

                            <div class="form-group">
                                <label for="passwordkonfirmasi">Konfirmasi Password Baru</label>
                                <input type="password" id="passwordkonfirmasi" name="passwordkonfirmasi">
                            </div>

                            <button type="submit" class="btn-secondary">Simpan Perubahan</button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <?php include '../../includes/footer.php'; ?>
</body>
</html>
