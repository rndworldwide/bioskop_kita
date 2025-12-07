<?php
require_once __DIR__ . '/../../config/koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Ulasan Film Civil War - Bioskop Kita</title>
  <link rel="stylesheet" href="../../assets/css/style.css">
</head>
<body>
  <?php include __DIR__ . '/../../includes/navbar.php'; ?>

  <section class="review-section">
    <div class="review-container">
      <div class="review-poster">
        <img src="../../assets/img/civil-war.jpg" alt="Civil War">
      </div>

      <div class="review-content">
        <h2>Civil War</h2>
        <p class="genre">🎭 Aksi, Drama, Thriller</p>
        <p class="duration">⏱️ Durasi: 1 jam 49 menit</p>
        <p class="rating">⭐ Rating: 8.6/10</p>

        <h3>Sinopsis</h3>
        <p>
          Di masa depan Amerika yang dystopian, sebuah tim jurnalis militer 
          berusaha melintasi negara yang dilanda pemberontakan untuk mencapai 
          Washington D.C. Film ini penuh ketegangan tentang konflik, 
          kebenaran, dan perjuangan dalam situasi perang.
        </p>

      </div>
    </div>
  </section>

  <?php
    require_once __DIR__ . '/../../config/koneksi.php';         
    $film_title = 'Civil War';     
    $poster_path = '../../assets/img/civil-war.jpg'; 
    include __DIR__ . '/../../views/reviews/review_section.php';
  ?>
  
  <?php include __DIR__ . '/../../includes/footer.php'; ?>
</body>
</html>