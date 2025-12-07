<?php
require_once __DIR__ . '/../../config/koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Ulasan Film Inside Out 2 - Bioskop Kita</title>
  <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
  <?php include __DIR__ . '/../../includes/navbar.php'; ?>

  <section class="review-section">
    <div class="review-container">
      <div class="review-poster">
        <img src="../../assets/img/Inside Out 2.jpg" alt="Inside Out 2">
      </div>

      <div class="review-content">
        <h2>Inside Out 2</h2>
        <p class="genre">🎭 Animasi, Keluarga, Komedi</p>
        <p class="duration">⏱️ Durasi: 1 jam 50 menit</p>
        <p class="rating">⭐ Rating: 9.1/10</p>

        <h3>Sinopsis</h3>
        <p>
          Dalam "Venom 3", Eddie Brock dan symbiote Venom harus menghadapi ancaman baru 
          dari alien symbiote lain yang jauh lebih berbahaya. Mereka dipaksa bekerja sama 
          dengan pihak yang tak terduga untuk menyelamatkan dunia dari kehancuran.
        </p>

      </div>
    </div>
  </section>

  <?php
    require_once __DIR__ . '/../../config/koneksi.php';         
    $film_title = 'Inside Out 2';     
    $poster_path = '../../assets/img/Inside Out 2.jpg'; 
    include __DIR__ . '/../../views/reviews/review_section.php';
  ?>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
</body>
</html>