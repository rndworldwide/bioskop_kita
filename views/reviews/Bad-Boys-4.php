<?php
require_once __DIR__ . '/../../config/koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Ulasan Film Bad Boys 4 - Bioskop Kita</title>
  <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
  <?php include __DIR__ . '/../../includes/navbar.php'; ?>

  <section class="review-section">
    <div class="review-container">
      <div class="review-poster">
        <img src="../../assets/img/badboy.webp" alt="Bad Boys 4">
      </div>

      <div class="review-content">
        <h2>Bad Boys 4: Ride or Die</h2>
        <p class="genre">🎭 Aksi, Komedi, Kriminal</p>
        <p class="duration">⏱️ Durasi: 2 jam 10 menit</p>
        <p class="rating">⭐ Rating: 8.3/10</p>

        <h3>Sinopsis</h3>
        <p>
          Mike dan Marcus kembali beraksi! Setelah pensiun, keduanya harus kembali ke lapangan 
          ketika tuduhan serius dijatuhkan kepada mantan kapten mereka. Dalam misi penuh aksi 
          dan humor, mereka harus membuktikan kebenaran dan menjaga nama baik kepolisian Miami.
        </p>

      </div>
    </div>
  </section>

  <?php
    require_once __DIR__ . '/../../config/koneksi.php';         
    $film_title = 'Bad Boys 4';     
    $poster_path = '../../assets/img/badboy.webp'; 
    include __DIR__ . '/../../views/reviews/review_section.php';
  ?>

  <?php include __DIR__ . '/../../includes/footer.php'; ?>
</body>
</html>