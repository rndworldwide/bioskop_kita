<?php
require_once __DIR__ . '/../../config/koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Ulasan Film The Substance - Bioskop Kita</title>
  <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
  <?php include __DIR__ . '/../../includes/navbar.php'; ?>

  <section class="review-section">
    <div class="review-container">
      <div class="review-poster">
        <img src="../../assets/img/the-substance.jpg" alt="The Substance">
      </div>

      <div class="review-content">
        <h2>The Substance</h2>
        <p class="genre">🎭 Horor, Fiksi Ilmiah, Thriller</p>
        <p class="duration">⏱️ Durasi: 2 jam 20 menit</p>
        <p class="rating">⭐ Rating: 7.9/10</p>

        <h3>Sinopsis</h3>
        <p>
          Seorang selebriti yang karirnya sedang menurun mencoba obat pasar gelap 
          yang memberinya penampilan dan energi lebih muda untuk sementara. 
          Namun, ia segera terjerat dalam konsekuensi gelap dan horor 
          dari tindakannya.
        </p>

      </div>
    </div>
  </section>

  <?php
    require_once __DIR__ . '/../../config/koneksi.php';         
    $film_title = 'The Substance';     
    $poster_path = '../../assets/img/the-substance.jpg'; 
    include __DIR__ . '/../../views/reviews/review_section.php';
  ?>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
</body>
</html>