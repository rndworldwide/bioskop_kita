<?php
require_once __DIR__ . '/../../config/koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Ulasan Film Beetlejuice Beetlejuice - Bioskop Kita</title>
  <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
  <?php include __DIR__ . '/../../includes/navbar.php'; ?>

  <section class="review-section">
    <div class="review-container">
      <div class="review-poster">
        <img src="../../assets/img/beetlejuice-beetlejuice.jpg" alt="Beetlejuice Beetlejuice">
      </div>

      <div class="review-content">
        <h2>Beetlejuice Beetlejuice</h2>
        <p class="genre">🎭 Fantasi, Komedi, Horor</p>
        <p class="duration">⏱️ Durasi: 1 jam 55 menit</p>
        <p class="rating">⭐ Rating: 8.2/10</p>

        <h3>Sinopsis</h3>
        <p>
          Setelah sebuah tragedi keluarga, tiga generasi keluarga Deetz kembali 
          ke Winter River. Kehidupan Lydia terbalik ketika putrinya, Astrid, 
          secara tidak sengaja membuka portal ke Alam Setelah Mati dan 
          memicu kembalinya sosok Beetlejuice yang ikonik.
        </p>

      </div>
    </div>
  </section>

  <?php
    require_once __DIR__ . '/../../config/koneksi.php';         
    $film_title = 'Beetlejuice Beetlejuice';     
    $poster_path = '../../assets/img/beetlejuice-beetlejuice.jpg'; 
    include __DIR__ . '/../../views/reviews/review_section.php';
  ?>

  <?php include __DIR__ . '/../../includes/footer.php'; ?>
</body>
</html>