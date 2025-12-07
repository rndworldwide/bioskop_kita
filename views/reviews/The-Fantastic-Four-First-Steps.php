<?php
require_once __DIR__ . '/../../config/koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Ulasan Film The Fantastic Four First Steps - Bioskop Kita</title>
  <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
  <?php include __DIR__ . '/../../includes/navbar.php'; ?>

  <section class="review-section">
    <div class="review-container">
      <div class="review-poster">
        <img src="../../assets/img/fantastic-four.jpg" alt="The Fantastic Four: First Steps">
      </div>

      <div class="review-content">
        <h2>The Fantastic Four: First Steps</h2>
        <p class="genre">🎭 Aksi, Petualangan, Fiksi Ilmiah</p>
        <p class="duration">⏱️ Durasi: 2 jam 0 menit</p>
        <p class="rating">⭐ Rating: 8.7/10</p>

        <h3>Sinopsis</h3>
        <p>
          Mengambil latar retro-futuristik era 1960-an, film ini menampilkan kisah 
          keluarga superhero yang berhadapan dengan ancaman Galactus, sambil meramu 
          ketegangan aksi dan dinamika keluarga sebagai pesona utamanya.
        </p>

      </div>
    </div>
  </section>

  <?php
    require_once __DIR__ . '/../../config/koneksi.php';         
    $film_title = 'The Fantastic Four: First Steps';     
    $poster_path = '../../assets/img/fantastic-four.jpg'; 
    include __DIR__ . '/../../views/reviews/review_section.php';
  ?>

  <?php include __DIR__ . '/../../includes/footer.php'; ?>
</body>
</html>