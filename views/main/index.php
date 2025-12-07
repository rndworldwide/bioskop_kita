<?php
require_once __DIR__ . '/../../config/koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Beranda - Bioskop Kita</title>
  <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
  <?php include __DIR__ . '/../../includes/navbar.php'; ?>

  <!-- HERO -->
  <section class="hero">
  <div class="hero-overlay">
  </div>
</section>

  <!-- SEDANG TAYANG -->
  <section class="now-section">
    <h2> Sedang Tayang</h2>
    <p class="desc">Film terbaik yang sedang diputar di bioskop kami!</p>
    <div class="film-grid">
      <?php
        $sedang = mysqli_query($conn, "SELECT * FROM film WHERE status='sedang_tayang'");
        if (mysqli_num_rows($sedang) > 0) {
          while ($film = mysqli_fetch_assoc($sedang)) {
            echo "
            <div class='film-card'>
              <img src='../../assets/img/{$film['poster']}' alt='{$film['judul']}'>
              <div class='film-info'>
                <h3>{$film['judul']}</h3>
                <p><strong>Genre:</strong> {$film['genre']}</p>
                <p><strong>Durasi:</strong> {$film['durasi']} menit</p>
              </div>
            </div>";
          }
        } else {
          echo "<p>Tidak ada film yang sedang tayang.</p>";
        }
      ?>
    </div>
  </section>

  <!-- AKAN DATANG -->
  <section class="upcoming-section">
    <h2> Akan Datang</h2>
    <p class="desc">Film yang segera tayang di Bioskop Kita!</p>
    <div class="film-grid">
      <?php
        $akan = mysqli_query($conn, "SELECT * FROM film WHERE status='akan_datang'");
        if (mysqli_num_rows($akan) > 0) {
          while ($film = mysqli_fetch_assoc($akan)) {
            echo "
            <div class='film-card'>
              <img src='../../assets/img/{$film['poster']}' alt='{$film['judul']}'>
              <div class='film-info'>
                <h3>{$film['judul']}</h3>
              </div>
            </div>";
          }
        } else {
          echo "<p>Tidak ada film yang akan datang.</p>";
        }
      ?>
    </div>
  </section>

  <!-- PROMO -->
  <section class="promo-section">
    <h2> Promo Spesial</h2>
    <p class="desc">Dapatkan berbagai penawaran menarik hanya di Bioskop Kita!</p>
    <div class="promo-grid">
      <div class="promo-card">
        <img src="../../assets/img/discount.jpg" alt="Promo 1">
        <div class="promo-info">
          <h3>Diskon 50% untuk Member</h3>
          <p>Berlaku hingga <strong>31 Oktober 2025</strong>. Daftar sekarang dan nikmati potongan harga spesial.</p>
        </div>
      </div>

      <div class="promo-card">
        <img src="../../assets/img/tiket diskon.jpg" alt="Promo 2">
        <div class="promo-info">
          <h3>Beli 2 Gratis 1 Tiket</h3>
          <p>Berlaku untuk pembelian tiket weekday. S&K berlaku.</p>
        </div>
      </div>
    </div>
  </section>

  <?php include __DIR__ . '/../../includes/footer.php'; ?>
</body>
</html>
